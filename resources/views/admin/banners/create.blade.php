@extends('layouts.admin')
@section('title', isset($banner) ? 'Edit Banner' : 'Add Banner')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-700 mb-0">
        {{ isset($banner) ? 'Edit Banner' : 'Add New Banner' }}
    </h5>

    <a href="{{ route('admin.banners.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form method="POST"
      action="{{ isset($banner) ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
      enctype="multipart/form-data">

    @csrf
    @isset($banner)
        @method('PUT')
    @endisset

    <div class="row g-4">

        {{-- Left --}}
        <div class="col-xl-12">

            {{-- Banner Position --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">
                    Banner Placement
                </h6>

                <div class="mb-2">
                    <label class="form-label">Display Position</label>
                    @php $selectedPos = old('position', $banner->position ?? 'hero'); @endphp
                    <select name="position" class="form-select @error('position') is-invalid @enderror">
                        <option value="hero" {{ $selectedPos === 'hero' ? 'selected' : '' }}>
                            Hero Slider (Top of Homepage)
                        </option>
                        <option value="middle" {{ $selectedPos === 'middle' ? 'selected' : '' }}>
                            Mid-Page Ads Banner (Between Trending &amp; New Arrivals)
                        </option>
                    </select>
                    <div class="form-text">
                        Choose <strong>Hero Slider</strong> for the top banner or <strong>Mid-Page Ads Banner</strong> for the promotional ads banner slot on the homepage (recommended desktop size: 1400 &times; 360 px).
                    </div>
                    @error('position')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Desktop Image --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">
                    Desktop Banner
                </h6>

                <div class="mb-3">
                    <label class="form-label">
                        Banner Image
                        @if(!isset($banner))
                            <span class="text-danger">*</span>
                        @endif
                    </label>

                    <input type="file"
                           name="image"
                           accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if(isset($banner) && $banner->image)
                    <img src="{{ asset('public/storage/' . $banner->image) }}"
                         class="img-fluid rounded border"
                         style="max-height:220px; width:100%; object-fit:cover;">
                @endif
            </div>

            {{-- Mobile Image --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">
                    Mobile Banner
                </h6>

                <div class="mb-3">
                    <label class="form-label">
                        Mobile Image
                    </label>

                    <input type="file"
                           name="mobile_image"
                           accept="image/*"
                           class="form-control @error('mobile_image') is-invalid @enderror">
                    <div class="form-text">Recommended mobile ratio: 1:1 or 4:3 (e.g. 1080 &times; 1080 px or 1080 &times; 810 px).</div>

                    @error('mobile_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                @if(isset($banner) && $banner->mobile_image)
                    <img src="{{ asset('public/storage/' . $banner->mobile_image) }}"
                         class="img-fluid rounded border"
                         style="max-height:220px; width:100%; object-fit:cover;">
                @endif
            </div>

            {{-- Banner Link (W5) --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">
                    Banner Link (Optional)
                </h6>

                <div class="mb-3">
                    <label class="form-label">Banner Link (URL)</label>
                    <input type="text"
                           name="link"
                           value="{{ old('link', $banner->link ?? '') }}"
                           placeholder="e.g. /shop/rings or https://..."
                           class="form-control @error('link') is-invalid @enderror">
                    <div class="form-text">Clicking anywhere on the desktop or mobile banner will open this URL.</div>
                    @error('link')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="openNewTab"
                           name="open_new_tab"
                           value="1"
                           {{ old('open_new_tab', $banner->open_new_tab ?? false) ? 'checked' : '' }}>
                    <label class="form-check-label" for="openNewTab">
                        Open link in new tab
                    </label>
                </div>
            </div>

            {{-- Status --}}
            <div class="form-card mb-4">

                <div class="form-check form-switch">
                    <input class="form-check-input"
                           type="checkbox"
                           role="switch"
                           id="isActive"
                           name="is_active"
                           value="1"
                           {{ old('is_active', $banner->is_active ?? true) ? 'checked' : '' }}>

                    <label class="form-check-label" for="isActive">
                        Active Banner
                    </label>
                </div>

            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="btn btn-admin-primary text-white w-40 py-2">

                <i class="bi bi-check2-circle me-2"></i>

                {{ isset($banner) ? 'Update Banner' : 'Create Banner' }}
            </button>


        </div>

    </div>

</form>

@endsection