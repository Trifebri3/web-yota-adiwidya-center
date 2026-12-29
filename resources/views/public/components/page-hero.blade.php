{{-- ========================================================================= --}}
{{-- SHARED EDITORIAL PAGE HERO (SERAGAM DI SEMUA HALAMAN DALAM SIYOTA.OR.ID)  --}}
{{-- ========================================================================= --}}
@props([
    'eyebrow' => 'Yayasan Yota Wujudkan Asa',
    'title' => '',
    'subtitle' => null,
    'breadcrumb' => null,
])

<section class="relative bg-[#0D381E] text-white overflow-hidden font-['Plus_Jakarta_Sans'] border-b-4 border-[#BEF264]">
    {{-- Subtle Animated Topographic Overlay inside Hero --}}
    <svg class="absolute inset-0 w-full h-full opacity-[0.09] pointer-events-none" viewBox="0 0 1440 360" fill="none" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
        <path d="M-80 120 C 260 40, 520 220, 860 130 C 1180 50, 1340 190, 1540 110" stroke="#BEF264" stroke-width="1.5"/>
        <path d="M-80 190 C 280 110, 540 290, 880 200 C 1200 120, 1360 260, 1540 180" stroke="#ffffff" stroke-width="1"/>
        <path d="M-80 260 C 300 180, 560 340, 900 260 C 1220 180, 1380 310, 1540 240" stroke="#BEF264" stroke-width="0.9"/>
    </svg>
    <div class="absolute -right-24 -top-24 w-80 h-80 rounded-full bg-[#BEF264]/10 blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 py-14 sm:py-18 lg:py-20">
        @if($breadcrumb)
            <nav class="flex items-center gap-2 text-xs text-slate-300/80 mb-5" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-[#BEF264] transition-colors">Beranda</a>
                <span>/</span>
                <span class="text-[#BEF264] font-medium">{{ $breadcrumb }}</span>
            </nav>
        @endif

        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-3 mb-4">
                <span class="w-7 h-[2px] bg-[#BEF264] rounded-full"></span>
                <span class="text-xs font-semibold uppercase tracking-[0.18em] text-[#BEF264]">{{ $eyebrow }}</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white leading-[1.14]">
                {{ $title }}
            </h1>

            @if($subtitle)
                <p class="mt-4 text-sm sm:text-base text-slate-200/90 leading-relaxed max-w-2xl">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</section>
