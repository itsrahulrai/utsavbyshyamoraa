@extends('layouts.app')
@section('title', setting('site_name', 'Sanni Cad Cam'))

@section('content')

    <style>
        @media (max-width: 767.98px) {
            .hero-carousel-wrap {
                padding: 10px 12px 0;
            }
            .hero-carousel-wrap .carousel-inner {
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 10px 26px rgba(87, 55, 1, 0.10);
            }
            .hero-banner-mobile-img {
                width: 100%;
                aspect-ratio: 4 / 3;
                object-fit: cover;
                border-radius: 16px;
            }
            .hero-carousel-wrap .carousel-indicators {
                position: static;
                margin: 12px 0 4px;
                gap: 6px;
            }
            .hero-carousel-wrap .carousel-indicators [data-bs-target] {
                width: 8px;
                height: 8px;
                border-radius: 50%;
                background-color: #cbb89d;
                border: 0;
                opacity: 1;
                transition: transform 0.2s ease, background-color 0.2s ease;
            }
            .hero-carousel-wrap .carousel-indicators .active {
                background-color: #573701;
                transform: scale(1.25);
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

            {{-- Indicators (below banner on mobile) --}}
            <div class="carousel-indicators">
                @foreach ($banners as $i => $banner)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}">
                    </button>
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
            <div class="container-fluid px-3 px-lg-4 px-xxl-5 mt-3 mb-3">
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
                    <a href="{{ route('shop') }}" class="utsav-view-all-link">
                        <span>View All Collection</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-3 g-md-4">
                    @foreach ($trendingProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Mid-Page Promotional / Ads Banner (Full-Width with Top & Bottom Space) --}}
    <section class="utsav-ads-section py-4 py-md-5 bg-white">
        <div class="container-fluid px-0">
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
                <div class="utsav-ads-banner-card">
                    <a href="{{ route('shop') }}" class="d-block utsav-ads-link">
                        <img src="{{ base_public_url('assets/img/collections.png') }}"
                             alt="Utsav by Shyamoraa — Festive & Bridal Collection"
                             class="utsav-ads-banner-img w-100 d-block"
                             loading="lazy">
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
                    <a href="{{ route('shop', ['sort' => 'latest']) }}" class="utsav-view-all-link">
                        <span>Shop New In</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                <div class="row g-3 g-md-4">
                    @foreach ($newArrivals as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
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
                    <a href="{{ route('shop', ['sort' => 'popular']) }}" class="utsav-view-all-link">
                        <span>View Best Sellers</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="row g-3 g-md-4">
                    @foreach ($bestSellers as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif


    {{-- Latest Blog --}}
    @if ($latestBlogs->count())
        <section class="py-5">
            <div class="container">
                <div class="section-header">
                    <span class="badge-label">📖 Blog</span>
                    <h2>Latest Industry Updates</h2>
                </div>
                <div class="row g-3">
                    @foreach ($latestBlogs as $blog)
                                                <div class="col-md-4">
                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-decoration-none d-block h-100">
                                <div class="utsav-blog-card h-100">
                                    <div class="utsav-blog-img-wrap">
                                        <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}" loading="lazy">
                                    </div>
                                    <div class="p-4">
                                        <div class="utsav-blog-date">{{ $blog->published_at?->format('d M Y') }}</div>
                                        <h6 class="utsav-blog-title">{{ Str::limit($blog->title, 60) }}</h6>
                                        <p class="utsav-blog-excerpt">{{ Str::limit($blog->excerpt, 100) }}</p>
                                        <span class="utsav-blog-more">Read More <i class="bi bi-arrow-right ms-1"></i></span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

@endsection
