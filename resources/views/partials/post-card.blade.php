<article class="card flex h-full flex-col overflow-hidden">
    <a href="{{ route('news.show', $post->slug) }}" class="img-wrap block aspect-[16/9]"><img src="{{ media($post->image) }}" alt="" loading="lazy" class="h-full w-full object-cover"></a>
    <div class="p-5">
        <p class="text-xs text-slate-500">{{ $post->published_at->format('j F Y') }}</p>
        <h3 class="mt-1 text-lg font-semibold"><a href="{{ route('news.show', $post->slug) }}" class="hover:text-brand-600">{{ $post->title }}</a></h3>
        <p class="mt-2 text-slate-600">{{ $post->excerpt }}</p>
        <a href="{{ route('news.show', $post->slug) }}" class="link-arrow mt-3">Read more {!! icon('arrow-right', 'h-4 w-4') !!}</a>
    </div>
</article>
