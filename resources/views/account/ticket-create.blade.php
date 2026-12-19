@extends('account._layout')
@section('acc-title', 'New ticket')
@section('account')
<div class="card p-6 md:p-8">
    <h2 class="text-lg font-semibold">Open a support ticket</h2>
    <p class="mt-1 text-sm text-ink-500">Registered clients get priority handling. Include as much detail as you can.</p>
    <form method="post" action="{{ route('account.tickets.store') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
        @csrf
        <div class="sm:col-span-2"><label class="label">Subject *</label><input name="subject" required class="input" value="{{ old('subject') }}">@error('subject')<p class="error">{{ $message }}</p>@enderror</div>
        <div><label class="label">Category *</label><select name="category" class="input">@foreach(['General','Orders','Data Erasure','Collections','Technical','Billing','Skills Development'] as $c)<option @selected(old('category') === $c)>{{ $c }}</option>@endforeach</select></div>
        <div><label class="label">Priority *</label><select name="priority" class="input">@foreach(['low' => 'Low', 'normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'] as $k => $l)<option value="{{ $k }}" @selected(old('priority', 'normal') === $k)>{{ $l }}</option>@endforeach</select></div>
        @if($orders->count())<div class="sm:col-span-2"><label class="label">Related order (optional)</label><select name="order_reference" class="input"><option value="">None</option>@foreach($orders as $o)<option>{{ $o->reference }}</option>@endforeach</select></div>@endif
        <div class="sm:col-span-2"><label class="label">How can we help? *</label><textarea name="message" required class="input !min-h-[170px]">{{ old('message') }}</textarea>@error('message')<p class="error">{{ $message }}</p>@enderror</div>
        <div class="sm:col-span-2 flex gap-3"><button class="btn btn-gold"><i class="fa-solid fa-paper-plane"></i> Submit ticket</button><a href="{{ route('account.tickets') }}" class="btn btn-outline">Cancel</a></div>
    </form>
</div>
@endsection
