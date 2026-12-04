@extends('layouts.public')

@section('title', ($activeCategory ? $activeCategory->name . ' — ' : '') . 'Katalog Jasa — ' . $websiteSettings->store_name)

@section('content')
    <section class="bg-[#070B19] text-white py-14 grid-bg-dark border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-3">
                <span class="inline-block px-3 py-1 rounded-full bg-violet-600/20 border border-violet-500/30 text-xs font-semibold text-violet-300">
                    Katalog Layanan Digital
                </span>
                <h1 class="font-display font-bold text-3xl sm:text-5xl tracking-tight">
                    {{ $activeCategory ? $activeCategory->name : 'Semua Layanan Jasa Digital' }}
                </h1>
                <p class="text-slate-300 text-sm sm:text-base">
                    {{ $activeCategory?->description ?: 'Pilih kategori layanan mulai dari Jasa SEB, Jasa Desain, Jasa Laporan, hingga Jasa Custom sesuai kebutuhanmu.' }}
                </p>
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-14 bg-slate-50 min-h-[55vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('services.index', $search !== '' ? ['q' => $search] : []) }}"
                       class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition {{ $activeCategory === null ? 'bg-slate-900 text-white shadow' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        Semua Jasa
                    </a>
                    @foreach ($serviceCategories as $category)
                        <a href="{{ route('services.category', array_filter(['slug' => $category->slug, 'q' => $search !== '' ? $search : null])) }}"
                           class="px-4 py-2 rounded-xl text-xs sm:text-sm font-semibold transition {{ $activeCategory?->id === $category->id ? 'bg-gradient-to-r from-violet-600 to-blue-600 text-white shadow' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            {{ $category->name }}
                            <span class="ml-1 opacity-70">({{ $category->services_count }})</span>
                        </a>
                    @endforeach
                </div>

                <form action="{{ $activeCategory ? route('services.category', $activeCategory->slug) : route('services.index') }}" method="GET" class="flex items-center gap-2 w-full lg:w-80">
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama jasa..."
                           class="w-full px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-violet-600/30 focus:border-violet-600">
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-violet-600 text-white text-sm font-semibold transition cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>

            <!-- Grid -->
            @if ($services->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($services as $service)
                        <x-service-card :service="$service" />
                    @endforeach
                </div>

                <div class="pt-4">
                    {{ $services->links() }}
                </div>
            @else
                <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
                    <div class="w-14 h-14 mx-auto rounded-2xl bg-violet-50 text-violet-600 flex items-center justify-center font-display font-bold text-xl">
                        ?
                    </div>
                    <h2 class="mt-4 font-display font-bold text-xl text-slate-900">Jasa belum ditemukan</h2>
                    <p class="mt-2 text-sm text-slate-600">
                        Belum ada layanan yang cocok dengan filter atau kata kunci pencarianmu.
                    </p>
                    <a href="{{ route('services.index') }}" class="mt-5 inline-flex px-5 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold hover:bg-violet-600 transition">
                        Reset Filter Jasa
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
