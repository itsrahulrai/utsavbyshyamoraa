@extends('layouts.app')
@section('title', 'My Wishlist')

@section('content')
<div class="utsav-acc-page">
    <div class="container">
        <nav aria-label="breadcrumb" class="utsav-acc-crumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <span class="utsav-acc-crumb-cur">Wishlist</span>
        </nav>

        <div class="row g-4">
            @include('customer._sidebar')

            <div class="col-lg-9">
                <div class="utsav-acc-card mb-4">
                    <div class="utsav-acc-card-head">
                        <h6><i class="bi bi-heart-fill" style="color:#E11D48;"></i> My Wishlist ({{ $items->count() }})</h6>
                        <a href="{{ route('shop') }}" class="utsav-acc-btn-outline"><i class="bi bi-stars"></i> Explore More</a>
                    </div>
                </div>

                @if($items->isEmpty())
                <div class="utsav-acc-card p-5 text-center">
                    <i class="bi bi-heart" style="font-size:2.6rem;color:#E2C485;display:block;"></i>
                    <h6 class="mt-3 fw-800" style="color:#241406;">Your wishlist is empty</h6>
                    <p style="font-size:0.84rem;color:#7A6348;">Save your favourite jewellery pieces here to revisit anytime.</p>
                    <a href="{{ route('shop') }}" class="utsav-acc-btn mt-1">Browse Jewellery <i class="bi bi-arrow-right"></i></a>
                </div>
                @else
                <div class="row g-3">
                    @foreach($items as $item)
                        @if($item->product)
                            @include('partials.product-card', ['product' => $item->product])
                        @endif
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
