<script>
// Any image that fails to load is swapped: its own fallback, then the optional remote one, then the local placeholder.
(function () {
    var remote = @json(setting('fallback_image_url'));
    var local = @json(asset('images/placeholder.svg'));
    document.addEventListener('error', function (e) {
        var img = e.target;
        if (!img || img.tagName !== 'IMG') return;
        var chain = [img.getAttribute('data-fallback'), img.getAttribute('data-fallback') ? null : remote, local].filter(Boolean);
        var step = Number(img.getAttribute('data-step') || 0);
        if (step >= chain.length) return;
        img.setAttribute('data-step', step + 1);
        img.classList.remove('is-loading');
        img.src = chain[step];
    }, true);
})();
</script>
