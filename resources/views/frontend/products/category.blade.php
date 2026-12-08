@extends('layouts.app')
@section('full_title', $category->meta_title ?: $category->name . ' | ' . config('app.name'))
@section('meta_description', $category->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $category->description)), 155, ''))
@section('meta_keywords', $category->meta_keywords)
@section('og_title', $category->meta_title ?: $category->name)
@section('og_description', $category->meta_description)

@section('content')
<div class="breadcrumb-kkt">
    <div class="container">
        <nav><ol class="breadcrumb mb-0" style="font-size:.84rem;">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item active">Shop</li>
        </ol></nav>
    </div>
</div>

<section class="py-4">
    <div class="container">
        <div class="row g-4">
            {{-- Sidebar Filters (Desktop Only - M1) --}}
            <div class="col-lg-3 d-none d-lg-block">
                <div class="p-4 bg-white rounded-4 border" style="position:sticky;top:80px;">
                    <h6 class="fw-700 mb-4">Filters</h6>
                    <form method="GET" id="filter-form">
                        {{-- Categories --}}
                        <div class="mb-4">
                            <div class="fw-600 mb-2" style="font-size:.88rem;">Categories</div>
                            @foreach($categories as $cat)
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <a href="{{ route('shop.category', $cat->slug) }}" class="text-decoration-none" style="font-size:.85rem;color:{{ request()->route()->getName() === 'shop.category' && request()->route('categorySlug') === $cat->slug ? 'var(--kkt-primary)' : '#555' }};font-weight:{{ request()->route('categorySlug') === $cat->slug ? '700' : '400' }};">{{ $cat->name }}</a>
                                <span style="font-size:.72rem;color:#aaa;">{{ $cat->products_count }}</span>
                            </div>
                            @endforeach
                        </div>

                        {{-- Price Range --}}
                        <div class="mb-4">
                            <div class="fw-600 mb-2" style="font-size:.88rem;">Price Range</div>
                            <div class="d-flex gap-2 align-items-center">
                                <input type="number" name="min_price" class="form-control form-control-sm" placeholder="Min" value="{{ request('min_price') }}">
                                <span>—</span>
                                <input type="number" name="max_price" class="form-control form-control-sm" placeholder="Max" value="{{ request('max_price') }}">
                            </div>
                        </div>

                        {{-- Availability --}}
                        <div class="mb-4">
                            <div class="fw-600 mb-2" style="font-size:.88rem;">Availability</div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="in_stock" id="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                                <label class="form-check-label" for="in_stock" style="font-size:.84rem;">In Stock Only</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="on_sale" id="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                                <label class="form-check-label" for="on_sale" style="font-size:.84rem;">On Sale</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 btn-sm">Apply Filters</button>
                        <a href="{{ route('shop') }}" class="btn btn-outline-secondary w-100 btn-sm mt-2">Reset</a>
                    </form>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="col-lg-9">
                @if(!preg_match('/<h1\b/i', (string) $category->description))
                    <h1 class="visually-hidden">{{ $category->name }}</h1>
                @endif
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="text-muted" style="font-size:.88rem;">{{ $products->total() }} products found</span>
                    <select name="sort" class="form-select form-select-sm d-none d-lg-block" style="width:auto;" onchange="this.form.submit()" form="filter-form">
                        <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low → High</option>
                        <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
                        <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                    </select>
                </div>

                @if($products->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-search" style="font-size:3rem;color:#e9ecef;display:block;"></i>
                    <h5 class="mt-3 text-muted">No products found</h5>
                    <a href="{{ route('shop') }}" class="btn btn-primary mt-2">Browse All</a>
                </div>
                @else
                <div class="row g-3">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</section>
@php
    $hasSeoContent = trim(strip_tags((string) $category->description)) !== '';
    $categoryFaqs  = is_array($category->faqs) ? array_values(array_filter($category->faqs, fn($f) => !empty($f['question']) && !empty($f['answer']))) : [];
@endphp

@if($products->currentPage() === 1 && ($hasSeoContent || count($categoryFaqs)))
<style>
    .utsav-seo-box {
        background: #fcf9f4;
        border: 1px solid #eadfce;
        border-radius: 18px;
        padding: 28px 30px;
        color: #3d2a10;
        line-height: 1.75;
    }
    .utsav-seo-box h1 {
        font-size: 1.6rem;
        font-weight: 700;
        color: #573701;
        margin-bottom: 14px;
    }
    .utsav-seo-box h2 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #573701;
        margin-top: 22px;
        margin-bottom: 10px;
    }
    .utsav-seo-box h3 {
        font-size: 1.05rem;
        font-weight: 600;
        color: #7a5114;
        margin-top: 16px;
        margin-bottom: 8px;
    }
    .utsav-seo-box p {
        margin-bottom: 12px;
        font-size: 0.94rem;
    }
    .utsav-seo-box ul, .utsav-seo-box ol {
        padding-left: 20px;
        margin-bottom: 14px;
    }
    .utsav-seo-box li {
        margin-bottom: 6px;
        font-size: 0.93rem;
    }
    .utsav-faq-accordion .accordion-item {
        border: 1px solid #eadfce;
        border-radius: 12px !important;
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
    }
    .utsav-faq-accordion .accordion-button {
        font-weight: 600;
        color: #573701;
        background: #fff;
        box-shadow: none;
    }
    .utsav-faq-accordion .accordion-button:not(.collapsed) {
        background: #f7efe2;
        color: #573701;
    }
</style>

<section class="pb-5">
    <div class="container">
        @if($hasSeoContent)
            <div class="utsav-seo-box seo-content mb-4">{!! $category->description !!}</div>
        @endif

        @if(count($categoryFaqs))
            <div class="utsav-seo-box">
                <h2 class="mt-0 mb-3">Frequently Asked Questions</h2>
                <div class="accordion utsav-faq-accordion" id="categoryFaqAccordion">
                    @foreach($categoryFaqs as $faqIdx => $faq)
                        <div class="accordion-item">
                            <h3 class="accordion-header m-0" id="faq-heading-{{ $faqIdx }}">
                                <button class="accordion-button {{ $faqIdx === 0 ? '' : 'collapsed' }}"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#faq-collapse-{{ $faqIdx }}"
                                        aria-expanded="{{ $faqIdx === 0 ? 'true' : 'false' }}">
                                    {{ $faq['question'] }}
                                </button>
                            </h3>
                            <div id="faq-collapse-{{ $faqIdx }}"
                                 class="accordion-collapse collapse {{ $faqIdx === 0 ? 'show' : '' }}"
                                 data-bs-parent="#categoryFaqAccordion">
                                <div class="accordion-body" style="font-size:.92rem;color:#4b3820;">
                                    {!! nl2br(e($faq['answer'])) !!}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @php
                $faqSchema = [
                    '@context'   => 'https://schema.org',
                    '@type'      => 'FAQPage',
                    'mainEntity' => array_map(fn($f) => [
                        '@type'          => 'Question',
                        'name'           => $f['question'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text'  => $f['answer'],
                        ],
                    ], $categoryFaqs),
                ];
            @endphp
            <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
    </div>
</section>
@endif
@include('partials.mobile-shop-controls', ['categories' => $categories, 'resetUrl' => route('shop.category', $category->slug)])
@endsection
