@extends('layouts.public')

@section('title', 'Pencarian' . ($queryText !== '' ? ': ' . $queryText : '') . ' — ' . $websiteSettings->store_name)

@section('content')
    <section class="bg-[#070B19] text-white py-12 grid-bg-dark border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">
            <h1 class="font-display font-bold text-3xl sm:text-4xl">Pencarian Katalog</h1>
            <form action="{{ route('search') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-2xl">
                <input type="text" name="q" value="{{ $queryText }}" placeholder="Cari jasa atau barang..."
                       class="flex-1 px-4 py-3 rounded-xl bg-white/10 border border-white/15 text-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-500">
                <button type="submit" class="px-6 py-3 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white font-semibold text-sm cursor-pointer">
                    Cari Sekarang
                </button>
            </form>
        </div>
    </section>

    <section class="py-12 bg-slate-50 min-h-[50vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
            @if ($queryText === '')
                <div class="bg-white rounded-3xl border border-slate-200 p-10 text-center max-w-xl mx-auto">
                    <p class="text-slate-600 font-medium">Ketik kata kunci di atas untuk mencari layanan jasa atau produk di {{ $websiteSettings->store_name }}.</p>
                </div>
            @elseif ($services->isEmpty() && $products->isEmpty())
                <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-xl mx-auto">
                    <h2 class="font-display font-bold text-xl text-slate-900">Tidak ada hasil untuk "{{ $queryText }}"</h2>
                    <p class="mt-2 text-sm text-slate-600">Coba kata kunci lain atau jelajahi katalog jasa & barang secara langsung.</p>
                    <div class="mt-5 flex justify-center gap-3">
                        <a href="{{ route('services.index') }}" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-semibold">Katalog Jasa</a>
                        <a href="{{ route('products.index') }}" class="px-4 py-2.5 rounded-xl bg-violet-600 text-white text-sm font-semibold">Katalog Barang</a>
                    </div>
                </div>
            @else
                @if ($services->isNotEmpty())
                    <div class="space-y-5">
                        <h2 class="font-display font-bold text-2xl text-slate-900">Hasil Jasa ({{ $services->count() }})</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($services as $service)
                                <x-service-card :service="$service" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($products->isNotEmpty())
                    <div class="space-y-5">
                        <h2 class="font-display font-bold text-2xl text-slate-900">Hasil Barang ({{ $products->count() }})</h2>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection
