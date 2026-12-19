@extends('layouts.app')

@section('content')
<x-page-header banner="error" dynamic art="router" icon="fa-solid fa-triangle-exclamation" title="Page not found" :crumbs="[['404']]" intro="The page may have moved or never existed. Try the search, or head back somewhere familiar." />
<section class="section">
    <div class="wrap flex flex-col items-center text-center">
        <div class="font-display text-[6rem] font-bold leading-none text-gold-500/90">404</div>
        <h2 class="mt-2 text-xl font-semibold">Signal lost. This page cannot be found.</h2>
        <div class="mt-7 flex flex-wrap justify-center gap-3"><a href="{{ route('home') }}" class="btn btn-gold btn-lg">Back to home</a><a href="{{ route('products') }}" class="btn btn-outline btn-lg">Browse the shop</a><a href="{{ route('contact') }}" class="btn btn-outline btn-lg">Contact us</a></div>
    </div>
</section>
@endsection
