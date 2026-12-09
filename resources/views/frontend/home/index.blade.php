@extends('layouts.app')
@section('title', setting('site_name', 'Sanni Cad Cam'))

@section('content')

    <style>
        @media (max-width: 767.98px) {
            .hero-carousel-wrap {
                padding: 8px 12px 0;
                margin-bottom: 0 !important;
            }
            .hero-carousel-wrap .carousel-inner {
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 8px 22px rgba(55, 33, 9, 0.10);
            }
            .hero-banner-mobile-img {
                width: 100%;
                height: auto;
                display: block;
                border-radius: 8px;
                object-fit: contain;
            }
            .cat-slide-section {
                padding-top: 16px !important;
                padding-bottom: 12px !important;
            }
        }
    </style>

    {{-- Hero Slider --}}
    @if ($banners->count())

        <div id="heroCarousel" class="carousel slide carousel-fade hero-carousel-wrap" data-bs-ride="carousel" data-bs-interval="5000">

            {{-- Slides --}}
            <div class="carousel-inner">

                @foreach ($banners as $i => $banner)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">

                        @if ($banner->link)
                            <a href="{{ $banner->link }}"
                               class="d-block"
                               @if($banner->open_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                        @endif

                        {{-- Desktop Image --}}
                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                            class="w-100 d-none d-md-block hero-banner-img">

                        {{-- Mobile Image --}}
                        <img src="{{ $banner->mobile_image ? asset('public/storage/' . $banner->mobile_image) : $banner->image_url }}"
                            alt="{{ $banner->title }}" class="w-100 d-block d-md-none hero-banner-mobile-img">

                        @if ($banner->link)
                            </a>
                        @endif

                    </div>
                @endforeach

            </div>

            {{-- Controls --}}
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>

            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>

        </div>
    @else
        {{-- Default Banner --}}
        <div class="hero-default-banner">

            {{-- Desktop --}}
            <img src="{{ base_public_url('assets/img/dummy.png') }}" alt="Banner"
                class="w-100 d-none d-md-block hero-banner-img">

            {{-- Mobile --}}
            <img src="{{ base_public_url('assets/img/dummy.png') }}" alt="Banner"
                class="w-100 d-block d-md-none hero-banner-mobile-img">

        </div>

    @endif





    @if ($featuredCategories->count())

        <section class="cat-slide-section">
            <div class="container-fluid px-3 px-lg-4 px-xxl-5 mt-1 mt-md-3 mb-2 mb-md-3">
                <div class="utsav-cat-grid">
                    @foreach ($featuredCategories as $cat)
                        <div class="utsav-cat-cell">
                            <a href="{{ route('shop.category', $cat->slug) }}"
                                class="cat-arch-card text-decoration-none">
                                <div class="cat-arch-img">
                                    @if ($cat->image)
                                        <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" loading="lazy">
                                    @else
                                        <img src="{{ base_public_url('assets/img/no-category.jpg') }}"
                                            alt="{{ $cat->name }}" loading="lazy">
                                    @endif
                                </div>
                                <div class="cat-arch-body">
                                    <h6 class="cat-arch-title">{{ $cat->name }}</h6>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

            </div>
        </section>

    @endif



    {{-- =========================
    ABOUT SECTION
========================== --}}






    {{-- Trending Products --}}
    @if ($trendingProducts->count())
        @php
            $__trTitle = trim(setting('section_trending_heading', 'Trending Collection'));
            $__trParts = explode(' ', $__trTitle, 2);
        @endphp
        <section class="py-5 utsav-showcase-band utsav-band-silk">
            <div class="container">
                <div class="utsav-section-bar">
                    <div class="utsav-section-bar-left">
                        @if(setting('section_trending_subheading', 'Most Loved'))
                            <span class="utsav-eyebrow">{{ setting('section_trending_subheading', 'Most Loved') }}</span>
                        @endif
                        <h2 class="utsav-section-heading">
                            {{ $__trParts[0] }}@if(!empty($__trParts[1])) <span class="utsav-heading-gold">{{ $__trParts[1] }}</span>@endif
                        </h2>
                        @if(setting('section_trending_content', 'Explore our handpicked collection of elegant jewelry, crafted to make every moment more special.'))
                            <p class="utsav-section-sub">{{ setting('section_trending_content', 'Explore our handpicked collection of elegant jewelry, crafted to make every moment more special.') }}</p>
                        @endif
                    </div>
                    <a href="{{ route('shop') }}" class="utsav-view-all-link d-none d-md-inline-flex">
                        <span>View All Collection</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-3 g-md-4">
                    @foreach ($trendingProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="d-md-none text-center mt-4">
                    <a href="{{ route('shop') }}" class="utsav-view-all-link">
                        <span>View All Collection</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Mid-Page Promotional / Ads Banner (Container Aligned with Top & Bottom Space) --}}
    <section class="utsav-ads-section py-4 py-md-5 bg-white">
        <div class="container">
            @if (isset($middleBanners) && $middleBanners->count() > 1)
                <div id="midAdsBannerCarousel" class="carousel slide utsav-ads-banner-card" data-bs-ride="carousel" data-bs-interval="5000">
                    <div class="carousel-inner">
                        @foreach ($middleBanners as $i => $adBanner)
                            @php
                                $adHref = $adBanner->link ? trim($adBanner->link) : null;
                                $adTarget = $adBanner->open_new_tab ? '_blank' : '_self';
                                $adRel = $adBanner->open_new_tab ? 'noopener noreferrer' : '';
                            @endphp
                            <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
                                @if ($adHref)
                                    <a href="{{ $adHref }}" target="{{ $adTarget }}" @if($adRel) rel="{{ $adRel }}" @endif class="d-block utsav-ads-link">
                                @endif
                                    <img src="{{ base_public_url('storage/' . $adBanner->image) }}"
                                         alt="{{ $adBanner->title ?? 'Promotional Offer' }}"
                                         class="utsav-ads-banner-img w-100 {{ $adBanner->mobile_image ? 'd-none d-md-block' : 'd-block' }}"
                                         loading="lazy">
                                    @if ($adBanner->mobile_image)
                                        <img src="{{ base_public_url('storage/' . $adBanner->mobile_image) }}"
                                             alt="{{ $adBanner->title ?? 'Promotional Offer' }}"
                                             class="utsav-ads-banner-img w-100 d-block d-md-none"
                                             loading="lazy">
                                    @endif
                                @if ($adHref)
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev utsav-ads-nav" type="button" data-bs-target="#midAdsBannerCarousel" data-bs-slide="prev" aria-label="Previous Ad">
                        <span class="utsav-ads-nav-btn"><i class="bi bi-chevron-left"></i></span>
                    </button>
                    <button class="carousel-control-next utsav-ads-nav" type="button" data-bs-target="#midAdsBannerCarousel" data-bs-slide="next" aria-label="Next Ad">
                        <span class="utsav-ads-nav-btn"><i class="bi bi-chevron-right"></i></span>
                    </button>
                </div>
            @elseif (isset($middleBanners) && $middleBanners->count() === 1)
                @php
                    $adBanner = $middleBanners->first();
                    $adHref = $adBanner->link ? trim($adBanner->link) : null;
                    $adTarget = $adBanner->open_new_tab ? '_blank' : '_self';
                    $adRel = $adBanner->open_new_tab ? 'noopener noreferrer' : '';
                @endphp
                <div class="utsav-ads-banner-card">
                    @if ($adHref)
                        <a href="{{ $adHref }}" target="{{ $adTarget }}" @if($adRel) rel="{{ $adRel }}" @endif class="d-block utsav-ads-link">
                    @endif
                        <img src="{{ base_public_url('storage/' . $adBanner->image) }}"
                             alt="{{ $adBanner->title ?? 'Promotional Offer' }}"
                             class="utsav-ads-banner-img w-100 {{ $adBanner->mobile_image ? 'd-none d-md-block' : 'd-block' }}"
                             loading="lazy">
                        @if ($adBanner->mobile_image)
                            <img src="{{ base_public_url('storage/' . $adBanner->mobile_image) }}"
                                 alt="{{ $adBanner->title ?? 'Promotional Offer' }}"
                                 class="utsav-ads-banner-img w-100 d-block d-md-none"
                                 loading="lazy">
                        @endif
                    @if ($adHref)
                        </a>
                    @endif
                </div>
            @else
                @php
                    $midDeskImg = trim((string) setting('mid_ad_desktop_image', ''));
                    $midMobImg  = trim((string) setting('mid_ad_mobile_image', ''));
                    $midAdHref  = trim((string) setting('mid_ad_link', '')) ?: route('shop');
                    $midAdTarget = setting('mid_ad_open_new_tab') ? '_blank' : '_self';
                    $midAdRel    = setting('mid_ad_open_new_tab') ? 'noopener noreferrer' : '';
                    $deskSrc     = $midDeskImg !== '' ? base_public_url('storage/' . $midDeskImg) : base_public_url('assets/img/collections.png');
                    $mobSrc      = $midMobImg !== '' ? base_public_url('storage/' . $midMobImg) : $deskSrc;
                @endphp
                <div class="utsav-ads-banner-card">
                    <a href="{{ $midAdHref }}" target="{{ $midAdTarget }}" @if($midAdRel) rel="{{ $midAdRel }}" @endif class="d-block utsav-ads-link">
                        <img src="{{ $deskSrc }}"
                             alt="Utsav by Shyamoraa — Festive & Bridal Collection"
                             class="utsav-ads-banner-img w-100 {{ $mobSrc !== $deskSrc ? 'd-none d-md-block' : 'd-block' }}"
                             loading="lazy">
                        @if ($mobSrc !== $deskSrc)
                            <img src="{{ $mobSrc }}"
                                 alt="Utsav by Shyamoraa — Festive & Bridal Collection"
                                 class="utsav-ads-banner-img w-100 d-block d-md-none"
                                 loading="lazy">
                        @endif
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Flash Sale --}}
    @if ($saleProducts->count())
        <section class="py-5"
            style="
                    background:
                    radial-gradient(circle at top right, rgba(255, 255, 255, 0.08), transparent 25%),
                    linear-gradient(135deg, #ffffff 0%, #ffffff 40%, #ffffff 100%);
                    ">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                        Limited Time Offers
                    </span>
                    <h2 class="category-main-title">
                        Flash Sale
                    </h2>
                    <p class="text-dark">
                        Don't miss our exclusive flash sale! Shop stunning necklaces, earrings, rings, bracelets, and
                        jewelry sets at unbeatable prices for a limited time.
                    </p>
                </div>
                <div class="row g-3">
                    @foreach ($saleProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- New Arrivals --}}
    @if ($newArrivals->count())
        @php
            $__naTitle = trim(setting('section_new_arrivals_heading', 'New Arrivals'));
            $__naParts = explode(' ', $__naTitle, 2);
        @endphp
        <section class="py-5 utsav-showcase-band utsav-band-ivory">
            <div class="container">
                <div class="utsav-section-bar">
                    <div class="utsav-section-bar-left">
                        @if(setting('section_new_arrivals_subheading', 'Fresh Collections'))
                            <span class="utsav-eyebrow">{{ setting('section_new_arrivals_subheading', 'Fresh Collections') }}</span>
                        @endif
                        <h2 class="utsav-section-heading">
                            {{ $__naParts[0] }}@if(!empty($__naParts[1])) <span class="utsav-heading-gold">{{ $__naParts[1] }}</span>@endif
                        </h2>
                        @if(setting('section_new_arrivals_content', 'Discover our newest jewelry collection featuring elegant necklaces, sparkling earrings, stylish rings, bracelets, and timeless accessories crafted for every occasion.'))
                            <p class="utsav-section-sub">{{ setting('section_new_arrivals_content', 'Discover our newest jewelry collection featuring elegant necklaces, sparkling earrings, stylish rings, bracelets, and timeless accessories crafted for every occasion.') }}</p>
                        @endif
                    </div>
                    <a href="{{ route('shop', ['sort' => 'latest']) }}" class="utsav-view-all-link d-none d-md-inline-flex">
                        <span>Shop New In</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-3 g-md-4">
                    @foreach ($newArrivals as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="d-md-none text-center mt-4">
                    <a href="{{ route('shop', ['sort' => 'latest']) }}" class="utsav-view-all-link">
                        <span>Shop New In</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif

    {{-- Best Sellers --}}
    @if ($bestSellers->count())
        @php
            $__bsTitle = trim(setting('section_best_seller_heading', 'Best Sellers'));
            $__bsParts = explode(' ', $__bsTitle, 2);
        @endphp
        <section class="py-5 utsav-showcase-band utsav-band-bestseller">
            <div class="container">
                <div class="utsav-section-bar">
                    <div class="utsav-section-bar-left">
                        @if(setting('section_best_seller_subheading', 'Customer Favorites'))
                            <span class="utsav-eyebrow">{{ setting('section_best_seller_subheading', 'Customer Favorites') }}</span>
                        @endif
                        <h2 class="utsav-section-heading">
                            {{ $__bsParts[0] }}@if(!empty($__bsParts[1])) <span class="utsav-heading-gold">{{ $__bsParts[1] }}</span>@endif
                        </h2>
                        @if(setting('section_best_seller_content', 'Explore our best-selling jewelry collection featuring timeless necklaces, elegant earrings, stylish rings, bracelets, and premium accessories loved by our customers.'))
                            <p class="utsav-section-sub">{{ setting('section_best_seller_content', 'Explore our best-selling jewelry collection featuring timeless necklaces, elegant earrings, stylish rings, bracelets, and premium accessories loved by our customers.') }}</p>
                        @endif
                    </div>
                    <a href="{{ route('shop', ['sort' => 'popular']) }}" class="utsav-view-all-link d-none d-md-inline-flex">
                        <span>View Best Sellers</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="row g-3 g-md-4">
                    @foreach ($bestSellers as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="d-md-none text-center mt-4">
                    <a href="{{ route('shop', ['sort' => 'popular']) }}" class="utsav-view-all-link">
                        <span>View Best Sellers</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </section>
    @endif


    {{-- Instagram Reels Showcase (@utsavbyshyamoraa) --}}
    @php
        $instaProfileUrl = setting('instagram_url', 'https://www.instagram.com/utsavbyshyamoraa');
        $instaReelsUrl   = rtrim($instaProfileUrl, '/') . '/reels/';
        $savedReels      = collect(range(1, 7))
            ->map(fn($idx) => trim((string) setting('instagram_reel_' . $idx, '')))
            ->values();
        $savedReelProdIds = collect(range(1, 7))
            ->map(fn($idx) => (int) setting('instagram_reel_product_' . $idx, 0))
            ->values();
        $taggedReelProducts = $savedReelProdIds->filter()->isNotEmpty()
            ? \App\Models\Product::active()->with('images')->whereIn('id', $savedReelProdIds->filter()->unique())->get()->keyBy('id')
            : collect();
        $reelShowcaseProducts = $trendingProducts
            ->concat($newArrivals)
            ->concat($bestSellers)
            ->unique('id')
            ->take(7)
            ->values();
        $reelLikes = ['1.4k', '2.1k', '980', '1.8k', '1.1k', '2.4k', '890', '1.6k'];
    @endphp
    <section class="py-5 utsav-insta-band">
        <div class="container">
            <div class="utsav-section-bar">
                <div class="utsav-section-bar-left is-wide">
                    <span class="utsav-eyebrow">
                        <i class="bi bi-instagram me-1"></i> &#64;utsavbyshyamoraa
                    </span>
                    <h2 class="utsav-section-heading utsav-heading-nowrap">
                        Loved By <span class="utsav-heading-gold">Queens Like You</span>
                    </h2>
                    <p class="utsav-section-sub">
                        Effortless grace in every frame &mdash; discover the designs everyone can&rsquo;t stop wearing.
                    </p>
                </div>
                <a href="{{ $instaProfileUrl }}" target="_blank" rel="noopener noreferrer" class="utsav-insta-follow-btn d-none d-md-inline-flex">
                    <span class="utsav-insta-ring"><i class="bi bi-instagram"></i></span>
                    <span>Follow &#64;utsavbyshyamoraa</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="swiper utsav-insta-swiper" id="utsavInstaSwiper">
                <div class="swiper-wrapper">
                    @for ($rSlot = 0; $rSlot < max(7, $reelShowcaseProducts->count()); $rSlot++)
                        @php
                            $rawReelUrl = $savedReels->get($rSlot);
                            $uploadedVid = trim((string) setting('instagram_reel_video_' . ($rSlot + 1), ''));
                            $localReelHyphen = 'assets/reels/reel-' . ($rSlot + 1) . '.mp4';
                            $localReelPlain  = 'assets/reels/reel' . ($rSlot + 1) . '.mp4';
                            $videoSrc = null;
                            if ($uploadedVid !== '') {
                                $videoSrc = base_public_url('storage/' . $uploadedVid);
                            } elseif ($rawReelUrl && preg_match('/\.(mp4|webm|ogg|m4v)(\?.*)?$/i', $rawReelUrl)) {
                                $videoSrc = $rawReelUrl;
                            } elseif (file_exists(public_path($localReelPlain))) {
                                $videoSrc = base_public_url($localReelPlain);
                            } elseif (file_exists(public_path($localReelHyphen))) {
                                $videoSrc = base_public_url($localReelHyphen);
                            }

                            $reelEmbedUrl = null;
                            if (!$videoSrc && $rawReelUrl && preg_match('#instagram\.com/(?:reel|p|tv)/([A-Za-z0-9_-]+)#i', $rawReelUrl, $m)) {
                                $reelEmbedUrl = 'https://www.instagram.com/reel/' . $m[1] . '/embed/';
                            }
                            $reelInstaHref = ($rawReelUrl && preg_match('#instagram\.com/#i', $rawReelUrl)) ? $rawReelUrl : $instaReelsUrl;

                            $taggedId = $savedReelProdIds->get($rSlot);
                            $reelProd = ($taggedId && $taggedReelProducts->has($taggedId))
                                ? $taggedReelProducts->get($taggedId)
                                : $reelShowcaseProducts->get($rSlot);
                        @endphp

                        @if ($reelEmbedUrl)
                            <div class="swiper-slide">
                                <div class="utsav-reel-card is-embed">
                                    <iframe src="{{ $reelEmbedUrl }}"
                                            title="Utsav By Shyamoraa Instagram Reel {{ $rSlot + 1 }}"
                                            loading="lazy"
                                            allowtransparency="true"
                                            allowfullscreen="true"
                                            frameborder="0"
                                            scrolling="no"></iframe>
                                </div>
                            </div>
                        @elseif ($reelProd)
                            <div class="swiper-slide">
                                <div class="utsav-reel-card">
                                    <a href="{{ $reelInstaHref }}" target="_blank" rel="noopener noreferrer" class="utsav-reel-media-link" aria-label="Watch {{ $reelProd->name }} reel on Instagram">
                                        @if ($videoSrc)
                                            <video class="utsav-reel-bg utsav-reel-video" autoplay muted loop playsinline preload="none" poster="{{ $reelProd->thumbnail_url }}" data-src="{{ $videoSrc }}">
                                            </video>
                                        @else
                                            <img src="{{ $reelProd->thumbnail_url }}"
                                                 alt="{{ $reelProd->name }}"
                                                 class="utsav-reel-bg utsav-reel-motion"
                                                 loading="lazy">
                                        @endif
                                        <div class="utsav-reel-scrim"></div>

                                        <div class="utsav-reel-caption-over">
                                            <span class="utsav-reel-look-pill">
                                                <i class="bi bi-stars utsav-reel-pill-spark"></i>
                                                <span>See The Shine</span>
                                                <i class="bi bi-arrow-up-right"></i>
                                            </span>
                                        </div>
                                    </a>

                                    {{-- Top-Right Mute / Sound Icon --}}
                                    <button type="button" class="utsav-reel-mute" aria-label="Toggle reel sound" onclick="utsavToggleReelMute(this)">
                                        <i class="bi bi-volume-mute"></i>
                                    </button>

                                    {{-- Shop-the-Reel Mini Product Bar (kept as requested) --}}
                                    <a href="{{ route('product.show', $reelProd->slug) }}" class="utsav-reel-shopbar">
                                        <img src="{{ $reelProd->thumbnail_url }}" alt="{{ $reelProd->name }}" class="utsav-reel-shop-thumb" loading="lazy">
                                        <div class="utsav-reel-shop-meta">
                                            <div class="utsav-reel-shop-title">{{ Str::limit($reelProd->name, 24) }}</div>
                                            <div class="utsav-reel-shop-price">&#8377;{{ number_format($reelProd->effective_price, 0) }}</div>
                                        </div>
                                        <span class="utsav-reel-shop-btn">
                                            Shop <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    @endfor
                </div>

                {{-- Centered Carousel Controls (< • • >) --}}
                <div class="utsav-insta-controls">
                    <button type="button" class="utsav-insta-nav utsav-insta-prev" aria-label="Previous Reels">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <div class="utsav-insta-pagination"></div>
                    <button type="button" class="utsav-insta-nav utsav-insta-next" aria-label="Next Reels">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
            </div>

            <div class="d-md-none text-center mt-4">
                <a href="{{ $instaProfileUrl }}" target="_blank" rel="noopener noreferrer" class="utsav-insta-follow-btn">
                    <span class="utsav-insta-ring"><i class="bi bi-instagram"></i></span>
                    <span>Follow &#64;utsavbyshyamoraa</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

@endsection
