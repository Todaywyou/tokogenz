@props([
    'dark' => true,
    'size' => 'md',
])

@php
    $storeName = $websiteSettings->store_name ?? 'TOKOGENZ';
    $logoUrl = $websiteSettings->logo_url ?? null;
    $textColor = $dark ? 'text-white' : 'text-slate-900';
    $iconBox = $size === 'sm' ? 'h-8 w-8 rounded-lg' : 'h-10 w-10 rounded-xl';
    $textSize = $size === 'sm' ? 'text-lg' : 'text-xl';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 group select-none']) }}>
    @if ($logoUrl)
        <img src="{{ $logoUrl }}" alt="{{ $storeName }}" class="{{ $iconBox }} object-cover border border-white/15 shadow-sm">
    @else
        <span class="{{ $iconBox }} relative inline-flex items-center justify-center bg-gradient-to-br from-violet-600 via-indigo-600 to-blue-600 text-white shadow-lg shadow-violet-600/30 transition-transform duration-300 group-hover:scale-105">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
            </svg>
        </span>
    @endif
    <span class="font-display font-bold tracking-tight {{ $textSize }} {{ $textColor }}">
        {{ strtoupper($storeName) }}<span class="text-transparent bg-clip-text bg-gradient-to-r from-violet-400 to-blue-400">.</span>
    </span>
</span>
