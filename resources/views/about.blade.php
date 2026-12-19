@extends('layouts.app')

@section('content')
<x-page-header banner="about" art="globe" title="About ISP Technologies SA" :crumbs="[['About us']]" icon="fa-solid fa-circle-info"
    intro="Forward thinking IT asset management, delivered through great people, robust processes and exceptional customer service." />

{{-- Story --}}
<section class="section">
    <div class="wrap grid gap-12 lg:grid-cols-2">
        <div class="reveal">
            <span class="eyebrow">Who we are</span>
            <h2 class="h-section mt-2">Making IT asset management and disposal seamless</h2>
            <div class="prose-isp mt-4">
                @php $ab = \App\Support\Site::banner('about')->body; @endphp
                @if(filled($ab)){!! $ab !!}@else
                <p>ISP Technologies SA provides IT asset management and disposal services to corporates, financial institutions, retailers and public-sector organisations. Our aim is simple: to make the retirement of technology as seamless and easy as possible, while protecting your data, recovering value and keeping you accountable to your own stakeholders.</p>
                <p>We hire passionate people, and every client is supported by a dedicated project manager and a dedicated logistics manager. Performance is measured monthly with internal and external reports, so you can see how your programme is doing and where it can improve.</p>
                <p>Our South African processing facility handles more than 50,000 assets a year, and less than 1.5% of them end up as e-waste. The rest is remarketed, redeployed or harvested for parts.</p>
            @endif
            </div>
        </div>
        <div class="reveal grid grid-cols-2 gap-4 self-start">
            @foreach([['fa-solid fa-boxes-packing','50,000+','Assets processed per year'],['fa-solid fa-leaf','< 1.5%','Becomes e-waste'],['fa-solid fa-truck-fast','48 hours','Typical collection time'],['fa-solid fa-award','8+ years','Experience in the industry']] as [$ic,$n,$l])
                <div class="card p-5"><span class="icon-tile"><i class="{{ $ic }}"></i></span><div class="mt-3 font-display text-2xl font-semibold text-ink-900">{{ $n }}</div><div class="text-xs text-ink-500">{{ $l }}</div></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Mission / values --}}
<section class="section dark-surface">
    <div class="bg-grid absolute inset-0"></div>
    <div class="wrap relative">
        <x-section-title center eyebrow="What drives us" title="Our principles" />
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            @foreach([['fa-solid fa-user-shield','Security first','Data is erased to NIST 800-88 and every device is reported on, so you always have an audit trail.'],['fa-solid fa-recycle','Reuse before recycle','We prioritise remarketing and parts harvesting so equipment keeps working for as long as possible.'],['fa-solid fa-eye','Transparency','Per-job pricing, clear reporting and an online portal mean no surprises.'],['fa-solid fa-handshake','Partnership','Dedicated managers, monthly performance reporting and real people on the phone.']] as $i => [$ic,$t,$d])
                <div class="reveal card-dark p-6" style="transition-delay: {{ $i * 80 }}ms"><span class="icon-tile-gold"><i class="{{ $ic }}"></i></span><h3 class="mt-4 text-base font-semibold text-white">{{ $t }}</h3><p class="mt-2 text-[13px] leading-relaxed text-ink-300">{{ $d }}</p></div>
            @endforeach
        </div>
    </div>
</section>

{{-- Process & standards --}}
<section class="section">
    <div class="wrap grid gap-12 lg:grid-cols-2">
        <div>
            <span class="eyebrow">Our process</span>
            <h2 class="h-section mt-2">Secure from collection to certificate</h2>
            <ol class="mt-6 space-y-5">
                @foreach([['Collection & logistics','Our logistics manager coordinates collection from anywhere in South Africa, usually within 48 hours, or you can drop off in Johannesburg or Maputo.'],['Receiving & logging','Assets are counted against the manifest and logged by serial number.'],['Data erasure','Drives are erased with Blancco to NIST 800-88. Failed drives are destroyed.'],['Diagnostics & grading','Automated diagnostics record specification, physical condition and test results.'],['Remarketing or recycling','Assets are sold locally or internationally, parts are harvested, and the remainder goes to a certified recycler.'],['Reporting','Reports, certificates and proceeds are delivered, with everything available on the portal.']] as $i => [$t,$d])
                    <li class="flex gap-4"><span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-ink-900 font-mono text-xs font-bold text-gold-400">{{ $i + 1 }}</span><div><h3 class="text-[15px] font-semibold">{{ $t }}</h3><p class="mt-1 text-[13.5px] leading-relaxed text-ink-500">{{ $d }}</p></div></li>
                @endforeach
            </ol>
        </div>
        <div class="space-y-5">
            <div class="card p-6">
                <h3 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-earth-africa text-gold-600"></i> Where we operate</h3>
                <ul class="mt-3 space-y-2 text-[14px] text-ink-600">
                    <li><b>Johannesburg, South Africa:</b> head office and processing facility.</li>
                    <li><b>Maputo, Mozambique:</b> dedicated drop-off facility.</li>
                    <li><b>Nationwide:</b> collection and drop-off, with returns through our partner network.</li>
                    <li><b>International:</b> requests handled on enquiry.</li>
                </ul>
                <a href="{{ route('contact') }}" class="btn btn-outline btn-sm mt-4">See branches &amp; maps</a>
            </div>
            <div class="card p-6">
                <h3 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-headset text-gold-600"></i> Support you can rely on</h3>
                <p class="mt-2 text-[14px] leading-relaxed text-ink-500">Registered clients get a dedicated support desk: log tickets, follow progress, view orders and get priority handling. Everyone can reach us by phone, WhatsApp and email.</p>
                <div class="mt-4 flex flex-wrap gap-2"><a href="{{ route('support') }}" class="btn btn-dark btn-sm">Support centre</a><a href="{{ route('register') }}" class="btn btn-outline btn-sm">Create an account</a></div>
            </div>
            <div class="card p-6">
                <h3 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-shield-halved text-gold-600"></i> Compliance &amp; standards</h3>
                <p class="mt-2 text-[14px] leading-relaxed text-ink-500">Blancco erasure software, NIST 800-88 sanitisation guidelines, per-device erasure reports and a certified third-party recycler for whatever cannot be reused. Read our <a class="font-medium text-gold-700 underline" href="{{ route('page', 'popia-statement') }}">POPIA &amp; data security statement</a>.</p>
            </div>
        </div>
    </div>
</section>

{{-- Services overview --}}
<section class="section-tight bg-ink-50">
    <div class="wrap">
        <x-section-title eyebrow="Services" title="What we offer" />
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($services as $s)
                <a href="{{ route('services.show', $s->slug) }}" class="card card-hover flex items-center gap-4 p-4"><span class="icon-tile shrink-0"><i class="{{ $s->icon }}"></i></span><span><span class="block text-sm font-semibold text-ink-900">{{ $s->title }}</span><span class="line-clamp-1 text-xs text-ink-500">{{ $s->short }}</span></span></a>
            @endforeach
        </div>
    </div>
</section>

{{-- Team --}}
<section class="section">
    <div class="wrap">
        <x-section-title center eyebrow="Our people" title="The teams behind the process" text="Specialists in logistics, data security, diagnostics, remarketing and client support." />
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($team as $i => $m)
                <div class="reveal card card-hover p-6 text-center" style="transition-delay: {{ ($i % 4) * 70 }}ms">
                    @if($m->photo)
                        @if($m->photo)<x-img :src="\App\Support\Media::url($m->photo)" :alt="$m->name" class="mx-auto h-24 w-24 rounded-full" />@else<span class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-ink-900 text-3xl text-gold-400"><i class="{{ $m->icon ?: 'fa-solid fa-user-shield' }}"></i></span>@endif
                    @else
                        <span class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-ink-900 text-3xl text-gold-400 ring-4 ring-gold-500/20"><i class="{{ $m->icon ?: 'fa-solid fa-user' }}"></i></span>
                    @endif
                    <h3 class="mt-4 text-[15px] font-semibold">{{ $m->name }}</h3>
                    <div class="text-xs font-medium text-gold-700">{{ $m->role }}</div>
                    <p class="mt-2 text-[13px] leading-relaxed text-ink-500">{{ $m->bio }}</p>
                    @if($m->email || $m->linkedin)<div class="mt-3 flex justify-center gap-3 text-ink-400">@if($m->email)<a href="mailto:{{ $m->email }}" class="hover:text-gold-700"><i class="fa-solid fa-envelope"></i></a>@endif @if($m->linkedin)<a href="{{ $m->linkedin }}" target="_blank" rel="noopener" class="hover:text-gold-700"><i class="fa-brands fa-linkedin-in"></i></a>@endif</div>@endif
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.clients', ['clients' => $clients])

{{-- FAQs --}}
<section class="section bg-ink-50">
    <div class="wrap max-w-3xl">
        <x-section-title center eyebrow="FAQs" title="Frequently asked questions" />
        <div class="space-y-3">
            @foreach($faqs as $f)
                <details class="faq overflow-hidden rounded-xl border border-ink-100 bg-white"><summary>{{ $f->question }}<span class="faq-icon"><i class="fa-solid fa-plus"></i></span></summary><p class="px-5 pb-5 text-[14px] leading-relaxed text-ink-500">{{ $f->answer }}</p></details>
            @endforeach
        </div>
        <div class="mt-6 text-center"><a href="{{ route('faqs') }}" class="btn btn-dark">See all FAQs</a></div>
    </div>
</section>
@endsection
