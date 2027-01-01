@extends('public.layouts.app')

@section('title', 'Transparansi Program & Dampak Lapangan — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@php
    $summary = $osTransparency['summary'] ?? [];
    $carbon = $osTransparency['carbonSummary'] ?? ['gross_generated_tonnes' => 0, 'avoided_tonnes' => 0];
    $publicSites = $osTransparency['publicSites'] ?? [];
    $projects = $osTransparency['projects'] ?? [];
@endphp

@include('public.components.page-hero', [
    'eyebrow' => 'Open Accountability · YOTA OS Live Sync',
    'title' => 'Transparansi Program & Dampak Lapangan',
    'subtitle' => 'Data terbuka mengenai progres pelaksanaan program, penerima manfaat, titik lokasi implementasi, serta jejak karbon terverifikasi langsung dari os.siyota.or.id.',
    'breadcrumb' => 'Transparansi & Dampak',
])

{{-- 6 PILAR YOTA: STATISTIK DAMPAK TERPADU (WHITE BACKGROUND, INTERAKTIF & BERANIMASI) --}}
@if(!empty($globalStats) && $globalStats->count() > 0)
@php
    $pillarVisuals = [
        'youth-development' => [
            'bg' => 'bg-emerald-50 text-[#144D29] border-emerald-200',
            'accent' => 'from-emerald-500 to-[#144D29]',
            'highlight' => 'Pendampingan generasi muda melalui pelatihan kepemimpinan, literasi digital, STEM, dan kerelawanan aktif.',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>',
        ],
        'community-empowerment' => [
            'bg' => 'bg-amber-50 text-amber-800 border-amber-200',
            'accent' => 'from-amber-500 to-orange-600',
            'highlight' => 'Pemberdayaan warga desa, pengelolaan fasilitas komunitas, UMKM, serta sinkronisasi penerima manfaat dari YOTA OS.',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>',
        ],
        'environmental-conservation' => [
            'bg' => 'bg-lime-50 text-lime-800 border-lime-200',
            'accent' => 'from-lime-500 to-emerald-700',
            'highlight' => 'Penanaman pohon di kawasan sumber mata air, bibit produktif, dan pengelolaan sampah berkelanjutan di tingkat desa.',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>',
        ],
        'innovation-research' => [
            'bg' => 'bg-sky-50 text-sky-800 border-sky-200',
            'accent' => 'from-sky-500 to-indigo-700',
            'highlight' => 'Pengembangan robotika edukasi, chatbot pembelajaran, boardgame SAVIORA, dan perangkat AIoT Smart Farming.',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
        ],
        'disaster-resilience' => [
            'bg' => 'bg-rose-50 text-rose-800 border-rose-200',
            'accent' => 'from-rose-500 to-orange-600',
            'highlight' => 'Distribusi buku edukasi mitigasi bencana di 60 sekolah serta edukasi kesiapsiagaan langsung kepada lebih dari 200 anak SD.',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>',
        ],
        'knowledge-publication' => [
            'bg' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            'accent' => 'from-indigo-500 to-violet-700',
            'highlight' => 'Penerbitan buku fisik, e-book interaktif, kajian ilmiah, dan penyebarluasan literasi terbuka ke sekolah serta masyarakat.',
            'svg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
        ],
    ];
    $firstPillarKey = $globalStats->keys()->first();
@endphp
<section class="py-14 md:py-20 bg-white border-b border-slate-200/70 font-['Plus_Jakarta_Sans']"
         x-data="{ activePillar: @js($firstPillarKey) }">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10">
            <div>
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E6EFE9] text-[#144D29] text-[11px] font-bold uppercase tracking-widest mb-3">
                    <span class="w-2 h-2 rounded-full bg-[#176C52] animate-ping"></span>
                    Capaian Terverifikasi · 6 Pilar YOTA
                </span>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-[#0D381E] tracking-tight">
                    Rekapitulasi Dampak Lintas Pilar
                </h2>
                <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                    Klik setiap kartu pilar untuk melihat ilustrasi fokus program dan ringkasan capaian nyata di lapangan.
                </p>
            </div>
            <div class="rounded-2xl bg-[#F4F6F4] border border-slate-200/80 px-6 py-4 shrink-0 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#144D29] text-[#BEF264] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-500">Total Penerima Manfaat</p>
                    <p class="text-2xl font-black text-[#0D381E] mt-0.5">{{ number_format($totalBeneficiaries ?? 0, 0, ',', '.') }}+</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($globalStats as $key => $stat)
                @php
                    $vis = $pillarVisuals[$key] ?? $pillarVisuals['community-empowerment'];
                    $targetVal = (int) round((float) $stat['value']);
                @endphp
                <div
                    role="button"
                    tabindex="0"
                    @click="activePillar = '{{ $key }}'"
                    @keydown.enter="activePillar = '{{ $key }}'"
                    x-data="{ displayVal: 0, target: {{ $targetVal }} }"
                    x-init="
                        const steps = 28;
                        let step = 0;
                        const timer = setInterval(() => {
                            step++;
                            displayVal = Math.round((target * step) / steps);
                            if (step >= steps) { displayVal = target; clearInterval(timer); }
                        }, 24);
                    "
                    :class="activePillar === '{{ $key }}' ? 'border-[#144D29] ring-2 ring-[#BEF264] shadow-xl -translate-y-1' : 'border-slate-200/80 hover:border-[#144D29]/50 hover:-translate-y-0.5 hover:shadow-md'"
                    class="cursor-pointer rounded-3xl bg-white border p-6 flex flex-col justify-between gap-4 transition-all duration-300 relative overflow-hidden group"
                >
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-12 h-12 rounded-2xl border flex items-center justify-center shrink-0 transition-transform duration-300 group-hover:scale-110 {{ $vis['bg'] }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $vis['svg'] !!}</svg>
                        </div>
                        <span class="text-3xl font-black text-[#0D381E] tracking-tight tabular-nums">
                            <span x-text="new Intl.NumberFormat('id-ID').format(displayVal)">{{ number_format($targetVal, 0, ',', '.') }}</span><span class="text-[#176C52] ml-0.5">{{ $stat['symbol'] }}</span>
                        </span>
                    </div>

                    <div>
                        <h3 class="text-base font-extrabold text-[#0D381E] group-hover:text-[#176C52] transition">
                            {{ $stat['label_'.app()->getLocale()] ?? $stat['label_id'] }}
                        </h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            {{ $stat['sub_id'] ?: 'Verified Metric' }}
                        </p>
                    </div>

                    {{-- Detail interaktif saat kartu dipilih --}}
                    <div x-show="activePillar === '{{ $key }}'" x-transition class="pt-3 border-t border-slate-100 text-xs text-[#144D29] bg-[#F4F6F4] -mx-6 -mb-6 px-6 py-4 mt-1">
                        <p class="font-semibold leading-relaxed">{{ $stat['detail_id'] ?? $vis['highlight'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Executive KPI Strip (Gaya CERAH: Tenang, Hairline, Terukur) --}}
<section class="bg-white/80 backdrop-blur-sm border-b border-slate-200/70 py-12 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:divide-x lg:divide-slate-200">
            <div class="lg:pr-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proyek &amp; Program Publik</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-2">
                    {{ $summary['projects_count'] ?? 0 }} <span class="text-base font-medium text-slate-500">/ {{ $summary['programs_count'] ?? 0 }}</span>
                </p>
                <p class="text-xs text-[#144D29] mt-1">Rata-rata progres {{ $summary['avg_progress_percent'] ?? 0 }}%</p>
            </div>
            <div class="lg:px-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Target Penerima Manfaat</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-2">
                    {{ number_format($summary['total_beneficiaries_target'] ?? 0) }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Jiwa di {{ $summary['public_sites_count'] ?? count($publicSites) }} lokasi publik</p>
            </div>
            <div class="lg:px-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jejak Karbon Bruto</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-2">
                    {{ $carbon['gross_generated_tonnes'] ?? 0 }} <span class="text-sm font-medium text-slate-500">t CO₂e</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">Tercatat terverifikasi YOTA OS</p>
            </div>
            <div class="lg:pl-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Emisi Terhindar</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#144D29] mt-2">
                    {{ $carbon['avoided_tonnes'] ?? 0 }} <span class="text-sm font-medium text-slate-500">t CO₂e</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">Dilaporkan terpisah &amp; transparan</p>
            </div>
        </div>
    </div>
</section>

{{-- Live Sync Proyek & Program dari YOTA OS --}}
@if(!empty($projects))
    @include('public.components.yota-os-transparency-sync', ['osTransparency' => $osTransparency])
@else
    <section class="py-16 bg-transparent font-['Plus_Jakarta_Sans']">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 p-10">
                <img src="{{ asset('noimage.svg') }}" alt="Sinkronisasi YOTA OS" class="w-32 h-32 mx-auto object-contain mb-4">
                <h2 class="text-xl font-bold text-[#0D381E]">Data proyek sedang disinkronkan dari YOTA OS</h2>
                <p class="text-sm text-slate-600 mt-2">
                    Proyek publik yang sudah dipublikasikan di <span class="font-semibold text-[#144D29]">os.siyota.or.id</span> akan tampil secara otomatis di halaman ini.
                </p>
            </div>
        </div>
    </section>
@endif

{{-- Lokasi Implementasi Publik --}}
@if(!empty($publicSites))
<section class="py-16 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                Verified Field Locations
            </p>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight">
                Lokasi implementasi publik terverifikasi
            </h2>
            <p class="text-sm text-slate-600 mt-2">
                Titik lokasi kegiatan yang telah memperoleh persetujuan publikasi privasi dari tim lapangan YOTA OS.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($publicSites as $site)
                <article class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-md transition-all p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-mono font-semibold text-[#144D29]">{{ $site['project_code'] }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F2F5F0] text-[#144D29] text-[11px] font-semibold">
                                {{ $site['status'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-[#0D381E] leading-snug mb-1.5">{{ $site['name'] }}</h3>
                        <p class="text-xs text-slate-500 mb-4">{{ $site['address'] }}</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 space-y-1 text-xs">
                        <p class="text-slate-700"><span class="text-slate-500">Program:</span> <strong>{{ $site['program_name'] ?? '-' }}</strong></p>
                        <p class="font-semibold text-[#144D29]">
                            Penerima Manfaat: {{ $site['actual_beneficiaries'] }} / {{ $site['beneficiary_target'] }} jiwa
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Peta Satelit Program & Kegiatan --}}
<section class="py-12 lg:py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @include('public.components.pillar-program-map')
    </div>
</section>

{{-- KONTRIBUSI TERHADAP UN SUSTAINABLE DEVELOPMENT GOALS (SDGs) --}}
@php
    $activeSdg = (int) request()->query('sdg', 0);
    $sdgAlignments = [
        [
            'num' => 4,
            'name' => 'Quality Education',
            'name_id' => 'Pendidikan Berkualitas',
            'pillar' => '01 · Youth Development & 06 · Knowledge & Advocacy',
            'desc' => 'Meningkatkan literasi anak & pemuda melalui buku edukatif, boardgame SAVIORA, pelatihan STEM, dan kelas gratis di YOTA EDU.',
            'programs' => 'YOTA EDU, Buku Generasi Resilience, Literasi Sekolah',
        ],
        [
            'num' => 9,
            'name' => 'Industry, Innovation & Infrastructure',
            'name_id' => 'Inovasi & Teknologi Tepat Guna',
            'pillar' => '04 · Innovation & Research',
            'desc' => 'Mengembangkan riset terapan dan teknologi tepat guna berbasis AIoT, robotika edukatif, serta perangkat pemantau lingkungan.',
            'programs' => 'Smart Farming AIoT, Robotika Edukasi, Riset Terapan',
        ],
        [
            'num' => 11,
            'name' => 'Sustainable Cities & Communities',
            'name_id' => 'Komunitas & Desa Tangguh',
            'pillar' => '05 · Disaster Resilience & 02 · Community Empowerment',
            'desc' => 'Membangun kesiapsiagaan bencana ramah anak & keluarga, fasilitas pengelolaan sampah tingkat desa, serta ketangguhan komunitas lokal.',
            'programs' => 'YOTA Siaga Bencana Anak, Pengabdian & Fasilitas Desa',
        ],
        [
            'num' => 13,
            'name' => 'Climate Action',
            'name_id' => 'Penanganan Perubahan Iklim',
            'pillar' => '03 · Environmental Conservation',
            'desc' => 'Aksi nyata mitigasi perubahan iklim melalui penghijauan kawasan sumber mata air, edukasi ekologi, dan pemantauan jejak karbon.',
            'programs' => 'Konservasi Mata Air, Green Action Quest, Pemantauan Iklim',
        ],
        [
            'num' => 15,
            'name' => 'Life on Land',
            'name_id' => 'Ekosistem Daratan',
            'pillar' => '03 · Environmental Conservation',
            'desc' => 'Pemulihan keanekaragaman hayati, rehabilitasi lahan kritis, dan penguatan ekonomi hijau berbasis pertanian regeneratif.',
            'programs' => 'Penanaman Pohon Berkelanjutan, Pertanian Regeneratif',
        ],
        [
            'num' => 17,
            'name' => 'Partnerships for the Goals',
            'name_id' => 'Kemitraan untuk Tujuan',
            'pillar' => '02 · Community Empowerment & 06 · Knowledge & Advocacy',
            'desc' => 'Menghubungkan relawan muda, sekolah, komunitas desa, akademisi, dan mitra strategis melalui ekosistem terbuka SIYOTA.',
            'programs' => 'YOTA HUB, Kolaborasi Mitra & Advokasi Kebijakan',
        ],
    ];
@endphp
<section id="sdgs" class="py-14 md:py-20 bg-white/80 backdrop-blur-sm border-b border-slate-200/70 scroll-mt-24 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#144D29] mb-2">Global Framework Alignment</p>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-black text-[#0D381E] tracking-tight">
                    Kontribusi terhadap UN SDGs
                </h2>
                <p class="text-sm text-slate-600 mt-2 max-w-2xl">
                    Setiap program dalam 6 Pilar YOTA dipetakan langsung ke Tujuan Pembangunan Berkelanjutan (UN SDGs) untuk memastikan dampak sosial dan ekologis yang terukur.
                </p>
            </div>
            <a href="{{ route('public.impact-areas.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#144D29] text-[#BEF264] text-xs font-bold hover:bg-[#0D381E] transition self-start">
                Lihat 6 Pilar Program ↗
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($sdgAlignments as $sdg)
                <article class="rounded-2xl bg-white border p-6 transition-all duration-200 shadow-xs hover:shadow-lg {{ $activeSdg === $sdg['num'] ? 'border-[#144D29] ring-2 ring-[#BEF264] shadow-md' : 'border-slate-200/80' }}">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <img src="{{ asset('image/sdgs/sdg-' . $sdg['num'] . '.png') }}"
                             alt="SDG {{ $sdg['num'] }} - {{ $sdg['name'] }}"
                             class="w-16 h-16 rounded-2xl object-cover shadow-sm shrink-0" loading="lazy" />
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-600 bg-slate-100 px-3 py-1 rounded-full text-right">
                            {{ $sdg['pillar'] }}
                        </span>
                    </div>
                    <h3 class="text-base font-black text-[#0D381E] leading-snug">{{ $sdg['name'] }}</h3>
                    <p class="text-xs font-bold text-[#144D29] mt-0.5 mb-2.5">{{ $sdg['name_id'] }}</p>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $sdg['desc'] }}</p>
                    <div class="pt-3 border-t border-slate-100 text-[11px] font-semibold text-[#0D381E]">
                        Fokus Aksi: <span class="text-slate-500 font-medium">{{ $sdg['programs'] }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- LAPORAN DAMPAK TERVERIFIKASI --}}
@if(!empty($impactReports) && $impactReports->count() > 0)
<section class="py-14 md:py-20 bg-[#F4F6F4] font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="mb-8">
            <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-[#144D29] mb-1.5">Repositori Laporan</p>
            <h2 class="text-2xl sm:text-3xl font-black text-[#0D381E] tracking-tight">Laporan Dampak Terverifikasi</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($impactReports as $rep)
                <a href="{{ route('public.impact.show', $rep->slug) }}" class="group rounded-2xl bg-white border border-slate-200/80 p-6 hover:border-[#144D29] hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#E6EFE9] text-[#144D29] text-[10px] font-bold uppercase tracking-wider mb-3">
                            {{ $rep->category }}
                        </span>
                        <h3 class="text-base font-bold text-[#0D381E] group-hover:text-[#176C52] transition leading-snug">
                            {{ is_array($rep->title) ? ($rep->title[app()->getLocale()] ?? $rep->title['id'] ?? reset($rep->title)) : $rep->title }}
                        </h3>
                        <p class="text-xs text-slate-600 mt-2 line-clamp-3">
                            {{ is_array($rep->description) ? ($rep->description[app()->getLocale()] ?? $rep->description['id'] ?? '') : $rep->description }}
                        </p>
                    </div>
                    <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-bold text-[#144D29]">
                        <span>{{ optional($rep->published_at)->format('d M Y') ?? '-' }}</span>
                        <span>Baca Detail →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
