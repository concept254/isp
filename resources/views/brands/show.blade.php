@extends('layouts.app')

@section('content')
<x-page-header banner="brands" dynamic art="chip" :seed="$brand->id" :image="$brand->image" icon="fa-solid fa-award" :title="$brand->name" :intro="$brand->tagline" :crumbs="[['Our Brand', route('brands')], [$brand->name]]" />

<section class="section">
    <div class="wrap grid items-start gap-10 lg:grid-cols-[1.1fr_.9fr]">
        <div>
            @if($brand->is_own)<span class="badge badge-gold mb-3"><i class="fa-solid fa-star"></i> ISP Technologies house brand</span>@endif
            <h2 class="h-section">{{ $brand->name }}</h2>
            <div class="prose-isp mt-4">{!! $brand->story !!}</div>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="#products" class="btn btn-gold">Shop {{ $brand->name }} <i class="fa-solid fa-arrow-down"></i></a>
                <a href="{{ \App\Support\Site::whatsapp('Hi ISP Technologies, I have a question about '.$brand->name) }}" target="_blank" rel="noopener" class="btn btn-wa"><i class="fa-brands fa-whatsapp"></i> Ask on WhatsApp</a>
            </div>
        </div>
        <div class="card overflow-hidden">
            <x-img :src="$brand->logo ? $brand->logo_url : $brand->image_url" :alt="$brand->name" class="aspect-[4/3]" img-class="object-contain p-6" />
        </div>
    </div>
</section>

<section class="section-tight bg-ink-50" id="products">
    <div class="wrap">
        <x-section-title eyebrow="{{ $brand->name }} range" title="Products from {{ $brand->name }}" />
        @if($products->count())
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($products as $p)<div class="reveal">@include('partials.product-card', ['p' => $p])</div>@endforeach
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        @else
            <div class="card p-8 text-center text-ink-500">No products listed yet. <a href="{{ route('contact') }}" class="font-semibold text-gold-700">Contact us</a> for availability.</div>
        @endif
    </div>
</section>

@if($others->count())
<section class="section-tight">
    <div class="wrap">
        <h3 class="mb-4 text-lg font-semibold">More brands</h3>
        <div class="flex flex-wrap gap-3">@foreach($others as $o)<a href="{{ route('brand.show', $o->slug) }}" class="tag !px-4 !py-2 text-sm hover:text-gold-700">{{ $o->name }}</a>@endforeach</div>
    </div>
</section>
@endif
@endsection
