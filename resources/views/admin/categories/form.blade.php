@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('page_title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              method="POST" data-loading-form class="space-y-5">
            @csrf
            @if ($category->exists)
                @method('PUT')
            @endif

            <div>
                <label for="name" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Kategori *</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="type" class="block text-sm font-semibold text-slate-800 mb-1.5">Tipe Kategori *</label>
                    <select id="type" name="type" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
                        <option value="service" @selected(old('type', $category->type) === 'service')>Kategori Jasa</option>
                        <option value="product" @selected(old('type', $category->type) === 'product')>Kategori Barang</option>
                    </select>
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-800 mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-slate-800 mb-1.5">Deskripsi</label>
                <textarea id="description" name="description" rows="4"
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">{{ old('description', $category->description) }}</textarea>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))
                       class="rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                <span>Aktifkan kategori ini di halaman pengunjung</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Simpan Kategori
                </button>
                <a href="{{ route('admin.categories.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
