@extends('layouts.admin')
@section('title', 'Enquiry')
@section('content')
<div class="grid gap-5 xl:grid-cols-3">
    <div class="adm-card xl:col-span-2">
        <div class="adm-card-h"><span>{{ $inquiry->subject ?: 'Website enquiry' }}</span>@include('partials.status-badge', ['status' => $inquiry->status])</div>
        <div class="space-y-4 p-5 text-sm">
            <div class="grid gap-3 sm:grid-cols-2"><div><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">From</div>{{ $inquiry->name }} @if($inquiry->company)<span class="text-ink-400">({{ $inquiry->company }})</span>@endif<br><a href="mailto:{{ $inquiry->email }}" class="text-gold-700">{{ $inquiry->email }}</a><br>{{ $inquiry->phone }}</div><div><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">About</div>{{ ucfirst($inquiry->type) }} enquiry<br>@if($inquiry->service)<a class="text-gold-700" href="{{ route('services.show', $inquiry->service->slug) }}" target="_blank">{{ $inquiry->service->title }}</a>@endif @if($inquiry->product)<a class="text-gold-700" href="{{ route('products.show', $inquiry->product->slug) }}" target="_blank">{{ $inquiry->product->name }}</a>@endif<div class="text-xs text-ink-400">{{ $inquiry->created_at->format('d M Y H:i') }}</div></div></div>
            <div><div class="mb-1 text-[11px] font-semibold uppercase tracking-wider text-ink-400">Message</div><p class="whitespace-pre-line rounded-xl bg-ink-50 p-4">{{ $inquiry->message }}</p></div>
            <div class="flex flex-wrap gap-2"><a href="mailto:{{ $inquiry->email }}?subject={{ rawurlencode('Re: '.$inquiry->subject) }}" class="btn btn-dark btn-sm"><i class="fa-solid fa-reply"></i> Reply by email</a>@if($inquiry->phone)<a target="_blank" href="https://wa.me/{{ preg_replace('/\D/', '', $inquiry->phone) }}" class="btn btn-wa btn-sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>@endif</div>
        </div>
    </div>
    <form method="post" action="{{ route('admin.inquiries.update', $inquiry) }}" class="adm-card self-start" data-no-spin>@csrf
        <div class="adm-card-h">Follow-up</div>
        <div class="space-y-4 p-5"><div><label class="label">Status</label><select name="status" class="input">@foreach(['new', 'open', 'closed'] as $s)<option @selected($inquiry->status === $s)>{{ $s }}</option>@endforeach</select></div><div><label class="label">Internal notes</label><textarea name="admin_notes" class="input">{{ $inquiry->admin_notes }}</textarea></div><button class="btn btn-gold btn-block">Save</button></div>
    </form>
</div>
<form method="post" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="mt-5" data-confirm="Delete this enquiry?" data-no-spin>@csrf @method('DELETE')<button class="text-xs font-semibold text-rose-600 hover:underline">Delete enquiry</button></form>
@endsection
