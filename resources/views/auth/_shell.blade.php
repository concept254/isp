@extends('layouts.app')

@section('content')
<x-page-header banner="auth" dynamic art="lock" icon="fa-solid fa-user-lock" :title="$__env->yieldContent('form-title')" :crumbs="[['Client portal', route('login')], [$__env->yieldContent('form-title')]]" intro="Log support tickets, follow your orders and get priority help from our team." />
<section class="section">
    <div class="wrap grid items-start gap-10 lg:grid-cols-2">
        <div class="hidden lg:block">
            <span class="eyebrow">Client portal</span>
            <h2 class="h-section mt-2">@yield('side-title', 'Your ISP Technologies account')</h2>
            <p class="lead mt-3 max-w-md">Registered clients get a faster, more personal service from our team.</p>
            <ul class="mt-6 space-y-3 text-sm text-ink-700">
                @foreach(['Support tickets with full history', 'Order history and status updates', 'Priority handling for account holders', 'Email notifications on every reply'] as $li)
                    <li class="flex items-center gap-3"><span class="flex h-6 w-6 items-center justify-center rounded-full bg-gold-500/15 text-gold-600"><i class="fa-solid fa-check text-[10px]"></i></span>{{ $li }}</li>
                @endforeach
            </ul>
        </div>
        <div class="mx-auto w-full max-w-md">
            <div class="rounded-2xl bg-white p-7 shadow-lift md:p-8">
                <div class="mb-5 flex items-center gap-3"><img src="{{ asset('images/logo-mark.png') }}" alt="" class="h-8 w-auto"><h2 class="text-lg font-semibold">@yield('form-title')</h2></div>
                @if(session('success'))<div class="alert alert-success mb-4"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>@endif
                @if($errors->any())<div class="alert alert-error mb-4"><i class="fa-solid fa-circle-exclamation mt-0.5"></i><div>@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>@endif
                @yield('form')
            </div>
        </div>
    </div>
</section>
@endsection
