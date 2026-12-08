@extends('layouts.admin')
@section('title', isset($product) ? 'Edit Product' : 'Add Product')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-700 mb-0">{{ isset($product) ? 'Edit Product' : 'Add New Product' }}</h5>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Back
    </a>
</div>

<form method="POST"
      action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
      enctype="multipart/form-data">
    @csrf
    @isset($product) @method('PUT') @endisset

    <div class="row g-4">
        {{-- Left Column --}}
        <div class="col-xl-8">
            {{-- Basic Info --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">Basic Information</h6>
                <div class="mb-3">
                    <label class="form-label">Product Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $product->name ?? '') }}" id="product-name" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" id="product-slug" class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $product->slug ?? '') }}">
                        @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control @error('sku') is-invalid @enderror"
                               value="{{ old('sku', $product->sku ?? '') }}" placeholder="Auto-generated if empty">
                        @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Short Description</label>
                    <textarea name="short_description" class="form-control" rows="2">{{ old('short_description', $product->short_description ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Description</label>
                    <textarea name="description" id="description-editor" class="form-control" rows="6">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
            </div>

            {{-- Pricing & Inventory --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">Pricing & Inventory</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Regular Price (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="price" class="form-control" step="0.01" min="0"
                               value="{{ old('price', $product->price ?? '') }}" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Sale Price (₹)</label>
                        <input type="number" name="sale_price" class="form-control" step="0.01" min="0"
                               value="{{ old('sale_price', $product->sale_price ?? '') }}" placeholder="Leave empty if no discount">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Cost Price (₹)</label>
                        <input type="number" name="cost_price" class="form-control" step="0.01" min="0"
                               value="{{ old('cost_price', $product->cost_price ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stock Quantity</label>
                        <input type="number" name="stock" class="form-control" min="0"
                               value="{{ old('stock', $product->stock ?? 0) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Low Stock Threshold</label>
                        <input type="number" name="low_stock_threshold" class="form-control" min="0"
                               value="{{ old('low_stock_threshold', $product->low_stock_threshold ?? 5) }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tax Rate (%)</label>
                        <input type="number" name="tax_rate" class="form-control" step="0.01" min="0"
                               value="{{ old('tax_rate', $product->tax_rate ?? 0) }}">
                    </div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="manage_stock" id="manage_stock" value="1"
                           {{ old('manage_stock', $product->manage_stock ?? true) ? 'checked' : '' }}>
                    <label class="form-check-label" for="manage_stock">Track inventory for this product</label>
                </div>
            </div>

            {{-- Variants --}}
            <div class="form-card mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h6 class="fw-700 mb-0">Product Variants</h6>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="add-variant-btn">
                        <i class="bi bi-plus-lg me-1"></i>Add Variant
                    </button>
                </div>
                <p class="text-muted mb-3" id="variants-empty-hint" style="font-size:.82rem;{{ isset($product) && $product->allVariants->count() ? 'display:none;' : '' }}">
                    Add variants for jewelry options like Metal, Purity, Color, Size or Gemstone (e.g. "18K Rose Gold / Size 7").
                    Each variant can have its own SKU, price, stock and image. Leave empty if this product has no variants.
                </p>
                <div id="variants-container">
                    @isset($product)
                        @foreach($product->allVariants as $v)
                        <div class="variant-row border rounded-3 p-3 mb-3" data-variant-index="{{ $loop->index }}" data-variant-id="{{ $v->id }}">
                            <input type="hidden" name="variants[{{ $loop->index }}][id]" value="{{ $v->id }}">
                            <div class="row g-2 align-items-end">
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">SKU</label>
                                    <input type="text" name="variants[{{ $loop->index }}][sku]" class="form-control form-control-sm" value="{{ $v->sku }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Metal</label>
                                    <input type="text" name="variants[{{ $loop->index }}][metal]" class="form-control form-control-sm" value="{{ $v->metal }}" placeholder="e.g. Gold">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Purity</label>
                                    <input type="text" name="variants[{{ $loop->index }}][purity]" class="form-control form-control-sm" value="{{ $v->purity }}" placeholder="e.g. 18K">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Color Name</label>
                                    <input type="text" name="variants[{{ $loop->index }}][color]" class="form-control form-control-sm" value="{{ $v->color }}" placeholder="e.g. Rose Gold">
                                </div>
                                <div class="col-4 col-md-1">
                                    <label class="form-label" style="font-size:.75rem;">Hex</label>
                                    <input type="color" name="variants[{{ $loop->index }}][color_hex]" class="form-control form-control-sm form-control-color w-100" value="{{ $v->color_hex ?: '#cccccc' }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Size</label>
                                    <input type="text" name="variants[{{ $loop->index }}][size]" class="form-control form-control-sm" value="{{ $v->size }}" placeholder="e.g. 7">
                                </div>
                            </div>
                            <div class="row g-2 align-items-end mt-1">
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Gemstone</label>
                                    <input type="text" name="variants[{{ $loop->index }}][gemstone]" class="form-control form-control-sm" value="{{ $v->gemstone }}" placeholder="e.g. Ruby">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Price Override (₹)</label>
                                    <input type="number" step="0.01" min="0" name="variants[{{ $loop->index }}][price]" class="form-control form-control-sm" value="{{ $v->price }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Sale Price (₹)</label>
                                    <input type="number" step="0.01" min="0" name="variants[{{ $loop->index }}][sale_price]" class="form-control form-control-sm" value="{{ $v->sale_price }}">
                                </div>
                                <div class="col-6 col-md-2">
                                    <label class="form-label" style="font-size:.75rem;">Stock</label>
                                    <input type="number" min="0" name="variants[{{ $loop->index }}][stock]" class="form-control form-control-sm" value="{{ $v->stock }}">
                                </div>
                                <div class="col-8 col-md-3">
                                    <label class="form-label" style="font-size:.75rem;">Variant Image</label>
                                    <input type="file" name="variant_images[{{ $loop->index }}]" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-4 col-md-1 text-center">
                                    @if($v->image)
                                    <img src="{{ $v->image_url }}" style="width:36px;height:36px;object-fit:cover;border-radius:6px;">
                                    @endif
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <div class="form-check form-switch mb-0">
                                    <input class="form-check-input" type="checkbox" name="variants[{{ $loop->index }}][is_active]" value="1"
                                           {{ $v->is_active ? 'checked' : '' }} id="variant-active-{{ $loop->index }}">
                                    <label class="form-check-label" for="variant-active-{{ $loop->index }}" style="font-size:.8rem;">Active</label>
                                </div>
                                <button type="button" class="btn btn-outline-danger btn-sm remove-variant-btn">
                                    <i class="bi bi-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @endisset
                </div>
                <input type="hidden" name="deleted_variants" id="deleted-variants-input" value="">
            </div>

            {{-- SEO --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">SEO Settings</h6>
                <div class="mb-3">
                    <label class="form-label">Meta Title</label>
                    <input type="text" name="meta_title" class="form-control"
                           value="{{ old('meta_title', $product->meta_title ?? '') }}" maxlength="160">
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2" maxlength="300">{{ old('meta_description', $product->meta_description ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meta Keywords</label>
                    <input type="text" name="meta_keywords" class="form-control"
                           value="{{ old('meta_keywords', $product->meta_keywords ?? '') }}" placeholder="Comma separated keywords">
                </div>
            </div>
        </div>

        {{-- Right Column --}}
        <div class="col-xl-4">
            {{-- Status & Visibility --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">Status & Visibility</h6>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ old('status', $product->status ?? 'active') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('status', $product->status ?? '') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="draft" {{ old('status', $product->status ?? '') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>

                <div class="d-flex flex-column gap-2">
                    @foreach(['is_featured'=>'Featured Product','is_trending'=>'Trending','is_new_arrival'=>'New Arrival','is_best_seller'=>'Best Seller','is_on_sale'=>'On Sale'] as $field => $label)
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="{{ $field }}" id="{{ $field }}" value="1"
                               {{ old($field, $product->{$field} ?? false) ? 'checked' : '' }}>
                        <label class="form-check-label" for="{{ $field }}" style="font-size:.87rem;">{{ $label }}</label>
                    </div>
                    @endforeach
                </div>
                
            </div>

            {{-- Category --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">Category</h6>
                <div class="mb-3">
                    <label class="form-label">Category <span class="text-danger">*</span></label>
                    <select name="category_id" id="category-select" class="form-select" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subcategory</label>
                    <select name="subcategory_id" id="subcategory-select" class="form-select">
                        <option value="">Select Subcategory</option>
                        @isset($product)
                        @foreach($product->category?->subcategories ?? [] as $sub)
                        <option value="{{ $sub->id }}" {{ $product->subcategory_id == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                        @endisset
                    </select>
                </div>
            </div>

            {{-- Thumbnail --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">Thumbnail</h6>
                @isset($product)
                @if($product->thumbnail)
                <div class="mb-2">
                    <img src="{{ $product->thumbnail_url }}" class="img-fluid rounded" style="max-height:160px;object-fit:cover;">
                </div>
                @endif
                @endisset
                <input type="file" name="thumbnail" class="form-control form-control-sm" accept="image/*">
                <small class="text-muted">Recommended: 800x800px, JPG/PNG, max 2MB</small>
            </div>

            {{-- Gallery --}}
            <div class="form-card mb-4">
                <h6 class="fw-700 mb-3 pb-2 border-bottom">Product Gallery</h6>
                @isset($product)
                @if($product->images->count())
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @foreach($product->images as $img)
                    <div class="position-relative">
                        <img src="{{ $img->url }}" style="width:64px;height:64px;object-fit:cover;border-radius:8px;">
                        <button type="button" class="btn btn-danger btn-sm position-absolute top-0 end-0 delete-image"
                                data-id="{{ $img->id }}" data-url="{{ route('admin.products.images.destroy', $img) }}"
                                style="padding:1px 5px;font-size:.65rem;border-radius:0 8px 0 8px;">×</button>
                    </div>
                    @endforeach
                </div>
                @endif
                @endisset
                <input type="file" name="gallery[]" class="form-control form-control-sm" accept="image/*" multiple>
                <small class="text-muted">Upload multiple images (max 2MB each)</small>
            </div>

            <button type="submit" class="btn btn-admin-primary text-white w-100 py-2">
                <i class="bi bi-check2-circle me-2"></i>{{ isset($product) ? 'Update Product' : 'Create Product' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
// Auto-generate slug
$('#product-name').on('input', function() {
    if (!{!! isset($product) ? 'true' : 'false' !!}) {
        const slug = $(this).val().toLowerCase().replace(/[^a-z0-9\s-]/g,'').trim().replace(/\s+/g,'-');
        $('#product-slug').val(slug);
    }
});

// Load subcategories on category change
$('#category-select').on('change', function() {
    const catId = $(this).val();
    const $sub = $('#subcategory-select');
    $sub.html('<option value="">Loading...</option>');
    if (!catId) { $sub.html('<option value="">Select Subcategory</option>'); return; }
    $.get('{{ url("admin/categories") }}/' + catId + '/subcategories', function(data) {
        let html = '<option value="">Select Subcategory</option>';
        data.forEach(s => html += `<option value="${s.id}">${s.name}</option>`);
        $sub.html(html);
    });
});

// Delete gallery image
$(document).on('click', '.delete-image', function() {
    if (!confirm('Delete this image?')) return;
    const btn = $(this);
    $.ajax({ url: btn.data('url'), method: 'DELETE' })
        .done(() => btn.closest('.position-relative').remove());
});

// ---- Product Variants ----
let variantIndex = {{ isset($product) ? $product->allVariants->count() : 0 }};

function addVariantRow() {
    const idx = variantIndex++;
    const row = `
    <div class="variant-row border rounded-3 p-3 mb-3" data-variant-index="${idx}">
        <div class="row g-2 align-items-end">
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">SKU</label>
                <input type="text" name="variants[${idx}][sku]" class="form-control form-control-sm" placeholder="Auto-generated">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Metal</label>
                <input type="text" name="variants[${idx}][metal]" class="form-control form-control-sm" placeholder="e.g. Gold">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Purity</label>
                <input type="text" name="variants[${idx}][purity]" class="form-control form-control-sm" placeholder="e.g. 18K">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Color Name</label>
                <input type="text" name="variants[${idx}][color]" class="form-control form-control-sm" placeholder="e.g. Rose Gold">
            </div>
            <div class="col-4 col-md-1">
                <label class="form-label" style="font-size:.75rem;">Hex</label>
                <input type="color" name="variants[${idx}][color_hex]" class="form-control form-control-sm form-control-color w-100" value="#cccccc">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Size</label>
                <input type="text" name="variants[${idx}][size]" class="form-control form-control-sm" placeholder="e.g. 7">
            </div>
        </div>
        <div class="row g-2 align-items-end mt-1">
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Gemstone</label>
                <input type="text" name="variants[${idx}][gemstone]" class="form-control form-control-sm" placeholder="e.g. Ruby">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Price Override (₹)</label>
                <input type="number" step="0.01" min="0" name="variants[${idx}][price]" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Sale Price (₹)</label>
                <input type="number" step="0.01" min="0" name="variants[${idx}][sale_price]" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" style="font-size:.75rem;">Stock</label>
                <input type="number" min="0" name="variants[${idx}][stock]" class="form-control form-control-sm" value="0">
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" style="font-size:.75rem;">Variant Image</label>
                <input type="file" name="variant_images[${idx}]" class="form-control form-control-sm" accept="image/*">
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-2">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="variants[${idx}][is_active]" value="1" checked id="variant-active-${idx}">
                <label class="form-check-label" for="variant-active-${idx}" style="font-size:.8rem;">Active</label>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm remove-variant-btn">
                <i class="bi bi-trash"></i> Remove
            </button>
        </div>
    </div>`;
    $('#variants-container').append(row);
    $('#variants-empty-hint').hide();
}

$('#add-variant-btn').on('click', addVariantRow);

$(document).on('click', '.remove-variant-btn', function() {
    const $row  = $(this).closest('.variant-row');
    const varId = $row.data('variant-id');

    if (varId) {
        if (!confirm('Delete this variant permanently?')) return;
        $.ajax({
            url: '{{ url("admin/products/variants") }}/' + varId,
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        }).done(function() {
            $row.remove();
            if ($('#variants-container .variant-row').length === 0) {
                $('#variants-empty-hint').show();
            }
        });
    } else {
        $row.remove();
        if ($('#variants-container .variant-row').length === 0) {
            $('#variants-empty-hint').show();
        }
    }
});
</script>

<script>
new Jodit('#description-editor', {
    height: 350
});
</script>
@endpush
