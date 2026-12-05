@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image, 'crumbs' => ['Cart' => route('cart.index')]])
<section class="section">
    <div class="wrap grid gap-6 lg:grid-cols-3">
        <form action="{{ route('checkout.store') }}" method="post" class="card p-6 lg:col-span-2">
            @csrf
            <h2 class="text-xl font-bold">Your details</h2>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <label class="label">Full name<input name="name" required class="input" value="{{ old('name', auth()->user()?->name) }}"></label>
                <label class="label">Phone<input name="phone" required class="input" value="{{ old('phone', auth()->user()?->phone) }}"></label>
                <label class="label">Email <span class="font-normal text-slate-400">(needed for a quote)</span><input type="email" name="email" class="input" value="{{ old('email', auth()->user()?->email) }}"></label>
                <label class="label">Company<input name="company" class="input" value="{{ old('company', auth()->user()?->company) }}"></label>
                <label class="label sm:col-span-2">Delivery town or area<input name="location" class="input" value="{{ old('location') }}"></label>
                <label class="label sm:col-span-2">Notes<textarea name="message" rows="4" class="input">{{ old('message') }}</textarea></label>
            </div>
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button name="action" value="quote" class="btn btn-primary">{!! icon('file-text', 'h-4 w-4') !!} Request a quote</button>
                <button name="action" value="whatsapp" class="btn btn-wa">{!! icon('whatsapp', 'h-4 w-4') !!} Continue on WhatsApp</button>
            </div>
            <p class="mt-3 text-xs text-slate-500">No payment is taken. We use your details to respond to this request. See our <a class="underline" href="{{ route('page', 'privacy') }}">privacy policy</a>.</p>
        </form>
        <aside class="card h-fit p-5">
            <h2 class="text-lg font-bold">Your machines</h2>
            <ul class="mt-3 divide-y divide-slate-100 text-sm">
                @foreach ($lines as $line)
                    <li class="flex justify-between gap-3 py-2.5"><span>{{ $line->qty }} &times; {{ $line->product->name }}</span><span class="font-semibold whitespace-nowrap">{{ $line->subtotal > 0 ? money($line->subtotal) : 'On request' }}</span></li>
                @endforeach
            </ul>
            <p class="mt-3 flex justify-between border-t border-slate-200 pt-3 font-bold"><span>Indicative total</span><span>{{ $total > 0 ? money($total) : 'On request' }}</span></p>
        </aside>
    </div>
</section>
@endsection
