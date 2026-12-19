@extends('layouts.app')

@php $u = auth()->user(); @endphp

@section('content')
<x-page-header banner="contact" art="globe" title="Contact Us" :crumbs="[['Contact']]" icon="fa-solid fa-location-dot" intro="Retiring equipment, buying technology or need support? Reach the right team in South Africa, Mozambique or our partner network." />
<x-page-body key="contact" />

<section class="section">
    <div class="wrap grid gap-10 lg:grid-cols-12">
        <div class="space-y-5 lg:col-span-5">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-1">
                @foreach([
                    ['fa-solid fa-phone', 'Call us', $site['phone'], 'tel:'.preg_replace('/\s+/', '', $site['phone'])],
                    ['fa-brands fa-whatsapp', 'WhatsApp', 'Chat with our team', \App\Support\Site::whatsapp('Hi ISP Technologies')],
                    ['fa-solid fa-envelope', 'Email', $site['email'], 'mailto:'.$site['email']],
                    ['fa-regular fa-clock', 'Hours', $site['hours'], null],
                ] as [$ic,$t,$v,$href])
                    <div class="card flex items-center gap-4 p-4"><span class="icon-tile shrink-0"><i class="{{ $ic }}"></i></span><div><div class="text-[11px] font-semibold uppercase tracking-wider text-ink-400">{{ $t }}</div>@if($href)<a href="{{ $href }}" @if(str_starts_with($href, 'http')) target="_blank" rel="noopener" @endif class="text-sm font-semibold text-ink-900 hover:text-gold-700">{{ $v }}</a>@else<div class="text-sm font-semibold text-ink-900">{{ $v }}</div>@endif</div></div>
                @endforeach
            </div>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">Follow us</h3>
                <div class="flex gap-2">
                    @foreach(['facebook' => 'fa-facebook-f', 'twitter' => 'fa-x-twitter', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube', 'linkedin' => 'fa-linkedin-in'] as $k => $ic)
                        @if(!empty($site[$k]))<a href="{{ $site[$k] }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($k) }}" class="flex h-10 w-10 items-center justify-center rounded-lg bg-ink-900 text-gold-400 transition hover:bg-gold-500 hover:text-ink-900"><i class="fa-brands {{ $ic }}"></i></a>@endif
                    @endforeach
                </div>
            </div>
            <div class="card p-5">
                <h3 class="flex items-center gap-2 text-sm font-semibold"><i class="fa-solid fa-headset text-gold-600"></i> Support options</h3>
                <ul class="mt-3 space-y-2 text-[13.5px] text-ink-600">
                    <li><a href="{{ route('support') }}" class="font-medium text-gold-700 hover:underline">Support centre</a>: tickets for registered clients</li>
                    <li><a href="{{ route('faqs') }}" class="font-medium text-gold-700 hover:underline">FAQs</a>: instant answers</li>
                    <li><a href="{{ route('login') }}" class="font-medium text-gold-700 hover:underline">Client login</a>: orders and tickets</li>
                </ul>
            </div>
        </div>

        <div class="lg:col-span-7">
            <div class="card p-6 md:p-8">
                <h2 class="text-xl font-semibold">Send us a message</h2>
                <p class="mt-1 text-sm text-ink-500">We will reply within one business day and email you a copy of your message.</p>
                @if(session('success'))<div class="alert alert-success mt-4"><i class="fa-solid fa-circle-check mt-0.5"></i><span>{{ session('success') }}</span></div>@endif
                <form method="post" action="{{ route('contact.send') }}" class="mt-5 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                    <div><label class="label" for="c-name">Name *</label><input id="c-name" name="name" required class="input" value="{{ old('name', $u?->name) }}">@error('name')<p class="error">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="c-email">Email *</label><input id="c-email" type="email" name="email" required class="input" value="{{ old('email', $u?->email) }}">@error('email')<p class="error">{{ $message }}</p>@enderror</div>
                    <div><label class="label" for="c-phone">Phone / WhatsApp</label><input id="c-phone" name="phone" class="input" value="{{ old('phone', $u?->phone) }}"></div>
                    <div><label class="label" for="c-company">Company</label><input id="c-company" name="company" class="input" value="{{ old('company', $u?->company) }}"></div>
                    <div class="sm:col-span-2"><label class="label" for="c-subject">Subject</label><input id="c-subject" name="subject" class="input" list="subjects" value="{{ old('subject', request('subject')) }}"><datalist id="subjects"><option value="Collection"><option value="Data erasure"><option value="Remarketing"><option value="Skills Development"><option value="Buying equipment"><option value="Facility visit"></datalist></div>
                    <div class="sm:col-span-2"><label class="label" for="c-msg">Message *</label><textarea id="c-msg" name="message" required class="input !min-h-[150px]" placeholder="Tell us what you have, quantities and where it is located.">{{ old('message') }}</textarea>@error('message')<p class="error">{{ $message }}</p>@enderror</div>
                    <div class="sm:col-span-2"><button class="btn btn-gold btn-lg"><i class="fa-solid fa-paper-plane"></i> Send message</button></div>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- Branches --}}
<section class="section bg-ink-50">
    <div class="wrap">
        <x-section-title center eyebrow="Where to find us" title="Branches, facilities &amp; partner network" text="South Africa, Mozambique and beyond. Select a location to see it on the map." />
        @foreach($branches as $country => $list)
            <div class="mb-10">
                <h3 class="mb-4 flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-flag text-gold-600"></i> {{ $country }}</h3>
                <div class="grid gap-5 lg:grid-cols-2">
                    @foreach($list as $b)
                        <article class="card overflow-hidden">
                            <div class="relative aspect-[16/7] bg-ink-100">
                                <div class="absolute inset-0 flex items-center justify-center"><span class="img-spinner !relative !left-auto !top-auto !translate-x-0 !translate-y-0"></span></div>
                                <iframe title="Map: {{ $b->name }}" loading="lazy" class="relative h-full w-full border-0" referrerpolicy="no-referrer-when-downgrade" src="{{ $b->map_url }}"></iframe>
                            </div>
                            <div class="p-5">
                                <div class="flex flex-wrap items-center gap-2"><h4 class="text-[15px] font-semibold">{{ $b->name }}</h4><span class="badge {{ $b->is_hq ? 'badge-gold' : 'badge-grey' }}">{{ $b->type }}</span></div>
                                @if($b->notes)<p class="mt-2 text-[13px] leading-relaxed text-ink-500">{{ $b->notes }}</p>@endif
                                <ul class="mt-3 space-y-1.5 text-[13px] text-ink-600">
                                    @if($b->address)<li class="flex gap-2"><i class="fa-solid fa-location-dot mt-0.5 w-4 text-gold-600"></i>{{ $b->address }}</li>@endif
                                    @if($b->phone)<li class="flex gap-2"><i class="fa-solid fa-phone mt-0.5 w-4 text-gold-600"></i><a href="tel:{{ preg_replace('/\s+/', '', $b->phone) }}" class="hover:text-gold-700">{{ $b->phone }}</a></li>@endif
                                    @if($b->email)<li class="flex gap-2"><i class="fa-solid fa-envelope mt-0.5 w-4 text-gold-600"></i><a href="mailto:{{ $b->email }}" class="hover:text-gold-700">{{ $b->email }}</a></li>@endif
                                </ul>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <a target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($b->map_query ?: $b->address) }}" class="btn btn-outline btn-sm"><i class="fa-solid fa-diamond-turn-right"></i> Directions</a>
                                    @if($b->whatsapp)<a target="_blank" rel="noopener" href="https://wa.me/{{ preg_replace('/\D/', '', $b->whatsapp) }}?text={{ rawurlencode('Hi ISP Technologies, I would like to contact the '.$b->name) }}" class="btn btn-wa btn-sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>@endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>
@endsection
