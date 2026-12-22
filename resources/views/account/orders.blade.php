@extends('account._layout')
@section('acc-title', 'My orders')
@section('account')
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-ink-50 text-[11px] uppercase tracking-wider text-ink-500"><tr><th class="px-5 py-3">Reference</th><th class="px-5 py-3">Date</th><th class="px-5 py-3">Items</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th><th></th></tr></thead>
            <tbody class="divide-y divide-ink-100">
                @forelse($orders as $o)
                    <tr class="hover:bg-ink-50/60"><td class="px-5 py-3 font-mono text-xs font-semibold">{{ $o->reference }}</td><td class="px-5 py-3">{{ $o->created_at->format('d M Y') }}</td><td class="px-5 py-3">{{ $o->items_count }}</td><td class="px-5 py-3 font-medium">{{ \App\Support\Site::money($o->subtotal, $o->currency) }}</td><td class="px-5 py-3">@include('partials.status-badge', ['status' => $o->status])</td><td class="px-5 py-3 text-right"><a href="{{ route('account.orders.show', $o->reference) }}" class="font-semibold text-gold-700 hover:underline">View</a></td></tr>
                @empty<tr><td colspan="6" class="px-5 py-12 text-center text-ink-400">You have not placed any orders yet.</td></tr>@endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $orders->links() }}
@endsection
