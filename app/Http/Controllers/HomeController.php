<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\WebsiteSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $serviceCategories = Category::query()
            ->active()
            ->ofType(Category::TYPE_SERVICE)
            ->withCount('services')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $productCategories = Category::query()
            ->active()
            ->ofType(Category::TYPE_PRODUCT)
            ->withCount('products')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $featuredServices = Service::query()
            ->with('category')
            ->featured()
            ->available()
            ->latest()
            ->take(4)
            ->get();

        $featuredProducts = Product::query()
            ->with(['category', 'images'])
            ->featured()
            ->available()
            ->latest()
            ->take(4)
            ->get();

        $latestProducts = Product::query()
            ->with(['category', 'images'])
            ->latest()
            ->take(8)
            ->get();

        $testimonials = Testimonial::query()
            ->active()
            ->orderBy('sort_order')
            ->latest()
            ->take(6)
            ->get();

        return view('public.home', [
            'serviceCategories' => $serviceCategories,
            'productCategories' => $productCategories,
            'featuredServices' => $featuredServices,
            'featuredProducts' => $featuredProducts,
            'latestProducts' => $latestProducts,
            'testimonials' => $testimonials,
        ]);
    }

    public function about(): View
    {
        return view('public.about', [
            'stats' => [
                'services' => Service::query()->count(),
                'products' => Product::query()->count(),
                'categories' => Category::query()->active()->count(),
                'testimonials' => Testimonial::query()->active()->count(),
            ],
        ]);
    }

    public function contact(): View
    {
        $settings = WebsiteSetting::current();

        return view('public.contact', [
            'whatsappLink' => $settings->whatsappUrl('Halo Admin '.$settings->store_name.', saya ingin bertanya mengenai layanan atau produk di TokoGenZ.'),
        ]);
    }

    public function search(Request $request): View
    {
        $queryText = trim((string) $request->string('q'));

        $services = collect();
        $products = collect();

        if ($queryText !== '') {
            $services = Service::query()
                ->with('category')
                ->where(function (Builder $q) use ($queryText): void {
                    $q->where('name', 'like', "%{$queryText}%")
                        ->orWhere('short_description', 'like', "%{$queryText}%")
                        ->orWhere('description', 'like', "%{$queryText}%")
                        ->orWhereHas('category', fn (Builder $cat) => $cat->where('name', 'like', "%{$queryText}%"));
                })
                ->orderByDesc('is_available')
                ->latest()
                ->get();

            $products = Product::query()
                ->with(['category', 'images'])
                ->where(function (Builder $q) use ($queryText): void {
                    $q->where('name', 'like', "%{$queryText}%")
                        ->orWhere('short_description', 'like', "%{$queryText}%")
                        ->orWhere('description', 'like', "%{$queryText}%")
                        ->orWhere('specifications', 'like', "%{$queryText}%")
                        ->orWhereHas('category', fn (Builder $cat) => $cat->where('name', 'like', "%{$queryText}%"));
                })
                ->orderByDesc('is_available')
                ->latest()
                ->get();
        }

        return view('public.search', [
            'queryText' => $queryText,
            'services' => $services,
            'products' => $products,
        ]);
    }
}
