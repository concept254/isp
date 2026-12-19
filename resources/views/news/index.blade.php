@extends('layouts.app')

@section('content')
@if($hero->count() >= 2)
    <div data-vue="NewsHero" data-props="{{ json_encode(["posts" => $hero->map(fn ($p) => ["title" => $p->title, "excerpt" => \Illuminate\Support\Str::limit($p->excerpt, 150), "url" => route("news.show", $p->slug), "image" => $p->image_url, "category" => $p->category?->name, "icon" => $p->category?->icon, "date" => $p->published_at->format("d M Y"), "read" => $p->reading_time])->values()]) }}">
        <section class="dark-surface"><div class="wrap flex min-h-[420px] items-center justify-center"><span class="spinner text-gold-500" style="width:28px;height:28px"></span></div></section>
    </div>
@else
    <x-page-header banner="news" art="cloud" :title="$activeCategory ? $activeCategory->name : 'Tech News & Insights'" :crumbs="array_filter([['Tech news', $activeCategory ? route('news') : null], $activeCategory ? [$activeCategory->name] : null])" icon="fa-solid fa-newspaper"
        intro="Technology news, data security guidance, e-waste insights and IT asset management advice." />
<x-page-body key="news" />
@endif

<section class="section-tight">
    <div class="wrap grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-xl font-semibold">@if($q)Results for “{{ $q }}”@elseif($activeCategory){{ $activeCategory->name }}@else Latest articles @endif</h2>
                <span class="text-xs text-ink-400">{{ $posts->total() }} article(s)</span>
            </div>
            @if($posts->isEmpty())
                <div class="card p-12 text-center"><i class="fa-solid fa-newspaper text-3xl text-ink-300"></i><p class="mt-3 text-ink-500">No articles found.</p><a href="{{ route('news') }}" class="btn btn-gold mt-4">Back to all news</a></div>
            @else
                <div class="grid gap-5 sm:grid-cols-2">
                    @foreach($posts as $n)@include('partials.news-card', ['n' => $n])@endforeach
                </div>
                {{ $posts->links() }}
            @endif
        </div>

        <aside class="space-y-6 lg:col-span-4">
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">Search articles</h3>
                <form action="{{ route('news') }}" method="get" class="relative" data-no-spin>
                    <input type="search" name="q" value="{{ $q }}" placeholder="Search tech news..." class="input pr-10">
                    <button class="absolute right-3 top-1/2 -translate-y-1/2 text-ink-400 hover:text-gold-700" aria-label="Search"><i class="fa-solid fa-magnifying-glass"></i></button>
                </form>
            </div>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">Categories</h3>
                <ul class="space-y-1 text-[13px]">
                    <li><a href="{{ route('news') }}" class="flex items-center justify-between rounded-lg px-3 py-2 {{ !$activeCategory ? 'bg-ink-900 text-gold-300' : 'text-ink-600 hover:bg-ink-50' }}"><span><i class="fa-solid fa-layer-group mr-2 w-4 text-center"></i>All articles</span></a></li>
                    @foreach($categories as $c)
                        <li><a href="{{ route('news.category', $c->slug) }}" class="flex items-center justify-between rounded-lg px-3 py-2 {{ $activeCategory && $activeCategory->id === $c->id ? 'bg-ink-900 text-gold-300' : 'text-ink-600 hover:bg-ink-50' }}"><span><i class="{{ $c->icon }} mr-2 w-4 text-center"></i>{{ $c->name }}</span><span class="text-[11px] opacity-70">{{ $c->posts_count }}</span></a></li>
                    @endforeach
                </ul>
            </div>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">Most read</h3>
                <ul class="space-y-4">
                    @foreach($popular as $i => $p)
                        <li class="flex gap-3"><span class="font-mono text-lg font-bold text-gold-500">{{ $i + 1 }}</span><div><a href="{{ route('news.show', $p->slug) }}" class="line-clamp-2 text-[13px] font-medium leading-snug text-ink-800 hover:text-gold-700">{{ $p->title }}</a><div class="mt-0.5 text-[11px] text-ink-400">{{ $p->published_at->format('d M Y') }}</div></div></li>
                    @endforeach
                </ul>
            </div>
            <div class="dark-surface rounded-2xl p-5">
                <div class="bg-grid absolute inset-0"></div>
                <div class="relative">
                    <h3 class="text-base font-semibold text-white">Get new articles by email</h3>
                    <form data-subscribe action="{{ route('subscribe') }}" method="post" class="mt-3 space-y-2">@csrf<input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off"><input type="email" name="email" required placeholder="Email address" class="w-full rounded-lg border border-white/10 bg-white/5 px-3 py-2.5 text-sm text-white placeholder:text-ink-400 focus:border-gold-500 focus:outline-none"><button class="btn btn-gold btn-block">Subscribe</button></form>
                </div>
            </div>
        </aside>
    </div>
</section>
@endsection
