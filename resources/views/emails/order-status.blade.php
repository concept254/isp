@extends('emails.layout')
@section('title', 'Your order is now '.$order->status)
@section('body')
<p>Hi {{ $order->name }},</p>
<p>The status of your order <b>{{ $order->reference }}</b> is now <b style="text-transform:capitalize;">{{ $order->status }}</b> (payment: {{ $order->payment_status }}).</p>
@include('emails._order')
<p>Thank you for choosing ISP Technologies SA.</p>
@endsection
