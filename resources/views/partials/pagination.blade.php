@if ($paginator->hasPages())
    <nav class="mt-8 flex items-center justify-center gap-3" aria-label="Pages">
        @if (! $paginator->onFirstPage())
            <a href="{{ $paginator->previousPageUrl() }}" class="btn btn-light">{!! icon('chevron-left', 'h-4 w-4') !!} Previous</a>
        @endif
        <span class="text-sm text-slate-500">Page {{ $paginator->currentPage() }} of {{ $paginator->lastPage() }}</span>
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="btn btn-light">Next {!! icon('chevron-right', 'h-4 w-4') !!}</a>
        @endif
    </nav>
@endif
