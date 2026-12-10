@extends('layouts.app')
@section('title', $page->title)
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])

<section class="section">
    <div class="wrap grid gap-10 lg:grid-cols-3">
        <div class="prose-body lg:col-span-2">{!! \Illuminate\Support\Str::markdown((string) $page->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        <aside class="space-y-4">
            <div class="card p-5"><span class="icon-badge">{!! icon('zap') !!}</span><h3 class="mt-3 font-semibold">Our mission</h3><p class="mt-1 text-slate-600">{{ setting('mission') }}</p></div>
            <div class="card p-5"><span class="icon-badge">{!! icon('eye') !!}</span><h3 class="mt-3 font-semibold">Our vision</h3><p class="mt-1 text-slate-600">{{ setting('vision') }}</p></div>
        </aside>
    </div>
</section>

<section class="section bg-white">
    <div class="wrap">
        <h2 class="section-title">What we stand for</h2>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach (array_filter(preg_split('/\R/', setting('values'))) as $line)
                @php [$head, $text] = array_pad(explode('|', $line, 2), 2, ''); @endphp
                <div class="card p-5">{!! icon('shield-check', 'h-6 w-6 text-brand-500') !!}<h3 class="mt-3 font-semibold">{{ trim($head) }}</h3><p class="mt-1 text-slate-600">{{ trim($text) }}</p></div>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap grid gap-10 lg:grid-cols-2">
        <div>
            <h2 class="section-title">How we work</h2>
            <ol class="mt-6 space-y-4">
                @foreach (array_values(array_filter(preg_split('/\R/', setting('process')))) as $i => $line)
                    @php [$head, $text] = array_pad(explode('|', $line, 2), 2, ''); @endphp
                    <li class="flex gap-4"><span class="step">{{ $i + 1 }}</span><div><h3 class="font-semibold">{{ trim($head) }}</h3><p class="text-slate-600">{{ trim($text) }}</p></div></li>
                @endforeach
            </ol>
        </div>
        <div>
            <h2 class="section-title">Industries we serve</h2>
            <ul class="mt-6 grid grid-cols-2 gap-3">
                @foreach (array_filter(preg_split('/\R/', setting('sectors'))) as $sector)
                    <li class="card flex items-center gap-2 p-4 font-semibold">{!! icon('hard-hat', 'h-5 w-5 text-brand-500') !!}{{ trim($sector) }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

@if (count($team))
<section class="section">
    <div class="wrap">
        <div class="card flex flex-col items-start justify-between gap-5 p-6 sm:p-8 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <h2 class="text-xl font-bold">Heavy equipment financing</h2>
                <p class="mt-2 text-slate-600">Buying an excavator, loader or tractor? Instalment sale and lease finance spreads the cost over the months the machine earns. Read how it works and estimate your monthly instalment.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('financing') }}" class="btn btn-primary">Read about financing</a>
                <a href="{{ whatsapp_url('Hi PowerPro Machines, I would like to ask about equipment finance.') }}" target="_blank" rel="noopener" class="btn btn-wa">{!! icon('whatsapp', 'h-4 w-4') !!} WhatsApp us</a>
            </div>
        </div>
    </div>
</section>

<section class="section bg-white" id="team">
    <div class="wrap">
        <h2 class="section-title">Our team</h2>
        <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            @foreach ($team as $member)
                <div class="card p-5 text-center">
                    @if ($member->photo)
                        <img src="{{ media($member->photo, 'images/avatar.svg') }}" data-fallback="{{ asset('images/avatar.svg') }}" alt="{{ $member->name }}" loading="lazy" class="mx-auto h-24 w-24 rounded-full object-cover">
                    @else
                        <span class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-slate-100 text-slate-400">{!! icon('user', 'h-10 w-10') !!}</span>
                    @endif
                    <h3 class="mt-4 font-semibold">{{ $member->name }}</h3>
                    <p class="text-sm font-semibold text-brand-600">{{ $member->role }}</p>
                    <p class="mt-2 text-sm text-slate-600">{{ $member->bio }}</p>
                    @if ($member->email)
                        <a href="mailto:{{ $member->email }}" class="link-arrow mt-2">{!! icon('mail', 'h-4 w-4') !!} Email</a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('partials.clients', ['clients' => $clients])

@if (count($faqs))
<section class="section" id="faqs">
    <div class="wrap max-w-3xl">
        <h2 class="section-title text-center">Frequently asked questions</h2>
        <div class="mt-8">@include('partials.faqs', ['faqs' => $faqs])</div>
    </div>
</section>
@endif
@endsection
