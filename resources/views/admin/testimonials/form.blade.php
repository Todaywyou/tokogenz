@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')
@section('page_title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
              method="POST" enctype="multipart/form-data" data-loading-form class="space-y-5">
            @csrf
            @if ($testimonial->exists)
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="customer_name" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Pelanggan *</label>
                    <input id="customer_name" type="text" name="customer_name" value="{{ old('customer_name', $testimonial->customer_name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="customer_role" class="block text-sm font-semibold text-slate-800 mb-1.5">Profesi / Role</label>
                    <input id="customer_role" type="text" name="customer_role" value="{{ old('customer_role', $testimonial->customer_role) }}"
                           placeholder="Contoh: Mahasiswa / Content Creator"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="sm:col-span-2">
                    <label for="service_or_product" class="block text-sm font-semibold text-slate-800 mb-1.5">Jasa / Produk yang Dibeli</label>
                    <input id="service_or_product" type="text" name="service_or_product" value="{{ old('service_or_product', $testimonial->service_or_product) }}"
                           placeholder="Contoh: Jasa SEB / Keyboard Aura75"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="rating" class="block text-sm font-semibold text-slate-800 mb-1.5">Rating (1-5) *</label>
                    <select id="rating" name="rating" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                        @for ($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" @selected((int) old('rating', $testimonial->rating) === $r)>{{ $r }} Bintang</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div>
                <label for="content" class="block text-sm font-semibold text-slate-800 mb-1.5">Isi Testimoni *</label>
                <textarea id="content" name="content" rows="4" required
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">{{ old('content', $testimonial->content) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="avatar" class="block text-sm font-semibold text-slate-800 mb-1.5">Foto Avatar (Opsional)</label>
                    @if ($testimonial->avatar_url)
                        <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->customer_name }}" class="mb-2 w-14 h-14 rounded-full object-cover border border-slate-200">
                    @endif
                    <input id="avatar" type="file" name="avatar" accept="image/*"
                           class="block w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-violet-50 file:text-violet-700">
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-semibold text-slate-800 mb-1.5">Urutan Tampil</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $testimonial->sort_order ?? 1) }}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>
            </div>

            <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $testimonial->is_active))
                       class="rounded border-slate-300 text-violet-600 focus:ring-violet-600">
                <span>Tampilkan testimoni ini di beranda</span>
            </label>

            <div class="pt-3 flex items-center gap-3">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Simpan Testimoni
                </button>
                <a href="{{ route('admin.testimonials.index') }}" class="px-5 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-semibold hover:bg-slate-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
