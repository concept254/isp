@extends('auth._shell')
@section('side-title', 'Forgot your password?')
@section('form-title', 'Reset password')
@section('form')
    <form method="post" action="{{ route('password.email') }}" class="space-y-4">
        @csrf
        <p class="text-sm text-ink-500">Enter your account email and we will send you a reset link.</p>
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input"></div>
        <button class="btn btn-gold btn-lg btn-block">Send reset link</button>
    </form>
    <p class="mt-5 text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-gold-700 hover:underline">Back to login</a></p>
@endsection
