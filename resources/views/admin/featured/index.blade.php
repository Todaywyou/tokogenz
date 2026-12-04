@extends('layouts.admin')

@section('title', 'Produk & Jasa Unggulan')
@section('page_title', 'Produk & Jasa Unggulan')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Featured Products -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="font-display font-bold text-lg text-slate-900">Barang Unggulan</h2>
                <p class="text-xs text-slate-500">Pilih produk yang ditampilkan di bagian unggulan halaman beranda.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($products as $product)
                    <div class="p-4 sm:px-6 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($product->primary_image_url)
                                <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-11 h-11 rounded-xl object-cover bg-slate-900 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="font-semibold text-sm text-slate-900 truncate">{{ $product->name }}</div>
                                <div class="text-xs text-slate-500">{{ $product->category?->name }} • {{ $product->formatted_price }}</div>
                            </div>
                        </div>

                        <form action="{{ route('admin.featured.products.toggle', $product) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer {{ $product->is_featured ? 'bg-violet-600 text-white hover:bg-violet-700' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                {{ $product->is_featured ? '★ Unggulan' : 'Jadikan Unggulan' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Belum ada produk.</div>
                @endforelse
            </div>
        </div>

        <!-- Featured Services -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-100">
                <h2 class="font-display font-bold text-lg text-slate-900">Jasa Unggulan</h2>
                <p class="text-xs text-slate-500">Pilih layanan jasa yang ingin ditonjolkan di beranda.</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($services as $service)
                    <div class="p-4 sm:px-6 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 min-w-0">
                            @if ($service->thumbnail_url)
                                <img src="{{ $service->thumbnail_url }}" alt="{{ $service->name }}" class="w-11 h-11 rounded-xl object-cover bg-slate-900 shrink-0">
                            @endif
                            <div class="min-w-0">
                                <div class="font-semibold text-sm text-slate-900 truncate">{{ $service->name }}</div>
                                <div class="text-xs text-slate-500">{{ $service->category?->name }} • {{ $service->formatted_price }}</div>
                            </div>
                        </div>

                        <form action="{{ route('admin.featured.services.toggle', $service) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3.5 py-1.5 rounded-xl text-xs font-semibold transition cursor-pointer {{ $service->is_featured ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                                {{ $service->is_featured ? '★ Unggulan' : 'Jadikan Unggulan' }}
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-6 text-center text-sm text-slate-500">Belum ada jasa.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
