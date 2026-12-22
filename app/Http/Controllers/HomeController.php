<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Client;
use App\Models\Faq;
use App\Models\NewsPost;
use App\Models\Product;
use App\Models\Service;
use App\Models\Slide;
use App\Models\TeamMember;

class HomeController extends Controller
{
    public function index()
    {
        $this->seo('ISP Technologies SA | IT Asset Management, Data Erasure & Refurbished Tech', 'Forward thinking IT asset management in South Africa: secure data erasure, decommissioning, remarketing, nationwide collections and a store of quality refurbished technology.');

        $brand = Brand::active()->where('is_own', true)->first();

        return view('home', [
            'brand' => $brand,
            'brandProducts' => $brand ? Product::active()->with('category')->where('brand', $brand->name)->orderByDesc('is_featured')->take(4)->get() : collect(),
            'slides' => Slide::where('type', 'home')->active()->get()->map(fn ($s) => [
                'badge' => $s->badge, 'title' => $s->title, 'subtitle' => $s->subtitle, 'icon' => $s->icon,
                'image' => $s->image_url,
                'cta1' => ['label' => $s->cta1_label, 'url' => $s->cta1_url],
                'cta2' => ['label' => $s->cta2_label, 'url' => $s->cta2_url],
            ])->values(),
            'services' => Service::active()->where('is_featured', true)->get(),
            'products' => Product::active()->with('category')->where('is_featured', true)->latest()->take(10)->get(),
            'specials' => Product::active()->with('category')->where('is_special', true)->take(4)->get(),
            'news' => NewsPost::published()->with('category')->latest('published_at')->take(3)->get(),
            'faqs' => Faq::active()->where('is_featured', true)->take(6)->get(),
            'clients' => Client::active()->get(),
        ]);
    }

    public function about()
    {
        $this->seo('About Us | ISP Technologies SA', 'Learn about ISP Technologies SA: our people, processes and commitment to secure, sustainable IT asset management.');

        return view('about', [
            'team' => TeamMember::active()->get(),
            'faqs' => Faq::active()->where('is_featured', true)->take(6)->get(),
            'clients' => Client::active()->get(),
            'services' => Service::active()->take(6)->get(),
        ]);
    }
}
