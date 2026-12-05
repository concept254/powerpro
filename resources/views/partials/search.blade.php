<div class="live-search" data-endpoint="{{ route('search.suggest') }}" data-action="{{ route('shop.index') }}">
    <form action="{{ route('shop.index') }}" method="get" class="flex gap-2" role="search">
        <input type="search" name="q" value="{{ request()->query('q') }}" placeholder="Search machines, brands or model codes" class="input" aria-label="Search">
        <button class="btn btn-dark">{!! icon('search', 'h-4 w-4') !!}<span class="hidden sm:inline">Search</span></button>
    </form>
</div>
