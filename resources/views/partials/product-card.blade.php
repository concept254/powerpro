<article class="card group flex h-full flex-col overflow-hidden">
    <a href="{{ route('shop.show', $product->slug) }}" class="img-wrap relative block aspect-[4/3]">
        <img src="{{ media($product->image) }}" alt="{{ $product->name }}" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
        @if ($product->condition !== 'new')
            <span class="badge absolute top-3 left-3">{{ $product->condition_label }}</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-4">
        <p class="text-xs font-semibold tracking-wide text-slate-500 uppercase">{{ $product->brand ?: 'PowerPro' }}</p>
        <h3 class="mt-1 text-base leading-snug font-semibold"><a href="{{ route('shop.show', $product->slug) }}" class="hover:text-brand-600">{{ $product->name }}</a></h3>
        <p class="mt-2 text-lg font-bold">{{ $product->price_label }}</p>
        <p class="text-xs text-slate-500">{{ $product->stock_label }}</p>
        <form action="{{ route('cart.add', $product->id) }}" method="post" class="add-to-cart mt-auto flex gap-2 pt-4">
            @csrf
            <button class="btn btn-primary flex-1">{!! icon('shopping-cart', 'h-4 w-4') !!} Add to cart</button>
            <a href="{{ whatsapp_url('Hello, is this available? '.$product->name.' '.route('shop.show', $product->slug)) }}" target="_blank" rel="noopener" class="btn btn-wa px-3" aria-label="Ask about {{ $product->name }} on WhatsApp">{!! icon('whatsapp', 'h-4 w-4') !!}</a>
        </form>
    </div>
</article>
