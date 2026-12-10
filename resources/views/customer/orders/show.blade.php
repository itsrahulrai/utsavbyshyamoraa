@extends('layouts.app')
@section('title', 'Order #' . $order->order_number)

@section('content')
@php
    $fmtPrice = fn($v) => fmod((float) $v, 1) == 0.0 ? number_format((float) $v, 0) : number_format((float) $v, 2);
@endphp

<div class="utsav-acc-page">
    <div class="container">
        <nav aria-label="breadcrumb" class="utsav-acc-crumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <a href="{{ route('account.orders') }}">My Orders</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <span class="utsav-acc-crumb-cur">#{{ $order->order_number }}</span>
        </nav>

        <div class="row g-4">
            @include('customer._sidebar')

            <div class="col-lg-9">
                <div class="utsav-acc-card mb-4">
                    <div class="utsav-acc-card-head">
                        <div>
                            <h6><i class="bi bi-receipt" style="color:#8B5E12;"></i> Order #{{ $order->order_number }}</h6>
                            <div style="font-size:0.78rem;color:#7A6348;margin-top:2px;">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</div>
                        </div>
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            @if($order->payment_status !== 'paid' && $order->payment_method === 'razorpay' && $order->status !== 'cancelled')
                                <a href="{{ route('checkout.retry', $order->order_number) }}" class="utsav-acc-btn" style="padding:7px 14px;font-size:0.78rem;">
                                    <i class="bi bi-credit-card"></i> Complete Payment
                                </a>
                            @elseif($order->payment_status === 'paid')
                                <a href="{{ route('account.orders.invoice', $order) }}" class="utsav-acc-btn" style="padding:7px 14px;font-size:0.78rem;">
                                    <i class="bi bi-download"></i> Download Invoice
                                </a>
                            @endif
                            <a href="{{ route('account.orders') }}" class="utsav-acc-btn-outline">
                                <i class="bi bi-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="utsav-acc-card">
                            <div class="utsav-acc-card-head">
                                <h6><i class="bi bi-gem" style="color:#8B5E12;"></i> Ordered Items ({{ $order->items->sum('quantity') }})</h6>
                            </div>
                            <div class="p-4">
                                @foreach($order->items as $item)
                                <div class="d-flex gap-3 align-items-center mb-3 pb-3" style="border-bottom:1px dashed #EFE5D5;">
                                    <img src="{{ $item->image_url }}" alt="" style="width:62px;height:62px;object-fit:cover;border-radius:11px;border:1px solid #E5D7C1;">
                                    <div class="flex-grow-1">
                                        <a href="{{ route('product.show', $item->product?->slug ?? '#') }}" class="text-decoration-none" style="font-size:0.93rem;font-weight:800;color:#241406;">{{ $item->product_name }}</a>
                                        @if($item->variant_label)<div style="font-size:0.78rem;font-weight:600;color:#6E5338;margin-top:2px;">{{ $item->variant_label }}</div>@endif
                                        <div style="font-size:0.8rem;font-weight:600;color:#4A3520;margin-top:3px;">Qty: {{ $item->quantity }} &times; ₹&#8201;{{ $fmtPrice($item->total / max(1, $item->quantity)) }}</div>
                                    </div>
                                    <div style="font-weight:800;color:#241406;font-size:1.02rem;white-space:nowrap;">₹&#8201;{{ $fmtPrice($item->total) }}</div>
                                </div>
                                @endforeach

                                <div class="ms-auto mt-3" style="max-width:300px;background:#FFFCF7;border:1px solid #EFE4D2;border-radius:12px;padding:14px 16px;font-size:0.89rem;">
                                    <div class="d-flex justify-content-between py-1" style="color:#2B180A;font-weight:600;">
                                        <span>Subtotal</span>
                                        <strong style="color:#241406;">₹&#8201;{{ $fmtPrice($order->subtotal) }}</strong>
                                    </div>
                                    @if($order->discount_amount > 0)
                                    <div class="d-flex justify-content-between py-1" style="color:#146C43;font-weight:600;">
                                        <span>Discount</span>
                                        <strong>-₹&#8201;{{ $fmtPrice($order->discount_amount) }}</strong>
                                    </div>
                                    @endif
                                    <div class="d-flex justify-content-between py-1" style="color:#2B180A;font-weight:600;">
                                        <span>Shipping</span>
                                        <strong style="color:#146C43;">{{ $order->shipping_charge > 0 ? '₹ ' . $fmtPrice($order->shipping_charge) : 'Free' }}</strong>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center pt-2 mt-2" style="border-top:1.5px solid #E5D7C1;font-size:1.05rem;">
                                        <strong style="color:#241406;">{{ $order->payment_status === 'paid' ? 'Total Paid' : 'Order Total' }}</strong>
                                        <strong style="color:#8B5E12;">₹&#8201;{{ $fmtPrice($order->total) }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="utsav-acc-card mb-3">
                            <div class="utsav-acc-card-head">
                                <h6><i class="bi bi-geo-alt" style="color:#8B5E12;"></i> Shipping Address</h6>
                            </div>
                            <div class="p-4" style="font-size:0.87rem;line-height:1.75;color:#2B180A;font-weight:500;">
                                <strong style="color:#241406;font-size:0.94rem;font-weight:800;">{{ $order->shipping_name }}</strong><br>
                                {{ $order->shipping_address_line1 }}<br>
                                @if($order->shipping_address_line2){{ $order->shipping_address_line2 }}<br>@endif
                                {{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_pincode }}<br>
                                <span style="color:#4A3520;font-weight:700;display:inline-block;margin-top:4px;"><i class="bi bi-telephone me-1"></i>{{ $order->shipping_phone }}</span>
                            </div>
                        </div>

                        <div class="utsav-acc-card">
                            <div class="utsav-acc-card-head">
                                <h6><i class="bi bi-shield-check" style="color:#8B5E12;"></i> Order Status</h6>
                            </div>
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span style="font-size:0.84rem;color:#2B180A;font-weight:700;">Fulfillment</span>
                                    {!! $order->status_badge !!}
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span style="font-size:0.84rem;color:#2B180A;font-weight:700;">Payment</span>
                                    @php
                                        $payStyle = $order->payment_status === 'paid'
                                            ? 'background:#DCFCE7;color:#166534;border:1px solid #BBF7D0;'
                                            : 'background:#FFE4E6;color:#9F1239;border:1px solid #FECDD3;';
                                        $payLabel = $order->payment_status === 'pending' ? 'Unpaid' : ucfirst($order->payment_status);
                                    @endphp
                                    <span style="display:inline-flex;align-items:center;border-radius:999px;padding:4px 10px;font-size:0.72rem;font-weight:700;line-height:1.1;{{ $payStyle }}">{{ $payLabel }}</span>
                                </div>
                                @if($order->payment_status === 'paid')
                                    <div class="mt-3 pt-3" style="border-top:1px dashed #EFE5D5;">
                                        <a href="{{ route('account.orders.invoice', $order) }}" class="utsav-acc-btn-outline w-100 justify-content-center">
                                            <i class="bi bi-download"></i> Download Tax Invoice
                                        </a>
                                    </div>
                                @elseif($order->payment_method === 'razorpay' && $order->status !== 'cancelled')
                                    <div class="mt-3 pt-3" style="border-top:1px dashed #EFE5D5;">
                                        <a href="{{ route('checkout.retry', $order->order_number) }}" class="utsav-acc-btn w-100">
                                            <i class="bi bi-lock-fill"></i> Pay ₹&#8201;{{ $fmtPrice($order->total) }} Now
                                        </a>
                                    </div>
                                @endif
                                @if($order->tracking_number)
                                <div class="d-flex justify-content-between align-items-center pt-2 mt-2" style="border-top:1px dashed #EFE5D5;">
                                    <span style="font-size:0.82rem;color:#7A6348;font-weight:600;">Tracking</span>
                                    <span style="font-size:0.82rem;font-weight:800;color:#241406;">{{ $order->tracking_number }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
