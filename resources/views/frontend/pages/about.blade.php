@extends('layouts.app')
@section('full_title', 'About Us | ' . setting('site_name', config('app.name')))
@section('meta_description', 'Learn about ' . setting('site_name', config('app.name')) . ': our story, our craftsmanship and our promise of quality. ' . setting('site_tagline', ''))

@section('content')
    {{-- =========================
        BREADCRUMB
    ========================== --}}
    <div class="breadcrumb-kkt">
        <div class="container">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}">Home</a>
                    </li>

                    <li class="breadcrumb-item active">
                        About Us
                    </li>
                </ol>
            </nav>
        </div>
    </div>



    {{-- =========================
    ABOUT SECTION
========================== --}}
    <section class="about-hero py-5">
        <div class="container">

            <div class="row align-items-center g-5">

                <!-- Left Content -->
                <div class="col-lg-7">

                    <span class="about-badge">
                        About UTSAV
                    </span>

                    <h1 class="about-title mt-3">
                        Crafting Timeless Elegance for Every Occasion
                    </h1>

                    <p class="about-subtitle">
                        Premium Jewelry Designed to Celebrate Your Style
                    </p>

                    <p class="about-text">
                        <strong>UTSAV</strong> is a premium jewelry brand dedicated to creating
                        elegant, timeless, and fashionable jewelry for every woman. Our
                        carefully curated collections include necklaces, earrings, rings,
                        bracelets, pendant sets, and statement pieces crafted with precision
                        and attention to detail.
                    </p>

                    <p class="about-text">
                        We believe jewelry is more than an accessory—it's a reflection of your
                        personality and confidence. Whether you're celebrating a wedding,
                        festival, anniversary, or simply expressing your everyday style,
                        UTSAV brings elegance to every special moment.
                    </p>

                </div>

                <!-- Right Card -->
                <div class="col-lg-5">

                    <div class="about-card">

                        <h3>
                            Our Collections
                        </h3>

                        <div class="row g-3 mt-2">

                            <div class="col-6">
                                <div class="feature-box">
                                    Necklace Collection
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Pendant Sets
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Statement Earrings
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Elegant Rings
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Bracelets & Bangles
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Pearl Jewelry
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Bridal Collection
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="feature-box">
                                    Gift Collection
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

            <!-- Why Choose -->
            <div class="row mt-5">

                <div class="col-lg-12">

                    <div class="mission-box">

                        <h2>
                            Why Choose UTSAV?
                        </h2>

                        <p class="about-text">
                            At <strong>UTSAV</strong>, we believe jewelry is more than an
                            accessory—it's an expression of confidence, elegance, and timeless
                            beauty. Every design is thoughtfully crafted to complement your
                            unique personality and every special occasion.
                        </p>

                        <p class="about-text mb-0">
                            From everyday essentials to luxurious statement pieces, our
                            collections combine premium craftsmanship with contemporary
                            fashion, ensuring beauty, comfort, and lasting brilliance.
                        </p>

                    </div>

                </div>

            </div>

            <!-- Craftsmanship -->
            <div class="row mt-5">

                <div class="col-lg-12">

                    <div class="mission-box">

                        <h2>
                            Crafted with Excellence
                        </h2>

                        <p class="about-text">
                            Every UTSAV jewelry piece is carefully designed by skilled artisans
                            using premium-quality materials and modern craftsmanship to ensure
                            exceptional beauty and durability.
                        </p>

                        <p class="about-text">
                            Our commitment to quality and elegance allows you to enjoy jewelry
                            that remains fashionable today and treasured for years to come.
                        </p>

                    </div>

                </div>

            </div>

            <!-- Why Customers Love -->
            <div class="mt-4">

                <div class="about-card">

                    <h3>
                        Why Customers Love UTSAV
                    </h3>

                    <div class="row g-3 mt-2">

                        <div class="col-6">
                            <div class="feature-box">
                                Premium Quality
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Elegant Designs
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Latest Trends
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Affordable Luxury
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Comfortable to Wear
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Secure Shopping
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Fast Delivery
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="feature-box">
                                Easy Returns
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- Mission -->
            <div class="row mt-5">

                <div class="col-lg-12">

                    <div class="mission-box">

                        <h2>
                            Our Mission
                        </h2>

                        <p>
                            At <strong>UTSAV</strong>, our mission is to make premium-quality
                            jewelry accessible to everyone by combining timeless designs,
                            exceptional craftsmanship, and affordable luxury. We strive to
                            create jewelry that celebrates every milestone and makes every
                            moment unforgettable.
                        </p>

                    </div>

                </div>

            </div>

            
        </div>
    </section>
@endsection
