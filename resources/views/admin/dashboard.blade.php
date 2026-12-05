@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@if (count($todo))
    <div class="mb-5 rounded-xl border border-amber-300 bg-amber-50 p-4">
        <p class="flex items-center gap-2 font-semibold">{!! icon('triangle-alert', 'h-5 w-5 text-amber-600') !!} Before you go live</p>
        <ul class="mt-2 list-inside list-disc text-sm">@foreach ($todo as $task)<li>{{ $task }}</li>@endforeach</ul>
        @if (auth()->user()->isSuperAdmin())
            <a href="{{ route('admin.settings.edit', 'contact') }}" class="link-arrow mt-2">Open settings {!! icon('arrow-right', 'h-4 w-4') !!}</a>
        @endif
    </div>
@endif
<div class="grid grid-cols-2 gap-4 xl:grid-cols-3">
    @foreach ($stats as [$label, $value, $ic, $url])
        <a @if ($url) href="{{ $url }}" @endif class="card flex flex-col items-start gap-2 p-4 sm:flex-row sm:items-center sm:gap-4">
            <span class="icon-badge">{!! icon($ic) !!}</span>
            <span class="min-w-0"><span class="block font-display text-base font-bold break-words sm:text-xl">{{ $value }}</span><span class="block text-sm text-slate-500">{{ $label }}</span></span>
        </a>
    @endforeach
</div>
<div class="mt-5 grid gap-5 xl:grid-cols-3">
    <div class="card p-5 xl:col-span-2">
        <h2 class="font-bold">Enquiries, last 6 months</h2>
        @php $max = max(1, $months->max('count')); @endphp
        <div class="mt-4 flex h-44 items-end gap-3">
            @foreach ($months as $month)
                <div class="flex h-full flex-1 flex-col items-center justify-end gap-1">
                    <span class="text-xs font-semibold">{{ $month['count'] }}</span>
                    <span class="w-full max-w-10 rounded-t bg-brand-500" style="height: {{ max(2, round($month['count'] / $max * 80)) }}%"></span>
                    <span class="text-xs text-slate-500">{{ $month['label'] }}</span>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card p-5">
        <h2 class="font-bold">Low stock</h2>
        <ul class="mt-3 divide-y divide-slate-100 text-sm">
            @forelse ($lowStock as $product)
                <li class="flex justify-between gap-2 py-2"><span>{{ $product->name }}</span><strong>{{ $product->stock_qty }}</strong></li>
            @empty
                <li class="py-2 text-slate-500">Nothing running low.</li>
            @endforelse
        </ul>
    </div>
</div>
<div class="card mt-5 overflow-x-auto">
    <h2 class="p-5 pb-2 font-bold">Latest enquiries</h2>
    <table class="table">
        <thead><tr><th>Reference</th><th>Name</th><th>Type</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
            @forelse ($recent as $enquiry)
                <tr>
                    <td><a class="font-semibold text-brand-600" href="{{ route('admin.enquiries.show', $enquiry->id) }}">{{ $enquiry->reference }}</a></td>
                    <td>{{ $enquiry->name }}</td><td>{{ \App\Models\Enquiry::TYPES[$enquiry->type] ?? $enquiry->type }}</td>
                    <td><span class="badge badge-light">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status }}</span></td>
                    <td>{{ $enquiry->created_at->format('j M, H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-slate-500">No enquiries yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
