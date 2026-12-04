@extends('layouts.admin')

@section('title', 'Kelola Testimoni')
@section('page_title', 'Kelola Testimoni')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.testimonials.create') }}"
           class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold shadow-sm hover:opacity-95 transition">
            + Tambah Testimoni
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-6 py-3.5">Pelanggan</th>
                        <th class="px-6 py-3.5">Layanan / Produk</th>
                        <th class="px-6 py-3.5">Rating</th>
                        <th class="px-6 py-3.5">Isi Testimoni</th>
                        <th class="px-6 py-3.5">Status</th>
                        <th class="px-6 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($testimonials as $item)
                        <tr class="hover:bg-slate-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-900">{{ $item->customer_name }}</div>
                                <div class="text-xs text-slate-400">{{ $item->customer_role ?: 'Pelanggan' }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-600">{{ $item->service_or_product ?: '-' }}</td>
                            <td class="px-6 py-4 text-amber-500 font-bold">{{ $item->rating }} / 5 ★</td>
                            <td class="px-6 py-4 text-slate-600 max-w-sm truncate">{{ $item->content }}</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-700' }}">
                                    {{ $item->is_active ? 'Tampil' : 'Disembunyikan' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.testimonials.edit', $item) }}" class="text-xs font-semibold text-violet-600 hover:underline">Edit</a>
                                <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus testimoni ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs font-semibold text-rose-600 hover:underline cursor-pointer">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-500">Belum ada testimoni.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($testimonials->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $testimonials->links() }}
            </div>
        @endif
    </div>
@endsection
