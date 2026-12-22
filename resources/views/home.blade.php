@extends('layouts.app')

@section('content')
{{-- HERO --}}
<div data-vue="HeroSlider" data-props="{{ json_encode(["slides" => $slides]) }}">
    <section class="dark-surface flex min-h-[500px] items-center justify-center md:min-h-[540px]">
        <div class="text-center"><span class="spinner text-gold-500" style="width:28px;height:28px"></span><h1 class="mt-4 text-2xl font-semibold text-white">{{ $site['tagline'] }}</h1></div>
    </section>
</div>

{{-- TRUST STRIP --}}
<section class="relative z-10 -mt-px border-b border-ink-100 bg-white">
    <div class="wrap grid grid-cols-2 divide-x divide-ink-100 md:grid-cols-4">
        @foreach([
            ['fa-solid fa-boxes-packing', 50000, '+', 'Assets processed every year', 0],
            ['fa-solid fa-leaf', 1.5, '%', 'Or less ends up as e-waste', 1],
            ['fa-solid fa-truck-fast', 48, 'h', 'Typical collection turnaround', 0],
            ['fa-solid fa-award', 8, '+', 'Years of experience', 0],
        ] as [$ic, $n, $suf, $label, $dec])
            <div class="flex items-center gap-3 px-4 py-6 md:px-6">
                <span class="icon-tile shrink-0"><i class="{{ $ic }}"></i></span>
                <div>
                    <div class="font-display text-xl font-semibold text-ink-900">@if($suf === '%')&lt; @endif<span data-count="{{ $n }}" data-dec="{{ $dec }}" data-suffix="{{ $suf }}">{{ $n }}{{ $suf }}</span></div>
                    <div class="text-[12px] leading-tight text-ink-500">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- FEATURED SERVICES --}}
<section class="section bg-ink-50 bg-grid-light">
    <div class="wrap">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <x-section-title class="!mb-0" eyebrow="What we do" title="Services built around your assets" text="From the moment equipment leaves your site to the final report, every step is secure, tracked and accountable." />
            <a href="{{ route('services') }}" class="btn btn-outline">All services <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
        <div data-carousel data-autoplay="5500" class="relative">
            <div class="carousel-track">
                @foreach($services as $s)
                    <div class="w-[85%] sm:w-[46%] lg:w-[31.5%] xl:w-[23.8%]">@include('partials.service-card', ['s' => $s])</div>
                @endforeach
            </div>
            <div class="mt-4 flex justify-center gap-2">
                <button type="button" data-prev class="carousel-btn" aria-label="Previous"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                <button type="button" data-next class="carousel-btn" aria-label="Next"><i class="fa-solid fa-chevron-right text-xs"></i></button>
            </div>
        </div>
    </div>
</section>

{{-- ABOUT INTRO --}}
<section class="section">
    <div class="wrap grid items-center gap-12 lg:grid-cols-2">
        <div class="reveal relative">
            <div class="dark-surface rounded-3xl p-8 md:p-10">
                <div class="bg-grid absolute inset-0"></div>
                <svg class="pointer-events-none absolute -right-8 -top-8 h-56 w-56" viewBox="0 0 200 200" fill="none" aria-hidden="true"><path d="M40 20A120 120 0 0 1 180 160" stroke="#f5b301" stroke-opacity=".6" stroke-width="3" stroke-linecap="round"/><path d="M40 -4A144 144 0 0 1 204 160" stroke="#f5b301" stroke-opacity=".35" stroke-width="4" stroke-linecap="round"/></svg>
                <div class="relative grid grid-cols-2 gap-4">
                    @foreach([['fa-solid fa-shield-halved','NIST 800-88','Blancco data erasure'],['fa-solid fa-chart-line','Reporting','Asset-level, portal-based'],['fa-solid fa-recycle','Reuse first','< 1.5% to e-waste'],['fa-solid fa-earth-africa','Regional reach','SA · Mozambique · partners']] as [$ic,$t,$d])
                        <div class="card-dark p-4"><i class="{{ $ic }} text-xl text-gold-400"></i><div class="mt-3 text-sm font-semibold text-white">{{ $t }}</div><div class="text-xs text-ink-300">{{ $d }}</div></div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="reveal">
            <span class="eyebrow">About ISP Technologies SA</span>
            <h2 class="h-section mt-2">Great people, robust processes and exceptional customer service</h2>
            @php $hb = \App\Support\Site::banner('home')->body; @endphp
            @if(filled($hb))<div class="prose-isp lead mt-4">{!! $hb !!}</div>@else
            <p class="lead mt-4">ISP Technologies SA is a provider of IT asset management and disposal services. We make IT asset management and disposals as seamless and easy as possible, so your team can focus on the business while we take care of collection, secure data erasure, decommissioning, remarketing and reporting.</p>
            @endif
            <ul class="mt-5 grid gap-3 text-[14px] text-ink-600 sm:grid-cols-2">
                @foreach(['Collections usually within 48 hours','Priced per job, offset against asset value','Decommissioning and reporting at no extra charge','Drop-off facilities in Johannesburg and Maputo','Dedicated project managers','Online portal for reports and tracking'] as $li)
                    <li class="flex gap-2"><i class="fa-solid fa-circle-check mt-1 text-gold-600"></i>{{ $li }}</li>
                @endforeach
            </ul>
            <div class="mt-7 flex flex-wrap gap-3">
                <a href="{{ route('about') }}" class="btn btn-dark">More about us <i class="fa-solid fa-arrow-right text-xs"></i></a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Book a free consultation</a>
            </div>
        </div>
    </div>
</section>

{{-- HOW IT WORKS --}}
<section class="dark-surface section">
    <div class="bg-grid absolute inset-0"></div>
    <div class="wrap relative">
        <x-section-title center eyebrow="How it works" title="From your site to a signed-off report" text="A simple, transparent process with a clear audit trail at every stage." />
        <div class="grid gap-4 md:grid-cols-5">
            @foreach([['fa-solid fa-phone-volume','Request','Tell us what you have and where it is.'],['fa-solid fa-truck-fast','Collect','Quote agreed, collection usually within 48 hours.'],['fa-solid fa-shield-halved','Erase','Blancco erasure to NIST 800-88.'],['fa-solid fa-microscope','Diagnose','Specification, condition and tests recorded.'],['fa-solid fa-file-circle-check','Report','Remarket, remit and report via portal.']] as $i => [$ic,$t,$d])
                <div class="reveal card-dark relative p-5 text-center" style="transition-delay: {{ $i * 80 }}ms">
                    <span class="absolute -top-3 left-1/2 -translate-x-1/2 rounded-full bg-gold-500 px-2.5 py-0.5 font-mono text-[11px] font-bold text-ink-900">0{{ $i + 1 }}</span>
                    <i class="{{ $ic }} mt-2 text-2xl text-gold-400"></i>
                    <h3 class="mt-3 text-sm font-semibold text-white">{{ $t }}</h3>
                    <p class="mt-1 text-xs leading-relaxed text-ink-300">{{ $d }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- TRUST STRIP --}}
<section class="border-y border-ink-100 bg-white">
    <div class="wrap grid gap-4 py-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach([['fa-truck-fast','Nationwide delivery','South Africa and Mozambique'],['fa-shield-halved','Warranty & setup','Tested, supported, backed'],['fa-mobile-screen-button','Wallet & card payments','M-Pesa, e-Mola, Mkesh, cards, EFT'],['fa-location-dot','Local shops','Johannesburg and Maputo']] as [$ic,$t,$d])
            <div class="flex items-center gap-3"><span class="grid h-11 w-11 place-items-center rounded-xl bg-gold-100 text-gold-700"><i class="fa-solid {{ $ic }}"></i></span><div><div class="text-sm font-semibold text-ink-900">{{ $t }}</div><div class="text-xs text-ink-500">{{ $d }}</div></div></div>
        @endforeach
    </div>
</section>

{{-- FEATURED PRODUCTS --}}
<section class="section">
    <div class="wrap">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <x-section-title class="!mb-0" eyebrow="Tech store" title="Featured products" text="Tested, data-sanitised and ready for business. Order online or ask for a price." />
            <a href="{{ route('products') }}" class="btn btn-outline">Shop all <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
        <div data-carousel data-autoplay="4500" class="relative">
            <div class="carousel-track">
                @foreach($products as $p)
                    <div class="w-[78%] sm:w-[45%] lg:w-[31.5%] xl:w-[23.8%]">@include('partials.product-card', ['p' => $p])</div>
                @endforeach
            </div>
            <div class="mt-4 flex justify-center gap-2">
                <button type="button" data-prev class="carousel-btn" aria-label="Previous"><i class="fa-solid fa-chevron-left text-xs"></i></button>
                <button type="button" data-next class="carousel-btn" aria-label="Next"><i class="fa-solid fa-chevron-right text-xs"></i></button>
            </div>
        </div>
    </div>
</section>

{{-- SPECIALS --}}
@if($specials->count())
<section class="section-tight bg-ink-50">
    <div class="wrap">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
            <div><span class="eyebrow">Limited stock</span><h2 class="h-section mt-2"><i class="fa-solid fa-fire mr-1 text-gold-500"></i> This week’s specials</h2></div>
            <a href="{{ route('specials') }}" class="btn btn-gold">All specials</a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($specials as $p)@include('partials.product-card', ['p' => $p])@endforeach
        </div>
    </div>
</section>
@endif

{{-- OUR BRAND --}}
@if($brand)
<section class="bg-ink-900 py-8 text-white">
    <div class="wrap">
        <div class="flex flex-col gap-6 lg:flex-row lg:items-center">
            <div class="lg:w-[34%]">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-gold-500/15 text-gold-300"><i class="fa-solid fa-award text-lg"></i></span>
                    <div>
                        <div class="text-[11px] font-semibold uppercase tracking-[.18em] text-gold-400">Our brand</div>
                        <h2 class="font-display text-2xl font-semibold !text-white">{{ $brand->name }}</h2>
                    </div>
                </div>
                @if($brand->tagline)<p class="mt-3 text-sm font-medium text-gold-300">{{ $brand->tagline }}</p>@endif
                <p class="mt-1 text-[13px] leading-relaxed text-ink-300">Assembled and tested in Maputo, with local warranty and support.</p>
                <div class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('brand.show', $brand->slug) }}" class="btn btn-gold btn-sm">Explore {{ $brand->name }} <i class="fa-solid fa-arrow-right text-[10px]"></i></a>
                    <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I would like to know more about '.$brand->name.'.') }}" target="_blank" rel="noopener" class="btn btn-ghost-light btn-sm"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                </div>
            </div>
            <div class="-mx-1 flex flex-1 snap-x gap-3 overflow-x-auto px-1 pb-2 lg:grid lg:grid-cols-4 lg:overflow-visible lg:pb-0">
                @foreach($brandProducts as $p)
                    @php $pp = $p->current_price; [$main] = \App\Support\Site::shown($pp, $p->currency); @endphp
                    <a href="{{ route('products.show', $p->slug) }}" class="group block w-40 shrink-0 snap-start overflow-hidden rounded-xl bg-white/5 ring-1 ring-white/10 transition hover:ring-gold-400 lg:w-auto">
                        <x-img :src="$p->image_url" :alt="$p->name" class="aspect-square" img-class="transition duration-500 group-hover:scale-105" :fallback="route('art', ['kind' => $p->category?->art_kind ?? 'chip', 'seed' => $p->id])" />
                        <div class="p-3">
                            <div class="line-clamp-2 text-[12.5px] font-medium leading-snug text-white">{{ $p->name }}</div>
                            @if($pp !== null)<div class="mt-1 text-[13px] font-semibold text-gold-300">{{ $main }}</div>@endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- NEWS --}}
<section class="section">
    <div class="wrap">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <x-section-title class="!mb-0" eyebrow="Tech news & insights" title="Latest from the ISP blog" text="Practical guidance on data security, hardware, networking and sustainability." />
            <a href="{{ route('news') }}" class="btn btn-outline">All articles <i class="fa-solid fa-arrow-right text-xs"></i></a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @foreach($news as $n)<div class="reveal">@include('partials.news-card', ['n' => $n])</div>@endforeach
        </div>
    </div>
</section>

{{-- FAQ + SUBSCRIBE --}}
<section class="section bg-ink-50">
    <div class="wrap grid gap-12 lg:grid-cols-5">
        <div class="lg:col-span-3">
            <x-section-title eyebrow="FAQs" title="Questions we hear most" />
            <div class="space-y-3">
                @foreach($faqs as $f)
                    <details class="faq overflow-hidden rounded-xl border border-ink-100 bg-white transition">
                        <summary>{{ $f->question }}<span class="faq-icon"><i class="fa-solid fa-plus"></i></span></summary>
                        <p class="px-5 pb-5 text-[14px] leading-relaxed text-ink-500">{{ $f->answer }}</p>
                    </details>
                @endforeach
            </div>
            <a href="{{ route('faqs') }}" class="btn btn-dark mt-6">View all FAQs</a>
        </div>
        <div class="lg:col-span-2">
            <div class="dark-surface rounded-3xl p-7">
                <div class="bg-grid absolute inset-0"></div>
                <div class="relative">
                    <span class="icon-tile-gold"><i class="fa-solid fa-paper-plane"></i></span>
                    <h3 class="mt-4 text-xl font-semibold text-white">Stay in the loop</h3>
                    <p class="mt-2 text-sm text-ink-300">Specials, new stock and practical IT asset advice. No spam, unsubscribe any time.</p>
                    <form data-subscribe action="{{ route('subscribe') }}" method="post" class="mt-5 space-y-3">
                        @csrf
                        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
                        <input type="text" name="name" placeholder="Your name (optional)" class="w-full rounded-lg border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white placeholder:text-ink-400 focus:border-gold-500 focus:outline-none">
                        <input type="email" name="email" required placeholder="Email address" class="w-full rounded-lg border border-white/10 bg-white/5 px-3.5 py-2.5 text-sm text-white placeholder:text-ink-400 focus:border-gold-500 focus:outline-none">
                        <button type="submit" class="btn btn-gold btn-block">Subscribe <i class="fa-solid fa-arrow-right text-xs"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CLIENTS --}}
@include('partials.clients', ['clients' => $clients])

{{-- CTA --}}
<section class="section-tight">
    <div class="wrap">
        <div class="dark-surface flex flex-col items-start justify-between gap-6 rounded-3xl p-8 md:flex-row md:items-center md:p-10">
            <div class="bg-grid absolute inset-0"></div>
            <div class="relative"><h2 class="text-xl font-semibold text-white md:text-2xl">Retiring equipment? Get a free, no-obligation quote.</h2><p class="mt-2 text-sm text-ink-300">Tell us what you have and we will come back with a plan, usually within one business day.</p></div>
            <div class="relative flex flex-wrap gap-3">
                <a href="{{ route('contact') }}" class="btn btn-gold btn-lg">Request a quote</a>
                <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I would like a quote for retiring IT equipment.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
            </div>
        </div>
    </div>
</section>
@endsection
