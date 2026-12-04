<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') — {{ $websiteSettings->store_name ?? 'TOKOGENZ' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen flex">
    <!-- Mobile Sidebar Overlay -->
    <div data-admin-sidebar-overlay class="hidden fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-sm lg:hidden"></div>

    <!-- Sidebar -->
    <aside data-admin-sidebar
           class="fixed inset-y-0 left-0 z-50 w-72 bg-[#070B19] text-slate-300 flex flex-col border-r border-white/10 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 shrink-0">
        <div class="h-16 px-6 flex items-center justify-between border-b border-white/10 shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="focus:outline-none">
                <x-brand-logo :dark="true" size="sm" />
            </a>
            <span class="px-2 py-0.5 rounded-md bg-violet-600/20 border border-violet-500/30 text-[10px] font-bold uppercase tracking-wider text-violet-300">
                Admin
            </span>
        </div>

        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-1.5" aria-label="Navigasi Admin">
            @php
                $menu = [
                    ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'badge' => null],
                    ['label' => 'Kelola Kategori', 'route' => 'admin.categories.index', 'active' => request()->routeIs('admin.categories.*'), 'badge' => null],
                    ['label' => 'Kelola Jasa', 'route' => 'admin.services.index', 'active' => request()->routeIs('admin.services.*'), 'badge' => null],
                    ['label' => 'Kelola Barang', 'route' => 'admin.products.index', 'active' => request()->routeIs('admin.products.*'), 'badge' => null],
                    ['label' => 'Produk Unggulan', 'route' => 'admin.featured.index', 'active' => request()->routeIs('admin.featured.*'), 'badge' => null],
                    ['label' => 'Kelola Testimoni', 'route' => 'admin.testimonials.index', 'active' => request()->routeIs('admin.testimonials.*'), 'badge' => null],
                ];
                $settingsMenu = [
                    ['label' => 'Informasi Website', 'route' => 'admin.settings.website', 'active' => request()->routeIs('admin.settings.website')],
                    ['label' => 'Pengaturan Kontak', 'route' => 'admin.settings.contact', 'active' => request()->routeIs('admin.settings.contact')],
                    ['label' => 'Pengaturan Media Sosial', 'route' => 'admin.settings.social', 'active' => request()->routeIs('admin.settings.social')],
                    ['label' => 'Pengaturan Akun', 'route' => 'admin.account.edit', 'active' => request()->routeIs('admin.account.*')],
                ];
            @endphp

            <div class="px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</div>
            @foreach ($menu as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $item['active'] ? 'bg-gradient-to-r from-violet-600 to-blue-600 text-white shadow-lg shadow-violet-600/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach

            <div class="pt-4 px-3 pb-1 text-[11px] font-bold uppercase tracking-wider text-slate-500">Pengaturan</div>
            @foreach ($settingsMenu as $item)
                <a href="{{ route($item['route']) }}"
                   class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium transition-all {{ $item['active'] ? 'bg-gradient-to-r from-violet-600 to-blue-600 text-white shadow-lg shadow-violet-600/20' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="p-4 border-t border-white/10 space-y-2 shrink-0">
            <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-center gap-2 w-full px-4 py-2.5 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-semibold text-slate-200 transition">
                <span>Lihat Website Pengunjung</span>
                <span>↗</span>
            </a>

            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full px-4 py-2.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-xs font-semibold text-rose-300 transition cursor-pointer">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-16 bg-white border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4 sticky top-0 z-30">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" data-admin-sidebar-toggle
                        class="lg:hidden p-2 rounded-xl text-slate-600 hover:bg-slate-100 cursor-pointer"
                        aria-label="Toggle sidebar">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="font-display font-bold text-lg sm:text-xl text-slate-900 truncate">
                    @yield('page_title', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-3">
                <div class="hidden sm:block text-right">
                    <div class="text-sm font-semibold text-slate-900">{{ auth()->user()?->name }}</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()?->email }}</div>
                </div>
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-violet-600 to-blue-600 text-white font-display font-bold text-sm flex items-center justify-center">
                    {{ strtoupper(substr(auth()->user()?->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between gap-3">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm space-y-1">
                    <div class="font-bold">Terjadi kesalahan validasi:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
