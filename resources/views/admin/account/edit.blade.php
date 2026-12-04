@extends('layouts.admin')

@section('title', 'Pengaturan Akun')
@section('page_title', 'Pengaturan Akun Admin')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 max-w-5xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
            <div>
                <h2 class="font-display font-bold text-lg text-slate-900">Profil Admin</h2>
                <p class="text-xs text-slate-500">Perbarui nama dan alamat email login dashboard.</p>
            </div>

            <form action="{{ route('admin.account.profile') }}" method="POST" data-loading-form class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800 mb-1.5">Nama Lengkap *</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-800 mb-1.5">Email Login *</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-xl bg-slate-900 hover:bg-violet-600 text-white text-sm font-semibold transition cursor-pointer">
                    Simpan Profil
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
            <div>
                <h2 class="font-display font-bold text-lg text-slate-900">Ubah Password</h2>
                <p class="text-xs text-slate-500">Gunakan minimal 8 karakter yang kuat untuk keamanan akun.</p>
            </div>

            <form action="{{ route('admin.account.password') }}" method="POST" data-loading-form class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-semibold text-slate-800 mb-1.5">Password Saat Ini *</label>
                    <input id="current_password" type="password" name="current_password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800 mb-1.5">Password Baru *</label>
                    <input id="password" type="password" name="password" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-800 mb-1.5">Konfirmasi Password Baru *</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-violet-600/30">
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold cursor-pointer">
                    Perbarui Password
                </button>
            </form>
        </div>
    </div>
@endsection
