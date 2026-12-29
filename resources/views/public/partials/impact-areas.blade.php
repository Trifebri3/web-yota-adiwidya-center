@php
    $dbAreas = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('impact_areas')) {
            $dbAreas = \App\Models\ImpactArea::where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'asc')->get()->keyBy('code');
        }
    } catch (\Throwable $e) {
        $dbAreas = collect();
    }

    // Standar Nomenklatur Resmi 6 Program Areas — Yayasan Yota Wujudkan Asa
    $programAreas = [
        [
            'code' => '01',
            'name' => 'Youth Development',
            'slug' => $dbAreas['01']->slug ?? 'youth-development',
            'summary' => 'Pengembangan kapasitas, kepemimpinan, dan kapabilitas generasi muda melalui pendidikan, pembelajaran digital, STEM, kerelawanan, serta pengembangan inisiatif sosial berkelanjutan.',
            'scopes' => ['Youth Leadership', 'Education & E-Learning', 'Digital Literacy', 'STEM Learning', 'Volunteerism'],
        ],
        [
            'code' => '02',
            'name' => 'Community Empowerment',
            'slug' => $dbAreas['02']->slug ?? 'community-empowerment',
            'summary' => 'Pemberdayaan masyarakat melalui penguatan kapasitas lokal, pendampingan komunitas, transformasi digital, pengembangan pertanian berkelanjutan, serta penguatan ekonomi masyarakat.',
            'scopes' => ['Community Development', 'Digital Transformation', 'Regenerative Agriculture', 'MSME Development'],
        ],
        [
            'code' => '03',
            'name' => 'Environmental Conservation',
            'slug' => $dbAreas['03']->slug ?? 'environmental-conservation',
            'summary' => 'Perlindungan keanekaragaman hayati dan pemulihan ekosistem melalui konservasi, restorasi lingkungan, rehabilitasi lahan, serta pengelolaan sumber daya alam berbasis masyarakat.',
            'scopes' => ['Biodiversity Conservation', 'Ecosystem Restoration', 'Land Rehabilitation', 'Environmental Monitoring'],
        ],
        [
            'code' => '04',
            'name' => 'Innovation & Research',
            'slug' => $dbAreas['04']->slug ?? 'innovation-research',
            'summary' => 'Pengembangan riset terapan dan inovasi teknologi tepat guna untuk menjawab tantangan sosial dan lingkungan melalui STEM, AI, IoT, AIoT, eksperimen, dan pengembangan solusi berbasis kebutuhan masyarakat.',
            'scopes' => ['Applied Research', 'AI & IoT', 'Appropriate Technology', 'Product Development', 'Field Experimentation'],
        ],
        [
            'code' => '05',
            'name' => 'Disaster Resilience',
            'slug' => $dbAreas['05']->slug ?? 'disaster-resilience',
            'summary' => 'Membangun ketangguhan masyarakat dalam menghadapi risiko bencana melalui mitigasi, sistem peringatan dini, edukasi kebencanaan, keselamatan anak dan keluarga, serta kesiapsiagaan dan simulasi kedaruratan.',
            'scopes' => ['Disaster Mitigation', 'Early Warning Systems', 'Child & Family Safety', 'Emergency Preparedness'],
        ],
        [
            'code' => '06',
            'name' => 'Knowledge, Publication & Advocacy',
            'slug' => $dbAreas['06']->slug ?? 'knowledge-publication',
            'summary' => 'Pengembangan dan diseminasi pengetahuan melalui dokumentasi, pengelolaan data, publikasi ilmiah, penelitian, edukasi publik, serta advokasi berbasis bukti untuk mendorong perubahan sosial dan kebijakan.',
            'scopes' => ['Knowledge Management', 'Research Publication', 'Data & Documentation', 'Policy Brief & Advocacy'],
        ],
    ];
@endphp

{{-- ========================================================================= --}}
{{-- WHAT WE DO — SIX PROGRAM AREAS (ENAM BIDANG PROGRAM UTAMA YOTA)           --}}
{{-- ========================================================================= --}}
<section class="{{ !empty($hideHeader) ? 'pt-10 pb-12 md:pt-16 md:pb-20' : 'py-10 md:py-20 lg:py-24' }} bg-transparent font-['Plus_Jakarta_Sans']" id="program-areas">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header (hidden when embedded below dedicated page-hero) --}}
        @if(empty($hideHeader))
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-6 mb-6 md:mb-12">
            <div class="max-w-2xl">
                <p class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-[#144D29] mb-1.5">
                    What We Do · Program Areas
                </p>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Enam bidang utama pelaksanaan misi YOTA
                </h2>
                <p class="text-xs sm:text-sm md:text-base text-slate-600 mt-2 leading-relaxed">
                    We develop people, empower communities, protect ecosystems, and advance practical innovations for a more resilient future.
                </p>
            </div>

            <a href="{{ route('public.impact-areas.index') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors group shrink-0">
                <span>Lihat semua bidang program</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
        @endif

        {{-- Mobile: 2 Kolom Super Ringkas | Tablet: 2 Kolom | Desktop: 3 Kolom --}}
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 md:gap-6">
            @foreach($programAreas as $area)
            <article class="group bg-white/90 backdrop-blur-sm rounded-xl md:rounded-2xl p-3 md:p-7 border border-slate-200/80 hover:border-[#144D29]/50 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between mb-2 md:mb-4">
                        <span class="inline-flex items-center justify-center w-6 h-6 md:w-9 md:h-9 rounded-lg md:rounded-xl bg-[#F2F5F0] text-[#144D29] font-mono text-[10px] md:text-xs font-bold group-hover:bg-[#144D29] group-hover:text-[#BEF264] transition-colors">
                            {{ $area['code'] }}
                        </span>
                        <span class="hidden md:inline text-[11px] font-medium text-slate-400">Program Area</span>
                    </div>

                    <h3 class="text-[13px] sm:text-base md:text-lg font-bold text-[#0D381E] group-hover:text-[#144D29] transition-colors leading-snug mb-1 md:mb-2.5">
                        <a href="{{ route('public.impact-areas.show', $area['slug']) }}">{{ $area['name'] }}</a>
                    </h3>

                    <p class="text-[11px] sm:text-xs md:text-sm text-slate-600 leading-snug md:leading-relaxed line-clamp-2 md:line-clamp-none mb-2.5 md:mb-5">
                        {{ $area['summary'] }}
                    </p>

                    {{-- Cakupan Ringkas (Tampil di Tablet & Desktop) --}}
                    <div class="hidden md:flex flex-wrap gap-1.5 mb-5">
                        @foreach(array_slice($area['scopes'], 0, 3) as $scope)
                            <span class="px-2.5 py-1 rounded-md bg-[#F6F8F5] text-slate-600 text-[11px] font-medium border border-slate-200/60">
                                {{ $scope }}
                            </span>
                        @endforeach
                    </div>
                </div>

                <div class="pt-2 md:pt-4 border-t border-slate-100 flex items-center justify-between">
                    <a href="{{ route('public.impact-areas.show', $area['slug']) }}"
                       class="inline-flex items-center gap-1 text-[11px] md:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] group/link">
                        <span>Explore</span>
                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </article>
            @endforeach
        </div>

    </div>
</section>
