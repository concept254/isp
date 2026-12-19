@extends('auth._shell')
@section('side-title', 'Create your client account')
@section('form-title', 'Register')
@section('form')
    <form method="post" action="{{ url('/register') }}" class="space-y-4">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
        <div><label class="label" for="name">Full name *</label><input id="name" name="name" value="{{ old('name') }}" required class="input"></div>
        <div><label class="label" for="email">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required class="input"></div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="label" for="phone">Phone</label><input id="phone" name="phone" value="{{ old('phone') }}" class="input"></div>
            <div><label class="label" for="company">Company</label><input id="company" name="company" value="{{ old('company') }}" class="input"></div>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label class="label" for="password">Password *</label><input id="password" type="password" name="password" required minlength="8" class="input"></div>
            <div><label class="label" for="password_confirmation">Confirm *</label><input id="password_confirmation" type="password" name="password_confirmation" required class="input"></div>
        </div>
        <div class="alert alert-info text-xs"><i class="fa-solid fa-circle-info mt-0.5"></i><span>We email you a link to verify your address. Once verified, our team activates your account.</span></div>
        <button class="btn btn-gold btn-lg btn-block"><i class="fa-solid fa-user-plus"></i> Create account</button>
    </form>
    <p class="mt-5 text-center text-sm text-ink-500">Already registered? <a href="{{ route('login') }}" class="font-semibold text-gold-700 hover:underline">Sign in</a></p>
@endsection
