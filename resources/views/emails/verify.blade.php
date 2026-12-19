@extends('emails.layout')
@section('title', 'Verify your email address')
@section('body')
<p>Hi {{ $user->name }},</p>
<p>Welcome to ISP Technologies SA. Please confirm your email address to continue setting up your client account. After verification, our team will activate your account.</p>
@include('emails._button', ['url' => $url, 'label' => 'Verify my email'])
<p style="color:#6b7587;font-size:12px;">This link expires in 3 days. If you did not register, you can ignore this email.</p>
@endsection
