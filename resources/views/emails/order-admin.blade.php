@extends('emails.layout')
@section('title', 'New order '.$order->reference)
@section('body')
<p>A new order has been placed on the website and is waiting for processing.</p>
@include('emails._order')
<p><b>Customer</b><br>{{ $order->name }} @if($order->company)({{ $order->company }})@endif<br>
<a href="mailto:{{ $order->email }}">{{ $order->email }}</a> &middot; {{ $order->phone }}<br>
{{ $order->address }} {{ $order->city }} {{ $order->country }}</p>
@if($order->notes)<p><b>Notes</b><br>{{ $order->notes }}</p>@endif
<p style="color:#6b7587;font-size:12px;">Payment method: {{ $order->payment_choice ? (config('shop.payment_methods.'.$order->payment_choice.'.label') ?? $order->payment_choice) : $order->payment_method }} &middot; Status: {{ $order->status }}</p>
@include('emails._button', ['url' => route('admin.orders.show', $order), 'label' => 'Open order in admin'])
@endsection
