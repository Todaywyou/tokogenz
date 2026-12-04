@extends('layouts.public')

@section('title', $service->name . ' — ' . $websiteSettings->store_name)
@section('meta_description', $service->short_description)

@section('content')
    <section class="py-10 lg:py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            <!-- Breadcrumb -->
            <nav class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-slate-500" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-violet-600 transition">Beranda</a>
                <span>/</span>
                <a href="{{ route('services.index') }}" class="hover:text-violet-600 transition">Jasa</a>
                @if ($service->category)
                    <span>/</span>
                    <a href="{{ route('services.category', $service->category->slug) }}" class="hover:text-violet-600 transition">{{ $service->category->name }}</a>
                @endif
                <span>/</span>
                <span class="text-slate-900 font-semibold truncate">{{ $service->name }}</span>
            </nav>

            <!-- Main Detail -->
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 lg:grid-cols-12">
                    <div class="lg:col-span-6 bg-[#070B19] relative min-h-[280px] sm:min-h-[380px]">
                        @if ($service->thumbnail_url)
                            <img src="{{ $service->thumbnail_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center p-10 bg-gradient-to-br from-[#070B19] via-[#0F172A] to-violet-950 text-white">
                                <span class="font-display font-bold text-3xl text-center">{{ $service->name }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="lg:col-span-6 p-6 sm:p-10 flex flex-col justify-between space-y-6">
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($service->category)
                                    <a href="{{ route('services.category', $service->category->slug) }}"
                                       class="px-3 py-1 rounded-full bg-violet-100 text-violet-700 text-xs font-bold">
                                        {{ $service->category->name }}
                                    </a>
                                @endif
                                @if ($service->is_available)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Tersedia
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-rose-100 text-rose-700 text-xs font-bold">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </div>

                            <h1 class="font-display font-bold text-2xl sm:text-4xl text-slate-900 leading-tight">
                                {{ $service->name }}
                            </h1>

                            <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                                {{ $service->short_description }}
                            </p>

                            <div class="p-4 sm:p-5 rounded-2xl bg-slate-50 border border-slate-200/80">
                                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                                    {{ $service->price_label ?: 'Estimasi Harga' }}
                                </span>
                                <div class="mt-1 font-display font-bold text-3xl text-slate-900">
                                    {{ $service->formatted_price }}
                                </div>
                            </div>
                        </div>

                        <div class="space-y-3 pt-2">
                            @if ($service->is_available && $whatsappOrderUrl)
                                <a href="{{ $whatsappOrderUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="w-full inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-2xl bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-500 hover:to-blue-500 text-white font-bold text-base shadow-xl shadow-violet-600/25 transition-all hover:-translate-y-0.5">
                                    <span>Pesan Sekarang via WhatsApp</span>
                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                                <p class="text-xs text-center text-slate-500">
                                    Kamu akan diarahkan langsung ke chat WhatsApp Admin {{ $websiteSettings->store_name }}.
                                </p>
                            @elseif (!$service->is_available)
                                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium text-center">
                                    Layanan ini sedang tidak tersedia untuk pemesanan saat ini.
                                </div>
                            @else
                                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-medium text-center">
                                    Nomor WhatsApp admin belum diatur. Silakan cek halaman Kontak.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Description & Additional Info -->
                <div class="border-t border-slate-200/80 p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 bg-white">
                    <div class="lg:col-span-8 space-y-3">
                        <h2 class="font-display font-bold text-xl text-slate-900">Deskripsi Lengkap Layanan</h2>
                        <div class="text-slate-700 text-sm sm:text-base leading-relaxed whitespace-pre-line">{{ $service->description }}</div>
                    </div>

                    <div class="lg:col-span-4 space-y-4">
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-3">
                            <h3 class="font-display font-bold text-base text-slate-900">Informasi Tambahan</h3>
                            @if ($service->additional_info)
                                <div class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $service->additional_info }}</div>
                            @else
                                <p class="text-sm text-slate-500">Konsultasikan detail kebutuhan dan timeline langsung dengan admin sebelum pengerjaan dimulai.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Services -->
            @if ($relatedServices->isNotEmpty())
                <div class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display font-bold text-2xl text-slate-900">Jasa Lainnya di Kategori Ini</h2>
                        @if ($service->category)
                            <a href="{{ route('services.category', $service->category->slug) }}" class="text-sm font-semibold text-violet-600 hover:text-violet-700">Lihat Semua →</a>
                        @endif
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($relatedServices as $related)
                            <x-service-card :service="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
