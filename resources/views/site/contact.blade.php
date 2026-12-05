@extends('layouts.app')
@section('title', $page->title)
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])
<section class="section">
    <div class="wrap grid gap-8 lg:grid-cols-5">
        <div class="space-y-4 lg:col-span-2">
            @foreach ([['phone', 'Call us', setting('phone'), 'tel:'.preg_replace('/[^\d+]/', '', setting('phone'))], ['whatsapp', 'WhatsApp', 'Chat with sales', whatsapp_url()], ['mail', 'Email', setting('email'), 'mailto:'.setting('email')], ['map-pin', 'Visit', setting('address'), 'https://www.google.com/maps/search/?api=1&query='.urlencode(setting('map_query'))]] as [$ic, $label, $value, $href])
                <a href="{{ $href }}" class="card flex items-center gap-4 p-4 hover:border-brand-500">
                    <span class="icon-badge">{!! icon($ic) !!}</span>
                    <span class="min-w-0"><span class="block text-sm font-semibold">{{ $label }}</span><span class="block break-words text-slate-600">{{ $value }}</span></span>
                </a>
            @endforeach
            <div class="card p-4"><p class="flex items-center gap-2 font-semibold">{!! icon('clock', 'h-5 w-5 text-brand-500') !!} Business hours</p><p class="mt-2 text-slate-600">{!! nl2br(e(setting('hours'))) !!}</p></div>
        </div>
        <form action="{{ route('contact.send') }}" method="post" class="card p-6 lg:col-span-3">
            @csrf
            <h2 class="text-xl font-bold">Send us a message</h2>
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <label class="label">Name<input name="name" required class="input" value="{{ old('name', auth()->user()?->name) }}"></label>
                <label class="label">Email<input type="email" name="email" required class="input" value="{{ old('email', auth()->user()?->email) }}"></label>
                <label class="label">Phone<input name="phone" class="input" value="{{ old('phone', auth()->user()?->phone) }}"></label>
                <label class="label">Subject<input name="subject" required class="input" value="{{ old('subject') }}"></label>
                <label class="label sm:col-span-2">Message<textarea name="message" rows="5" required class="input">{{ old('message') }}</textarea></label>
            </div>
            <p class="mt-3 text-xs text-slate-500">We use these details only to respond to you. See our <a class="underline" href="{{ route('page', 'privacy') }}">privacy policy</a>.</p>
            <button class="btn btn-primary mt-4">{!! icon('send', 'h-4 w-4') !!} Send message</button>
        </form>
    </div>
</section>
<div class="map-wrap" data-frame>
    <span class="map-loading"><span class="spinner"></span> Loading map…</span>
    <iframe title="Map" class="relative h-96 w-full border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://maps.google.com/maps?q={{ urlencode(setting('map_query')) }}&z=13&output=embed"></iframe>
</div>
@endsection
