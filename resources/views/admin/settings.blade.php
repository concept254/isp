@extends('layouts.admin')
@section('title', 'Site settings')
@section('content')
<form method="post" action="{{ route('admin.settings.update') }}" class="mx-auto max-w-4xl space-y-5" data-no-spin>
    @csrf
    @foreach($groups as $group => $fields)
        <div class="adm-card"><div class="adm-card-h">{{ $group }}</div><div class="grid gap-5 p-6 md:grid-cols-2">
            @foreach($fields as $key => [$label, $type])
                <div class="{{ $type === 'textarea' ? 'md:col-span-2' : '' }}"><label class="label" for="s-{{ $key }}">{{ $label }}</label>@if($type === 'textarea')<textarea id="s-{{ $key }}" name="{{ $key }}" rows="3" class="input">{{ old($key, $values[$key] ?? '') }}</textarea>@else<input id="s-{{ $key }}" name="{{ $key }}" class="input" value="{{ old($key, $values[$key] ?? '') }}">@endif</div>
            @endforeach
        </div></div>
    @endforeach
    <div class="flex justify-end"><button class="btn btn-gold btn-lg"><i class="fa-solid fa-floppy-disk"></i> Save settings</button></div>
</form>
@endsection
