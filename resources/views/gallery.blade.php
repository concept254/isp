@extends('layouts.app')

@section('content')
<x-page-header banner="gallery" art="monitor" title="Gallery" :crumbs="[['Gallery']]" icon="fa-solid fa-images" intro="A look inside our facilities, processes, logistics and the technology we handle every day." />
<x-page-body key="gallery" />

<section class="section">
    <div class="wrap">
        <div data-vue="GalleryGrid" data-props="{{ json_encode(["items" => $items, "categories" => $categories]) }}">
            <div class="flex justify-center py-16"><span class="spinner text-gold-600" style="width:28px;height:28px"></span></div>
        </div>
        <p class="mt-8 text-center text-xs text-ink-400">Click any picture to enlarge. Use the arrow keys to browse.</p>
    </div>
</section>

<section class="section-tight">
    <div class="wrap">
        <div class="dark-surface flex flex-col items-start justify-between gap-5 rounded-3xl p-8 md:flex-row md:items-center">
            <div class="bg-grid absolute inset-0"></div>
            <div class="relative"><h2 class="text-xl font-semibold text-white">Want to see our process first-hand?</h2><p class="mt-1 text-sm text-ink-300">Arrange a visit to our Johannesburg facility.</p></div>
            <a href="{{ route('contact', ['subject' => 'Facility visit']) }}" class="btn btn-gold btn-lg relative">Book a visit</a>
        </div>
    </div>
</section>
@endsection
