<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title') | Admin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @include('partials.image-fallback')
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body class="admin">
<div id="progress" aria-hidden="true"></div>
@php
    $menu = [
        'Overview' => [['Dashboard', 'layout-dashboard', route('admin.dashboard'), 'admin'], ['Enquiries', 'inbox', route('admin.enquiries.index'), 'admin/enquiries*']],
        'Catalogue' => [['Products', 'package', route('admin.resource.index', 'products'), 'admin/content/products*'], ['Categories', 'tags', route('admin.resource.index', 'categories'), 'admin/content/categories*'], ['Stock', 'boxes', route('admin.stock.index'), 'admin/stock*']],
        'Website' => [['Hero slides', 'images', route('admin.resource.index', 'slides'), 'admin/content/slides*'], ['Pages', 'file-text', route('admin.resource.index', 'pages'), 'admin/content/pages*'], ['News', 'newspaper', route('admin.resource.index', 'news'), 'admin/content/news*'], ['FAQs', 'circle-question-mark', route('admin.resource.index', 'faqs'), 'admin/content/faqs*'], ['Team', 'users', route('admin.resource.index', 'team'), 'admin/content/team*'], ['Client logos', 'handshake', route('admin.resource.index', 'clients'), 'admin/content/clients*'], ['Subscribers', 'at-sign', route('admin.subscribers.index'), 'admin/subscribers*']],
    ];
    if (auth()->user()->isSuperAdmin()) {
        $menu['System'] = [['Settings', 'settings', route('admin.settings.edit'), 'admin/settings*'], ['Users', 'user-cog', route('admin.users.index'), 'admin/users*']];
    }
@endphp
<aside id="sidebar" class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="block px-5 py-5"><img src="{{ media(setting('logo_light'), 'images/brand/logo-light.svg') }}" data-fallback="{{ asset('images/brand/logo-light.svg') }}" alt="" class="h-9"></a>
    <nav class="px-3 pb-8">
        @foreach ($menu as $heading => $links)
            <p class="mt-4 mb-1 px-3 text-[0.65rem] font-bold tracking-widest text-slate-500 uppercase">{{ $heading }}</p>
            @foreach ($links as [$label, $ic, $url, $pattern])
                <a href="{{ $url }}" class="side-link {{ request()->is($pattern) ? 'is-active' : '' }}">{!! icon($ic, 'h-4 w-4') !!} {{ $label }}</a>
            @endforeach
        @endforeach
    </nav>
</aside>
<div class="lg:pl-60">
    <header class="sticky top-0 z-20 flex h-14 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4">
        <button type="button" class="icon-btn lg:hidden" data-toggle="#sidebar" data-class="is-open" aria-label="Menu">{!! icon('menu') !!}</button>
        <h1 class="truncate text-base font-bold">@yield('title')</h1>
        <div class="ml-auto flex items-center gap-2 text-sm">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-light">{!! icon('external-link', 'h-4 w-4') !!}<span class="hidden sm:inline">View site</span></a>
            <form method="post" action="{{ route('logout') }}">@csrf<button class="icon-btn" aria-label="Sign out" title="Sign out">{!! icon('log-out') !!}</button></form>
        </div>
    </header>
    <div class="p-4 sm:p-6">
        @if (session('success'))
            <div class="alert alert-ok mb-4">{!! icon('circle-check') !!} {{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-bad mb-4">{!! icon('triangle-alert') !!} {{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-bad mb-4">{!! icon('triangle-alert') !!}<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </div>
</div>
<script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
