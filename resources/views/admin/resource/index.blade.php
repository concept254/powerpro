@extends('layouts.admin')
@section('title', $def['label'])
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <form method="get" class="flex gap-2"><input type="search" name="q" value="{{ $q }}" class="input" placeholder="Search"><button class="btn btn-dark" aria-label="Search">{!! icon('search', 'h-4 w-4') !!}</button></form>
    <a href="{{ route('admin.resource.create', $def['key']) }}" class="btn btn-primary">{!! icon('plus', 'h-4 w-4') !!} Add {{ $def['singular'] }}</a>
</div>
<div class="card mt-4 overflow-x-auto">
    <table class="table">
        <thead><tr>@foreach ($def['columns'] as $label)<th>{{ $label }}</th>@endforeach<th class="text-right">Actions</th></tr></thead>
        <tbody>
            @forelse ($items as $item)
                <tr>
                    @foreach ($def['columns'] as $column => $label)
                        <td>
                            @if (in_array($column, ['image', 'photo', 'logo'], true))
                                @if ($item->{$column})
                                    <img src="{{ media($item->{$column}) }}" alt="" class="h-10 w-14 rounded object-cover">
                                @else
                                    <span class="text-slate-400">—</span>
                                @endif
                            @elseif (in_array($column, ['is_active', 'is_published'], true))
                                <span class="badge {{ $item->{$column} ? '' : 'badge-light' }}">{{ $item->{$column} ? 'Yes' : 'No' }}</span>
                            @elseif ($column === 'published_at')
                                {{ $item->published_at?->format('j M Y') }}
                            @else
                                {{ $item->{$column} }}
                            @endif
                        </td>
                    @endforeach
                    <td>
                        <div class="flex justify-end gap-1">
                            <a href="{{ route('admin.resource.edit', [$def['key'], $item->id]) }}" class="icon-btn" aria-label="Edit">{!! icon('pencil', 'h-4 w-4') !!}</a>
                            <form method="post" action="{{ route('admin.resource.destroy', [$def['key'], $item->id]) }}" data-confirm="Delete this {{ $def['singular'] }}?">
                                @csrf
                                @method('DELETE')
                                <button class="icon-btn text-red-600" aria-label="Delete">{!! icon('trash-2', 'h-4 w-4') !!}</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-slate-500">Nothing here yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
{{ $items->links() }}
@endsection
