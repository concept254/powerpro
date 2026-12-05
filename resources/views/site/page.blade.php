@extends('layouts.app')
@section('title', $page->title)
@section('description', $page->meta_description ?: setting('meta_description'))
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])
<section class="section">
    <div class="wrap prose-body max-w-3xl">{!! \Illuminate\Support\Str::markdown((string) $page->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
</section>
@endsection
