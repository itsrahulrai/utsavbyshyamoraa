@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<div class="utsav-acc-page">
    <div class="container">
        <nav aria-label="breadcrumb" class="utsav-acc-crumb">
            <a href="{{ route('home') }}"><i class="bi bi-house-door"></i> Home</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <a href="{{ route('account.dashboard') }}">My Account</a>
            <i class="bi bi-chevron-right utsav-acc-crumb-sep"></i>
            <span class="utsav-acc-crumb-cur">Profile</span>
        </nav>

        <div class="row g-4">
            @include('customer._sidebar')

            <div class="col-lg-9">
                <div class="utsav-acc-card mb-4">
                    <div class="utsav-acc-card-head">
                        <h6><i class="bi bi-person-gear" style="color:#8B5E12;"></i> Update Profile</h6>
                    </div>
                    <div class="p-4">
                        @if($errors->any())
                            <div class="alert alert-danger py-2 mb-3" style="font-size:0.84rem;border-radius:10px;">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('account.profile.update') }}" enctype="multipart/form-data">
                            @csrf @method('PUT')
                            <div class="text-center mb-4 pb-3" style="border-bottom:1px dashed #EFE5D5;">
                                <img src="{{ $user->avatar_url }}" id="avatar-preview" alt="" style="width:88px;height:88px;border-radius:50%;object-fit:cover;border:3px solid #E2C485;box-shadow:0 6px 18px rgba(139,94,18,0.16);">
                                <div class="mt-2">
                                    <label for="avatar-input" class="utsav-acc-btn-outline" style="cursor:pointer;">
                                        <i class="bi bi-camera"></i> Change Photo
                                    </label>
                                    <input type="file" id="avatar-input" name="avatar" class="d-none" accept="image/*" onchange="previewAvatar(this)">
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">Full Name</label>
                                    <input type="text" name="name" class="form-control utsav-acc-input" value="{{ old('name', $user->name) }}" placeholder="Enter full name">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">Email Address</label>
                                    <input type="email" name="email" class="form-control utsav-acc-input" value="{{ old('email', $user->email) }}" placeholder="Enter email address">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">Phone Number</label>
                                    <input type="tel" name="phone" class="form-control utsav-acc-input" value="{{ old('phone', $user->phone) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">Date of Birth</label>
                                    <input type="date" name="dob" class="form-control utsav-acc-input" value="{{ old('dob', $user->dob?->format('Y-m-d')) }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">Gender</label>
                                    <select name="gender" class="form-select utsav-acc-input">
                                        <option value="">Prefer not to say</option>
                                        <option value="male" {{ $user->gender === 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ $user->gender === 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ $user->gender === 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="utsav-acc-btn mt-4">
                                <i class="bi bi-check2-circle"></i> Save Changes
                            </button>
                        </form>
                    </div>
                </div>

                <div class="utsav-acc-card">
                    <div class="utsav-acc-card-head">
                        <h6><i class="bi bi-shield-lock" style="color:#8B5E12;"></i> Change Password</h6>
                    </div>
                    <div class="p-4">
                        <form method="POST" action="{{ route('account.password.update') }}">
                            @csrf @method('PUT')
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label utsav-acc-label">Current Password</label>
                                    <input type="password" name="current_password" class="form-control utsav-acc-input" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">New Password</label>
                                    <input type="password" name="password" class="form-control utsav-acc-input" required minlength="8">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label utsav-acc-label">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" class="form-control utsav-acc-input" required>
                                </div>
                            </div>
                            <button type="submit" class="utsav-acc-btn mt-4">
                                <i class="bi bi-key"></i> Update Password
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function previewAvatar(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('avatar-preview').src = e.target.result;
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
