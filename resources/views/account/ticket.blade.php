@extends('account._layout')
@section('acc-title', 'Ticket '.$ticket->reference)
@section('account')
<div class="card p-6">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div><h2 class="text-lg font-semibold">{{ $ticket->subject }}</h2><p class="mt-1 text-xs text-ink-400"><span class="font-mono">{{ $ticket->reference }}</span> · {{ $ticket->category }} · opened {{ $ticket->created_at->format('d M Y H:i') }}</p></div>
        <div class="flex gap-2">@include('partials.status-badge', ['status' => $ticket->priority])@include('partials.status-badge', ['status' => $ticket->status])</div>
    </div>
    <div class="mt-6 space-y-4">
        @foreach($ticket->replies as $r)
            <div class="flex gap-3 {{ $r->is_staff ? '' : 'flex-row-reverse' }}">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $r->is_staff ? 'bg-ink-900 text-gold-400' : 'bg-gold-500 text-ink-900' }}">{{ $r->is_staff ? 'ISP' : strtoupper(substr($r->user?->name ?? 'U', 0, 1)) }}</span>
                <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm {{ $r->is_staff ? 'rounded-tl-sm bg-ink-50' : 'rounded-tr-sm bg-gold-50' }}"><div class="mb-1 text-[11px] font-semibold text-ink-400">{{ $r->is_staff ? 'ISP Technologies support' : 'You' }} · {{ $r->created_at->format('d M, H:i') }}</div><div class="whitespace-pre-line text-ink-700">{{ $r->body }}</div></div>
            </div>
        @endforeach
    </div>
    @if($ticket->status !== 'closed')
        <form method="post" action="{{ route('account.tickets.reply', $ticket->reference) }}" class="mt-6 border-t border-ink-100 pt-5">@csrf<label class="label">Add a reply</label><textarea name="body" required class="input" placeholder="Type your message..."></textarea><div class="mt-3 flex gap-3"><button class="btn btn-gold"><i class="fa-solid fa-paper-plane"></i> Send reply</button><a href="{{ route('account.tickets') }}" class="btn btn-outline">Back</a></div></form>
    @else
        <div class="alert alert-info mt-6"><i class="fa-solid fa-lock mt-0.5"></i><span>This ticket is closed. Please open a new one if you need more help.</span></div>
    @endif
</div>
@endsection
