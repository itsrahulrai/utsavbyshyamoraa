@extends('layouts.app')
@section('title', 'My Orders')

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
            <span class="utsav-acc-crumb-cur">My Orders</span>
        </nav>

        <div class="row g-4">
            @include('customer._sidebar')

            <div class="col-lg-9">
                <div class="utsav-acc-card mb-4">
                    <div class="utsav-acc-card-head">
                        <h6><i class="bi bi-box-seam" style="color:#8B5E12;"></i> My Orders ({{ $orders->total() }})</h6>
                        <a href="{{ route('shop') }}" class="utsav-acc-btn-outline"><i class="bi bi-bag-plus"></i> Shop More</a>
                    </div>
                </div>

                @forelse($orders as $order)
                @php $itemCount = $order->items->count(); @endphp
                <div class="utsav-acc-card mb-3">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 pb-3" style="border-bottom:1px solid #F3EAE0;">
                            <div>
                                <div style="font-size:0.96rem;font-weight:800;color:#241406;">#{{ $order->order_number }}</div>
                                <div style="font-size:0.78rem;color:#7A6348;margin-top:2px;">
                                    {{ $order->created_at->format('d M Y, h:i A') }} &middot; {{ $itemCount }} {{ Str::plural('item', $itemCount) }}
                                </div>
                            </div>
                            <div class="d-flex gap-2 align-items-center flex-wrap">
                                <span class="d-inline-flex align-items-center gap-1" style="font-size:0.72rem;color:#7A6348;font-weight:700;">
                                    Order: {!! $order->status_badge !!}
                                </span>
                                @php
                                    $payStyle = $order->payment_status === 'paid'
                                        ? 'background:#DCFCE7;color:#166534;border:1px solid #BBF7D0;'
                                        : 'background:#FFE4E6;color:#9F1239;border:1px solid #FECDD3;';
                                    $payLabel = $order->payment_status === 'pending' ? 'Unpaid' : ucfirst($order->payment_status);
                                @endphp
                                <span style="display:inline-flex;align-items:center;gap:4px;border-radius:999px;padding:4px 10px;font-size:0.72rem;font-weight:700;line-height:1.1;{{ $payStyle }}">
                                    Payment: {{ $payLabel }}
                                </span>
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-2 mt-3">
                            @foreach($order->items->take(3) as $item)
                            <div class="d-flex align-items-center gap-3 p-2 rounded-3" style="background:#FFFCF7;border:1px solid #F0E6D6;">
                                <img src="{{ $item->image_url }}" alt="{{ $item->product_name }}" style="width:52px;height:52px;object-fit:cover;border-radius:9px;border:1px solid #E5D7C1;flex-shrink:0;">
                                <div class="flex-grow-1 min-width-0">
                                    <div style="font-size:0.86rem;font-weight:700;color:#241406;line-height:1.35;">{{ $item->product_name }}</div>
                                    <div style="font-size:0.74rem;color:#7A6348;margin-top:2px;">
                                        @if($item->variant_label){{ $item->variant_label }} &middot; @endif
                                        Qty: {{ $item->quantity }} &times; ₹&#8201;{{ $fmtPrice($item->total / max(1, $item->quantity)) }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @if($order->items->count() > 3)
                            <div style="font-size:0.76rem;font-weight:700;color:#8B5E12;padding-left:4px;">
                                +{{ $order->items->count() - 3 }} more {{ Str::plural('item', $order->items->count() - 3) }} in this order
                            </div>
                            @endif
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3 pt-3" style="border-top:1px dashed #EFE5D5;">
                            <div>
                                <span style="font-size:0.72rem;font-weight:700;color:#8A7256;text-transform:uppercase;letter-spacing:0.05em;">Order Total</span>
                                <div style="font-size:1.1rem;font-weight:800;color:#8B5E12;">₹&#8201;{{ $fmtPrice($order->total) }}</div>
                            </div>
                            <div class="d-flex gap-2 align-items-center">
                                @if($order->canBeCancelled())
                                <form method="POST" action="{{ route('account.orders.cancel', $order) }}" onsubmit="return confirm('Cancel this order?')">
                                    @csrf
                                    <button class="btn btn-sm" style="border-radius:10px;font-size:0.78rem;font-weight:700;background:#FFF1F2;border:1px solid #FECDD3;color:#BE123C;padding:7px 13px;">
                                        Cancel Order
                                    </button>
                                </form>
                                @endif
                                <a href="{{ route('account.orders.show', $order) }}" class="utsav-acc-btn-outline">
                                    View Details <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="utsav-acc-card p-5 text-center">
                    <i class="bi bi-bag-x" style="font-size:2.6rem;color:#C9B596;display:block;"></i>
                    <h6 class="mt-3 fw-800" style="color:#241406;">No orders placed yet</h6>
                    <p style="font-size:0.84rem;color:#7A6348;">Explore our handcrafted festive jewellery collection.</p>
                    <a href="{{ route('shop') }}" class="utsav-acc-btn mt-1">Start Shopping <i class="bi bi-arrow-right"></i></a>
                </div>
                @endforelse

                <div class="mt-3">{{ $orders->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
