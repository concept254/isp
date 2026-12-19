@extends('layouts.app')

@push('head')
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'NewsArticle', 'headline' => $post->title, 'datePublished' => $post->published_at->toIso8601String(), 'dateModified' => $post->updated_at->toIso8601String(), 'author' => ['@type' => 'Organization', 'name' => $post->author], 'image' => [$post->image_url], 'publisher' => ['@type' => 'Organization', 'name' => $site['site_name']], 'description' => $post->excerpt], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<x-page-header banner="article" dynamic art="doc" :seed="$post->id" :image="$post->image" :title="$post->title" :crumbs="array_filter([['Tech news', route('news')], $post->category ? [$post->category->name, route('news.category', $post->category->slug)] : null, ['Article']])" icon="fa-solid fa-newspaper">
    <div class="mt-4 flex flex-wrap items-center gap-4 text-xs text-ink-300">
        @if($post->category)<span class="badge badge-gold"><i class="{{ $post->category->icon }}"></i> {{ $post->category->name }}</span>@endif
        <span><i class="fa-regular fa-calendar mr-1.5"></i>{{ $post->published_at->format('d F Y') }}</span>
        <span><i class="fa-regular fa-user mr-1.5"></i>{{ $post->author }}</span>
        <span><i class="fa-regular fa-clock mr-1.5"></i>{{ $post->reading_time }} min read</span>
        <span><i class="fa-regular fa-eye mr-1.5"></i>{{ number_format($post->views) }} views</span>
    </div>
</x-page-header>

<section class="section-tight">
    <div class="wrap grid gap-10 lg:grid-cols-12">
        <article class="lg:col-span-8">
            <x-img :src="$post->image_url" :alt="$post->title" eager class="mb-8 aspect-[16/8] rounded-2xl" :fallback="route('art', ['kind' => $post->icon ?: 'chip', 'seed' => $post->id])" />
            <p class="mb-6 border-l-4 border-gold-500 pl-4 text-[16px] font-medium leading-relaxed text-ink-700">{{ $post->excerpt }}</p>
            <div class="prose-isp">{!! $post->body !!}</div>

            @if($post->tag_list)
                <div class="mt-8 flex flex-wrap items-center gap-2"><span class="text-xs font-semibold text-ink-500">Tags:</span>@foreach($post->tag_list as $t)<a href="{{ route('news', ['q' => $t]) }}" class="tag hover:text-gold-700">#{{ $t }}</a>@endforeach</div>
            @endif

            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-ink-100 pt-6">
                <span class="text-sm font-semibold text-ink-700">Share:</span>
                <a target="_blank" rel="noopener" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" class="flex h-9 w-9 items-center justify-center rounded-lg bg-ink-100 text-ink-600 hover:bg-gold-500 hover:text-ink-900" aria-label="Share on LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                <a target="_blank" rel="noopener" href="https://x.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" class="flex h-9 w-9 items-center justify-center rounded-lg bg-ink-100 text-ink-600 hover:bg-gold-500 hover:text-ink-900" aria-label="Share on X"><i class="fa-brands fa-x-twitter"></i></a>
                <a target="_blank" rel="noopener" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" class="flex h-9 w-9 items-center justify-center rounded-lg bg-ink-100 text-ink-600 hover:bg-gold-500 hover:text-ink-900" aria-label="Share on Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                <a target="_blank" rel="noopener" href="{{ \App\Support\Site::whatsapp($post->title.' '.url()->current()) }}" class="flex h-9 w-9 items-center justify-center rounded-lg bg-ink-100 text-ink-600 hover:bg-[#25d366] hover:text-white" aria-label="Share on WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
            </div>
        </article>

        <aside class="space-y-6 lg:col-span-4">
            <div class="dark-surface rounded-2xl p-6">
                <div class="bg-grid absolute inset-0"></div>
                <div class="relative">
                    <span class="icon-tile-gold"><i class="fa-solid fa-shield-halved"></i></span>
                    <h3 class="mt-4 text-lg font-semibold text-white">Retiring IT equipment?</h3>
                    <p class="mt-2 text-sm text-ink-300">We collect, securely erase, report on and remarket your assets.</p>
                    <a href="{{ route('contact') }}" class="btn btn-gold mt-4 btn-block">Get a free quote</a>
                </div>
            </div>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">Categories</h3>
                <ul class="space-y-1 text-[13px]">@foreach($categories as $c)<li><a href="{{ route('news.category', $c->slug) }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-ink-600 hover:bg-ink-50"><span><i class="{{ $c->icon }} mr-2 w-4 text-center text-gold-600"></i>{{ $c->name }}</span><span class="text-[11px] opacity-70">{{ $c->posts_count }}</span></a></li>@endforeach</ul>
            </div>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">Most read</h3>
                <ul class="space-y-4">@foreach($popular as $i => $p)<li class="flex gap-3"><span class="font-mono text-lg font-bold text-gold-500">{{ $i + 1 }}</span><a href="{{ route('news.show', $p->slug) }}" class="line-clamp-2 text-[13px] font-medium leading-snug text-ink-800 hover:text-gold-700">{{ $p->title }}</a></li>@endforeach</ul>
            </div>
        </aside>
    </div>
</section>

<section class="section-tight bg-ink-50">
    <div class="wrap">
        <x-section-title eyebrow="Keep reading" title="Related articles" />
        <div class="grid gap-5 md:grid-cols-3">@foreach($related as $n)@include('partials.news-card', ['n' => $n])@endforeach</div>
    </div>
</section>
@endsection
