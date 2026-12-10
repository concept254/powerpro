@extends('layouts.app')

@section('preload')
    @if (count($slides))
        <link rel="preload" as="image" href="{{ media($slides[0]->image, 'images/hero/slide-1.svg') }}">
    @endif
@endsection

@section('content')
<section class="hero" data-slider aria-roledescription="carousel">
    @foreach ($slides as $i => $slide)
        <div class="hero-slide {{ $i === 0 ? 'is-active' : '' }}">
            <img src="{{ media($slide->image, 'images/hero/slide-1.svg') }}" data-fallback="{{ asset('images/hero/slide-1.svg') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-right" @if ($i > 0) loading="lazy" @else fetchpriority="high" @endif>
            <div class="absolute inset-0 bg-gradient-to-r from-ink-900 via-ink-900/85 to-ink-900/60 sm:via-ink-900/75 sm:to-ink-900/10"></div>
            <div class="wrap relative flex h-full items-center">
                <div class="max-w-xl text-white">
                    <p class="eyebrow text-brand-400">{{ $slide->subheading }}</p>
                    @if ($i === 0)
                        <h1 class="mt-3 text-3xl leading-tight font-bold sm:text-5xl">{{ $slide->heading }}</h1>
                    @else
                        <h2 class="mt-3 text-3xl leading-tight font-bold sm:text-5xl">{{ $slide->heading }}</h2>
                    @endif
                    <p class="mt-4 text-slate-300 sm:text-lg">{{ $slide->intro }}</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        @if ($slide->button1_label)
                            <a href="{{ $slide->button1_url }}" class="btn btn-primary">{{ $slide->button1_label }} {!! icon('arrow-right', 'h-4 w-4') !!}</a>
                        @endif
                        @if ($slide->button2_label)
                            <a href="{{ $slide->button2_url }}" class="btn btn-outline">{{ $slide->button2_label }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    <div class="absolute inset-x-0 bottom-4">
        <div class="wrap flex items-center justify-end gap-3 text-white">
            <button type="button" class="hero-btn" data-prev aria-label="Previous slide">{!! icon('chevron-left') !!}</button>
            <div class="flex gap-2" data-dots></div>
            <button type="button" class="hero-btn" data-next aria-label="Next slide">{!! icon('chevron-right') !!}</button>
        </div>
    </div>
</section>

@if (setting('home_search') === '1')
    <div class="wrap relative z-10 -mt-1 pt-6">
        <div class="card p-4 shadow-lg">@include('partials.search')</div>
    </div>
@endif

@if (setting('home_why') === '1')
<section class="section">
    <div class="wrap">
        <h2 class="section-title">{{ setting('why_title') }}</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @php $whyIcons = ['wrench', 'file-text', 'truck', 'headset']; @endphp
            @foreach (array_values(array_filter(preg_split('/\R/', setting('why_items')))) as $i => $line)
                @php [$head, $text] = array_pad(explode('|', $line, 2), 2, ''); @endphp
                <div class="card p-5">
                    <span class="icon-badge">{!! icon($whyIcons[$i % 4]) !!}</span>
                    <h3 class="mt-4 font-semibold">{{ trim($head) }}</h3>
                    <p class="mt-1 text-slate-600">{{ trim($text) }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if (setting('home_categories') === '1')
<section class="section bg-white">
    <div class="wrap">
        <div class="flex items-end justify-between gap-4">
            <h2 class="section-title">{{ setting('categories_title') }}</h2>
            <a href="{{ route('shop.index') }}" class="link-arrow">All machines {!! icon('arrow-right', 'h-4 w-4') !!}</a>
        </div>
        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($categories as $category)
                <a href="{{ route('shop.index', ['category' => $category->slug]) }}" class="card group overflow-hidden">
                    <div class="img-wrap aspect-[4/3]"><img src="{{ media($category->image) }}" alt="" loading="lazy" class="h-full w-full object-cover"></div>
                    <div class="p-3 sm:p-4">
                        <h3 class="font-semibold group-hover:text-brand-600">{{ $category->name }}</h3>
                        <p class="mt-1 hidden text-sm text-slate-500 sm:block">{{ $category->description }}</p>
                    </div>
                </a>
            @endforeach
            <a href="{{ route('contact') }}" class="card flex flex-col justify-center bg-ink-900 p-5 text-white">
                {!! icon('headset', 'h-8 w-8 text-brand-500') !!}
                <h3 class="mt-3 font-semibold">Looking for something else?</h3>
                <p class="mt-1 text-sm text-slate-300">Ask us to source it.</p>
            </a>
        </div>
    </div>
</section>
@endif

@if (setting('home_featured') === '1' && count($featured))
<section class="section">
    <div class="wrap">
        <h2 class="section-title">{{ setting('featured_title') }}</h2>
        <div class="carousel mt-8" data-carousel>
            <button type="button" class="carousel-btn -left-3" data-prev aria-label="Previous">{!! icon('chevron-left') !!}</button>
            <button type="button" class="carousel-btn -right-3" data-next aria-label="Next">{!! icon('chevron-right') !!}</button>
            <div class="track">
                @foreach ($featured as $product)
                    <div class="w-[78%] shrink-0 snap-start sm:w-[46%] lg:w-[calc(25%-0.75rem)]">@include('partials.product-card', ['product' => $product])</div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

@if (setting('home_financing', '1') === '1')
<section class="bg-brand-500 text-ink-900">
    <div class="wrap flex flex-col items-start justify-between gap-6 py-10 lg:flex-row lg:items-center">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold">{{ setting('financing_title', 'Finance your next machine') }}</h2>
            <p class="mt-2">{{ setting('financing_text') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('financing') }}" class="btn bg-ink-900 text-white hover:bg-ink-800">Read more about financing</a>
            <a href="{{ whatsapp_url('Hi PowerPro Machines, I would like to ask about equipment finance.') }}" target="_blank" rel="noopener" class="btn btn-wa">{!! icon('whatsapp', 'h-4 w-4') !!} WhatsApp us</a>
        </div>
    </div>
</section>
@endif

@if (setting('home_cta') === '1')
<section class="bg-ink-800 text-white">
    <div class="wrap flex flex-col items-start justify-between gap-6 py-12 lg:flex-row lg:items-center">
        <div class="max-w-2xl">
            <h2 class="text-2xl font-bold">{{ setting('cta_title') }}</h2>
            <p class="mt-2 text-slate-300">{{ setting('cta_text') }}</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="btn btn-primary">Request advice</a>
            <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="btn btn-wa">{!! icon('whatsapp', 'h-4 w-4') !!} WhatsApp us</a>
        </div>
    </div>
</section>
@endif

@if (setting('home_faqs') === '1' && count($faqs))
<section class="section">
    <div class="wrap grid gap-8 lg:grid-cols-3">
        <div>
            <h2 class="section-title">Common questions</h2>
            <p class="mt-3 text-slate-600">Quick answers about ordering, delivery and choosing equipment.</p>
            <a href="{{ route('faq') }}" class="link-arrow mt-4">All FAQs {!! icon('arrow-right', 'h-4 w-4') !!}</a>
        </div>
        <div class="lg:col-span-2">@include('partials.faqs', ['faqs' => $faqs])</div>
    </div>
</section>
@endif

@if (setting('home_news') === '1' && count($posts))
<section class="section bg-white">
    <div class="wrap">
        <h2 class="section-title">News and advice</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

@if (setting('home_clients') === '1')
    @include('partials.clients', ['clients' => $clients])
@endif

@if (setting('home_newsletter') === '1')
    @include('partials.newsletter')
@endif
@endsection
