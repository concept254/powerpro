@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
<nav class="mb-4 flex flex-wrap gap-2">
    @foreach ($groups as $key => $info)
        <a href="{{ route('admin.settings.edit', $key) }}" class="btn {{ $key === $group ? 'btn-dark' : 'btn-light' }}">{{ $info['label'] }}</a>
    @endforeach
</nav>
<form method="post" enctype="multipart/form-data" action="{{ route('admin.settings.update', $group) }}" class="card max-w-3xl space-y-4 p-5">
    @csrf
    @method('PUT')
    @foreach ($groups[$group]['fields'] as $key => [$label, $type])
        @php $value = old($key, $values[$key] ?? ''); @endphp
        @if ($type === 'checkbox')
            <label class="check"><input type="checkbox" name="{{ $key }}" value="1" @checked($value === '1')> {{ $label }}</label>
        @else
            <div>
                <label class="label" for="s-{{ $key }}">{{ $label }}</label>
                @if ($type === 'textarea')
                    <textarea id="s-{{ $key }}" name="{{ $key }}" rows="4" class="input">{{ $value }}</textarea>
                @elseif ($type === 'image')
                    @if (! empty($values[$key]))
                        <img src="{{ media($values[$key]) }}" alt="" class="mb-2 h-16 rounded bg-slate-300 p-2">
                        <label class="check mb-2"><input type="checkbox" name="remove_{{ $key }}" value="1"> Remove and use the default</label>
                    @endif
                    <input id="s-{{ $key }}" type="file" name="{{ $key }}" accept="image/png,image/jpeg,image/webp" class="input">
                @else
                    <input id="s-{{ $key }}" type="{{ $type }}" name="{{ $key }}" class="input" value="{{ $value }}">
                @endif
            </div>
        @endif
    @endforeach
    <button class="btn btn-primary">{!! icon('check', 'h-4 w-4') !!} Save settings</button>
</form>
@endsection
