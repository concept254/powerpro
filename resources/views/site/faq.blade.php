@extends('layouts.app')
@section('title', $page->title)
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])
<section class="section">
    <div class="wrap max-w-3xl">
        @include('partials.faqs', ['faqs' => $faqs])
        <div class="card mt-8 p-6 text-center">
            <h2 class="text-lg font-semibold">Still have a question?</h2>
            <a href="{{ route('contact') }}" class="btn btn-primary mt-4">Contact us</a>
        </div>
    </div>
</section>
@endsection
