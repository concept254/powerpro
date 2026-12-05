@extends('layouts.app')
@section('title', 'Register')
@section('content')
@include('partials.page-header', ['title' => 'Create an account', 'subtitle' => 'Track your quote requests'])
<section class="section"><div class="wrap max-w-lg">
    <form method="post" action="{{ route('register') }}" class="card grid gap-4 p-6 sm:grid-cols-2">
        @csrf
        <label class="label sm:col-span-2">Full name<input name="name" required class="input" value="{{ old('name') }}"></label>
        <label class="label sm:col-span-2">Email<input type="email" name="email" required class="input" value="{{ old('email') }}"></label>
        <label class="label">Phone<input name="phone" class="input" value="{{ old('phone') }}"></label>
        <label class="label">Company<input name="company" class="input" value="{{ old('company') }}"></label>
        <label class="label">Password<input type="password" name="password" required minlength="8" class="input"></label>
        <label class="label">Confirm password<input type="password" name="password_confirmation" required class="input"></label>
        <button class="btn btn-primary sm:col-span-2">Register</button>
    </form>
</div></section>
@endsection
