@extends('account._layout')
@section('acc-title', 'Support tickets')
@section('account')
<div class="mb-4 flex items-center justify-between"><h2 class="text-lg font-semibold">Your tickets</h2><a href="{{ route('account.tickets.create') }}" class="btn btn-gold btn-sm"><i class="fa-solid fa-plus"></i> New ticket</a></div>
<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-ink-50 text-[11px] uppercase tracking-wider text-ink-500"><tr><th class="px-5 py-3">Ticket</th><th class="px-5 py-3">Subject</th><th class="px-5 py-3">Priority</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Updated</th></tr></thead>
            <tbody class="divide-y divide-ink-100">
                @forelse($tickets as $t)
                    <tr class="hover:bg-ink-50/60"><td class="px-5 py-3 font-mono text-xs font-semibold"><a href="{{ route('account.tickets.show', $t->reference) }}" class="text-gold-700 hover:underline">{{ $t->reference }}</a></td><td class="px-5 py-3">{{ $t->subject }}<div class="text-[11px] text-ink-400">{{ $t->category }} · {{ $t->replies_count }} message(s)</div></td><td class="px-5 py-3">@include('partials.status-badge', ['status' => $t->priority])</td><td class="px-5 py-3">@include('partials.status-badge', ['status' => $t->status])</td><td class="px-5 py-3 text-ink-500">{{ $t->updated_at->diffForHumans() }}</td></tr>
                @empty<tr><td colspan="5" class="px-5 py-12 text-center text-ink-400">No tickets yet. <a href="{{ route('account.tickets.create') }}" class="font-semibold text-gold-700">Open your first ticket</a></td></tr>@endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $tickets->links() }}
@endsection
