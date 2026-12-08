@extends('layouts.admin')

@section('title', isset($category) ? 'Edit Category' : 'Add Category')

@section('content')

<div class="container-fluid">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="mb-1 fw-semibold">
                {{ isset($category) ? 'Edit Category' : 'Add Category' }}
            </h4>

            <p class="text-muted small mb-0">
                Manage category details
            </p>

        </div>

        <a href="{{ route('admin.categories.index') }}"
           class="btn btn-light border rounded-3 px-3">

            <i class="bi bi-arrow-left me-1"></i>
            Back

        </a>

    </div>

    <form method="POST"
          action="{{ isset($category)
                    ? route('admin.categories.update', $category->id)
                    : route('admin.categories.store') }}"
          enctype="multipart/form-data">

        @csrf

        @isset($category)
            @method('PUT')
        @endisset

        <div class="row g-4">

            {{-- Left Side --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm rounded-4">

                    <div class="card-body p-4">

                        <h6 class="fw-semibold mb-4">
                            Basic Information
                        </h6>

                        {{-- Name --}}
                        <div class="mb-3">

                            <label class="form-label small fw-medium">
                                Category Name
                            </label>

                            <input type="text"
                                   name="name"
                                   id="category-name"
                                   class="form-control rounded-3"
                                   value="{{ old('name', $category->name ?? '') }}"
                                   required>

                        </div>

                        {{-- Slug --}}
                        <div class="mb-3">

                            <label class="form-label small fw-medium">
                                Slug
                            </label>

                            <input type="text"
                                   name="slug"
                                   id="category-slug"
                                   class="form-control rounded-3"
                                   value="{{ old('slug', $category->slug ?? '') }}">

                        </div>

                        {{-- Structured SEO Content (W4: H1, H2, H3, paragraph, bullets, bold) --}}
                        <div class="mb-3">

                            <label class="form-label small fw-medium">
                                Category Content (H1, H2, H3, Paragraphs, Bullets, Bold)
                            </label>
                            <div id="category-quill-editor" style="min-height:220px;background:#fff;">{!! old('description', $category->description ?? '') !!}</div>
                            <textarea name="description"
                                      id="category-description-input"
                                      class="d-none">{{ old('description', $category->description ?? '') }}</textarea>
                            <div class="form-text">Use at most one H1 per category page; use H2/H3 for sub-sections.</div>

                        </div>

                        {{-- Icon --}}
                        <div>

                            <label class="form-label small fw-medium">
                                Icon
                            </label>

                            <input type="text"
                                   name="icon"
                                   class="form-control rounded-3"
                                   placeholder="bi bi-grid"
                                   value="{{ old('icon', $category->icon ?? '') }}">

                        </div>

                    </div>

                </div>

                {{-- SEO --}}
                <div class="card border-0 shadow-sm rounded-4 mt-4">

                    <div class="card-body p-4">

                        <h6 class="fw-semibold mb-4">
                            SEO Settings
                        </h6>

                        {{-- Meta Title --}}
                        <div class="mb-3">

                            <label class="form-label small fw-medium">
                                Meta Title
                            </label>

                            <input type="text"
                                   name="meta_title"
                                   class="form-control rounded-3"
                                   value="{{ old('meta_title', $category->meta_title ?? '') }}">

                        </div>

                        {{-- Meta Description --}}
                        <div class="mb-3">

                            <label class="form-label small fw-medium">
                                Meta Description
                            </label>

                            <textarea name="meta_description"
                                      rows="3"
                                      class="form-control rounded-3">{{ old('meta_description', $category->meta_description ?? '') }}</textarea>

                        </div>

                        {{-- Meta Keywords --}}
                        <div>

                            <label class="form-label small fw-medium">
                                Meta Keywords
                            </label>

                            <input type="text"
                                   name="meta_keywords"
                                   class="form-control rounded-3"
                                   value="{{ old('meta_keywords', $category->meta_keywords ?? '') }}">

                        </div>

                    </div>

                </div>

                {{-- Category FAQs (W4) --}}
                <div class="card border-0 shadow-sm rounded-4 mt-4">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h6 class="fw-semibold mb-0">Category FAQs (SEO Schema &amp; Accordion)</h6>
                                <small class="text-muted">Add multiple Question &amp; Answer pairs shown below the category content.</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-dark rounded-3" id="add-faq-btn">
                                <i class="bi bi-plus-lg me-1"></i>Add FAQ
                            </button>
                        </div>

                        <div id="faq-repeater">
                            @php
                                $existingFaqs = old('faqs', $category->faqs ?? []);
                                if (empty($existingFaqs)) {
                                    $existingFaqs = [['question' => '', 'answer' => '']];
                                }
                            @endphp
                            @foreach($existingFaqs as $idx => $faq)
                                <div class="faq-item border rounded-3 p-3 mb-3 bg-light bg-opacity-50">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="small fw-semibold text-muted">FAQ #{{ $loop->iteration }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-danger remove-faq-btn">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <div class="mb-2">
                                        <input type="text"
                                               name="faqs[{{ $idx }}][question]"
                                               class="form-control rounded-3"
                                               placeholder="Question"
                                               value="{{ $faq['question'] ?? '' }}">
                                    </div>
                                    <div>
                                        <textarea name="faqs[{{ $idx }}][answer]"
                                                  rows="2"
                                                  class="form-control rounded-3"
                                                  placeholder="Answer">{{ $faq['answer'] ?? '' }}</textarea>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

            </div>

            {{-- Right Side --}}
            <div class="col-lg-4">

                {{-- Image --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-body p-4">

                        <h6 class="fw-semibold mb-4">
                            Category Image
                        </h6>

                        <input type="file"
                               name="image"
                               class="form-control rounded-3">

                        @if(isset($category) && $category->image)

                            <img src="{{ $category->image_url }}"
                                 class="img-fluid rounded-3 border mt-3">

                        @endif

                    </div>

                </div>

                {{-- Settings --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4">

                    <div class="card-body p-4">

                        <h6 class="fw-semibold mb-4">
                            Settings
                        </h6>

                        {{-- Sort --}}
                        <div class="mb-3">

                            <label class="form-label small fw-medium">
                                Sort Order
                            </label>

                            <input type="number"
                                   name="sort_order"
                                   class="form-control rounded-3"
                                   value="{{ old('sort_order', $category->sort_order ?? 0) }}">

                        </div>

                        {{-- Active --}}
                        <div class="form-check form-switch mb-3">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   id="is_active"
                                   {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>

                            <label class="form-check-label small" for="is_active">
                                Active
                            </label>

                        </div>

                        {{-- Featured --}}
                        <div class="form-check form-switch">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_featured"
                                   value="1"
                                   id="is_featured"
                                   {{ old('is_featured', $category->is_featured ?? false) ? 'checked' : '' }}>

                            <label class="form-check-label small" for="is_featured">
                                Featured
                            </label>

                        </div>

                    </div>

                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="btn btn-dark w-100 rounded-3 py-2">

                    {{ isset($category) ? 'Update Category' : 'Create Category' }}

                </button>

            </div>

        </div>

    </form>

</div>

@endsection


@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>

document.getElementById('category-name').addEventListener('keyup', function () {

    let slug = this.value
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/(^-|-$)/g, '');

    document.getElementById('category-slug').value = slug;

});

document.addEventListener('DOMContentLoaded', function () {
    const editorEl = document.getElementById('category-quill-editor');
    const hiddenInput = document.getElementById('category-description-input');
    if (editorEl && hiddenInput && typeof Quill !== 'undefined') {
        const quill = new Quill(editorEl, {
            theme: 'snow',
            placeholder: 'Write structured SEO content with H1, H2, H3, paragraphs, and bullets...',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    ['link', 'clean']
                ]
            }
        });
        const form = editorEl.closest('form');
        if (form) {
            form.addEventListener('submit', function () {
                const html = quill.root.innerHTML.trim();
                hiddenInput.value = (html === '<p><br></p>') ? '' : html;
            });
        }
    }

    const repeater = document.getElementById('faq-repeater');
    const addBtn = document.getElementById('add-faq-btn');
    if (repeater && addBtn) {
        let faqIndex = repeater.querySelectorAll('.faq-item').length;
        addBtn.addEventListener('click', function () {
            const idx = faqIndex++;
            const row = document.createElement('div');
            row.className = 'faq-item border rounded-3 p-3 mb-3 bg-light bg-opacity-50';
            row.innerHTML = `
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-muted">FAQ</span>
                    <button type="button" class="btn btn-sm btn-outline-danger remove-faq-btn">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="mb-2">
                    <input type="text" name="faqs[${idx}][question]" class="form-control rounded-3" placeholder="Question">
                </div>
                <div>
                    <textarea name="faqs[${idx}][answer]" rows="2" class="form-control rounded-3" placeholder="Answer"></textarea>
                </div>
            `;
            repeater.appendChild(row);
        });

        repeater.addEventListener('click', function (e) {
            const btn = e.target.closest('.remove-faq-btn');
            if (btn) {
                btn.closest('.faq-item')?.remove();
            }
        });
    }
});

</script>

@endpush