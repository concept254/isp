@extends('layouts.app')

@section('content')
<x-page-header banner="cart" art="box" title="Your Cart" :crumbs="[['Shop', route('products')], ['Cart']]" icon="fa-solid fa-cart-shopping" />
<x-page-body key="cart" />

<section class="section-tight">
    <div class="wrap">
        @if($cart['lines']->isEmpty())
            <div class="card mx-auto max-w-lg p-12 text-center">
                <i class="fa-solid fa-cart-shopping text-4xl text-ink-300"></i>
                <h2 class="mt-4 text-lg font-semibold">Your cart is empty</h2>
                <p class="mt-1 text-sm text-ink-500">Browse the store and add something you like.</p>
                <a href="{{ route('products') }}" class="btn btn-gold mt-5">Browse products</a>
            </div>
        @else
            <div class="grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <form method="post" action="{{ route('cart.update') }}" class="card overflow-hidden">
                        @csrf
                        <div class="divide-y divide-ink-100">
                            @foreach($cart['lines'] as $l)
                                <div class="flex flex-wrap items-center gap-4 p-4 sm:flex-nowrap">
                                    <a href="{{ route('products.show', $l->product->slug) }}" class="block w-24 shrink-0"><x-img :src="$l->product->image_url" :alt="$l->product->name" class="aspect-[4/3] rounded-lg" /></a>
                                    <div class="min-w-0 flex-1">
                                        <a href="{{ route('products.show', $l->product->slug) }}" class="line-clamp-2 text-sm font-semibold text-ink-900 hover:text-gold-700">{{ $l->product->name }}</a>
                                        <div class="mt-0.5 text-xs text-ink-400">SKU {{ $l->product->sku }} · {{ $l->product->condition }}</div>
                                        <div class="mt-1 text-sm text-ink-600">{{ \App\Support\Site::money($l->unit, $cart['currency']) }} each</div>
                                    </div>
                                    <input type="number" name="qty[{{ $l->product->id }}]" min="0" max="{{ min(99, max(1, $l->product->stock_qty)) }}" value="{{ $l->qty }}" class="input !w-20 text-center" aria-label="Quantity">
                                    <div class="w-28 text-right font-display text-[15px] font-semibold">{{ \App\Support\Site::money($l->total, $cart['currency']) }}</div>
                                    <button type="submit" form="remove-{{ $l->product->id }}" class="text-ink-300 transition hover:text-rose-500" aria-label="Remove"><i class="fa-solid fa-trash-can"></i></button>
                                </div>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-3 bg-ink-50 p-4">
                            <a href="{{ route('products') }}" class="text-sm font-medium text-ink-600 hover:text-gold-700"><i class="fa-solid fa-arrow-left mr-1 text-xs"></i> Continue shopping</a>
                            <button class="btn btn-outline btn-sm"><i class="fa-solid fa-rotate"></i> Update cart</button>
                        </div>
                    </form>
                    @foreach($cart['lines'] as $l)
                        <form id="remove-{{ $l->product->id }}" method="post" action="{{ route('cart.remove') }}" class="hidden">@csrf<input type="hidden" name="product_id" value="{{ $l->product->id }}"></form>
                    @endforeach
                </div>

                <aside class="lg:col-span-4">
                    <div class="card sticky top-24 p-6">
                        <h2 class="text-base font-semibold">Order summary</h2>
                        <dl class="mt-4 space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-ink-500">Items</dt><dd>{{ $cart['count'] }}</dd></div>
                            <div class="flex justify-between"><dt class="text-ink-500">Subtotal</dt><dd class="font-medium">{{ \App\Support\Site::money($cart['subtotal'], $cart['currency']) }}</dd></div>
                            <div class="flex justify-between"><dt class="text-ink-500">Delivery</dt><dd class="text-ink-500">Quoted on invoice</dd></div>
                        </dl>
                        <div class="mt-4 flex items-baseline justify-between border-t border-ink-100 pt-4"><span class="font-semibold">Total</span><span class="font-display text-2xl font-semibold">{{ \App\Support\Site::money($cart['subtotal'], $cart['currency']) }}</span></div>
                        <a href="{{ route('checkout') }}" class="btn btn-gold btn-lg btn-block mt-5">Checkout <i class="fa-solid fa-arrow-right text-xs"></i></a>
                        <p class="mt-3 text-center text-[11px] text-ink-400"><i class="fa-solid fa-lock mr-1"></i>No payment is taken online. We send an invoice and banking details.</p>
                        <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I have items in my cart and would like some help ordering.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-block mt-3"><i class="fa-brands fa-whatsapp"></i> Order via WhatsApp</a>
                    </div>
                </aside>
            </div>
        @endif
    </div>
</section>
@endsection
