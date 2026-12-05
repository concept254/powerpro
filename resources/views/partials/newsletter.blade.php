<section class="bg-brand-500">
    <div class="wrap grid items-center gap-6 py-12 lg:grid-cols-2">
        <div>
            <h2 class="text-2xl font-bold text-ink-900">{{ setting('newsletter_title') }}</h2>
            <p class="mt-1 text-ink-900/80">{{ setting('newsletter_text') }}</p>
        </div>
        <form action="{{ route('subscribe') }}" method="post" class="flex flex-col gap-2 sm:flex-row">
            @csrf
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <input type="email" name="email" required placeholder="Your email address" class="input flex-1" aria-label="Email address">
            <button class="btn btn-dark">{!! icon('send', 'h-4 w-4') !!} Subscribe</button>
        </form>
        <p class="text-xs text-ink-900/70 lg:col-start-2">By subscribing you agree to receive emails from us. You can unsubscribe at any time.</p>
    </div>
</section>
