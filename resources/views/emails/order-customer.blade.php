@extends('emails.layout')
@section('title', 'Thank you for your order')
@section('body')
<p>Hi {{ $order->name }},</p>
<p>We have received your order <b>{{ $order->reference }}</b>. Our team will confirm stock and send you an invoice with banking details shortly. Here is a copy of what you ordered:</p>
@include('emails._order')
<p><b>Delivery details</b><br>{{ $order->name }}<br>{{ $order->address }} {{ $order->city }} {{ $order->country }}<br>{{ $order->phone }}</p>
<p>Questions? Just reply to this email or WhatsApp us on {{ \App\Support\Site::get('phone') }}.</p>
@include('emails._button', ['url' => \App\Support\Site::whatsapp('Hi ISP Technologies, regarding my order '.$order->reference), 'label' => 'Message us on WhatsApp'])
@endsection
