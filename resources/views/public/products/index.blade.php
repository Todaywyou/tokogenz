@extends('layouts.public')

@section('title', ($activeCategory ? $activeCategory->name . ' — ' : '') . 'Katalog Barang — ' . $websiteSettings->store_name)

@section('content')
    <section class="bg-[#070B19] text-white py-14 grid-bg-dark border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-600/20 border border-blue-500/30 text-xs font-semibold text-blue-300">
                    Katalog Barang Pilihan
                </span>
                <h1 class="font-display font-bold text-3xl sm:text-5xl tracking-tight">
                    {{ $activeCategory ? $activeCategory->name : 'Kurasi Produk Gen Z' }}
                </h1>
                <p class="text-slate-300 text-sm sm:text-base">
                    {{ $activeCategory?->description ?: 'Temukan gadget, aksesoris desk setup, produk digital, dan merchandise pilihan dengan checkout langsung ke halaman Shopee resmi tiap produk.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-14 bg-slate-50 min-h-[55vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Filter, Search & Sort -->
            <form action="{{ route('products.index') }}" method="GET"
                  class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                <div class="md:col-span-5">
                    <label for="product-search" class="sr-only">Cari Produk</label>
                    <input id="product-search" type="text" name="q" value="{{ $search }}" placeholder="Cari nama produk, keyboard, deskmat..."
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
                </div>

                <div class="md:col-span-3">
                    <label for="product-category" class="sr-only">Filter Kategori</label>
                    <select id="product-category" name="kategori" onchange="this.form.submit()"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
                        <option value="">Semua Kategori</option>
                        @foreach ($productCategories as $category)
                            <option value="{{ $category->slug }}" @selected($activeCategory?->id === $category->id)>
                                {{ $category->name }} ({{ $category->products_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="product-sort" class="sr-only">Urutkan Harga</label>
                    <select id="product-sort" name="sort" onchange="this.form.submit()"
                            class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
                        <option value="terbaru" @selected($sort === 'terbaru')>Terbaru</option>
                        <option value="termurah" @selected($sort === 'termurah')>Harga Termurah</option>
                        <option value="termahal" @selected($sort === 'termahal')>Harga Termahal</option>
                    </select>
                </div>

                <div class="md:col-span-2 flex gap-2">
                    <button type="submit" class="w-full px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-500 hover:to-blue-500 text-white text-sm font-semibold transition cursor-pointer">
                        Terapkan
                    </button>
                </div>
            </form>

            <!-- Quick Category Pills -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('products.index', array_filter(['q' => $search !== '' ? $search : null, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $activeCategory === null ? 'bg-slate-900 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-violet-400' }}">
                    Semua
                </a>
                @foreach ($productCategories as $category)
                    <a href="{{ route('products.index', array_filter(['kategori' => $category->slug, 'q' => $search !== '' ? $search : null, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}"
                       class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ $activeCategory?->id === $category->id ? 'bg-violet-600 text-white' : 'bg-white border border-slate-200 text-slate-700 hover:border-violet-400' }}">
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <!-- Grid -->
            @if ($products->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $products->links() }}
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-display font-bold text-xl">
                        0
                    </div>
                    <h2 class="mt-4 font-display font-bold text-xl text-slate-900">Belum ada produk</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Tidak ada produk yang sesuai dengan filter atau pencarian saat ini.
                    </p>
                    <a href="{{ route('products.index') }}" class="mt-5 inline-flex px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-violet-600 transition">
                        Lihat Semua Barang
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
