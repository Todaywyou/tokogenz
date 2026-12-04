@props(['service'])

<article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm card-hover flex flex-col">
    <a href="{{ route('services.show', $service->slug) }}" class="relative block aspect-[16/10] bg-slate-900 overflow-hidden">
        @if ($service->thumbnail_url)
            <img src="{{ $service->thumbnail_url }}" alt="{{ $service->name }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#070B19] via-[#0F172A] to-violet-950 text-white p-6">
                <span class="font-display font-bold text-lg text-center">{{ $service->name }}</span>
            </div>
        @endif

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if ($service->category)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-950/75 text-white backdrop-blur-md border border-white/15">
                    {{ $service->category->name }}
                </span>
            @endif
            @if ($service->is_featured)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-violet-600 text-white shadow">
                    Unggulan
                </span>
            @endif
        </div>

        <div class="absolute top-3 right-3">
            @if ($service->is_available)
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/90 text-white shadow">
                    <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                    Tersedia
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-rose-600/90 text-white shadow">
                    Tidak Tersedia
                </span>
            @endif
        </div>
    </a>

    <div class="p-5 flex-1 flex flex-col">
        <a href="{{ route('services.show', $service->slug) }}" class="block">
            <h3 class="font-display font-bold text-lg text-slate-900 group-hover:text-violet-700 transition-colors line-clamp-2">
                {{ $service->name }}
            </h3>
        </a>

        <p class="mt-2 text-sm text-slate-600 line-clamp-2 flex-1">
            {{ $service->short_description }}
        </p>

        <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <div>
                <span class="block text-[11px] uppercase tracking-wider font-semibold text-slate-400">
                    {{ $service->price_label ?: 'Harga' }}
                </span>
                <span class="font-display font-bold text-lg text-slate-900">
                    {{ $service->formatted_price }}
                </span>
            </div>

            <a href="{{ route('services.show', $service->slug) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-slate-900 hover:bg-violet-600 text-white text-xs font-semibold transition-colors">
                <span>Detail</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</article>
