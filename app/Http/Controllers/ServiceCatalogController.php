<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Service;
use App\Models\WebsiteSetting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceCatalogController extends Controller
{
    public function index(Request $request): View
    {
        $activeCategorySlug = trim((string) $request->string('kategori'));

        return $this->renderCatalog($request, $activeCategorySlug !== '' ? $activeCategorySlug : null);
    }

    public function category(string $slug, Request $request): View
    {
        return $this->renderCatalog($request, $slug);
    }

    public function show(string $slug): View
    {
        $service = Service::query()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedServices = Service::query()
            ->with('category')
            ->where('category_id', $service->category_id)
            ->where('id', '!=', $service->id)
            ->available()
            ->latest()
            ->take(3)
            ->get();

        $settings = WebsiteSetting::current();
        $whatsappMessage = sprintf(
            'Halo Admin %s, saya tertarik memesan jasa "%s" (%s). Mohon info detail pengerjaan dan ketersediaannya.',
            $settings->store_name,
            $service->name,
            $service->category?->name ?? 'Layanan Digital'
        );

        return view('public.services.show', [
            'service' => $service,
            'relatedServices' => $relatedServices,
            'whatsappOrderUrl' => $settings->whatsappUrl($whatsappMessage),
        ]);
    }

    private function renderCatalog(Request $request, ?string $categorySlug): View
    {
        $serviceCategories = Category::query()
            ->active()
            ->ofType(Category::TYPE_SERVICE)
            ->withCount('services')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeCategory = null;
        if ($categorySlug !== null) {
            $activeCategory = Category::query()
                ->active()
                ->ofType(Category::TYPE_SERVICE)
                ->where('slug', $categorySlug)
                ->firstOrFail();
        }

        $search = trim((string) $request->string('q'));

        $services = Service::query()
            ->with('category')
            ->when($activeCategory !== null, fn (Builder $q) => $q->where('category_id', $activeCategory->id))
            ->when($search !== '', function (Builder $q) use ($search): void {
                $q->where(function (Builder $sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_available')
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.services.index', [
            'serviceCategories' => $serviceCategories,
            'activeCategory' => $activeCategory,
            'services' => $services,
            'search' => $search,
        ]);
    }
}
