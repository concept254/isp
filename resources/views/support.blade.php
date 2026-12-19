@extends('layouts.app')

@section('content')
<x-page-header banner="support" art="tools" title="Support Centre" :crumbs="[['Support']]" icon="fa-solid fa-headset" intro="Real people, quick answers. Registered clients get a dedicated ticket desk with priority handling.">
    <div class="mt-6 flex flex-wrap gap-3">
        @auth
            <a href="{{ route('account.tickets.create') }}" class="btn btn-gold btn-lg"><i class="fa-solid fa-ticket"></i> Open a ticket</a>
            <a href="{{ route('account.tickets') }}" class="btn btn-ghost-light btn-lg">My tickets</a>
        @else
            <a href="{{ route('login') }}" class="btn btn-gold btn-lg"><i class="fa-solid fa-lock"></i> Client login</a>
            <a href="{{ route('register') }}" class="btn btn-ghost-light btn-lg">Create an account</a>
        @endauth
    </div>
</x-page-header>
<x-page-body key="support" />

<section class="section">
    <div class="wrap">
        <x-section-title center eyebrow="Ways to reach us" title="How would you like to get help?" />
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['fa-solid fa-ticket', 'Support tickets', 'Log and track requests, add updates and get replies by email. Registered clients only.', auth()->check() ? route('account.tickets.create') : route('login'), 'Open a ticket', 'btn-gold'],
                ['fa-brands fa-whatsapp', 'WhatsApp', 'Fastest for quick questions, photos of equipment and collection details.', \App\Support\Site::whatsapp('Hi ISP Technologies, I need support.'), 'Chat now', 'btn-wa'],
                ['fa-solid fa-phone', 'Phone', $site['phone'].'. '.$site['hours'], 'tel:'.preg_replace('/\s+/', '', $site['phone']), 'Call us', 'btn-dark'],
                ['fa-solid fa-envelope', 'Email', 'Send us the details and we will reply within one business day.', 'mailto:'.$site['email'], $site['email'], 'btn-outline'],
            ] as $i => [$ic,$t,$d,$href,$btn,$cls])
                <div class="reveal card card-hover flex flex-col p-6" style="transition-delay: {{ $i * 70 }}ms">
                    <span class="icon-tile"><i class="{{ $ic }}"></i></span>
                    <h3 class="mt-4 text-base font-semibold">{{ $t }}</h3>
                    <p class="mt-2 flex-1 text-[13.5px] leading-relaxed text-ink-500">{{ $d }}</p>
                    <a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="btn {{ $cls }} mt-5 btn-sm">{{ $btn }}</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section dark-surface">
    <div class="bg-grid absolute inset-0"></div>
    <div class="wrap relative grid items-center gap-10 lg:grid-cols-2">
        <div>
            <span class="eyebrow">Why register?</span>
            <h2 class="h-section mt-2 text-white">More support for registered clients</h2>
            <p class="lead mt-3">Create a free account to unlock the full support experience. Accounts are verified by email and activated by our team.</p>
            <a href="{{ route('register') }}" class="btn btn-gold btn-lg mt-6">Create your account</a>
        </div>
        <ul class="grid gap-3 sm:grid-cols-2">
            @foreach([['fa-solid fa-ticket','Support tickets with full history'],['fa-solid fa-bolt','Priority handling'],['fa-solid fa-bag-shopping','Order history and status'],['fa-solid fa-bell','Email updates on every reply'],['fa-solid fa-id-card','Saved contact details'],['fa-solid fa-file-circle-check','Reports and certificates on request']] as [$ic,$t])
                <li class="card-dark flex items-center gap-3 p-4"><i class="{{ $ic }} text-lg text-gold-400"></i><span class="text-sm text-white">{{ $t }}</span></li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section">
    <div class="wrap max-w-3xl">
        <x-section-title center eyebrow="Quick answers" title="Account and support FAQs" />
        <div class="space-y-3">@foreach($faqs as $f)<details class="faq overflow-hidden rounded-xl border border-ink-100 bg-white"><summary>{{ $f->question }}<span class="faq-icon"><i class="fa-solid fa-plus"></i></span></summary><p class="px-5 pb-5 text-[14px] leading-relaxed text-ink-500">{{ $f->answer }}</p></details>@endforeach</div>
        <div class="mt-6 text-center"><a href="{{ route('faqs') }}" class="btn btn-outline">All FAQs</a></div>
    </div>
</section>
@endsection
