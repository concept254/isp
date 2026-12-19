@extends('layouts.admin')
@section('title', 'Enquiries')
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <div class="flex flex-wrap gap-2">@foreach(['' => 'All', 'new' => 'New', 'open' => 'Open', 'closed' => 'Closed'] as $k => $l)<a href="{{ route('admin.inquiries', array_filter(['status' => $k, 'type' => request('type')])) }}" class="btn btn-sm {{ request('status', '') === $k ? 'btn-dark' : 'btn-outline' }}">{{ $l }}</a>@endforeach</div>
    <form method="get" class="ml-auto flex gap-2" data-no-spin><select name="type" class="input !w-auto !py-2 text-[13px]" onchange="this.form.submit()"><option value="">All types</option>@foreach(['contact', 'service', 'product', 'price'] as $t)<option @selected(request('type') === $t)>{{ $t }}</option>@endforeach</select><input name="q" value="{{ request('q') }}" placeholder="Search" class="input !py-2 text-[13px]"></form>
</div>
<div class="adm-card overflow-hidden"><div class="overflow-x-auto"><table class="adm-table"><thead><tr><th>From</th><th>Subject</th><th>Type</th><th>Status</th><th>Received</th><th></th></tr></thead><tbody>
@forelse($items as $i)<tr><td>{{ $i->name }}<div class="text-[11px] text-ink-400">{{ $i->email }}</div></td><td><a href="{{ route('admin.inquiries.show', $i) }}" class="font-medium hover:text-gold-700">{{ \Illuminate\Support\Str::limit($i->subject ?: \Illuminate\Support\Str::limit($i->message, 50), 60) }}</a></td><td><span class="badge badge-grey">{{ $i->type }}</span></td><td>@include('partials.status-badge', ['status' => $i->status])</td><td class="text-ink-500">{{ $i->created_at->diffForHumans() }}</td><td class="text-right"><a href="{{ route('admin.inquiries.show', $i) }}" class="btn btn-outline btn-sm">Open</a></td></tr>@empty<tr><td colspan="6" class="py-14 text-center text-ink-400">No enquiries found</td></tr>@endforelse
</tbody></table></div></div>
{{ $items->links() }}
@endsection
