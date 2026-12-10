@extends('layouts.app')
@section('title', 'My Addresses')

@section('content')
<div class="utsav-acc-page">
    <div class="container">
        <nav aria-label="breadcrumb" class="utsav-acc-crumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <span class="utsav-acc-crumb-cur">Addresses</span>
        </nav>

        <div class="row g-4">
            @include('customer._sidebar')

            <div class="col-lg-9">
                <div class="utsav-acc-card mb-4">
                    <div class="utsav-acc-card-head">
                        <h6><i class="bi bi-geo-alt" style="color:#8B5E12;"></i> Saved Addresses ({{ $addresses->count() }})</h6>
                        <button class="utsav-acc-btn" style="padding:7px 14px;font-size:0.78rem;" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="bi bi-plus-lg"></i> Add New Address
                        </button>
                    </div>
                </div>

                <div class="row g-3">
                    @forelse($addresses as $addr)
                    <div class="col-md-6">
                        <div class="utsav-acc-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge rounded-pill" style="background:#FFF7E6;color:#7D5211;border:1px solid #E2C485;font-size:0.7rem;padding:4px 10px;">
                                        {{ ucfirst($addr->type) }}
                                    </span>
                                    @if($addr->is_default)
                                        <span class="badge rounded-pill" style="background:#E6F4ED;color:#146C43;font-size:0.7rem;padding:4px 10px;">
                                            <i class="bi bi-check-circle-fill me-1"></i>Default
                                        </span>
                                    @endif
                                </div>
                                <div style="font-size:0.95rem;font-weight:800;color:#241406;">{{ $addr->name }}</div>
                                <div style="font-size:0.83rem;color:#5C4328;line-height:1.65;margin-top:6px;">
                                    {{ $addr->address_line1 }}<br>
                                    @if($addr->address_line2){{ $addr->address_line2 }}<br>@endif
                                    {{ $addr->city }}, {{ $addr->state }} {{ $addr->pincode }}<br>
                                    <span style="color:#7A6348;"><i class="bi bi-telephone me-1"></i>{{ $addr->phone }}</span>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('account.addresses.destroy', $addr) }}" onsubmit="return confirm('Delete this address?')" class="mt-3 pt-3" style="border-top:1px dashed #EFE5D5;">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm" style="border-radius:9px;font-size:0.76rem;font-weight:700;background:#FFF1F2;border:1px solid #FECDD3;color:#BE123C;padding:6px 12px;">
                                    <i class="bi bi-trash3 me-1"></i>Delete
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="utsav-acc-card p-5 text-center">
                            <i class="bi bi-geo-alt" style="font-size:2.5rem;color:#C9B596;display:block;"></i>
                            <h6 class="mt-3 fw-800" style="color:#241406;">No addresses saved yet</h6>
                            <p style="font-size:0.84rem;color:#7A6348;">Add your delivery address for faster 1-tap checkout.</p>
                            <button class="utsav-acc-btn mt-1" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                <i class="bi bi-plus-lg"></i> Add Address
                            </button>
                        </div>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Add Address Modal --}}
<div class="modal fade" id="addAddressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 overflow-hidden" style="border:1px solid #E5D7C1!important;">
            <div class="modal-header" style="background:linear-gradient(135deg,#FFFBF3,#FAF0DB);border-bottom:1px solid #EAE0D0;">
                <h6 class="modal-title fw-800" style="color:#241406;"><i class="bi bi-geo-alt me-2" style="color:#8B5E12;"></i>Add New Address</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form method="POST" action="{{ route('account.addresses.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label utsav-acc-label">Full Name</label>
                            <input type="text" name="name" class="form-control utsav-acc-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label utsav-acc-label">Phone</label>
                            <input type="tel" name="phone" class="form-control utsav-acc-input" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label utsav-acc-label">Address Line 1</label>
                            <input type="text" name="address_line1" class="form-control utsav-acc-input" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label utsav-acc-label">Address Line 2</label>
                            <input type="text" name="address_line2" class="form-control utsav-acc-input">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label utsav-acc-label">City</label>
                            <input type="text" name="city" class="form-control utsav-acc-input" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label utsav-acc-label">State</label>
                            <input type="text" name="state" class="form-control utsav-acc-input" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label utsav-acc-label">Pincode</label>
                            <input type="text" name="pincode" class="form-control utsav-acc-input" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label utsav-acc-label">Type</label>
                            <select name="type" class="form-select utsav-acc-input">
                                <option value="home">Home</option>
                                <option value="work">Work</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1">
                                <label class="form-check-label fw-600" for="is_default" style="font-size:0.84rem;color:#4A3520;">Set as Default</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="utsav-acc-btn w-100 mt-4 py-2">
                        <i class="bi bi-check2-circle"></i> Save Address
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
