@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Jasa' : 'Tambah Jasa Baru')
@section('page_title', $service->exists ? 'Edit Jasa' : 'Tambah Jasa Baru')

@section('content')
    <div class="max-w-3xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
              method="POST" enctype="multipart/form-data" data-loading-form class="space-y-5">
            @csrf
            @if ($service->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-sm font-semibold text-slate-800 mb-1.5">Kategori Jasa *</label>
                    <select id="category_id" name="category_id" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                        <option value="">-- Pilih Kategori Jasa --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((int) old('category_id', $service->category_id) === $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Jasa *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $service->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="price" class="block text-sm font-semibold text-slate-800 mb-1.5">Harga (Rp) *</label>
                    <input id="price" type="number" name="price" min="0" value="{{ old('price', $service->price ?? 0) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="price_label" class="block text-sm font-semibold text-slate-800 mb-1.5">Label Harga (Opsional)</label>
                    <input id="price_label" type="text" name="price_label" value="{{ old('price_label', $service->price_label) }}"
                           placeholder="Contoh: Mulai dari"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>
            </div>

            <div>
                <label for="short_description" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi Singkat *</label>
                <input id="short_description" type="text" name="short_description" value="{{ old('short_description', $service->short_description) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi Lengkap *</label>
                <textarea id="description" name="description" rows="5" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('description', $service->description) }}</textarea>
            </div>

            <div>
                <label for="additional_info" class="block text-sm font-semibold text-slate-800 mb-1.5">Informasi Tambahan</label>
                <textarea id="additional_info" name="additional_info" rows="3"
                          placeholder="Estimasi pengerjaan, syarat, jumlah revisi..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('additional_info', $service->additional_info) }}</textarea>
            </div>

            <div>
                <label for="thumbnail" class="block text-sm font-semibold text-slate-800 mb-1.5">Gambar / Thumbnail Jasa</label>
                @if ($service->thumbnail_url)
                    <div class="mb-3">
                        <img src="{{ $service->thumbnail_url }}" alt="{{ $service->name }}" class="w-44 h-32 object-cover rounded-xl border border-slate-200 bg-slate-900">
                    </div>
                @endif
                <input id="thumbnail" type="file" name="thumbnail" accept="image/*"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-violet-50 file:text-violet-700 hover:file:bg-violet-100">
                <p class="mt-1 text-xs text-slate-400">Format JPG, PNG, WEBP, atau SVG (Maks. 3MB).</p>
            </div>

            <div class="flex flex-wrap gap-6 pt-1">
                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $service->is_available))
                           class="rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                    <span>Jasa Tersedia (Aktif)</span>
                </label>

                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured))
                           class="rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                    <span>Tandai sebagai Jasa Unggulan</span>
                </label>
            </div>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Simpan Jasa
                </button>
                <a href="{{ route('admin.services.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
