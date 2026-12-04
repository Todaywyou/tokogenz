@extends('layouts.public')

@section('title', $websiteSettings->store_name . ' — ' . $websiteSettings->hero_headline)

@section('content')
    <!-- Hero Section -->
    <section class="relative overflow-hidden bg-[#070B19] text-white grid-bg-dark">
        <div class="absolute -top-32 -left-24 w-96 h-96 bg-violet-600/25 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute top-12 -right-24 w-[28rem] h-[28rem] bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/5 border border-white/15 text-xs font-semibold text-violet-300">
                        <span class="w-2 h-2 rounded-full bg-violet-400 animate-pulse"></span>
                        <span>{{ $websiteSettings->tagline ?: 'Modern Digital Services & Curated Store' }}</span>
                    </div>

                    <h1 class="font-display font-bold text-4xl sm:text-5xl lg:text-6xl tracking-tight leading-[1.08]">
                        {{ $websiteSettings->hero_headline }}
                    </h1>

                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed">
                        {{ $websiteSettings->hero_description ?: $websiteSettings->description }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5 pt-2">
                        <a href="#jelajahi"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-500 hover:to-blue-500 text-white font-semibold text-sm sm:text-base shadow-xl shadow-violet-600/30 transition-all hover:-translate-y-0.5">
                            <span>Jelajahi Sekarang</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </a>

                        <a href="{{ route('services.index') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold text-sm sm:text-base transition">
                            <span>Lihat Katalog Jasa</span>
                        </a>

                        <a href="{{ route('products.index') }}"
                           class="inline-flex items-center gap-2 px-5 py-3.5 rounded-2xl text-slate-300 hover:text-white font-semibold text-sm sm:text-base transition">
                            <span>Belanja Barang →</span>
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-6 border-t border-white/10 max-w-lg">
                        <div>
                            <div class="font-display font-bold text-2xl text-white">4+</div>
                            <div class="text-xs text-slate-400">Kategori Jasa Digital</div>
                        </div>
                        <div>
                            <div class="font-display font-bold text-2xl text-violet-400">Fast</div>
                            <div class="text-xs text-slate-400">Respon Admin via WA</div>
                        </div>
                        <div>
                            <div class="font-display font-bold text-2xl text-blue-400">Shopee</div>
                            <div class="text-xs text-slate-400">Checkout Produk Resmi</div>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="relative rounded-3xl border border-white/15 bg-white/[0.04] p-4 sm:p-5 backdrop-blur-xl shadow-2xl animate-float-slow">
                        @if ($websiteSettings->hero_banner_url)
                            <img src="{{ $websiteSettings->hero_banner_url }}" alt="{{ $websiteSettings->store_name }}"
                                 class="w-full aspect-[4/3] object-cover rounded-2xl">
                        @else
                            <div class="rounded-2xl bg-gradient-to-br from-[#0B1120] via-[#131C38] to-[#1E1B4B] p-6 sm:p-8 border border-white/10 space-y-5">
                                <div class="flex items-center justify-between">
                                    <span class="px-3 py-1 rounded-full bg-violet-500/20 text-violet-300 text-xs font-semibold border border-violet-400/20">
                                        TOKOGENZ HUB
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 text-xs text-emerald-400 font-semibold">
                                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                        Online Now
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <a href="{{ route('services.category', 'jasa-seb') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-violet-600/20 border border-white/10 transition">
                                        <div class="text-xs text-violet-300 font-semibold">01 / Jasa</div>
                                        <div class="mt-1 font-display font-bold text-white">Jasa SEB</div>
                                        <div class="mt-1 text-[11px] text-slate-400">Setup & Troubleshoot</div>
                                    </a>
                                    <a href="{{ route('services.category', 'jasa-desain') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-blue-600/20 border border-white/10 transition">
                                        <div class="text-xs text-blue-300 font-semibold">02 / Jasa</div>
                                        <div class="mt-1 font-display font-bold text-white">Jasa Desain</div>
                                        <div class="mt-1 text-[11px] text-slate-400">Poster, Feed & Deck</div>
                                    </a>
                                    <a href="{{ route('services.category', 'jasa-laporan') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-indigo-600/20 border border-white/10 transition">
                                        <div class="text-xs text-indigo-300 font-semibold">03 / Jasa</div>
                                        <div class="mt-1 font-display font-bold text-white">Jasa Laporan</div>
                                        <div class="mt-1 text-[11px] text-slate-400">Layouting & Data</div>
                                    </a>
                                    <a href="{{ route('services.category', 'jasa-custom') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-violet-600/20 border border-white/10 transition">
                                        <div class="text-xs text-fuchsia-300 font-semibold">04 / Jasa</div>
                                        <div class="mt-1 font-display font-bold text-white">Jasa Custom</div>
                                        <div class="mt-1 text-[11px] text-slate-400">Web & Automasi</div>
                                    </a>
                                </div>

                                <div class="p-4 rounded-2xl bg-gradient-to-r from-violet-600/20 to-blue-600/20 border border-white/10 flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-xs text-slate-300">Katalog Barang Pilihan</div>
                                        <div class="font-display font-bold text-sm text-white">Direct Link Shopee Resmi</div>
                                    </div>
                                    <a href="{{ route('products.index') }}" class="px-3.5 py-2 rounded-xl bg-white text-slate-900 text-xs font-bold hover:bg-violet-100 transition">
                                        Explore
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section id="jelajahi" class="py-16 lg:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-violet-600">Kategori Layanan & Produk</span>
                    <h2 class="mt-2 font-display font-bold text-3xl sm:text-4xl text-slate-900">
                        Pilih Kebutuhanmu
                    </h2>
                </div>
                <p class="text-sm sm:text-base text-slate-600 max-w-lg">
                    Mulai dari bantuan teknis & kreatif digital hingga barang pilihan yang siap di-checkout langsung di Shopee.
                </p>
            </div>

            <!-- Service Categories -->
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="font-display font-bold text-lg text-slate-900 flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-violet-600"></span>
                        Kategori Jasa Digital
                    </h3>
                    <a href="{{ route('services.index') }}" class="text-sm font-semibold text-violet-600 hover:text-violet-700">
                        Semua Jasa →
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ($serviceCategories as $category)
                        <a href="{{ route('services.category', $category->slug) }}"
                           class="group p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm card-hover flex flex-col justify-between">
                            <div>
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-600/10 to-blue-600/10 border border-violet-600/20 flex items-center justify-center text-violet-700 font-display font-bold text-sm">
                                    {{ strtoupper(substr($category->name, 0, 2)) }}
                                </div>
                                <h4 class="mt-4 font-display font-bold text-lg text-slate-900 group-hover:text-violet-700 transition-colors">
                                    {{ $category->name }}
                                </h4>
                                <p class="mt-1.5 text-sm text-slate-600 line-clamp-2">
                                    {{ $category->description }}
                                </p>
                            </div>
                            <div class="mt-5 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-slate-500">
                                <span>{{ $category->services_count }} layanan</span>
                                <span class="text-violet-600 group-hover:translate-x-1 transition-transform">Lihat →</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Product Categories -->
            @if ($productCategories->isNotEmpty())
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-display font-bold text-lg text-slate-900 flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                            Kategori Barang Pilihan
                        </h3>
                        <a href="{{ route('products.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                            Semua Barang →
                        </a>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        @foreach ($productCategories as $category)
                            <a href="{{ route('products.index', ['kategori' => $category->slug]) }}"
                               class="group p-5 rounded-2xl bg-white border border-slate-200/80 shadow-sm card-hover flex items-center justify-between gap-4">
                                <div>
                                    <h4 class="font-display font-bold text-base text-slate-900 group-hover:text-blue-600 transition-colors">
                                        {{ $category->name }}
                                    </h4>
                                    <p class="mt-1 text-xs text-slate-500">{{ $category->products_count }} produk tersedia</p>
                                </div>
                                <span class="w-9 h-9 rounded-xl bg-slate-100 group-hover:bg-blue-600 group-hover:text-white flex items-center justify-center text-slate-700 transition-colors shrink-0">
                                    →
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Featured Services & Products -->
    @if ($featuredServices->isNotEmpty() || $featuredProducts->isNotEmpty())
        <section class="py-16 lg:py-20 bg-white border-y border-slate-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-xs font-bold uppercase tracking-widest text-violet-600">Pilihan Terbaik</span>
                    <h2 class="mt-2 font-display font-bold text-3xl sm:text-4xl text-slate-900">
                        Jasa & Produk Unggulan
                    </h2>
                    <p class="mt-3 text-slate-600 text-sm sm:text-base">
                        Rekomendasi paling favorit dari pelanggan TokoGenZ dengan kualitas terbaik dan pengerjaan cepat.
                    </p>
                </div>

                @if ($featuredServices->isNotEmpty())
                    <div class="space-y-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-display font-bold text-xl text-slate-900">Jasa Unggulan</h3>
                            <a href="{{ route('services.index') }}" class="text-sm font-semibold text-violet-600 hover:text-violet-700">Lihat Semua Jasa →</a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach ($featuredServices as $service)
                                <x-service-card :service="$service" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($featuredProducts->isNotEmpty())
                    <div class="space-y-5">
                        <div class="flex items-center justify-between">
                            <h3 class="font-display font-bold text-xl text-slate-900">Produk Unggulan</h3>
                            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">Lihat Semua Barang →</a>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach ($featuredProducts as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>
    @endif

    <!-- Latest Products -->
    <section class="py-16 lg:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <span class="text-xs font-bold uppercase tracking-widest text-blue-600">Fresh Drops</span>
                    <h2 class="mt-2 font-display font-bold text-3xl sm:text-4xl text-slate-900">
                        Produk Terbaru
                    </h2>
                </div>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-violet-600 text-white text-sm font-semibold transition-colors self-start sm:self-auto">
                    <span>Lihat Semua Barang</span>
                    <span>→</span>
                </a>
            </div>

            @if ($latestProducts->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($latestProducts as $product)
                        <x-product-card :product="$product" :is-new="true" />
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-white border border-slate-200 p-12 text-center">
                    <p class="text-slate-600 font-medium">Belum ada produk yang ditambahkan.</p>
                </div>
            @endif
        </div>
    </section>

    <!-- Why Choose TokoGenZ -->
    <section class="py-16 lg:py-20 bg-[#070B19] text-white grid-bg-dark">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-violet-400">Kenapa TokoGenZ?</span>
                <h2 class="mt-2 font-display font-bold text-3xl sm:text-4xl">
                    Dirancang untuk Kecepatan, Estetika & Kepercayaan
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @php
                    $reasons = [
                        ['01', 'Fast & Responsive', 'Admin fast-response via WhatsApp untuk konsultasi jasa SEB, desain, laporan, maupun custom project.', 'from-violet-500 to-indigo-500'],
                        ['02', 'Estetika Gen Z', 'Hasil desain dan produk pilihan mengikuti tren visual modern yang clean, stylish, dan stand-out.', 'from-blue-500 to-cyan-500'],
                        ['03', 'Transaksi Aman', 'Pembelian barang langsung diarahkan ke tautan Shopee resmi tiap produk sehingga checkout praktis dan terpercaya.', 'from-fuchsia-500 to-violet-500'],
                        ['04', 'Katalog Transparan', 'Status ketersediaan, spesifikasi lengkap, dan estimasi harga ditampilkan jelas sejak awal.', 'from-emerald-500 to-teal-500'],
                    ];
                @endphp
                @foreach ($reasons as [$num, $title, $desc, $grad])
                    <div class="p-6 rounded-2xl bg-white/[0.04] border border-white/10 hover:border-violet-500/40 transition">
                        <div class="inline-flex px-3 py-1 rounded-full text-xs font-bold text-white bg-gradient-to-r {{ $grad }}">
                            {{ $num }}
                        </div>
                        <h3 class="mt-4 font-display font-bold text-xl text-white">{{ $title }}</h3>
                        <p class="mt-2 text-sm text-slate-300 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    @if ($testimonials->isNotEmpty())
        <section class="py-16 lg:py-20 bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
                <div class="text-center max-w-2xl mx-auto">
                    <span class="text-xs font-bold uppercase tracking-widest text-violet-600">Testimoni Pelanggan</span>
                    <h2 class="mt-2 font-display font-bold text-3xl sm:text-4xl text-slate-900">
                        Kata Mereka Tentang {{ $websiteSettings->store_name }}
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach ($testimonials as $testimonial)
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 flex flex-col justify-between space-y-4">
                            <div>
                                <div class="flex items-center gap-1 text-amber-400 text-sm">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span>{{ $i <= $testimonial->rating ? '★' : '☆' }}</span>
                                    @endfor
                                </div>
                                <p class="mt-3 text-sm text-slate-700 leading-relaxed">
                                    "{{ $testimonial->content }}"
                                </p>
                            </div>

                            <div class="pt-4 border-t border-slate-200/80 flex items-center gap-3">
                                @if ($testimonial->avatar_url)
                                    <img src="{{ $testimonial->avatar_url }}" alt="{{ $testimonial->customer_name }}" class="w-10 h-10 rounded-full object-cover">
                                @else
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-violet-600 to-blue-600 text-white font-display font-bold text-sm flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($testimonial->customer_name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-display font-bold text-sm text-slate-900 truncate">{{ $testimonial->customer_name }}</div>
                                    <div class="text-xs text-slate-500 truncate">
                                        {{ $testimonial->customer_role ?: 'Pelanggan' }}
                                        @if ($testimonial->service_or_product)
                                            • {{ $testimonial->service_or_product }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- Call to Action -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#070B19] via-violet-950 to-blue-950 p-8 sm:p-12 lg:p-16 text-white shadow-2xl">
                <div class="relative z-10 max-w-2xl space-y-5">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-xs font-semibold text-violet-200 border border-white/15">
                        Ready to Start?
                    </span>
                    <h2 class="font-display font-bold text-3xl sm:text-4xl leading-tight">
                        Butuh Bantuan Jasa Digital atau Produk Pilihan Hari Ini?
                    </h2>
                    <p class="text-slate-300 text-sm sm:text-base">
                        Konsultasikan kebutuhan SEB, desain, laporan, atau custom project langsung dengan admin, atau cek katalog produk terbaru kami.
                    </p>
                    <div class="flex flex-wrap gap-3 pt-2">
                        @if ($websiteSettings->whatsappUrl())
                            <a href="{{ $websiteSettings->whatsappUrl('Halo Admin ' . $websiteSettings->store_name . ', saya ingin konsultasi order.') }}"
                               target="_blank" rel="noopener noreferrer"
                               class="px-6 py-3.5 rounded-2xl bg-white text-slate-900 hover:bg-violet-100 font-bold text-sm transition shadow-lg">
                                Hubungi Admin via WhatsApp
                            </a>
                        @endif
                        <a href="{{ route('products.index') }}"
                           class="px-6 py-3.5 rounded-2xl bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold text-sm transition">
                            Jelajahi Katalog Barang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
