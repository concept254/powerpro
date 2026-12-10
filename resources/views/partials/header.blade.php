@php
    $nav = ['home' => 'Home', 'shop.index' => 'Machines', 'about' => 'About', 'financing' => 'Financing', 'news.index' => 'News', 'faq' => 'FAQs', 'contact' => 'Contact'];
    $cartCount = \App\Support\Cart::count();
@endphp
<div class="hidden bg-ink-900 text-xs text-slate-300 md:block">
    <div class="wrap flex h-9 items-center justify-between">
        <div class="flex gap-5">
            <a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}" class="flex items-center gap-1.5 hover:text-white">{!! icon('phone', 'h-3.5 w-3.5') !!} {{ setting('phone') }}</a>
            <a href="mailto:{{ setting('email') }}" class="flex items-center gap-1.5 hover:text-white">{!! icon('mail', 'h-3.5 w-3.5') !!} {{ setting('email') }}</a>
        </div>
        <div class="flex gap-5">
            @auth
                @if (auth()->user()->isStaff())
                    <a href="{{ route('admin.dashboard') }}" class="hover:text-white">Admin</a>
                @endif
                <a href="{{ route('account') }}" class="hover:text-white">My account</a>
            @else
                <a href="{{ route('login') }}" class="hover:text-white">Sign in</a>
                <a href="{{ route('register') }}" class="hover:text-white">Register</a>
            @endauth
        </div>
    </div>
</div>
<header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur">
    <div class="wrap flex h-18 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="shrink-0">
            <img src="{{ media(setting('logo'), 'images/brand/logo.svg') }}" data-fallback="{{ asset('images/brand/logo.svg') }}" alt="{{ setting('company_name') }}" class="h-9 w-auto sm:h-11">
        </a>
        <nav class="hidden items-center gap-7 lg:flex" aria-label="Main">
            @foreach ($nav as $name => $label)
                <a href="{{ route($name) }}" class="nav-link {{ request()->routeIs($name) ? 'is-active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <div class="flex items-center gap-1">
            <button type="button" class="icon-btn" data-toggle="#search-panel" aria-label="Search">{!! icon('search') !!}</button>
            <a href="{{ route('cart.index') }}" class="icon-btn relative" aria-label="Cart">
                {!! icon('shopping-cart') !!}
                <span class="cart-count {{ $cartCount ? '' : 'hidden' }}">{{ $cartCount }}</span>
            </a>
            <a href="{{ route('contact') }}" class="btn btn-primary ml-2 hidden sm:inline-flex">Get a quote</a>
            <button type="button" class="icon-btn lg:hidden" data-toggle="#mobile-nav" aria-label="Menu">{!! icon('menu') !!}</button>
        </div>
    </div>
    <div id="search-panel" class="hidden border-t border-slate-100 bg-white">
        <div class="wrap py-3">@include('partials.search')</div>
    </div>
    <nav id="mobile-nav" class="hidden border-t border-slate-100 bg-white lg:hidden" aria-label="Mobile">
        <div class="wrap flex flex-col py-2">
            @foreach ($nav as $name => $label)
                <a href="{{ route($name) }}" class="border-b border-slate-100 py-3 font-semibold">{{ $label }}</a>
            @endforeach
            @auth
                <a href="{{ route('account') }}" class="py-3">My account</a>
                @if (auth()->user()->isStaff())
                    <a href="{{ route('admin.dashboard') }}" class="py-3">Admin</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="py-3">Sign in or register</a>
            @endauth
        </div>
    </nav>
</header>
