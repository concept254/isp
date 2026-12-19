@extends('layouts.app')

@section('content')
<x-page-header banner="service" dynamic art="shield" :seed="$service->id" :image="$service->image" :title="$service->title" :crumbs="[['Services', route('services')], [$service->title]]" :icon="$service->icon" :intro="$service->short">
    <div class="mt-6 flex flex-wrap gap-3">
        <a href="#enquire" class="btn btn-gold btn-lg"><i class="fa-solid fa-envelope"></i> Enquire now</a>
        <a href="{{ \App\Support\Site::whatsapp($service->whatsapp_text) }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg"><i class="fa-brands fa-whatsapp"></i> WhatsApp us</a>
    </div>
</x-page-header>

<section class="section">
    <div class="wrap grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <x-img :src="$service->image_url" :alt="$service->title" eager class="mb-8 aspect-[21/9] rounded-2xl" :fallback="route('art', ['kind' => 'shield', 'seed' => $service->id])" />
            <div class="prose-isp">{!! $service->body !!}</div>

            @if($service->features)
                <h2 class="mb-4 mt-10 text-xl font-semibold">Key features</h2>
                <div class="grid gap-3 sm:grid-cols-2">
                    @foreach($service->features as $f)
                        <div class="flex items-start gap-3 rounded-xl border border-ink-100 bg-white p-4"><span class="icon-tile-gold !h-8 !w-8 !rounded-lg !text-sm"><i class="fa-solid fa-check"></i></span><span class="text-[14px] font-medium text-ink-700">{{ $f }}</span></div>
                    @endforeach
                </div>
            @endif

            @if($service->process)
                <h2 class="mb-5 mt-10 text-xl font-semibold">How it works</h2>
                <ol class="relative space-y-6 border-l-2 border-gold-200 pl-6">
                    @foreach($service->process as $i => $step)
                        <li class="relative"><span class="absolute -left-[37px] flex h-7 w-7 items-center justify-center rounded-full bg-ink-900 font-mono text-[11px] font-bold text-gold-400">{{ $i + 1 }}</span><h3 class="text-[15px] font-semibold">{{ $step['title'] }}</h3><p class="mt-1 text-[13.5px] text-ink-500">{{ $step['text'] }}</p></li>
                    @endforeach
                </ol>
            @endif
        </div>

        <aside class="space-y-6 lg:col-span-4">
            <div id="enquire" class="card scroll-mt-28 p-6">
                <h3 class="flex items-center gap-2 text-base font-semibold"><i class="fa-solid fa-envelope text-gold-600"></i> Enquire about {{ $service->title }}</h3>
                <div class="mt-4">@include('partials.enquiry-form', ['type' => 'service', 'service' => $service, 'placeholder' => 'Tell us what you need: type of equipment, quantities and where it is located.', 'button' => 'Send enquiry'])</div>
                <div class="my-4 flex items-center gap-3 text-[11px] uppercase tracking-widest text-ink-300"><span class="h-px flex-1 bg-ink-100"></span>or<span class="h-px flex-1 bg-ink-100"></span></div>
                <a href="{{ \App\Support\Site::whatsapp($service->whatsapp_text) }}" target="_blank" rel="noopener" class="btn btn-wa btn-block"><i class="fa-brands fa-whatsapp text-base"></i> Chat on WhatsApp</a>
                <a href="tel:{{ preg_replace('/\s+/', '', $site['phone']) }}" class="btn btn-outline btn-block mt-2"><i class="fa-solid fa-phone"></i> {{ $site['phone'] }}</a>
            </div>
            <div class="card p-5">
                <h3 class="mb-3 text-sm font-semibold">All services</h3>
                <ul class="space-y-1">
                    @foreach($all as $s)
                        <li><a href="{{ route('services.show', $s->slug) }}" class="flex items-center gap-3 rounded-lg px-3 py-2 text-[13px] transition {{ $s->id === $service->id ? 'bg-ink-900 text-gold-300' : 'text-ink-600 hover:bg-ink-50 hover:text-ink-900' }}"><i class="{{ $s->icon }} w-4 text-center"></i>{{ $s->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>

<section class="section-tight bg-ink-50">
    <div class="wrap">
        <x-section-title eyebrow="Related services" title="You may also need" />
        <div class="grid gap-5 md:grid-cols-3">@foreach($related as $s)@include('partials.service-card', ['s' => $s])@endforeach</div>
    </div>
</section>
@endsection
