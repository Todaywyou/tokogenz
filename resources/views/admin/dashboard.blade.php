@extends('layouts.admin')

@section('title', 'Dashboard Overview')
@section('page_title', 'Dashboard Overview')

@section('content')
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Produk</div>
            <div class="mt-2 font-display font-bold text-3xl text-slate-900">{{ $stats['total_products'] }}</div>
            <div class="mt-2 text-xs font-medium text-blue-600">{{ $stats['active_products'] }} produk aktif</div>
        </div>

        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Jasa</div>
            <div class="mt-2 font-display font-bold text-3xl text-slate-900">{{ $stats['total_services'] }}</div>
            <div class="mt-2 text-xs font-medium text-violet-600">{{ $stats['active_services'] }} jasa tersedia</div>
        </div>

        <div class="p-6 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-slate-400">Total Kategori</div>
            <div class="mt-2 font-display font-bold text-3xl text-slate-900">{{ $stats['total_categories'] }}</div>
            <div class="mt-2 text-xs font-medium text-slate-500">Kategori jasa & barang</div>
        </div>

        <div class="p-6 rounded-2xl bg-gradient-to-br from-[#070B19] to-violet-950 text-white shadow-sm">
            <div class="text-xs font-bold uppercase tracking-wider text-violet-300">Produk Aktif</div>
            <div class="mt-2 font-display font-bold text-3xl">{{ $stats['active_products'] }}</div>
            <div class="mt-2 text-xs text-slate-300">{{ $stats['total_testimonials'] }} testimoni tersimpan</div>
        </div>
    </div>

    <!-- Chart + Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display font-bold text-lg text-slate-900">Distribusi Katalog per Kategori</h2>
                    <p class="text-xs text-slate-500">Jumlah item jasa dan barang di setiap kategori</p>
                </div>
                <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-violet-600 hover:text-violet-700">Kelola Kategori →</a>
            </div>

            <div class="space-y-3.5">
                @forelse ($categoryDistribution as $item)
                    @php
                        $percent = min(100, (int) round(($item['count'] / $maxCategoryCount) * 100));
                    @endphp
                    <div class="space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-semibold">
                            <span class="text-slate-800">
                                {{ $item['name'] }}
                                <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] {{ $item['type'] === 'Jasa' ? 'bg-violet-100 text-violet-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ $item['type'] }}
                                </span>
                            </span>
                            <span class="text-slate-600">{{ $item['count'] }} item</span>
                        </div>
                        <div class="w-full h-2.5 rounded-full bg-slate-100 overflow-hidden">
                            <div class="h-full rounded-full {{ $item['type'] === 'Jasa' ? 'bg-gradient-to-r from-violet-600 to-indigo-500' : 'bg-gradient-to-r from-blue-600 to-cyan-500' }}"
                                 style="width: {{ max($percent, $item['count'] > 0 ? 8 : 0) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada kategori.</p>
                @endforelse
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
            <h2 class="font-display font-bold text-lg text-slate-900">Aksi Cepat Admin</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-3">
                <a href="{{ route('admin.services.create') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-violet-50 border border-slate-200 hover:border-violet-300 flex items-center justify-between transition">
                    <div>
                        <div class="font-semibold text-sm text-slate-900">+ Tambah Jasa Baru</div>
                        <div class="text-xs text-slate-500">SEB, Desain, Laporan, atau Custom</div>
                    </div>
                    <span class="text-violet-600 font-bold">→</span>
                </a>
                <a href="{{ route('admin.products.create') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 hover:border-blue-300 flex items-center justify-between transition">
                    <div>
                        <div class="font-semibold text-sm text-slate-900">+ Tambah Barang Shopee</div>
                        <div class="text-xs text-slate-500">Upload foto & pasang link Shopee</div>
                    </div>
                    <span class="text-blue-600 font-bold">→</span>
                </a>
                <a href="{{ route('admin.settings.website') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-slate-100 border border-slate-200 flex items-center justify-between transition">
                    <div>
                        <div class="font-semibold text-sm text-slate-900">Edit Hero & Identitas Toko</div>
                        <div class="text-xs text-slate-500">Headline, logo, banner & deskripsi</div>
                    </div>
                    <span class="text-slate-600 font-bold">→</span>
                </a>
                <a href="{{ route('admin.settings.contact') }}" class="p-4 rounded-xl bg-slate-50 hover:bg-emerald-50 border border-slate-200 hover:border-emerald-300 flex items-center justify-between transition">
                    <div>
                        <div class="font-semibold text-sm text-slate-900">Atur Nomor WhatsApp</div>
                        <div class="text-xs text-slate-500">Tujuan tombol order jasa</div>
                    </div>
                    <span class="text-emerald-600 font-bold">→</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Products -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
            <div>
                <h2 class="font-display font-bold text-lg text-slate-900">Produk Terbaru</h2>
                <p class="text-xs text-slate-500">5 barang terakhir yang ditambahkan ke katalog</p>
            </div>
            <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-violet-600 hover:text-violet-700">Kelola Semua →</a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Produk</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Harga</th>
                        <th class="px-6 py-3.5">Link Shopee</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentProducts as $product)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($product->primary_image_url)
                                        <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}" class="w-10 h-10 rounded-lg object-cover bg-slate-900 shrink-0">
                                    @endif
                                    <span class="font-semibold text-slate-900">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">{{ $product->formatted_price }}</td>
                            <td class="px-6 py-4">
                                @if ($product->shopee_url)
                                    <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer" class="text-xs font-semibold text-orange-600 hover:underline">
                                        Buka Shopee ↗
                                    </a>
                                @else
                                    <span class="text-xs text-slate-400">Belum diisi</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->is_available ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $product->is_available ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold text-violet-600 hover:underline">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada produk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
