@extends('layouts.app')

@section('content')
<x-page-header banner="error" dynamic art="router" icon="fa-solid fa-lock" title="Access restricted" :crumbs="[['403']]" :intro="$exception->getMessage() ?: 'You do not have permission to view this page.'" />
<section class="section">
    <div class="wrap flex flex-col items-center text-center">
        <div class="font-display text-[6rem] font-bold leading-none text-gold-500/90">403</div>
        <div class="mt-7 flex gap-3"><a href="{{ route('home') }}" class="btn btn-gold btn-lg">Back to home</a><a href="{{ route('login') }}" class="btn btn-outline btn-lg">Log in</a></div>
    </div>
</section>
@endsection
