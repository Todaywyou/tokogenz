<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeaturedController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with(['category', 'images'])
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        $services = Service::query()
            ->with('category')
            ->orderByDesc('is_featured')
            ->latest()
            ->get();

        return view('admin.featured.index', [
            'products' => $products,
            'services' => $services,
        ]);
    }

    public function toggleProduct(Product $product): RedirectResponse
    {
        $product->update(['is_featured' => ! $product->is_featured]);

        $status = $product->is_featured ? 'ditandai sebagai unggulan' : 'dihapus dari daftar unggulan';

        return back()->with('success', "Produk \"{$product->name}\" berhasil {$status}.");
    }

    public function toggleService(Service $service): RedirectResponse
    {
        $service->update(['is_featured' => ! $service->is_featured]);

        $status = $service->is_featured ? 'ditandai sebagai unggulan' : 'dihapus dari daftar unggulan';

        return back()->with('success', "Jasa \"{$service->name}\" berhasil {$status}.");
    }
}
