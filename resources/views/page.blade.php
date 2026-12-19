@extends('layouts.app')

@section('content')
<x-page-header banner="page" dynamic art="doc" :title="$page->title" :crumbs="[[$page->title]]" icon="fa-solid fa-file-lines" :intro="$page->intro" />
<section class="section">
    <div class="wrap max-w-3xl">
        <div class="prose-isp">{!! $page->content !!}</div>
        <p class="mt-10 border-t border-ink-100 pt-4 text-xs text-ink-400">Last updated {{ $page->updated_at->format('d F Y') }}. Questions? <a href="{{ route('contact') }}" class="text-gold-700 underline">Contact us</a>.</p>
    </div>
</section>
@endsection
