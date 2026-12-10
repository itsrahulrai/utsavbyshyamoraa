@extends('layouts.app')
@section('title', 'Secure Checkout')

@push('styles')
<style>
    .utsav-checkout-page {
        background: linear-gradient(180deg, #FDFBF7 0%, #FAF5EC 100%);
        min-height: 75vh;
        padding-bottom: 64px;
        font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .utsav-checkout-crumb {
        background: #FAF5EC;
        border-bottom: 1px solid #EAE0D0;
        padding: 13px 0;
    }
    .utsav-checkout-crumb-pill {
        display: inline-flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        background: #FFFFFF;
        border: 1px solid #E8DCC8;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 0.78rem;
        box-shadow: 0 3px 10px rgba(43, 24, 10, 0.035);
    }
    .utsav-checkout-crumb-pill a {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        color: #7A6348;
        text-decoration: none;
        font-weight: 600;
        transition: color 0.15s ease;
    }
    .utsav-checkout-crumb-pill a:hover { color: #2B180A; }
    .utsav-checkout-crumb-sep {
        color: #C9B596;
        font-size: 0.68rem;
    }
    .utsav-checkout-crumb-cur {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 2px 10px;
        border-radius: 999px;
        background: linear-gradient(135deg, #FFF7E6, #F7E8C6);
        color: #7D5211;
        font-weight: 800;
        font-size: 0.74rem;
    }

    .utsav-checkout-head {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 26px 0 22px;
    }
    .utsav-checkout-title {
        font-size: 1.65rem;
        font-weight: 800;
        color: #241406;
        letter-spacing: -0.02em;
        margin: 0 0 4px;
    }
    .utsav-checkout-sub {
        font-size: 0.85rem;
        color: #7A6348;
        margin: 0;
    }
    .utsav-checkout-steps {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #FFFFFF;
        border: 1px solid #E6D8C3;
        border-radius: 14px;
        padding: 6px 8px;
        box-shadow: 0 8px 22px rgba(43, 24, 10, 0.05);
    }
    .utsav-step-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #9A8873;
        text-decoration: none;
        white-space: nowrap;
        transition: all 0.2s ease;
    }
    .utsav-step-pill .step-num {
        width: 21px;
        height: 21px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        font-weight: 800;
        background: #F4EDE2;
        color: #7A6348;
        flex-shrink: 0;
    }
    .utsav-step-pill.is-done {
        color: #146C43;
        background: #F0FAF4;
    }
    .utsav-step-pill.is-done:hover {
        background: #E2F5EA;
        color: #0F5132;
    }
    .utsav-step-pill.is-done .step-num {
        background: #16794C;
        color: #FFFFFF;
    }
    .utsav-step-pill.is-active {
        color: #241406;
        background: linear-gradient(135deg, #FFF8EA 0%, #F7E8C6 100%);
        border: 1px solid #DEC082;
        box-shadow: 0 3px 10px rgba(158, 110, 36, 0.12);
    }
    .utsav-step-pill.is-active .step-num {
        background: linear-gradient(135deg, #B8860B, #8B5E12);
        color: #FFFFFF;
        box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.16);
    }
    .utsav-step-line {
        width: 18px;
        height: 2px;
        border-radius: 2px;
        background: #E5D7C1;
        flex-shrink: 0;
    }
    .utsav-step-line.is-done {
        background: linear-gradient(90deg, #16794C, #B8860B);
    }

    .utsav-co-card {
        background: #FFFFFF;
        border: 1px solid #E8DCC8;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 10px 28px rgba(43, 24, 10, 0.045);
        margin-bottom: 20px;
    }
    .utsav-co-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
        padding-bottom: 14px;
        border-bottom: 1px solid #F2EAE0;
    }
    .utsav-co-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1rem;
        font-weight: 800;
        color: #241406;
        margin: 0;
    }
    .utsav-co-num {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: linear-gradient(135deg, #FFF7E6, #F6E5C0);
        border: 1px solid #E3C78A;
        color: #8B5E12;
        font-size: 0.75rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .utsav-co-label {
        font-size: 0.78rem;
        font-weight: 700;
        color: #4A3520;
        margin-bottom: 6px;
    }
    .utsav-co-input {
        border: 1px solid #E0D2BD !important;
        border-radius: 10px !important;
        padding: 10px 13px !important;
        font-size: 0.88rem !important;
        color: #241406 !important;
        background: #FFFEFC !important;
        transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
    }
    .utsav-co-input:focus {
        border-color: #B8860B !important;
        box-shadow: 0 0 0 3px rgba(184, 134, 11, 0.14) !important;
        background: #FFFFFF !important;
    }

    .utsav-addr-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(230px, 1fr));
        gap: 12px;
    }
    .utsav-addr-card {
        border: 1.5px solid #E8DCC8;
        border-radius: 12px;
        padding: 14px;
        cursor: pointer;
        background: #FFFEFC;
        transition: all 0.2s ease;
        position: relative;
    }
    .utsav-addr-card:hover {
        border-color: #C8963E;
        background: #FFFBF2;
    }
    .utsav-addr-card.is-selected {
        border-color: #9E6E24;
        background: linear-gradient(135deg, #FFFDF7, #FAF0DB);
        box-shadow: 0 6px 18px rgba(158, 110, 36, 0.12);
    }
    .utsav-addr-type {
        display: inline-block;
        padding: 2px 9px;
        border-radius: 999px;
        background: #F4EAD6;
        color: #7D5211;
        font-size: 0.68rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .utsav-pay-option {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px;
        border: 1.5px solid #9E6E24;
        border-radius: 12px;
        background: linear-gradient(135deg, #FFFDF9 0%, #FAF2E1 100%);
        cursor: pointer;
    }
    .utsav-pay-option input[type="radio"] {
        accent-color: #8B5E12;
        width: 18px;
        height: 18px;
        flex-shrink: 0;
    }
    .utsav-pay-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 6px;
    }
    .utsav-pay-pill {
        font-size: 0.68rem;
        font-weight: 700;
        color: #5C4328;
        background: #FFFFFF;
        border: 1px solid #E5D6BD;
        border-radius: 6px;
        padding: 2px 8px;
    }

    .utsav-co-summary {
        background: #FFFFFF;
        border: 1px solid #E5D7C1;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 14px 34px rgba(43, 24, 10, 0.08);
        position: sticky;
        top: 86px;
    }
    .utsav-co-summary-head {
        background: linear-gradient(135deg, #2B180A 0%, #3F2410 100%);
        color: #F8E6C1;
        padding: 15px 22px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .utsav-co-summary-head h6 {
        margin: 0;
        font-size: 0.86rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #F8E6C1;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .utsav-co-item-count {
        background: rgba(243, 217, 164, 0.18);
        color: #F3D9A4;
        border: 1px solid rgba(243, 217, 164, 0.35);
        font-size: 0.7rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }
    .utsav-co-summary-body { padding: 20px 22px 22px; }
    .utsav-co-items {
        max-height: 290px;
        overflow-y: auto;
        padding-right: 4px;
        scrollbar-width: thin;
        scrollbar-color: rgba(158, 110, 36, 0.35) transparent;
    }
    .utsav-co-items::-webkit-scrollbar {
        width: 3px;
    }
    .utsav-co-items::-webkit-scrollbar-track {
        background: transparent;
    }
    .utsav-co-items::-webkit-scrollbar-thumb {
        background: rgba(158, 110, 36, 0.35);
        border-radius: 999px;
    }
    .utsav-co-item {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 10px 11px;
        margin-bottom: 10px;
        background: #FFFCF7;
        border: 1px solid #F0E6D6;
        border-radius: 12px;
    }
    .utsav-co-item:last-child { margin-bottom: 0; }
    .utsav-co-thumb {
        position: relative;
        width: 58px;
        height: 58px;
        flex-shrink: 0;
    }
    .utsav-co-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
        border: 1px solid #E5D7C1;
    }
    .utsav-co-qty {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        border-radius: 999px;
        background: linear-gradient(135deg, #9E6E24, #784D0C);
        color: #FFFFFF;
        border: 2px solid #FFFFFF;
        font-size: 0.66rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 6px rgba(43, 24, 10, 0.2);
    }
    .utsav-co-item-name {
        font-size: 0.84rem;
        font-weight: 700;
        color: #241406;
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .utsav-co-gift-pill {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 9px 12px;
        margin-bottom: 14px;
        border-radius: 10px;
        background: linear-gradient(135deg, #ECFDF5 0%, #E6F7EF 100%);
        border: 1px dashed rgba(22, 121, 76, 0.35);
        color: #145338;
        font-size: 0.77rem;
        font-weight: 600;
    }
    .utsav-co-gift-pill i {
        color: #16794C;
        font-size: 0.95rem;
        flex-shrink: 0;
    }
    .utsav-co-line {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.9rem;
        font-weight: 600;
        color: #2B180A;
        padding: 7px 0;
        border-bottom: 1px dashed #F1E7D8;
    }
    .utsav-co-line:last-child { border-bottom: 0; }
    .utsav-co-line-label {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #3D2814;
        font-weight: 600;
    }
    .utsav-co-line-label i {
        color: #9E6E24;
        font-size: 0.85rem;
    }
    .utsav-co-free-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 999px;
        background: #E6F4ED;
        color: #146C43;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.03em;
    }
    .utsav-co-total-box {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 13px 15px;
        margin: 12px 0 16px;
        border-radius: 12px;
        background: linear-gradient(135deg, #FFFBF3 0%, #FAF0DB 100%);
        border: 1px solid #E6D2AD;
    }
    .utsav-co-total-label { font-size: 0.96rem; font-weight: 800; color: #241406; line-height: 1.2; }
    .utsav-co-total-tax { font-size: 0.69rem; font-weight: 600; color: #8A7256; margin-top: 2px; }
    .utsav-co-total-val { font-size: 1.32rem; font-weight: 800; color: #8B5E12; letter-spacing: -0.01em; }
    .utsav-co-edit-bag {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
        margin-top: 10px;
        padding: 9px 14px;
        border-radius: 10px;
        border: 1px solid #E5D7C1;
        background: #FFFCF7;
        font-size: 0.78rem;
        font-weight: 700;
        color: #5C4328;
        text-decoration: none;
        transition: all 0.18s ease;
    }
    .utsav-co-edit-bag:hover {
        background: #FAF2E1;
        border-color: #C8963E;
        color: #241406;
    }
    .utsav-co-submit-btn {
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 13px 18px;
        background: linear-gradient(135deg, #9E6E24 0%, #784D0C 100%);
        color: #FFFFFF;
        font-size: 0.94rem;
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
    .utsav-co-submit-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 14px 28px rgba(139, 94, 18, 0.34);
        color: #FFFFFF;
    }
    .utsav-co-submit-btn:disabled { opacity: 0.75; transform: none; }
    .utsav-co-trust {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-top: 16px;
        padding-top: 15px;
        border-top: 1px solid #F0E6D6;
    }
    .utsav-co-trust-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 6px;
        border-radius: 11px;
        background: #FFFCF7;
        border: 1px solid #EFE4D2;
        text-align: center;
    }
    .utsav-co-trust-ico {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }
    .utsav-co-trust-ico.is-ssl { background: #E6F4ED; color: #146C43; }
    .utsav-co-trust-ico.is-pay { background: #FFF5E0; color: #9E6E24; }
    .utsav-co-trust-ico.is-ship { background: #F5ECE0; color: #5C3A16; }
    .utsav-co-trust-lbl {
        font-size: 0.7rem;
        font-weight: 700;
        color: #2B180A;
        line-height: 1.2;
    }

    .utsav-co-mobile-bar {
        display: none;
    }
    @media (max-width: 991.98px) {
        .utsav-checkout-page { padding-bottom: 100px; }
        .utsav-checkout-head { padding: 18px 0 16px; }
        .utsav-checkout-title { font-size: 1.35rem; }
        .utsav-checkout-steps { width: 100%; justify-content: space-between; padding: 6px; gap: 4px; }
        .utsav-step-pill { padding: 5px 8px; font-size: 0.7rem; gap: 5px; }
        .utsav-step-line { width: 10px; }
        .utsav-co-card { padding: 16px 14px; border-radius: 14px; }
        .utsav-co-card-head { gap: 8px; padding-bottom: 11px; margin-bottom: 14px; }
        .utsav-co-card-title { font-size: 0.88rem; gap: 8px; white-space: nowrap; }
        .utsav-co-num { width: 25px; height: 25px; font-size: 0.7rem; flex-shrink: 0; }
        .utsav-co-summary { position: static; }
        .utsav-co-mobile-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 1030;
            background: #FFFFFF;
            border-top: 1px solid #E5D7C1;
            padding: 10px 16px;
            box-shadow: 0 -8px 24px rgba(43, 24, 10, 0.12);
        }
        .utsav-co-mobile-bar .utsav-co-submit-btn {
            width: auto;
            padding: 11px 18px;
            font-size: 0.82rem;
            border-radius: 10px;
        }
    }
</style>
@endpush

@section('content')
@php
    $fmtPrice = fn($v) => fmod((float) $v, 1) == 0.0 ? number_format((float) $v, 0) : number_format((float) $v, 2);
@endphp
<div class="utsav-checkout-page">
    <div class="utsav-checkout-crumb">
        <div class="container">
            <nav aria-label="breadcrumb" class="utsav-checkout-crumb-pill">
                <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a>
                <i class="bi bi-chevron-right utsav-checkout-crumb-sep"></i>
                <a href="{{ route('cart.index') }}">Shopping Bag</a>
                <i class="bi bi-chevron-right utsav-checkout-crumb-sep"></i>
                <span class="utsav-checkout-crumb-cur"><i class="bi bi-shield-lock-fill"></i> Checkout</span>
            </nav>
        </div>
    </div>

    <div class="container">
        <div class="utsav-checkout-head">
            <div>
                <h1 class="utsav-checkout-title">Secure Checkout</h1>
                <p class="utsav-checkout-sub">Complete your delivery &amp; payment details to place your order.</p>
            </div>
            <div class="utsav-checkout-steps">
                <a href="{{ route('cart.index') }}" class="utsav-step-pill is-done">
                    <span class="step-num"><i class="bi bi-check2"></i></span> Bag
                </a>
                <span class="utsav-step-line is-done"></span>
                <span class="utsav-step-pill is-active">
                    <span class="step-num">2</span> Delivery &amp; Pay
                </span>
                <span class="utsav-step-line"></span>
                <span class="utsav-step-pill">
                    <span class="step-num">3</span> Confirmed
                </span>
            </div>
        </div>

        <form method="POST" action="{{ route('checkout.process') }}" id="checkout-form">
            @csrf
            <div class="row g-4">
                <div class="col-lg-7">
                    {{-- Saved / Recent Addresses --}}
                    @if($addresses->count())
                    <div class="utsav-co-card">
                        <div class="utsav-co-card-head">
                            <h6 class="utsav-co-card-title">
                                <span class="utsav-co-num"><i class="bi bi-geo-alt-fill"></i></span>
                                Pick a Saved Address
                            </h6>
                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                <span class="d-none d-sm-inline" style="font-size:0.74rem;color:#8A7256;font-weight:600;white-space:nowrap;">Tap to auto-fill</span>
                                <a href="{{ route('account.addresses') }}" style="font-size:0.72rem;font-weight:700;color:#8B5E12;text-decoration:none;border:1px solid #E5D6BD;padding:3px 10px;border-radius:999px;background:#FFFBF3;white-space:nowrap;">Manage</a>
                            </div>
                        </div>
                        <div class="utsav-addr-grid">
                            @foreach($addresses as $addr)
                            <div class="utsav-addr-card" onclick="fillAddress({{ json_encode($addr) }}, this)" id="addr-{{ $addr->id }}">
                                <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                                    <strong style="font-size:0.88rem;color:#241406;">{{ $addr->name }}</strong>
                                    <span class="utsav-addr-type">{{ ucfirst($addr->type ?? 'Saved') }}</span>
                                </div>
                                @if(!empty($addr->phone))
                                <div style="font-size:0.75rem;color:#7A6348;font-weight:600;margin-bottom:3px;"><i class="bi bi-telephone me-1"></i>{{ $addr->phone }}</div>
                                @endif
                                <div style="font-size:0.8rem;color:#6B5742;line-height:1.45;">{{ $addr->full_address }}</div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    {{-- Shipping Details --}}
                    <div class="utsav-co-card">
                        <div class="utsav-co-card-head">
                            <h6 class="utsav-co-card-title">
                                <span class="utsav-co-num">01</span>
                                Delivery Information
                            </h6>
                            @guest
                                <a href="{{ route('login') }}" style="font-size:0.72rem;font-weight:700;color:#8B5E12;text-decoration:none;white-space:nowrap;"><i class="bi bi-person-check me-1"></i>Sign in</a>
                            @elseif($addresses->isEmpty())
                                <a href="{{ route('account.addresses') }}" style="font-size:0.72rem;font-weight:700;color:#8B5E12;text-decoration:none;white-space:nowrap;"><i class="bi bi-plus-circle me-1"></i>Save Address</a>
                            @else
                                <span style="font-size:0.72rem;color:#8A7256;white-space:nowrap;"><i class="bi bi-truck me-1"></i>Insured Dispatch</span>
                            @endguest
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label utsav-co-label">Full Name *</label>
                                <input type="text" name="shipping_name" id="ship_name" class="form-control utsav-co-input @error('shipping_name') is-invalid @enderror" value="{{ old('shipping_name', optional(Auth::user())->name) }}" required>
                                @error('shipping_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label utsav-co-label">Phone *</label>
                                <input type="tel" name="shipping_phone" id="ship_phone" class="form-control utsav-co-input @error('shipping_phone') is-invalid @enderror" value="{{ old('shipping_phone', optional(Auth::user())->phone) }}" required>
                                @error('shipping_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label utsav-co-label">Email Address</label>
                                <input type="email" name="shipping_email" class="form-control utsav-co-input @error('shipping_email') is-invalid @enderror" value="{{ old('shipping_email', optional(Auth::user())->email) }}" placeholder="Enter email address for order updates">
                                @error('shipping_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label utsav-co-label">Address Line 1 *</label>
                                <input type="text" name="shipping_address_line1" id="addr_line1" class="form-control utsav-co-input @error('shipping_address_line1') is-invalid @enderror" value="{{ old('shipping_address_line1') }}" placeholder="House / Flat no., Building, Street" required>
                                @error('shipping_address_line1')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label utsav-co-label">Address Line 2</label>
                                <input type="text" name="shipping_address_line2" id="addr_line2" class="form-control utsav-co-input" value="{{ old('shipping_address_line2') }}" placeholder="Apartment, Landmark, Area (Optional)">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label utsav-co-label">City *</label>
                                <input type="text" name="shipping_city" id="addr_city" class="form-control utsav-co-input @error('shipping_city') is-invalid @enderror" value="{{ old('shipping_city') }}" required>
                                @error('shipping_city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label utsav-co-label">State *</label>
                                <input type="text" name="shipping_state" id="addr_state" class="form-control utsav-co-input @error('shipping_state') is-invalid @enderror" value="{{ old('shipping_state') }}" required>
                                @error('shipping_state')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-4">
                                <label class="form-label utsav-co-label">Pincode *</label>
                                <input type="text" name="shipping_pincode" id="addr_pincode" class="form-control utsav-co-input @error('shipping_pincode') is-invalid @enderror" value="{{ old('shipping_pincode') }}" required>
                                @error('shipping_pincode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>

                    {{-- Payment Method --}}
                    <div class="utsav-co-card mb-0">
                        <div class="utsav-co-card-head">
                            <h6 class="utsav-co-card-title">
                                <span class="utsav-co-num">02</span>
                                Payment &amp; Notes
                            </h6>
                            <span style="font-size:0.72rem;font-weight:700;color:#16794C;background:#E6F4ED;padding:3px 9px;border-radius:999px;">100% Secure</span>
                        </div>
                        <label class="utsav-pay-option">
                            <input type="radio" name="payment_method" value="razorpay" checked>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span style="font-size:0.94rem;font-weight:800;color:#241406;">Online Payment (Razorpay)</span>
                                    <img src="https://razorpay.com/favicon.png" height="22" alt="Razorpay">
                                </div>
                                <div class="utsav-pay-badges">
                                    <span class="utsav-pay-pill">UPI</span>
                                    <span class="utsav-pay-pill">Credit / Debit Cards</span>
                                    <span class="utsav-pay-pill">Net Banking</span>
                                    <span class="utsav-pay-pill">Wallets</span>
                                </div>
                            </div>
                        </label>
                        <div class="mt-3 pt-1">
                            <label class="form-label utsav-co-label">Order / Gift Notes (Optional)</label>
                            <textarea name="notes" class="form-control utsav-co-input" rows="2" placeholder="Gift note or special delivery instructions..."></textarea>
                        </div>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="col-lg-5">
                    <div class="utsav-co-summary">
                        <div class="utsav-co-summary-head">
                            <h6><i class="bi bi-bag-check"></i> Order Summary</h6>
                            <span class="utsav-co-item-count">{{ $items->sum('quantity') }} {{ Str::plural('Item', $items->sum('quantity')) }}</span>
                        </div>
                        <div class="utsav-co-summary-body">
                            <div class="utsav-co-items mb-3">
                                @foreach($items as $item)
                                <div class="utsav-co-item">
                                    <div class="utsav-co-thumb">
                                        <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}">
                                        <span class="utsav-co-qty">{{ $item->quantity }}</span>
                                    </div>
                                    <div class="flex-grow-1 min-width-0">
                                        <div class="utsav-co-item-name">{{ $item->product->name }}</div>
                                        @if($item->productVariant)
                                            <div style="font-size:0.73rem;color:#8A7256;margin-top:2px;">{{ $item->productVariant->label }}</div>
                                        @endif
                                        @if($item->quantity > 1)
                                            <div style="font-size:0.71rem;color:#9A8670;margin-top:2px;">{{ $item->quantity }} &times; ₹&#8201;{{ $fmtPrice($item->line_total / max(1, $item->quantity)) }}</div>
                                        @endif
                                    </div>
                                    <div style="font-weight:800;font-size:0.92rem;color:#241406;white-space:nowrap;">₹&#8201;{{ $fmtPrice($item->line_total) }}</div>
                                </div>
                                @endforeach
                            </div>

                            @if($totals['subtotal'] >= 999)
                            <div class="utsav-co-gift-pill">
                                <i class="bi bi-gift-fill"></i>
                                <span>Complimentary Jewellery Gift unlocked (worth ₹&#8201;499)</span>
                            </div>
                            @endif

                            <div class="pt-2" style="border-top:1px solid #F0E6D6;">
                                <div class="utsav-co-line">
                                    <span class="utsav-co-line-label"><i class="bi bi-receipt"></i> Subtotal ({{ $items->sum('quantity') }} {{ Str::plural('item', $items->sum('quantity')) }})</span>
                                    <span style="font-weight:800;color:#241406;">₹&#8201;{{ $fmtPrice($totals['subtotal']) }}</span>
                                </div>
                                @if($totals['discount'] > 0)
                                <div class="utsav-co-line">
                                    <span class="utsav-co-line-label"><i class="bi bi-tag-fill text-success"></i> Festive Discount</span>
                                    <span style="font-weight:800;color:#146C43;">-₹&#8201;{{ $fmtPrice($totals['discount']) }}</span>
                                </div>
                                @endif
                                <div class="utsav-co-line">
                                    <span class="utsav-co-line-label"><i class="bi bi-truck"></i> Insured Shipping</span>
                                    <span class="utsav-co-free-badge"><i class="bi bi-check-circle-fill"></i> Free</span>
                                </div>
                            </div>

                            <div class="utsav-co-total-box">
                                <div>
                                    <div class="utsav-co-total-label">Total Payable</div>
                                    <div class="utsav-co-total-tax">Inclusive of all taxes</div>
                                </div>
                                <span class="utsav-co-total-val">₹&#8201;{{ $fmtPrice($totals['total']) }}</span>
                            </div>

                            <button type="submit" class="utsav-co-submit-btn" id="checkout-submit-btn">
                                <i class="bi bi-lock-fill"></i> Place Order &middot; ₹&#8201;{{ $fmtPrice($totals['total']) }} <i class="bi bi-arrow-right ms-1"></i>
                            </button>

                            <a href="{{ route('cart.index') }}" class="utsav-co-edit-bag">
                                <i class="bi bi-arrow-left"></i> Review Your Bag &amp; Festive Offers
                            </a>

                            <div class="utsav-co-trust">
                                <div class="utsav-co-trust-item">
                                    <span class="utsav-co-trust-ico is-ssl"><i class="bi bi-shield-check"></i></span>
                                    <span class="utsav-co-trust-lbl">256-bit SSL</span>
                                </div>
                                <div class="utsav-co-trust-item">
                                    <span class="utsav-co-trust-ico is-pay"><i class="bi bi-credit-card"></i></span>
                                    <span class="utsav-co-trust-lbl">UPI &amp; Cards</span>
                                </div>
                                <div class="utsav-co-trust-item">
                                    <span class="utsav-co-trust-ico is-ship"><i class="bi bi-box-seam"></i></span>
                                    <span class="utsav-co-trust-lbl">Insured Delivery</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mobile Sticky Place Order Bar --}}
            <div class="utsav-co-mobile-bar">
                <div>
                    <div style="font-size:0.68rem;font-weight:700;color:#8A7256;text-transform:uppercase;letter-spacing:0.06em;">Total Payable</div>
                    <div style="font-size:1.08rem;font-weight:800;color:#241406;">₹&#8201;{{ $fmtPrice($totals['total']) }}</div>
                </div>
                <button type="submit" class="utsav-co-submit-btn">
                    <i class="bi bi-lock-fill"></i> Place Order
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Meta InitiateCheckout (GTM dataLayer: begin_checkout) – once per cart state per browser tab --}}
@push('scripts')
    @include('partials.tracking.datalayer-push', [
        'payload'     => $checkoutTracking ?? null,
        'onceKey'     => $checkoutTrackingKey ?? null,
        'onceStorage' => 'session',
    ])
@endpush

@push('scripts')
<script>
function fillAddress(addr, el) {
    document.querySelectorAll('.utsav-addr-card').forEach(e => e.classList.remove('is-selected'));
    if (el) el.classList.add('is-selected');
    if (addr.name && document.getElementById('ship_name')) {
        document.getElementById('ship_name').value = addr.name;
    }
    if (addr.phone && document.getElementById('ship_phone')) {
        document.getElementById('ship_phone').value = addr.phone;
    }
    document.getElementById('addr_line1').value   = addr.address_line1 || '';
    document.getElementById('addr_line2').value   = addr.address_line2 || '';
    document.getElementById('addr_city').value    = addr.city || '';
    document.getElementById('addr_state').value   = addr.state || '';
    document.getElementById('addr_pincode').value = addr.pincode || '';
    if (typeof showToast === 'function') {
        showToast('Delivery address selected.', 'success');
    }
}
</script>
@endpush

{{-- Stop double click on "Place Order" (double click = 2 orders + stock deducted twice) --}}
@push('scripts')
<script>
(function () {
    var form = document.getElementById('checkout-form');
    if (!form) return;
    var submitBtns = form.querySelectorAll('button[type="submit"]');
    form.addEventListener('submit', function () {
        if (form.dataset.submitting === '1') { return false; }
        form.dataset.submitting = '1';
        submitBtns.forEach(function (btn) {
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Please wait...';
        });
    });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) {
            form.dataset.submitting = '0';
            submitBtns.forEach(function (btn) {
                btn.disabled = false;
                btn.innerHTML = btn.id === 'checkout-submit-btn'
                    ? '<i class="bi bi-lock-fill"></i> Place Order · ₹&#8201;{{ $fmtPrice($totals["total"]) }} <i class="bi bi-arrow-right ms-1"></i>'
                    : '<i class="bi bi-lock-fill"></i> Place Order';
            });
        }
    });
})();
</script>
@endpush
@endsection
