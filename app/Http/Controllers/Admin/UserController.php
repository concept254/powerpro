<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.users.index', ['users' => User::orderBy('name')->paginate(20)]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User]);
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new User);
    }

    public function update(Request $request, User $user)
    {
        return $this->save($request, $user);
    }

    public function destroy(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();

        return back()->with('success', 'User deleted.');
    }

    private function save(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'company' => ['nullable', 'string', 'max:160'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [$user->exists ? 'nullable' : 'required', Password::min(8)],
        ]);
        $isSelf = $request->user()->id === $user->id;

        $user->fill(collect($data)->only('name', 'email', 'phone', 'company')->all());
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        // Super admins cannot demote or disable themselves and lock everyone out.
        if (! $isSelf) {
            $user->role = $data['role'];
            $user->is_active = $request->boolean('is_active');
        }
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User saved.');
    }
}
