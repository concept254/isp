<table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font-size:13px;margin:14px 0;">
<tr style="background:#f4f6f9;text-align:left;"><th style="padding:8px 10px;">Item</th><th style="padding:8px 10px;text-align:center;">Qty</th><th style="padding:8px 10px;text-align:right;">Price</th><th style="padding:8px 10px;text-align:right;">Total</th></tr>
@foreach($order->items as $i)
<tr style="border-bottom:1px solid #e6e9ef;"><td style="padding:8px 10px;">{{ $i->name }}<br><span style="color:#98a1b1;font-size:11px;">{{ $i->sku }}</span></td><td style="padding:8px 10px;text-align:center;">{{ $i->qty }}</td><td style="padding:8px 10px;text-align:right;">{{ \App\Support\Site::money($i->price, $order->currency) }}</td><td style="padding:8px 10px;text-align:right;">{{ \App\Support\Site::money($i->price * $i->qty, $order->currency) }}</td></tr>
@endforeach
<tr><td colspan="3" style="padding:10px;text-align:right;font-weight:bold;">Total</td><td style="padding:10px;text-align:right;font-weight:bold;font-size:15px;">{{ \App\Support\Site::money($order->subtotal, $order->currency) }}</td></tr>
</table>
