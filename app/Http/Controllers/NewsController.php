<?php

namespace App\Http\Controllers;

use App\Models\NewsCategory;
use App\Models\NewsPost;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    private function sidebar(): array
    {
        return [
            'categories' => NewsCategory::withCount(['posts' => fn ($q) => $q->published()])->orderBy('sort')->get(),
            'popular' => NewsPost::published()->orderByDesc('views')->take(5)->get(),
        ];
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $posts = NewsPost::published()->with('category')
            ->when($q, fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%$q%")->orWhere('excerpt', 'like', "%$q%")->orWhere('tags', 'like', "%$q%")->orWhere('body', 'like', "%$q%");
            }))
            ->latest('published_at')->paginate(9)->withQueryString();

        $this->seo('Tech News & Insights | ISP Technologies SA', 'Technology news, data security guidance, e-waste insights and IT asset management advice from the ISP Technologies team.');

        return view('news.index', $this->sidebar() + [
            'posts' => $posts,
            'hero' => ($q || $request->query('page', 1) > 1) ? collect() : NewsPost::published()->with('category')->orderByDesc('is_featured')->latest('published_at')->take(5)->get(),
            'q' => $q, 'activeCategory' => null,
        ]);
    }

    public function category(string $slug)
    {
        $cat = NewsCategory::where('slug', $slug)->firstOrFail();
        $posts = NewsPost::published()->with('category')->where('news_category_id', $cat->id)->latest('published_at')->paginate(9);
        $this->seo($cat->name.' News | ISP Technologies SA', 'Latest '.$cat->name.' articles from ISP Technologies SA.');

        return view('news.index', $this->sidebar() + ['posts' => $posts, 'hero' => collect(), 'q' => '', 'activeCategory' => $cat]);
    }

    public function show(string $slug)
    {
        $post = NewsPost::published()->with('category')->where('slug', $slug)->firstOrFail();
        $post->increment('views');
        $related = NewsPost::published()->where('id', '!=', $post->id)->where('news_category_id', $post->news_category_id)->latest('published_at')->take(3)->get();
        if ($related->count() < 3) {
            $related = $related->merge(NewsPost::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get())->unique('id')->take(3);
        }
        $this->seo($post->meta_title ?: $post->title, $post->meta_description ?: $post->excerpt, $post->image_url);

        return view('news.show', $this->sidebar() + ['post' => $post, 'related' => $related]);
    }
}
