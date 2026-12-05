@extends('layouts.app')
@section('title', $product->name)
@section('description', $product->short_description)
@section('content')
@include('partials.page-header', ['title' => $product->name, 'subtitle' => $product->category?->name, 'crumbs' => ['Machines' => route('shop.index')]])
<section class="section">
    <div class="wrap grid gap-8 lg:grid-cols-2">
        <div>
            <div class="img-wrap card aspect-[4/3] overflow-hidden"><img id="main-image" src="{{ media($product->image) }}" alt="{{ $product->name }}" class="h-full w-full object-cover"></div>
            @if (! empty($product->gallery))
                <div class="mt-3 flex gap-2 overflow-x-auto">
                    @foreach (array_merge(array_filter([$product->image]), $product->gallery) as $path)
                        <button type="button" class="thumb" data-image="{{ media($path) }}"><img src="{{ media($path) }}" alt="" loading="lazy" class="h-full w-full object-cover"></button>
                    @endforeach
                </div>
            @endif
        </div>
        <div>
            <div class="flex flex-wrap gap-2"><span class="badge">{{ $product->condition_label }}</span><span class="badge badge-light">{{ $product->stock_label }}</span></div>
            <p class="mt-4 text-sm text-slate-500">{{ $product->brand }} @if ($product->sku) &middot; Model {{ $product->sku }} @endif</p>
            <p class="mt-2 font-display text-3xl font-bold">{{ $product->price_label }}</p>
            <p class="mt-3 text-slate-600">{{ $product->short_description }}</p>
            <form action="{{ route('cart.add', $product->id) }}" method="post" class="add-to-cart mt-6 flex flex-wrap gap-3">
                @csrf
                <input type="number" name="qty" value="1" min="1" max="99" class="input w-24" aria-label="Quantity">
                <button class="btn btn-primary">{!! icon('shopping-cart', 'h-4 w-4') !!} Add to cart</button>
                <a href="{{ whatsapp_url('Hello, I am interested in the '.$product->name.' '.route('shop.show', $product->slug)) }}" target="_blank" rel="noopener" class="btn btn-wa">{!! icon('whatsapp', 'h-4 w-4') !!} Chat on WhatsApp</a>
            </form>
            @if ($product->spec_list)
                <h2 class="mt-8 text-xl font-bold">Specifications</h2>
                <dl class="card mt-3 divide-y divide-slate-100">
                    @foreach ($product->spec_list as $key => $value)
                        <div class="grid grid-cols-5 gap-3 px-4 py-2.5 text-sm"><dt class="col-span-2 text-slate-500">{{ $key }}</dt><dd class="col-span-3 font-semibold">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            @endif
        </div>
    </div>
    <div class="wrap mt-10">
        <h2 class="text-xl font-bold">Description</h2>
        <div class="prose-body mt-3 max-w-3xl">{!! \Illuminate\Support\Str::markdown((string) $product->description, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
    </div>
</section>
@if (count($related))
<section class="section bg-white">
    <div class="wrap">
        <h2 class="section-title">Related machines</h2>
        <div class="carousel mt-8" data-carousel>
            <button type="button" class="carousel-btn -left-3" data-prev aria-label="Previous">{!! icon('chevron-left') !!}</button>
            <button type="button" class="carousel-btn -right-3" data-next aria-label="Next">{!! icon('chevron-right') !!}</button>
            <div class="track">
                @foreach ($related as $item)
                    <div class="w-[78%] shrink-0 snap-start sm:w-[46%] lg:w-[calc(25%-0.75rem)]">@include('partials.product-card', ['product' => $item])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endsection
