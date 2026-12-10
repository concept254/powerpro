@extends('layouts.app')
@section('title', $page->title)
@section('description', 'Finance excavators, tractors, loaders and plant. Learn how instalment sale and lease finance work and estimate your monthly instalment.')
@section('content')
@include('partials.page-header', ['title' => $page->title, 'subtitle' => $page->subtitle, 'intro' => $page->intro, 'image' => $page->header_image])

<section class="section">
    <div class="wrap grid gap-10 lg:grid-cols-3">
        <div class="prose-body lg:col-span-2">{!! \Illuminate\Support\Str::markdown((string) $page->body, ['html_input' => 'strip', 'allow_unsafe_links' => false]) !!}</div>
        <aside class="space-y-6">
            <div class="card p-5" id="calculator">
                <h2 class="text-lg font-bold">Instalment estimator</h2>
                <div class="mt-4 grid gap-3">
                    <label class="label">Machine price (R)<input id="fc-price" type="number" min="0" step="1000" value="650000" class="input"></label>
                    <label class="label">Deposit (%)<input id="fc-dep" type="number" min="0" max="90" value="10" class="input"></label>
                    <label class="label">Term (months)<input id="fc-term" type="number" min="6" max="84" value="60" class="input"></label>
                    <label class="label">Interest rate (% a year)<input id="fc-rate" type="number" min="0" max="40" step="0.1" value="12.5" class="input"></label>
                    <label class="label">Balloon at end (%)<input id="fc-bal" type="number" min="0" max="60" value="0" class="input"></label>
                </div>
                <div class="mt-4 rounded-lg bg-ink-900 p-4 text-white">
                    <p class="text-xs text-slate-300">Estimated monthly instalment</p>
                    <p id="fc-out" class="text-2xl font-bold text-brand-500">R0</p>
                    <p id="fc-sub" class="mt-1 text-xs text-slate-300"></p>
                </div>
                <p class="mt-3 text-xs text-slate-500">An estimate only. Your lender sets the rate, fees, insurance and the final instalment. Subject to credit approval. The values shown are examples, not an offer.</p>
            </div>
            <div class="card p-5">
                <h3 class="font-semibold">Talk to us now</h3>
                <a href="{{ whatsapp_url('Hi PowerPro Machines, I would like to ask about equipment finance.') }}" target="_blank" rel="noopener" class="btn btn-wa mt-3 w-full">{!! icon('whatsapp', 'h-4 w-4') !!} WhatsApp us</a>
            </div>
        </aside>
    </div>
</section>

<section class="section bg-white" id="apply">
    <div class="wrap max-w-3xl">
        <h2 class="section-title">Send a finance enquiry</h2>
        <form action="{{ route('contact.send') }}" method="post" class="card mt-5 p-6">
            @csrf
            <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
            <input type="hidden" name="subject" value="Equipment finance enquiry">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="label">Name<input name="name" required class="input" value="{{ auth()->user()?->name }}"></label>
                <label class="label">Email<input type="email" name="email" required class="input" value="{{ auth()->user()?->email }}"></label>
                <label class="label sm:col-span-2">Phone<input name="phone" class="input" value="{{ auth()->user()?->phone }}"></label>
                <label class="label sm:col-span-2">Machine and finance wanted<textarea name="message" rows="4" required class="input" placeholder="Machine, approximate price, deposit and preferred term"></textarea></label>
            </div>
            <p class="mt-3 text-xs text-slate-500">We use these details only to respond to you. See our <a class="underline" href="{{ route('page', 'privacy') }}">privacy policy</a>.</p>
            <button class="btn btn-primary mt-4">{!! icon('send', 'h-4 w-4') !!} Send enquiry</button>
        </form>
    </div>
</section>

@if ($faqs->isNotEmpty())
<section class="section">
    <div class="wrap max-w-3xl">
        <h2 class="section-title text-center">Financing questions</h2>
        @include('partials.faqs', ['faqs' => $faqs])
    </div>
</section>
@endif

<script>
(function () {
    var $ = function (id) { return document.getElementById(id); };
    var fmt = function (n) { return 'R' + Math.round(n).toLocaleString('en-ZA').replace(/,/g, ' '); };
    function calc() {
        var price = +$('fc-price').value || 0, dep = (+$('fc-dep').value || 0) / 100, n = Math.max(1, +$('fc-term').value || 1),
            r = (+$('fc-rate').value || 0) / 100 / 12, bal = (+$('fc-bal').value || 0) / 100;
        var financed = price * (1 - dep), balloon = price * bal, pmt;
        if (r === 0) { pmt = (financed - balloon) / n; }
        else { pmt = (financed - balloon / Math.pow(1 + r, n)) * r / (1 - Math.pow(1 + r, -n)); }
        pmt = Math.max(0, pmt);
        $('fc-out').textContent = fmt(pmt);
        $('fc-sub').textContent = 'Deposit ' + fmt(price * dep) + ' · financed ' + fmt(financed) + (balloon ? ' · balloon ' + fmt(balloon) : '') + ' · total of instalments ' + fmt(pmt * n + balloon);
    }
    ['fc-price', 'fc-dep', 'fc-term', 'fc-rate', 'fc-bal'].forEach(function (id) { $(id).addEventListener('input', calc); });
    calc();
})();
</script>
@endsection
