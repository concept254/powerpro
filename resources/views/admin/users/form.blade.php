@extends('layouts.admin')
@section('title', $user->exists ? 'Edit user' : 'Add user')
@section('content')
<form method="post" action="{{ $user->exists ? route('admin.users.update', $user->id) : route('admin.users.store') }}" class="card max-w-xl space-y-4 p-5">
    @csrf
    @if ($user->exists)
        @method('PUT')
    @endif
    <label class="label">Name<input name="name" required class="input" value="{{ old('name', $user->name) }}"></label>
    <label class="label">Email<input type="email" name="email" required class="input" value="{{ old('email', $user->email) }}"></label>
    <label class="label">Phone<input name="phone" class="input" value="{{ old('phone', $user->phone) }}"></label>
    <label class="label">Company<input name="company" class="input" value="{{ old('company', $user->company) }}"></label>
    <label class="label">Role
        <select name="role" class="input">
            @foreach (\App\Models\User::ROLES as $key => $label)
                <option value="{{ $key }}" @selected(old('role', $user->role) === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </label>
    <label class="label">Password<input type="password" name="password" class="input" autocomplete="new-password" @if (! $user->exists) required @endif></label>
    @if ($user->exists)
        <p class="help">Leave the password empty to keep the current one.</p>
    @endif
    <label class="check"><input type="checkbox" name="is_active" value="1" @checked($user->exists ? $user->is_active : true)> Account is active</label>
    <button class="btn btn-primary">Save user</button>
</form>
@endsection
