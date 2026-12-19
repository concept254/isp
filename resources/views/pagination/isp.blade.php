@if ($paginator->hasPages())
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $pages = [];
        for ($i = 1; $i <= $last; $i++) {
            if ($i == 1 || $i == $last || abs($i - $current) <= 1 || ($current <= 3 && $i <= 4) || ($current >= $last - 2 && $i >= $last - 3)) {
                $pages[] = $i;
            }
        }
        $prevShown = 0;
    @endphp
    <nav class="mt-10" role="navigation" aria-label="Pagination">
        <div class="pg">
            @if ($paginator->onFirstPage())
                <span class="pg-item pg-disabled"><i class="fa-solid fa-chevron-left text-[10px]"></i><span class="ml-2 hidden sm:inline">Prev</span></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="fa-solid fa-chevron-left text-[10px]"></i><span class="ml-2 hidden sm:inline">Prev</span></a>
            @endif

            @foreach ($pages as $page)
                @if ($prevShown && $page - $prevShown > 1)
                    <span class="pg-item pg-dots">&hellip;</span>
                @endif
                @if ($page == $current)
                    <span class="pg-item pg-current" aria-current="page">{{ $page }}</span>
                @else
                    <a href="{{ $paginator->url($page) }}">{{ $page }}</a>
                @endif
                @php $prevShown = $page; @endphp
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"><span class="mr-2 hidden sm:inline">Next</span><i class="fa-solid fa-chevron-right text-[10px]"></i></a>
            @else
                <span class="pg-item pg-disabled"><span class="mr-2 hidden sm:inline">Next</span><i class="fa-solid fa-chevron-right text-[10px]"></i></span>
            @endif
        </div>
        <p class="mt-3 text-center text-xs text-ink-400">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }} results</p>
    </nav>
@endif
