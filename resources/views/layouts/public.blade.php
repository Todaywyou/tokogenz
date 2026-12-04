<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($websiteSettings->store_name ?? 'TOKOGENZ') . ' — Your Digital Needs, One Place')</title>
    <meta name="description" content="@yield('meta_description', $websiteSettings->description ?? 'Platform katalog jasa digital & barang pilihan modern.')">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800|space-grotesk:500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 selection:bg-violet-600 selection:text-white">
    <!-- Navbar -->
    <header class="sticky top-0 z-40 glass-nav border-b border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-18 gap-4">
                <a href="{{ route('home') }}" class="shrink-0 focus:outline-none">
                    <x-brand-logo :dark="true" />
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-1 lg:gap-2" aria-label="Navigasi utama">
                    @php
                        $navItems = [
                            ['label' => 'Beranda', 'route' => 'home', 'active' => request()->routeIs('home')],
                            ['label' => 'Jasa', 'route' => 'services.index', 'active' => request()->routeIs('services.*')],
                            ['label' => 'Barang', 'route' => 'products.index', 'active' => request()->routeIs('products.*')],
                            ['label' => 'Tentang Kami', 'route' => 'about', 'active' => request()->routeIs('about')],
                            ['label' => 'Kontak', 'route' => 'contact', 'active' => request()->routeIs('contact')],
                        ];
                    @endphp
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3.5 py-2 rounded-xl text-sm font-medium transition-all duration-200 {{ $item['active'] ? 'bg-white/10 text-white shadow-inner shadow-white/5' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <!-- Search + Actions -->
                <div class="flex items-center gap-2.5">
                    <button type="button" data-search-open
                            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-slate-200 text-sm font-medium transition cursor-pointer"
                            aria-label="Cari jasa atau barang">
                        <svg class="w-4 h-4 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span class="hidden sm:inline">Cari...</span>
                        <kbd class="hidden lg:inline-block px-1.5 py-0.5 text-[10px] font-semibold text-slate-400 bg-white/5 rounded border border-white/10">Ctrl+K</kbd>
                    </button>

                    @if ($websiteSettings->whatsappUrl())
                        <a href="{{ $websiteSettings->whatsappUrl('Halo Admin ' . $websiteSettings->store_name . ', saya ingin konsultasi layanan/produk.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="hidden sm:inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 hover:from-violet-500 hover:to-blue-500 text-white text-sm font-semibold shadow-lg shadow-violet-600/25 transition">
                            <span>Chat Admin</span>
                        </a>
                    @endif

                    <button type="button" data-mobile-menu-toggle aria-expanded="false" aria-label="Buka menu"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/10 transition cursor-pointer">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div data-mobile-menu class="hidden md:hidden pb-4 pt-2 border-t border-white/10 space-y-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ $item['active'] ? 'bg-violet-600/20 text-white border border-violet-500/30' : 'text-slate-300 hover:text-white hover:bg-white/5' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                @if ($websiteSettings->whatsappUrl())
                    <a href="{{ $websiteSettings->whatsappUrl('Halo Admin ' . $websiteSettings->store_name . ', saya ingin bertanya.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="mt-2 block text-center px-4 py-2.5 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold">
                        Chat Admin via WhatsApp
                    </a>
                @endif
            </div>
        </div>
    </header>

    <!-- Search Modal -->
    <div data-search-modal class="hidden fixed inset-0 z-50 flex items-start justify-center pt-20 px-4 bg-slate-950/75 backdrop-blur-sm">
        <div data-search-close class="fixed inset-0"></div>
        <div class="relative w-full max-w-2xl rounded-2xl bg-[#0B1120] border border-white/15 shadow-2xl overflow-hidden">
            <form action="{{ route('search') }}" method="GET" class="p-4 sm:p-5">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-violet-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="q" data-search-input value="{{ request('q') }}"
                           placeholder="Cari Jasa SEB, Jasa Desain, Laporan, Keyboard, Deskmat..."
                           class="w-full bg-transparent text-white placeholder-slate-400 text-base focus:outline-none">
                    <button type="submit" class="px-4 py-2 rounded-xl bg-gradient-to-r from-violet-600 to-blue-600 text-white text-sm font-semibold shrink-0 cursor-pointer">
                        Cari
                    </button>
                    <button type="button" data-search-close class="p-2 rounded-xl text-slate-400 hover:text-white hover:bg-white/10 cursor-pointer" aria-label="Tutup">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="mt-4 pt-3 border-t border-white/10 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                    <span>Populer:</span>
                    <a href="{{ route('services.category', 'jasa-seb') }}" class="px-2.5 py-1 rounded-full bg-white/5 hover:bg-violet-600/30 text-slate-200 transition">Jasa SEB</a>
                    <a href="{{ route('services.category', 'jasa-desain') }}" class="px-2.5 py-1 rounded-full bg-white/5 hover:bg-violet-600/30 text-slate-200 transition">Jasa Desain</a>
                    <a href="{{ route('services.category', 'jasa-laporan') }}" class="px-2.5 py-1 rounded-full bg-white/5 hover:bg-violet-600/30 text-slate-200 transition">Jasa Laporan</a>
                    <a href="{{ route('products.index', ['sort' => 'termurah']) }}" class="px-2.5 py-1 rounded-full bg-white/5 hover:bg-blue-600/30 text-slate-200 transition">Barang Termurah</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-[#070B19] text-slate-300 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">
                <div class="lg:col-span-2 space-y-4">
                    <a href="{{ route('home') }}" class="inline-block">
                        <x-brand-logo :dark="true" />
                    </a>
                    <p class="text-sm text-slate-400 max-w-md leading-relaxed">
                        {{ $websiteSettings->footer_text ?: $websiteSettings->description }}
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @if ($websiteSettings->instagram_url)
                            <a href="{{ $websiteSettings->instagram_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-violet-600/20 border border-white/10 text-xs font-semibold text-white transition">
                                <span>Instagram</span>
                            </a>
                        @endif
                        @if ($websiteSettings->tiktok_url)
                            <a href="{{ $websiteSettings->tiktok_url }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white/5 hover:bg-blue-600/20 border border-white/10 text-xs font-semibold text-white transition">
                                <span>TikTok</span>
                            </a>
                        @endif
                        @if ($websiteSettings->whatsappUrl())
                            <a href="{{ $websiteSettings->whatsappUrl('Halo Admin ' . $websiteSettings->store_name) }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 border border-emerald-500/30 text-xs font-semibold text-emerald-300 transition">
                                <span>WhatsApp</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Navigasi</h3>
                    <ul class="space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-slate-400 hover:text-white transition">Katalog Jasa</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-slate-400 hover:text-white transition">Katalog Barang</a></li>
                        <li><a href="{{ route('about') }}" class="text-slate-400 hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="text-slate-400 hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Informasi Toko</h3>
                    <ul class="space-y-2.5 text-sm text-slate-400">
                        @if ($websiteSettings->contact_email)
                            <li>Email: <a href="mailto:{{ $websiteSettings->contact_email }}" class="text-slate-200 hover:text-violet-400 transition">{{ $websiteSettings->contact_email }}</a></li>
                        @endif
                        @if ($websiteSettings->whatsapp_number)
                            <li>WhatsApp: <span class="text-slate-200">{{ $websiteSettings->whatsapp_number }}</span></li>
                        @endif
                        @if ($websiteSettings->contact_address)
                            <li>Lokasi: <span class="text-slate-200">{{ $websiteSettings->contact_address }}</span></li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="mt-12 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} {{ $websiteSettings->store_name }}. All rights reserved.</p>
                <p>Built with modern digital commerce standards.</p>
            </div>
        </div>
    </footer>
</body>
</html>
