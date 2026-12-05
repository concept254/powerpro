<!DOCTYPE html>
<html lang="en-ZA">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', setting('tagline')) | {{ setting('company_name') }}</title>
    <meta name="description" content="@yield('description', setting('meta_description'))">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('fonts/manrope-400.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/sora-700.woff2') }}" as="font" type="font/woff2" crossorigin>
    @yield('preload')
    @include('partials.image-fallback')
    <noscript><style>#preloader { display: none; }</style></noscript>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
<div id="progress" aria-hidden="true"></div>
    @if (setting('preloader', '1') === '1')
        <div id="preloader" aria-hidden="true"><img src="{{ asset('images/brand/mark.svg') }}" alt=""><span></span></div>
    @endif
    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:z-50 focus:bg-white focus:p-3">Skip to content</a>

    @include('partials.header')
    @include('partials.flash')

    <main id="main">@yield('content')</main>

    @include('partials.footer')

    @if (setting('whatsapp_enabled') === '1')
        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" class="wa-float {{ setting('whatsapp_side') === 'right' ? 'right-4 bottom-20' : 'left-4 bottom-5' }}" aria-label="Chat on WhatsApp">{!! icon('whatsapp', 'h-7 w-7') !!}</a>
    @endif
    @if (setting('totop_enabled') === '1')
        <button type="button" id="to-top" class="to-top" aria-label="{{ setting('totop_label', 'Back to top') }}" title="{{ setting('totop_label', 'Back to top') }}">{!! icon('arrow-up') !!}</button>
    @endif
    <div id="toast" role="status" aria-live="polite"></div>

    <script src="{{ asset('js/vue.js') }}" defer></script>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
