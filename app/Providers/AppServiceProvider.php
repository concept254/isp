<?php

namespace App\Providers;

use App\Models\Inquiry;
use App\Models\Order;
use App\Models\Page;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Models\Ticket;
use App\Support\Cart;
use App\Support\Site;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.isp');
        Paginator::defaultSimpleView('pagination.isp');

        // Every view (child pages read $site before their layout renders), computed lazily at render time.
        View::composer('*', function ($view) {
            if (! array_key_exists('site', $view->getData())) {
                $view->with('site', Site::all());
            }
        });

        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', Cart::count());
            $view->with('navServices', self::cached('nav.services', fn () => Service::active()->get(['id', 'title', 'slug', 'icon'])));
            $view->with('footerPages', self::cached('nav.pages', fn () => Page::published()->where('show_in_footer', true)->orderBy('sort')->get(['title', 'slug'])));
            try {
                $view->with('ownBrand', self::cached('nav.brand', fn () => \App\Models\Brand::active()->where('is_own', true)->limit(1)->get(['name', 'slug', 'tagline']))->first());
            } catch (\Throwable $e) {
                $view->with('ownBrand', null);
            }
            $view->with('navCategories', self::cached('nav.categories', fn () => ProductCategory::active()->get(['id', 'name', 'slug', 'icon'])));
        });

        View::composer('layouts.admin', function ($view) {
            try {
                $view->with('badges', [
                    'orders' => Order::where('status', 'pending')->count(),
                    'inquiries' => Inquiry::where('status', 'new')->count(),
                    'tickets' => Ticket::whereIn('status', ['open', 'pending'])->count(),
                ]);
            } catch (\Throwable $e) {
                $view->with('badges', ['orders' => 0, 'inquiries' => 0, 'tickets' => 0]);
            }
        });
    }

    /**
     * Cache plain arrays (Laravel 13 refuses to unserialize Eloquent models from cache),
     * and hand views a collection of simple objects.
     */
    private static function cached(string $key, \Closure $query)
    {
        $rows = cache()->remember($key.'.v2', 300, fn () => $query()->map(fn ($m) => $m->toArray())->all());

        return collect($rows)->map(fn ($r) => (object) $r);
    }
}
