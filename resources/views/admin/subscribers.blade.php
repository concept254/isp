@extends('layouts.admin')
@section('title', 'Newsletter subscribers')
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <span class="badge badge-gold">{{ $activeCount }} active</span><span class="badge badge-grey">{{ $totalCount }} total</span>
    <form method="get" class="ml-auto min-w-[220px]" data-no-spin><input name="q" value="{{ request('q') }}" placeholder="Search email or name" class="input !py-2 text-[13px]"></form>
    <a href="{{ route('admin.subscribers.export') }}" class="btn btn-dark"><i class="fa-solid fa-file-csv"></i> Export CSV</a>
</div>
<div class="adm-card overflow-hidden"><div class="overflow-x-auto"><table class="adm-table"><thead><tr><th>Email</th><th>Name</th><th>Subscribed</th><th>Status</th><th class="text-right">Actions</th></tr></thead><tbody>
@forelse($subs as $s)<tr><td class="font-medium">{{ $s->email }}</td><td>{{ $s->name ?: '—' }}</td><td class="text-ink-500">{{ $s->subscribed_at?->format('d M Y') }}</td><td><span class="badge {{ $s->is_active ? 'badge-green' : 'badge-grey' }}">{{ $s->is_active ? 'Subscribed' : 'Unsubscribed' }}</span></td><td class="text-right"><form method="post" action="{{ route('admin.subscribers.toggle', $s) }}" class="inline" data-no-spin>@csrf<button class="btn btn-outline btn-sm">{{ $s->is_active ? 'Unsubscribe' : 'Resubscribe' }}</button></form> <form method="post" action="{{ route('admin.subscribers.destroy', $s) }}" class="inline" data-confirm="Remove this subscriber?" data-no-spin>@csrf @method('DELETE')<button class="btn btn-sm border border-rose-200 bg-white text-rose-600"><i class="fa-solid fa-trash-can"></i></button></form></td></tr>@empty<tr><td colspan="5" class="py-14 text-center text-ink-400">No subscribers yet</td></tr>@endforelse
</tbody></table></div></div>
{{ $subs->links() }}
@endsection
