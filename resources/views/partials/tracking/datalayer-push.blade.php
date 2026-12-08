{{--
    Pushes ONE tracking payload (from App\Services\TrackingService) into the GTM dataLayer.

    Usage:
      @include('partials.tracking.datalayer-push', [
          'payload'     => $payload,          // required, null/empty = renders nothing
          'onceKey'     => 'ic_abc123',       // optional: browser-side "only once" guard
          'onceStorage' => 'session',         // 'session' (default) or 'local'
          'clearPrefix' => 'ic_',             // optional: remove old guards with this prefix
      ])
--}}
@if (!empty($payload))
<script>
(function () {
    var key   = @json($onceKey ?? null);
    var store = @json(($onceStorage ?? 'session') === 'local' ? 'localStorage' : 'sessionStorage');
    var clear = @json($clearPrefix ?? null);

    try {
        if (clear) {
            Object.keys(window.sessionStorage).forEach(function (k) {
                if (k.indexOf(clear) === 0) { window.sessionStorage.removeItem(k); }
            });
        }
        if (key) {
            if (window[store].getItem(key)) { return; }   // already tracked in this browser
            window[store].setItem(key, '1');
        }
    } catch (e) { /* storage blocked: still push once */ }

    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ ecommerce: null });           // clear previous ecommerce object
    window.dataLayer.push(@json($payload));
})();
</script>
@endif
