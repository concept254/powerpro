<section class="page-header" style="background-image: linear-gradient(90deg, rgb(11 21 36 / .92), rgb(11 21 36 / .45)), url('{{ media(($image ?? null) ?: setting('header_image'), 'images/hero/page-header.svg') }}'), url('{{ asset('images/hero/page-header.svg') }}')">
    <div class="wrap py-12 sm:py-16">
        <nav class="mb-3 flex flex-wrap items-center gap-1.5 text-xs text-slate-300" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-white">Home</a>
            @foreach ($crumbs ?? [] as $crumbLabel => $crumbUrl)
                {!! icon('chevron-right', 'h-3 w-3') !!}<a href="{{ $crumbUrl }}" class="hover:text-white">{{ $crumbLabel }}</a>
            @endforeach
            {!! icon('chevron-right', 'h-3 w-3') !!}<span class="text-brand-400">{{ $title }}</span>
        </nav>
        <h1 class="max-w-3xl text-3xl font-bold text-white sm:text-4xl">{{ $title }}</h1>
        @if (! empty($subtitle))
            <p class="mt-2 font-semibold text-brand-400">{{ $subtitle }}</p>
        @endif
        @if (! empty($intro))
            <p class="mt-2 max-w-2xl text-slate-300">{{ $intro }}</p>
        @endif
    </div>
</section>
