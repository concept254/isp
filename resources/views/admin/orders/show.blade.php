@extends('layouts.admin')
@section('title', 'Order '.$order->reference)
@section('content')
<div class="grid gap-5 xl:grid-cols-3">
    <div class="space-y-5 xl:col-span-2">
        <div class="adm-card">
            <div class="adm-card-h"><span>Order <span class="font-mono">{{ $order->reference }}</span></span><span class="text-xs font-normal text-ink-400">{{ $order->created_at->format('d M Y H:i') }}</span></div>
            <div class="overflow-x-auto"><table class="adm-table"><thead><tr><th>Item</th><th class="text-right">Qty</th><th class="text-right">Price</th><th class="text-right">Total</th></tr></thead><tbody>
                @foreach($order->items as $i)<tr><td>{{ $i->name }}<div class="text-[11px] text-ink-400">{{ $i->sku }} @if($i->product) · stock now {{ $i->product->stock_qty }}@endif</div></td><td class="text-right">{{ $i->qty }}</td><td class="text-right">{{ \App\Support\Site::money($i->price, $order->currency) }}</td><td class="text-right font-medium">{{ \App\Support\Site::money($i->price * $i->qty, $order->currency) }}</td></tr>@endforeach
            </tbody><tfoot><tr><td colspan="3" class="px-4 py-3 text-right font-semibold">Total</td><td class="px-4 py-3 text-right font-display text-lg font-semibold">{{ \App\Support\Site::money($order->subtotal, $order->currency) }}</td></tr></tfoot></table></div>
        </div>
        <div class="adm-card"><div class="adm-card-h">Customer</div><div class="grid gap-4 p-5 text-sm sm:grid-cols-2">
            <div><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">Contact</div><div class="mt-1">{{ $order->name }} @if($order->company)<span class="text-ink-400">({{ $order->company }})</span>@endif</div><a href="mailto:{{ $order->email }}" class="text-gold-700">{{ $order->email }}</a><div>{{ $order->phone }}</div>@if($order->user)<div class="mt-1 text-xs text-ink-400">Registered client #{{ $order->user->id }}</div>@endif</div>
            <div><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">Delivery</div><div class="mt-1">{{ $order->address ?: 'Not provided' }}<br>{{ $order->city }} {{ $order->country }}</div></div>
            @if($order->notes)<div class="sm:col-span-2"><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">Customer notes</div><p class="mt-1 whitespace-pre-line rounded-lg bg-ink-50 p-3">{{ $order->notes }}</p></div>@endif
        </div>
        <div class="flex flex-wrap gap-2 border-t border-ink-100 p-4"><a href="mailto:{{ $order->email }}?subject={{ rawurlencode('Invoice for order '.$order->reference) }}" class="btn btn-dark btn-sm"><i class="fa-solid fa-envelope"></i> Email customer</a><a target="_blank" href="https://wa.me/{{ preg_replace('/\D/', '', $order->phone) }}?text={{ rawurlencode('Hi '.$order->name.', regarding your ISP Technologies order '.$order->reference) }}" class="btn btn-wa btn-sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp customer</a></div></div>
    </div>
    <form method="post" action="{{ route('admin.orders.update', $order) }}" class="adm-card self-start" data-no-spin>
        @csrf
        <div class="adm-card-h">Process order</div>
        <div class="space-y-4 p-5">
            <div><label class="label">Status</label><select name="status" class="input">@foreach(['pending', 'processing', 'completed', 'cancelled'] as $s)<option @selected($order->status === $s)>{{ $s }}</option>@endforeach</select><p class="mt-1 text-[11px] text-ink-400">Cancelling returns the items to stock.</p></div>
            <div><label class="label">Payment status</label><select name="payment_status" class="input">@foreach(['unpaid', 'paid', 'refunded'] as $s)<option @selected($order->payment_status === $s)>{{ $s }}</option>@endforeach</select></div>
            <div><label class="label">Internal notes</label><textarea name="admin_notes" class="input">{{ $order->admin_notes }}</textarea></div>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="notify" value="1" class="accent-[#f5b301]"> Email the customer about a status change</label>
            <button class="btn btn-gold btn-block">Save changes</button>
        </div>
    </form>
</div>
<form method="post" action="{{ route('admin.orders.destroy', $order) }}" class="mt-5" data-confirm="Delete this order permanently?" data-no-spin>@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Delete order</button></form>
@endsection
