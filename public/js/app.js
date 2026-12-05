(function () {
    'use strict';
    const $ = (s, c = document) => c.querySelector(s);
    const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Preloader
    const pre = $('#preloader');
    if (pre) pre.classList.add('is-done');

    // Image skeletons
    $$('.img-wrap img').forEach((img) => {
        if (img.complete) return;
        img.classList.add('is-loading');
        const done = () => img.classList.remove('is-loading');
        img.addEventListener('load', done, { once: true });
        img.addEventListener('error', done, { once: true });
    });

    // Show / hide panels
    $$('[data-toggle]').forEach((btn) => btn.addEventListener('click', () => {
        const target = $(btn.dataset.toggle);
        target.classList.toggle(btn.dataset.class || 'hidden');
        const input = $('input[type=search]', target);
        if (input && !target.classList.contains('hidden')) input.focus();
    }));

    // Confirm destructive actions
    $$('form[data-confirm]').forEach((form) => form.addEventListener('submit', (e) => {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    }));

    // Loading indicators: top bar while the next page loads, spinner on the clicked button
    const bar = $('#progress');
    let loadingTimer;
    const stopLoading = () => {
        clearTimeout(loadingTimer);
        if (bar) bar.classList.remove('is-active');
        $$('.is-busy').forEach((el) => { el.classList.remove('is-busy'); el.removeAttribute('aria-busy'); });
        $$('form[data-sending]').forEach((f) => f.removeAttribute('data-sending'));
    };
    const startLoading = (button) => {
        if (bar) bar.classList.add('is-active');
        if (button) { button.classList.add('is-busy'); button.setAttribute('aria-busy', 'true'); }
        // Never leave a spinner stuck, e.g. when WhatsApp opens in another app.
        clearTimeout(loadingTimer);
        loadingTimer = setTimeout(stopLoading, 20000);
    };
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || a.target === '_blank' || a.hasAttribute('download')) return;
        const url = new URL(a.href, location.href);
        if (url.origin !== location.origin || (url.pathname === location.pathname && url.search === location.search && url.hash)) return;
        startLoading(a.classList.contains('btn') ? a : null);
    });
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (e.defaultPrevented) return; // cancelled, or handled in the background
        if (form.hasAttribute('data-sending')) { e.preventDefault(); return; } // block double submits
        form.setAttribute('data-sending', '');
        // The button is not disabled, so its name and value are still sent.
        startLoading(e.submitter || $('button:not([type=button])', form));
    });
    addEventListener('pageshow', stopLoading); // back button restores a clean page

    // Map spinner
    $$('[data-frame]').forEach((wrap) => $('iframe', wrap).addEventListener('load', () => wrap.classList.add('is-loaded'), { once: true }));

    // Hero slideshow
    $$('[data-slider]').forEach((slider) => {
        const slides = $$('.hero-slide', slider);
        if (slides.length < 2) return;
        const dots = $('[data-dots]', slider);
        let current = 0, timer = null, startX = null;
        const show = (n) => {
            current = (n + slides.length) % slides.length;
            slides.forEach((s, i) => s.classList.toggle('is-active', i === current));
            $$('button', dots).forEach((d, i) => d.classList.toggle('is-active', i === current));
        };
        const stop = () => clearInterval(timer);
        const play = () => { stop(); if (!calm) timer = setInterval(() => show(current + 1), 6000); };
        slides.forEach((_, i) => {
            const dot = document.createElement('button');
            dot.type = 'button';
            dot.setAttribute('aria-label', 'Slide ' + (i + 1));
            dot.addEventListener('click', () => { show(i); play(); });
            dots.appendChild(dot);
        });
        // Preload the other slide images once the page has settled
        addEventListener('load', () => $$('img[loading=lazy]', slider).forEach((img) => { img.loading = 'eager'; }));
        $('[data-prev]', slider).addEventListener('click', () => { show(current - 1); play(); });
        $('[data-next]', slider).addEventListener('click', () => { show(current + 1); play(); });
        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', play);
        slider.addEventListener('focusin', stop);
        slider.addEventListener('touchstart', (e) => { startX = e.touches[0].clientX; stop(); }, { passive: true });
        slider.addEventListener('touchend', (e) => {
            const dx = e.changedTouches[0].clientX - startX;
            if (Math.abs(dx) > 40) show(current + (dx < 0 ? 1 : -1));
            play();
        });
        show(0);
        play();
    });

    // Scrolling carousels
    $$('[data-carousel]').forEach((c) => {
        const track = $('.track', c);
        const move = (dir) => {
            const end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 5;
            if (dir > 0 && end) track.scrollTo({ left: 0 });
            else track.scrollBy({ left: dir * (track.firstElementChild.offsetWidth + 16) });
        };
        $('[data-prev]', c).addEventListener('click', () => move(-1));
        $('[data-next]', c).addEventListener('click', () => move(1));
        if (c.hasAttribute('data-auto') && !calm) {
            let hover = false;
            c.addEventListener('mouseenter', () => { hover = true; });
            c.addEventListener('mouseleave', () => { hover = false; });
            setInterval(() => { if (!hover && !document.hidden) move(1); }, 3500);
        }
    });

    // Back to top
    const top = $('#to-top');
    if (top) {
        addEventListener('scroll', () => top.classList.toggle('is-visible', scrollY > 400), { passive: true });
        top.addEventListener('click', () => scrollTo({ top: 0, behavior: calm ? 'auto' : 'smooth' }));
    }

    // Product gallery
    $$('.thumb').forEach((t) => t.addEventListener('click', () => {
        const main = $('#main-image');
        main.removeAttribute('data-step');
        main.src = t.dataset.image;
    }));

    // Add to cart without leaving the page (falls back to a normal post)
    const toast = $('#toast');
    let toastTimer;
    $$('form.add-to-cart').forEach((form) => form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const button = $('button', form);
        if (button.classList.contains('is-busy')) return;
        button.classList.add('is-busy');
        try {
            const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
            if (!res.ok) throw new Error(res.status);
            const data = await res.json();
            $$('.cart-count').forEach((el) => { el.textContent = data.count; el.classList.remove('hidden'); });
            toast.textContent = data.message;
            toast.classList.add('is-visible');
            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => toast.classList.remove('is-visible'), 3000);
        } catch (err) {
            form.submit();
        } finally {
            button.classList.remove('is-busy');
        }
    }));

    // Live search suggestions (Vue). The plain form still works without it.
    if (window.Vue) {
        $$('.live-search').forEach((el) => {
            const { endpoint, action } = el.dataset;
            const initial = $('input', el).value;
            const icon = $('button', el).innerHTML;
            Vue.createApp({
                data: () => ({ q: initial, results: [], open: false, loading: false, message: '' }),
                methods: {
                    type() {
                        clearTimeout(this.timer);
                        this.message = '';
                        const term = this.q.trim();
                        if (term.length < 2) { this.results = []; this.loading = false; return; }
                        this.loading = true;
                        this.timer = setTimeout(async () => {
                            try {
                                const res = await fetch(endpoint + '?q=' + encodeURIComponent(term), { headers: { Accept: 'application/json' } });
                                if (!res.ok) throw new Error(res.status);
                                const results = await res.json();
                                if (term !== this.q.trim()) return;
                                this.results = results;
                                this.message = results.length ? '' : 'No matches. Press search to browse.';
                                this.open = true;
                            } catch (err) {
                                this.results = [];
                                this.message = 'Suggestions are unavailable. Press search instead.';
                            }
                            this.loading = false;
                        }, 250);
                    },
                    close() { setTimeout(() => { this.open = false; }, 200); },
                },
                template: `<div class="relative">
                    <form :action="'${action}'" method="get" class="flex gap-2" role="search">
                        <input type="search" name="q" v-model="q" @input="type" @focus="open = true" @blur="close" autocomplete="off" placeholder="Search machines, brands or model codes" class="input" aria-label="Search">
                        <button class="btn btn-dark" aria-label="Search">${icon}</button>
                    </form>
                    <p v-if="loading" class="suggest flex items-center gap-2 p-3 text-sm" role="status"><span class="spinner"></span> Searching…</p>
                    <p v-else-if="open && message" class="suggest p-3 text-sm" role="status">{{ message }}</p>
                    <ul v-else-if="open && results.length" class="suggest">
                        <li v-for="r in results" :key="r.url"><a :href="r.url" class="flex items-center gap-3 p-2.5 hover:bg-slate-100">
                            <img :src="r.image" alt="" class="h-10 w-14 rounded object-cover"><span class="flex-1 text-sm font-semibold">{{ r.name }}</span><span class="text-sm">{{ r.price }}</span>
                        </a></li>
                    </ul>
                </div>`,
            }).mount(el);
        });
    }
})();
