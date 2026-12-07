<div class="relative bg-white/95 border border-emerald-900/20 border-b-2 border-b-emerald-800/70 rounded-xl p-5 sm:px-6 shadow-sm mb-6 overflow-visible">
    {{-- Motif Arabesque Pudar di Sisi Kanan --}}
    <div class="absolute inset-0 rounded-xl overflow-hidden pointer-events-none select-none">
        <svg class="absolute right-0 top-0 h-full w-64 opacity-[0.09]" xmlns="http://www.w3.org/2000/svg"
             style="-webkit-mask-image: linear-gradient(to left, black, transparent); mask-image: linear-gradient(to left, black, transparent);">
            <defs>
                <pattern id="header-arabesque" width="48" height="48" patternUnits="userSpaceOnUse">
                    <path d="M24 0 C30 11 37 18 48 24 C37 30 30 37 24 48 C18 37 11 30 0 24 C11 18 18 11 24 0 Z"
                          fill="none" stroke="#115746" stroke-width="1.2"/>
                    <circle cx="24" cy="24" r="2.5" fill="#115746"/>
                </pattern>
            </defs>
            <rect width="100%" height="100%" fill="url(#header-arabesque)"/>
        </svg>
    </div>

    <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-emerald-900">{{ $title }}</h1>
            @if (!empty($subtitle))
                <p class="text-sm text-stone-500 mt-0.5">{{ $subtitle }}</p>
            @endif
        </div>
        @if (!empty($action))
            <div class="relative z-30 shrink-0">
                {!! $action !!}
            </div>
        @endif
    </div>

    {{-- Ornamen Mahkota / Teratai Islami di Tengah Bawah --}}
    <div class="hidden sm:block absolute left-1/2 -bottom-3 -translate-x-1/2 pointer-events-none select-none z-20">
        <svg width="110" height="24" viewBox="0 0 110 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 18 Q32 18 42 10 Q55 0 68 10 Q78 18 100 18" stroke="#C5B07A" stroke-width="1.2" fill="none"/>
            <path d="M55 2 C59 8 61 13 55 19 C49 13 51 8 55 2 Z" fill="#115746" stroke="#DFCE9F" stroke-width="1"/>
            <path d="M55 19 C60 12 66 9 72 8 C69 14 63 18 55 19 Z" fill="#176B56" stroke="#DFCE9F" stroke-width="0.9"/>
            <path d="M55 19 C50 12 44 9 38 8 C41 14 47 18 55 19 Z" fill="#176B56" stroke="#DFCE9F" stroke-width="0.9"/>
            <path d="M55 19 C63 15 71 14 78 15 C72 19 64 20 55 19 Z" fill="#0E4235" stroke="#C5B07A" stroke-width="0.8"/>
            <path d="M55 19 C47 15 39 14 32 15 C38 19 46 20 55 19 Z" fill="#0E4235" stroke="#C5B07A" stroke-width="0.8"/>
            <circle cx="55" cy="19" r="2.2" fill="#DFCE9F"/>
        </svg>
    </div>
</div>
