<section class="section-tight border-y border-ink-100 bg-white">
    <div class="wrap">
        <p class="mb-6 text-center text-[11px] font-semibold uppercase tracking-[.25em] text-ink-400">Trusted by leading organisations</p>
        <div data-carousel data-autoplay="2600" class="relative">
            <div class="carousel-track !gap-6">
                @foreach($clients as $c)
                    <div class="flex h-20 w-48 items-center justify-center rounded-xl border border-ink-100 bg-ink-50/60 px-4 grayscale transition hover:border-gold-300 hover:bg-white hover:grayscale-0">
                        @if($c->logo)
                            <img src="{{ \App\Support\Media::url($c->logo) }}" alt="{{ $c->name }}" class="max-h-12 w-auto object-contain" loading="lazy" onerror="this.outerHTML='<span class=&quot;text-center font-display text-[15px] font-semibold text-ink-700&quot;>'+this.alt.replace(/[<>&]/g,'')+'</span>'">
                        @else
                            <span class="text-center font-display text-[15px] font-semibold tracking-tight text-ink-700"><i class="fa-solid fa-building mr-1.5 text-gold-600"></i>{{ $c->name }}</span>
                        @endif
                    </div>
                @endforeach
                @foreach($clients as $c)
                    <div class="flex h-20 w-48 items-center justify-center rounded-xl border border-ink-100 bg-ink-50/60 px-4 grayscale transition hover:border-gold-300 hover:bg-white hover:grayscale-0" aria-hidden="true">
                        @if($c->logo)
                            <img src="{{ \App\Support\Media::url($c->logo) }}" alt="" class="max-h-12 w-auto object-contain" loading="lazy" onerror="this.outerHTML='<span class=&quot;text-center font-display text-[15px] font-semibold text-ink-700&quot;>'+this.alt.replace(/[<>&]/g,'')+'</span>'">
                        @else
                            <span class="text-center font-display text-[15px] font-semibold tracking-tight text-ink-700"><i class="fa-solid fa-building mr-1.5 text-gold-600"></i>{{ $c->name }}</span>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
