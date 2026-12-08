<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Subcategory;
use App\Services\ImageService;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct(
        private ProductService $productService,
        private ImageService $imageService
    ) {}

    public function index(Request $request)
    {
        $query = Product::with(['category', 'subcategory'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products   = $query->paginate(10)->withQueryString();
        // $products   = $query->get();
        // dd($products);
        $categories = Category::active()->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()  
    {
        $categories = Category::with('subcategories')->active()->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        $data   = $request->validated();
        $images = $request->file('gallery', []);

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->imageService->store($request->file('thumbnail'), 'products/thumbnails');
        }

        $product = $this->productService->create($data, $images);

        $this->syncVariants($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $product->load(['images', 'allVariants', 'category', 'subcategory']);
        $categories = Category::with('subcategories')->active()->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        // dd($request->all());

        $data   = $request->validated();
        $images = $request->file('gallery', []);

        if ($request->hasFile('thumbnail')) {

            // Delete old image
            if ($product->thumbnail) {
                $this->imageService->delete($product->thumbnail);
            }

            // Upload new image
            $data['thumbnail'] = $this->imageService->store(
                $request->file('thumbnail'),
                'products/thumbnails'
            );
        }

        $this->productService->update($product, $data, $images);

        $this->syncVariants($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Create/update/delete product variants submitted from the create/edit forms.
     */
    private function syncVariants(Request $request, Product $product): void
    {
        // Remove variants explicitly deleted in the UI (existing rows only)
        if ($request->filled('deleted_variants')) {
            $toDelete = ProductVariant::where('product_id', $product->id)
                ->whereIn('id', $request->input('deleted_variants'))
                ->get();

            foreach ($toDelete as $variant) {
                if ($variant->image) {
                    $this->imageService->delete($variant->image);
                }
                $variant->delete();
            }
        }

        if (!$request->has('variants') || !is_array($request->variants)) {
            return;
        }

        foreach ($request->variants as $index => $row) {
            // Skip completely empty rows (no sku and no size/color/metal set)
            $hasContent = collect($row)->except(['id', 'is_active'])->filter(fn($v) => filled($v))->isNotEmpty();
            if (!$hasContent) {
                continue;
            }

            $payload = collect($row)->only([
                'sku', 'size', 'color', 'color_hex', 'metal', 'purity', 'gemstone',
                'price', 'sale_price', 'stock', 'is_active',
            ])->toArray();

            $payload['price']      = $payload['price'] ?? null ?: null;
            $payload['sale_price'] = $payload['sale_price'] ?? null ?: null;
            $payload['stock']      = $payload['stock'] ?? 0;
            $payload['is_active']  = (bool) ($payload['is_active'] ?? true);

            if (empty($payload['sku'])) {
                $payload['sku'] = strtoupper(Str::slug($product->sku ?: $product->name, '')) . '-VAR-' . strtoupper(Str::random(5));
            }

            if ($request->hasFile("variant_images.$index")) {
                $payload['image'] = $this->imageService->store(
                    $request->file("variant_images.$index"),
                    'products/variants'
                );
            }

            $variantId = $row['id'] ?? null;
            $existing  = $variantId ? ProductVariant::where('product_id', $product->id)->find($variantId) : null;

            if ($existing) {
                $existing->update($payload);
            } else {
                ProductVariant::create(array_merge($payload, ['product_id' => $product->id]));
            }
        }
    }

    public function deleteVariant(ProductVariant $variant)
    {
        if ($variant->image) {
            $this->imageService->delete($variant->image);
        }
        $variant->delete();
        return response()->json(['success' => true]);
    }

    public function destroy(Product $product)
    {
        $this->imageService->delete($product->thumbnail);
        $product->images->each(function ($img) {
            $this->imageService->delete($img->image);
            $img->delete();
        });
        $product->delete();
        return back()->with('success', 'Product deleted.');
    }

    public function deleteImage(ProductImage $image)
    {
        $this->imageService->delete($image->image);
        $image->delete();
        return response()->json(['success' => true]);
    }

    public function getSubcategories(Category $category)
    {
        return response()->json($category->subcategories()->where('is_active', true)->get(['id', 'name']));
    }
}
