<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $productCategories = Category::query()
            ->active()
            ->ofType(Category::TYPE_PRODUCT)
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $categorySlug = trim((string) $request->string('kategori'));
        $search = trim((string) $request->string('q'));
        $sort = trim((string) $request->string('sort', 'terbaru'));

        $activeCategory = null;
        if ($categorySlug !== '') {
            $activeCategory = $productCategories->firstWhere('slug', $categorySlug);
        }

        $query = Product::query()
            ->with(['category', 'images'])
            ->when($activeCategory !== null, fn (Builder $q) => $q->where('category_id', $activeCategory->id))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('specifications', 'like', "%{$search}%");
                });
            });

        if ($sort === 'termurah') {
            $query->orderBy('price')->latest();
        } elseif ($sort === 'termahal') {
            $query->orderByDesc('price')->latest();
        } else {
            $sort = 'terbaru';
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('public.products.index', [
            'productCategories' => $productCategories,
            'activeCategory' => $activeCategory,
            'products' => $products,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    public function show(string $slug): View
    {
        $product = Product::query()
            ->with(['category', 'images'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedProducts = Product::query()
            ->with(['category', 'images'])
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->available()
            ->latest()
            ->take(4)
            ->get();

        return view('public.products.show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
