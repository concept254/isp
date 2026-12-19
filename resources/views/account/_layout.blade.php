@extends('layouts.app')

@section('content')
<x-page-header banner="account" dynamic art="lock" :title="$__env->yieldContent('acc-title') ?: 'My Account'" :crumbs="[['My account', route('account.dashboard')], [$__env->yieldContent('acc-title') ?: 'Overview']]" icon="fa-solid fa-user-shield" />
<section class="section-tight">
    <div class="wrap grid gap-8 lg:grid-cols-12">
        <aside class="lg:col-span-3">
            <div class="card p-4">
                <div class="mb-3 flex items-center gap-3 border-b border-ink-100 pb-4">
                    <span class="flex h-11 w-11 items-center justify-center rounded-full bg-ink-900 font-display text-base font-semibold text-gold-400">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div class="min-w-0"><div class="truncate text-sm font-semibold">{{ auth()->user()->name }}</div><div class="truncate text-xs text-ink-400">{{ auth()->user()->email }}</div></div>
                </div>
                <nav class="space-y-1 text-[13px]">
                    @foreach([['account.dashboard','fa-solid fa-gauge','Overview'],['account.tickets','fa-solid fa-ticket','Support tickets'],['account.orders','fa-solid fa-bag-shopping','My orders'],['account.profile','fa-solid fa-id-card','Profile']] as [$r,$ic,$l])
                        <a href="{{ route($r) }}" class="flex items-center gap-3 rounded-lg px-3 py-2.5 {{ request()->routeIs($r.'*') ? 'bg-ink-900 text-gold-300' : 'text-ink-600 hover:bg-ink-50' }}"><i class="{{ $ic }} w-4 text-center"></i>{{ $l }}</a>
                    @endforeach
                    <form method="post" action="{{ route('logout') }}" data-no-spin>@csrf<button class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-ink-600 hover:bg-rose-50 hover:text-rose-600"><i class="fa-solid fa-right-from-bracket w-4 text-center"></i>Logout</button></form>
                </nav>
            </div>
        </aside>
        <div class="lg:col-span-9">@yield('account')</div>
    </div>
</section>
@endsection
