@if (count($clients))
<section class="section border-y border-slate-200 bg-white">
    <div class="wrap">
        <h2 class="section-title text-center">{{ setting('clients_title', 'Our clients') }}</h2>
        <div class="carousel mt-8" data-carousel data-auto>
            <button type="button" class="carousel-btn -left-3" data-prev aria-label="Previous">{!! icon('chevron-left') !!}</button>
            <button type="button" class="carousel-btn -right-3" data-next aria-label="Next">{!! icon('chevron-right') !!}</button>
            <div class="track">
                @foreach ($clients as $client)
                    <div class="w-44 shrink-0 snap-start">
                        <a @if ($client->url) href="{{ $client->url }}" target="_blank" rel="noopener" @endif class="flex h-24 items-center justify-center rounded-xl border border-slate-200 bg-slate-50 p-4">
                            @if ($client->logo)
                                <img src="{{ media($client->logo) }}" alt="{{ $client->name }}" loading="lazy" class="max-h-full max-w-full object-contain">
                            @else
                                <span class="text-center font-display text-sm font-semibold text-slate-400">{{ $client->name }}</span>
                            @endif
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
