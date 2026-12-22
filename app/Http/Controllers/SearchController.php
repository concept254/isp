<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\NewsPost;
use App\Models\Page;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private function like(string $q): string
    {
        return '%'.str_replace(['%', '_'], ['\%', '\_'], $q).'%';
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $r = ['products' => collect(), 'services' => collect(), 'news' => collect(), 'pages' => collect(), 'faqs' => collect()];

        if (mb_strlen($q) >= 2) {
            $l = $this->like($q);
            $r['products'] = Product::active()->with('category')->where(fn ($w) => $w->where('name', 'like', $l)->orWhere('brand', 'like', $l)->orWhere('sku', 'like', $l)->orWhere('short', 'like', $l))->take(12)->get();
            $r['services'] = Service::active()->where(fn ($w) => $w->where('title', 'like', $l)->orWhere('short', 'like', $l)->orWhere('body', 'like', $l))->take(9)->get();
            $r['news'] = NewsPost::published()->where(fn ($w) => $w->where('title', 'like', $l)->orWhere('excerpt', 'like', $l)->orWhere('tags', 'like', $l))->take(6)->get();
            $r['pages'] = Page::published()->where(fn ($w) => $w->where('title', 'like', $l)->orWhere('content', 'like', $l))->take(5)->get();
            $r['faqs'] = Faq::active()->where(fn ($w) => $w->where('question', 'like', $l)->orWhere('answer', 'like', $l))->take(6)->get();
        }

        $this->seo('Search results for "'.$q.'" | ISP Technologies SA');

        return view('search', ['q' => $q, 'r' => $r, 'total' => collect($r)->sum(fn ($c) => $c->count())]);
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }
        $l = $this->like($q);
        $out = [];
        foreach (Service::active()->where('title', 'like', $l)->take(3)->get() as $s) {
            $out[] = ['type' => 'Service', 'title' => $s->title, 'url' => route('services.show', $s->slug), 'icon' => $s->icon ?: 'fa-solid fa-gear'];
        }
        foreach (Product::active()->where(fn ($w) => $w->where('name', 'like', $l)->orWhere('brand', 'like', $l))->take(5)->get() as $p) {
            $out[] = ['type' => 'Product', 'title' => $p->name, 'url' => route('products.show', $p->slug), 'icon' => 'fa-solid fa-box', 'meta' => $p->current_price !== null ? \App\Support\Site::money($p->current_price, $p->currency) : 'Price on request'];
        }
        foreach (NewsPost::published()->where('title', 'like', $l)->take(3)->get() as $n) {
            $out[] = ['type' => 'News', 'title' => $n->title, 'url' => route('news.show', $n->slug), 'icon' => 'fa-solid fa-newspaper'];
        }
        foreach (Page::published()->where('title', 'like', $l)->take(2)->get() as $pg) {
            $out[] = ['type' => 'Page', 'title' => $pg->title, 'url' => route('page', $pg->slug), 'icon' => 'fa-solid fa-file-lines'];
        }

        return response()->json($out);
    }
}
