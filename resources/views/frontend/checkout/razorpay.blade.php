@extends('layouts.app')
@section('title', 'Complete Payment')

@push('styles')
<style>
    .utsav-rzp-page {
        background: linear-gradient(180deg, #FDFBF7 0%, #FAF5EC 100%);
        min-height: 75vh;
        display: flex;
        align-items: center;
        padding: 44px 16px 64px;
        font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .utsav-rzp-card {
        max-width: 470px;
        width: 100%;
        margin: 0 auto;
        background: #FFFFFF;
        border: 1px solid #E5D7C1;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 24px 55px rgba(43, 24, 10, 0.09);
    }
    .utsav-rzp-head {
        background: linear-gradient(135deg, #2B180A 0%, #3F2410 100%);
        color: #F8E6C1;
        padding: 15px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .utsav-rzp-head-title {
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
    }
    .utsav-rzp-secure-pill {
        background: rgba(243, 217, 164, 0.16);
        color: #F3D9A4;
        border: 1px solid rgba(243, 217, 164, 0.34);
        font-size: 0.68rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }
    .utsav-rzp-body {
        padding: 30px 26px 26px;
        text-align: center;
    }
    .utsav-rzp-emblem {
        width: 66px;
        height: 66px;
        margin: 0 auto 16px;
        border-radius: 50%;
        background: linear-gradient(135deg, #FFF7E6 0%, #F6E5C0 100%);
        border: 1.5px solid #E3C78A;
        color: #8B5E12;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.65rem;
        box-shadow: 0 8px 20px rgba(139, 94, 18, 0.14);
    }
    .utsav-rzp-title {
        font-size: 1.35rem;
        font-weight: 800;
        color: #241406;
        letter-spacing: -0.02em;
        margin: 0 0 6px;
    }
    .utsav-rzp-sub {
        font-size: 0.84rem;
        color: #7A6348;
        margin: 0 0 20px;
    }
    .utsav-rzp-amount-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        background: linear-gradient(135deg, #FFFBF3 0%, #FAF0DB 100%);
        border: 1px solid #E6D2AD;
        border-radius: 12px;
        padding: 13px 16px;
        margin-bottom: 20px;
        text-align: left;
    }
    .utsav-rzp-order-lbl {
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: #8A7256;
    }
    .utsav-rzp-order-no {
        font-size: 0.86rem;
        font-weight: 800;
        color: #241406;
        margin-top: 2px;
    }
    .utsav-rzp-amt {
        font-size: 1.32rem;
        font-weight: 800;
        color: #8B5E12;
        white-space: nowrap;
    }
    .utsav-rzp-btn {
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 14px 20px;
        background: linear-gradient(135deg, #9E6E24 0%, #784D0C 100%);
        color: #FFFFFF;
        font-size: 0.95rem;
        font-weight: 800;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 10px 24px rgba(139, 94, 18, 0.28);
        transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .utsav-rzp-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(139, 94, 18, 0.34);
        color: #FFFFFF;
    }
    .utsav-rzp-btn:disabled { opacity: 0.75; transform: none; }
    .utsav-rzp-notice {
        margin-top: 16px;
        padding: 11px 14px;
        border-radius: 10px;
        background: #FFF5F5;
        border: 1px solid rgba(220, 38, 38, 0.24);
        color: #991B1B;
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.45;
        display: none;
    }
    .utsav-rzp-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin-top: 14px;
        font-size: 0.78rem;
        font-weight: 700;
        color: #7A6348;
        text-decoration: none;
    }
    .utsav-rzp-back:hover { color: #241406; }
</style>
@endpush

@section('content')
@php
    $fmtPrice    = fn($v) => fmod((float) $v, 1) == 0.0 ? number_format((float) $v, 0) : number_format((float) $v, 2);
    $rzpSiteName = setting('site_name', 'UTSAV');
    $rzpDesc     = 'Order #' . $order->order_number;
    $rzpName     = $order->user->name ?? $order->shipping_name ?? '';
    $rzpEmail    = $order->user->email ?? '';
    $rzpPhone    = $order->user->phone ?? $order->shipping_phone ?? '';
@endphp

<div class="utsav-rzp-page">
    <div class="utsav-rzp-card">
        <div class="utsav-rzp-head">
            <h6 class="utsav-rzp-head-title"><i class="bi bi-shield-lock-fill"></i> Secure Payment</h6>
            <span class="utsav-rzp-secure-pill">Razorpay Verified</span>
        </div>
        <div class="utsav-rzp-body">
            <div class="utsav-rzp-emblem">
                <i class="bi bi-credit-card-2-front-fill"></i>
            </div>
            <h1 class="utsav-rzp-title">Complete Your Payment</h1>
            <p class="utsav-rzp-sub">Your jewellery order is reserved. Pay safely via UPI, Cards, or Net Banking.</p>

            <div class="utsav-rzp-amount-box">
                <div>
                    <div class="utsav-rzp-order-lbl">Order Reference</div>
                    <div class="utsav-rzp-order-no">#{{ $order->order_number }}</div>
                </div>
                <div class="utsav-rzp-amt">₹&#8201;{{ $fmtPrice($order->total) }}</div>
            </div>

            <button id="rzp-button" class="utsav-rzp-btn">
                <i class="bi bi-lock-fill"></i> Pay ₹&#8201;{{ $fmtPrice($order->total) }} Now <i class="bi bi-arrow-right ms-1"></i>
            </button>

            <div id="rzp-notice" class="utsav-rzp-notice"></div>

            <a href="{{ route('cart.index') }}" class="utsav-rzp-back">
                <i class="bi bi-arrow-left"></i> Return to Shopping Bag
            </a>
        </div>
    </div>
</div>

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

        theme: { color: '#8B5E12' },

        modal: {
            ondismiss: function () {
                if (!paid) {
                    showNotice('Payment not completed. Click "Pay Now" to try again — your order is safely saved.');
                }
            }
        },

        handler: function (response) {
            paid = true;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Confirming payment...';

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
