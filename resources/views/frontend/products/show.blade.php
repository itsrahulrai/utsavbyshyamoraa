@extends('layouts.app')
@section('full_title', $product->meta_title ?: $product->name . ' | ' . setting('site_name', config('app.name')))
@section('meta_description', $product->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $product->short_description)), 155, ''))
@section('meta_keywords', $product->meta_keywords)
@section('og_description', $product->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $product->short_description)), 155, ''))
@section('og_title', $product->name)
@section('og_image', $product->thumbnail_url)

@section('content')
@php
    $fmtPrice = fn($v) => ((float) $v == floor((float) $v)) ? number_format((float) $v, 0) : number_format((float) $v, 2);
@endphp

<div class="breadcrumb-kkt">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i>Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a>
                </li>
                <li class="breadcrumb-item active">{{ Str::limit($product->name, 34) }}</li>
            </ol>
        </nav>
    </div>
</div>

<section class="py-3 py-md-4 pb-5">
    <div class="container">
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Product Gallery --}}
            <div class="col-lg-6">
                <div class="utsav-pdp-gallery-sticky">
                    <div class="utsav-pdp-main-frame mb-3">
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span class="utsav-pdp-off-badge">{{ $product->discount_percent }}% OFF</span>
                        @endif

                        @auth
                            @php $isWished = auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                            <button type="button" class="utsav-pdp-wish-float btn-wishlist"
                                    data-product-id="{{ $product->id }}" title="Add to Wishlist" aria-label="Add to Wishlist">
                                <i class="bi bi-heart{{ $isWished ? '-fill text-danger' : '' }}"></i>
                            </button>
                        @endauth

                        <img id="main-image" src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                             onerror="this.onerror=null;this.src='{{ base_public_url('assets/img/no-product.jpg') }}';">
                    </div>

                    <div class="utsav-pdp-thumbs" id="image-thumbnails">
                        <div class="thumb-item active" onclick="changeImage('{{ $product->thumbnail_url }}', this)">
                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}"
                                 onerror="this.onerror=null;this.src='{{ base_public_url('assets/img/no-product.jpg') }}';">
                        </div>
                        @foreach($product->images as $img)
                        <div class="thumb-item" onclick="changeImage('{{ $img->url }}', this)">
                            <img src="{{ $img->url }}" alt="{{ $product->name }}"
                                 onerror="this.onerror=null;this.src='{{ base_public_url('assets/img/no-product.jpg') }}';">
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Product Info --}}
            <div class="col-lg-6">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <div class="utsav-pdp-eyebrow mb-0">
                        <a href="{{ route('shop.category', $product->category->slug) }}">{{ $product->category->name }}</a>
                        @if($product->subcategory)
                            <span class="mx-1">&bull;</span>
                            <a href="{{ route('shop.subcategory', [$product->category->slug, $product->subcategory->slug]) }}">{{ $product->subcategory->name }}</a>
                        @endif
                    </div>
                    @if($product->isInStock())
                        <span class="utsav-pdp-ready-pill"><i class="bi bi-patch-check-fill"></i> Ready to Ship</span>
                    @endif
                </div>

                <h1 class="utsav-pdp-title">{{ $product->name }}</h1>

                {{-- Rating --}}
                @if($product->reviews->count() > 0)
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div class="utsav-pdp-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star{{ $i <= round($product->avg_rating) ? '-fill' : '' }}"></i>
                        @endfor
                    </div>
                    <a href="#productTabs" onclick="document.querySelector('[data-bs-target=&quot;#reviews&quot;]')?.click();" class="utsav-pdp-review-cnt text-decoration-none">
                        {{ number_format($product->avg_rating, 1) }} &bull; {{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }}
                    </a>
                </div>
                @endif

                {{-- Price Box --}}
                <div class="utsav-pdp-price-card mb-3">
                    <div class="d-flex align-items-baseline flex-wrap gap-2">
                        <span id="display-price" class="utsav-pdp-price-now">&#8377;{{ $fmtPrice($product->effective_price) }}</span>
                        @if($product->sale_price && $product->sale_price < $product->price)
                            <span class="utsav-pdp-price-mrp">&#8377;{{ $fmtPrice($product->price) }}</span>
                            <span class="utsav-pdp-save-pill">Save {{ $product->discount_percent }}%</span>
                        @endif
                    </div>
                    <div class="utsav-pdp-tax-note">
                        <i class="bi bi-check2-circle"></i> Inclusive of all taxes &bull; Extra surprise gift on &#8377;999+
                    </div>
                </div>

                <div class="utsav-pdp-offer-strip mb-3">
                    <span class="utsav-pdp-offer-ico"><i class="bi bi-gift-fill"></i></span>
                    <div class="utsav-pdp-offer-copy">
                        <span class="utsav-pdp-offer-tag"><i class="bi bi-stars me-1"></i>Complimentary Gift</span>
                        <div class="utsav-pdp-offer-title">Free Jewellery Gift Worth <strong>&#8377;499</strong></div>
                        <div class="utsav-pdp-offer-sub">Unlocked automatically on orders above &#8377;999</div>
                    </div>
                    <span class="utsav-pdp-offer-badge">FREE</span>
                </div>

                @if($product->short_description)
                <p class="utsav-pdp-short-desc">{{ $product->short_description }}</p>
                @endif

                {{-- Variants --}}
                @if($product->variants->count())
                <div class="utsav-pdp-variant-box mb-4">
                    @php $colors   = $product->variants->whereNotNull('color')->unique('color'); @endphp
                    @php $sizes    = $product->variants->whereNotNull('size')->unique('size'); @endphp
                    @php $metals   = $product->variants->whereNotNull('metal')->unique('metal'); @endphp
                    @php $purities = $product->variants->whereNotNull('purity')->unique('purity'); @endphp

                    @if($metals->count())
                    <div class="utsav-pdp-var-group">
                        <div class="utsav-pdp-var-label">
                            Metal: <span id="selected-metal">{{ $metals->first()->metal }}</span>
                        </div>
                        <div class="d-flex gap-2 flex-wrap" id="metal-buttons">
                            @foreach($metals as $variant)
                            <button type="button" class="utsav-var-pill variant-metal-btn {{ $loop->first ? 'active' : '' }}"
                                    data-metal="{{ $variant->metal }}">
                                {{ $variant->metal }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($purities->count())
                    <div class="utsav-pdp-var-group">
                        <div class="utsav-pdp-var-label">
                            Purity: <span id="selected-purity">{{ $purities->first()->purity }}</span>
                        </div>
                        <div class="d-flex gap-2 flex-wrap" id="purity-buttons">
                            @foreach($purities as $variant)
                            <button type="button" class="utsav-var-pill variant-purity-btn {{ $loop->first ? 'active' : '' }}"
                                    data-purity="{{ $variant->purity }}">
                                {{ $variant->purity }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($colors->count())
                    <div class="utsav-pdp-var-group">
                        <div class="utsav-pdp-var-label">
                            Color: <span id="selected-color">{{ $colors->first()->color }}</span>
                        </div>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach($colors as $variant)
                            <button type="button" class="utsav-color-swatch variant-color-btn {{ $loop->first ? 'active' : '' }}"
                                    data-color="{{ $variant->color }}"
                                    title="{{ $variant->color }}"
                                    style="background:{{ $variant->color_hex ?? '#ccc' }};">
                                @if($loop->first)
                                    <i class="bi bi-check-lg"></i>
                                @endif
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    @if($sizes->count())
                    <div class="utsav-pdp-var-group border-0 pb-0 mb-0">
                        <div class="utsav-pdp-var-label">
                            Size: <span id="selected-size">&mdash;</span>
                        </div>
                        <div class="d-flex gap-2 flex-wrap" id="size-buttons">
                            @foreach($sizes as $variant)
                            <button type="button" class="utsav-var-pill variant-size-btn"
                                    data-size="{{ $variant->size }}">
                                {{ $variant->size }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                {{-- Quantity + Add to Cart + Buy Now --}}
                <div class="utsav-pdp-cta-wrap mb-4">
                    @php
                        $firstVarStock = $product->variants->count() ? ($product->variants->first()->stock ?? null) : null;
                        $resolvedStock = $firstVarStock !== null && (int) $firstVarStock > 0
                            ? (int) $firstVarStock
                            : ((int) $product->stock > 0 ? (int) $product->stock : (int) $product->variants->max('stock'));
                        $maxQty = $product->manage_stock ? max(1, $resolvedStock ?: 99) : 99;
                    @endphp
                    <div class="utsav-pdp-qty-box">
                        <button type="button" onclick="changeQty(-1)" aria-label="Decrease quantity">&minus;</button>
                        <input type="number" id="qty-input" value="1" min="1" max="{{ $maxQty }}" aria-label="Quantity">
                        <button type="button" onclick="changeQty(1)" aria-label="Increase quantity">+</button>
                    </div>

                    @if($product->isInStock())
                    <button id="main-add-to-cart" type="button" class="utsav-pdp-btn-cart"
                            data-product-id="{{ $product->id }}">
                        <i class="bi bi-bag-plus"></i>
                        <span>Add to Bag</span>
                    </button>

                    <button id="main-buy-now" type="button" class="utsav-pdp-btn-buy"
                            data-product-id="{{ $product->id }}">
                        <span>Buy Now</span>
                        <i class="bi bi-arrow-right"></i>
                    </button>
                    @else
                    <button class="utsav-pdp-btn-soldout flex-grow-1" disabled>
                        Out of Stock
                    </button>
                    @endif
                </div>

                {{-- Trust Highlights --}}
                <div class="utsav-pdp-trust-grid mb-4">
                    <div class="utsav-pdp-trust-item">
                        <span class="utsav-pdp-trust-ico"><i class="bi bi-gem"></i></span>
                        <span>Handcrafted<small>Fine Detailing</small></span>
                    </div>
                    <div class="utsav-pdp-trust-item">
                        <span class="utsav-pdp-trust-ico"><i class="bi bi-truck"></i></span>
                        <span>Fast Dispatch<small>Within 24 Hours</small></span>
                    </div>
                    <div class="utsav-pdp-trust-item">
                        <span class="utsav-pdp-trust-ico"><i class="bi bi-shield-check"></i></span>
                        <span>COD Available<small>100% Secure Pay</small></span>
                    </div>
                    <div class="utsav-pdp-trust-item">
                        <span class="utsav-pdp-trust-ico"><i class="bi bi-arrow-repeat"></i></span>
                        <span>Easy Returns<small>7-Day Policy</small></span>
                    </div>
                </div>

                {{-- Product Meta --}}
                <div class="utsav-pdp-meta-box">
                    <div class="utsav-pdp-meta-row">
                        <span class="utsav-pdp-meta-k">SKU</span>
                        <span class="utsav-pdp-meta-v">{{ $product->sku }}</span>
                    </div>
                    <div class="utsav-pdp-meta-row">
                        <span class="utsav-pdp-meta-k">Category</span>
                        <span class="utsav-pdp-meta-v">{{ $product->category->name }}</span>
                    </div>
                    <div class="utsav-pdp-meta-row">
                        <span class="utsav-pdp-meta-k">Availability</span>
                        <span class="utsav-pdp-meta-v">
                            @if($product->isInStock())
                                <span class="utsav-pdp-stock-ok"><i class="bi bi-check-circle-fill me-1"></i>In Stock</span>
                            @else
                                <span class="utsav-pdp-stock-no"><i class="bi bi-x-circle-fill me-1"></i>Out of Stock</span>
                            @endif
                        </span>
                    </div>
                    @if($product->tags)
                    <div class="utsav-pdp-meta-row">
                        <span class="utsav-pdp-meta-k">Tags</span>
                        <span class="utsav-pdp-meta-v">{{ implode(', ', $product->tags) }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Description & Reviews Tabs --}}
        <div class="row mt-4 mt-md-5">
            <div class="col-12">
                <div class="utsav-pdp-tabs-card">
                    <ul class="nav nav-tabs utsav-pdp-tabs" id="productTabs">
                        <li class="nav-item">
                            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#description">Description</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews">Reviews ({{ $product->reviews->count() }})</button>
                        </li>
                    </ul>
                    <div class="tab-content p-3 p-md-4">
                        <div class="tab-pane fade show active utsav-pdp-desc-body" id="description">
                            {!! $product->description ?? '<p class="text-muted mb-0">No description available.</p>' !!}
                        </div>
                        <div class="tab-pane fade" id="reviews">
                            @auth
                                <div class="utsav-pdp-review-form-box mb-4">
                                    <h5 class="fw-bold mb-3" style="color:#241406;">Write a Review</h5>
                                    <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Rating</label>
                                            <select name="rating" class="form-select" required>
                                                <option value="">Select Rating</option>
                                                <option value="5">&#9733;&#9733;&#9733;&#9733;&#9733; (5)</option>
                                                <option value="4">&#9733;&#9733;&#9733;&#9733;&#9734; (4)</option>
                                                <option value="3">&#9733;&#9733;&#9733;&#9734;&#9734; (3)</option>
                                                <option value="2">&#9733;&#9733;&#9734;&#9734;&#9734; (2)</option>
                                                <option value="1">&#9733;&#9734;&#9734;&#9734;&#9734; (1)</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Review Title</label>
                                            <input type="text" name="title" class="form-control" placeholder="Enter review title">
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Your Review</label>
                                            <textarea name="body" rows="4" class="form-control" placeholder="Write your review..." required></textarea>
                                        </div>
                                        <button class="utsav-filter-apply-btn px-4">Submit Review</button>
                                    </form>
                                </div>
                            @else
                                <div class="alert alert-light border mb-4">
                                    Please <a href="{{ route('login') }}" style="color:#9E6E24;font-weight:700;">login</a> to write a review.
                                </div>
                            @endauth

                            @forelse($product->reviews as $review)
                            <div class="d-flex gap-3 border-bottom pb-3 mb-3">
                                <img src="{{ $review->user->avatar_url }}" style="width:44px;height:44px;border-radius:50%;object-fit:cover;flex-shrink:0;" alt="{{ $review->user->name }}">
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-1">
                                        <strong style="font-size:.9rem;color:#241406;">{{ $review->user->name }}</strong>
                                        <span style="font-size:.76rem;color:#8A7760;">{{ $review->created_at->format('d M Y') }}</span>
                                    </div>
                                    <div class="utsav-pdp-stars my-1" style="font-size:.8rem;">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </div>
                                    @if($review->title)<div style="font-weight:600;font-size:.88rem;color:#241406;">{{ $review->title }}</div>@endif
                                    <p style="font-size:.87rem;color:#5E4D39;margin:4px 0 0;">{{ $review->body }}</p>
                                </div>
                            </div>
                            @empty
                            <p class="text-muted mb-0">No reviews yet. Be the first to review!</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Related Products --}}
        @if($related->count())
        <div class="mt-5">
            <div class="utsav-section-bar">
                <div class="utsav-section-bar-left">
                    <span class="utsav-eyebrow">You May Also Like</span>
                    <h2 class="utsav-section-heading">Related <span class="utsav-heading-gold">Pieces</span></h2>
                </div>
            </div>
            <div class="row g-2 g-sm-3 g-md-4">
                @foreach($related as $p)
                    @include('partials.product-card', ['product' => $p])
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

{{-- Mobile Sticky Bottom Purchase Bar --}}
@if($product->isInStock())
<div class="utsav-pdp-mob-bar d-md-none">
    <div class="utsav-pdp-mob-price">
        <small>Price</small>
        <strong id="mob-display-price">&#8377;{{ $fmtPrice($product->effective_price) }}</strong>
    </div>
    <button type="button" id="mob-add-to-cart" class="utsav-pdp-btn-cart" data-product-id="{{ $product->id }}">
        <i class="bi bi-bag-plus"></i>
        <span>Add</span>
    </button>
    <button type="button" id="mob-buy-now" class="utsav-pdp-btn-buy" data-product-id="{{ $product->id }}">
        <span>Buy Now</span>
    </button>
</div>
@endif

@endsection

{{-- Meta ViewContent (GTM dataLayer: view_item) --}}
@push('scripts')
    @inject('tracking', 'App\Services\TrackingService')
    @include('partials.tracking.datalayer-push', ['payload' => $tracking->viewItem($product)])
@endpush

@push('scripts')
<script>
const variants = @json($product->variants);
let selectedVariantId = null;

function formatInrShort(val) {
    const n = parseFloat(val);
    if (isNaN(n)) return val;
    return (n % 1 === 0) ? Math.round(n).toLocaleString('en-IN') : n.toFixed(2);
}

function changeImage(url, el) {
    document.getElementById('main-image').src = url;
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

function changeQty(delta) {
    const input = document.getElementById('qty-input');
    const max = parseInt(input.max || 99, 10);
    const cur = parseInt(input.value || 1, 10);
    if (delta > 0 && cur >= max) {
        input.value = max;
        if (typeof showToast === 'function') {
            showToast('Only ' + max + ' ' + (max === 1 ? 'piece' : 'pieces') + ' available in stock', 'warning');
        }
        return;
    }
    input.value = Math.min(max, Math.max(1, cur + delta));
}

document.getElementById('qty-input')?.addEventListener('change', function() {
    const max = parseInt(this.max || 99, 10);
    const val = parseInt(this.value || 1, 10);
    this.value = isNaN(val) ? 1 : Math.min(max, Math.max(1, val));
});

document.querySelectorAll('.variant-color-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.variant-color-btn').forEach(b => {
            b.classList.remove('active');
            b.innerHTML = '';
        });
        this.classList.add('active');
        this.innerHTML = '<i class="bi bi-check-lg"></i>';
        document.getElementById('selected-color').textContent = this.dataset.color;
        updateVariantPrice();
    });
});

document.querySelectorAll('.variant-size-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.variant-size-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('selected-size').textContent = this.dataset.size;
        updateVariantPrice();
    });
});

document.querySelectorAll('.variant-metal-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.variant-metal-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('selected-metal').textContent = this.dataset.metal;
        updateVariantPrice();
    });
});

document.querySelectorAll('.variant-purity-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.variant-purity-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        document.getElementById('selected-purity').textContent = this.dataset.purity;
        updateVariantPrice();
    });
});

function updateVariantPrice() {
    const color  = document.getElementById('selected-color')?.textContent;
    const size   = document.getElementById('selected-size')?.textContent;
    const metal  = document.getElementById('selected-metal')?.textContent;
    const purity = document.getElementById('selected-purity')?.textContent;

    const variant = variants.find(v =>
        (!color  || v.color === color) &&
        (!size   || v.size === size) &&
        (!metal  || v.metal === metal) &&
        (!purity || v.purity === purity)
    );

    if (variant) {
        selectedVariantId = variant.id;
        const price = variant.sale_price || variant.price || {{ $product->effective_price }};
        const formatted = '₹' + formatInrShort(price);
        document.getElementById('display-price').textContent = formatted;
        const mobPrice = document.getElementById('mob-display-price');
        if (mobPrice) mobPrice.textContent = formatted;

        ['main-add-to-cart', 'main-buy-now', 'mob-add-to-cart', 'mob-buy-now'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.dataset.variantId = variant.id;
        });

        if (variant.image_url) {
            const mainImg = document.getElementById('main-image');
            if (mainImg) mainImg.src = variant.image_url;
        }

        if ({{ $product->manage_stock ? 'true' : 'false' }} && variant.stock !== null && variant.stock !== undefined && parseInt(variant.stock, 10) > 0) {
            const qtyInput = document.getElementById('qty-input');
            if (qtyInput) {
                const vMax = parseInt(variant.stock, 10);
                qtyInput.max = vMax;
                if (parseInt(qtyInput.value || 1, 10) > vMax) qtyInput.value = vMax;
            }
        }
    }
}

updateVariantPrice();

function pdpAddToCart(btn, goToCheckout) {
    const productId = btn.dataset.productId;
    const variantId = btn.dataset.variantId || selectedVariantId || null;
    const qty = parseInt(document.getElementById('qty-input')?.value || 1, 10);
    $.post('{{ route("cart.add") }}', { product_id: productId, product_variant_id: variantId, quantity: qty })
        .done(res => {
            if (res.success) {
                $('#cart-count').text(res.count);
                $('#mobile-cart-count').text(res.count);
                $('#desktop-cart-count').text(res.count);
                if (window.pushTracking && res.tracking) { window.pushTracking(res.tracking); }
                if (goToCheckout) {
                    window.location.href = '{{ route("checkout.index") }}';
                    return;
                }
                const meta = {
                    title: @json($product->name),
                    image: document.getElementById('main-image')?.src || '',
                    price: document.getElementById('display-price')?.textContent || '',
                    ctaText: 'View Bag',
                    ctaUrl: '{{ route("cart.index") }}'
                };
                if (typeof flyToCart === 'function') flyToCart($(btn));
                showToast(res.message || 'Added to your bag', 'success', meta);
            }
        });
}

document.getElementById('main-add-to-cart')?.addEventListener('click', function(e) {
    e.preventDefault();
    pdpAddToCart(this, false);
});
document.getElementById('mob-add-to-cart')?.addEventListener('click', function(e) {
    e.preventDefault();
    pdpAddToCart(this, false);
});
document.getElementById('main-buy-now')?.addEventListener('click', function(e) {
    e.preventDefault();
    pdpAddToCart(this, true);
});
document.getElementById('mob-buy-now')?.addEventListener('click', function(e) {
    e.preventDefault();
    pdpAddToCart(this, true);
});
</script>
@endpush
