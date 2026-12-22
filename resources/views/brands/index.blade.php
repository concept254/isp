@extends('layouts.app')

@section('content')
<x-page-header banner="brands" art="chip" icon="fa-solid fa-award" title="Our Brand" intro="The ISP Technologies house brand, and the quality brands we supply." :crumbs="[['Our Brand']]" />
<x-page-body key="brands" />
<section class="section">
    <div class="wrap grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @forelse($brands as $b)
            <a href="{{ route('brand.show', $b->slug) }}" class="card card-hover group flex flex-col overflow-hidden">
                <x-img :src="$b->image_url" :alt="$b->name" class="aspect-[16/9]" img-class="transition duration-700 group-hover:scale-105" />
                <div class="flex flex-1 flex-col p-5">
                    @if($b->is_own)<span class="badge badge-gold mb-2 self-start"><i class="fa-solid fa-star"></i> Our house brand</span>@endif
                    <h2 class="text-xl font-semibold group-hover:text-gold-700">{{ $b->name }}</h2>
                    @if($b->tagline)<p class="mt-1 text-sm text-ink-500">{{ $b->tagline }}</p>@endif
                    <span class="mt-4 text-sm font-semibold text-gold-700">View products <i class="fa-solid fa-arrow-right ml-1"></i></span>
                </div>
            </a>
        @empty
            <p class="text-ink-500">Brands will appear here soon.</p>
        @endforelse
    </div>
</section>
@endsection
