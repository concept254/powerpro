@extends('layouts.admin')
@section('title', ($item->exists ? 'Edit ' : 'Add ').$def['singular'])
@section('content')
<form method="post" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.resource.update', [$def['key'], $item->id]) : route('admin.resource.store', $def['key']) }}" class="card max-w-3xl space-y-4 p-5">
    @csrf
    @if ($item->exists)
        @method('PUT')
    @endif
    @foreach ($def['fields'] as $name => $field)
        @php [$label, $type] = $field; $help = $field[3] ?? null; $value = old($name, $item->{$name}); @endphp
        @if ($type === 'checkbox')
            <label class="check"><input type="checkbox" name="{{ $name }}" value="1" @checked($value)> {{ $label }}</label>
        @else
            <div>
                <label class="label" for="f-{{ $name }}">{{ $label }}</label>
                @if ($type === 'textarea' || $type === 'markdown')
                    <textarea id="f-{{ $name }}" name="{{ $name }}" rows="{{ $type === 'markdown' ? 12 : 4 }}" class="input">{{ $value }}</textarea>
                    @if ($type === 'markdown')
                        <p class="help">Formatting: ## Heading, **bold**, and lines starting with - for bullet points.</p>
                    @endif
                @elseif ($type === 'select')
                    <select id="f-{{ $name }}" name="{{ $name }}" class="input">
                        @foreach (\App\Support\AdminResources::options($name) as $key => $text)
                            <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>
                        @endforeach
                    </select>
                @elseif ($type === 'image')
                    @if ($item->{$name})
                        <img src="{{ media($item->{$name}) }}" alt="" class="mb-2 h-24 rounded-lg border border-slate-200 object-contain">
                        <label class="check mb-2"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove this image</label>
                    @endif
                    <input id="f-{{ $name }}" type="file" name="{{ $name }}" accept="image/png,image/jpeg,image/webp" class="input">
                    <p class="help">JPG, PNG or WebP, up to 4 MB.</p>
                @elseif ($type === 'gallery')
                    @if (! empty($item->{$name}))
                        <div class="mb-2 flex flex-wrap gap-2">@foreach ($item->{$name} as $path)<img src="{{ media($path) }}" alt="" class="h-16 w-20 rounded object-cover">@endforeach</div>
                        <label class="check mb-2"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove all extra images</label>
                    @endif
                    <input id="f-{{ $name }}" type="file" name="{{ $name }}[]" multiple accept="image/png,image/jpeg,image/webp" class="input">
                @elseif ($type === 'date')
                    <input id="f-{{ $name }}" type="date" name="{{ $name }}" class="input" value="{{ $value ? \Illuminate\Support\Carbon::parse($value)->format('Y-m-d') : '' }}">
                @else
                    <input id="f-{{ $name }}" type="{{ $type }}" name="{{ $name }}" class="input" value="{{ $value }}" @if ($type === 'number') step="any" @endif>
                @endif
                @if ($help)
                    <p class="help">{{ $help }}</p>
                @endif
            </div>
        @endif
    @endforeach
    <div class="flex gap-2 pt-2">
        <button class="btn btn-primary">{!! icon('check', 'h-4 w-4') !!} Save</button>
        <a href="{{ route('admin.resource.index', $def['key']) }}" class="btn btn-light">Cancel</a>
    </div>
</form>
@endsection
