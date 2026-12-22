@extends('layouts.app')

@php
    $price = $product->current_price;
    $off = $product->on_sale ? round(($product->price - $product->sale_price) / $product->price * 100) : 0;
    $wa = \App\Support\Site::whatsapp('Hi ISP Technologies, I am interested in: '.$product->name.' (SKU '.$product->sku.') '.url()->current());
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode(array_filter([
    '@context' => 'https://schema.org', '@type' => 'Product', 'name' => $product->name, 'sku' => $product->sku,
    'brand' => $product->brand ? ['@type' => 'Brand', 'name' => $product->brand] : null,
    'description' => $product->short, 'image' => $product->image_url,
    'offers' => $price !== null ? ['@type' => 'Offer', 'priceCurrency' => $product->currency, 'price' => number_format($price, 2, '.', ''), 'availability' => $product->in_stock ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock', 'url' => url()->current()] : null,
]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<x-page-header banner="product" dynamic art="chip" :seed="$product->id" :image="$product->image" :title="$product->name" :crumbs="array_filter([['Shop', route('products')], $product->category ? [$product->category->name, route('products', ['category' => $product->category->slug])] : null, [\Illuminate\Support\Str::limit($product->name, 40)]])" icon="fa-solid fa-box" />

<section class="section-tight">
    <div class="wrap grid gap-10 lg:grid-cols-2">
        <div class="relative">
            <x-img :src="$product->image_url" :alt="$product->name" eager class="aspect-[4/3] rounded-2xl border border-ink-100 shadow-card" :fallback="route('art', ['kind' => $product->category?->art_kind ?? 'chip', 'seed' => $product->id])" />
            <div class="absolute left-4 top-4 flex flex-col items-start gap-1.5">
                @if($off)<span class="badge badge-gold shadow"><i class="fa-solid fa-fire"></i> {{ $off }}% off</span>@endif
                <span class="badge badge-dark">{{ $product->condition }}</span>
            </div>
        </div>

        <div>
            <div class="flex flex-wrap items-center gap-2 text-xs">
                @if($product->category)<a href="{{ route('products', ['category' => $product->category->slug]) }}" class="badge badge-grey hover:bg-gold-100"><i class="{{ $product->category->icon }}"></i> {{ $product->category->name }}</a>@endif
                @if($product->brand)<span class="tag">{{ $product->brand }}</span>@endif
                <span class="text-ink-400">SKU {{ $product->sku }}</span>
            </div>
            <h2 class="mt-3 text-2xl font-semibold leading-snug">{{ $product->name }}</h2>
            <p class="mt-3 text-[14.5px] leading-relaxed text-ink-500">{{ $product->short }}</p>

            <div class="mt-5 flex items-end gap-3 border-y border-ink-100 py-5">
                @if($price !== null)
                    @php [$main, $conv] = \App\Support\Site::shown($price, $product->currency); @endphp
                    <div class="font-display text-3xl font-semibold text-ink-900">{{ $main }}</div>
                    @if($conv)<span class="pb-1 text-sm text-ink-500">Priced at {{ \App\Support\Site::money($price, $product->currency) }}. Checkout is in {{ $product->currency }}.</span>
                    @elseif($product->on_sale)<div class="pb-1 text-sm text-ink-400 line-through">{{ \App\Support\Site::money($product->price, $product->currency) }}</div>@endif
                    <span class="pb-1 text-xs text-ink-400">{{ $product->currency === 'ZAR' ? 'incl. VAT where applicable' : 'taxes included, delivery fee extra' }}</span>
                @else
                    <div class="font-display text-2xl font-semibold text-ink-900"><i class="fa-solid fa-tag mr-1 text-gold-600"></i>Price on request</div>
                @endif
            </div>

            <div class="mt-4 flex items-center gap-2 text-sm">
                @if($product->in_stock)
                    <span class="badge badge-green"><i class="fa-solid fa-circle-check"></i> In stock</span>
                    <span class="text-ink-500">{{ $product->stock_qty }} available</span>
                @else
                    <span class="badge badge-red"><i class="fa-solid fa-circle-xmark"></i> Out of stock</span>
                    <span class="text-ink-500">Ask us about the next delivery</span>
                @endif
            </div>

            <div class="mt-6 space-y-3">
                @if($price !== null && $product->in_stock)
                    <div class="flex flex-wrap items-stretch gap-3">
                        <div class="inline-flex items-center overflow-hidden rounded-lg border border-ink-200 bg-white">
                            <button type="button" data-qty-step="-1" data-target="#qty" class="px-3.5 text-ink-600 hover:bg-ink-50" aria-label="Decrease"><i class="fa-solid fa-minus text-xs"></i></button>
                            <input id="qty" type="number" min="1" max="{{ min(99, $product->stock_qty) }}" value="1" class="w-12 border-x border-ink-200 py-2.5 text-center text-sm focus:outline-none">
                            <button type="button" data-qty-step="1" data-target="#qty" class="px-3.5 text-ink-600 hover:bg-ink-50" aria-label="Increase"><i class="fa-solid fa-plus text-xs"></i></button>
                        </div>
                        <button type="button" data-add-cart="{{ $product->id }}" data-qty-input="#qty" data-url="{{ route('cart.add') }}" class="btn btn-gold btn-lg flex-1"><i class="fa-solid fa-cart-plus"></i> Add to cart</button>
                    </div>
                @endif
                <div class="grid gap-3 sm:grid-cols-2">
                    <a href="#enquire" class="btn btn-dark btn-lg"><i class="fa-solid fa-envelope"></i> {{ $price === null ? 'Request price' : 'Ask a question' }}</a>
                    <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><i class="fa-brands fa-whatsapp text-base"></i> WhatsApp us</a>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-3 gap-3 text-center text-[11px] text-ink-500">
                @foreach([['fa-solid fa-shield-halved','Data-sanitised'],['fa-solid fa-microscope','Tested & graded'],['fa-solid fa-truck-fast','Delivery available']] as [$ic,$t])
                    <div class="rounded-xl bg-ink-50 p-3"><i class="{{ $ic }} text-base text-gold-600"></i><div class="mt-1.5 font-medium">{{ $t }}</div></div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="section-tight">
    <div class="wrap grid gap-8 lg:grid-cols-12">
        <div class="lg:col-span-8" data-tabs>
            <div class="flex gap-6 border-b border-ink-100 text-sm font-semibold text-ink-400">
                <button data-tab="desc" class="-mb-px border-b-2 border-gold-500 pb-3 text-ink-900">Description</button>
                <button data-tab="specs" class="-mb-px border-b-2 border-transparent pb-3 hover:text-ink-900">Specifications</button>
                <button data-tab="ship" class="-mb-px border-b-2 border-transparent pb-3 hover:text-ink-900">Delivery &amp; returns</button>
            </div>
            <div class="pt-6">
                <div data-panel="desc" class="prose-isp">{!! $product->description !!}</div>
                <div data-panel="specs" class="hidden">
                    @if($product->specs)
                        <dl class="divide-y divide-ink-100 overflow-hidden rounded-xl border border-ink-100 text-[14px]">
                            @foreach($product->specs as $k => $v)<div class="grid grid-cols-3 gap-4 px-4 py-3 even:bg-ink-50/60"><dt class="font-medium text-ink-500">{{ $k }}</dt><dd class="col-span-2 text-ink-800">{{ $v }}</dd></div>@endforeach
                            <div class="grid grid-cols-3 gap-4 px-4 py-3"><dt class="font-medium text-ink-500">Condition</dt><dd class="col-span-2 text-ink-800">{{ $product->condition }}</dd></div>
                        </dl>
                    @else<p class="text-sm text-ink-500">Contact us for full specifications.</p>@endif
                </div>
                <div data-panel="ship" class="prose-isp hidden">
                    <p>Orders are confirmed by our team, who send an invoice and banking details. Once payment reflects, we arrange courier delivery, or you can collect from our Johannesburg facility by appointment.</p>
                    <p>If an item is faulty or not as described, contact us within 7 days of receipt. Read the full <a href="{{ route('page', 'delivery-and-returns') }}">delivery &amp; returns policy</a>.</p>
                </div>
            </div>
        </div>

        <aside id="enquire" class="scroll-mt-28 lg:col-span-4">
            <div class="card p-6">
                <h3 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-envelope text-gold-600"></i> {{ $price === null ? 'Request a price' : 'Enquire about this product' }}</h3>
                <p class="mb-4 mt-1 text-[13px] text-ink-500">We will reply with a quote and availability, usually within one business day.</p>
                @include('partials.enquiry-form', ['type' => $price === null ? 'price' : 'product', 'product' => $product, 'placeholder' => 'Quantity needed, delivery location and any specific requirements.', 'button' => $price === null ? 'Request price' : 'Send enquiry'])
            </div>
        </aside>
    </div>
</section>

@if($related->count())
<section class="section-tight bg-ink-50">
    <div class="wrap">
        <x-section-title eyebrow="More like this" title="Related products" />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach($related as $p)@include('partials.product-card', ['p' => $p])@endforeach</div>
    </div>
</section>
@endif
@endsection
