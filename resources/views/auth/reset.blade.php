@extends('layouts.app')
@section('title', 'Reset password')
@section('content')
@include('partials.page-header', ['title' => 'Choose a new password'])
<section class="section"><div class="wrap max-w-md">
    <form method="post" action="{{ route('password.update') }}" class="card space-y-4 p-6">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <label class="label">Email<input type="email" name="email" required class="input" value="{{ old('email', $email) }}"></label>
        <label class="label">New password<input type="password" name="password" required minlength="8" class="input"></label>
        <label class="label">Confirm password<input type="password" name="password_confirmation" required class="input"></label>
        <button class="btn btn-primary w-full">Change password</button>
    </form>
</div></section>
@endsection
