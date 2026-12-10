@extends('layouts.app')
@section('title', 'My Account')

@push('styles')
<style>
    .utsav-stat-card {
        border-radius: 16px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        height: 100%;
    }
    .utsav-stat-card.is-espresso {
        background: linear-gradient(135deg, #2B180A 0%, #442712 100%);
        color: #FFFFFF;
        box-shadow: 0 14px 30px rgba(43, 24, 10, 0.16);
    }
    .utsav-stat-card.is-champagne {
        background: linear-gradient(135deg, #FFF9EC 0%, #F7E8C6 100%);
        border: 1px solid #E2C485;
        color: #241406;
        box-shadow: 0 10px 24px rgba(139, 94, 18, 0.08);
    }
    .utsav-stat-card.is-ivory {
        background: #FFFFFF;
        border: 1px solid #E5D7C1;
        color: #241406;
        box-shadow: 0 10px 24px rgba(43, 24, 10, 0.05);
    }
    .utsav-stat-val { font-size: 1.85rem; font-weight: 800; line-height: 1.1; letter-spacing: -0.02em; }
    .utsav-stat-lbl { font-size: 0.78rem; font-weight: 700; margin-top: 4px; opacity: 0.85; }
    .utsav-stat-ico {
        width: 48px; height: 48px; border-radius: 14px;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: 1.3rem; flex-shrink: 0;
    }
    .is-espresso .utsav-stat-ico { background: rgba(243, 217, 164, 0.16); border: 1px solid rgba(243, 217, 164, 0.3); color: #F3D9A4; }
    .is-champagne .utsav-stat-ico { background: #FFFFFF; border: 1px solid #E2C485; color: #8B5E12; }
    .is-ivory .utsav-stat-ico { background: #FFF1F2; border: 1px solid #FECDD3; color: #E11D48; }
    .utsav-order-row {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
        gap: 12px; padding: 16px 22px; border-bottom: 1px solid #F3EAE0; transition: background 0.15s ease;
    }
    .utsav-order-row:last-child { border-bottom: 0; }
    .utsav-order-row:hover { background: #FFFCF7; }
    .utsav-order-no { font-size: 0.9rem; font-weight: 800; color: #241406; }
    .utsav-order-meta { font-size: 0.77rem; color: #7A6348; margin-top: 2px; }
    .utsav-order-amt { font-size: 0.96rem; font-weight: 800; color: #8B5E12; }
    @media (max-width: 767.98px) { .utsav-order-row { padding: 14px 16px; } }
</style>
@endpush

@section('content')
@php
    $fmtPrice = fn($v) => fmod((float) $v, 1) == 0.0 ? number_format((float) $v, 0) : number_format((float) $v, 2);
@endphp

<div class="utsav-acc-page">
    <div class="container">
        <nav aria-label="breadcrumb" class="utsav-acc-crumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <span class="utsav-acc-crumb-cur">My Account</span>
        </nav>

        <div class="row g-4">
            @include('customer._sidebar')

            <div class="col-lg-9">
                {{-- Stats --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="utsav-stat-card is-espresso">
                            <div>
                                <div class="utsav-stat-val">{{ $totalOrders }}</div>
                                <div class="utsav-stat-lbl" style="color:#F3D9A4;">Total Orders</div>
                            </div>
                            <span class="utsav-stat-ico"><i class="bi bi-bag-check-fill"></i></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="utsav-stat-card is-champagne">
                            <div>
                                <div class="utsav-stat-val">₹&#8201;{{ $fmtPrice($totalSpent) }}</div>
                                <div class="utsav-stat-lbl" style="color:#7D5211;">Total Spent</div>
                            </div>
                            <span class="utsav-stat-ico"><i class="bi bi-gem"></i></span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="utsav-stat-card is-ivory">
                            <div>
                                <div class="utsav-stat-val">{{ $wishlistCount }}</div>
                                <div class="utsav-stat-lbl" style="color:#7A6348;">Wishlist Items</div>
                            </div>
                            <span class="utsav-stat-ico"><i class="bi bi-heart-fill"></i></span>
                        </div>
                    </div>
                </div>

                {{-- Recent Orders --}}
                <div class="utsav-acc-card">
                    <div class="utsav-acc-card-head">
                        <h6><i class="bi bi-clock-history" style="color:#8B5E12;"></i> Recent Orders</h6>
                        <a href="{{ route('account.orders') }}" class="utsav-acc-btn-outline">View All <i class="bi bi-arrow-right ms-1"></i></a>
                    </div>
                    @forelse($recentOrders as $order)
                    @php $itemCount = $order->items->count(); @endphp
                    <div class="utsav-order-row">
                        <div>
                            <div class="utsav-order-no">#{{ $order->order_number }}</div>
                            <div class="utsav-order-meta">{{ $order->created_at->format('d M Y') }} &middot; {{ $itemCount }} {{ Str::plural('item', $itemCount) }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-3 ms-auto">
                            <div class="text-end">
                                <div class="utsav-order-amt">₹&#8201;{{ $fmtPrice($order->total) }}</div>
                                <div class="mt-1">{!! $order->status_badge !!}</div>
                            </div>
                            <a href="{{ route('account.orders.show', $order) }}" class="utsav-acc-btn-outline">
                                View <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                    @empty
                    <div class="p-5 text-center" style="color:#7A6348;">
                        <i class="bi bi-bag" style="font-size:2rem;color:#C9B596;"></i>
                        <div class="mt-2 fw-600">No orders yet.</div>
                        <a href="{{ route('shop') }}" class="utsav-acc-btn mt-3">Start Shopping</a>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
