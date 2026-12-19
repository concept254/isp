@extends('emails.layout')
@section('title', 'Your account is active')
@section('body')
<p>Hi {{ $user->name }},</p>
<p>Good news: your ISP Technologies client account has been activated. You can now sign in to log support tickets, follow orders and get priority help.</p>
@include('emails._button', ['url' => route('login'), 'label' => 'Sign in'])
@endsection
