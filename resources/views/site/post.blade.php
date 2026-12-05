@extends('layouts.app')
@section('title', $post->title)
@section('description', $post->excerpt)
@section('content')
@include('partials.page-header', ['title' => $post->title, 'subtitle' => $post->published_at->format('j F Y'), 'crumbs' => ['News' => route('news.index')]])
<section class="section">
    <div class="wrap max-w-3xl">
        <img src="{{ media($post->image) }}" alt="" class="mb-8 aspect-[16/9] w-full rounded-2xl object-cover">
        <div class="prose-body">{!! \Illuminate\Support\Str::markdown((string) $post->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
    </div>
</section>
@if (count($more))
<section class="section bg-white">
    <div class="wrap">
        <h2 class="section-title">More reading</h2>
        <div class="mt-8 grid gap-5 md:grid-cols-3">
            @foreach ($more as $post)
                @include('partials.post-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
