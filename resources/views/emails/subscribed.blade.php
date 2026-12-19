@extends('emails.layout')
@section('title', 'Welcome aboard')
@section('body')
<p>Thanks for subscribing to the ISP Technologies newsletter. You will receive specials, new stock and practical IT asset management advice.</p>
<p style="font-size:12px;color:#6b7587;">Changed your mind? <a href="{{ route('unsubscribe', $subscriber->token) }}" style="color:#c98a00;">Unsubscribe</a> at any time.</p>
@endsection
