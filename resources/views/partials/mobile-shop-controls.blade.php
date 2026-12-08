{{-- Mobile Sticky Sort By / Filter Bar & Slide-up Drawers (M1) --}}
@php
    $hasActiveFilters = request()->filled('min_price') || request()->filled('max_price') || request()->boolean('in_stock') || request()->boolean('on_sale');
    $currentSort = request('sort', 'latest');
    $hasCustomSort = $currentSort !== 'latest';
    $sortOptions = [
        'latest'     => 'Newest First',
        'popular'    => 'Bestseller / Popular',
        'price_asc'  => 'Price: Low to High',
        'price_desc' => 'Price: High to Low',
    ];
@endphp

<style>
    @media (max-width: 991.98px) {
        body {
            padding-bottom: 64px;
        }
    }

    .mobile-shop-sticky-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1040;
        background: #fff;
        border-top: 1px solid #e6dccb;
        box-shadow: 0 -6px 20px rgba(87, 55, 1, 0.10);
        display: grid;
        grid-template-columns: 1fr 1fr;
        height: 56px;
    }

    .mobile-shop-bar-btn {
        border: 0;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.86rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #573701;
        text-transform: uppercase;
        position: relative;
    }

    .mobile-shop-bar-btn:first-child {
        border-right: 1px solid #eadfce;
    }

    .mobile-shop-bar-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #a87110;
        display: inline-block;
        margin-left: 2px;
    }

    .mobile-drawer-sheet {
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        background: #fcf9f4;
    }

    .mobile-sort-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 13px 16px;
        border-radius: 12px;
        text-decoration: none;
        color: #3d2a10;
        font-weight: 500;
        font-size: 0.94rem;
        margin-bottom: 6px;
        background: #fff;
        border: 1px solid #eee4d3;
    }

    .mobile-sort-option.active {
        border-color: #a87110;
        background: #f7efe2;
        color: #573701;
        font-weight: 700;
    }
</style>

{{-- Sticky Bottom Bar (Mobile Only) --}}
<div class="mobile-shop-sticky-bar d-lg-none">
    <button type="button" class="mobile-shop-bar-btn" data-bs-toggle="offcanvas" data-bs-target="#mobileSortDrawer">
        <i class="bi bi-arrow-down-up"></i>
        <span>Sort By</span>
        @if($hasCustomSort)
            <span class="mobile-shop-bar-dot"></span>
        @endif
    </button>
    <button type="button" class="mobile-shop-bar-btn" data-bs-toggle="offcanvas" data-bs-target="#mobileFilterDrawer">
        <i class="bi bi-funnel"></i>
        <span>Filter</span>
        @if($hasActiveFilters)
            <span class="mobile-shop-bar-dot"></span>
        @endif
    </button>
</div>

{{-- Sort By Slide-Up Drawer --}}
<div class="offcanvas offcanvas-bottom mobile-drawer-sheet d-lg-none" tabindex="-1" id="mobileSortDrawer" style="height:auto;max-height:70vh;">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fw-700" style="color:#573701;">Sort By</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body pb-4">
        @foreach($sortOptions as $sortKey => $sortLabel)
            <a href="{{ request()->fullUrlWithQuery(['sort' => $sortKey, 'page' => 1]) }}"
               class="mobile-sort-option {{ $currentSort === $sortKey ? 'active' : '' }}">
                <span>{{ $sortLabel }}</span>
                @if($currentSort === $sortKey)
                    <i class="bi bi-check-circle-fill" style="color:#a87110;"></i>
                @endif
            </a>
        @endforeach
    </div>
</div>

{{-- Filter Slide-Up Drawer --}}
<div class="offcanvas offcanvas-bottom mobile-drawer-sheet d-lg-none" tabindex="-1" id="mobileFilterDrawer" style="height:85vh;">
    <div class="offcanvas-header border-bottom">
        <h6 class="offcanvas-title fw-700" style="color:#573701;">Filters</h6>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <form method="GET" action="{{ url()->current() }}" id="mobile-filter-form" class="pb-3">
            @if(request()->filled('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            {{-- Categories --}}
            <div class="mb-4">
                <div class="fw-700 mb-2" style="font-size:.9rem;color:#573701;">Categories</div>
                <div class="bg-white rounded-3 border p-3">
                    @foreach($categories as $cat)
                        <div class="d-flex justify-content-between align-items-center py-1">
                            <a href="{{ route('shop.category', $cat->slug) }}"
                               class="text-decoration-none"
                               style="font-size:.88rem;color:{{ request()->route('categorySlug') === $cat->slug ? '#a87110' : '#444' }};font-weight:{{ request()->route('categorySlug') === $cat->slug ? '700' : '400' }};">
                                {{ $cat->name }}
                            </a>
                            <span style="font-size:.75rem;color:#999;">{{ $cat->products_count }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Price Range --}}
            <div class="mb-4">
                <div class="fw-700 mb-2" style="font-size:.9rem;color:#573701;">Price Range (₹)</div>
                <div class="d-flex gap-2 align-items-center">
                    <input type="number" name="min_price" class="form-control" placeholder="Min" value="{{ request('min_price') }}">
                    <span>—</span>
                    <input type="number" name="max_price" class="form-control" placeholder="Max" value="{{ request('max_price') }}">
                </div>
            </div>

            {{-- Availability --}}
            <div class="mb-3">
                <div class="fw-700 mb-2" style="font-size:.9rem;color:#573701;">Availability</div>
                <div class="bg-white rounded-3 border p-3">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="in_stock" id="mob_in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                        <label class="form-check-label" for="mob_in_stock" style="font-size:.88rem;">In Stock Only</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="on_sale" id="mob_on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                        <label class="form-check-label" for="mob_on_sale" style="font-size:.88rem;">On Sale</label>
                    </div>
                </div>
            </div>
        </form>

        <div class="d-flex gap-2 pt-3 border-top bg-white sticky-bottom pb-2">
            <a href="{{ $resetUrl }}" class="btn btn-outline-secondary w-50 fw-600">Clear</a>
            <button type="submit" form="mobile-filter-form" class="btn btn-primary w-50 fw-600">Apply</button>
        </div>
    </div>
</div>
