@extends('layouts.public')

@section('title', 'Tentang Kami — ' . $websiteSettings->store_name)

@section('content')
    <section class="bg-[#070B19] text-white py-16 lg:py-20 grid-bg-dark border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-4">
                <span class="inline-block px-3 py-1 rounded-full bg-violet-600/20 border border-violet-500/30 text-xs font-semibold text-violet-300">
                    Tentang {{ $websiteSettings->store_name }}
                </span>
                <h1 class="font-display font-bold text-3xl sm:text-5xl leading-tight">
                    Solusi Digital & Produk Pilihan untuk Generasi Aktif.
                </h1>
                <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                    {{ $websiteSettings->description }}
                </p>
            </div>
        </div>
    </section>

    <section class="py-14 lg:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <div class="font-display font-bold text-3xl text-violet-600">{{ $stats['services'] }}+</div>
                    <div class="mt-1 text-sm text-slate-600 font-medium">Layanan Jasa Digital</div>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <div class="font-display font-bold text-3xl text-blue-600">{{ $stats['products'] }}+</div>
                    <div class="mt-1 text-sm text-slate-600 font-medium">Produk Kurasi</div>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <div class="font-display font-bold text-3xl text-slate-900">{{ $stats['categories'] }}</div>
                    <div class="mt-1 text-sm text-slate-600 font-medium">Kategori Aktif</div>
                </div>
                <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                    <div class="font-display font-bold text-3xl text-emerald-600">{{ $stats['testimonials'] }}+</div>
                    <div class="mt-1 text-sm text-slate-600 font-medium">Testimoni Pelanggan</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                    <h2 class="font-display font-bold text-2xl text-slate-900">Fokus Layanan Jasa Digital</h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Kami memahami ritme cepat mahasiswa, kreator, dan pelaku usaha muda. Mulai dari persiapan teknis Safe Exam Browser (SEB), desain visual kekinian, perapihan laporan profesional, hingga project custom — semua bisa dikonsultasikan langsung lewat WhatsApp.
                    </p>
                    <a href="{{ route('services.index') }}" class="inline-flex text-sm font-bold text-violet-600 hover:text-violet-700">
                        Jelajahi Katalog Jasa →
                    </a>
                </div>

                <div class="p-8 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                    <h2 class="font-display font-bold text-2xl text-slate-900">Kurasi Barang & Transaksi Shopee</h2>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        Untuk katalog barang fisik dan digital, {{ $websiteSettings->store_name }} menghubungkan setiap item secara langsung ke halaman produk Shopee masing-masing agar pengalaman belanja tetap aman, praktis, dan terjamin.
                    </p>
                    <a href="{{ route('products.index') }}" class="inline-flex text-sm font-bold text-blue-600 hover:text-blue-700">
                        Jelajahi Katalog Barang →
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
