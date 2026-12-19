@extends('auth._shell')
@section('side-title', 'Choose a new password')
@section('form-title', 'New password')
@section('form')
    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <div><label class="label" for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email', $email) }}" required class="input"></div>
        <div><label class="label" for="password">New password</label><input id="password" type="password" name="password" required minlength="8" class="input"></div>
        <div><label class="label" for="password_confirmation">Confirm password</label><input id="password_confirmation" type="password" name="password_confirmation" required class="input"></div>
        <button class="btn btn-gold btn-lg btn-block">Reset password</button>
    </form>
@endsection
