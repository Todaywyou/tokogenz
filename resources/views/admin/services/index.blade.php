@extends('layouts.admin')

@section('title', 'Kelola Jasa')
@section('page_title', 'Kelola Jasa')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form action="{{ route('admin.services.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama jasa..."
                   class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
            <select name="category_id" onchange="this.form.submit()"
                    class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                <option value="">Semua Kategori Jasa</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-900 text-white text-sm font-semibold cursor-pointer">Filter</button>
        </form>

        <a href="{{ route('admin.services.create') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold shadow-sm hover:opacity-95 transition">
            + Tambah Jasa Baru
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Layanan Jasa</th>
                        <th class="px-6 py-3.5">Kategori</th>
                        <th class="px-6 py-3.5">Harga</th>
                        <th class="px-6 py-3.5">Unggulan</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($services as $service)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($service->thumbnail_url)
                                        <img src="{{ $service->thumbnail_url }}" alt="{{ $service->name }}" class="w-12 h-10 rounded-lg object-cover bg-slate-900 shrink-0">
                                    @else
                                        <div class="w-12 h-10 rounded-lg bg-slate-900 text-white text-[10px] font-bold flex items-center justify-center shrink-0">JASA</div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-slate-900">{{ $service->name }}</div>
                                        <div class="text-xs text-slate-400 line-clamp-1">{{ $service->short_description }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $service->category?->name ?? '-' }}</td>
                            <td class="px-6 py-4 font-semibold text-slate-900">
                                <span class="block text-[11px] font-normal text-slate-400">{{ $service->price_label ?: 'Harga' }}</span>
                                {{ $service->formatted_price }}
                            </td>
                            <td class="px-6 py-4">
                                @if ($service->is_featured)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-violet-100 text-violet-700">Unggulan</span>
                                @else
                                    <span class="text-xs text-slate-400">Reguler</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $service->is_available ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }}">
                                    {{ $service->is_available ? 'Tersedia' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('services.show', $service->slug) }}" target="_blank" class="text-xs font-semibold text-slate-500 hover:underline">Lihat ↗</a>
                                <a href="{{ route('admin.services.edit', $service) }}" class="text-xs font-semibold text-violet-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus jasa ini secara permanen?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada jasa yang terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($services->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $services->links() }}
            </div>
        @endif
    </div>
@endsection
