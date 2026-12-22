@extends('layouts.app')

@section('content')
<x-page-header banner="order" dynamic art="truck" icon="fa-solid fa-circle-check" title="Order received" :crumbs="[['Shop', route('products')], ['Order confirmation']]" />
<section class="section">
    <div class="wrap max-w-2xl">
        <div class="card p-8 text-center md:p-10">
            <span class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-emerald-100 text-3xl text-emerald-600"><i class="fa-solid fa-check"></i></span>
            <h2 class="mt-5 text-2xl font-semibold">Thank you, your order is in!</h2>
            <p class="mt-2 text-[15px] text-ink-500">Order reference <b class="font-mono text-ink-900">{{ $order->reference }}</b>. We emailed a copy to <b>{{ $order->email }}</b> and our team has been notified.</p>

            <div class="mt-6 rounded-xl bg-ink-50 p-4 text-left text-sm">
                @foreach($order->items as $i)
                    <div class="flex justify-between gap-3 py-1.5"><span>{{ $i->qty }} × {{ $i->name }}</span><span class="font-medium">{{ \App\Support\Site::money($i->price * $i->qty, $order->currency) }}</span></div>
                @endforeach
                <div class="mt-2 flex justify-between border-t border-ink-200 pt-3 font-semibold"><span>Total</span><span>{{ \App\Support\Site::money($order->subtotal, $order->currency) }}</span></div>
            </div>

            <h2 class="mt-8 text-left text-sm font-semibold">What happens next</h2>
            <ol class="mt-3 space-y-3 text-left text-[14px] text-ink-600">
                <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-ink-900 text-xs font-bold text-gold-400">1</span>We confirm stock and prepare your invoice.</li>
                <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-ink-900 text-xs font-bold text-gold-400">2</span>You receive the invoice and banking details by email.</li>
                <li class="flex gap-3"><span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-ink-900 text-xs font-bold text-gold-400">3</span>Once payment reflects, we arrange delivery or collection.</li>
            </ol>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('products') }}" class="btn btn-gold">Continue shopping</a>
                <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, regarding my order '.$order->reference) }}" target="_blank" rel="noopener" class="btn btn-wa"><i class="fa-brands fa-whatsapp"></i> Message us about this order</a>
                @auth<a href="{{ route('account.orders') }}" class="btn btn-outline">My orders</a>@endauth
            </div>
        </div>
    </div>
</section>
@endsection
