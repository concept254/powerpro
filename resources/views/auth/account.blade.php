@extends('layouts.app')
@section('title', 'My account')
@section('content')
@include('partials.page-header', ['title' => 'My account', 'subtitle' => auth()->user()->name])
<section class="section"><div class="wrap">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="text-xl font-bold">My requests</h2>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="btn btn-light">{!! icon('log-out', 'h-4 w-4') !!} Sign out</button></form>
    </div>
    <div class="mt-4 space-y-3">
        @forelse ($enquiries as $enquiry)
            <div class="card p-5">
                <div class="flex flex-wrap justify-between gap-2"><strong>{{ $enquiry->reference }}</strong><span class="badge badge-light">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status }}</span></div>
                <p class="text-sm text-slate-500">{{ $enquiry->created_at->format('j M Y') }} &middot; {{ \App\Models\Enquiry::TYPES[$enquiry->type] ?? $enquiry->type }}</p>
                <ul class="mt-2 text-sm">
                    @foreach ($enquiry->items as $item)
                        <li>{{ $item->qty }} &times; {{ $item->name }}</li>
                    @endforeach
                </ul>
            </div>
        @empty
            <p class="card p-6 text-slate-500">No requests yet.</p>
        @endforelse
    </div>
</div></section>
@endsection
