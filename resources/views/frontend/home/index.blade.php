@extends('layouts.app')
@section('title', setting('site_name', 'Sanni Cad Cam'))

@section('content')

    {{-- Hero Slider --}}
    @if ($banners->count())

        <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">

            {{-- Indicators --}}
            <div class="carousel-indicators">
                @foreach ($banners as $i => $banner)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}"
                        class="{{ $i === 0 ? 'active' : '' }}">
                    </button>
                @endforeach
            </div>

            {{-- Slides --}}
            <div class="carousel-inner">

                @foreach ($banners as $i => $banner)
                    <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">

                        @if ($banner->link)
                            <a href="{{ $banner->link }}">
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
            <div class="container mt-4 mb-4">
                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <h3 class="fw-bold">Our Category </h3>
                        <p class="text-muted mb-0">Explore Our Popular Categories</p>
                    </div>
                </div>
                <div class="cat-swiper-wrap">
                    <button class="cat-nav-btn cat-prev"><i class="bi bi-chevron-left"></i></button>

                    <div class="swiper cat-swiper">
                        <div class="swiper-wrapper">

                            @foreach ($featuredCategories as $cat)
                                <div class="swiper-slide">
                                    <a href="{{ route('shop.category', $cat->slug) }}"
                                        class="cat-slide-card text-decoration-none">
                                        <div class="cat-slide-img">
                                            @if ($cat->image)
                                                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}">
                                            @else
                                                <img src="{{ base_public_url('assets/img/no-category.jpg') }}"
                                                    alt="{{ $cat->name }}">
                                            @endif
                                        </div>
                                        <h6>{{ $cat->name }}</h6>
                                    </a>
                                </div>
                            @endforeach

                        </div>
                    </div>

                    <button class="cat-nav-btn cat-next"><i class="bi bi-chevron-right"></i></button>

                </div>

            </div>
        </section>



        <section class="cat-slide-section py-5">
            <div class="container">

                <div class="row mb-4">
                    <div class="col-12 text-center">
                        <h3 class="fw-bold">Gifting Guide</h3>
                        <p class="text-muted mb-0">Explore Our Popular Categories</p>
                    </div>
                </div>

                <div class="row g-4 justify-content-center">

                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="card border-0 h-100">
                            <img src="{{ base_public_url('assets/img/cat/01.webp') }}" class="card-img-top img-fluid"
                                alt="Category">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="card border-0 h-100">
                            <img src="{{ base_public_url('assets/img/cat/02.webp') }}" class="card-img-top img-fluid"
                                alt="Category">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="card border-0 h-100">
                            <img src="{{ base_public_url('assets/img/cat/03.webp') }}" class="card-img-top img-fluid"
                                alt="Category">
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-sm-6 col-6">
                        <div class="card border-0 h-100">
                            <img src="{{ base_public_url('assets/img/cat/04.webp') }}" class="card-img-top img-fluid"
                                alt="Category">
                        </div>
                    </div>

                </div>

            </div>
        </section>

        @once
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    new Swiper('.cat-swiper', {
                        slidesPerView: 6,
                        spaceBetween: 18,
                        navigation: {
                            nextEl: '.cat-next',
                            prevEl: '.cat-prev',
                        },
                        breakpoints: {
                            0: {
                                slidesPerView: 3.2,
                                spaceBetween: 8
                            },
                            480: {
                                slidesPerView: 4,
                                spaceBetween: 10
                            },
                            768: {
                                slidesPerView: 4.5,
                                spaceBetween: 14
                            },
                            992: {
                                slidesPerView: 5,
                                spaceBetween: 16
                            },
                            1200: {
                                slidesPerView: 6,
                                spaceBetween: 18
                            },
                        }
                    });
                });
            </script>
        @endonce

    @endif



    {{-- =========================
    ABOUT SECTION
========================== --}}






    {{-- Trending Products --}}
    @if ($trendingProducts->count())
        <section class="py-5"
            style="
            background:radial-gradient(circle at top right, rgb(241 226 203), #f4e6d1 30%), linear-gradient(180deg, #F8FCFB 0%, #F1FAF8 50%, #ECF7F5 100%);
            ">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                        Most Loved
                    </span>
                    <h2 class="category-main-title">
                        Trending Collection
                    </h2>
                    <p class="text-dark">
                        Explore our trending jewelry collection featuring stylish necklaces, elegant earrings, beautiful
                        rings, bracelets, and premium accessories loved by fashion enthusiasts.
                    </p>
                </div>

                <div class="row g-3">
                    @foreach ($trendingProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('shop') }}" class="btn btn-outline-pink px-4">View All Products</a>
                </div>
            </div>
        </section>
    @endif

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
        <section class="py-5"
            style="
            background:
            radial-gradient(circle at top right,
            rgba(20,184,166,.08),
            transparent 30%),
            linear-gradient(
            180deg,
            #F8FCFB 0%,
            #F1FAF8 50%,
            #ECF7F5 100%
            );

            ">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                        Fresh Collections
                    </span>
                    <h2 class="category-main-title">
                        New Arrivals
                    </h2>
                    <p class="text-dark">
                        Discover our newest jewelry collection featuring elegant necklaces, sparkling earrings, stylish
                        rings, bracelets, and timeless accessories crafted for every occasion.
                    </p>
                </div>

                <div class="row g-3">
                    @foreach ($newArrivals as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Best Sellers --}}
    @if ($bestSellers->count())
        <section class="py-5"
            style="
                    background:
                    radial-gradient(circle at top right, rgb(241 226 203), #f4e6d1 30%), linear-gradient(180deg, #F8FCFB 0%, #F1FAF8 50%, #ECF7F5 100%);
                    ">
            <div class="container">
                <div class="section-header text-center mb-5">
                    <span class="category-mini-title">
                        Customer Favorites
                    </span>
                    <h2 class="category-main-title">
                        Best Sellers
                    </h2>
                    <p class="text-dark">
                        Explore our best-selling jewelry collection featuring timeless necklaces, elegant earrings, stylish
                        rings, bracelets, and premium accessories loved by our customers.
                    </p>
                </div>
                <div class="row g-3">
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
                            <a href="{{ route('blog.show', $blog->slug) }}" class="text-decoration-none">
                                <div style="border-radius:14px;overflow:hidden;border:1px solid #e9ecef;transition:all .25s;"
                                    onmouseover="this.style.boxShadow='0 4px 20px rgba(46,111,64,.1)'"
                                    onmouseout="this.style.boxShadow=''">
                                    <img src="{{ $blog->thumbnail_url }}"
                                        style="width:100%;height:200px;object-fit:cover;" alt="{{ $blog->title }}">
                                    <div class="p-4">
                                        <div
                                            style="font-size:.75rem;color:var(--kkt-primary);font-weight:600;margin-bottom:8px;">
                                            {{ $blog->published_at?->format('d M Y') }}</div>
                                        <h6 style="font-weight:700;color:var(--kkt-dark);">
                                            {{ Str::limit($blog->title, 60) }}</h6>
                                        <p style="font-size:.84rem;color:#6c757d;">{{ Str::limit($blog->excerpt, 100) }}
                                        </p>
                                        <span style="color:var(--kkt-primary);font-size:.84rem;font-weight:600;">Read More
                                            →</span>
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
