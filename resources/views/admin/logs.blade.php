@extends('layouts.admin')
@section('title', 'Logs')
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <a href="{{ route('admin.logs', ['tab' => 'activity']) }}" class="btn btn-sm {{ $tab === 'activity' ? 'btn-dark' : 'btn-outline' }}"><i class="fa-solid fa-clipboard-list"></i> Activity log</a>
    <a href="{{ route('admin.logs', ['tab' => 'visits']) }}" class="btn btn-sm {{ $tab === 'visits' ? 'btn-dark' : 'btn-outline' }}"><i class="fa-solid fa-eye"></i> Visit log</a>
    <form method="get" class="ml-auto min-w-[220px]" data-no-spin><input type="hidden" name="tab" value="{{ $tab }}"><input name="q" value="{{ $q }}" placeholder="Search" class="input !py-2 text-[13px]"></form>
</div>
<div class="adm-card overflow-hidden"><div class="overflow-x-auto"><table class="adm-table">
@if($tab === 'visits')
    <thead><tr><th>Time</th><th>Page</th><th>Section</th><th>Visitor</th><th>IP</th><th>Referrer</th></tr></thead><tbody>
    @forelse($rows as $v)<tr><td class="whitespace-nowrap font-mono text-xs">{{ $v->created_at->format('d M H:i:s') }}</td><td class="max-w-xs truncate">{{ $v->path }}</td><td class="capitalize">{{ $v->section }}</td><td>{{ $v->user_id ? 'Client #'.$v->user_id : 'Visitor' }}</td><td class="font-mono text-xs text-ink-400">{{ $v->ip }}</td><td class="max-w-[200px] truncate text-ink-400">{{ $v->referrer ?: '—' }}</td></tr>@empty<tr><td colspan="6" class="py-14 text-center text-ink-400">No visits recorded</td></tr>@endforelse
@else
    <thead><tr><th>Time</th><th>User</th><th>Action</th><th>Details</th><th>IP</th></tr></thead><tbody>
    @forelse($rows as $l)<tr><td class="whitespace-nowrap font-mono text-xs">{{ $l->created_at->format('d M H:i:s') }}</td><td>{{ $l->user?->name ?? 'System / visitor' }}</td><td><span class="badge badge-grey">{{ $l->action }}</span></td><td>{{ $l->description }}</td><td class="font-mono text-xs text-ink-400">{{ $l->ip }}</td></tr>@empty<tr><td colspan="5" class="py-14 text-center text-ink-400">No activity yet</td></tr>@endforelse
@endif
</tbody></table></div></div>
{{ $rows->links() }}
@endsection
