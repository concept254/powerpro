@extends('layouts.app')
@section('title', 'Your cart')
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'image' => $page->header_image])
<section class="section">
    <div class="wrap">
        @if (count($lines))
            <div class="grid gap-6 lg:grid-cols-3">
                <div class="card divide-y divide-slate-100 lg:col-span-2">
                    @foreach ($lines as $line)
                        <div class="flex flex-wrap items-center gap-4 p-4">
                            <img src="{{ media($line->product->image) }}" alt="" class="h-16 w-20 rounded-lg object-cover">
                            <div class="min-w-40 flex-1">
                                <a href="{{ route('shop.show', $line->product->slug) }}" class="font-semibold hover:text-brand-600">{{ $line->product->name }}</a>
                                <p class="text-sm text-slate-500">{{ $line->product->price_label }}</p>
                            </div>
                            <form action="{{ route('cart.update', $line->product->id) }}" method="post" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="qty" value="{{ $line->qty }}" min="0" max="99" class="input w-20" aria-label="Quantity">
                                <button class="btn btn-light">Update</button>
                            </form>
                            <form action="{{ route('cart.remove', $line->product->id) }}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn text-red-600" aria-label="Remove">{!! icon('trash-2') !!}</button>
                            </form>
                        </div>
                    @endforeach
                </div>
                <aside class="card h-fit p-5">
                    <h2 class="text-lg font-bold">Summary</h2>
                    <p class="mt-4 flex justify-between"><span>Indicative total</span><strong>{{ $total > 0 ? money($total) : 'On request' }}</strong></p>
                    <p class="mt-2 text-xs text-slate-500">Delivery and price-on-request items are confirmed on your quote.</p>
                    <a href="{{ route('checkout.show') }}" class="btn btn-primary mt-5 w-full">Proceed to checkout {!! icon('arrow-right', 'h-4 w-4') !!}</a>
                    <a href="{{ route('shop.index') }}" class="btn btn-light mt-2 w-full">Keep browsing</a>
                </aside>
            </div>
        @else
            <div class="card mx-auto max-w-lg p-10 text-center">
                {!! icon('shopping-cart', 'h-10 w-10 mx-auto text-slate-300') !!}
                <p class="mt-4 font-semibold">Your cart is empty.</p>
                <a href="{{ route('shop.index') }}" class="btn btn-primary mt-5">Browse machines</a>
            </div>
        @endif
    </div>
</section>
@endsection
