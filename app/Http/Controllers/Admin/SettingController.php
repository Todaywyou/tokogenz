<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function website(): View
    {
        return view('admin.settings.website', [
            'setting' => $this->getSettingRecord(),
        ]);
    }

    public function updateWebsite(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'store_name' => ['required', 'string', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:1000'],
            'hero_headline' => ['required', 'string', 'max:180'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'footer_text' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'hero_banner' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_hero_banner' => ['nullable', 'boolean'],
        ]);

        $setting = $this->getSettingRecord();

        if ($request->boolean('remove_logo')) {
            $this->deleteStoredFile($setting->logo_path);
            $setting->logo_path = null;
        }
        if ($request->hasFile('logo')) {
            $this->deleteStoredFile($setting->logo_path);
            $setting->logo_path = $request->file('logo')->store('settings', 'public');
        }

        if ($request->boolean('remove_hero_banner')) {
            $this->deleteStoredFile($setting->hero_banner_path);
            $setting->hero_banner_path = null;
        }
        if ($request->hasFile('hero_banner')) {
            $this->deleteStoredFile($setting->hero_banner_path);
            $setting->hero_banner_path = $request->file('hero_banner')->store('settings', 'public');
        }

        $setting->fill([
            'store_name' => $validated['store_name'],
            'tagline' => $validated['tagline'] ?? null,
            'description' => $validated['description'] ?? null,
            'hero_headline' => $validated['hero_headline'],
            'hero_description' => $validated['hero_description'] ?? null,
            'footer_text' => $validated['footer_text'] ?? null,
        ]);
        $setting->save();

        return back()->with('success', 'Informasi website berhasil disimpan dan langsung aktif di halaman pengunjung.');
    }

    public function contact(): View
    {
        return view('admin.settings.contact', [
            'setting' => $this->getSettingRecord(),
        ]);
    }

    public function updateContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:150'],
            'contact_address' => ['nullable', 'string', 'max:255'],
        ]);

        $setting = $this->getSettingRecord();
        $setting->update($validated);

        return back()->with('success', 'Pengaturan kontak berhasil diperbarui.');
    }

    public function social(): View
    {
        return view('admin.settings.social', [
            'setting' => $this->getSettingRecord(),
        ]);
    }

    public function updateSocial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'instagram_url' => ['nullable', 'url', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'max:255'],
        ]);

        $setting = $this->getSettingRecord();
        $setting->update($validated);

        return back()->with('success', 'Pengaturan media sosial berhasil diperbarui.');
    }

    private function getSettingRecord(): WebsiteSetting
    {
        return WebsiteSetting::query()->firstOrCreate([], WebsiteSetting::defaultAttributes());
    }

    private function deleteStoredFile(?string $path): void
    {
        if (! empty($path) && ! Str::startsWith($path, ['http://', 'https://', '/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
