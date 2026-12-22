@extends('layouts.app')

@php
    $f = request();
    $activeBrands = array_filter((array) $f->query('brand'));
    $activeConds = array_filter((array) $f->query('condition'));
    $route = $specialsOnly ? 'specials' : 'products';
    $hasFilters = $f->filled('q') || $f->filled('category') || $f->filled('min') || $f->filled('max') || $activeBrands || $activeConds || $f->boolean('instock') || $f->boolean('onsale');
@endphp

@section('content')
<x-page-header :banner="$specialsOnly ? 'specials' : 'shop'" dynamic art="laptop" :title="$specialsOnly ? 'Specials' : ($category->name ?? 'Tech Store')" :crumbs="$specialsOnly ? [['Specials']] : array_filter([['Shop', $category ? route('products') : null], $category ? [$category->name] : null])"
    :icon="$specialsOnly ? 'fa-solid fa-fire' : ($category->icon ?? 'fa-solid fa-store')"
    :intro="$specialsOnly ? 'Limited-stock deals on refurbished and new technology. When they are gone, they are gone.' : ($category->description ?? 'Business-grade laptops, desktops, monitors, servers, networking and storage: tested, data-sanitised and ready to work.')" />
<x-page-body key="shop" />

<section class="section-tight">
    <div class="wrap">
        {{-- toolbar --}}
        <div class="mb-6 flex flex-wrap items-center gap-3">
            <button type="button" data-toggle="#filters" class="btn btn-dark btn-sm lg:hidden"><i class="fa-solid fa-sliders"></i> Filters</button>
            <form action="{{ route($route) }}" method="get" class="relative min-w-[200px] flex-1" data-no-spin>
                @foreach($f->except(['q', 'page']) as $k => $v)@if(is_array($v))@foreach($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach @else<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
                <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-ink-400"></i>
                <input type="search" name="q" value="{{ $f->query('q') }}" placeholder="Search products by name, brand or SKU..." class="input !py-2.5 pl-9">
            </form>
            <form action="{{ route($route) }}" method="get" class="flex items-center gap-2" data-no-spin>
                @foreach($f->except(['sort', 'page']) as $k => $v)@if(is_array($v))@foreach($v as $vv)<input type="hidden" name="{{ $k }}[]" value="{{ $vv }}">@endforeach @else<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif @endforeach
                <label class="hidden text-xs font-medium text-ink-500 sm:block" for="sort">Sort</label>
                <select id="sort" name="sort" class="input !w-auto !py-2 text-[13px]" onchange="this.form.submit()">
                    @foreach(['' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name A-Z'] as $k => $l)<option value="{{ $k }}" @selected($f->query('sort', '') === $k)>{{ $l }}</option>@endforeach
                </select>
            </form>
            <span class="ml-auto text-xs text-ink-400">{{ $products->total() }} of {{ $totalAll }} products</span>
        </div>

        <div class="grid gap-8 lg:grid-cols-12">
            {{-- sidebar --}}
            <aside id="filters" data-esc class="fixed inset-0 z-[85] hidden bg-ink-950/60 lg:static lg:z-auto lg:block lg:bg-transparent lg:col-span-3">
                <div class="absolute inset-0 lg:hidden" data-close="#filters"></div>
                <form action="{{ route($route) }}" method="get" class="absolute inset-y-0 left-0 w-[85%] max-w-xs space-y-6 overflow-y-auto bg-white p-5 lg:static lg:w-auto lg:max-w-none lg:overflow-visible lg:rounded-2xl lg:border lg:border-ink-100 lg:shadow-card lg:sticky lg:top-24" data-no-spin>
                    <div class="flex items-center justify-between lg:hidden"><b class="text-sm">Filters</b><button type="button" data-close="#filters" class="text-ink-500"><i class="fa-solid fa-xmark"></i></button></div>
                    @if($f->filled('q'))<input type="hidden" name="q" value="{{ $f->query('q') }}">@endif
                    @if($f->filled('sort'))<input type="hidden" name="sort" value="{{ $f->query('sort') }}">@endif

                    <div>
                        <h3 class="mb-3 text-xs font-semibold uppercase tracking-[.15em] text-ink-900">Categories</h3>
                        <ul class="space-y-1 text-[13px]">
                            <li><a href="{{ route($route, $f->except(['category', 'page'])) }}" class="flex items-center justify-between rounded-lg px-3 py-2 {{ !$category ? 'bg-ink-900 text-gold-300' : 'text-ink-600 hover:bg-ink-50' }}"><span><i class="fa-solid fa-border-all mr-2 w-4 text-center"></i>All products</span><span class="text-[11px] opacity-70">{{ $totalAll }}</span></a></li>
                            @foreach($categories as $c)
                                <li><a href="{{ route($route, array_merge($f->except(['category', 'page']), ['category' => $c->slug])) }}" class="flex items-center justify-between rounded-lg px-3 py-2 {{ $category && $category->id === $c->id ? 'bg-ink-900 text-gold-300' : 'text-ink-600 hover:bg-ink-50' }}"><span><i class="{{ $c->icon }} mr-2 w-4 text-center"></i>{{ $c->name }}</span><span class="text-[11px] opacity-70">{{ $c->products_count }}</span></a></li>
                            @endforeach
                        </ul>
                        @if($category)<input type="hidden" name="category" value="{{ $category->slug }}">@endif
                    </div>

                    <div>
                        <h3 class="mb-3 text-xs font-semibold uppercase tracking-[.15em] text-ink-900">Region</h3>
                        <div class="flex flex-wrap gap-1.5">
                            @foreach([[null, 'All'], ['za', 'South Africa'], ['mz', 'Mozambique']] as [$rv, $rl])
                                <a href="{{ route($route, array_merge($f->except(['region', 'min', 'max', 'page']), $rv ? ['region' => $rv] : [])) }}" class="tag {{ ($f->query('region') ?: null) === $rv ? '!bg-ink-900 !text-gold-300' : 'hover:text-gold-700' }}">{{ $rl }}</a>
                            @endforeach
                        </div>
                        @if($f->query('region'))<input type="hidden" name="region" value="{{ $f->query('region') }}">@endif
                    </div>

                    @php $mz = $f->query('region') === 'mz'; @endphp
                    <div>
                        <h3 class="mb-3 text-xs font-semibold uppercase tracking-[.15em] text-ink-900">Price ({{ $mz ? 'MZN' : 'ZAR' }})</h3>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min" min="0" value="{{ $f->query('min') }}" placeholder="Min" class="input !py-2 text-[13px]">
                            <span class="text-ink-300">–</span>
                            <input type="number" name="max" min="0" value="{{ $f->query('max') }}" placeholder="{{ number_format($priceMax) }}" class="input !py-2 text-[13px]">
                        </div>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach(($mz ? [[0, 5000, 'Under MT 5k'], [5000, 15000, 'MT 5k – 15k'], [15000, 40000, 'MT 15k – 40k'], [40000, '', 'MT 40k+']] : [[0, 2000, 'Under R2k'], [2000, 5000, 'R2k – R5k'], [5000, 10000, 'R5k – R10k'], [10000, '', 'R10k+']]) as [$a, $b, $l])
                                <a href="{{ route($route, array_merge($f->except(['min', 'max', 'page']), ['min' => $a ?: null, 'max' => $b ?: null])) }}" class="tag hover:text-gold-700">{{ $l }}</a>
                            @endforeach
                        </div>
                    </div>

                    @if($brandList->count())
                    <div>
                        <h3 class="mb-3 text-xs font-semibold uppercase tracking-[.15em] text-ink-900">Brand</h3>
                        <div class="max-h-48 space-y-2 overflow-y-auto pr-1 text-[13px]">
                            @foreach($brandList as $b)
                                <label class="flex cursor-pointer items-center justify-between gap-2"><span class="flex items-center gap-2"><input type="checkbox" name="brand[]" value="{{ $b->brand }}" @checked(in_array($b->brand, $activeBrands)) class="h-4 w-4 rounded border-ink-300 accent-[#f5b301]">{{ $b->brand }}</span><span class="text-[11px] text-ink-400">{{ $b->c }}</span></label>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <div>
                        <h3 class="mb-3 text-xs font-semibold uppercase tracking-[.15em] text-ink-900">Condition</h3>
                        <div class="space-y-2 text-[13px]">
                            @foreach(['New', 'Refurbished', 'Licence'] as $c)
                                <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="condition[]" value="{{ $c }}" @checked(in_array($c, $activeConds)) class="h-4 w-4 rounded border-ink-300 accent-[#f5b301]">{{ $c }}</label>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-2 text-[13px]">
                        <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="instock" value="1" @checked($f->boolean('instock')) class="h-4 w-4 rounded accent-[#f5b301]">In stock only</label>
                        <label class="flex cursor-pointer items-center gap-2"><input type="checkbox" name="onsale" value="1" @checked($f->boolean('onsale')) class="h-4 w-4 rounded accent-[#f5b301]">On special</label>
                    </div>

                    <div class="flex gap-2">
                        <button class="btn btn-gold flex-1">Apply</button>
                        @if($hasFilters)<a href="{{ route($route) }}" class="btn btn-outline">Reset</a>@endif
                    </div>
                </form>
            </aside>

            {{-- products --}}
            <div class="lg:col-span-9">
                @if($hasFilters)
                    <div class="mb-4 flex flex-wrap items-center gap-2 text-xs">
                        <span class="text-ink-400">Active filters:</span>
                        @if($f->filled('q'))<span class="badge badge-dark">“{{ $f->query('q') }}”</span>@endif
                        @if($category)<span class="badge badge-dark">{{ $category->name }}</span>@endif
                        @foreach($activeBrands as $b)<span class="badge badge-dark">{{ $b }}</span>@endforeach
                        @foreach($activeConds as $b)<span class="badge badge-dark">{{ $b }}</span>@endforeach
                        @if($f->filled('min') || $f->filled('max'))<span class="badge badge-dark">R{{ $f->query('min', 0) }} – {{ $f->filled('max') ? 'R'.$f->query('max') : 'up' }}</span>@endif
                        <a href="{{ route($route) }}" class="font-semibold text-gold-700 hover:underline">Clear all</a>
                    </div>
                @endif

                @if($products->isEmpty())
                    <div class="card p-12 text-center">
                        <i class="fa-solid fa-box-open text-4xl text-ink-300"></i>
                        <h3 class="mt-4 text-lg font-semibold">No products match your filters</h3>
                        <p class="mt-1 text-sm text-ink-500">Try removing a filter, or tell us what you need and we will source it.</p>
                        <div class="mt-5 flex justify-center gap-3"><a href="{{ route($route) }}" class="btn btn-dark">Reset filters</a><a href="{{ route('contact') }}" class="btn btn-gold">Request an item</a></div>
                    </div>
                @else
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach($products as $p)@include('partials.product-card', ['p' => $p])@endforeach
                    </div>
                    {{ $products->links() }}
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
