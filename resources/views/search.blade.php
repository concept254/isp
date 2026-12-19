@extends('layouts.app')

@section('content')
<x-page-header banner="search" dynamic art="chip" title="Search" :crumbs="[['Search']]" icon="fa-solid fa-magnifying-glass" :intro="$q ? $total.' result(s) for “'.$q.'” across products, services, news and pages.' : 'Search products, services, news and other offers.'">
    <div class="mt-6 max-w-xl" data-vue="SearchBox" data-props="{{ json_encode(["action" => route("search"), "suggestUrl" => route("search.suggest"), "initial" => $q]) }}">
        <form action="{{ route('search') }}" method="get"><input type="search" name="q" value="{{ $q }}" class="input" placeholder="Search..."></form>
    </div>
</x-page-header>

<section class="section">
    <div class="wrap space-y-12">
        @if(!$q)
            <div class="card p-10 text-center text-ink-500">Type at least two characters above to search.</div>
        @elseif($total === 0)
            <div class="card p-12 text-center"><i class="fa-solid fa-face-frown-open text-4xl text-ink-300"></i><h2 class="mt-4 text-lg font-semibold">Nothing found for “{{ $q }}”</h2><p class="mt-1 text-sm text-ink-500">Check the spelling, try a broader term, or ask us directly. We can source almost anything.</p><div class="mt-5 flex justify-center gap-3"><a href="{{ route('products') }}" class="btn btn-dark">Browse the shop</a><a href="{{ route('contact') }}" class="btn btn-gold">Ask us</a></div></div>
        @endif

        @if($r['services']->count())
            <div><h2 class="mb-4 flex items-center gap-2 text-lg font-semibold"><i class="fa-solid fa-screwdriver-wrench text-gold-600"></i> Services <span class="badge badge-grey">{{ $r['services']->count() }}</span></h2><div class="grid gap-5 md:grid-cols-3">@foreach($r['services'] as $s)@include('partials.service-card', ['s' => $s])@endforeach</div></div>
        @endif
        @if($r['products']->count())
            <div><h2 class="mb-4 flex items-center gap-2 text-lg font-semibold"><i class="fa-solid fa-box text-gold-600"></i> Products <span class="badge badge-grey">{{ $r['products']->count() }}</span></h2><div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">@foreach($r['products'] as $p)@include('partials.product-card', ['p' => $p])@endforeach</div><a href="{{ route('products', ['q' => $q]) }}" class="btn btn-outline mt-5">Filter these in the shop</a></div>
        @endif
        @if($r['news']->count())
            <div><h2 class="mb-4 flex items-center gap-2 text-lg font-semibold"><i class="fa-solid fa-newspaper text-gold-600"></i> News <span class="badge badge-grey">{{ $r['news']->count() }}</span></h2><div class="grid gap-5 md:grid-cols-3">@foreach($r['news'] as $n)@include('partials.news-card', ['n' => $n])@endforeach</div></div>
        @endif
        @if($r['faqs']->count() || $r['pages']->count())
            <div class="grid gap-8 lg:grid-cols-2">
                @if($r['faqs']->count())<div><h2 class="mb-4 flex items-center gap-2 text-lg font-semibold"><i class="fa-solid fa-circle-question text-gold-600"></i> FAQs</h2><div class="space-y-3">@foreach($r['faqs'] as $f)<details class="faq overflow-hidden rounded-xl border border-ink-100 bg-white"><summary>{{ $f->question }}<span class="faq-icon"><i class="fa-solid fa-plus"></i></span></summary><p class="px-5 pb-5 text-[14px] text-ink-500">{{ $f->answer }}</p></details>@endforeach</div></div>@endif
                @if($r['pages']->count())<div><h2 class="mb-4 flex items-center gap-2 text-lg font-semibold"><i class="fa-solid fa-file-lines text-gold-600"></i> Pages</h2><ul class="space-y-3">@foreach($r['pages'] as $pg)<li><a href="{{ route('page', $pg->slug) }}" class="card card-hover block p-4"><div class="text-sm font-semibold">{{ $pg->title }}</div><div class="mt-1 line-clamp-2 text-xs text-ink-500">{{ $pg->intro }}</div></a></li>@endforeach</ul></div>@endif
            </div>
        @endif
    </div>
</section>
@endsection
