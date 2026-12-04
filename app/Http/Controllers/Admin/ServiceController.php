<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $categoryId = $request->integer('category_id');

        $services = Service::query()
            ->with('category')
            ->when($categoryId > 0, fn (Builder $q) => $q->where('category_id', $categoryId))
            ->when($search !== '', fn (Builder $q) => $q->where('name', 'like', "%{$search}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::query()
            ->ofType(Category::TYPE_SERVICE)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.services.index', [
            'services' => $services,
            'categories' => $categories,
            'search' => $search,
            'categoryId' => $categoryId,
        ]);
    }

    public function create(): View
    {
        $categories = Category::query()
            ->ofType(Category::TYPE_SERVICE)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.services.form', [
            'service' => new Service(['price_label' => 'Mulai dari', 'is_available' => true, 'is_featured' => false]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateService($request);
        $validated['slug'] = Service::generateUniqueSlug($validated['name']);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('services', 'public');
        }

        Service::query()->create($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Jasa baru berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        $categories = Category::query()
            ->ofType(Category::TYPE_SERVICE)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.services.form', [
            'service' => $service,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Service $service): RedirectResponse
    {
        $validated = $this->validateService($request);

        if ($validated['name'] !== $service->name) {
            $validated['slug'] = Service::generateUniqueSlug($validated['name'], $service->id);
        }

        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_available'] = $request->boolean('is_available');

        if ($request->hasFile('thumbnail')) {
            $this->deleteStoredFile($service->thumbnail);
            $validated['thumbnail'] = $request->file('thumbnail')->store('services', 'public');
        } else {
            unset($validated['thumbnail']);
        }

        $service->update($validated);

        return redirect()->route('admin.services.index')
            ->with('success', 'Data jasa berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        $this->deleteStoredFile($service->thumbnail);
        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Jasa berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateService(Request $request): array
    {
        return $request->validate([
            'category_id' => [
                'required',
                Rule::exists('categories', 'id')->where(fn ($q) => $q->where('type', Category::TYPE_SERVICE)),
            ],
            'name' => ['required', 'string', 'max:180'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string'],
            'price' => ['required', 'integer', 'min:0'],
            'price_label' => ['nullable', 'string', 'max:50'],
            'additional_info' => ['nullable', 'string', 'max:2000'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:3072'],
            'is_featured' => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ]);
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! empty($path) && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
