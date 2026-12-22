@extends('layouts.admin')
@section('title', $cfg['label'])
@section('content')
<div class="mb-5 flex flex-wrap items-center gap-3">
    <form method="get" class="flex flex-1 flex-wrap items-center gap-2" data-no-spin>
        <div class="relative min-w-[220px] flex-1 sm:max-w-xs"><i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-xs text-ink-400"></i><input name="q" value="{{ $term }}" placeholder="Search {{ strtolower($cfg['label']) }}..." class="input !py-2 pl-9 text-[13px]"></div>
        @foreach($filters as $flt)
            <select name="{{ $flt['field'] }}" class="input !w-auto !py-2 text-[13px]" onchange="this.form.submit()"><option value="">All {{ strtolower($flt['label']) }}</option>@foreach($flt['options'] as $id => $label)<option value="{{ $id }}" @selected(request($flt['field']) == $id)>{{ $label }}</option>@endforeach</select>
        @endforeach
        <button class="btn btn-outline btn-sm">Filter</button>
        @if($term || request()->hasAny(collect($filters)->pluck('field')->all()))<a href="{{ route('admin.resource.index', $cfg['key']) }}" class="text-xs font-semibold text-gold-700">Reset</a>@endif
    </form>
    @empty($cfg['no_create'])<a href="{{ route('admin.resource.create', $cfg['key']) }}" class="btn btn-gold"><i class="fa-solid fa-plus"></i> Add {{ strtolower($cfg['singular']) }}</a>@endempty
</div>

<div class="adm-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="adm-table">
            <thead><tr>@foreach($cfg['columns'] as $c)<th>{{ $c[1] }}</th>@endforeach<th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse($items as $item)
                    <tr>
                        @foreach($cfg['columns'] as $c)
                            @php $val = data_get($item, $c[0]); $type = $c[2] ?? 'text'; @endphp
                            <td>
                                @if($type === 'bool')
                                    <span class="badge {{ $val ? 'badge-green' : 'badge-grey' }}">{{ $val ? 'Yes' : 'No' }}</span>
                                @elseif($type === 'image')
                                    <img src="{{ $val }}" onerror="this.onerror=null;this.src='{{ route('art', ['kind' => 'chip', 'seed' => 1]) }}'" alt="" class="h-10 w-14 rounded-md border border-ink-100 object-cover" loading="lazy">
                                @elseif($type === 'money')
                                    {{ $val !== null ? \App\Support\Site::money($val, data_get($item, 'currency')) : '—' }}
                                @elseif($type === 'stock')
                                    <span class="badge {{ $val == 0 ? 'badge-red' : ($val <= 5 ? 'badge-amber' : 'badge-green') }}">{{ $val }}</span>
                                @elseif($type === 'date')
                                    {{ $val ? \Illuminate\Support\Carbon::parse($val)->format('d M Y') : '—' }}
                                @else
                                    @if($loop->first)<a href="{{ route('admin.resource.edit', [$cfg['key'], $item->id]) }}" class="font-medium text-ink-900 hover:text-gold-700">{{ \Illuminate\Support\Str::limit((string) $val, 60) }}</a>@else{{ \Illuminate\Support\Str::limit((string) $val, 50) }}@endif
                                @endif
                            </td>
                        @endforeach
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('admin.resource.edit', [$cfg['key'], $item->id]) }}" class="btn btn-outline btn-sm"><i class="fa-solid fa-pen"></i> Edit</a>
                            @empty($cfg['no_delete'])<form method="post" action="{{ route('admin.resource.destroy', [$cfg['key'], $item->id]) }}" class="inline" data-confirm="Delete this {{ strtolower($cfg['singular']) }}? This cannot be undone." data-no-spin>@csrf @method('DELETE')<button class="btn btn-sm border border-rose-200 bg-white text-rose-600 hover:bg-rose-50"><i class="fa-solid fa-trash-can"></i></button></form>@endempty
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="{{ count($cfg['columns']) + 1 }}" class="py-14 text-center text-ink-400">Nothing here yet.@empty($cfg['no_create']) <a href="{{ route('admin.resource.create', $cfg['key']) }}" class="font-semibold text-gold-700">Add the first one</a>@endempty</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
{{ $items->links() }}
@endsection
