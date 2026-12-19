@extends('layouts.admin')
@section('title', $user ? 'Edit user' : 'Add user')
@section('content')
<form method="post" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" class="mx-auto max-w-3xl" data-no-spin>
    @csrf @if($user) @method('PUT') @endif
    <div class="adm-card"><div class="adm-card-h">{{ $user ? 'Edit '.$user->name : 'New user' }}<a href="{{ route('admin.users') }}" class="text-xs font-semibold text-ink-500">← Back</a></div>
    <div class="grid gap-5 p-6 md:grid-cols-2">
        <div><label class="label">Name *</label><input name="name" required class="input" value="{{ old('name', $user?->name) }}"></div>
        <div><label class="label">Email *</label><input type="email" name="email" required class="input" value="{{ old('email', $user?->email) }}"></div>
        <div><label class="label">Phone</label><input name="phone" class="input" value="{{ old('phone', $user?->phone) }}"></div>
        <div><label class="label">Company</label><input name="company" class="input" value="{{ old('company', $user?->company) }}"></div>
        <div><label class="label">Role</label><select name="role" class="input"><option value="client" @selected(old('role', $user?->role) === 'client')>Client</option><option value="admin" @selected(old('role', $user?->role) === 'admin')>Super admin</option></select></div>
        <div><label class="label">Password {{ $user ? '(leave blank to keep)' : '*' }}</label><input type="password" name="password" minlength="8" class="input" @required(!$user)></div>
        <label class="flex items-center gap-3 rounded-lg border border-ink-100 bg-ink-50/60 px-4 py-3 text-sm font-medium"><input type="checkbox" name="is_active" value="1" class="accent-[#f5b301]" @checked(old('is_active', $user?->is_active ?? true))> Account active (can sign in)</label>
        @if($user && !$user->email_verified_at)<label class="flex items-center gap-3 rounded-lg border border-ink-100 bg-ink-50/60 px-4 py-3 text-sm font-medium"><input type="checkbox" name="verify" value="1" class="accent-[#f5b301]"> Mark email as verified</label>@endif
    </div>
    <div class="flex justify-between border-t border-ink-100 bg-ink-50/60 px-6 py-4"><a href="{{ route('admin.users') }}" class="btn btn-outline">Cancel</a><button class="btn btn-gold">Save user</button></div></div>
</form>
@endsection
