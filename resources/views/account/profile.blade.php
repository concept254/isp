@extends('account._layout')
@section('acc-title', 'Profile')
@section('account')
<div class="card p-6 md:p-8">
    <h2 class="text-lg font-semibold">Your details</h2>
    @if(session('success'))<div class="alert alert-success mt-4"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>@endif
    <form method="post" action="{{ route('account.profile.update') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
        @csrf
        <div><label class="label">Name</label><input name="name" required class="input" value="{{ old('name', auth()->user()->name) }}">@error('name')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="label">Email</label><input disabled class="input bg-ink-50" value="{{ auth()->user()->email }}"></div>
        <div><label class="label">Phone</label><input name="phone" class="input" value="{{ old('phone', auth()->user()->phone) }}"></div>
        <div><label class="label">Company</label><input name="company" class="input" value="{{ old('company', auth()->user()->company) }}"></div>
        <div class="sm:col-span-2 mt-2 border-t border-ink-100 pt-4"><h3 class="text-sm font-semibold">Change password <span class="font-normal text-ink-400">(optional)</span></h3></div>
        <div><label class="label">New password</label><input type="password" name="password" minlength="8" class="input">@error('password')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="label">Confirm new password</label><input type="password" name="password_confirmation" class="input"></div>
        <div class="sm:col-span-2"><button class="btn btn-gold">Save changes</button></div>
    </form>
</div>
@endsection
