@extends('layouts.app')
@section('title', '404 — Page Not Found')

@section('content')
<section class="utsav-404-section py-5">
    <div class="container">
        <div class="utsav-404-card">
            <div class="utsav-404-badge">
                <i class="bi bi-gem"></i>
            </div>
            <div class="utsav-404-code">4<span>0</span>4</div>
            <h1 class="utsav-404-title">This Page Couldn&rsquo;t Be Found</h1>
            <p class="utsav-404-sub">
                The page you&rsquo;re looking for doesn&rsquo;t exist or may have been moved. Discover our handcrafted festive &amp; everyday jewellery instead.
            </p>
            <div class="utsav-404-actions">
                <a href="{{ route('home') }}" class="utsav-404-btn-primary">
                    <i class="bi bi-house-door"></i>
                    <span>Go Home</span>
                </a>
                <a href="{{ route('shop') }}" class="utsav-404-btn-outline">
                    <span>Browse Shop</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
