@extends('layouts.app')
@section('title', $page->title)
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])
<section class="section">
    <div class="wrap">
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($posts as $post)
                @include('partials.post-card', ['post' => $post])
            @empty
                <p class="text-slate-500">No news yet.</p>
            @endforelse
        </div>
        {{ $posts->links() }}
    </div>
</section>
@include('partials.newsletter')
@endsection
