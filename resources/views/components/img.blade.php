@props(['src', 'alt' => '', 'imgClass' => '', 'fallback' => null, 'eager' => false])
<div {{ $attributes->class(['img-wrap']) }}>
    <span class="img-spinner"></span>
    <img src="{{ $src }}" alt="{{ $alt }}" class="{{ $imgClass }}" @unless($eager) loading="lazy" @endunless data-fallback="{{ $fallback ?? route('art', ['kind' => 'chip', 'seed' => 1]) }}">
</div>
