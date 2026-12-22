@extends('layouts.app')

@section('content')
<x-page-header banner="support" dynamic art="truck" icon="fa-solid fa-truck-fast" title="Track your order" intro="Enter your order reference and the email you used at checkout." :crumbs="[['Support', route('support')], ['Track order']]" />
<section class="section">
    <div class="wrap max-w-3xl">
        <form method="post" action="{{ route('track.lookup') }}" class="card grid gap-4 p-6 sm:grid-cols-[1fr_1fr_auto] sm:items-end">
            @csrf
            <div style="position:absolute;left:-9999px" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
            <div><label class="label" for="reference">Order reference</label><input id="reference" name="reference" class="input" placeholder="ISP-261222-AB12" value="{{ old('reference', request('reference')) }}" required></div>
            <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" class="input" value="{{ old('email') }}" required></div>
            <button class="btn btn-gold">Track</button>
            @if($errors->any())<p class="text-sm text-red-600 sm:col-span-3">{{ $errors->first() }}</p>@endif
        </form>

        @if($searched)
            @if($order)
                @php
                    $steps = ['pending' => 'Order received', 'processing' => 'Being prepared', 'completed' => 'Completed'];
                    $keys = array_keys($steps);
                    $at = array_search($order->status, $keys);
                @endphp
                <div class="card mt-6 p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div><div class="text-xs uppercase tracking-wider text-ink-400">Order</div><div class="font-mono text-lg font-semibold">{{ $order->reference }}</div></div>
                        <div class="text-right"><div class="text-xs uppercase tracking-wider text-ink-400">Placed</div><div class="text-sm font-medium">{{ $order->created_at->format('d M Y') }}</div></div>
                    </div>
                    @if($order->status === 'cancelled')
                        <div class="note mt-5">This order was cancelled. Contact us if you have questions.</div>
                    @else
                        <ol class="mt-6 grid gap-3 sm:grid-cols-3">
                            @foreach($steps as $k => $label)
                                @php $done = $at !== false && array_search($k, $keys) <= $at; @endphp
                                <li class="rounded-xl border p-4 text-center {{ $done ? 'border-gold-400 bg-gold-50' : 'border-ink-100 bg-ink-50 text-ink-400' }}">
                                    <i class="fa-solid {{ $done ? 'fa-circle-check text-gold-600' : 'fa-circle text-ink-300' }} text-lg"></i>
                                    <div class="mt-1 text-sm font-semibold">{{ $label }}</div>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                    <div class="mt-5 text-sm text-ink-600">Payment: <b class="capitalize">{{ $order->payment_status }}</b></div>
                    <table class="mt-4 w-full text-sm"><tbody>
                        @foreach($order->items as $i)<tr class="border-t border-ink-100"><td class="py-2">{{ $i->qty }} × {{ $i->name }}</td><td class="py-2 text-right">{{ \App\Support\Site::money($i->price * $i->qty, $order->currency) }}</td></tr>@endforeach
                        <tr class="border-t border-ink-200 font-semibold"><td class="py-2">Total</td><td class="py-2 text-right">{{ \App\Support\Site::money($order->subtotal, $order->currency) }}</td></tr>
                    </tbody></table>
                </div>
            @else
                <div class="note mt-6">We could not find an order with that reference and email. Check both and try again, or <a class="font-semibold text-gold-700" href="{{ route('contact') }}">contact us</a>.</div>
            @endif
        @endif
    </div>
</section>
@endsection
