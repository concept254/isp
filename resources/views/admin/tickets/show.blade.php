@extends('layouts.admin')
@section('title', 'Ticket '.$ticket->reference)
@section('content')
<div class="grid gap-5 xl:grid-cols-3">
    <div class="adm-card xl:col-span-2">
        <div class="adm-card-h"><span>{{ $ticket->subject }}</span><span class="font-mono text-xs font-normal text-ink-400">{{ $ticket->reference }}</span></div>
        <div class="space-y-4 p-5">
            @foreach($ticket->replies as $r)
                <div class="flex gap-3 {{ $r->is_staff ? 'flex-row-reverse' : '' }}"><span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $r->is_staff ? 'bg-ink-900 text-gold-400' : 'bg-gold-500 text-ink-900' }}">{{ $r->is_staff ? 'ISP' : strtoupper(substr($r->user?->name ?? 'C', 0, 1)) }}</span><div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm {{ $r->is_staff ? 'rounded-tr-sm bg-ink-900 text-ink-100' : 'rounded-tl-sm bg-ink-50' }}"><div class="mb-1 text-[11px] font-semibold {{ $r->is_staff ? 'text-gold-300' : 'text-ink-400' }}">{{ $r->is_staff ? 'Staff: '.($r->user?->name) : $r->user?->name }} · {{ $r->created_at->format('d M, H:i') }}</div><div class="whitespace-pre-line">{{ $r->body }}</div></div></div>
            @endforeach
        </div>
        <form method="post" action="{{ route('admin.tickets.reply', $ticket) }}" class="border-t border-ink-100 p-5" data-no-spin>@csrf
            <label class="label">Reply to client (they receive it by email)</label><textarea name="body" required class="input !min-h-[130px]"></textarea>
            <div class="mt-3 flex flex-wrap items-center gap-3"><select name="status" class="input !w-auto !py-2 text-[13px]"><option value="pending">Then mark: Awaiting client</option><option value="resolved">Then mark: Resolved</option><option value="open">Then mark: Open</option><option value="closed">Then mark: Closed</option></select><button class="btn btn-gold"><i class="fa-solid fa-paper-plane"></i> Send reply</button></div>
        </form>
    </div>
    <div class="space-y-5 self-start">
        <div class="adm-card"><div class="adm-card-h">Client</div><div class="space-y-1 p-5 text-sm"><div class="font-semibold">{{ $ticket->user?->name }}</div><a href="mailto:{{ $ticket->user?->email }}" class="text-gold-700">{{ $ticket->user?->email }}</a><div>{{ $ticket->user?->phone }}</div><div class="text-ink-400">{{ $ticket->user?->company }}</div></div></div>
        <form method="post" action="{{ route('admin.tickets.status', $ticket) }}" class="adm-card" data-no-spin>@csrf<div class="adm-card-h">Ticket settings</div><div class="space-y-4 p-5"><div><label class="label">Status</label><select name="status" class="input">@foreach(['open', 'pending', 'resolved', 'closed'] as $s)<option @selected($ticket->status === $s)>{{ $s }}</option>@endforeach</select></div><div><label class="label">Priority</label><select name="priority" class="input">@foreach(['low', 'normal', 'high', 'urgent'] as $s)<option @selected($ticket->priority === $s)>{{ $s }}</option>@endforeach</select></div><button class="btn btn-dark btn-block">Update</button></div></form>
    </div>
</div>
@endsection
