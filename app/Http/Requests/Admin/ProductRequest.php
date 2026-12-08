<?php
namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;
        return [
            'name'              => 'required|string|max:200',
            'slug'              => 'nullable|string|unique:products,slug,' . $productId,
            'sku'               => 'nullable|string|unique:products,sku,' . $productId . '|max:100',
            'short_description' => 'nullable|string',
            'description'       => 'nullable|string',
            'price'             => 'required|numeric|min:0',
            'sale_price'        => 'nullable|numeric|min:0|lt:price',
            'cost_price'        => 'nullable|numeric|min:0',
            'stock'             => 'integer|min:0',
            'low_stock_threshold' => 'integer|min:0',
            'manage_stock'      => 'boolean',
            'tax_rate'          => 'numeric|min:0|max:100',
            'category_id'       => 'required|exists:categories,id',
            'subcategory_id'    => 'nullable|exists:subcategories,id',
            'thumbnail'         => 'nullable|image|max:2048',
            'gallery.*'         => 'nullable|image|max:2048',
            'status'            => 'required|in:active,inactive,draft',
            'is_featured'       => 'boolean',
            'is_trending'       => 'boolean',
            'is_new_arrival'    => 'boolean',
            'is_best_seller'    => 'boolean',
            'is_on_sale'        => 'boolean',
            'meta_title'        => 'nullable|string|max:160',
            'meta_description'  => 'nullable|string|max:300',
            'meta_keywords'     => 'nullable|string',

            // Variants
            'variants'                => 'nullable|array',
            'variants.*.id'           => 'nullable|integer|exists:product_variants,id',
            'variants.*.sku'          => 'nullable|string|max:100',
            'variants.*.size'         => 'nullable|string|max:50',
            'variants.*.color'        => 'nullable|string|max:50',
            'variants.*.color_hex'    => 'nullable|string|max:20',
            'variants.*.metal'        => 'nullable|string|max:50',
            'variants.*.purity'       => 'nullable|string|max:50',
            'variants.*.gemstone'     => 'nullable|string|max:50',
            'variants.*.price'        => 'nullable|numeric|min:0',
            'variants.*.sale_price'   => 'nullable|numeric|min:0',
            'variants.*.stock'        => 'nullable|integer|min:0',
            'variants.*.is_active'    => 'nullable|boolean',
            'variant_images.*'        => 'nullable|image|max:2048',
            'deleted_variants'        => 'nullable|array',
            'deleted_variants.*'      => 'integer|exists:product_variants,id',
        ];
    }

    protected function prepareForValidation(): void
    {
        $bools = ['manage_stock','is_featured','is_trending','is_new_arrival','is_best_seller','is_on_sale'];
        foreach ($bools as $field) {
            $this->merge([$field => $this->has($field) ? 1 : 0]);
        }
        if (!$this->filled('slug') && $this->filled('name')) {
            $this->merge(['slug' => \Illuminate\Support\Str::slug($this->name)]);
        }
        if (!$this->filled('sku') && $this->filled('name')) {
            $this->merge(['sku' => 'SCC-' . strtoupper(substr(md5($this->name . time()), 0, 8))]);
        }

        // Normalize each variant row's checkbox value ("is_active" only present when checked)
        if ($this->has('variants') && is_array($this->variants)) {
            $variants = $this->variants;
            foreach ($variants as $index => $variant) {
                $variants[$index]['is_active'] = isset($variant['is_active']) ? 1 : 0;
            }
            $this->merge(['variants' => $variants]);
        }
    }
}
