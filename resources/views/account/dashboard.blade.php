@extends('account._layout')
@section('acc-title', 'Overview')
@section('account')
<div class="grid gap-4 sm:grid-cols-3">
    <div class="card p-5"><span class="icon-tile"><i class="fa-solid fa-ticket"></i></span><div class="mt-3 font-display text-2xl font-semibold">{{ $openTickets }}</div><div class="text-xs text-ink-500">Open tickets</div></div>
    <div class="card p-5"><span class="icon-tile"><i class="fa-solid fa-bag-shopping"></i></span><div class="mt-3 font-display text-2xl font-semibold">{{ auth()->user()->orders()->count() }}</div><div class="text-xs text-ink-500">Orders placed</div></div>
    <a href="{{ route('account.tickets.create') }}" class="card card-hover flex flex-col items-start justify-between bg-gold-50 p-5"><span class="icon-tile-gold"><i class="fa-solid fa-plus"></i></span><div class="mt-3 text-sm font-semibold">Open a new support ticket</div></a>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
    <div class="card">
        <div class="flex items-center justify-between border-b border-ink-100 px-5 py-3.5"><h2 class="text-sm font-semibold">Recent tickets</h2><a href="{{ route('account.tickets') }}" class="text-xs font-semibold text-gold-700">View all</a></div>
        <ul class="divide-y divide-ink-100">
            @forelse($tickets as $t)
                <li><a href="{{ route('account.tickets.show', $t->reference) }}" class="flex items-center justify-between gap-3 px-5 py-3 text-sm hover:bg-ink-50"><span class="min-w-0"><span class="block truncate font-medium">{{ $t->subject }}</span><span class="text-[11px] text-ink-400">{{ $t->reference }} · {{ $t->updated_at->diffForHumans() }}</span></span>@include('partials.status-badge', ['status' => $t->status])</a></li>
            @empty<li class="px-5 py-8 text-center text-sm text-ink-400">No tickets yet.</li>@endforelse
        </ul>
    </div>
    <div class="card">
        <div class="flex items-center justify-between border-b border-ink-100 px-5 py-3.5"><h2 class="text-sm font-semibold">Recent orders</h2><a href="{{ route('account.orders') }}" class="text-xs font-semibold text-gold-700">View all</a></div>
        <ul class="divide-y divide-ink-100">
            @forelse($orders as $o)
                <li><a href="{{ route('account.orders.show', $o->reference) }}" class="flex items-center justify-between gap-3 px-5 py-3 text-sm hover:bg-ink-50"><span><span class="block font-medium">{{ $o->reference }}</span><span class="text-[11px] text-ink-400">{{ $o->created_at->format('d M Y') }} · {{ \App\Support\Site::money($o->subtotal, $o->currency) }}</span></span>@include('partials.status-badge', ['status' => $o->status])</a></li>
            @empty<li class="px-5 py-8 text-center text-sm text-ink-400">No orders yet. <a href="{{ route('products') }}" class="font-semibold text-gold-700">Visit the shop</a></li>@endforelse
        </ul>
    </div>
</div>
@endsection
