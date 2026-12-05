@extends('layouts.app')
@section('title', 'Request received')
@section('content')
@include('partials.page-header', ['title' => 'Request received', 'subtitle' => 'Thank you, '.$enquiry->name])
<section class="section">
    <div class="wrap max-w-2xl">
        <div class="card p-8 text-center">
            {!! icon('circle-check', 'h-12 w-12 mx-auto text-green-600') !!}
            <p class="mt-4">Your reference is <strong>{{ $enquiry->reference }}</strong>.</p>
            <p class="mt-2 text-slate-600">We will confirm availability and send your quote.</p>
            <ul class="mt-6 divide-y divide-slate-100 text-left text-sm">
                @foreach ($enquiry->items as $item)
                    <li class="py-2">{{ $item->qty }} &times; {{ $item->name }}</li>
                @endforeach
            </ul>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="btn btn-wa">{!! icon('whatsapp', 'h-4 w-4') !!} Also send on WhatsApp</a>
                <a href="{{ route('shop.index') }}" class="btn btn-light">Back to machines</a>
            </div>
        </div>
    </div>
</section>
@endsection
