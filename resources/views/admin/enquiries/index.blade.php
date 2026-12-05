@extends('layouts.admin')
@section('title', 'Enquiries')
@section('content')
<form method="get" class="flex flex-wrap gap-2">
    <input type="search" name="q" value="{{ $q }}" class="input max-w-xs" placeholder="Name, email, phone, reference">
    <select name="status" class="input max-w-40" aria-label="Status">
        <option value="">All statuses</option>
        @foreach (\App\Models\Enquiry::STATUSES as $key => $label)
            <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button class="btn btn-dark">Filter</button>
</form>
<div class="card mt-4 overflow-x-auto">
    <table class="table">
        <thead><tr><th>Reference</th><th>Name</th><th>Contact</th><th>Type</th><th>Value</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
            @forelse ($enquiries as $enquiry)
                <tr>
                    <td><a class="font-semibold text-brand-600" href="{{ route('admin.enquiries.show', $enquiry->id) }}">{{ $enquiry->reference }}</a></td>
                    <td>{{ $enquiry->name }}</td><td>{{ $enquiry->phone ?: $enquiry->email }}</td><td>{{ \App\Models\Enquiry::TYPES[$enquiry->type] ?? $enquiry->type }}</td>
                    <td>{{ $enquiry->total > 0 ? money($enquiry->total) : '—' }}</td>
                    <td><span class="badge badge-light">{{ \App\Models\Enquiry::STATUSES[$enquiry->status] ?? $enquiry->status }}</span></td>
                    <td>{{ $enquiry->created_at->format('j M Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-slate-500">No enquiries found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $enquiries->links() }}
@endsection
