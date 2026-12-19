@props(['eyebrow' => null, 'title', 'text' => null, 'center' => false])
<div {{ $attributes->class(['mb-9 max-w-2xl', 'mx-auto text-center' => $center]) }}>
    @if($eyebrow)<span class="eyebrow {{ $center ? 'justify-center' : '' }}">{{ $eyebrow }}</span>@endif
    <h2 class="h-section mt-2">{{ $title }}</h2>
    @if($text)<p class="lead mt-3">{{ $text }}</p>@endif
</div>
