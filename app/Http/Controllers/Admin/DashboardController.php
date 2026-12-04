<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_products' => Product::query()->count(),
            'active_products' => Product::query()->available()->count(),
            'total_services' => Service::query()->count(),
            'active_services' => Service::query()->available()->count(),
            'total_categories' => Category::query()->count(),
            'total_testimonials' => Testimonial::query()->count(),
        ];

        $recentProducts = Product::query()
            ->with(['category', 'images'])
            ->latest()
            ->take(5)
            ->get();

        $recentServices = Service::query()
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        $categoryDistribution = Category::query()
            ->withCount(['products', 'services'])
            ->orderBy('type')
            ->orderBy('sort_order')
            ->get()
            ->map(function (Category $category): array {
                $count = $category->type === Category::TYPE_SERVICE
                    ? $category->services_count
                    : $category->products_count;

                return [
                    'name' => $category->name,
                    'type' => $category->type === Category::TYPE_SERVICE ? 'Jasa' : 'Barang',
                    'count' => $count,
                ];
            });

        $maxCategoryCount = max(1, (int) $categoryDistribution->max('count'));

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentProducts' => $recentProducts,
            'recentServices' => $recentServices,
            'categoryDistribution' => $categoryDistribution,
            'maxCategoryCount' => $maxCategoryCount,
        ]);
    }
}
