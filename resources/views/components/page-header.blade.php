@props(['title', 'intro' => null, 'crumbs' => [], 'icon' => null, 'banner' => 'page', 'image' => null, 'dynamic' => false, 'art' => 'chip', 'seed' => 1])
@php
    // Admin-editable header: banner row (Admin > Page Header Images). Static pages may also override title/intro.
    $b = \App\Support\Site::banner($banner);
    $title = (! $dynamic && $b->title) ? $b->title : $title;
    $intro = (! $dynamic && $b->intro) ? $b->intro : $intro;
    // Priority: the record's own image (service, article, product...) > page banner > generated artwork.
    $own = $image && ! str_starts_with($image, 'art:') ? $image : null;
    $pick = $own ?: ($b->image ?: ($image ?: null));
    $bg = \App\Support\Media::url($pick, $art, $seed);
    $fallback = route('art', ['kind' => $art, 'seed' => $seed]);
    $ov = max(0, min(100, $b->overlay)) / 100;
    $crumbs = array_values(array_filter($crumbs));
    $ld = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => array_merge(
        [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => route('home')]],
        collect($crumbs)->values()->map(fn ($c, $i) => array_filter(['@type' => 'ListItem', 'position' => $i + 2, 'name' => $c[0], 'item' => $c[1] ?? null]))->all()
    )];
@endphp
<section class="dark-surface" data-page-header>
    <div class="img-wrap absolute inset-0 !bg-ink-950"><span class="img-spinner"></span>
        <img src="{{ $bg }}" alt="" class="h-full w-full object-cover" data-fallback="{{ $fallback }}">
    </div>
    <div class="absolute inset-0 bg-gradient-to-r from-ink-950 via-ink-900 to-ink-800" style="opacity: {{ $ov }}"></div>
    <div class="bg-grid absolute inset-0 opacity-60"></div>
    <svg class="pointer-events-none absolute -right-10 -top-24 h-[420px] w-[420px]" viewBox="0 0 200 200" fill="none" aria-hidden="true">
        <path d="M40 20A120 120 0 0 1 180 160" stroke="#f5b301" stroke-opacity=".5" stroke-width="3" stroke-linecap="round"/>
        <path d="M40 -4A144 144 0 0 1 204 160" stroke="#f5b301" stroke-opacity=".3" stroke-width="4" stroke-linecap="round"/>
        <path d="M40 -28A168 168 0 0 1 228 160" stroke="#f5b301" stroke-opacity=".18" stroke-width="5" stroke-linecap="round"/>
    </svg>
    <div class="wrap relative py-12 md:py-16">
        <nav class="mb-4 flex flex-wrap items-center gap-2 text-xs text-ink-300" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-gold-300"><i class="fa-solid fa-house"></i><span class="sr-only">Home</span></a>
            @foreach($crumbs as $c)
                <i class="fa-solid fa-chevron-right text-[8px] text-ink-500"></i>
                @if(!empty($c[1]))<a href="{{ $c[1] }}" class="hover:text-gold-300">{{ $c[0] }}</a>@else<span class="text-gold-300" aria-current="page">{{ $c[0] }}</span>@endif
            @endforeach
        </nav>
        <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        <div class="flex items-start gap-4">
            @if($icon)<span class="icon-tile-gold mt-1 hidden shrink-0 sm:inline-flex"><i class="{{ $icon }}"></i></span>@endif
            <div>
                <h1 class="text-2xl font-semibold text-white md:text-[2.1rem]">{{ $title }}</h1>
                @if($intro)<p class="mt-3 max-w-2xl text-[15px] leading-relaxed text-ink-300">{{ $intro }}</p>@endif
                {{ $slot }}
            </div>
        </div>
    </div>
</section>
