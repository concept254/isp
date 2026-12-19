@props(['key'])
@php $body = \App\Support\Site::banner($key)->body; @endphp
@if(filled($body))
<section class="section-tight">
    <div class="wrap max-w-4xl"><div class="prose-isp">{!! $body !!}</div></div>
</section>
@endif
