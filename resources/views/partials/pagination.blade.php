@if ($paginator->hasPages())
    <nav class="mt-8 flex flex-wrap items-center justify-center gap-1.5" aria-label="Pages">
        @if ($paginator->onFirstPage())
            <span class="page-link opacity-40" aria-hidden="true">{!! icon('chevron-left', 'h-4 w-4') !!}</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="page-link" aria-label="Previous page">{!! icon('chevron-left', 'h-4 w-4') !!}</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-1 text-slate-400">&hellip;</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="page-link page-link-active" aria-current="page">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="page-link" aria-label="Go to page {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="page-link" aria-label="Next page">{!! icon('chevron-right', 'h-4 w-4') !!}</a>
        @else
            <span class="page-link opacity-40" aria-hidden="true">{!! icon('chevron-right', 'h-4 w-4') !!}</span>
        @endif
    </nav>
    <p class="mt-3 text-center text-xs text-slate-500">Showing {{ $paginator->firstItem() }} to {{ $paginator->lastItem() }} of {{ $paginator->total() }}</p>
@endif
