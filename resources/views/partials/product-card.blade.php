<div class="col-xl-3 col-lg-4 col-md-4 col-6">
    <div class="product-card utsav-jewel-card">
        <div class="card-img-wrapper">
            <a href="{{ route('product.show', $product->slug) }}" class="d-block w-100 h-100">
                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" loading="lazy"
                    onerror="this.onerror=null;this.src='{{ base_public_url('assets/img/no-product.jpg') }}';">
            </a>

            {{-- Top-Right Wishlist & Quick View --}}
            <div class="utsav-card-actions">
                @php $wished = auth()->check() && auth()->user()->wishlists()->where('product_id', $product->id)->exists(); @endphp
                <button class="utsav-wish-btn btn-wishlist {{ $wished ? 'wishlisted' : '' }}"
                    data-product-id="{{ $product->id }}" title="Wishlist" aria-label="Wishlist">
                    <i class="bi bi-heart{{ $wished ? '-fill' : '' }}"></i>
                </button>
                <a href="{{ route('product.show', $product->slug) }}" class="utsav-qv-btn" title="Quick View" aria-label="Quick View">
                    <i class="bi bi-eye"></i>
                </a>
            </div>
        </div>

        <div class="card-body utsav-jewel-body">
            <div class="product-category utsav-jewel-cat">{{ $product->category->name ?? 'Jewellery' }}</div>

            <a href="{{ route('product.show', $product->slug) }}" class="text-decoration-none">
                <div class="product-title utsav-jewel-title">{{ $product->name }}</div>
            </a>

            @if ($product->reviews->count() > 0)
                <div class="utsav-rating-inline">
                    <i class="bi bi-star-fill"></i>
                    <span class="utsav-rating-val">{{ number_format($product->avg_rating, 1) }}</span>
                    <span class="utsav-rating-cnt">({{ $product->reviews->count() }} {{ Str::plural('review', $product->reviews->count()) }})</span>
                </div>
            @endif

            <div class="utsav-price-row">
                <span class="price-current">&#8377;&thinsp;{{ number_format($product->effective_price, 0) }}</span>
                @if ($product->sale_price && $product->sale_price < $product->price)
                    <span class="price-original">&#8377;&thinsp;{{ number_format($product->price, 0) }}</span>
                @endif
            </div>

            <div class="mt-auto pt-2">
                @if ($product->isInStock())
                    @php
                        $inCartQty = (int) optional(app(\App\Services\CartService::class)->getItems()->firstWhere('product_id', $product->id))->quantity;
                    @endphp
                    <div class="utsav-card-cta-row">
                        <button type="button" class="utsav-bag-icon-btn btn-add-to-cart" data-product-id="{{ $product->id }}"
                            title="Add to Bag" aria-label="Add to Bag">
                            <i class="bi bi-bag"></i>
                            <span class="utsav-bag-mini-badge {{ $inCartQty > 0 ? '' : 'd-none' }}" data-product-badge="{{ $product->id }}">{{ $inCartQty }}</span>
                        </button>
                        <button type="button" class="utsav-bag-cta btn-buy-now" data-product-id="{{ $product->id }}"
                            title="Buy Now" aria-label="Buy Now">
                            <span>Buy Now</span>
                        </button>
                    </div>
                @else
                    <button class="utsav-bag-cta is-soldout" disabled>Sold Out</button>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    :root {
        --kkt-green: #573701;
        --kkt-green-dark: #a87110;
        --kkt-navy: #16263A;
        --kkt-gold: #E0A93C;
        --kkt-muted: #8A94A0;
        --kkt-border: #EEF2F5;
    }

    /* ===== CARD SHELL ===== */
    .product-card {
        position: relative;
        background: #fff;
        border: 1px solid #E3EAE7;
        border-radius: 22px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        box-shadow:
            0 1px 2px rgba(16, 40, 34, .05),
            0 12px 28px rgba(16, 40, 34, .08);
        transition: transform .4s cubic-bezier(.25, .8, .25, 1),
            box-shadow .4s cubic-bezier(.25, .8, .25, 1),
            border-color .4s ease;
    }

    /* accent top strip — always visible, brightens on hover */
    .product-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        opacity: .55;
        transition: opacity .35s ease;
        z-index: 3;
    }

    .product-card:hover::before {
        opacity: 1;
    }

    .product-card:hover {
        transform: translateY(-12px);
        border-color: var(--kkt-green);
        box-shadow:
            0 4px 8px rgba(16, 40, 34, .08),
            0 36px 60px rgba(16, 40, 34, .20),
            0 0 0 5px rgba(14, 107, 79, .10);
    }

    .product-card:hover {
        transform: translateY(-10px);
        border-color: var(--kkt-green);
        box-shadow:
            0 2px 4px rgba(16, 40, 34, .05),
            0 30px 50px rgba(16, 40, 34, .16),
            0 0 0 4px rgba(14, 107, 79, .06);
    }

    /* ===== IMAGE (photo-cover, uniform across all cards) ===== */
    .card-img-wrapper {
        position: relative;
        aspect-ratio: 1 / 1;
        overflow: hidden;
        background: #f1f5f3;
    }

    .card-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        transition: transform .5s cubic-bezier(.25, .8, .25, 1), filter .5s ease;
        filter: saturate(1.04) contrast(1.02);
    }

    .product-card:hover .card-img-wrapper img {
        transform: scale(1.08);
    }

    .card-img-wrapper::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, rgba(14, 107, 79, 0) 60%, rgba(10, 40, 30, .12) 100%);
        pointer-events: none;
        z-index: 1;
    }

    .card-img-wrapper::after {
        content: "";
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 30% 15%, rgba(255, 255, 255, .18), transparent 45%);
        pointer-events: none;
        z-index: 1;
    }

    /* ===== BADGES ===== */
    .card-badges {
        position: absolute;
        top: 12px;
        left: 12px;
        display: flex;
        flex-direction: column;
        gap: 6px;
        z-index: 2;
    }

    .badge-pill {
        font-size: .65rem;
        font-weight: 700;
        padding: 5px 11px;
        border-radius: 20px;
        letter-spacing: .3px;
        box-shadow: 0 3px 8px rgba(0, 0, 0, .1);
    }

    .badge-new {
        background: var(--kkt-green-dark);
        color: #fff;
    }

    .badge-discount {
        background: linear-gradient(135deg, #F0C063, var(--kkt-gold));
        color: #5c3d05;
    }

    .badge-out {
        background: #fff;
        color: #d23c3c;
        border: 1px solid #f1c6c6;
    }

    /* ===== OVERLAY ACTIONS ===== */
    .overlay-actions {
        position: absolute;
        top: 12px;
        right: 12px;
        display: flex;
        flex-direction: column;
        gap: 8px;
        opacity: 0;
        transform: translateX(8px);
        transition: opacity .3s ease, transform .3s ease;
        z-index: 2;
    }

    .product-card:hover .overlay-actions {
        opacity: 1;
        transform: translateX(0);
    }

    .overlay-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .9);
        backdrop-filter: blur(6px);
        border: 1px solid var(--kkt-border);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--kkt-green-dark);
        box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
        transition: all .25s ease;
    }

    .overlay-btn:hover {
        background: var(--kkt-green-dark);
        color: #fff;
        border-color: var(--kkt-green-dark);
        transform: scale(1.08);
    }

    .btn-wishlist.wishlisted {
        background: #d6336c;
        color: #fff;
        border-color: #d6336c;
    }

    /* ===== BODY ===== */
    .card-body {
        padding: 14px 16px 16px;
        display: flex;
        flex-direction: column;
        gap: 2px;
        flex: 1;
        transition: transform .3s ease;
    }

    .product-card:hover .card-body {
        transform: translateY(-2px);
    }

    .product-category {
        font-size: .66rem;
        color: var(--kkt-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.1px;
        margin-bottom: 2px;
        transition: color .3s ease;
    }

    .product-title {
        font-size: .95rem;
        font-weight: 600;
        color: var(--kkt-navy);
        line-height: 1.4;
        margin-bottom: 6px;
        letter-spacing: -.1px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color .25s ease;
    }

    .product-title:hover {
        color: var(--kkt-green);
    }

    .product-rating {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 6px;
    }

    .stars {
        color: var(--kkt-gold);
        font-size: .7rem;
    }

    .rating-count {
        font-size: .72rem;
        color: var(--kkt-muted);
    }

    .card-footer-row {
        margin-top: 6px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 10px;
        border-top: 1px solid var(--kkt-border);
    }

    .price-block {
        display: flex;
        flex-direction: column;
        gap: 1px;
    }

    .price-current {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--kkt-green);
        letter-spacing: -.2px;
    }

    .price-original {
        font-size: .76rem;
        font-weight: 300;
        color: var(--kkt-muted);
        text-decoration: line-through;
    }

    .sold-out-text {
        font-size: .75rem;
        color: #d23c3c;
        font-weight: 600;
    }

    /* ===== ADD TO CART BUTTON (W2 - Bag Style with Badge) ===== */
    .btn-add-cart {
        position: relative;
        width: 42px;
        height: 42px;
        border-radius: 14px;
        border: none;
        background: linear-gradient(135deg, #573701, var(--kkt-green-dark));
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        box-shadow: 0 6px 14px rgba(87, 55, 1, .26);
        transition: transform .3s cubic-bezier(.25, .8, .25, 1), box-shadow .3s ease, background .3s ease;
    }

    .cart-bag-badge {
        position: absolute;
        top: -6px;
        right: -6px;
        min-width: 19px;
        height: 19px;
        padding: 0 5px;
        border-radius: 999px;
        background: #a87110;
        color: #fff;
        border: 2px solid #fff;
        font-size: 0.68rem;
        font-weight: 700;
        line-height: 15px;
        text-align: center;
        box-shadow: 0 2px 6px rgba(87, 55, 1, .28);
    }

    .btn-add-cart:hover {
        transform: translateY(-3px) scale(1.06);
        box-shadow: 0 10px 22px rgba(255, 255, 255, 0.42), 0 0 0 6px rgba(3, 54, 39, 0.1);
        background: linear-gradient(135deg, #663e36, #573701);
    }

    .btn-add-cart:active {
        transform: translateY(-1px) scale(.98);
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 575px) {
        .card-body {
            padding: 12px 12px 14px;
        }

        .product-title {
            font-size: .86rem;
        }

        .price-current {
            font-size: .92rem;
        }

        .btn-add-cart {
            width: 36px !important;
            height: 36px !important;
            border-radius: 14px;
        }

        .overlay-btn {
            width: 30px;
            height: 30px;
        }
    }

    @media (hover: none) {
        .overlay-actions {
            opacity: 1;
            transform: none;
        }
    }
</style>
