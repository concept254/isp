@extends('layouts.app')

@push('head')
<script type="application/ld+json">
{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->flatten()->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->values()], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

@section('content')
<x-page-header banner="faqs" art="doc" title="Frequently Asked Questions" :crumbs="[['FAQs']]" icon="fa-solid fa-circle-question" intro="Quick answers about data erasure, collections, remarketing, orders and support.">
    <div class="relative mt-6 max-w-lg"><i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-sm text-ink-400"></i><input data-faq-search type="search" placeholder="Search the FAQs..." class="input !rounded-xl !py-3 pl-11"></div>
</x-page-header>
<x-page-body key="faqs" />

<section class="section">
    <div class="wrap grid gap-10 lg:grid-cols-12">
        <div class="lg:col-span-8">
            <div data-faq-tabs class="mb-8 flex flex-wrap gap-2">
                <button data-faq-tab="all" class="btn btn-gold btn-sm">All</button>
                @foreach($faqs->keys() as $cat)<button data-faq-tab="{{ $cat }}" class="btn btn-outline btn-sm">{{ $cat }}</button>@endforeach
            </div>
            @foreach($faqs as $cat => $items)
                <div data-faq-group="{{ $cat }}" class="mb-8">
                    <h2 class="mb-3 flex items-center gap-2 text-base font-semibold"><span class="h-5 w-1 rounded bg-gold-500"></span>{{ $cat }}</h2>
                    <div class="space-y-3">
                        @foreach($items as $f)
                            <details class="faq overflow-hidden rounded-xl border border-ink-100 bg-white transition"><summary>{{ $f->question }}<span class="faq-icon"><i class="fa-solid fa-plus"></i></span></summary><p class="px-5 pb-5 text-[14px] leading-relaxed text-ink-500">{{ $f->answer }}</p></details>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
        <aside class="space-y-5 lg:col-span-4">
            <div class="dark-surface rounded-2xl p-6"><div class="bg-grid absolute inset-0"></div><div class="relative"><span class="icon-tile-gold"><i class="fa-solid fa-headset"></i></span><h3 class="mt-4 text-lg font-semibold text-white">Still have questions?</h3><p class="mt-2 text-sm text-ink-300">Our team is happy to help.</p><div class="mt-4 space-y-2"><a href="{{ route('contact') }}" class="btn btn-gold btn-block">Contact us</a><a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I have a question.') }}" target="_blank" rel="noopener" class="btn btn-wa btn-block"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a><a href="{{ route('support') }}" class="btn btn-ghost-light btn-block">Support centre</a></div></div></div>
        </aside>
    </div>
</section>
@endsection
