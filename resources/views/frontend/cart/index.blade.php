@extends('layouts.app')
@section('title', 'Shopping Bag')

@section('content')
@php
    $fmtPrice = fn($v) => ((float) $v == floor((float) $v)) ? number_format((float) $v, 0) : number_format((float) $v, 2);
    $giftThreshold = 999;
    $subtotalVal = (float) ($totals['subtotal'] ?? 0);
    $giftRemaining = max(0, $giftThreshold - $subtotalVal);
    $giftPercent = min(100, (int) round(($subtotalVal / $giftThreshold) * 100));
@endphp

<div class="breadcrumb-kkt">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}"><i class="bi bi-house-door-fill me-1"></i>Home</a>
                </li>
                <li class="breadcrumb-item active">Shopping Bag</li>
            </ol>
        </nav>
    </div>
</div>

<section class="utsav-cart-hero">
    <div class="container">
        <div class="utsav-cart-head">
            <div>
                <span class="utsav-eyebrow">Utsav By Shyamoraa &bull; Your Jewellery Bag</span>
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <h1 class="utsav-cart-title mb-0">Your Shopping <span class="utsav-heading-gold">Bag</span></h1>
                    @if($items->isNotEmpty())
                        <span class="utsav-cart-cnt-pill">{{ $items->sum('quantity') }} {{ Str::plural('Piece', $items->sum('quantity')) }}</span>
                    @endif
                </div>
                <p class="utsav-shop-sub mb-0 mt-1">
                    Handcrafted treasures reserved for you &mdash; review your bag &amp; checkout in seconds.
                </p>
            </div>
            @if($items->isNotEmpty())
            <a href="{{ route('shop') }}" class="utsav-view-all-link d-none d-sm-inline-flex">
                <i class="bi bi-arrow-left"></i>
                <span>Continue Shopping</span>
            </a>
            @endif
        </div>
    </div>
</section>

<section class="utsav-cart-section py-4">
    <div class="container">
        @if($items->isEmpty())
        <div class="utsav-cart-empty">
            <div class="utsav-cart-empty-ico"><i class="bi bi-bag-heart"></i></div>
            <h2 class="utsav-cart-empty-title">Your Shopping Bag is Empty</h2>
            <p class="utsav-cart-empty-sub">Looks like you haven&rsquo;t added any handcrafted treasures yet.</p>
            <a href="{{ route('shop') }}" class="utsav-cart-checkout-btn d-inline-flex px-4 w-auto text-decoration-none">
                <span>Explore Jewellery</span>
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        @else
        {{-- Free Gift ₹999 Progress Bar --}}
        <div class="utsav-cart-gift-bar mb-4 {{ $giftRemaining <= 0 ? 'is-unlocked' : '' }}">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="utsav-cart-gift-ico"><i class="bi bi-gift-fill"></i></span>
                    <div class="utsav-cart-gift-text">
                        @if($giftRemaining <= 0)
                            <strong>Congratulations!</strong> You&rsquo;ve unlocked a <strong>Free Jewellery Gift worth &#8377;&thinsp;499</strong>.
                        @else
                            Add <strong>&#8377;&thinsp;{{ $fmtPrice($giftRemaining) }}</strong> more to unlock a <strong>Free Jewellery Gift worth &#8377;&thinsp;499</strong>!
                        @endif
                    </div>
                </div>
                <span class="utsav-cart-gift-pill">{{ $giftRemaining <= 0 ? 'UNLOCKED' : $giftPercent . '%' }}</span>
            </div>
            <div class="utsav-cart-progress">
                <div class="utsav-cart-progress-fill" style="width: {{ $giftPercent }}%;"></div>
            </div>
        </div>

        <div class="row g-4 align-items-start">
            {{-- Cart Items --}}
            <div class="col-lg-8">
                <div class="utsav-cart-list">
                    @foreach($items as $item)
                    <div class="utsav-cart-item" id="cart-row-{{ $item->id }}">
                        <a href="{{ route('product.show', $item->product->slug) }}" class="utsav-cart-thumb">
                            <img src="{{ $item->product->thumbnail_url }}" alt="{{ $item->product->name }}"
                                 onerror="this.onerror=null;this.src='{{ base_public_url('assets/img/no-product.jpg') }}';">
                        </a>

                        <div class="utsav-cart-item-info">
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    @if($item->product->category)
                                        <span class="utsav-cart-item-cat">{{ $item->product->category->name }}</span>
                                    @endif
                                    <a href="{{ route('product.show', $item->product->slug) }}" class="utsav-cart-item-name">
                                        {{ $item->product->name }}
                                    </a>
                                    @if($item->productVariant)
                                        <div class="utsav-cart-item-var">{{ $item->productVariant->label }}</div>
                                    @endif
                                    <div class="utsav-cart-item-unit mt-1">
                                        &#8377;&thinsp;{{ $fmtPrice($item->effective_price) }}
                                        @if($item->product->sale_price && $item->product->sale_price < $item->product->price)
                                            <span class="utsav-cart-item-mrp">&#8377;&thinsp;{{ $fmtPrice($item->product->price) }}</span>
                                        @endif
                                        <small>each</small>
                                    </div>
                                </div>

                                <button type="button" onclick="removeCart({{ $item->id }})" class="utsav-cart-del-btn" title="Remove item" aria-label="Remove item">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>

                            <div class="utsav-cart-item-bottom mt-3">
                                <div class="utsav-cart-qty">
                                    <button type="button" onclick="updateCart({{ $item->id }}, {{ max(1, $item->quantity - 1) }})" aria-label="Decrease quantity">&minus;</button>
                                    <span id="qty-{{ $item->id }}">{{ $item->quantity }}</span>
                                    <button type="button" onclick="updateCart({{ $item->id }}, {{ $item->quantity + 1 }})" aria-label="Increase quantity">+</button>
                                </div>

                                <div class="utsav-cart-line-total" id="total-{{ $item->id }}">
                                    &#8377;&thinsp;{{ $fmtPrice($item->line_total) }}
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Coupon Card --}}
                <div class="utsav-cart-coupon-card mt-3 {{ session('coupon_code') ? 'is-applied' : '' }}">
                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="utsav-cart-coupon-ico"><i class="bi bi-ticket-perforated-fill"></i></span>
                            <div>
                                <div class="utsav-cart-coupon-lbl mb-0">Have a Coupon Code?</div>
                                <div class="utsav-cart-coupon-sub">Apply your promo code for instant festive savings</div>
                            </div>
                        </div>
                        @if(session('coupon_code'))
                            <span class="utsav-cart-coupon-badge">
                                <i class="bi bi-check-circle-fill me-1"></i>{{ strtoupper(session('coupon_code')) }} Applied
                            </span>
                        @endif
                    </div>

                    <div class="utsav-cart-coupon-bar">
                        <input type="text" id="coupon-input" class="form-control utsav-cart-coupon-input" placeholder="Enter coupon code" value="{{ session('coupon_code') }}">
                        <button type="button" onclick="applyCoupon()" class="utsav-cart-coupon-btn" id="apply-coupon-btn">
                            <i class="bi bi-stars me-1"></i>Apply
                        </button>
                        @if(session('coupon_code'))
                        <button type="button" onclick="removeCoupon()" class="utsav-cart-coupon-clear">Clear</button>
                        @endif
                    </div>
                    <div id="coupon-message" class="mt-2" style="font-size:.82rem;font-weight:700;"></div>

                    @php
                        $availableCoupons = \App\Models\Coupon::where('is_active', true)
                            ->orderByDesc('id')
                            ->get()
                            ->filter(fn($c) => $c->isValid())
                            ->take(4);
                    @endphp
                    @if($availableCoupons->count())
                    <div class="utsav-cart-avail-coupons mt-2">
                        <span class="utsav-cart-avail-lbl">Available Offers:</span>
                        @foreach($availableCoupons as $cItem)
                            <button type="button"
                                    class="utsav-cart-avail-chip {{ strtoupper((string) session('coupon_code')) === strtoupper($cItem->code) ? 'is-active' : '' }}"
                                    onclick="document.getElementById('coupon-input').value='{{ $cItem->code }}';applyCoupon();">
                                <span class="utsav-cart-avail-code">{{ $cItem->code }}</span>
                                <span class="utsav-cart-avail-off">
                                    {{ $cItem->type === 'percentage' ? rtrim(rtrim((string) $cItem->value, '0'), '.') . '% OFF' : '₹ ' . rtrim(rtrim((string) $cItem->value, '0'), '.') . ' OFF' }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                    @endif
                </div>
            </div>

            {{-- Order Summary --}}
            <div class="col-lg-4">
                @php
                    $mrpSavings = $items->sum(function ($it) {
                        $orig = (float) ($it->product->price ?? 0);
                        $eff = (float) ($it->effective_price ?? 0);
                        return $orig > $eff ? ($orig - $eff) * (int) $it->quantity : 0;
                    });
                    $totalSaved = $mrpSavings + (float) ($totals['discount'] ?? 0);
                @endphp
                <div class="utsav-cart-summary-card">
                    <div class="utsav-cart-summary-head">
                        <h6><i class="bi bi-bag-check me-2"></i>Order Summary</h6>
                        <span class="utsav-cart-sum-count">{{ $items->sum('quantity') }} {{ Str::plural('Item', $items->sum('quantity')) }}</span>
                    </div>
                    <div class="utsav-cart-summary-body">
                        <div id="cart-summary">
                            <div class="utsav-cart-sum-row">
                                <span>Subtotal</span>
                                <strong>&#8377;&thinsp;{{ $fmtPrice($totals['subtotal']) }}</strong>
                            </div>
                            @if($totals['discount'] > 0)
                            <div class="utsav-cart-sum-row">
                                <span>Coupon Discount</span>
                                <strong style="color:#16794C;">&minus;&#8377;&thinsp;{{ $fmtPrice($totals['discount']) }}</strong>
                            </div>
                            @endif
                            <div class="utsav-cart-sum-row">
                                <span>Shipping</span>
                                @if($totals['shippingCharge'] > 0)
                                    <strong>&#8377;&thinsp;{{ $fmtPrice($totals['shippingCharge']) }}</strong>
                                @else
                                    <span class="utsav-cart-free-ship"><i class="bi bi-truck me-1"></i>Free</span>
                                @endif
                            </div>
                            @if($giftRemaining <= 0)
                            <div class="utsav-cart-sum-row">
                                <span>Surprise Gift (&#8377;&thinsp;499)</span>
                                <span class="utsav-cart-free-ship"><i class="bi bi-gift-fill me-1"></i>Free</span>
                            </div>
                            @endif

                            <div class="utsav-cart-total-box mb-3">
                                <div>
                                    <span class="utsav-cart-total-lbl">Total Payable</span>
                                    <small class="utsav-cart-total-tax">Inclusive of all taxes</small>
                                </div>
                                <strong class="utsav-cart-total-amt">&#8377;&thinsp;{{ $fmtPrice($totals['total']) }}</strong>
                            </div>

                            @if($totalSaved > 0)
                            <div class="utsav-cart-save-banner mb-3">
                                <i class="bi bi-patch-check-fill"></i>
                                <span>You save <strong>&#8377;&thinsp;{{ $fmtPrice($totalSaved) }}</strong> on this order!</span>
                            </div>
                            @endif
                        </div>

                        <a href="{{ route('checkout.index') }}" class="utsav-cart-checkout-btn">
                            <span>Proceed to Checkout</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="{{ route('shop') }}" class="utsav-cart-cont-btn mt-2">
                            Continue Shopping
                        </a>

                        <div class="utsav-cart-trust-note mt-3">
                            <span><i class="bi bi-shield-check"></i> Secure Pay</span>
                            <span><i class="bi bi-credit-card-2-front"></i> UPI &amp; Cards</span>
                            <span><i class="bi bi-arrow-repeat"></i> Easy Returns</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>

{{-- Mobile Sticky Checkout Bar --}}
@if($items->isNotEmpty())
<div class="utsav-cart-mob-bar d-lg-none">
    <div>
        <small>Total Payable</small>
        <strong>&#8377;&thinsp;{{ $fmtPrice($totals['total']) }}</strong>
    </div>
    <a href="{{ route('checkout.index') }}" class="utsav-cart-checkout-btn">
        <span>Checkout</span>
        <i class="bi bi-arrow-right"></i>
    </a>
</div>
@endif

@endsection

@push('scripts')
<script>
function updateCart(id, qty) {
    $.ajax({ url: '{{ url("cart") }}/' + id, method: 'PATCH', data: { quantity: qty } })
        .done(res => {
            if (res.success) {
                const qEl = document.getElementById('qty-' + id);
                if (qEl) qEl.textContent = qty;
                location.reload();
            }
        });
}

function removeCart(id) {
    $.ajax({ url: '{{ url("cart") }}/' + id, method: 'DELETE' })
        .done(res => {
            if (res.success) {
                document.getElementById('cart-row-' + id)?.remove();
                $('#cart-count').text(res.count);
                $('#mobile-cart-count').text(res.count);
                $('#desktop-cart-count').text(res.count);
                location.reload();
            }
        });
}

function launchCouponFireworks() {
    const canvas = document.createElement('canvas');
    canvas.style.cssText = 'position:fixed;inset:0;width:100vw;height:100vh;z-index:99999;pointer-events:none;';
    document.body.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    canvas.width = window.innerWidth * dpr;
    canvas.height = window.innerHeight * dpr;
    ctx.scale(dpr, dpr);

    const W = window.innerWidth;
    const H = window.innerHeight;
    const colors = ['#F3D9A4', '#FFD700', '#C8963E', '#25D366', '#FF6B6B', '#FF9F43', '#FFFFFF', '#A29BFE'];
    const particles = [];

    function burst(cx, cy, count) {
        for (let i = 0; i < count; i++) {
            const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.25;
            const speed = 2.5 + Math.random() * 6.5;
            particles.push({
                x: cx,
                y: cy,
                vx: Math.cos(angle) * speed,
                vy: Math.sin(angle) * speed - 1.2,
                size: 2.5 + Math.random() * 3.5,
                color: colors[Math.floor(Math.random() * colors.length)],
                alpha: 1,
                decay: 0.012 + Math.random() * 0.012,
                gravity: 0.09,
                isSpark: Math.random() > 0.35
            });
        }
    }

    burst(W * 0.25, H * 0.32, 65);
    burst(W * 0.75, H * 0.28, 65);
    setTimeout(() => burst(W * 0.5, H * 0.24, 85), 240);
    setTimeout(() => burst(W * 0.35, H * 0.42, 60), 520);
    setTimeout(() => burst(W * 0.65, H * 0.38, 60), 720);

    let animId;
    function tick() {
        ctx.clearRect(0, 0, W, H);
        for (let i = particles.length - 1; i >= 0; i--) {
            const p = particles[i];
            p.x += p.vx;
            p.y += p.vy;
            p.vy += p.gravity;
            p.vx *= 0.985;
            p.alpha -= p.decay;
            if (p.alpha <= 0) {
                particles.splice(i, 1);
                continue;
            }
            ctx.save();
            ctx.globalAlpha = p.alpha;
            ctx.fillStyle = p.color;
            ctx.beginPath();
            if (p.isSpark) {
                ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            } else {
                ctx.rect(p.x, p.y, p.size * 1.6, p.size * 0.9);
            }
            ctx.fill();
            ctx.restore();
        }
        if (particles.length > 0) {
            animId = requestAnimationFrame(tick);
        } else {
            cancelAnimationFrame(animId);
            canvas.remove();
        }
    }
    tick();
}

function launchCouponClearEffect() {
    const clearBtn = document.querySelector('.utsav-cart-coupon-clear');
    const badge = document.querySelector('.utsav-cart-coupon-badge');
    const card = document.querySelector('.utsav-cart-coupon-card');
    const originEl = badge || clearBtn || card;
    const rect = originEl ? originEl.getBoundingClientRect() : { left: window.innerWidth / 2, top: window.innerHeight / 2, width: 0, height: 0 };

    if (badge) {
        badge.style.transition = 'transform 0.38s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.35s ease';
        badge.style.transform = 'scale(0.72) translateY(-8px)';
        badge.style.opacity = '0';
    }
    if (card) {
        card.style.transition = 'transform 0.35s ease, box-shadow 0.35s ease';
        card.style.transform = 'scale(0.99)';
        setTimeout(() => { card.style.transform = 'scale(1)'; }, 300);
    }

    // Floating animated heartbreak only (no card/modal)
    if (!document.getElementById('utsav-sad-anim-style')) {
        const st = document.createElement('style');
        st.id = 'utsav-sad-anim-style';
        st.textContent = `
            @keyframes utsavHeartPopFade {
                0% { opacity: 0; transform: translate(-50%, -50%) scale(0.4); }
                25% { opacity: 1; transform: translate(-50%, -52%) scale(1.15); }
                55% { opacity: 1; transform: translate(-50%, -56%) scale(1); }
                100% { opacity: 0; transform: translate(-50%, -72%) scale(0.88); }
            }
            @keyframes utsavSplitLeft {
                0%, 20% { transform: translate(0, 0) rotate(0deg); }
                55% { transform: translate(-4.2px, 2px) rotate(-10deg); }
                100% { transform: translate(-5.5px, 4px) rotate(-14deg); }
            }
            @keyframes utsavSplitRight {
                0%, 20% { transform: translate(0, 0) rotate(0deg); }
                55% { transform: translate(4.2px, 2px) rotate(10deg); }
                100% { transform: translate(5.5px, 4px) rotate(14deg); }
            }
        `;
        document.head.appendChild(st);
    }

    const existingEmo = document.getElementById('utsav-emotional-coupon-msg');
    if (existingEmo) existingEmo.remove();
    const emoBox = document.createElement('div');
    emoBox.id = 'utsav-emotional-coupon-msg';
    emoBox.style.cssText = 'position:fixed;left:50%;top:45%;transform:translate(-50%,-50%);z-index:100000;pointer-events:none;filter:drop-shadow(0 14px 28px rgba(190,18,60,0.38));animation:utsavHeartPopFade 1.15s cubic-bezier(0.22,1,0.36,1) forwards;';
    emoBox.innerHTML = `
        <svg width="88" height="88" viewBox="0 0 24 24" fill="none" style="overflow:visible;">
            <g style="transform-origin:11px 13px;animation:utsavSplitLeft 1.1s cubic-bezier(0.22,1,0.36,1) forwards;">
                <path d="M12 6.2C11.4 5.2 10.3 4.5 8.8 4.5C6.1 4.5 4 6.6 4 9.5C4 14.8 10.6 19.6 11.7 20.4L11.2 15.2L12.9 12.1L10.4 10.1L12 6.2Z" fill="url(#utsavRubyL)"/>
            </g>
            <g style="transform-origin:13px 13px;animation:utsavSplitRight 1.1s cubic-bezier(0.22,1,0.36,1) forwards;">
                <path d="M12.4 6.2C13 5.2 14.1 4.5 15.6 4.5C18.1 4.5 20 6.6 20 9.5C20 14.8 13.4 19.6 12.3 20.4L11.8 15.2L13.5 12.1L11 10.1L12.4 6.2Z" fill="url(#utsavRubyR)"/>
            </g>
            <defs>
                <linearGradient id="utsavRubyL" x1="4" y1="4.5" x2="12.5" y2="20.4" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#FB7185"/>
                    <stop offset="100%" stop-color="#BE123C"/>
                </linearGradient>
                <linearGradient id="utsavRubyR" x1="11.5" y1="4.5" x2="20" y2="20.4" gradientUnits="userSpaceOnUse">
                    <stop offset="0%" stop-color="#F43F5E"/>
                    <stop offset="100%" stop-color="#9F1239"/>
                </linearGradient>
            </defs>
        </svg>
    `;
    document.body.appendChild(emoBox);

    const canvas = document.createElement('canvas');
    canvas.style.cssText = 'position:fixed;inset:0;width:100vw;height:100vh;pointer-events:none;z-index:99999;';
    document.body.appendChild(canvas);
    const ctx = canvas.getContext('2d');
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    canvas.width = window.innerWidth * dpr;
    canvas.height = window.innerHeight * dpr;
    ctx.scale(dpr, dpr);

    const cx = rect.left + rect.width / 2;
    const cy = rect.top + rect.height / 2;
    const colors = ['#E11D48', '#FB7185', '#FDA4AF', '#BE123C', '#D4AF37'];
    const particles = Array.from({ length: 36 }, () => {
        const angle = -Math.PI + Math.random() * Math.PI * 2;
        const speed = 1.2 + Math.random() * 3.6;
        return {
            x: cx + (Math.random() - 0.5) * Math.max(40, rect.width * 0.7),
            y: cy + (Math.random() - 0.5) * 14,
            vx: Math.cos(angle) * speed,
            vy: Math.sin(angle) * speed - 1.4,
            size: 2.5 + Math.random() * 3.8,
            alpha: 1,
            decay: 0.013 + Math.random() * 0.012,
            color: colors[Math.floor(Math.random() * colors.length)]
        };
    });

    function tick() {
        ctx.clearRect(0, 0, window.innerWidth, window.innerHeight);
        let alive = false;
        for (const p of particles) {
            if (p.alpha <= 0) continue;
            alive = true;
            p.x += p.vx;
            p.y += p.vy;
            p.vy += 0.06;
            p.vx *= 0.98;
            p.alpha -= p.decay;
            ctx.save();
            ctx.globalAlpha = Math.max(0, p.alpha);
            ctx.fillStyle = p.color;
            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fill();
            ctx.restore();
        }
        if (alive) {
            requestAnimationFrame(tick);
        } else {
            canvas.remove();
        }
    }
    requestAnimationFrame(tick);
}

function removeCoupon() {
    $.ajax({ url: '{{ route("cart.coupon.remove") }}', method: 'DELETE' })
        .done(() => {
            const inp = document.getElementById('coupon-input');
            if (inp) inp.value = '';
            document.querySelectorAll('.utsav-cart-avail-chip.is-active').forEach(el => el.classList.remove('is-active'));
            const msgEl = document.getElementById('coupon-message');
            if (msgEl) msgEl.innerHTML = '<span style="color:#8C5A2B;font-weight:500;">Savings removed — tap an offer anytime to bring the sparkle back.</span>';
            launchCouponClearEffect();
            if (typeof showToast === 'function') showToast('Your festive savings slipped away.', 'warning');
            setTimeout(() => location.reload(), 1150);
        });
}

function applyCoupon() {
    const code = document.getElementById('coupon-input').value.trim();
    if (!code) return;
    $.post('{{ route("cart.coupon.apply") }}', { coupon_code: code })
        .done(res => {
            const el = document.getElementById('coupon-message');
            el.style.color = res.success ? '#16794C' : '#C93B3B';
            el.textContent = res.message;
            if (res.success) {
                launchCouponFireworks();
                if (typeof showToast === 'function') {
                    showToast(res.message || 'Coupon applied! Enjoy your festive discount.', 'success');
                }
                setTimeout(() => location.reload(), 1700);
            }
        });
}
</script>
@endpush
