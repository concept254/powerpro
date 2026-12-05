<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\SettingFields;
use App\Support\Upload;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit(string $group = 'company')
    {
        $groups = SettingFields::groups();
        abort_unless(isset($groups[$group]), 404);

        return view('admin.settings', ['groups' => $groups, 'group' => $group, 'values' => Setting::values()]);
    }

    public function update(Request $request, string $group)
    {
        $groups = SettingFields::groups();
        abort_unless(isset($groups[$group]), 404);

        $rules = [];
        foreach ($groups[$group]['fields'] as $key => [$label, $type]) {
            $rules[$key] = match ($type) {
                'image' => array_merge(['nullable'], Upload::RULES),
                'email' => ['nullable', 'email', 'max:160'],
                'url' => ['nullable', 'url:http,https', 'max:255'],
                'checkbox' => [],
                default => ['nullable', 'string', 'max:5000'],
            };
        }
        $request->validate(array_filter($rules));

        foreach ($groups[$group]['fields'] as $key => [$label, $type]) {
            if ($type === 'checkbox') {
                Setting::put($key, $request->boolean($key) ? '1' : '0');
            } elseif ($type === 'image') {
                if ($request->hasFile($key)) {
                    Upload::delete(setting($key));
                    Setting::put($key, Upload::store($request->file($key)));
                } elseif ($request->boolean('remove_'.$key)) {
                    Upload::delete(setting($key));
                    Setting::put($key, '');
                }
            } else {
                Setting::put($key, (string) $request->input($key));
            }
        }

        return back()->with('success', 'Settings saved.');
    }
}
