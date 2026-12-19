<article class="card card-hover group flex h-full flex-col">
    <a href="{{ route('news.show', $n->slug) }}" class="block">
        <x-img :src="$n->image_url" :alt="$n->title" class="aspect-[16/9]" img-class="transition duration-700 group-hover:scale-105" :fallback="route('art', ['kind' => $n->icon ?: 'chip', 'seed' => $n->id])" />
    </a>
    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-center gap-3 text-[11px] text-ink-400">
            @if($n->category)<a href="{{ route('news.category', $n->category->slug) }}" class="badge badge-gold hover:bg-gold-200"><i class="{{ $n->category->icon }}"></i> {{ $n->category->name }}</a>@endif
            <span><i class="fa-regular fa-calendar mr-1"></i>{{ $n->published_at->format('d M Y') }}</span>
        </div>
        <h3 class="mt-3 line-clamp-2 text-[1.02rem] font-semibold leading-snug"><a href="{{ route('news.show', $n->slug) }}" class="hover:text-gold-700">{{ $n->title }}</a></h3>
        <p class="mt-2 line-clamp-3 flex-1 text-[13.5px] leading-relaxed text-ink-500">{{ $n->excerpt }}</p>
        <div class="mt-4 flex items-center justify-between text-xs text-ink-400">
            <span><i class="fa-regular fa-clock mr-1"></i>{{ $n->reading_time }} min read</span>
            <a href="{{ route('news.show', $n->slug) }}" class="font-semibold text-ink-900 group-hover:text-gold-700">Read more <i class="fa-solid fa-arrow-right ml-1 text-[10px]"></i></a>
        </div>
    </div>
</article>
