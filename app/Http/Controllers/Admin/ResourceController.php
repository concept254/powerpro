<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminResources;
use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ResourceController extends Controller
{
    public function index(Request $request, string $resource)
    {
        $def = AdminResources::get($resource);
        $q = trim((string) $request->query('q'));
        $query = $def['model']::query()->when($q !== '', fn ($query) => $query->where(function ($w) use ($def, $q) {
            foreach ($def['search'] as $column) {
                $w->orWhere($column, 'like', "%{$q}%");
            }
        }));
        isset($def['fields']['sort']) ? $query->orderBy('sort')->orderBy('id') : $query->latest()->orderByDesc('id');

        return view('admin.resource.index', ['def' => $def, 'items' => $query->paginate(20)->withQueryString(), 'q' => $q]);
    }

    public function create(string $resource)
    {
        $def = AdminResources::get($resource);
        $item = new $def['model'];
        foreach (['is_active', 'is_published'] as $flag) {
            if (isset($def['fields'][$flag])) {
                $item->{$flag} = true;
            }
        }
        if (isset($def['fields']['published_at'])) {
            $item->published_at = now();
        }

        return view('admin.resource.form', compact('def', 'item'));
    }

    public function edit(string $resource, int $id)
    {
        $def = AdminResources::get($resource);

        return view('admin.resource.form', ['def' => $def, 'item' => $def['model']::findOrFail($id)]);
    }

    public function store(Request $request, string $resource)
    {
        $def = AdminResources::get($resource);

        return $this->save($request, $def, new $def['model']);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $def = AdminResources::get($resource);

        return $this->save($request, $def, $def['model']::findOrFail($id));
    }

    public function destroy(string $resource, int $id)
    {
        $def = AdminResources::get($resource);
        $item = $def['model']::findOrFail($id);
        if ($resource === 'pages' && $item->is_system) {
            return back()->with('error', 'Built-in pages cannot be deleted.');
        }
        foreach ($def['fields'] as $name => $field) {
            if ($field[1] === 'image') {
                Upload::delete($item->{$name});
            }
            if ($field[1] === 'gallery') {
                array_map(Upload::delete(...), $item->{$name} ?? []);
            }
        }
        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('success', ucfirst($def['singular']).' deleted.');
    }

    private function save(Request $request, array $def, Model $item)
    {
        $rules = [];
        foreach ($def['fields'] as $name => [$label, $type, $fieldRules]) {
            if ($type === 'image') {
                $rules[$name] = array_merge(['nullable'], Upload::RULES);
            } elseif ($type === 'gallery') {
                $rules[$name] = ['nullable', 'array', 'max:8'];
                $rules[$name.'.*'] = Upload::RULES;
            } elseif ($type !== 'checkbox') {
                $rules[$name] = $fieldRules;
            }
        }
        $data = $request->validate($rules);

        foreach ($def['fields'] as $name => [$label, $type]) {
            if ($type === 'checkbox') {
                $data[$name] = $request->boolean($name);
            } elseif ($type === 'image') {
                unset($data[$name]);
                if ($request->hasFile($name)) {
                    Upload::delete($item->{$name});
                    $data[$name] = Upload::store($request->file($name));
                } elseif ($request->boolean('remove_'.$name)) {
                    Upload::delete($item->{$name});
                    $data[$name] = null;
                }
            } elseif ($type === 'gallery') {
                unset($data[$name]);
                $gallery = $item->{$name} ?? [];
                if ($request->boolean('remove_'.$name)) {
                    array_map(Upload::delete(...), $gallery);
                    $gallery = [];
                }
                foreach ($request->file($name, []) as $file) {
                    $gallery[] = Upload::store($file);
                }
                $data[$name] = $gallery;
            } elseif ($name === 'sort') {
                $data[$name] = (int) ($data[$name] ?? 0);
            }
        }

        // Slugs are set once on creation so published links never break.
        if (isset($def['slug_from']) && ! $item->exists) {
            $base = Str::slug($data[$def['slug_from']]) ?: 'item';
            $slug = $base;
            for ($i = 2; $def['model']::where('slug', $slug)->exists(); $i++) {
                $slug = "{$base}-{$i}";
            }
            $data['slug'] = $slug;
        }

        $item->fill($data)->save();

        return redirect()->route('admin.resource.index', $def['key'])->with('success', ucfirst($def['singular']).' saved.');
    }
}
