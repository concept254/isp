@extends('layouts.admin')
@section('title', 'Dashboard')

@php
    $tone = ['gold' => 'bg-gold-100 text-gold-700', 'sky' => 'bg-sky-100 text-sky-700', 'rose' => 'bg-rose-100 text-rose-700', 'amber' => 'bg-amber-100 text-amber-700', 'violet' => 'bg-violet-100 text-violet-700', 'orange' => 'bg-orange-100 text-orange-700', 'emerald' => 'bg-emerald-100 text-emerald-700', 'slate' => 'bg-ink-100 text-ink-600'];
    $visitsChart = ['type' => 'line', 'data' => ['labels' => $chartVisits['labels'], 'datasets' => [
        ['label' => 'Page views', 'data' => $chartVisits['views'], 'borderColor' => '#f5b301', 'backgroundColor' => 'rgba(245,179,1,.15)', 'fill' => true, 'tension' => .35, 'pointRadius' => 2, 'borderWidth' => 2],
        ['label' => 'Unique visitors', 'data' => $chartVisits['visitors'], 'borderColor' => '#1b222c', 'backgroundColor' => 'transparent', 'tension' => .35, 'pointRadius' => 2, 'borderWidth' => 2],
        ['label' => 'Orders', 'data' => $chartVisits['orders'], 'borderColor' => '#10b981', 'backgroundColor' => 'transparent', 'tension' => .35, 'pointRadius' => 2, 'borderWidth' => 2, 'borderDash' => [4, 4]],
    ]], 'options' => ['responsive' => true, 'maintainAspectRatio' => false, 'interaction' => ['mode' => 'index', 'intersect' => false], 'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['usePointStyle' => true, 'boxWidth' => 8]]], 'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'grid' => ['color' => 'rgba(11,15,20,.06)']], 'x' => ['grid' => ['display' => false]]]]];
    $sectionsChart = ['type' => 'doughnut', 'data' => ['labels' => $chartSections['labels'], 'datasets' => [['data' => $chartSections['data'], 'backgroundColor' => ['#f5b301', '#1b222c', '#ffd24a', '#475163', '#c98a00', '#98a1b1', '#ffe27a', '#6b7587'], 'borderWidth' => 0]]], 'options' => ['responsive' => true, 'maintainAspectRatio' => false, 'cutout' => '62%', 'plugins' => ['legend' => ['position' => 'bottom', 'labels' => ['usePointStyle' => true, 'boxWidth' => 8]]]]];
@endphp

@section('content')
<div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach($stats as [$label, $value, $icon, $color])
        <div class="adm-stat"><div class="flex items-start justify-between"><div><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">{{ $label }}</div><div class="mt-1.5 font-display text-2xl font-semibold text-ink-900">{{ $value }}</div></div><span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $tone[$color] }}"><i class="{{ $icon }}"></i></span></div></div>
    @endforeach
</div>

<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="adm-card xl:col-span-2">
        <div class="adm-card-h">Traffic and orders, last 14 days<a href="{{ route('admin.monitor') }}" class="text-xs font-semibold text-gold-700">Live monitor →</a></div>
        <div class="h-72 p-4"><canvas data-chart="{{ json_encode($visitsChart) }}"></canvas></div>
    </div>
    <div class="adm-card">
        <div class="adm-card-h">Visits by section (30 days)</div>
        <div class="h-72 p-4">@if(count($chartSections['data']))<canvas data-chart="{{ json_encode($sectionsChart) }}"></canvas>@else<div class="flex h-full items-center justify-center text-sm text-ink-400">No visits recorded yet</div>@endif</div>
    </div>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-2 xl:grid-cols-3">
    <div class="adm-card">
        <div class="adm-card-h">Recent orders<a href="{{ route('admin.orders') }}" class="text-xs font-semibold text-gold-700">All</a></div>
        <table class="adm-table"><tbody>
            @forelse($recentOrders as $o)<tr><td><a href="{{ route('admin.orders.show', $o) }}" class="font-mono text-xs font-semibold text-gold-700">{{ $o->reference }}</a><div class="text-[11px] text-ink-400">{{ $o->name }}</div></td><td class="text-right">{{ \App\Support\Site::money($o->subtotal, $o->currency) }}</td><td class="text-right">@include('partials.status-badge', ['status' => $o->status])</td></tr>@empty<tr><td class="py-8 text-center text-ink-400">No orders yet</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="adm-card">
        <div class="adm-card-h">Latest tickets<a href="{{ route('admin.tickets') }}" class="text-xs font-semibold text-gold-700">All</a></div>
        <table class="adm-table"><tbody>
            @forelse($recentTickets as $t)<tr><td><a href="{{ route('admin.tickets.show', $t) }}" class="font-medium text-ink-900 hover:text-gold-700">{{ \Illuminate\Support\Str::limit($t->subject, 32) }}</a><div class="text-[11px] text-ink-400">{{ $t->user?->name }} · {{ $t->updated_at->diffForHumans() }}</div></td><td class="text-right">@include('partials.status-badge', ['status' => $t->priority])</td></tr>@empty<tr><td class="py-8 text-center text-ink-400">No tickets yet</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="adm-card">
        <div class="adm-card-h">Clients awaiting activation<a href="{{ route('admin.users', ['filter' => 'pending']) }}" class="text-xs font-semibold text-gold-700">All</a></div>
        <table class="adm-table"><tbody>
            @forelse($pendingUsers as $u)<tr><td>{{ $u->name }}<div class="text-[11px] text-ink-400">{{ $u->email }} @if(!$u->email_verified_at)· <span class="text-amber-600">email not verified</span>@endif</div></td><td class="text-right"><form method="post" action="{{ route('admin.users.toggle', $u) }}">@csrf<button class="btn btn-gold btn-sm">Activate</button></form></td></tr>@empty<tr><td class="py-8 text-center text-ink-400">Nobody waiting</td></tr>@endforelse
        </tbody></table>
    </div>
    <div class="adm-card">
        <div class="adm-card-h">Top pages (30 days)</div>
        <table class="adm-table"><tbody>@forelse($topPages as $p)<tr><td class="max-w-[220px] truncate">{{ $p->path }}</td><td class="text-right font-semibold">{{ $p->c }}</td></tr>@empty<tr><td class="py-8 text-center text-ink-400">No data yet</td></tr>@endforelse</tbody></table>
    </div>
    <div class="adm-card xl:col-span-2">
        <div class="adm-card-h">Low stock (5 or fewer)<a href="{{ route('admin.resource.index', 'products') }}" class="text-xs font-semibold text-gold-700">Manage stock</a></div>
        <table class="adm-table"><tbody>@forelse($lowStock as $p)<tr><td><a href="{{ route('admin.resource.edit', ['products', $p->id]) }}" class="font-medium hover:text-gold-700">{{ $p->name }}</a><div class="text-[11px] text-ink-400">{{ $p->sku }}</div></td><td class="text-right"><span class="badge {{ $p->stock_qty == 0 ? 'badge-red' : 'badge-amber' }}">{{ $p->stock_qty }} left</span></td></tr>@empty<tr><td class="py-8 text-center text-ink-400">All products are well stocked</td></tr>@endforelse</tbody></table>
    </div>
</div>
@endsection
