@extends('layouts.app')
@section('title', 'Sign in')
@section('content')
@include('partials.page-header', ['title' => 'Sign in', 'subtitle' => 'Your account'])
<section class="section"><div class="wrap max-w-md">
    <form method="post" action="{{ route('login') }}" class="card space-y-4 p-6">
        @csrf
        <label class="label">Email<input type="email" name="email" required autofocus class="input" value="{{ old('email') }}"></label>
        <label class="label">Password<input type="password" name="password" required class="input"></label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="btn btn-primary w-full">{!! icon('log-in', 'h-4 w-4') !!} Sign in</button>
        <p class="flex justify-between text-sm"><a class="underline" href="{{ route('password.request') }}">Forgot password?</a><a class="underline" href="{{ route('register') }}">Create account</a></p>
    </form>
</div></section>
@endsection
