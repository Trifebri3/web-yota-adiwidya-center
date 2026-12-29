@php
    $pillars = collect();

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('impact_areas')) {
            $pillars = \App\Models\ImpactArea::where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'asc')->get();
        }
    } catch (\Throwable $e) {
        $pillars = collect();
    }

    if ($pillars->isEmpty()) {
        $pillars = \App\Models\ImpactArea::getDefaultPillars();
    }

    $pillarMetrics = [
        '01' => ['stat' => '1.450+ Pemuda', 'label' => 'Kapasitas STEAM Terlatih', 'sdg' => 'SDG 4'],
        '02' => ['stat' => '64+ Komunitas', 'label' => 'Jejaring Usaha & Desa Binaan', 'sdg' => 'SDG 8'],
        '03' => ['stat' => '1.850 Ha', 'label' => 'Restorasi Habitat & Pohon', 'sdg' => 'SDG 13 & 15'],
        '04' => ['stat' => '34 Riset', 'label' => 'Prototipe Tepat Guna & AI', 'sdg' => 'SDG 9'],
        '05' => ['stat' => '24 Sekolah', 'label' => 'Kesiapsiagaan Bencana', 'sdg' => 'SDG 11'],
        '06' => ['stat' => '142+ Naskah', 'label' => 'Kajian Ilmiah Terpublikasi', 'sdg' => 'SDG 17'],
    ];
@endphp

{{-- ========================================================================= --}}
{{-- 6 PILAR STRATEGIS YOTA (EDITORIAL GRID ALA CERAH + IDENTITAS YOTA)        --}}
{{-- ========================================================================= --}}
<section class="py-20 lg:py-24 bg-transparent font-['Plus_Jakarta_Sans']" id="impact-areas">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    Fokus Strategis YOTA
                </p>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Enam pilar utama penggerak dampak berkelanjutan
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-3 leading-relaxed">
                    Seluruh program, riset terapan, dan pergerakan relawan Yayasan Yota Wujudkan Asa terstruktur dalam enam pilar dampak yang saling terhubung.
                </p>
            </div>

            <a href="{{ route('public.impact-areas.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors group shrink-0">
                <span>Pelajari semua pilar</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Clean 3-Column Editorial Pillar Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-16">
            @foreach($pillars as $pilar)
            @php
                $metric = $pillarMetrics[$pilar->code] ?? null;
            @endphp
            <article class="group bg-white rounded-2xl border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between overflow-hidden">
                {{-- Subtle Top Visual Strip --}}
                <div class="relative h-36 bg-[#0D381E] overflow-hidden">
                    <img src="{{ $pilar->motif_url ?? asset('pilar/pilar6/Blue Mosaic Youth Development Icons.png') }}"
                         alt="{{ $pilar->name }}"
                         loading="lazy"
                         decoding="async"
                         class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/55 via-black/15 to-transparent"></div>
                    <span class="absolute top-3.5 left-3.5 px-2.5 py-1 rounded-md bg-white/95 text-[11px] font-semibold text-[#0D381E] shadow-sm">
                        Pilar {{ $pilar->code }}
                    </span>
                    @if($metric)
                    <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-md bg-[#0D381E]/85 text-[#BEF264] text-[11px] font-semibold backdrop-blur-sm">
                        {{ $metric['sdg'] }}
                    </span>
                    @endif
                </div>

                {{-- Body --}}
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#0D381E] group-hover:text-[#144D29] transition-colors leading-snug mb-2">
                            <a href="{{ route('public.impact-areas.show', $pilar->slug) }}">{{ $pilar->name }}</a>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mb-5">
                            {{ $pilar->description }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        @if($metric)
                        <div class="min-w-0">
                            <span class="block text-sm font-bold text-[#144D29] leading-tight">{{ $metric['stat'] }}</span>
                            <span class="block text-xs text-slate-500 truncate">{{ $metric['label'] }}</span>
                        </div>
                        @else
                        <span class="text-xs text-slate-500 font-medium">{{ count($pilar->example_programs ?? []) }} Inisiatif</span>
                        @endif

                        <a href="{{ route('public.impact-areas.show', $pilar->slug) }}"
                           class="inline-flex items-center gap-1 text-sm font-semibold text-[#144D29] hover:text-[#0D381E] shrink-0 group/link">
                            <span>Detail</span>
                            <svg class="w-4 h-4 group-hover/link:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        {{-- ========================================================================= --}}
        {{-- PETA PERSEBARAN PROGRAM & KEGIATAN (SATELIT REALISTIS)                    --}}
        {{-- ========================================================================= --}}
        @include('public.components.pillar-program-map')

    </div>
</section>
