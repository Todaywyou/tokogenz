<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Admin — {{ $websiteSettings->store_name ?? 'TOKOGENZ' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#070B19] text-white grid-bg-dark flex items-center justify-center p-4 relative overflow-hidden">
    <div class="absolute -top-28 -left-28 w-96 h-96 bg-violet-600/25 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-28 -right-28 w-96 h-96 bg-blue-600/20 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative w-full max-w-md space-y-6">
        <div class="text-center space-y-3">
            <a href="{{ route('home') }}" class="inline-flex justify-center">
                <x-brand-logo :dark="true" />
            </a>
            <h1 class="font-display font-bold text-2xl sm:text-3xl">Admin Control Panel</h1>
            <p class="text-sm text-slate-400">Masuk untuk mengelola jasa, barang Shopee, testimoni, dan pengaturan TokoGenZ.</p>
        </div>

        <div class="rounded-3xl bg-white/[0.04] border border-white/15 backdrop-blur-xl p-6 sm:p-8 shadow-2xl space-y-5">
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-rose-500/15 border border-rose-500/30 text-rose-300 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST" data-loading-form class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Email Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="admin@tokogenz.id"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl bg-white/5 border border-white/15 text-white placeholder-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 focus:border-transparent">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-white/20 bg-white/5 text-violet-600 focus:ring-violet-500">
                    <span>Ingat sesi login saya</span>
                </label>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-500 hover:to-blue-500 text-white font-bold text-sm shadow-xl shadow-violet-600/25 transition cursor-pointer">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <div class="text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-400 hover:text-white transition">
                ← Kembali ke Halaman Pengunjung
            </a>
        </div>
    </div>
</body>
</html>
