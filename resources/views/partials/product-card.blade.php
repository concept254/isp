@php
    $price = $p->current_price;
    $off = $p->on_sale ? round(($p->price - $p->sale_price) / $p->price * 100) : 0;
    $wa = \App\Support\Site::whatsapp('Hi ISP Technologies, I am interested in: '.$p->name.' ('.$p->sku.')');
@endphp
<article class="card card-hover group flex h-full flex-col">
    <a href="{{ route('products.show', $p->slug) }}" class="relative block">
        <x-img :src="$p->image_url" :alt="$p->name" class="aspect-[4/3]" img-class="transition duration-700 group-hover:scale-105" :fallback="route('art', ['kind' => $p->category?->art_kind ?? 'chip', 'seed' => $p->id])" />
        <div class="absolute left-3 top-3 flex flex-col items-start gap-1.5">
            @if($off)<span class="badge badge-gold shadow-sm"><i class="fa-solid fa-fire"></i> {{ $off }}% off</span>@endif
            <span class="badge badge-dark">{{ $p->condition }}</span>
        </div>
        @if(!$p->in_stock)<span class="absolute right-3 top-3 badge badge-red">Out of stock</span>
        @elseif($p->stock_qty <= 3)<span class="absolute right-3 top-3 badge badge-amber">Only {{ $p->stock_qty }} left</span>@endif
    </a>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-center justify-between text-[11px] text-ink-400">
            <span class="uppercase tracking-wider">{{ $p->category?->name }}</span>
            @if($p->brand)<span class="tag">{{ $p->brand }}</span>@endif
        </div>
        <h3 class="mt-1.5 line-clamp-2 min-h-[2.6rem] text-[14px] font-semibold leading-snug text-ink-900">
            <a href="{{ route('products.show', $p->slug) }}" class="hover:text-gold-700">{{ $p->name }}</a>
        </h3>
        <div class="mt-3 flex items-end justify-between">
            @if($price !== null)
                <div>
                    @php [$main, $conv] = \App\Support\Site::shown($price, $p->currency); @endphp
                    <div class="font-display text-lg font-semibold text-ink-900">{{ $main }}</div>
                    @if($conv)<div class="text-[11px] text-ink-400">Priced at {{ \App\Support\Site::money($price, $p->currency) }}</div>
                    @elseif($p->on_sale)<div class="text-xs text-ink-400 line-through">{{ \App\Support\Site::money($p->price, $p->currency) }}</div>@endif
                </div>
            @else
                <div class="text-sm font-semibold text-ink-700"><i class="fa-solid fa-tag mr-1 text-gold-600"></i>Price on request</div>
            @endif
        </div>
        <div class="mt-auto flex items-center gap-2 pt-4">
            @if($price !== null && $p->in_stock)
                <button type="button" data-add-cart="{{ $p->id }}" data-url="{{ route('cart.add') }}" class="btn btn-gold btn-sm flex-1"><i class="fa-solid fa-cart-plus"></i> Add to cart</button>
            @else
                <a href="{{ route('products.show', $p->slug) }}#enquire" class="btn btn-dark btn-sm flex-1"><i class="fa-solid fa-envelope"></i> Request price</a>
            @endif
            <a href="{{ $wa }}" target="_blank" rel="noopener" class="btn btn-wa btn-sm !px-3" aria-label="WhatsApp about {{ $p->name }}"><i class="fa-brands fa-whatsapp text-base"></i></a>
        </div>
    </div>
</article>
