@extends('layouts.admin')
@section('title', 'Orders')
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <div class="flex flex-wrap gap-2">
        @foreach(['' => 'All', 'pending' => 'Pending', 'processing' => 'Processing', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $k => $l)
            <a href="{{ route('admin.orders', array_filter(['status' => $k, 'q' => request('q')])) }}" class="btn btn-sm {{ request('status', '') === $k ? 'btn-dark' : 'btn-outline' }}">{{ $l }}</a>
        @endforeach
    </div>
    <form method="get" class="relative ml-auto min-w-[220px]" data-no-spin>@if(request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif<i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-ink-400"></i><input name="q" value="{{ request('q') }}" placeholder="Reference, name or email" class="input !py-2 pl-9 text-[13px]"></form>
</div>
<div class="adm-card overflow-hidden"><div class="overflow-x-auto"><table class="adm-table">
    <thead><tr><th>Reference</th><th>Customer</th><th>Items</th><th>Total</th><th>Status</th><th>Payment</th><th>Placed</th><th></th></tr></thead>
    <tbody>
    @forelse($orders as $o)
        <tr><td><a href="{{ route('admin.orders.show', $o) }}" class="font-mono text-xs font-semibold text-gold-700">{{ $o->reference }}</a></td><td>{{ $o->name }}<div class="text-[11px] text-ink-400">{{ $o->email }}</div></td><td>{{ $o->items_count }}</td><td class="font-medium">{{ \App\Support\Site::money($o->subtotal, $o->currency) }}</td><td>@include('partials.status-badge', ['status' => $o->status])</td><td>@include('partials.status-badge', ['status' => $o->payment_status])</td><td class="text-ink-500">{{ $o->created_at->format('d M Y H:i') }}</td><td class="text-right"><a href="{{ route('admin.orders.show', $o) }}" class="btn btn-outline btn-sm">Open</a></td></tr>
    @empty<tr><td colspan="8" class="py-14 text-center text-ink-400">No orders found</td></tr>@endforelse
    </tbody></table></div></div>
{{ $orders->links() }}
@endsection
