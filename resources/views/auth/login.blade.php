@extends('auth._shell')
@section('side-title', 'Welcome back')
@section('form-title', 'Client login')
@section('form')
    <form method="post" action="{{ url('/login') }}" class="space-y-4">
        @csrf
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="input"></div>
        <div><label class="label" for="password">Password</label><input id="password" type="password" name="password" required class="input"></div>
        <div class="flex items-center justify-between text-xs"><label class="flex items-center gap-2"><input type="checkbox" name="remember" class="accent-[#f5b301]"> Remember me</label><a href="{{ route('password.request') }}" class="font-medium text-gold-700 hover:underline">Forgot password?</a></div>
        <button class="btn btn-gold btn-lg btn-block"><i class="fa-solid fa-right-to-bracket"></i> Sign in</button>
    </form>
    @if(session('resend'))
        <form method="post" action="{{ route('verification.resend') }}" class="mt-4 rounded-xl bg-ink-50 p-3 text-center text-xs text-ink-600">@csrf<input type="hidden" name="email" value="{{ session('resend') }}">Did not get the email? <button class="font-semibold text-gold-700 underline">Resend verification link</button></form>
    @endif
    <p class="mt-5 text-center text-sm text-ink-500">New here? <a href="{{ route('register') }}" class="font-semibold text-gold-700 hover:underline">Create an account</a></p>
@endsection
