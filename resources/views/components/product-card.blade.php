@props(['product', 'isNew' => false])

<article class="group bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-sm card-hover flex flex-col">
    <a href="{{ route('products.show', $product->slug) }}" class="relative block aspect-[4/3] bg-slate-900 overflow-hidden">
        @if ($product->primary_image_url)
            <img src="{{ $product->primary_image_url }}" alt="{{ $product->name }}"
                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-[#070B19] via-[#0F172A] to-blue-950 text-white p-6">
                <span class="font-display font-bold text-lg text-center">{{ $product->name }}</span>
            </div>
        @endif

        <div class="absolute top-3 left-3 flex flex-wrap gap-1.5">
            @if ($product->is_featured)
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-gradient-to-r from-violet-600 to-blue-600 text-white shadow">
                    Unggulan
                </span>
            @elseif ($isNew || $product->created_at?->gt(now()->subDays(14)))
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-blue-600 text-white shadow">
                    Terbaru
                </span>
            @endif
        </div>

        <div class="absolute top-3 right-3">
            @if ($product->canBePurchased())
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/90 text-white shadow">
                    Tersedia
                </span>
            @else
                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-800/90 text-slate-200 shadow">
                    Belum Tersedia
                </span>
            @endif
        </div>
    </a>

    <div class="p-5 flex-1 flex flex-col">
        @if ($product->category)
            <span class="text-[11px] font-semibold uppercase tracking-wider text-violet-600">
                {{ $product->category->name }}
            </span>
        @endif

        <a href="{{ route('products.show', $product->slug) }}" class="mt-1 block">
            <h3 class="font-display font-bold text-base sm:text-lg text-slate-900 group-hover:text-violet-700 transition-colors line-clamp-2">
                {{ $product->name }}
            </h3>
        </a>

        @if ($product->short_description)
            <p class="mt-1.5 text-sm text-slate-600 line-clamp-2 flex-1">
                {{ $product->short_description }}
            </p>
        @endif

        <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
            <span class="font-display font-bold text-lg text-slate-900">
                {{ $product->formatted_price }}
            </span>

            <a href="{{ route('products.show', $product->slug) }}"
               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 group-hover:bg-gradient-to-r group-hover:from-violet-600 group-hover:to-blue-600 text-slate-900 group-hover:text-white text-xs font-semibold transition-all">
                <span>Lihat Produk</span>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</article>
