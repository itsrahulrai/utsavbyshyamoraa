@extends('layouts.app')
@section('title', 'Complete Payment')
@section('content')
<div class="py-5 text-center">
    <div class="container">
        <div class="d-inline-block p-5 bg-white rounded-4 border" style="max-width:480px;width:100%;">
            <div style="width:64px;height:64px;background:var(--kkt-light);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.8rem;margin:0 auto 20px;">💳</div>
            <h5 class="fw-700 mb-2">Complete Your Payment</h5>
            <p class="text-muted mb-4" style="font-size:.88rem;">Order #{{ $order->order_number }} — ₹{{ number_format($order->total, 2) }}</p>
            <button id="rzp-button" class="btn btn-primary btn-lg px-5 fw-700">
                Pay ₹{{ number_format($order->total, 2) }}
            </button>
            <div id="rzp-notice" class="mt-3 text-danger" style="font-size:.85rem;display:none;"></div>
            <div class="mt-3" style="font-size:.76rem;color:#6c757d;"><i class="bi bi-lock-fill me-1"></i>Secured by Razorpay</div>
        </div>
    </div>
</div>
@php
    $rzpSiteName = setting('site_name', 'UTSAV');
    $rzpDesc     = 'Order #' . $order->order_number;
    $rzpName     = $order->user->name ?? '';
    $rzpEmail    = $order->user->email ?? '';
    $rzpPhone    = $order->user->phone ?? '';
@endphp
@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    var csrf      = @json(csrf_token());
    var cbUrl     = @json(route('checkout.razorpay.callback'));
    var failedUrl = @json(route('checkout.razorpay.failed'));
    var orderNo   = @json($order->order_number);
    var rpOrderId = @json($rpData['razorpay_order_id']);
    var btn       = document.getElementById('rzp-button');
    var notice    = document.getElementById('rzp-notice');
    var paid      = false;

    function showNotice(msg) { notice.textContent = msg; notice.style.display = 'block'; }

    // values are JSON-encoded so names like  D'Souza  are safe inside JavaScript (old code broke on them)
    var options = {
        key:         @json($rpData['key_id']),
        amount:      @json($rpData['amount']),
        currency:    @json($rpData['currency']),
        name:        @json($rzpSiteName),
        description: @json($rzpDesc),
        order_id:    rpOrderId,

        prefill: {
            name:    @json($rzpName),
            email:   @json($rzpEmail),
            contact: @json($rzpPhone)
        },

        theme: { color: '#2E6F40' },

        modal: {
            ondismiss: function () {
                if (!paid) {
                    showNotice('Payment not completed. Click "Pay" to try again. Your order is saved.');
                }
            }
        },

        handler: function (response) {
            paid = true;
            btn.disabled = true;
            btn.textContent = 'Confirming payment...';

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = cbUrl;

            var fields = {
                _token: csrf,
                razorpay_payment_id: response.razorpay_payment_id,
                razorpay_order_id:   response.razorpay_order_id,
                razorpay_signature:  response.razorpay_signature
            };

            for (var k in fields) {
                var input = document.createElement('input');
                input.type = 'hidden';
                input.name = k;
                input.value = fields[k];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        }
    };

    if (typeof Razorpay === 'undefined') {
        // checkout.js blocked / no internet
        showNotice('Payment window could not load. Please check your internet connection and reload this page.');
        return;
    }

    var rzp = new Razorpay(options);

    // send the REAL failure reason (bank declined, UPI timeout, etc.) to our server log
    rzp.on('payment.failed', function (resp) {
        try {
            var err = (resp && resp.error) || {};
            var body = new URLSearchParams({
                _token: csrf,
                order_number: orderNo,
                rp_order_id: (err.metadata && err.metadata.order_id) || rpOrderId,
                payment_id: (err.metadata && err.metadata.payment_id) || '',
                code: err.code || '',
                description: err.description || '',
                source: err.source || '',
                step: err.step || '',
                reason: err.reason || ''
            });
            fetch(failedUrl, { method: 'POST', body: body, credentials: 'same-origin', keepalive: true });
        } catch (e) { /* ignore */ }
    });

    btn.onclick = function (e) { e.preventDefault(); notice.style.display = 'none'; rzp.open(); };
    window.addEventListener('load', function () { rzp.open(); });
})();
</script>
@endpush
@endsection