@php $wa = \App\Support\Site::whatsapp($s->whatsapp_text ?: 'Hi ISP Technologies, I would like to know more about '.$s->title); @endphp
<article class="card card-hover group flex h-full flex-col p-6">
    <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-gold-500/10 transition duration-500 group-hover:scale-150"></div>
    <span class="icon-tile transition group-hover:bg-gold-500 group-hover:text-ink-900"><i class="{{ $s->icon ?: 'fa-solid fa-gear' }}"></i></span>
    <h3 class="mt-4 text-[1.05rem] font-semibold"><a href="{{ route('services.show', $s->slug) }}" class="hover:text-gold-700">{{ $s->title }}</a></h3>
    <p class="mt-2 flex-1 text-[13.5px] leading-relaxed text-ink-500">{{ $s->short }}</p>
    <div class="mt-5 flex items-center justify-between">
        <a href="{{ route('services.show', $s->slug) }}" class="inline-flex items-center gap-2 text-[13px] font-semibold text-ink-900 transition group-hover:text-gold-700">Learn more <i class="fa-solid fa-arrow-right text-xs transition group-hover:translate-x-1"></i></a>
        <a href="{{ $wa }}" target="_blank" rel="noopener" class="flex h-8 w-8 items-center justify-center rounded-full bg-[#25d366]/10 text-[#1fb458] transition hover:bg-[#25d366] hover:text-white" aria-label="WhatsApp about {{ $s->title }}"><i class="fa-brands fa-whatsapp"></i></a>
    </div>
</article>
