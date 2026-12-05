@php
    $footerPages = \App\Models\Page::where('show_in_footer', true)->where('is_published', true)->where('is_system', false)->orderBy('title')->get();
    $footerCategories = \App\Models\Category::active()->get();
@endphp
<footer class="mt-0 bg-ink-900 text-sm text-slate-300">
    <div class="wrap grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        <div>
            <img src="{{ media(setting('logo_light'), 'images/brand/logo-light.svg') }}" data-fallback="{{ asset('images/brand/logo-light.svg') }}" alt="{{ setting('company_name') }}" class="h-11 w-auto">
            <p class="mt-4 leading-relaxed">{{ setting('footer_about') }}</p>
            <div class="mt-4 flex gap-2">
                @foreach (['facebook', 'instagram', 'youtube', 'tiktok'] as $network)
                    @if (setting($network))
                        <a href="{{ setting($network) }}" target="_blank" rel="noopener" class="social" aria-label="{{ ucfirst($network) }}">{!! icon('brand-'.$network, 'h-4 w-4') !!}</a>
                    @endif
                @endforeach
            </div>
        </div>
        <div>
            <h3 class="footer-title">Company</h3>
            <ul class="footer-list">
                <li><a href="{{ route('about') }}">About us</a></li>
                <li><a href="{{ route('news.index') }}">News and advice</a></li>
                <li><a href="{{ route('faq') }}">FAQs</a></li>
                <li><a href="{{ route('contact') }}">Contact us</a></li>
                @foreach ($footerPages as $footerPage)
                    <li><a href="{{ route('page', $footerPage->slug) }}">{{ $footerPage->title }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3 class="footer-title">Machines</h3>
            <ul class="footer-list">
                @foreach ($footerCategories as $footerCategory)
                    <li><a href="{{ route('shop.index', ['category' => $footerCategory->slug]) }}">{{ $footerCategory->name }}</a></li>
                @endforeach
            </ul>
        </div>
        <div>
            <h3 class="footer-title">Contact</h3>
            <ul class="space-y-3">
                <li class="flex gap-2">{!! icon('map-pin', 'h-4 w-4 mt-0.5 text-brand-500') !!}<span>{{ setting('address') }}</span></li>
                <li class="flex gap-2">{!! icon('phone', 'h-4 w-4 mt-0.5 text-brand-500') !!}<a href="tel:{{ preg_replace('/[^\d+]/', '', setting('phone')) }}">{{ setting('phone') }}</a></li>
                <li class="flex gap-2">{!! icon('mail', 'h-4 w-4 mt-0.5 text-brand-500') !!}<a href="mailto:{{ setting('email') }}" class="break-all">{{ setting('email') }}</a></li>
                <li class="flex gap-2">{!! icon('clock', 'h-4 w-4 mt-0.5 text-brand-500') !!}<span>{!! nl2br(e(setting('hours'))) !!}</span></li>
            </ul>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="wrap flex flex-col gap-1 py-5 pb-20 text-xs text-slate-400 sm:flex-row sm:justify-between sm:px-20 sm:pb-5">
            <span>&copy; {{ date('Y') }} {{ setting('company_name') }}. All rights reserved. {{ setting('registration') }}</span>
            <span>Brand names belong to their respective owners.</span>
        </div>
    </div>
</footer>
