@extends('layouts.app')
@section('title', 'Payment Failed')
@section('content')
<section class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 text-center">
            <div style="width:80px;height:80px;background:#fce4ec;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:2.2rem;margin:0 auto 24px;">❌</div>
            <h3 class="fw-800" style="color:var(--kkt-dark);">Payment Not Completed</h3>

            @if(!empty($order))
                <p class="text-muted mb-2">Order <strong>#{{ $order->order_number }}</strong> is saved, but the payment was not completed.</p>
            @else
                <p class="text-muted mb-2">Your payment could not be completed.</p>
            @endif

            <p class="text-muted" style="font-size:.9rem;">
                If any amount was deducted from your account, it is either confirmed automatically
                or refunded by your bank within 5-7 working days. No need to pay again for the same order.
            </p>

            <div class="d-flex flex-wrap gap-3 justify-content-center mt-4">
                @if(!empty($order) && $order->payment_method === 'razorpay' && $order->payment_status !== 'paid' && $order->status === 'pending')
                    <a href="{{ route('checkout.retry', $order->order_number) }}" class="btn btn-primary px-4">Retry Payment</a>
                @else
                    <a href="{{ route('checkout.index') }}" class="btn btn-primary px-4">Try Again</a>
                @endif
                <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary px-4">Back to Cart</a>
            </div>

            <p class="mt-4 mb-0" style="font-size:.82rem;color:#6c757d;">
                Need help? <a href="{{ route('contact') }}">Contact us</a>
                @if(!empty($order)) and mention order number <strong>{{ $order->order_number }}</strong>@endif.
            </p>
        </div>
    </div>
</div>
</section>
@endsection
