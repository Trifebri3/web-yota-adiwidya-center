@php
    $solutionCategories = [
        [
            'tag' => 'Digital Platforms',
            'title' => 'Ekosistem Platform Digital YOTA',
            'desc' => 'Platform pembelajaran (YOTA EDU), manajemen proyek sosial (YOTA OS), portal komunitas (YOTA Hub), serta sistem digitalisasi organisasi.',
            'items' => ['YOTA Learning Platform', 'YOTA Core & SSO', 'YOTA OS', 'Digitalisasi Organisasi'],
            'url' => 'https://edu.siyota.or.id',
            'external' => true,
            'cta' => 'Buka YOTA EDU',
        ],
        [
            'tag' => 'Technology & Innovation',
            'title' => 'Teknologi Tepat Guna & AIoT',
            'desc' => 'Perangkat keras dan sistem monitoring cerdas berbasis IoT/AIoT untuk pertanian regeneratif, pemantauan lingkungan, dan konservasi.',
            'items' => ['AGRONEX REGEN', 'SoilSense & WaterSense', 'EnviroSense', 'BioTag'],
            'url' => route('public.products.index'),
            'external' => false,
            'cta' => 'Lihat Katalog Teknologi',
        ],
        [
            'tag' => 'Digital & Community Services',
            'title' => 'Layanan Digitalisasi & Pendampingan',
            'desc' => 'Pengembangan website, digitalisasi komunitas, pendampingan adopsi teknologi desa, serta implementasi sistem informasi lembaga.',
            'items' => ['Digitalisasi Komunitas', 'Pengembangan Website', 'Pendampingan Teknologi', 'Sistem Informasi'],
            'url' => route('public.tentangkami.kontak', ['kemitraan' => 'layanan']),
            'external' => false,
            'cta' => 'Konsultasi Layanan',
        ],
        [
            'tag' => 'Educational Products',
            'title' => 'Media & Perangkat Edukasi',
            'desc' => 'Modul pembelajaran terstruktur, board game edukasi kebencanaan, chatbot interaktif, dan perangkat simulasi kesiapsiagaan.',
            'items' => ['Modul Pembelajaran', 'Board Game Edukasi', 'Chatbot Edukasi', 'Perangkat Simulasi'],
            'url' => route('public.products.index'),
            'external' => false,
            'cta' => 'Jelajahi Produk',
        ],
    ];
@endphp

{{-- ========================================================================= --}}
{{-- OUR PRODUCTS & SOLUTIONS (TERPISAH DARI PROGRAM & PROYEK)                 --}}
{{-- ========================================================================= --}}
<section class="{{ !empty($hideHeader) ? 'py-10 md:py-16' : 'py-10 md:py-20 lg:py-24' }} bg-[#EFF4EE]/75 backdrop-blur-sm border-y border-slate-200/60 font-['Plus_Jakarta_Sans']" id="products-solutions">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        @if(empty($hideHeader))
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-6 mb-6 md:mb-12">
            <div class="max-w-2xl">
                <p class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-[#144D29] mb-1.5">
                    Our Products &amp; Solutions
                </p>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Solusi, platform, dan teknologi yang dikembangkan YOTA
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-600 mt-2 leading-relaxed">
                    Katalog produk, platform digital, dan layanan yang mendukung berbagai bidang program sekaligus.
                </p>
            </div>

            <a href="{{ route('public.products.index') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors group shrink-0">
                <span>Katalog lengkap produk</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        @endif

        {{-- 4 Solution Pillars Grid (Compact di HP, 2 Kolom di Tablet/Desktop) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3.5 md:gap-6">
            @foreach($solutionCategories as $sol)
            <article class="group bg-white/95 rounded-2xl p-4 md:p-7 border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                <div>
                    <span class="inline-block px-2.5 py-0.5 md:px-3 md:py-1 rounded-full bg-[#F2F5F0] text-[#144D29] text-[10px] md:text-[11px] font-semibold mb-2.5 md:mb-4">
                        {{ $sol['tag'] }}
                    </span>
                    <h3 class="text-base md:text-xl font-bold text-[#0D381E] leading-snug mb-1.5 md:mb-2.5 group-hover:text-[#144D29] transition-colors">
                        {{ $sol['title'] }}
                    </h3>
                    <p class="text-xs md:text-sm text-slate-600 leading-relaxed line-clamp-2 md:line-clamp-none mb-3 md:mb-5">
                        {{ $sol['desc'] }}
                    </p>
                    <div class="flex flex-wrap gap-1.5 md:gap-2 mb-3 md:mb-6">
                        @foreach($sol['items'] as $item)
                            <span class="px-2 py-0.5 md:px-2.5 md:py-1 rounded-lg bg-slate-50 border border-slate-200/70 text-[10px] md:text-xs font-medium text-slate-700">
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="pt-2.5 md:pt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ $sol['url'] }}"
                       @if($sol['external']) target="_blank" rel="noopener noreferrer" @endif
                       class="inline-flex items-center gap-1.5 text-xs md:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] group/link">
                        <span>{{ $sol['cta'] }}</span>
                        <span>{{ $sol['external'] ? '↗' : '→' }}</span>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

    </div>
</section>
