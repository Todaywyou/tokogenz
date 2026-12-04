@extends('layouts.admin')

@section('title', 'Informasi Website')
@section('page_title', 'Informasi Website')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.settings.website.update') }}" method="POST" enctype="multipart/form-data" data-loading-form class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="store_name" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Toko *</label>
                    <input id="store_name" type="text" name="store_name" value="{{ old('store_name', $setting->store_name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="tagline" class="block text-sm font-semibold text-slate-800 mb-1.5">Tagline Singkat</label>
                    <input id="tagline" type="text" name="tagline" value="{{ old('tagline', $setting->tagline) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi Website</label>
                <textarea id="description" name="description" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('description', $setting->description) }}</textarea>
            </div>

            <div class="pt-3 border-t border-slate-100 space-y-4">
                <h2 class="font-display font-bold text-base text-slate-900">Hero Section Homepage</h2>

                <div>
                    <label for="hero_headline" class="block text-sm font-semibold text-slate-800 mb-1.5">Hero Headline *</label>
                    <input id="hero_headline" type="text" name="hero_headline" value="{{ old('hero_headline', $setting->hero_headline) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="hero_description" class="block text-sm font-semibold text-slate-800 mb-1.5">Hero Description</label>
                    <textarea id="hero_description" name="hero_description" rows="3"
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('hero_description', $setting->hero_description) }}</textarea>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-3 border-t border-slate-100">
                <div>
                    <label for="logo" class="block text-sm font-semibold text-slate-800 mb-1.5">Logo Toko (Opsional)</label>
                    @if ($setting->logo_url)
                        <div class="mb-2 flex items-center gap-3">
                            <img src="{{ $setting->logo_url }}" alt="Logo" class="w-12 h-12 rounded-xl object-cover border border-slate-200 bg-slate-900">
                            <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded border-slate-300">
                                <span>Hapus logo kustom</span>
                            </label>
                        </div>
                    @endif
                    <input id="logo" type="file" name="logo" accept="image/*"
                           class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-violet-50 file:text-violet-700">
                </div>

                <div>
                    <label for="hero_banner" class="block text-sm font-semibold text-slate-800 mb-1.5">Gambar Banner Hero (Opsional)</label>
                    @if ($setting->hero_banner_url)
                        <div class="mb-2 space-y-1.5">
                            <img src="{{ $setting->hero_banner_url }}" alt="Hero Banner" class="w-40 h-24 rounded-xl object-cover border border-slate-200 bg-slate-900">
                            <label class="inline-flex items-center gap-1.5 text-xs text-rose-600 cursor-pointer">
                                <input type="checkbox" name="remove_hero_banner" value="1" class="rounded border-slate-300">
                                <span>Gunakan visual hub default</span>
                            </label>
                        </div>
                    @endif
                    <input id="hero_banner" type="file" name="hero_banner" accept="image/*"
                           class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700">
                </div>
            </div>

            <div class="pt-3 border-t border-slate-100">
                <label for="footer_text" class="block text-sm font-semibold text-slate-800 mb-1.5">Informasi Footer</label>
                <textarea id="footer_text" name="footer_text" rows="3"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('footer_text', $setting->footer_text) }}</textarea>
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Simpan Pengaturan Website
                </button>
            </div>
        </form>
    </div>
@endsection
