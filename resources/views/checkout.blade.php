@extends('layouts.app')

@section('content')
<x-page-header banner="checkout" art="lock" title="Checkout" :crumbs="[['Shop', route('products')], ['Cart', route('cart')], ['Checkout']]" icon="fa-solid fa-lock" />
<x-page-body key="checkout" />

<section class="section-tight">
    <div class="wrap">
        <form method="post" action="{{ route('checkout.store') }}" class="grid gap-8 lg:grid-cols-12">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
            <div class="space-y-6 lg:col-span-7">
                @if($errors->any())<div class="alert alert-error"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><div>Please fix the highlighted fields below.</div></div>@endif
                <div class="card p-6">
                    <h2 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-user text-gold-600"></i> Your details</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div><label class="label" for="name">Full name *</label><input id="name" name="name" required class="input" value="{{ old('name', $user?->name) }}">@error('name')<p class="error">{{ $message }}</p>@enderror</div>
                        <div><label class="label" for="email">Email * <span class="font-normal text-ink-400">(your order copy is sent here)</span></label><input id="email" type="email" name="email" required class="input" value="{{ old('email', $user?->email) }}">@error('email')<p class="error">{{ $message }}</p>@enderror</div>
                        <div><label class="label" for="phone">Phone / WhatsApp *</label><input id="phone" name="phone" required class="input" value="{{ old('phone', $user?->phone) }}">@error('phone')<p class="error">{{ $message }}</p>@enderror</div>
                        <div><label class="label" for="company">Company</label><input id="company" name="company" class="input" value="{{ old('company', $user?->company) }}"></div>
                    </div>
                </div>
                <div class="card p-6">
                    <h2 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-truck text-gold-600"></i> Delivery</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2"><label class="label" for="address">Street address</label><input id="address" name="address" class="input" value="{{ old('address') }}"></div>
                        <div><label class="label" for="city">City</label><input id="city" name="city" class="input" value="{{ old('city') }}"></div>
                        <div><label class="label" for="country">Country</label><input id="country" name="country" class="input" value="{{ old('country', 'South Africa') }}"></div>
                        <div class="sm:col-span-2">
                            <span class="label">How would you like to pay?</span>
                            <div class="grid gap-2 sm:grid-cols-2">
                                @foreach(config('shop.payment_methods') as $key => $m)
                                    @continue(! in_array($cart['currency'], $m['currencies']))
                                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-ink-200 bg-white px-4 py-3 text-sm transition hover:border-gold-400 has-[:checked]:border-gold-500 has-[:checked]:bg-gold-50">
                                        <input type="radio" name="payment_choice" value="{{ $key }}" class="accent-gold-500" @checked(old('payment_choice', $loop->first ? $key : '') === $key)>
                                        <i class="{{ $m['icon'] }} w-5 text-gold-600"></i><span class="font-medium text-ink-800">{{ $m['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                            <p class="mt-2 text-xs text-ink-500">Our team confirms your order and sends payment instructions. Nothing is charged online at this stage.</p>
                        </div>
                        <div class="sm:col-span-2"><label class="label" for="notes">Order notes</label><textarea id="notes" name="notes" class="input" placeholder="Delivery instructions, VAT invoice details, etc.">{{ old('notes') }}</textarea></div>
                    </div>
                </div>
                <div class="card p-6">
                    <h2 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-credit-card text-gold-600"></i> Payment</h2>
                    <label class="mt-4 flex items-start gap-3 rounded-xl border-2 border-gold-500 bg-gold-50/50 p-4">
                        <input type="radio" checked class="mt-1 accent-[#f5b301]">
                        <span><b class="text-sm">{{ $gateway->label() }}</b><span class="mt-1 block text-[13px] text-ink-500">Your order goes straight to our team. We confirm stock and email you an invoice with banking details. Online card payment is coming soon.</span></span>
                    </label>
                </div>
            </div>

            <aside class="lg:col-span-5">
                <div class="card sticky top-24 p-6">
                    <h2 class="text-base font-semibold">Your order</h2>
                    <ul class="mt-4 divide-y divide-ink-100 text-sm">
                        @foreach($cart['lines'] as $l)
                            <li class="flex items-center gap-3 py-3">
                                <x-img :src="$l->product->image_url" :alt="$l->product->name" class="h-14 w-16 shrink-0 rounded-lg" />
                                <div class="min-w-0 flex-1"><div class="line-clamp-2 font-medium text-ink-900">{{ $l->product->name }}</div><div class="text-xs text-ink-400">Qty {{ $l->qty }} × {{ \App\Support\Site::money($l->unit, $cart['currency']) }}</div></div>
                                <div class="font-semibold">{{ \App\Support\Site::money($l->total, $cart['currency']) }}</div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-3 flex items-baseline justify-between border-t border-ink-100 pt-4"><span class="font-semibold">Total</span><span class="font-display text-2xl font-semibold">{{ \App\Support\Site::money($cart['subtotal'], $cart['currency']) }}</span></div>
                    <p class="mt-1 text-[11px] text-ink-400">Delivery cost is confirmed on your invoice.</p>
                    <button type="submit" class="btn btn-gold btn-lg btn-block mt-5"><i class="fa-solid fa-paper-plane"></i> Place order</button>
                    <p class="mt-3 text-center text-[11px] text-ink-400">By placing your order you agree to our <a href="{{ route('page', 'terms-and-conditions') }}" class="underline">terms</a>.</p>
                </div>
            </aside>
        </form>
    </div>
</section>
@endsection
