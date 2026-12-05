<div class="space-y-3">
    @foreach ($faqs as $faq)
        <details class="card group px-5 py-4">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-semibold">{{ $faq->question }}<span class="transition group-open:rotate-180">{!! icon('chevron-down') !!}</span></summary>
            <p class="mt-3 text-slate-600">{{ $faq->answer }}</p>
        </details>
    @endforeach
</div>
