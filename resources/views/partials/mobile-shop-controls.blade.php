{{-- Mobile Sticky Sort By / Filter Bar & Luxury Slide-up Drawers --}}
@php
    $hasActiveFilters = request()->filled('min_price') || request()->filled('max_price') || request()->boolean('in_stock') || request()->boolean('on_sale');
    $currentSort = request('sort', 'latest');
    $hasCustomSort = $currentSort !== 'latest';
    $sortOptions = [
        'latest'     => ['label' => 'Newest First',        'icon' => 'bi-stars'],
        'popular'    => ['label' => 'Bestseller / Popular', 'icon' => 'bi-fire'],
        'price_asc'  => ['label' => 'Price: Low to High',   'icon' => 'bi-sort-numeric-down'],
        'price_desc' => ['label' => 'Price: High to Low',   'icon' => 'bi-sort-numeric-up-alt'],
    ];
    $resetUrl = isset($category) ? route('shop.category', $category->slug) : route('shop');
    $mobSliderMin = min(10000, max(0, (int) (request('min_price') ?: 0)));
    $mobSliderMax = min(10000, max(0, (int) (request('max_price') ?: 10000)));
@endphp

<style>
    @media (max-width: 991.98px) {
        body {
            padding-bottom: 60px;
        }
    }

    .mobile-shop-sticky-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1040;
        background: #FFFFFF;
        border-top: 1px solid #E5D7C2;
        box-shadow: 0 -6px 22px rgba(36, 20, 6, 0.08);
        display: grid;
        grid-template-columns: 1fr 1fr;
        height: 54px;
    }

    .mobile-shop-bar-btn {
        border: 0;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-size: 0.8rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        color: #372109;
        text-transform: uppercase;
        position: relative;
    }

    .mobile-shop-bar-btn i {
        color: #9E6E24;
        font-size: 0.95rem;
    }

    .mobile-shop-bar-btn:first-child {
        border-right: 1px solid #EAE0D0;
    }

    .mobile-shop-bar-dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #C8963E;
        display: inline-block;
    }

    .mobile-drawer-sheet {
        border-top-left-radius: 16px !important;
        border-top-right-radius: 16px !important;
        background: #FAF6F0 !important;
        overflow: hidden;
        border-top: 2px solid #C8963E !important;
    }

    .utsav-mob-sheet-header {
        background: linear-gradient(135deg, #372109 0%, #4E300E 100%);
        padding: 14px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid rgba(243, 217, 164, 0.25);
        flex-shrink: 0;
    }

    .utsav-mob-sheet-title {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #FFFFFF;
        font-size: 0.82rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }

    .utsav-mob-sheet-title i {
        color: #F3D9A4;
        font-size: 0.95rem;
    }

    .utsav-mob-sheet-close {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        border: 1px solid rgba(243, 217, 164, 0.3);
        background: rgba(255, 255, 255, 0.08);
        color: #FFFFFF;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        cursor: pointer;
    }

    .mobile-sort-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        border-radius: 8px;
        text-decoration: none;
        color: #372109;
        font-weight: 600;
        font-size: 0.88rem;
        margin-bottom: 8px;
        background: #FFFFFF;
        border: 1px solid #E8DCC8;
        transition: all 0.2s ease;
    }

    .mobile-sort-option:last-child {
        margin-bottom: 0;
    }

    .mobile-sort-option-left {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .mobile-sort-option-left i {
        color: #9E6E24;
        font-size: 0.95rem;
    }

    .mobile-sort-option.active {
        border-color: #9E6E24;
        background: #FAF1E1;
        color: #241406;
        font-weight: 700;
    }

    .utsav-mob-filter-body {
        flex: 1 1 auto;
        overflow-y: auto;
        padding: 14px 14px 10px;
    }

    .utsav-mob-filter-group {
        background: #FFFFFF;
        border: 1px solid #EAE0D0;
        border-radius: 8px;
        padding: 12px 14px;
        margin-bottom: 10px;
    }

    .utsav-mob-filter-group:last-child {
        margin-bottom: 0;
    }

    .utsav-mob-group-label {
        font-size: 0.72rem;
        font-weight: 800;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #7D684E;
        margin-bottom: 10px;
    }

    .utsav-mob-cat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 8px;
    }

    .utsav-mob-cat-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        padding: 8px 10px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 0.79rem;
        color: #3D2B17;
        font-weight: 600;
        background: #FCF9F4;
        border: 1px solid #EADFCC;
        transition: all 0.18s ease;
    }

    .utsav-mob-cat-row > span:first-child {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .utsav-mob-cat-row.is-active {
        background: #372109;
        border-color: #372109;
        color: #F3D9A4;
        font-weight: 700;
    }

    .utsav-mob-cat-badge {
        font-size: 0.68rem;
        font-weight: 700;
        color: #7D684E;
        background: #EFE5D5;
        padding: 2px 6px;
        border-radius: 999px;
        flex-shrink: 0;
    }

    .utsav-mob-cat-row.is-active .utsav-mob-cat-badge {
        background: rgba(243, 217, 164, 0.2);
        color: #FFFFFF;
    }

    .utsav-mob-check-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        padding: 10px 12px;
        border-radius: 6px;
        background: #FCF9F4;
        border: 1px solid #EADFCC;
        font-size: 0.85rem;
        font-weight: 600;
        color: #241406;
        cursor: pointer;
        margin-bottom: 8px;
    }

    .utsav-mob-check-row:last-child {
        margin-bottom: 0;
    }

    .utsav-mob-check-row input[type="checkbox"] {
        width: 17px;
        height: 17px;
        accent-color: #372109;
        cursor: pointer;
        margin: 0;
    }

    .utsav-mob-price-input {
        border: 1px solid #DED0BC;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #241406;
        padding: 8px 10px;
    }

    .utsav-mob-price-input:focus {
        border-color: #9E6E24;
        box-shadow: 0 0 0 2px rgba(158, 110, 36, 0.15);
    }

    .utsav-mob-sheet-footer {
        flex-shrink: 0;
        background: #FFFFFF;
        border-top: 1px solid #E5D7C2;
        padding: 12px 16px;
        display: grid;
        grid-template-columns: 1fr 1.5fr;
        gap: 10px;
    }

    .utsav-mob-clear-btn {
        height: 40px;
        border-radius: 6px;
        border: 1px solid #D9C5A3;
        background: #FFFFFF;
        color: #372109;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
    }

    .utsav-mob-apply-btn {
        height: 40px;
        border: 0;
        border-radius: 6px;
        background: linear-gradient(135deg, #372109 0%, #5C3811 100%);
        color: #FFFFFF;
        font-size: 0.76rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        justify-content: center;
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
        <i class="bi bi-sliders2"></i>
        <span>Filter</span>
        @if($hasActiveFilters)
            <span class="mobile-shop-bar-dot"></span>
        @endif
    </button>
</div>

{{-- Sort By Slide-Up Drawer --}}
<div class="offcanvas offcanvas-bottom mobile-drawer-sheet d-lg-none" tabindex="-1" id="mobileSortDrawer" style="height:auto;max-height:72vh;">
    <div class="utsav-mob-sheet-header">
        <h6 class="utsav-mob-sheet-title"><i class="bi bi-arrow-down-up"></i> Sort By</h6>
        <button type="button" class="utsav-mob-sheet-close" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>
    <div class="offcanvas-body p-3">
        @foreach($sortOptions as $sortKey => $sortMeta)
            <a href="{{ request()->fullUrlWithQuery(['sort' => $sortKey, 'page' => 1]) }}"
               class="mobile-sort-option {{ $currentSort === $sortKey ? 'active' : '' }}">
                <span class="mobile-sort-option-left">
                    <i class="bi {{ $sortMeta['icon'] }}"></i>
                    <span>{{ $sortMeta['label'] }}</span>
                </span>
                @if($currentSort === $sortKey)
                    <i class="bi bi-check-circle-fill" style="color:#9E6E24;"></i>
                @endif
            </a>
        @endforeach
    </div>
</div>

{{-- Filter Slide-Up Drawer --}}
<div class="offcanvas offcanvas-bottom mobile-drawer-sheet d-lg-none" tabindex="-1" id="mobileFilterDrawer" style="height:auto;max-height:84vh;display:flex;flex-direction:column;">
    <div class="utsav-mob-sheet-header">
        <h6 class="utsav-mob-sheet-title"><i class="bi bi-sliders2"></i> Filter</h6>
        <button type="button" class="utsav-mob-sheet-close" data-bs-dismiss="offcanvas" aria-label="Close">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="utsav-mob-filter-body">
        <form method="GET" action="{{ url()->current() }}" id="mobile-filter-form">
            @if(request()->filled('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
            @endif

            {{-- Categories --}}
            <div class="utsav-mob-filter-group">
                <div class="utsav-mob-group-label">Categories</div>
                <div class="utsav-mob-cat-grid">
                    @foreach($categories as $cat)
                        <a href="{{ route('shop.category', $cat->slug) }}"
                           class="utsav-mob-cat-row {{ request()->route('categorySlug') === $cat->slug ? 'is-active' : '' }}">
                            <span>{{ $cat->name }}</span>
                            <span class="utsav-mob-cat-badge">{{ $cat->products_count }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Price Range --}}
            <div class="utsav-mob-filter-group">
                <div class="utsav-mob-group-label">Price Range (&#8377;)</div>
                <div class="utsav-range-wrap mb-3">
                    <div class="utsav-range-track"></div>
                    <div class="utsav-range-fill" id="mobRangeFill"></div>
                    <input type="range" id="mobRangeMin" min="0" max="10000" step="50" value="{{ $mobSliderMin }}" aria-label="Minimum price slider">
                    <input type="range" id="mobRangeMax" min="0" max="10000" step="50" value="{{ $mobSliderMax }}" aria-label="Maximum price slider">
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text utsav-price-prefix">&#8377;</span>
                        <input type="number" name="min_price" id="mobInputMin" class="form-control utsav-filter-input" placeholder="Min" value="{{ request('min_price') }}">
                    </div>
                    <span class="text-muted">&ndash;</span>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text utsav-price-prefix">&#8377;</span>
                        <input type="number" name="max_price" id="mobInputMax" class="form-control utsav-filter-input" placeholder="Max" value="{{ request('max_price') }}">
                    </div>
                </div>
            </div>

            {{-- Availability --}}
            <div class="utsav-mob-filter-group">
                <div class="utsav-mob-group-label">Availability</div>
                <label class="utsav-mob-check-row" for="mob_in_stock">
                    <span>In Stock Only</span>
                    <input type="checkbox" name="in_stock" id="mob_in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                </label>
                <label class="utsav-mob-check-row" for="mob_on_sale">
                    <span>On Sale</span>
                    <input type="checkbox" name="on_sale" id="mob_on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                </label>
            </div>
        </form>
    </div>

    <div class="utsav-mob-sheet-footer">
        <a href="{{ $resetUrl }}" class="utsav-mob-clear-btn">Clear</a>
        <button type="submit" form="mobile-filter-form" class="utsav-mob-apply-btn">Apply Filters</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var rMin = document.getElementById('mobRangeMin');
    var rMax = document.getElementById('mobRangeMax');
    var iMin = document.getElementById('mobInputMin');
    var iMax = document.getElementById('mobInputMax');
    var fill = document.getElementById('mobRangeFill');
    if (!rMin || !rMax || !fill) return;

    function syncFill() {
        var minV = Math.min(parseInt(rMin.value, 10), parseInt(rMax.value, 10));
        var maxV = Math.max(parseInt(rMin.value, 10), parseInt(rMax.value, 10));
        fill.style.left = (minV / 10000 * 100) + '%';
        fill.style.width = ((maxV - minV) / 10000 * 100) + '%';
    }
    rMin.addEventListener('input', function () {
        if (parseInt(rMin.value, 10) > parseInt(rMax.value, 10)) rMin.value = rMax.value;
        iMin.value = rMin.value;
        syncFill();
    });
    rMax.addEventListener('input', function () {
        if (parseInt(rMax.value, 10) < parseInt(rMin.value, 10)) rMax.value = rMin.value;
        iMax.value = rMax.value;
        syncFill();
    });
    iMin.addEventListener('input', function () {
        var v = Math.min(10000, Math.max(0, parseInt(iMin.value || 0, 10)));
        rMin.value = v;
        syncFill();
    });
    iMax.addEventListener('input', function () {
        var v = Math.min(10000, Math.max(0, parseInt(iMax.value || 10000, 10)));
        rMax.value = v;
        syncFill();
    });
    syncFill();
});
</script>
