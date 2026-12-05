@extends('layouts.app')
@section('title', 'Forgot password')
@section('content')
@include('partials.page-header', ['title' => 'Forgot password'])
<section class="section"><div class="wrap max-w-md">
    <form method="post" action="{{ route('password.email') }}" class="card space-y-4 p-6">
        @csrf
        <label class="label">Email<input type="email" name="email" required class="input"></label>
        <button class="btn btn-primary w-full">Send reset link</button>
    </form>
</div></section>
@endsection
