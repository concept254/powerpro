@extends('layouts.app')
@section('title', $page->title)
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])
<section class="section">
    <div class="wrap">
        <form method="get" class="card grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-5">
            <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Search" class="input" aria-label="Search">
            <select name="category" class="input" aria-label="Category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($filters['categorySlug'] === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="condition" class="input" aria-label="Condition">
                <option value="">Any condition</option>
                @foreach (\App\Models\Product::CONDITIONS as $value => $label)
                    <option value="{{ $value }}" @selected($filters['condition'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="sort" class="input" aria-label="Sort">
                @foreach (['' => 'Featured first', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'name' => 'Name'] as $value => $label)
                    <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button class="btn btn-dark">{!! icon('search', 'h-4 w-4') !!} Apply</button>
        </form>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @forelse ($products as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <div class="card col-span-full p-8 text-center">
                    <p class="font-semibold">No machines match that search.</p>
                    <a href="{{ route('shop.index') }}" class="link-arrow mt-2">Show everything</a>
                </div>
            @endforelse
        </div>
        {{ $products->links() }}
        <p class="mt-6 text-xs text-slate-500">Prices are indicative and confirmed on your written quote. Illustrations are for guidance.</p>
    </div>
</section>
@endsection
