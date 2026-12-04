@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Barang' : 'Tambah Barang Baru')
@section('page_title', $product->exists ? 'Edit Barang' : 'Tambah Barang Baru')

@section('content')
    <div class="max-w-4xl space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
            <form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
                  method="POST" enctype="multipart/form-data" data-loading-form class="space-y-5">
                @csrf
                @if ($product->exists)
                    @method('PUT')
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-slate-800 mb-1.5">Kategori Barang *</label>
                        <select id="category_id" name="category_id" required
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                            <option value="">-- Pilih Kategori Barang --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((int) old('category_id', $product->category_id) === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Produk *</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $product->name) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-semibold text-slate-800 mb-1.5">Harga (Rp) *</label>
                        <input id="price" type="number" name="price" min="0" value="{{ old('price', $product->price ?? 0) }}" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                    </div>

                    <div>
                        <label for="shopee_url" class="block text-sm font-semibold text-slate-800 mb-1.5">URL Produk Shopee</label>
                        <input id="shopee_url" type="url" name="shopee_url" value="{{ old('shopee_url', $product->shopee_url) }}"
                               placeholder="https://shopee.co.id/nama-produk-i.12345.67890"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                        <p class="mt-1 text-xs text-slate-400">Kosongkan jika link Shopee belum tersedia (tombol beli akan disembunyikan otomatis).</p>
                    </div>
                </div>

                <div>
                    <label for="short_description" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi Singkat</label>
                    <input id="short_description" type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi Lengkap *</label>
                    <textarea id="description" name="description" rows="5" required
                              class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="specifications" class="block text-sm font-semibold text-slate-800 mb-1.5">Spesifikasi Produk</label>
                        <textarea id="specifications" name="specifications" rows="4"
                                  placeholder="Tulis per baris, contoh:&#10;Material: Aluminium Alloy&#10;Koneksi: Bluetooth 5.1 & USB-C"
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('specifications', $product->specifications) }}</textarea>
                    </div>

                    <div>
                        <label for="additional_info" class="block text-sm font-semibold text-slate-800 mb-1.5">Informasi Tambahan</label>
                        <textarea id="additional_info" name="additional_info" rows="4"
                                  placeholder="Kelengkapan paket, catatan pengiriman, garansi..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('additional_info', $product->additional_info) }}</textarea>
                    </div>
                </div>

                <div>
                    <label for="images" class="block text-sm font-semibold text-slate-800 mb-1.5">
                        {{ $product->exists ? 'Tambah Foto Produk Baru (Bisa pilih banyak)' : 'Upload Foto Produk (Bisa pilih banyak)' }}
                    </label>
                    <input id="images" type="file" name="images[]" multiple accept="image/*"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="mt-1 text-xs text-slate-400">Maksimal 8 foto sekali upload, format JPG/PNG/WEBP (Maks. 3MB per foto).</p>
                </div>

                <div class="flex flex-wrap gap-6 pt-1">
                    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available))
                               class="rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                        <span>Produk Tersedia</span>
                    </label>

                    <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))
                               class="rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                        <span>Tandai sebagai Produk Unggulan</span>
                    </label>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                        Simpan Produk
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">
                        Kembali
                    </a>
                </div>
            </form>
        </div>

        @if ($product->exists && $product->images->isNotEmpty())
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-4">
                <h2 class="font-display font-bold text-lg text-slate-900">Galeri Foto Produk Saat Ini</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach ($product->images as $image)
                        <div class="rounded-xl border {{ $image->is_primary ? 'border-violet-500 ring-2 ring-violet-500/20' : 'border-slate-200' }} overflow-hidden bg-slate-50 flex flex-col">
                            <div class="aspect-square bg-slate-900 relative">
                                <img src="{{ $image->url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @if ($image->is_primary)
                                    <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full bg-violet-600 text-white text-[10px] font-bold">
                                        Utama
                                    </span>
                                @endif
                            </div>
                            <div class="p-2.5 flex items-center justify-between gap-2 text-xs">
                                @if (! $image->is_primary)
                                    <form action="{{ route('admin.products.images.primary', [$product, $image]) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="font-semibold text-violet-600 hover:underline cursor-pointer">Jadikan Utama</button>
                                    </form>
                                @else
                                    <span class="text-slate-400 font-medium">Foto Utama</span>
                                @endif

                                <form action="{{ route('admin.products.images.destroy', [$product, $image]) }}" method="POST"
                                      onsubmit="return confirm('Hapus foto ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
