@extends('layouts.admin')
@section('title', 'Enquiry '.$enquiry->reference)
@section('content')
<div class="grid gap-5 lg:grid-cols-3">
    <div class="space-y-5 lg:col-span-2">
        <div class="card p-5">
            <h2 class="font-bold">{{ \App\Models\Enquiry::TYPES[$enquiry->type] ?? $enquiry->type }}</h2>
            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                @foreach (['Name' => $enquiry->name, 'Phone' => $enquiry->phone, 'Email' => $enquiry->email, 'Company' => $enquiry->company, 'Area' => $enquiry->location, 'Subject' => $enquiry->subject, 'Received' => $enquiry->created_at->format('j M Y, H:i')] as $label => $value)
                    @if ($value)
                        <div><dt class="text-slate-500">{{ $label }}</dt><dd class="font-semibold break-words">{{ $value }}</dd></div>
                    @endif
                @endforeach
            </dl>
            @if ($enquiry->message)
                <p class="mt-4 rounded-lg bg-slate-50 p-3 whitespace-pre-line">{{ $enquiry->message }}</p>
            @endif
        </div>
        @if (count($enquiry->items))
            <div class="card overflow-x-auto">
                <table class="table">
                    <thead><tr><th>Item</th><th>SKU</th><th>Qty</th><th>Listed price</th></tr></thead>
                    <tbody>@foreach ($enquiry->items as $item)<tr><td>{{ $item->name }}</td><td>{{ $item->sku }}</td><td>{{ $item->qty }}</td><td>{{ money($item->price) }}</td></tr>@endforeach</tbody>
                </table>
            </div>
        @endif
    </div>
    <div class="space-y-3">
        <form method="post" action="{{ route('admin.enquiries.update', $enquiry->id) }}" class="card space-y-3 p-5">
            @csrf
            @method('PATCH')
            <label class="label">Status
                <select name="status" class="input">
                    @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
                        <option value="{{ $key }}" @selected($enquiry->status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="label">Internal notes<textarea name="admin_notes" rows="5" class="input">{{ $enquiry->admin_notes }}</textarea></label>
            <button class="btn btn-primary w-full">Save</button>
        </form>
        @if ($enquiry->phone)
            @php $wa = preg_replace('/\D/', '', $enquiry->phone); $wa = str_starts_with($wa, '0') ? '27'.substr($wa, 1) : $wa; @endphp
            <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-wa w-full">{!! icon('whatsapp', 'h-4 w-4') !!} WhatsApp client</a>
        @endif
        @if ($enquiry->email)
            <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Your enquiry '.$enquiry->reference) }}" class="btn btn-dark w-full">{!! icon('mail', 'h-4 w-4') !!} Email client</a>
        @endif
        <form method="post" action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" data-confirm="Delete this enquiry permanently?">
            @csrf
            @method('DELETE')
            <button class="btn btn-light w-full text-red-600">Delete</button>
        </form>
    </div>
</div>
@endsection
