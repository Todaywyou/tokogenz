@extends('layouts.public')

@section('title', 'Kontak — ' . $websiteSettings->store_name)

@section('content')
    <section class="bg-[#070B19] text-white py-16 grid-bg-dark border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-blue-600/20 border border-blue-500/30 text-xs font-semibold text-blue-300">
                    Hubungi Kami
                </span>
                <h1 class="font-display font-bold text-3xl sm:text-5xl">Kontak {{ $websiteSettings->store_name }}</h1>
                <p class="text-slate-300 text-sm sm:text-base">
                    Ada pertanyaan mengenai Jasa SEB, Desain, Laporan, Custom Project, atau produk? Hubungi admin kami lewat kanal resmi di bawah ini.
                </p>
            </div>
        </div>
    </section>

    <section class="py-14 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="p-7 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                    <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                        WA
                    </div>
                    <h2 class="font-display font-bold text-xl text-slate-900">WhatsApp Admin</h2>
                    <p class="text-sm text-slate-600">
                        Nomor aktif: <span class="font-semibold text-slate-900">{{ $websiteSettings->whatsapp_number ?: '-' }}</span>
                    </p>
                    @if ($whatsappLink)
                        <a href="{{ $whatsappLink }}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-sm font-semibold transition">
                            Chat WhatsApp Sekarang →
                        </a>
                    @endif
                </div>

                <div class="p-7 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                    <div class="w-11 h-11 rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center font-bold">
                        @
                    </div>
                    <h2 class="font-display font-bold text-xl text-slate-900">Email & Operasional</h2>
                    <p class="text-sm text-slate-600">
                        Email: <span class="font-semibold text-slate-900">{{ $websiteSettings->contact_email ?: 'hello@tokogenz.id' }}</span>
                    </p>
                    <p class="text-sm text-slate-600">
                        Lokasi: <span class="font-medium text-slate-800">{{ $websiteSettings->contact_address ?: 'Indonesia' }}</span>
                    </p>
                </div>

                <div class="p-7 rounded-3xl bg-white border border-slate-200/80 shadow-sm space-y-4">
                    <div class="w-11 h-11 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                        IG
                    </div>
                    <h2 class="font-display font-bold text-xl text-slate-900">Media Sosial</h2>
                    <p class="text-sm text-slate-600">Ikuti update promo, showcase desain, dan produk terbaru kami.</p>
                    <div class="flex flex-wrap gap-2.5">
                        @if ($websiteSettings->instagram_url)
                            <a href="{{ $websiteSettings->instagram_url }}" target="_blank" rel="noopener noreferrer"
                               class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-violet-600 text-white text-xs font-semibold transition">
                                Instagram
                            </a>
                        @endif
                        @if ($websiteSettings->tiktok_url)
                            <a href="{{ $websiteSettings->tiktok_url }}" target="_blank" rel="noopener noreferrer"
                               class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-blue-600 text-white text-xs font-semibold transition">
                                TikTok
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
