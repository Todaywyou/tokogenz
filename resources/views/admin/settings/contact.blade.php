@extends('layouts.admin')

@section('title', 'Pengaturan Kontak')
@section('page_title', 'Pengaturan Kontak')

@section('content')
    <div class="max-w-2xl bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.settings.contact.update') }}" method="POST" data-loading-form class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="whatsapp_number" class="block text-sm font-semibold text-slate-800 mb-1.5">Nomor WhatsApp Admin *</label>
                <input id="whatsapp_number" type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $setting->whatsapp_number) }}" required
                       placeholder="6281234567890"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                <p class="mt-1 text-xs text-slate-400">Nomor ini digunakan untuk seluruh tombol "Pesan Sekarang / Hubungi Admin" pada halaman Jasa & Kontak (boleh format 08... atau 628...).</p>
            </div>

            <div>
                <label for="contact_email" class="block text-sm font-semibold text-slate-800 mb-1.5">Email Toko</label>
                <input id="contact_email" type="email" name="contact_email" value="{{ old('contact_email', $setting->contact_email) }}"
                       placeholder="hello@tokogenz.id"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
            </div>

            <div>
                <label for="contact_address" class="block text-sm font-semibold text-slate-800 mb-1.5">Alamat / Lokasi Operasional</label>
                <input id="contact_address" type="text" name="contact_address" value="{{ old('contact_address', $setting->contact_address) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
            </div>

            <div class="pt-2">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Simpan Pengaturan Kontak
                </button>
            </div>
        </form>
    </div>
@endsection
