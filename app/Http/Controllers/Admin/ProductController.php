<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categoryId = $request->integer('category_id');

        $products = Product::query()
            ->with(['category', 'images'])
            ->when($categoryId > 0, fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->ofType(Category::TYPE_PRODUCT)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()
            ->ofType(Category::TYPE_PRODUCT)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products.form', [
            'product' => new Product(['is_available' => true, 'is_featured' => false]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $validated['slug'] = Product::generateUniqueSlug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_available'] = $request->boolean('is_available');
        unset($validated['images']);

        $product = Product::query()->create($validated);

        $this->storeUploadedImages($request, $product);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::query()
            ->ofType(Category::TYPE_PRODUCT)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.products.form', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        if ($validated['name'] !== $product->name) {
            $validated['slug'] = Product::generateUniqueSlug($validated['name'], $product->id);
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_available'] = $request->boolean('is_available');
        unset($validated['images']);

        $product->update($validated);
        $this->storeUploadedImages($request, $product);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->load('images');
        foreach ($product->images as $image) {
            $this->deleteStoredFile($image->image_path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function destroyImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        $wasPrimary = $image->is_primary;
        $this->deleteStoredFile($image->image_path);
        $image->delete();

        if ($wasPrimary) {
            $nextImage = $product->images()->first();
            if ($nextImage) {
                $nextImage->update(['is_primary' => true]);
            }
        }

        return back()->with('success', 'Foto produk berhasil dihapus.');
    }

    public function setPrimaryImage(Product $product, ProductImage $image): RedirectResponse
    {
        if ($image->product_id !== $product->id) {
            abort(404);
        }

        $product->images()->update(['is_primary' => false]);
        $image->update(['is_primary' => true]);

        return back()->with('success', 'Foto utama produk berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('type', Category::TYPE_PRODUCT)),
            ],
            'name' => ['required', 'string', 'max:180'],
            'price' => ['required', 'integer', 'min:0'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'specifications' => ['nullable', 'string', 'max:4000'],
            'additional_info' => ['nullable', 'string', 'max:2000'],
            'shopee_url' => ['nullable', 'url', 'max:500'],
            'images' => ['nullable', 'array', 'max:8'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ], [
            'shopee_url.url' => 'URL Shopee harus diawali dengan https:// atau http:// yang valid.',
        ]);
    }

    private function storeUploadedImages(Request $request, Product $product): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $hasPrimary = $product->images()->where('is_primary', true)->exists();
        $maxOrder = (int) ($product->images()->max('sort_order') ?? 0);

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('products', 'public');
            ProductImage::query()->create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => ! $hasPrimary && $index === 0,
                'sort_order' => $maxOrder + $index + 1,
            ]);
        }
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! empty($path) && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
