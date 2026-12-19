@extends('layouts.admin')
@section('title', 'Users & clients')
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <div class="flex flex-wrap gap-2">@foreach(['' => 'All', 'pending' => 'Awaiting activation', 'active' => 'Active', 'admins' => 'Admins'] as $k => $l)<a href="{{ route('admin.users', array_filter(['filter' => $k, 'q' => request('q')])) }}" class="btn btn-sm {{ request('filter', '') === $k ? 'btn-dark' : 'btn-outline' }}">{{ $l }}</a>@endforeach</div>
    <form method="get" class="ml-auto min-w-[220px]" data-no-spin>@if(request('filter'))<input type="hidden" name="filter" value="{{ request('filter') }}">@endif<input name="q" value="{{ request('q') }}" placeholder="Search name, email, company" class="input !py-2 text-[13px]"></form>
    <a href="{{ route('admin.users.create') }}" class="btn btn-gold"><i class="fa-solid fa-user-plus"></i> Add user</a>
</div>
<div class="adm-card overflow-hidden"><div class="overflow-x-auto"><table class="adm-table"><thead><tr><th>User</th><th>Company</th><th>Role</th><th>Email verified</th><th>Account</th><th>Tickets / orders</th><th>Last login</th><th class="text-right">Actions</th></tr></thead><tbody>
@forelse($users as $u)<tr><td><a href="{{ route('admin.users.edit', $u) }}" class="font-medium hover:text-gold-700">{{ $u->name }}</a><div class="text-[11px] text-ink-400">{{ $u->email }}</div></td><td>{{ $u->company ?: '—' }}</td><td><span class="badge {{ $u->isAdmin() ? 'badge-dark' : 'badge-grey' }}">{{ $u->role }}</span></td><td>@if($u->email_verified_at)<span class="badge badge-green"><i class="fa-solid fa-check"></i> Verified</span>@else<span class="badge badge-amber">Not yet</span>@endif</td><td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td><td>{{ $u->tickets_count }} / {{ $u->orders_count }}</td><td class="text-ink-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td><td class="whitespace-nowrap text-right">
    @if($u->id !== auth()->id())<form method="post" action="{{ route('admin.users.toggle', $u) }}" class="inline" data-no-spin>@csrf<button class="btn btn-sm {{ $u->is_active ? 'btn-outline' : 'btn-gold' }}">{{ $u->is_active ? 'Deactivate' : 'Activate' }}</button></form>@endif
    <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-outline btn-sm"><i class="fa-solid fa-pen"></i></a>
    @if($u->id !== auth()->id())<form method="post" action="{{ route('admin.users.destroy', $u) }}" class="inline" data-confirm="Delete {{ $u->name }}? Their tickets and orders will be detached." data-no-spin>@csrf @method('DELETE')<button class="btn btn-sm border border-rose-200 bg-white text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-trash-can"></i></button></form>@endif</td></tr>@empty<tr><td colspan="8" class="py-14 text-center text-ink-400">No users found</td></tr>@endforelse
</tbody></table></div></div>
{{ $users->links() }}
@endsection
