@extends('layouts.admin')
@section('title', 'Support tickets')
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <div class="flex flex-wrap gap-2">@foreach(['' => 'All', 'open' => 'Open', 'pending' => 'Awaiting client', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $k => $l)<a href="{{ route('admin.tickets', array_filter(['status' => $k, 'priority' => request('priority')])) }}" class="btn btn-sm {{ request('status', '') === $k ? 'btn-dark' : 'btn-outline' }}">{{ $l }}</a>@endforeach</div>
    <form method="get" class="ml-auto flex gap-2" data-no-spin><select name="priority" class="input !w-auto !py-2 text-[13px]" onchange="this.form.submit()"><option value="">Any priority</option>@foreach(['urgent', 'high', 'normal', 'low'] as $p)<option @selected(request('priority') === $p)>{{ $p }}</option>@endforeach</select><input name="q" value="{{ request('q') }}" placeholder="Reference or subject" class="input !py-2 text-[13px]"></form>
</div>
<div class="adm-card overflow-hidden"><div class="overflow-x-auto"><table class="adm-table"><thead><tr><th>Ticket</th><th>Subject</th><th>Client</th><th>Priority</th><th>Status</th><th>Updated</th></tr></thead><tbody>
@forelse($tickets as $t)<tr><td class="font-mono text-xs font-semibold"><a href="{{ route('admin.tickets.show', $t) }}" class="text-gold-700">{{ $t->reference }}</a></td><td><a href="{{ route('admin.tickets.show', $t) }}" class="font-medium hover:text-gold-700">{{ \Illuminate\Support\Str::limit($t->subject, 55) }}</a><div class="text-[11px] text-ink-400">{{ $t->category }} · {{ $t->replies_count }} message(s)</div></td><td>{{ $t->user?->name }}<div class="text-[11px] text-ink-400">{{ $t->user?->email }}</div></td><td>@include('partials.status-badge', ['status' => $t->priority])</td><td>@include('partials.status-badge', ['status' => $t->status])</td><td class="text-ink-500">{{ $t->updated_at->diffForHumans() }}</td></tr>@empty<tr><td colspan="6" class="py-14 text-center text-ink-400">No tickets found</td></tr>@endforelse
</tbody></table></div></div>
{{ $tickets->links() }}
@endsection
