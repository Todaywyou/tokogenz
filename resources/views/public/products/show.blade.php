@extends('layouts.public')

@section('title', $product->name . ' — ' . $websiteSettings->store_name)
@section('meta_description', $product->short_description ?: $product->description)

@section('content')
    <section class="py-10 lg:py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Breadcrumb -->
            <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-violet-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('products.index') }}" class="hover:text-violet-600 transition">Barang</a>
                @if ($product->category)
                    <span>/</span>
                    <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="hover:text-violet-600 transition">
                        {{ $product->category->name }}
                    </a>
                @endif
                <span>/</span>
                <span class="text-slate-900 font-semibold truncate">{{ $product->name }}</span>
            </nav>

            <!-- Product Card -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 lg:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12">
                    <!-- Gallery -->
                    <div class="lg:col-span-6 space-y-4">
                        <div class="aspect-[4/3] rounded-2xl overflow-hidden bg-[#070B19] border border-slate-200/80">
                            @if ($product->primary_image_url)
                                <img data-product-main-image src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center p-10 text-white bg-gradient-to-br from-[#070B19] to-blue-950">
                                    <span class="font-display font-bold text-2xl text-center">{{ $product->name }}</span>
                                </div>
                            @endif
                        </div>

                        @if ($product->images->count() > 1)
                            <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                                @foreach ($product->images as $index => $img)
                                    <button type="button"
                                            data-product-thumb
                                            data-image-src="{{ $img->url }}"
                                            class="aspect-square rounded-xl overflow-hidden bg-slate-900 border transition cursor-pointer {{ $index === 0 ? 'ring-2 ring-violet-600 border-violet-600' : 'border-slate-200 opacity-75 hover:opacity-100' }}">
                                        <img src="{{ $img->url }}" alt="{{ $product->name }} {{ $index + 1 }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Product Info & Shopee CTA -->
                    <div class="lg:col-span-6 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($product->category)
                                    <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}"
                                       class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-xs font-bold">
                                        {{ $product->category->name }}
                                    </a>
                                @endif
                                @if ($product->is_featured)
                                    <span class="px-3 py-1 rounded-full bg-violet-100 text-violet-700 text-xs font-bold">
                                        Produk Unggulan
                                    </span>
                                @endif
                                @if ($product->canBePurchased())
                                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-bold">
                                        Belum Tersedia
                                    </span>
                                @endif
                            </div>

                            <h1 class="font-display font-bold text-2xl sm:text-4xl text-slate-900 leading-tight">
                                {{ $product->name }}
                            </h1>

                            <div class="font-display font-bold text-3xl sm:text-4xl text-transparent bg-clip-text bg-gradient-to-r from-violet-700 to-blue-600">
                                {{ $product->formatted_price }}
                            </div>

                            @if ($product->short_description)
                                <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                                    {{ $product->short_description }}
                                </p>
                            @endif

                            @if ($product->additional_info)
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-sm text-slate-700">
                                    <div class="font-semibold text-slate-900 mb-1">Informasi Tambahan</div>
                                    <div class="whitespace-pre-line">{{ $product->additional_info }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100 space-y-3">
                            @if ($product->canBePurchased())
                                <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer"
                                   class="w-full inline-flex items-center justify-center gap-3 px-6 py-4 rounded-2xl bg-gradient-to-r from-[#EE4D2D] to-orange-500 hover:from-[#d94123] hover:to-orange-600 text-white font-bold text-base shadow-xl shadow-orange-500/25 transition-all hover:-translate-y-0.5">
                                    <span>BELI SEKARANG DI SHOPEE</span>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                </a>
                                <p class="text-xs text-center text-slate-500">
                                    Link Shopee akan terbuka di tab baru agar kamu tetap bisa kembali menjelajahi {{ $websiteSettings->store_name }}.
                                </p>
                            @else
                                <div class="p-4 rounded-2xl bg-slate-100 border border-slate-200 text-slate-700 text-sm font-semibold text-center">
                                    Produk belum tersedia untuk pembelian saat ini.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Full Description & Specifications -->
                <div class="mt-10 pt-10 border-t border-slate-200 grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <div class="lg:col-span-7 space-y-3">
                        <h2 class="font-display font-bold text-xl text-slate-900">Deskripsi Produk</h2>
                        <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $product->description }}</div>
                    </div>

                    <div class="lg:col-span-5 space-y-3">
                        <h2 class="font-display font-bold text-xl text-slate-900">Spesifikasi Produk</h2>
                        @if (count($product->parsed_specifications) > 0)
                            <div class="rounded-2xl border border-slate-200 overflow-hidden bg-slate-50">
                                <dl class="divide-y divide-slate-200">
                                    @foreach ($product->parsed_specifications as $spec)
                                        <div class="px-4 py-3 flex flex-col sm:flex-row sm:justify-between gap-1 text-sm">
                                            @if ($spec['label'])
                                                <dt class="font-semibold text-slate-600">{{ $spec['label'] }}</dt>
                                                <dd class="font-medium text-slate-900 sm:text-right">{{ $spec['value'] }}</dd>
                                            @else
                                                <dd class="font-medium text-slate-900">{{ $spec['value'] }}</dd>
                                            @endif
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-sm text-slate-500">
                                Spesifikasi rinci tersedia pada deskripsi produk atau halaman Shopee terkait.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if ($relatedProducts->isNotEmpty())
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display font-bold text-2xl text-slate-900">Produk Serupa Lainnya</h2>
                        @if ($product->category)
                            <a href="{{ route('products.index', ['kategori' => $product->category->slug]) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat Semua →</a>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $related)
                            <x-product-card :product="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
