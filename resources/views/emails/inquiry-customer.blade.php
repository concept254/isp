@extends('emails.layout')
@section('title', 'We received your message')
@section('body')
<p>Hi {{ $inquiry->name }},</p>
<p>Thank you for contacting ISP Technologies SA. We have received your message and will reply within one business day. Here is a copy for your records:</p>
<p style="background:#f4f6f9;padding:14px;border-radius:8px;white-space:pre-line;">{{ $inquiry->message }}</p>
<p>For anything urgent, call or WhatsApp {{ \App\Support\Site::get('phone') }}.</p>
@endsection
