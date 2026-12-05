@extends('layouts.admin')
@section('title', 'Subscribers')
@section('content')
<a href="{{ route('admin.subscribers.export') }}" download class="btn btn-primary">{!! icon('download', 'h-4 w-4') !!} Export CSV</a>
<div class="card mt-4 overflow-x-auto">
    <table class="table">
        <thead><tr><th>Email</th><th>Subscribed</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse ($subscribers as $subscriber)
                <tr><td>{{ $subscriber->email }}</td><td>{{ $subscriber->created_at->format('j M Y') }}</td>
                    <td class="text-right"><form method="post" action="{{ route('admin.subscribers.destroy', $subscriber->id) }}" data-confirm="Remove this subscriber?">@csrf @method('DELETE')<button class="icon-btn text-red-600" aria-label="Remove">{!! icon('trash-2', 'h-4 w-4') !!}</button></form></td></tr>
            @empty
                <tr><td colspan="3" class="text-slate-500">No subscribers yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $subscribers->links() }}
@endsection
