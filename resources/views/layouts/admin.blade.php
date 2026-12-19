<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') | {{ $site['site_name'] }} Admin</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
    @vite(['resources/css/app.css', 'resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body class="bg-ink-50">
@php
    $isRes = fn ($k) => request()->route('resource') === $k ? 'active' : '';
    $is = fn (...$p) => request()->routeIs(...$p) ? 'active' : '';
@endphp
<aside id="adm-side" class="adm-side">
    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 border-b border-white/10 px-5 py-4">
        <span class="logo-plate !rounded-lg !p-1"><img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-7 w-auto"></span>
        <span class="leading-tight"><span class="block font-display text-sm font-semibold text-white">Admin console</span><span class="text-[10px] uppercase tracking-widest text-ink-500">ISP Technologies SA</span></span>
    </a>
    <nav class="flex-1 pb-6">
        <div class="adm-group">Overview</div>
        <a href="{{ route('admin.dashboard') }}" class="adm-link {{ $is('admin.dashboard') }}"><i class="fa-solid fa-gauge-high"></i>Dashboard</a>
        <a href="{{ route('admin.monitor') }}" class="adm-link {{ $is('admin.monitor') }}"><i class="fa-solid fa-satellite-dish"></i>Live monitor</a>

        <div class="adm-group">Sales &amp; support</div>
        <a href="{{ route('admin.orders') }}" class="adm-link {{ $is('admin.orders*') }}"><i class="fa-solid fa-bag-shopping"></i>Orders @if($badges['orders'])<span class="adm-badge">{{ $badges['orders'] }}</span>@endif</a>
        <a href="{{ route('admin.inquiries') }}" class="adm-link {{ $is('admin.inquiries*') }}"><i class="fa-solid fa-envelope-open-text"></i>Enquiries @if($badges['inquiries'])<span class="adm-badge">{{ $badges['inquiries'] }}</span>@endif</a>
        <a href="{{ route('admin.tickets') }}" class="adm-link {{ $is('admin.tickets*') }}"><i class="fa-solid fa-ticket"></i>Support tickets @if($badges['tickets'])<span class="adm-badge">{{ $badges['tickets'] }}</span>@endif</a>
        <a href="{{ route('admin.users') }}" class="adm-link {{ $is('admin.users*') }}"><i class="fa-solid fa-users"></i>Users &amp; clients</a>
        <a href="{{ route('admin.subscribers') }}" class="adm-link {{ $is('admin.subscribers*') }}"><i class="fa-solid fa-paper-plane"></i>Subscribers</a>

        @foreach(config('admin.groups') as $group)
            <div class="adm-group">{{ $group }}</div>
            @foreach(config('admin.resources') as $key => $r)
                @if($r['group'] === $group)
                    <a href="{{ route('admin.resource.index', $key) }}" class="adm-link {{ $isRes($key) }}"><i class="{{ $r['icon'] }}"></i>{{ $r['label'] }}</a>
                @endif
            @endforeach
        @endforeach

        <div class="adm-group">System</div>
        <a href="{{ route('admin.settings') }}" class="adm-link {{ $is('admin.settings*') }}"><i class="fa-solid fa-gear"></i>Site settings</a>
        <a href="{{ route('admin.logs') }}" class="adm-link {{ $is('admin.logs') }}"><i class="fa-solid fa-clipboard-list"></i>Logs</a>
        <a href="{{ route('home') }}" target="_blank" class="adm-link"><i class="fa-solid fa-arrow-up-right-from-square"></i>View website</a>
    </nav>
</aside>

<div class="adm-main">
    <header class="adm-top">
        <button type="button" data-side-toggle class="flex h-9 w-9 items-center justify-center rounded-lg bg-ink-900 text-gold-400 lg:hidden" aria-label="Menu"><i class="fa-solid fa-bars"></i></button>
        <h1 class="font-display text-[15px] font-semibold text-ink-900">@yield('title', 'Dashboard')</h1>
        <div class="ml-auto flex items-center gap-3 text-sm">
            <a href="{{ route('admin.orders', ['status' => 'pending']) }}" class="relative hidden h-9 w-9 items-center justify-center rounded-lg text-ink-500 hover:bg-ink-50 sm:flex" title="Pending orders"><i class="fa-solid fa-bag-shopping"></i>@if($badges['orders'])<span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-gold-500"></span>@endif</a>
            <a href="{{ route('admin.tickets', ['status' => 'open']) }}" class="relative hidden h-9 w-9 items-center justify-center rounded-lg text-ink-500 hover:bg-ink-50 sm:flex" title="Open tickets"><i class="fa-solid fa-ticket"></i>@if($badges['tickets'])<span class="absolute -right-0.5 -top-0.5 h-2.5 w-2.5 rounded-full bg-gold-500"></span>@endif</a>
            <span class="hidden text-xs text-ink-500 md:inline">{{ auth()->user()->name }}</span>
            <form method="post" action="{{ route('logout') }}" data-no-spin>@csrf<button class="btn btn-outline btn-sm"><i class="fa-solid fa-right-from-bracket"></i> Logout</button></form>
        </div>
    </header>

    <main class="p-4 lg:p-8">
        @if(session('success'))<div class="alert alert-success mb-5"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>@endif
        @if(session('error'))<div class="alert alert-error mb-5"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><span>{{ session('error') }}</span></div>@endif
        @if($errors->any())<div class="alert alert-error mb-5"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
