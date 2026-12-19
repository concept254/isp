@extends('layouts.app')

@section('content')
<x-page-header banner="services" art="shield" title="Our Services" :crumbs="[['Services']]" icon="fa-solid fa-screwdriver-wrench"
    intro="Everything you need to retire, protect and recover value from your IT assets, from collection through data erasure to remarketing and reporting.">
    <form action="{{ route('services') }}" method="get" class="relative mt-6 max-w-lg" data-no-spin>
        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-ink-400"></i>
        <input type="search" name="q" value="{{ $q }}" placeholder="Search services..." class="input !rounded-xl !py-3 pl-11 pr-24">
        <button class="btn btn-gold btn-sm absolute right-1.5 top-1/2 -translate-y-1/2">Search</button>
    </form>
</x-page-header>
<x-page-body key="services" />

<section class="section">
    <div class="wrap">
        @if($q)<p class="mb-6 text-sm text-ink-500">{{ $services->count() }} result(s) for “<b>{{ $q }}</b>” · <a href="{{ route('services') }}" class="font-medium text-gold-700 hover:underline">clear search</a></p>@endif

        @if($services->isEmpty())
            <div class="card p-12 text-center"><i class="fa-solid fa-magnifying-glass text-3xl text-ink-300"></i><p class="mt-3 text-ink-500">No services matched your search.</p><a href="{{ route('contact') }}" class="btn btn-gold mt-4">Ask us directly</a></div>
        @else
            <div class="space-y-8">
                @foreach($services as $i => $s)
                    <article class="reveal card card-hover grid overflow-hidden lg:grid-cols-12">
                        <a href="{{ route('services.show', $s->slug) }}" class="block lg:col-span-4 {{ $i % 2 ? 'lg:order-2' : '' }}">
                            <x-img :src="$s->image_url" :alt="$s->title" class="h-full min-h-[220px]" :fallback="route('art', ['kind' => 'shield', 'seed' => $s->id])" />
                        </a>
                        <div class="p-6 md:p-8 lg:col-span-8">
                            <div class="flex items-center gap-3"><span class="icon-tile"><i class="{{ $s->icon }}"></i></span><h2 class="text-xl font-semibold"><a href="{{ route('services.show', $s->slug) }}" class="hover:text-gold-700">{{ $s->title }}</a></h2></div>
                            <p class="mt-3 text-[14.5px] leading-relaxed text-ink-500">{{ $s->short }}</p>
                            @if($s->features)
                                <ul class="mt-4 grid gap-x-6 gap-y-2 text-[13.5px] text-ink-600 sm:grid-cols-2">
                                    @foreach(array_slice($s->features, 0, 6) as $f)<li class="flex gap-2"><i class="fa-solid fa-check mt-1 text-xs text-gold-600"></i>{{ $f }}</li>@endforeach
                                </ul>
                            @endif
                            <div class="mt-6 flex flex-wrap gap-3">
                                <a href="{{ route('services.show', $s->slug) }}" class="btn btn-dark">View details <i class="fa-solid fa-arrow-right text-xs"></i></a>
                                <a href="{{ route('services.show', $s->slug) }}#enquire" class="btn btn-gold"><i class="fa-solid fa-envelope"></i> Enquire</a>
                                <a href="{{ \App\Support\Site::whatsapp($s->whatsapp_text) }}" target="_blank" rel="noopener" class="btn btn-wa"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section-tight">
    <div class="wrap">
        <div class="dark-surface flex flex-col items-start justify-between gap-5 rounded-3xl p-8 md:flex-row md:items-center">
            <div class="bg-grid absolute inset-0"></div>
            <div class="relative"><h2 class="text-xl font-semibold text-white">Not sure which service you need?</h2><p class="mt-1 text-sm text-ink-300">Tell us about your equipment and we will recommend the right programme.</p></div>
            <a href="{{ route('contact') }}" class="btn btn-gold btn-lg relative">Talk to an expert</a>
        </div>
    </div>
</section>
@endsection
