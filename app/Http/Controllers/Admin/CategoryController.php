<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\ImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct(private ImageService $imageService) {}

    public function index()
    {
        $categories = Category::withCount('products')->orderBy('sort_order')->latest()->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => $request->filled('slug') ? \Illuminate\Support\Str::slug($request->input('slug')) : null]);
        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'slug'             => 'nullable|string|unique:categories',
            'description'      => 'nullable|string',
            'image'            => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:300',
            'meta_keywords'    => 'nullable|string|max:500',
            'faqs'             => 'nullable|array',
            'faqs.*.question'  => 'nullable|string|max:500',
            'faqs.*.answer'    => 'nullable|string|max:2000',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
            'sort_order'       => 'integer',
        ]);

        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $data['faqs'] = $this->sanitizeFaqs($request->input('faqs', []));

        if ($request->hasFile('image')) {
            $data['image'] = $this->imageService->store($request->file('image'), 'categories');
        }

        Category::create($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category created.');
    }

    public function create()
    {
        return view('admin.categories.create');
    }


    public function update(Request $request, Category $category)
    {
        $request->merge(['slug' => $request->filled('slug') ? \Illuminate\Support\Str::slug($request->input('slug')) : null]);
        $data = $request->validate([
            'name'             => 'required|string|max:100',
            'slug'             => 'nullable|string|unique:categories,slug,' . $category->id,
            'description'      => 'nullable|string',
            'image'            => 'nullable|image|max:2048',
            'meta_title'       => 'nullable|string|max:160',
            'meta_description' => 'nullable|string|max:300',
            'meta_keywords'    => 'nullable|string|max:500',
            'faqs'             => 'nullable|array',
            'faqs.*.question'  => 'nullable|string|max:500',
            'faqs.*.answer'    => 'nullable|string|max:2000',
            'is_active'        => 'boolean',
            'is_featured'      => 'boolean',
            'sort_order'       => 'integer',
        ]);

        $data['faqs'] = $this->sanitizeFaqs($request->input('faqs', []));

        if ($request->hasFile('image')) {
            $this->imageService->delete($category->image);
            $data['image'] = $this->imageService->store($request->file('image'), 'categories');
        }

        $category->update($data);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated.');
    }

    private function sanitizeFaqs(array $faqs): array
    {
        return collect($faqs)
            ->filter(fn($item) => trim((string) ($item['question'] ?? '')) !== '' && trim((string) ($item['answer'] ?? '')) !== '')
            ->map(fn($item) => [
                'question' => trim((string) $item['question']),
                'answer'   => trim((string) $item['answer']),
            ])
            ->values()
            ->all();
    }

    public function edit(Category $category)
    {
        return view('admin.categories.create', compact('category'));
    }

    public function destroy(Category $category)
    {
        $this->imageService->delete($category->image);
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
