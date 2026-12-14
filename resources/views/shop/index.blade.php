@extends('layouts.app')
@section('title', $page->title)
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])
@php
    $keep = fn (array $extra = []) => array_filter(array_merge(['q' => $filters['q'], 'condition' => $filters['condition'], 'sort' => $filters['sort']], $extra), fn ($v) => $v !== '' && $v !== null);
    $hasFilters = $filters['q'] !== '' || $filters['categorySlug'] !== '' || $filters['condition'] !== '' || $filters['sort'] !== '';
@endphp
<section class="section">
    <div class="wrap grid gap-6 lg:grid-cols-4">
        <aside class="lg:col-span-1">
            <details class="card p-4 lg:sticky lg:top-24" @if ($hasFilters) open @endif data-filters>
                <summary class="flex cursor-pointer list-none items-center justify-between font-semibold lg:pointer-events-none">
                    Filter machines <span class="text-xs font-normal text-slate-500 lg:hidden">Show / hide</span>
                </summary>

                <form method="get" action="{{ route('shop.index') }}" class="mt-4 grid gap-3">
                    @if ($filters['categorySlug'] !== '')
                        <input type="hidden" name="category" value="{{ $filters['categorySlug'] }}">
                    @endif
                    <label class="label">Search
                        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Name, brand or SKU" class="input">
                    </label>
                    <label class="label">Condition
                        <select name="condition" class="input">
                            <option value="">Any condition</option>
                            @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                                <option value="{{ $value }}" @selected($filters['condition'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="label">Sort by
                        <select name="sort" class="input">
                            @foreach (['' => 'Featured first', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name'] as $value => $label)
                                <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <button class="btn btn-dark">{!! icon('search', 'h-4 w-4') !!} Apply filters</button>
                    @if ($hasFilters)
                        <a href="{{ route('shop.index') }}" class="text-center text-sm text-slate-500 underline">Clear all filters</a>
                    @endif
                </form>

                <h2 class="mt-6 border-t border-slate-200 pt-4 text-sm font-bold uppercase tracking-wide text-slate-500">Categories</h2>
                <ul class="mt-2 space-y-0.5 text-sm">
                    <li>
                        <a href="{{ route('shop.index', $keep()) }}" class="flex items-center justify-between rounded-lg px-2.5 py-1.5 hover:bg-slate-100 {{ $filters['categorySlug'] === '' ? 'bg-ink-900 font-semibold text-white hover:bg-ink-900' : '' }}">
                            <span>All machines</span><span class="text-xs opacity-70">{{ $totalCount }}</span>
                        </a>
                    </li>
                    @foreach ($categories as $category)
                        @continue($category->product_count === 0 && $filters['categorySlug'] !== $category->slug)
                        <li>
                            <a href="{{ route('shop.index', $keep(['category' => $category->slug])) }}" class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 hover:bg-slate-100 {{ $filters['categorySlug'] === $category->slug ? 'bg-ink-900 font-semibold text-white hover:bg-ink-900' : '' }}">
                                <span>{{ $category->name }}</span><span class="text-xs opacity-70">{{ $category->product_count }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </details>
        </aside>

        <div class="lg:col-span-3">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($products as $product)
                    @include('partials.product-card', ['product' => $product])
                @empty
                    <div class="card col-span-full p-8 text-center">
                        <p class="font-semibold">No machines match that search.</p>
                        <a href="{{ route('shop.index') }}" class="link-arrow mt-2">Show everything</a>
                    </div>
                @endforelse
            </div>
            {{ $products->onEachSide(1)->links() }}
            <p class="mt-6 text-xs text-slate-500">Prices are indicative and confirmed on your written quote. Photos and illustrations are for guidance.</p>
        </div>
    </div>
</section>
<script>
    // The filter panel is always open on desktop and collapsible on phones.
    (function () {
        var d = document.querySelector('[data-filters]');
        if (d && window.matchMedia('(min-width: 1024px)').matches) { d.open = true; }
    })();
</script>
@endsection
