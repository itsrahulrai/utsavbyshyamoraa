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
    <link rel="stylesheet" href="{{ base_public_url('assets/css/utsav-redesign.css') }}?v=157">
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
            <div class="topbar-right d-none d-md-flex">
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

            <div class="topbar-center text-center flex-grow-1">
                <i class="bi bi-gift-fill me-1 topbar-gift-icon"></i>
                @if ($__topOfferLink)
                    <a href="{{ $__topOfferLink }}" class="topbar-offer-link">{{ $__topOfferText }}</a>
                @else
                    <span>{{ $__topOfferText }}</span>
                @endif
            </div>

            <div class="topbar-left d-none d-md-flex">
                @if (setting('site_phone'))
                    <a href="tel:{{ setting('site_phone') }}">
                        <i class="bi bi-telephone-fill"></i>
                        <span>{{ setting('site_phone') }}</span>
                    </a>
                @elseif (setting('site_email'))
                    <a href="mailto:{{ setting('site_email') }}">
                        <i class="bi bi-envelope-fill"></i>
                        <span>{{ setting('site_email') }}</span>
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
                    <span class="utsav-brand-sep" aria-hidden="true"></span>
                    <span class="utsav-brand-text d-flex flex-column">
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
                            @php
                                $acctName = Auth::user()->name ?: (Auth::user()->phone ?: 'Guest');
                                $acctInitial = strtoupper(mb_substr(trim($acctName), 0, 1));
                                $acctSub = Auth::user()->email ?: Auth::user()->phone;
                            @endphp
                            <ul class="dropdown-menu dropdown-menu-end utsav-account-menu">
                                <li class="utsav-account-head">
                                    <span class="utsav-account-avatar">{{ $acctInitial }}</span>
                                    <div class="min-width-0">
                                        <div class="utsav-account-kicker">Signed in as</div>
                                        <div class="utsav-account-name">{{ Str::words($acctName, 2, '') }}</div>
                                        @if($acctSub)
                                            <div class="utsav-account-sub">{{ $acctSub }}</div>
                                        @endif
                                    </div>
                                </li>
                                <li>
                                    <a class="dropdown-item utsav-account-item" href="{{ route('account.dashboard') }}">
                                        <span class="utsav-account-ico"><i class="bi bi-speedometer2"></i></span>
                                        <span>Dashboard</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item utsav-account-item" href="{{ route('account.orders') }}">
                                        <span class="utsav-account-ico"><i class="bi bi-box-seam"></i></span>
                                        <span>My Orders</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item utsav-account-item" href="{{ route('account.profile') }}">
                                        <span class="utsav-account-ico"><i class="bi bi-person"></i></span>
                                        <span>Profile &amp; Settings</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider utsav-account-sep"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item utsav-account-item utsav-account-logout">
                                            <span class="utsav-account-ico"><i class="bi bi-box-arrow-right"></i></span>
                                            <span>Logout</span>
                                        </button>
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
                            <ul class="dropdown-menu dropdown-menu-end utsav-account-menu" style="min-width:205px!important;padding-top:6px!important;">
                                <li>
                                    <a class="dropdown-item utsav-account-item" href="{{ route('login') }}">
                                        <span class="utsav-account-ico"><i class="bi bi-box-arrow-in-right"></i></span>
                                        <span>Login</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item utsav-account-item" href="{{ route('register') }}">
                                        <span class="utsav-account-ico"><i class="bi bi-person-plus"></i></span>
                                        <span>Create Account</span>
                                    </a>
                                </li>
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
                    <a href="{{ route('cart.index') }}" class="utsav-icon-btn utsav-mobile-icon-btn position-relative" title="Cart" aria-label="Cart">
                        <i class="bi bi-bag"></i>
                        <span class="cart-badge utsav-header-badge" id="mobile-cart-count">
                            {{ app(\App\Services\CartService::class)->count() }}
                        </span>
                    </a>
                    <button class="utsav-icon-btn utsav-mobile-menu-btn" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-label="Toggle navigation">
                        <i class="bi bi-list"></i>
                    </button>
                </div>
            </div>

            {{-- MOBILE SEARCH BAR ROW --}}
            <div class="container d-lg-none mt-2">
                <form action="{{ route('search') }}" method="GET" class="utsav-mobile-search-form">
                    <div class="utsav-search-box utsav-mobile-search-box">
                        <i class="bi bi-search utsav-search-icon"></i>
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Search Necklaces, Earrings, Bangles..."
                               class="utsav-search-input">
                    </div>
                </form>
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
        <div class="collapse d-lg-none utsav-mnav-drawer" id="navMain">
            <div class="container py-3 px-3">

                {{-- Quick Action Tiles --}}
                <div class="utsav-mnav-quick">
                    <a href="{{ route('shop') }}" class="utsav-mnav-qtile">
                        <i class="bi bi-grid"></i>
                        <span>All Jewellery</span>
                    </a>
                    <a href="{{ auth()->check() ? route('wishlist.index') : route('login') }}" class="utsav-mnav-qtile">
                        <i class="bi bi-heart"></i>
                        <span>Wishlist</span>
                    </a>
                    <a href="{{ auth()->check() ? route('account.orders') : route('login') }}" class="utsav-mnav-qtile">
                        <i class="bi bi-box-seam"></i>
                        <span>My Orders</span>
                    </a>
                </div>

                {{-- Editorial Navigation List --}}
                <ul class="utsav-mnav-list">
                    <li>
                        <a class="utsav-mnav-row" href="{{ route('home') }}">
                            <span class="utsav-mnav-left"><i class="bi bi-house"></i> Home</span>
                            <i class="bi bi-chevron-right utsav-mnav-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a class="utsav-mnav-row" href="{{ route('about') }}">
                            <span class="utsav-mnav-left"><i class="bi bi-stars"></i> About Us</span>
                            <i class="bi bi-chevron-right utsav-mnav-arrow"></i>
                        </a>
                    </li>

                    {{-- Mobile Category Accordion --}}
                    <li class="mobile-cat-accordion">
                        <button type="button" class="utsav-mnav-row mobile-cat-trigger" data-bs-toggle="collapse" data-bs-target="#mobileCatList" aria-expanded="false">
                            <span class="utsav-mnav-left"><i class="bi bi-gem"></i> Collections</span>
                            <i class="bi bi-chevron-down utsav-mnav-arrow"></i>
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

                    <li>
                        <a class="utsav-mnav-row" href="{{ route('shop') }}">
                            <span class="utsav-mnav-left"><i class="bi bi-bag"></i> Shop All</span>
                            <i class="bi bi-chevron-right utsav-mnav-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a class="utsav-mnav-row" href="{{ route('blog.index') }}">
                            <span class="utsav-mnav-left"><i class="bi bi-journal-text"></i> Blogs</span>
                            <i class="bi bi-chevron-right utsav-mnav-arrow"></i>
                        </a>
                    </li>
                    <li>
                        <a class="utsav-mnav-row" href="{{ route('contact') }}">
                            <span class="utsav-mnav-left"><i class="bi bi-envelope"></i> Contact Us</span>
                            <i class="bi bi-chevron-right utsav-mnav-arrow"></i>
                        </a>
                    </li>
                </ul>

                {{-- Equal 50/50 Auth Buttons --}}
                <div class="utsav-mnav-auth">
                    @auth
                        <a href="{{ route('account.dashboard') }}" class="utsav-mnav-btn-outline">
                            <i class="bi bi-person"></i> My Account
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit" class="utsav-mnav-btn-solid w-100">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="utsav-mnav-btn-outline">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                        <a href="{{ route('register') }}" class="utsav-mnav-btn-solid">
                            <i class="bi bi-person-plus"></i> Sign Up
                        </a>
                    @endauth
                </div>

                @if (setting('site_phone'))
                    @php $mWaDigits = preg_replace('/\D+/', '', setting('site_phone')); @endphp
                    <div class="utsav-mnav-support">
                        <a href="tel:{{ setting('site_phone') }}" class="utsav-mnav-support-call">
                            <i class="bi bi-telephone-fill"></i>
                            <span>{{ setting('site_phone') }}</span>
                        </a>
                        <a href="https://wa.me/{{ $mWaDigits }}" target="_blank" rel="noopener noreferrer" class="utsav-mnav-support-wa">
                            <i class="bi bi-whatsapp"></i> WhatsApp
                        </a>
                    </div>
                @endif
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

    @php
        $waDigits = preg_replace('/\D+/', '', setting('site_phone', ''));
        $footerCategories = \App\Models\Category::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(6)
            ->get();
    @endphp

    <footer class="utsav-footer">

        {{-- 1. Top Luxury Trust Strip --}}
        <div class="utsav-ft-vip">
            <div class="container">
                <div class="utsav-ft-top-trust">
                    <div class="utsav-ft-trust-cell">
                        <i class="bi bi-gem"></i>
                        <div class="utsav-ft-trust-copy">
                            <strong>Handcrafted</strong>
                            <small>Artisan-finished jewellery</small>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-cell">
                        <i class="bi bi-patch-check"></i>
                        <div class="utsav-ft-trust-copy">
                            <strong>Certified Quality</strong>
                            <small>Skin-safe &amp; tarnish-free</small>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-cell">
                        <i class="bi bi-truck"></i>
                        <div class="utsav-ft-trust-copy">
                            <strong>Insured Shipping</strong>
                            <small>Fast Pan-India delivery</small>
                        </div>
                    </div>
                    <div class="utsav-ft-trust-cell">
                        <i class="bi bi-shield-check"></i>
                        <div class="utsav-ft-trust-copy">
                            <strong>100% Secure</strong>
                            <small>UPI, Cards &amp; COD</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- 2. Main Editorial Champagne-Ivory Luxury Footer --}}
        <div class="utsav-ft-main">
            <div class="container position-relative" style="z-index: 2;">
                <div class="utsav-ft-grid">

                    {{-- Brand & Concierge Pillar --}}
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

                        <div class="utsav-ft-social">
                            <a href="{{ setting('facebook_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                            <a href="{{ setting('instagram_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                            <a href="{{ setting('linkedin_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                            <a href="{{ setting('youtube_url', '#') }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                            <a href="{{ $waDigits ? 'https://wa.me/' . $waDigits : '#' }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        </div>
                    </div>

                    {{-- Quick Links --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Explore</h6>
                        <ul class="utsav-ft-links">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">Our Story</a></li>
                            <li><a href="{{ route('shop') }}">Shop All</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                            @auth
                                <li><a href="{{ route('account.dashboard') }}">My Account</a></li>
                            @else
                                <li><a href="{{ route('login') }}">Sign In / Register</a></li>
                            @endauth
                        </ul>
                    </div>

                    {{-- Collections --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Collections</h6>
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

                    {{-- Customer Care --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Policies</h6>
                        <ul class="utsav-ft-links">
                            @if ($footerPages && $footerPages->count())
                                @foreach ($footerPages as $page)
                                    <li><a href="{{ route('page.show', $page->slug) }}">{{ $page->title }}</a></li>
                                @endforeach
                            @endif
                        </ul>
                    </div>

                    {{-- Boutique & Concierge --}}
                    <div class="utsav-ft-col">
                        <h6 class="utsav-ft-heading">Boutique Desk</h6>
                        <ul class="utsav-ft-contact">
                            @if (setting('site_address'))
                                <li>
                                    <i class="bi bi-geo-alt"></i>
                                    <span>{{ setting('site_address') }}</span>
                                </li>
                            @endif
                            @if (setting('site_phone'))
                                <li>
                                    <i class="bi bi-telephone"></i>
                                    <a href="tel:{{ setting('site_phone') }}" class="utsav-ft-phone">{{ setting('site_phone') }}</a>
                                </li>
                            @endif
                            @if (setting('site_email'))
                                <li>
                                    <i class="bi bi-envelope"></i>
                                    <a href="mailto:{{ setting('site_email') }}" class="utsav-ft-email">{{ setting('site_email') }}</a>
                                </li>
                            @endif
                        </ul>
                        @if ($waDigits)
                            <a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener noreferrer" class="utsav-ft-wa-btn">
                                <i class="bi bi-whatsapp"></i> WhatsApp Stylist
                            </a>
                        @endif
                    </div>

                </div>

                {{-- Couture Architectural Brand Signature --}}
                <div class="utsav-ft-watermark" aria-hidden="true">UTSAV BY SHYAMORAA</div>
            </div>
        </div>

        {{-- 3. Deep Espresso Copyright & Payment Bottom Bar --}}
        <div class="utsav-ft-bottom">
            <div class="container">
                <div class="utsav-ft-bottom-inner">
                    <div class="utsav-ft-copy">
                        &copy; {{ date('Y') }} <strong>{{ setting('site_name', 'Utsav By Shyamoraa') }}</strong>. All Rights Reserved.
                    </div>
                    <div class="utsav-ft-payments">
                        <span class="utsav-ft-pay-chip">UPI</span>
                        <span class="utsav-ft-pay-chip">VISA</span>
                        <span class="utsav-ft-pay-chip">MASTERCARD</span>
                        <span class="utsav-ft-pay-chip">RUPAY</span>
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
                    <div style="color:var(--kkt-primary);font-weight:700;">₹${Number(Math.round(parseFloat(p.price))).toLocaleString('en-IN')}</div></div>
                </a>`).join('');
                    $d.html(html).removeClass('d-none');
                });
            }, 300);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('form').length) $('#search-results-dropdown').addClass('d-none');
        });

        // Typewriter Auto-Typing Placeholder in Desktop & Mobile Search Boxes
        (function() {
            const inputs = document.querySelectorAll('.utsav-search-input');
            if (!inputs.length) return;
            const prefix = 'Search for ';
            const terms = [
                'Kundan Necklaces...',
                'Bridal Bangles...',
                'Oxidised Earrings...',
                'Festive Jewellery...',
                'Statement Rings...',
                'Jhumkas & Chokers...'
            ];
            let termIdx = 0;
            let charIdx = 0;
            let deleting = false;

            function tick() {
                const anyActive = Array.from(inputs).some(
                    el => document.activeElement === el || el.value.trim().length > 0
                );
                if (anyActive) {
                    setTimeout(tick, 400);
                    return;
                }
                const word = terms[termIdx];
                const text = prefix + word.slice(0, charIdx) + (deleting ? '' : '|');
                inputs.forEach(el => el.setAttribute('placeholder', text));

                if (!deleting && charIdx < word.length) {
                    charIdx++;
                    setTimeout(tick, 75);
                } else if (!deleting && charIdx === word.length) {
                    inputs.forEach(el => el.setAttribute('placeholder', prefix + word));
                    deleting = true;
                    setTimeout(tick, 1500);
                } else if (deleting && charIdx > 0) {
                    charIdx--;
                    setTimeout(tick, 42);
                } else {
                    deleting = false;
                    termIdx = (termIdx + 1) % terms.length;
                    setTimeout(tick, 320);
                }
            }
            tick();
        })();

        // Fly-to-Cart Product Animation
        function flyToCart($btn) {
            const btnEl = $btn[0];
            if (!btnEl) return;
            const card = btnEl.closest('.product-card');
            const srcImg = (card && card.querySelector('.card-img-wrapper img'))
                || document.querySelector('#main-image, .utsav-pdp-main-frame img, .product-main-img, #main-product-image, .product-gallery img');
            const desktopBag = document.getElementById('desktop-cart-count')?.closest('.utsav-icon-btn');
            const mobileBag = document.getElementById('mobile-cart-count')?.closest('.utsav-icon-btn');
            const targetBag = (desktopBag && desktopBag.offsetParent !== null) ? desktopBag
                : (mobileBag && mobileBag.offsetParent !== null) ? mobileBag : null;
            if (!srcImg || !targetBag) return;

            const sRect = srcImg.getBoundingClientRect();
            const tRect = targetBag.getBoundingClientRect();
            const startSize = Math.min(110, Math.max(70, sRect.width * 0.55));
            const startLeft = sRect.left + (sRect.width - startSize) / 2;
            const startTop = sRect.top + (sRect.height - startSize) / 2;
            const endLeft = tRect.left + (tRect.width - 24) / 2;
            const endTop = tRect.top + (tRect.height - 24) / 2;

            const flyer = document.createElement('img');
            flyer.src = srcImg.currentSrc || srcImg.src;
            flyer.alt = '';
            flyer.style.cssText = [
                'position:fixed',
                `left:${startLeft}px`,
                `top:${startTop}px`,
                `width:${startSize}px`,
                `height:${startSize}px`,
                'object-fit:cover',
                'border-radius:8px',
                'border:2px solid #C8963E',
                'box-shadow:0 14px 32px rgba(55,33,9,0.28)',
                'z-index:9999',
                'pointer-events:none',
                'transition:left 0.9s cubic-bezier(0.22,0.8,0.32,1), top 0.9s cubic-bezier(0.22,0.8,0.32,1), width 0.9s ease, height 0.9s ease, opacity 0.9s ease, transform 0.9s ease'
            ].join(';');
            document.body.appendChild(flyer);

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    flyer.style.left = `${endLeft}px`;
                    flyer.style.top = `${endTop}px`;
                    flyer.style.width = '24px';
                    flyer.style.height = '24px';
                    flyer.style.opacity = '0.45';
                    flyer.style.transform = 'scale(0.6) rotate(6deg)';
                });
            });

            setTimeout(() => {
                flyer.remove();
                targetBag.classList.remove('utsav-bag-pop');
                void targetBag.offsetWidth;
                targetBag.classList.add('utsav-bag-pop');
            }, 910);
        }

        // Add to Cart AJAX
        $(document).on('click', '.btn-add-to-cart', function(e) {
            e.preventDefault();
            const btn = $(this);
            const productId = btn.data('product-id');
            const variantId = btn.data('variant-id') || null;
            const qty = parseInt($('#qty-input').val() || 1);

            const card = btn[0]?.closest('.product-card');
            const thumbEl = (card && card.querySelector('.card-img-wrapper img'))
                || document.querySelector('.product-main-img, #main-product-image, .product-gallery img');
            const titleEl = (card && card.querySelector('.utsav-jewel-title, .product-title'))
                || document.querySelector('h1.product-title, .product-detail-title, h1');
            const priceEl = (card && card.querySelector('.price-current'))
                || document.querySelector('.product-price .price-current, .price-current');

            const meta = {
                kicker: 'Added to Your Bag',
                title: titleEl ? titleEl.textContent.trim() : 'Jewellery Piece',
                subtitle: priceEl ? `${priceEl.textContent.trim()} • Ready for checkout` : 'Handcrafted piece added to your bag',
                image: thumbEl ? (thumbEl.currentSrc || thumbEl.src) : '',
                ctaText: 'View Bag',
                ctaUrl: '{{ route('cart.index') }}'
            };

            $.post('{{ route('cart.add') }}', {
                    product_id: productId,
                    product_variant_id: variantId,
                    quantity: qty
                })
                .done(res => {
                    if (res.success) {
                        flyToCart(btn);
                        $('#mobile-cart-count').text(res.count);
                        $('#desktop-cart-count').text(res.count);
                        const prodBadge = $('[data-product-badge="' + productId + '"]');
                        if (prodBadge.length) {
                            const nextQty = (parseInt(prodBadge.text(), 10) || 0) + qty;
                            prodBadge.text(nextQty).removeClass('d-none');
                        }
                        showToast(res.message, 'success', meta);
                    }
                });
        });

        // Buy Now AJAX -> Add to Cart & Redirect to Checkout
        $(document).on('click', '.btn-buy-now', function(e) {
            e.preventDefault();
            const btn = $(this);
            const productId = btn.data('product-id');
            const variantId = btn.data('variant-id') || null;
            const qty = parseInt($('#qty-input').val() || 1);

            btn.prop('disabled', true);
            $.post('{{ route('cart.add') }}', {
                    product_id: productId,
                    product_variant_id: variantId,
                    quantity: qty
                })
                .done(res => {
                    if (res.success) {
                        $('#mobile-cart-count').text(res.count);
                        $('#desktop-cart-count').text(res.count);
                    }
                    window.location.href = '{{ route('checkout.index') }}';
                })
                .fail(() => {
                    btn.prop('disabled', false);
                    window.location.href = '{{ route('checkout.index') }}';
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

        function showToast(msg, type = 'success', meta = null) {
            const id = 'toast-' + Date.now();
            const variant = type === 'danger' ? 'is-danger' : (type === 'warning' ? 'is-warning' : 'is-success');
            const icon = type === 'danger' ? 'bi-x-lg' : (type === 'warning' ? 'bi-exclamation-lg' : 'bi-check2');
            const kicker = meta?.kicker || (type === 'danger' ? 'Attention' : (type === 'warning' ? 'Notice' : 'Success'));
            const title = meta?.title || msg;
            const subtitle = meta?.subtitle || '';
            const thumbHtml = meta?.image
                ? `<div class="utsav-toast-thumb">
                        <img src="${meta.image}" alt="">
                        <span class="utsav-toast-thumb-check"><i class="bi bi-check2"></i></span>
                   </div>`
                : `<span class="utsav-toast-icon"><i class="bi ${icon}"></i></span>`;
            const ctaHtml = meta?.ctaUrl
                ? `<a href="${meta.ctaUrl}" class="utsav-toast-cta">${meta.ctaText || 'View'} <i class="bi bi-arrow-right"></i></a>`
                : '';

            const html =
                `<div id="${id}" class="toast show utsav-toast ${variant} border-0 mb-2" role="alert">
                    <div class="utsav-toast-inner">
                        ${thumbHtml}
                        <div class="utsav-toast-content">
                            <div class="utsav-toast-kicker">${kicker}</div>
                            <div class="utsav-toast-msg">${title}</div>
                            ${subtitle ? `<div class="utsav-toast-sub">${subtitle}</div>` : ''}
                        </div>
                        <div class="utsav-toast-actions">
                            ${ctaHtml}
                            <button type="button" class="utsav-toast-close" onclick="document.getElementById('${id}')?.remove()" aria-label="Close">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    </div>
                    <div class="utsav-toast-progress"></div>
                </div>`;
            let container = document.querySelector('.toast-container');
            if (!container) {
                container = document.createElement('div');
                container.className = 'toast-container';
                document.body.appendChild(container);
            }
            container.insertAdjacentHTML('beforeend', html);
            setTimeout(() => document.getElementById(id)?.remove(), 3800);
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
    <script>
        function utsavToggleReelMute(btn) {
            const card = btn.closest('.utsav-reel-card');
            const video = card ? card.querySelector('video') : null;
            const icon = btn.querySelector('i');
            if (video) {
                video.muted = !video.muted;
                if (icon) {
                    icon.classList.toggle('bi-volume-mute', video.muted);
                    icon.classList.toggle('bi-volume-up', !video.muted);
                }
            } else if (icon) {
                const isMuted = icon.classList.contains('bi-volume-mute');
                icon.classList.toggle('bi-volume-mute', !isMuted);
                icon.classList.toggle('bi-volume-up', isMuted);
            }
        }
        // Lazy-load Reel MP4 videos only when visible in viewport for fast initial page load
        (function() {
            const videos = document.querySelectorAll('video.utsav-reel-video[data-src]');
            if (!videos.length) return;
            const loadVideo = (v) => {
                if (v.dataset.loaded) return;
                v.dataset.loaded = '1';
                v.src = v.dataset.src;
                v.load();
                v.play().catch(() => {});
            };
            if ('IntersectionObserver' in window) {
                const io = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            loadVideo(entry.target);
                            io.unobserve(entry.target);
                        }
                    });
                }, { rootMargin: '250px' });
                videos.forEach(v => io.observe(v));
            } else {
                videos.forEach(loadVideo);
            }
        })();

        if (document.getElementById('utsavInstaSwiper') && typeof Swiper !== 'undefined') {
            new Swiper('#utsavInstaSwiper', {
                slidesPerView: 1.35,
                spaceBetween: 12,
                rewind: true,
                speed: 450,
                autoplay: {
                    delay: 2200,
                    disableOnInteraction: false,
                    pauseOnMouseEnter: true,
                },
                navigation: {
                    nextEl: '.utsav-insta-next',
                    prevEl: '.utsav-insta-prev',
                },
                pagination: {
                    el: '.utsav-insta-pagination',
                    clickable: true,
                },
                breakpoints: {
                    576: { slidesPerView: 2.2, spaceBetween: 14 },
                    768: { slidesPerView: 3, spaceBetween: 16 },
                    1200: { slidesPerView: 4, spaceBetween: 18 },
                }
            });
        }
    </script>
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
