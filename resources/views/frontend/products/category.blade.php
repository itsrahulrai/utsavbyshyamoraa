@extends('layouts.app')
@section('full_title', $category->meta_title ?: $category->name . ' | ' . config('app.name'))
@section('meta_description', $category->meta_description ?: \Illuminate\Support\Str::limit(trim(strip_tags((string) $category->description)), 155, ''))
@section('meta_keywords', $category->meta_keywords)
@section('og_title', $category->meta_title ?: $category->name)
@section('og_description', $category->meta_description)

@section('content')
@php
    $hasSeoContent = trim(strip_tags((string) $category->description)) !== '';
    $categoryFaqs  = is_array($category->faqs) ? array_values(array_filter($category->faqs, fn($f) => !empty($f['question']) && !empty($f['answer']))) : [];
    $sliderMin = (int) (request('min_price') ?: 0);
    $sliderMax = (int) (request('max_price') ?: 10000);
@endphp

<div class="breadcrumb-kkt">
    <div class="container">
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">
                        <i class="bi bi-house-door-fill me-1"></i>
                        Home
                    </a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('shop') }}">Shop</a>
                </li>
                <li class="breadcrumb-item active">{{ $category->name }}</li>
            </ol>
        </nav>
    </div>
</div>

{{-- Luxury Category Editorial Header --}}
<section class="utsav-shop-hero">
    <div class="container">
        <div class="utsav-shop-hero-inner">
            <div>
                <span class="utsav-eyebrow">Utsav By Shyamoraa &bull; {{ $category->name }}</span>
                <h1 class="utsav-shop-title">
                    {{ $category->name }} <span class="utsav-heading-gold">Collection</span>
                </h1>
                <p class="utsav-shop-sub mb-0">
                    Not just jewellery to wear, but little keepsakes of joy made to stay with you forever.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-4 pb-5 pb-lg-4">
    <div class="container">
        <div class="row g-4">
            {{-- Sidebar Filters (Desktop Only) --}}
            <div class="col-lg-3 d-none d-lg-block">
                <div class="utsav-filter-card">
                    <div class="utsav-filter-head">
                        <h6><i class="bi bi-sliders2 me-2"></i>Filter</h6>
                        <a href="{{ route('shop.category', $category->slug) }}" class="utsav-filter-reset-link">Clear All</a>
                    </div>
                    <div class="utsav-filter-body">
                        <form method="GET" id="filter-form">
                            {{-- Categories --}}
                            <div class="utsav-filter-group">
                                <div class="utsav-filter-label">Categories</div>
                                <div class="utsav-filter-cat-list">
                                    @foreach($categories as $cat)
                                        @php $isCatActive = request()->route('categorySlug') === $cat->slug; @endphp
                                        <a href="{{ route('shop.category', $cat->slug) }}"
                                           class="utsav-filter-cat-row {{ $isCatActive ? 'is-active' : '' }}">
                                            <span class="utsav-filter-cat-name">{{ $cat->name }}</span>
                                            <span class="utsav-filter-cnt">{{ $cat->products_count }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Price Range Slider --}}
                            <div class="utsav-filter-group">
                                <div class="utsav-filter-label">Price Range (&#8377;)</div>
                                <div class="utsav-range-wrap mb-3">
                                    <div class="utsav-range-track"></div>
                                    <div class="utsav-range-fill" id="utsavRangeFill"></div>
                                    <input type="range" id="utsavRangeMin" min="0" max="10000" step="50" value="{{ min(10000, max(0, $sliderMin)) }}" aria-label="Minimum price slider">
                                    <input type="range" id="utsavRangeMax" min="0" max="10000" step="50" value="{{ min(10000, max(0, $sliderMax)) }}" aria-label="Maximum price slider">
                                </div>
                                <div class="d-flex gap-2 align-items-center">
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text utsav-price-prefix">&#8377;</span>
                                        <input type="number" name="min_price" id="utsavInputMin" class="form-control utsav-filter-input" placeholder="Min" value="{{ request('min_price') }}">
                                    </div>
                                    <span class="text-muted">&ndash;</span>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text utsav-price-prefix">&#8377;</span>
                                        <input type="number" name="max_price" id="utsavInputMax" class="form-control utsav-filter-input" placeholder="Max" value="{{ request('max_price') }}">
                                    </div>
                                </div>
                            </div>

                            {{-- Availability --}}
                            <div class="utsav-filter-group border-0 pb-0 mb-3">
                                <div class="utsav-filter-label">Availability</div>
                                <label class="utsav-filter-check-row" for="in_stock">
                                    <input class="form-check-input m-0" type="checkbox" name="in_stock" id="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }}>
                                    <span>In Stock Only</span>
                                </label>
                                <label class="utsav-filter-check-row" for="on_sale">
                                    <input class="form-check-input m-0" type="checkbox" name="on_sale" id="on_sale" value="1" {{ request('on_sale') ? 'checked' : '' }}>
                                    <span>On Sale / Festive Deals</span>
                                </label>
                            </div>

                            <button type="submit" class="utsav-filter-apply-btn w-100">Apply Filters</button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Products Grid --}}
            <div class="col-lg-9">
                <div class="utsav-shop-toolbar">
                    <div class="utsav-shop-toolbar-left">
                        @if(request()->filled('min_price') || request()->filled('max_price') || request()->boolean('in_stock') || request()->boolean('on_sale'))
                            <a href="{{ route('shop.category', $category->slug) }}" class="utsav-active-filter-clear">
                                <i class="bi bi-x-circle me-1"></i> Reset Filters
                            </a>
                        @endif
                    </div>

                    <div class="d-none d-lg-flex align-items-center gap-2 utsav-sort-box">
                        <span class="utsav-sort-label">Sort by:</span>
                        <select name="sort" class="form-select form-select-sm utsav-sort-select" onchange="this.form.submit()" form="filter-form">
                            <option value="latest" {{ request('sort','latest') === 'latest' ? 'selected' : '' }}>Newest First</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low &rarr; High</option>
                            <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High &rarr; Low</option>
                            <option value="popular" {{ request('sort') === 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                    </div>
                </div>

                @if($products->isEmpty())
                <div class="utsav-shop-empty">
                    <i class="bi bi-gem"></i>
                    <h5>No jewellery matched your filters</h5>
                    <p class="text-muted small mb-3">Try clearing your price or availability filters to explore all {{ $category->name }} pieces.</p>
                    <a href="{{ route('shop.category', $category->slug) }}" class="utsav-filter-apply-btn d-inline-flex px-4 text-decoration-none">View All {{ $category->name }}</a>
                </div>
                @else
                <div class="row g-2 g-sm-3 g-md-4">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
                @if($products->hasPages())
                <div class="mt-4 utsav-shop-pagination">{{ $products->onEachSide(1)->links() }}</div>
                @endif
                @endif
            </div>
        </div>
    </div>
</section>

@if($products->currentPage() === 1 && count($categoryFaqs))
<style>
    .utsav-seo-box {
        background: #fcf9f4;
        border: 1px solid #eadfce;
        border-radius: 18px;
        padding: 28px 30px;
        color: #3d2a10;
        line-height: 1.75;
    }
    .utsav-seo-box h1 { font-size: 1.6rem; font-weight: 700; color: #573701; margin-bottom: 14px; }
    .utsav-seo-box h2 { font-size: 1.25rem; font-weight: 700; color: #573701; margin-top: 22px; margin-bottom: 10px; }
    .utsav-seo-box h3 { font-size: 1.05rem; font-weight: 600; color: #7a5114; margin-top: 16px; margin-bottom: 8px; }
    .utsav-seo-box p { margin-bottom: 12px; font-size: 0.94rem; }
    .utsav-seo-box ul, .utsav-seo-box ol { padding-left: 20px; margin-bottom: 14px; }
    .utsav-seo-box li { margin-bottom: 6px; font-size: 0.93rem; }
    .utsav-faq-accordion .accordion-item {
        border: 1px solid #eadfce;
        border-radius: 12px !important;
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
    }
    .utsav-faq-accordion .accordion-button { font-weight: 600; color: #573701; background: #fff; box-shadow: none; }
    .utsav-faq-accordion .accordion-button:not(.collapsed) { background: #f7efe2; color: #573701; }
</style>

<section class="pb-5">
    <div class="container">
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

<script>
    (function () {
        const rMin = document.getElementById('utsavRangeMin');
        const rMax = document.getElementById('utsavRangeMax');
        const iMin = document.getElementById('utsavInputMin');
        const iMax = document.getElementById('utsavInputMax');
        const fill = document.getElementById('utsavRangeFill');
        if (!rMin || !rMax || !fill) return;

        function syncFill() {
            const minV = Math.min(parseInt(rMin.value, 10), parseInt(rMax.value, 10));
            const maxV = Math.max(parseInt(rMin.value, 10), parseInt(rMax.value, 10));
            fill.style.left = (minV / 10000 * 100) + '%';
            fill.style.width = ((maxV - minV) / 10000 * 100) + '%';
        }
        rMin.addEventListener('input', () => {
            if (parseInt(rMin.value, 10) > parseInt(rMax.value, 10)) rMin.value = rMax.value;
            iMin.value = rMin.value;
            syncFill();
        });
        rMax.addEventListener('input', () => {
            if (parseInt(rMax.value, 10) < parseInt(rMin.value, 10)) rMax.value = rMin.value;
            iMax.value = rMax.value;
            syncFill();
        });
        iMin.addEventListener('input', () => {
            const v = Math.min(10000, Math.max(0, parseInt(iMin.value || 0, 10)));
            rMin.value = v;
            syncFill();
        });
        iMax.addEventListener('input', () => {
            const v = Math.min(10000, Math.max(0, parseInt(iMax.value || 10000, 10)));
            rMax.value = v;
            syncFill();
        });
        syncFill();
    })();
</script>
@endsection
