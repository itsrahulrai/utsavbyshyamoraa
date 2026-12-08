<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) - {{ setting('site_tagline', 'Premium Shopping') }}</title>
    <meta name="description" content="@yield('meta_description', setting('meta_description', ''))">
    <meta name="keywords" content="@yield('meta_keywords', setting('meta_keywords', ''))">

    {{-- Open Graph --}}
    <meta property="og:title" content="@yield('og_title', config('app.name'))">
    <meta property="og:description" content="@yield('og_description', '')">
    <meta property="og:image" content="@yield('og_image', asset('images/og-default.jpg'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    {{-- Favicon --}}
    <link rel="icon"
        href="{{ setting('site_favicon') ? asset('storage/' . setting('site_favicon')) : asset('images/favicon.png') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">


    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">

    {{-- Custom CSS --}}
    <link rel="stylesheet" href="{{ base_public_url('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ base_public_url('assets/css/utsav-redesign.css') }}?v=50">
    @stack('styles')
</head>

<body>

    @php
    $categories = \App\Models\Category::with(['subcategories' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order')->orderBy('name');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    $__topOffers = json_decode(setting('offer_bar_items', '[]'), true) ?: [];
    $__topOfferText = (!empty($__topOffers[0]['text']))
        ? $__topOffers[0]['text']
        : 'Shop 999 and Get a Free Gift Worth 499';
    $__topOfferLink = $__topOffers[0]['link'] ?? null;
@endphp

    {{-- TIER 1: Single Sharp Luxury Top Bar --}}
    <div class="premium-topbar">
        <div class="container d-flex align-items-center justify-content-between gap-2">
            <div class="topbar-right">
                <a href="https://www.facebook.com/profile.php?id=61590962971380&mibextid=wwXIfr&rdid=U2CL5MpuAPtaJTzd&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F1Mx1H8gVg1%2F%3Fmibextid%3DwwXIfr#"
                   target="_blank" rel="noopener noreferrer" aria-label="Visit our Facebook profile">
                    <i class="bi bi-facebook"></i>
                </a>
                <a href="https://www.instagram.com/utsavbyshyamoraa" target="_blank" rel="noopener noreferrer" aria-label="Visit our Instagram">
                    <i class="bi bi-instagram"></i>
                </a>
                <a href="https://www.youtube.com/@utsavbyshyamoraa" target="_blank" rel="noopener noreferrer" aria-label="Visit our YouTube channel">
                    <i class="bi bi-youtube"></i>
                </a>
            </div>

            <div class="topbar-center text-center text-truncate">
                <i class="bi bi-gift-fill me-1 topbar-gift-icon"></i>
                @if ($__topOfferLink)
                    <a href="{{ $__topOfferLink }}" class="topbar-offer-link">{{ $__topOfferText }}</a>
                @else
                    <span>{{ $__topOfferText }}</span>
                @endif
            </div>

            <div class="topbar-left">
                @if (setting('site_phone'))
                    <a href="tel:{{ setting('site_phone') }}">
                        <i class="bi bi-telephone-fill"></i>
                        <span class="d-none d-sm-inline">{{ setting('site_phone') }}</span>
                    </a>
                @elseif (setting('site_email'))
                    <a href="mailto:{{ setting('site_email') }}">
                        <i class="bi bi-envelope-fill"></i>
                        <span class="d-none d-sm-inline">{{ setting('site_email') }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- TIER 2 & 3: Main Header + Category Row --}}
    <header class="utsav-header-wrapper sticky-top">
        {{-- TIER 2: Logo + Search + Action Icons --}}
        <div class="utsav-header-main">
            <div class="container d-flex align-items-center justify-content-between gap-3">
                {{-- LOGO + BRAND WORDMARK --}}
                <a class="navbar-brand d-flex align-items-center m-0 flex-shrink-0 utsav-brand-lockup" href="{{ route('home') }}">
                    @if (setting('site_logo'))
                        <img src="{{ asset('public/storage/' . setting('site_logo')) }}" alt="{{ config('app.name') }}" class="utsav-brand-crest">
                    @endif
                    <span class="utsav-brand-sep d-none d-sm-inline-block" aria-hidden="true"></span>
                    <span class="utsav-brand-text d-none d-sm-flex flex-column">
                        <span class="utsav-brand-name">UTSAV</span>
                        <span class="utsav-brand-sub">BY SHYAMORAA</span>
                    </span>
                </a>

                {{-- DESKTOP SEARCH BAR --}}
                <form action="{{ route('search') }}" method="GET" class="utsav-search-form d-none d-lg-block flex-grow-1 mx-lg-4">
                    <div class="utsav-search-box">
                        <i class="bi bi-search utsav-search-icon"></i>
                        <input type="text"
                               name="q"
                               id="search-input"
                               value="{{ request('q') }}"
                               placeholder="Search for Necklaces, Earrings, Bangles, Rings..."
                               autocomplete="off"
                               class="utsav-search-input">
                        <button type="submit" class="utsav-search-submit" aria-label="Search">
                            <i class="bi bi-arrow-right"></i>
                        </button>
                    </div>
                    <div id="search-results-dropdown" class="utsav-search-dropdown d-none"></div>
                </form>

                {{-- DESKTOP RIGHT ACTIONS --}}
                <div class="d-none d-lg-flex align-items-center gap-3 flex-shrink-0">
                    <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}"
                       class="utsav-action-item" title="Wishlist" aria-label="Wishlist">
                        <span class="utsav-icon-btn"><i class="bi bi-heart"></i></span>
                        <span class="utsav-action-label">Wishlist</span>
                    </a>

                    @auth
                        <div class="dropdown">
                            <button class="utsav-action-item dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Account" aria-label="Account">
                                <span class="utsav-icon-btn"><i class="bi bi-person"></i></span>
                                <span class="utsav-action-label">{{ Auth::user()->name ? Str::words(Auth::user()->name, 1, '') : 'Account' }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border" style="border-radius:14px;border-color:#e8ddd0!important;">
                                <li class="px-3 py-2 border-bottom" style="font-size:.82rem;color:#6e6254;">
                                    Signed in as <strong style="color:#4A2E0B;">{{ Auth::user()->name ? Str::words(Auth::user()->name, 1, '') : Auth::user()->phone }}</strong>
                                </li>
                                <li><a class="dropdown-item py-2" href="{{ route('account.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('account.orders') }}"><i class="bi bi-box me-2"></i>Orders</a></li>
                                <li><a class="dropdown-item py-2" href="{{ route('account.profile') }}"><i class="bi bi-person me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger py-2"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <div class="dropdown">
                            <button class="utsav-action-item dropdown-toggle" type="button" data-bs-toggle="dropdown" title="Login / Sign Up" aria-label="Login / Sign Up">
                                <span class="utsav-icon-btn"><i class="bi bi-person"></i></span>
                                <span class="utsav-action-label">Sign In</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border" style="border-radius:14px;border-color:#e8ddd0!important;min-width:180px;">
                                <li><a class="dropdown-item py-2 fw-600" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right me-2"></i>Login</a></li>
                                <li><a class="dropdown-item py-2 fw-600" href="{{ route('register') }}"><i class="bi bi-person-plus me-2"></i>Join &amp; Shop</a></li>
                            </ul>
                        </div>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="utsav-action-item" title="Bag" aria-label="Bag">
                        <span class="utsav-icon-btn position-relative">
                            <i class="bi bi-bag"></i>
                            <span class="cart-badge utsav-header-badge" id="desktop-cart-count">
                                {{ app(\App\Services\CartService::class)->count() }}
                            </span>
                        </span>
                        <span class="utsav-action-label">Bag</span>
                    </a>
                </div>

                {{-- MOBILE RIGHT ACTIONS --}}
                <div class="d-flex d-lg-none align-items-center gap-2">
                    <a href="{{ route('cart.index') }}" class="utsav-icon-btn position-relative" title="Cart" aria-label="Cart">
                        <i class="bi bi-bag"></i>
                        <span class="cart-badge utsav-header-badge" id="mobile-cart-count">
                            {{ app(\App\Services\CartService::class)->count() }}
                        </span>
                    </a>
                    <button class="navbar-toggler border-0 p-2" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
        </div>

        {{-- TIER 3: Desktop Category & Navigation Row --}}
        <nav class="utsav-nav-row d-none d-lg-block" aria-label="Main Navigation">
            <div class="container">
                <ul class="utsav-nav-list">
                    @foreach ($categories as $cat)
                        <li class="utsav-nav-item {{ $cat->subcategories->count() ? 'has-sub' : '' }}">
                            <a href="{{ route('shop.category', $cat->slug) }}" class="utsav-nav-link">
                                <span>{{ $cat->name }}</span>
                                @if($cat->subcategories->count())
                                    <i class="bi bi-chevron-down utsav-nav-caret"></i>
                                @endif
                            </a>
                            @if($cat->subcategories->count())
                                <div class="utsav-cat-dropdown {{ $cat->subcategories->count() > 5 ? 'is-wide' : '' }}">
                                    <div class="utsav-cat-dd-head">
                                        <span>{{ $cat->name }}</span>
                                        <a href="{{ route('shop.category', $cat->slug) }}">View All <i class="bi bi-arrow-right-short"></i></a>
                                    </div>
                                    <ul class="utsav-mega-sublist {{ $cat->subcategories->count() > 5 ? 'two-col' : '' }}">
                                        @foreach($cat->subcategories as $sub)
                                            <li>
                                                <a class="utsav-mega-sublink"
                                                   href="{{ route('shop.subcategory', ['categorySlug' => $cat->slug, 'subcategorySlug' => $sub->slug]) }}">
                                                    @if($sub->image)
                                                        <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" class="utsav-mega-subthumb" loading="lazy">
                                                    @else
                                                        <span class="utsav-mega-subdot"></span>
                                                    @endif
                                                    <span>{{ $sub->name }}</span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </li>
                    @endforeach
                    <li class="utsav-nav-item">
                        <a href="{{ route('shop') }}" class="utsav-nav-link">All Jewellery</a>
                    </li>
                    <li class="utsav-nav-divider" aria-hidden="true"></li>
                    <li class="utsav-nav-item">
                        <a href="{{ route('about') }}" class="utsav-nav-link utsav-nav-link-muted">About</a>
                    </li>
                    <li class="utsav-nav-item">
                        <a href="{{ route('blog.index') }}" class="utsav-nav-link utsav-nav-link-muted">Blogs</a>
                    </li>
                    <li class="utsav-nav-item">
                        <a href="{{ route('contact') }}" class="utsav-nav-link utsav-nav-link-muted">Contact</a>
                    </li>
                </ul>
            </div>
        </nav>

        {{-- MOBILE COLLAPSE MENU --}}
        <div class="collapse d-lg-none bg-white border-top" id="navMain">
            <div class="container py-3">
                <form action="{{ route('search') }}" method="GET" class="mb-3">
                    <div class="utsav-search-box">
                        <i class="bi bi-search utsav-search-icon"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search jewellery..." class="utsav-search-input">
                    </div>
                </form>

                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link py-2" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link py-2" href="{{ route('about') }}">About us</a></li>

                    {{-- Mobile Category Accordion --}}
                    <li class="nav-item mobile-cat-accordion">
                        <button type="button" class="nav-link mobile-cat-trigger" data-bs-toggle="collapse" data-bs-target="#mobileCatList" aria-expanded="false">
                            <span>Category</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        <div class="collapse mobile-cat-panel" id="mobileCatList">
                            @foreach ($categories as $cat)
                                <div class="mobile-cat-row">
                                    <div class="mobile-cat-head">
                                        <a href="{{ route('shop.category', $cat->slug) }}" class="mobile-cat-link">{{ $cat->name }}</a>
                                        @if($cat->subcategories->count())
                                            <button type="button" class="mobile-sub-toggle" data-bs-toggle="collapse" data-bs-target="#mobile-sub-{{ $cat->id }}" aria-expanded="false" aria-label="Toggle {{ $cat->name }}">
                                                <i class="bi bi-plus"></i>
                                            </button>
                                        @endif
                                    </div>
                                    @if($cat->subcategories->count())
                                        <div class="collapse" id="mobile-sub-{{ $cat->id }}" data-bs-parent="#mobileCatList">
                                            <div class="mobile-sub-list">
                                                @foreach($cat->subcategories as $sub)
                                                    <a href="{{ route('shop.subcategory', ['categorySlug' => $cat->slug, 'subcategorySlug' => $sub->slug]) }}" class="mobile-sub-link">
                                                        @if($sub->image)
                                                            <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" class="utsav-mega-subthumb" loading="lazy">
                                                        @else
                                                            <span class="utsav-mega-subdot"></span>
                                                        @endif
                                                        <span>{{ $sub->name }}</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </li>

                    <li class="nav-item"><a class="nav-link py-2" href="{{ route('shop') }}">Shop</a></li>
                    <li class="nav-item"><a class="nav-link py-2" href="{{ route('blog.index') }}">Blogs</a></li>
                    <li class="nav-item"><a class="nav-link py-2" href="{{ route('contact') }}">Contact us</a></li>
                </ul>

                <div class="d-flex gap-2 mt-3 pt-3 border-top">
                    @auth
                        <a href="{{ route('account.dashboard') }}" class="btn btn-outline-pink btn-sm flex-grow-1">My Account</a>
                        <form method="POST" action="{{ route('logout') }}" class="flex-grow-1">
                            @csrf
                            <button class="btn btn-primary btn-sm w-100">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-pink btn-sm flex-grow-1">Login</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm flex-grow-1">Join &amp; Shop</a>
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Flash Messages --}}
    @if (session('success') || session('error'))
        <div class="toast-container">
            <div class="toast show align-items-center text-white {{ session('success') ? 'bg-success' : 'bg-danger' }} border-0"
                role="alert">
                <div class="d-flex">
                    <div class="toast-body">{{ session('success') ?? session('error') }}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
                </div>
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    @yield('content')

    <footer class="utsav-footer">

        {{-- Top Promise / Trust Strip --}}
        <div class="utsav-ft-trust">
            <div class="container">
                <div class="utsav-ft-trust-grid">
                    <div class="utsav-ft-trust-item">
                        <span class="utsav-ft-trust-icon"><i class="bi bi-gem"></i></span>
                        <div>
                            <div class="utsav-ft-trust-title">Handcrafted Luxury</div>
                            <div class="utsav-ft-trust-sub">Artisan-finished jewellery</div>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-item">
                        <span class="utsav-ft-trust-icon"><i class="bi bi-patch-check-fill"></i></span>
                        <div>
                            <div class="utsav-ft-trust-title">Certified Quality</div>
                            <div class="utsav-ft-trust-sub">Skin-safe &amp; tarnish-free</div>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-item">
                        <span class="utsav-ft-trust-icon"><i class="bi bi-shield-lock-fill"></i></span>
                        <div>
                            <div class="utsav-ft-trust-title">100% Secure Payment</div>
                            <div class="utsav-ft-trust-sub">UPI, Cards &amp; COD</div>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-item">
                        <span class="utsav-ft-trust-icon"><i class="bi bi-truck"></i></span>
                        <div>
                            <div class="utsav-ft-trust-title">Free Shipping</div>
                            <div class="utsav-ft-trust-sub">Fast Pan-India delivery</div>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-item">
                        <span class="utsav-ft-trust-icon"><i class="bi bi-arrow-repeat"></i></span>
                        <div>
                            <div class="utsav-ft-trust-title">Easy Returns</div>
                            <div class="utsav-ft-trust-sub">Hassle-free support</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Main Luxury Footer --}}
        <div class="utsav-ft-main">
            <div class="utsav-ft-gold-line"></div>
            <div class="container">
                <div class="utsav-ft-grid">

                    {{-- Brand Showcase --}}
                    <div class="utsav-ft-brand">
                        <a href="{{ route('home') }}" class="utsav-ft-logo-wrap">
                            <span class="utsav-ft-logo-box">
                                @if (setting('site_logo'))
                                    <img src="{{ asset('public/storage/' . setting('site_logo')) }}"
                                        alt="{{ setting('site_name', 'Utsav By Shyamoraa') }}">
                                @else
                                    <img src="{{ base_public_url('assets/img/kkt.png') }}"
                                        alt="{{ setting('site_name', 'Utsav By Shyamoraa') }}">
                                @endif
                            </span>
                            <span class="utsav-ft-brand-text">
                                <span class="utsav-ft-brand-name">UTSAV</span>
                                <span class="utsav-ft-brand-sub">BY SHYAMORAA</span>
                            </span>
                        </a>

                        <p class="utsav-ft-desc">
                            {{ setting('site_tagline', 'We believe jewellery is more than an accessory — it is a reflection of your personality, heritage, and confidence.') }}
                        </p>

                        <div class="utsav-ft-social-label">Follow Us</div>
                        <div class="utsav-ft-social">
                            <a href="{{ setting('facebook_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="{{ setting('instagram_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="{{ setting('linkedin_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="{{ setting('youtube_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                            @php
                                $waDigits = preg_replace('/\D+/', '', setting('site_phone', ''));
                            @endphp
                            <a href="{{ $waDigits ? 'https://wa.me/' . $waDigits : '#' }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>

                    {{-- Quick Links --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Quick Links</h6>
                        <ul class="utsav-ft-links">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('shop') }}">Shop All</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            @auth
                                <li><a href="{{ route('customer.dashboard') }}">My Account</a></li>
                            @else
                                <li><a href="{{ route('login') }}">Sign In / Register</a></li>
                            @endauth
                        </ul>
                    </div>

                    {{-- Categories --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Collections</h6>
                        @php
                            $footerCategories = \App\Models\Category::where('is_active', true)
                                ->orderBy('sort_order')
                                ->orderBy('name')
                                ->take(6)
                                ->get();
                        @endphp
                        <ul class="utsav-ft-links">
                            @forelse($footerCategories as $category)
                                <li>
                                    <a href="{{ route('shop', ['category' => $category->slug]) }}">
                                        {{ $category->name }}
                                    </a>
                                </li>
                            @empty
                                <li><a href="{{ route('shop') }}">All Jewellery</a></li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Useful Links --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Customer Care</h6>
                        <ul class="utsav-ft-links">
                            @if ($footerPages && $footerPages->count())
                                @foreach ($footerPages as $page)
                                    <li><a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    {{-- Contact Us --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Get In Touch</h6>
                        <div class="utsav-ft-contact-card">
                            <ul class="utsav-ft-contact">
                                @if (setting('site_address'))
                                    <li>
                                        <span class="utsav-ft-cicon"><i class="bi bi-geo-alt-fill"></i></span>
                                        <span>{{ setting('site_address') }}</span>
                                    </li>
                                @endif
                                @if (setting('site_phone'))
                                    <li>
                                        <span class="utsav-ft-cicon"><i class="bi bi-telephone-fill"></i></span>
                                        <a href="tel:{{ setting('site_phone') }}" class="utsav-ft-phone">{{ setting('site_phone') }}</a>
                                    </li>
                                @endif
                                @if (setting('site_email'))
                                    <li>
                                        <span class="utsav-ft-cicon"><i class="bi bi-envelope-fill"></i></span>
                                        <a href="mailto:{{ setting('site_email') }}">{{ setting('site_email') }}</a>
                                    </li>
                                @endif
                            </ul>
                            @if ($waDigits)
                                <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="utsav-ft-wa-btn">
                                    <i class="bi bi-whatsapp"></i> Chat on WhatsApp
                                </a>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Bottom Bar --}}
        <div class="utsav-ft-bottom">
            <div class="container">
                <div class="utsav-ft-bottom-inner">
                    <div class="utsav-ft-copy">
                        &copy; {{ date('Y') }} <strong>{{ setting('site_name', 'Utsav By Shyamoraa') }}</strong>. All Rights Reserved.
                    </div>
                    <div class="utsav-ft-payments">
                        <span class="utsav-ft-pay-label">We Accept:</span>
                        <span class="utsav-ft-pay-chip">UPI</span>
                        <span class="utsav-ft-pay-chip">VISA</span>
                        <span class="utsav-ft-pay-chip">Mastercard</span>
                        <span class="utsav-ft-pay-chip">RuPay</span>
                        <span class="utsav-ft-pay-chip">COD</span>
                    </div>
                </div>
            </div>
        </div>

    </footer>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script>
        // CSRF setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Auto-dismiss toasts
        setTimeout(() => {
            document.querySelectorAll('.toast').forEach(t => new bootstrap.Toast(t, {
                autohide: true,
                delay: 3500
            }).hide());
        }, 3500);

        // AJAX Search
        let searchTimeout;
        $('#search-input').on('input', function() {
            const q = $(this).val().trim();
            clearTimeout(searchTimeout);
            if (q.length < 2) {
                $('#search-results-dropdown').addClass('d-none').empty();
                return;
            }
            searchTimeout = setTimeout(() => {
                $.get('{{ route('search.ajax') }}', {
                    q
                }, function(data) {
                    const $d = $('#search-results-dropdown');
                    if (!data.length) {
                        $d.addClass('d-none');
                        return;
                    }
                    let html = data.map(p => `
                <a href="${p.url}" class="search-item">
                    <img src="${p.image}" alt="${p.name}">
                    <div><div style="font-size:.88rem;font-weight:600;">${p.name}</div>
                    <div style="color:var(--kkt-primary);font-weight:700;">₹${parseFloat(p.price).toFixed(2)}</div></div>
                </a>`).join('');
                    $d.html(html).removeClass('d-none');
                });
            }, 300);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('form').length) $('#search-results-dropdown').addClass('d-none');
        });

        // Add to Cart AJAX
        $(document).on('click', '.btn-add-to-cart', function(e) {
            e.preventDefault();
            const btn = $(this);
            const productId = btn.data('product-id');
            const variantId = btn.data('variant-id') || null;
            const qty = parseInt($('#qty-input').val() || 1);

            $.post('{{ route('cart.add') }}', {
                    product_id: productId,
                    product_variant_id: variantId,
                    quantity: qty
                })
                .done(res => {
                    if (res.success) {
                        $('#mobile-cart-count').text(res.count);
                        $('#desktop-cart-count').text(res.count);
                        const prodBadge = $('[data-product-badge="' + productId + '"]');
                        if (prodBadge.length) {
                            const nextQty = (parseInt(prodBadge.text(), 10) || 0) + qty;
                            prodBadge.text(nextQty).removeClass('d-none');
                        }
                        showToast(res.message, 'success');
                    }
                });
        });

        // Wishlist toggle
        $(document).on('click', '.btn-wishlist', function(e) {
            e.preventDefault();
            @guest
            return;
        @endguest
        const btn = $(this); $.post('{{ route('wishlist.toggle') }}', {
            product_id: btn.data('product-id')
        })
        .done(res => {
            if (res.success) {
                btn.toggleClass('wishlisted', res.inWishlist);
                btn.find('i').toggleClass('bi-heart', !res.inWishlist).toggleClass('bi-heart-fill', res
                    .inWishlist);
                showToast(res.message, res.inWishlist ? 'success' : 'warning');
            }
        });
        });

        function showToast(msg, type = 'success') {
            const id = 'toast-' + Date.now();
            const bg = type === 'success' ? 'bg-success' : (type === 'danger' ? 'bg-danger' : 'bg-warning text-dark');
            const html =
                `<div id="${id}" class="toast show align-items-center text-white ${bg} border-0 mb-2" role="alert">
        <div class="d-flex"><div class="toast-body">${msg}</div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>`;
            let container = document.querySelector('.toast-container');
            if (!container) {
                container = document.createElement('div');
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            container.insertAdjacentHTML('beforeend', html);
            setTimeout(() => document.getElementById(id)?.remove(), 3500);
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
    <script>
        (function() {
            'use strict';
            const REELS = [{
                    id: 1,
                    videoId: 'uAmxdUDmJKw'
                },
                {
                    id: 2,
                    videoId: 'bIqAijsjH08'
                },
                {
                    id: 3,
                    videoId: 'Aw6QwM01kG8'
                },
                {
                    id: 4,
                    videoId: 'rIuwqzQO_xQ'
                },
                {
                    id: 5,
                    videoId: '3P10tqraZsg'
                },
                {
                    id: 6,
                    videoId: 'lseFh9qG3g8'
                }
            ];

            /* ============================================================
               2. DOM REFS
            ============================================================ */
            const phoneScreen = document.querySelector('.rs-screen');
            const stripSlides = document.querySelectorAll('.rs-strip-slide');
            const stripCards = document.querySelectorAll('.rs-strip-card');

            /* Phone screen elements */
            const elMainVideo = document.getElementById('rsMainVideo');
            const elProdCat = document.querySelector('.rs-prod-cat');
            const elProdName = document.querySelector('.rs-prod-name');
            const elProdPrice = document.querySelector('.rs-prod-price');
            const elLikes = document.querySelectorAll('.rs-action-btn')[0]?.querySelector('p');
            const elComments = document.querySelectorAll('.rs-action-btn')[1]?.querySelector('p');

            /* ============================================================
               3. UPDATE PHONE with selected reel data
            ============================================================ */
            function updatePhone(index) {
                const reel = REELS[index];
                if (!reel) return;

                /* ---- Update placeholder / video ---- */
                if (elMainVideo) {

                    const frame = document.getElementById('rsYoutubeFrame');
                    if (frame) {

                        frame.src =
                            'https://www.youtube-nocookie.com/embed/' +
                            reel.videoId +
                            '?autoplay=1&mute=1&controls=0&playsinline=1';

                    }

                }

                /* ---- Animate screen transition ---- */
                if (phoneScreen) {
                    phoneScreen.style.opacity = '0';
                    phoneScreen.style.transform = 'scale(0.97)';
                    setTimeout(function() {
                        phoneScreen.style.transition = 'opacity .35s ease, transform .35s ease';
                        phoneScreen.style.opacity = '1';
                        phoneScreen.style.transform = 'scale(1)';
                    }, 80);
                }
            }

            /* ============================================================
               4. SET ACTIVE CARD
            ============================================================ */
            function setActiveCard(index) {
                stripCards.forEach(function(card, i) {
                    if (i === index) {
                        card.classList.add('rs-active-card');
                    } else {
                        card.classList.remove('rs-active-card');
                    }
                });
                updatePhone(index);
            }

            /* ============================================================
               5. CLICK HANDLERS on strip cards
            ============================================================ */
            stripCards.forEach(function(card, i) {
                card.addEventListener('click', function() {
                    setActiveCard(i);
                    /* If swiper exists, slide to that index */
                    if (window._rsSwiper) {
                        window._rsSwiper.slideTo(i);
                    }
                });
            });

            /* ============================================================
               6. SWIPER — Vertical strip (auto-advances every 3s)
            ============================================================ */
            document.addEventListener('DOMContentLoaded', function() {

                /* Detect tablet/mobile for direction */
                const isMobile = window.innerWidth <= 900;

                window._rsSwiper = new Swiper('#rsStripSwiper', {
                    direction: isMobile ? 'horizontal' : 'vertical',
                    slidesPerView: isMobile ? 1.4 : 5,
                    spaceBetween: 16,
                    loop: !isMobile,
                    speed: isMobile ? 600 : 900,
                    grabCursor: true,
                    freeMode: isMobile,
                    centeredSlides: false,
                    autoplay: isMobile ? false : {
                        delay: 2000,
                        disableOnInteraction: false
                    },
                    mousewheel: false,
                    on: {
                        slideChange: function() {
                            const idx = this.realIndex % REELS.length;
                            setActiveCard(idx);
                        }
                    }

                });

                /* Initial state */
                setActiveCard(0);

                /* ---- Pause autoplay when user hovers the phone ---- */
                const phoneEl = document.getElementById('rsPhone');
                if (phoneEl && window._rsSwiper) {
                    phoneEl.addEventListener('mouseenter', function() {
                        window._rsSwiper.autoplay.stop();
                    });
                    phoneEl.addEventListener('mouseleave', function() {
                        window._rsSwiper.autoplay.start();
                    });
                }
            });

            /* ============================================================
               7. RESIZE HANDLER — re-init swiper direction on breakpoint
            ============================================================ */
            let _resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(_resizeTimer);
                _resizeTimer = setTimeout(function() {
                    if (window._rsSwiper) {
                        window._rsSwiper.destroy(true, true);
                    }
                    const isMob = window.innerWidth <= 900;
                    window._rsSwiper = new Swiper('#rsStripSwiper', {
                        direction: isMob ? 'horizontal' : 'vertical',
                        slidesPerView: isMob ? 1.4 : 5,
                        slidesPerView: isMob ? 1.4 : 5,
                        spaceBetween: 16,
                        loop: !isMob,
                        freeMode: isMob,
                        speed: isMob ? 600 : 900,
                        autoplay: {
                            delay: 8000,
                            disableOnInteraction: false,
                            pauseOnMouseEnter: true,
                        },
                        on: {
                            slideChange: function() {
                                const idx = this.realIndex % REELS.length;
                                setActiveCard(idx);
                            }
                        }
                    });
                }, 250);
            });

        })();
    </script>

    @stack('scripts')
</body>

</html>
