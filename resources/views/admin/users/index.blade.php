@extends('layouts.admin')
@section('title', 'Users')
@section('content')
<a href="{{ route('admin.users.create') }}" class="btn btn-primary">{!! icon('plus', 'h-4 w-4') !!} Add user</a>
<div class="card mt-4 overflow-x-auto">
    <table class="table">
        <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th class="text-right">Actions</th></tr></thead>
        <tbody>
            @foreach ($users as $user)
                <tr><td class="font-semibold">{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</td><td>{{ $user->is_active ? 'Yes' : 'No' }}</td>
                    <td><div class="flex justify-end gap-1">
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="icon-btn" aria-label="Edit">{!! icon('pencil', 'h-4 w-4') !!}</a>
                        <form method="post" action="{{ route('admin.users.destroy', $user->id) }}" data-confirm="Delete this user?">@csrf @method('DELETE')<button class="icon-btn text-red-600" aria-label="Delete">{!! icon('trash-2', 'h-4 w-4') !!}</button></form>
                    </div></td></tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
