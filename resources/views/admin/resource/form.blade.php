@extends('layouts.admin')
@section('title', ($item ? 'Edit ' : 'Add ').strtolower($cfg['singular']))
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item ? route('admin.resource.update', [$cfg['key'], $item->id]) : route('admin.resource.store', $cfg['key']) }}" class="mx-auto max-w-4xl" data-no-spin>
    @csrf
    @if($item) @method('PUT') @endif
    <div class="adm-card">
        <div class="adm-card-h"><span><i class="{{ $cfg['icon'] }} mr-2 text-gold-600"></i>{{ $item ? 'Edit' : 'New' }} {{ strtolower($cfg['singular']) }}</span><a href="{{ route('admin.resource.index', $cfg['key']) }}" class="text-xs font-semibold text-ink-500 hover:text-gold-700">← Back to list</a></div>
        <div class="grid gap-5 p-5 md:grid-cols-2 md:p-6">
            @foreach($cfg['fields'] as $f)
                @php
                    $name = $f['name']; $type = $f['type'];
                    $val = old($name, $values[$name] ?? '');
                    $wide = in_array($type, ['textarea', 'richtext', 'lines', 'pairs', 'specs', 'image']);
                @endphp
                <div class="{{ $wide ? 'md:col-span-2' : '' }}">
                    @if($type === 'checkbox')
                        <label class="flex cursor-pointer items-center gap-3 rounded-lg border border-ink-100 bg-ink-50/60 px-4 py-3 text-sm font-medium text-ink-700">
                            <input type="hidden" name="{{ $name }}" value="0">
                            <input type="checkbox" name="{{ $name }}" value="1" @checked($val) class="h-4 w-4 accent-[#f5b301]">{{ $f['label'] }}
                        </label>
                    @else
                        <label class="label" for="f-{{ $name }}">{{ $f['label'] }} @if(!empty($f['required']))<span class="text-rose-500">*</span>@endif</label>
                        @if($type === 'textarea')
                            <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="input" @required(!empty($f['required']))>{{ $val }}</textarea>
                        @elseif($type === 'lines' || $type === 'pairs' || $type === 'specs')
                            <textarea id="f-{{ $name }}" name="{{ $name }}" rows="6" class="input font-mono text-[13px]">{{ $val }}</textarea>
                        @elseif($type === 'richtext')
                            <div data-vue="RichEditor" data-props="{{ json_encode(["name" => $name, "value" => (string) $val]) }}"><textarea name="{{ $name }}" rows="10" class="input">{{ $val }}</textarea></div>
                        @elseif($type === 'select')
                            <select id="f-{{ $name }}" name="{{ $name }}" class="input"><option value="">—</option>@foreach($f['options'] as $k => $l)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $l }}</option>@endforeach</select>
                        @elseif($type === 'relation')
                            <select id="f-{{ $name }}" name="{{ $name }}" class="input"><option value="">—</option>@foreach($f['model']::orderBy($f['column'] ?? 'name')->pluck($f['column'] ?? 'name', 'id') as $id => $l)<option value="{{ $id }}" @selected((string) $val === (string) $id)>{{ $l }}</option>@endforeach</select>
                        @elseif($type === 'image')
                            @php $raw = $item?->getRawOriginal($name); @endphp
                            <div class="flex flex-wrap items-start gap-4 rounded-lg border border-dashed border-ink-200 p-4">
                                <img id="prev-{{ $name }}" src="{{ $raw && !str_starts_with($raw, 'art:') ? \App\Support\Media::url($raw) : '' }}" alt="" class="{{ $raw && !str_starts_with($raw, 'art:') ? '' : 'hidden' }} h-24 w-32 rounded-lg border border-ink-100 object-cover">
                                <div class="min-w-[220px] flex-1 space-y-2">
                                    <input type="file" accept="image/*" name="{{ $name }}_file" data-preview="#prev-{{ $name }}" class="block w-full text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-ink-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-gold-300">
                                    <input type="text" id="f-{{ $name }}" name="{{ $name }}" value="{{ $raw }}" placeholder="…or paste an image URL, or type art:laptop" class="input !py-2 text-xs">
                                    @if($raw)<label class="flex items-center gap-2 text-xs text-ink-500"><input type="checkbox" name="{{ $name }}_remove" value="1" class="accent-[#f5b301]"> Remove current image (use generated artwork)</label>@endif
                                </div>
                            </div>
                        @elseif($type === 'number' || $type === 'decimal')
                            <input id="f-{{ $name }}" type="number" step="{{ $type === 'decimal' ? '0.01' : '1' }}" name="{{ $name }}" value="{{ $val }}" class="input" @required(!empty($f['required']))>
                        @elseif($type === 'datetime')
                            <input id="f-{{ $name }}" type="datetime-local" name="{{ $name }}" value="{{ $val ?: ($name === 'published_at' ? now()->format('Y-m-d\TH:i') : '') }}" class="input">
                        @else
                            <input id="f-{{ $name }}" type="{{ $type === 'email' ? 'email' : 'text' }}" name="{{ $name }}" value="{{ $val }}" class="input" @required(!empty($f['required']))>
                        @endif
                        @if(!empty($f['help']))<p class="mt-1 text-[11px] text-ink-400">{{ $f['help'] }}</p>@endif
                    @endif
                </div>
            @endforeach
        </div>
        <div class="flex items-center justify-between gap-3 border-t border-ink-100 bg-ink-50/60 px-5 py-4 md:px-6">
            <a href="{{ route('admin.resource.index', $cfg['key']) }}" class="btn btn-outline">Cancel</a>
            <button class="btn btn-gold"><i class="fa-solid fa-floppy-disk"></i> Save {{ strtolower($cfg['singular']) }}</button>
        </div>
    </div>
</form>
@endsection
