@extends('public.layouts.app')

@php
    $locale = app()->getLocale();
    $pillarCode = str_pad((string) ($impactArea->code ?? '01'), 2, '0', STR_PAD_LEFT);
    $pillarSlug = $impactArea->slug ?? 'youth-development';

    $officialAreaMeta = [
        '01' => [
            'name' => 'Youth Development',
            'summary' => 'Pengembangan kapasitas, kepemimpinan, dan kapabilitas generasi muda melalui pendidikan, pembelajaran digital, STEM, kerelawanan, serta pengembangan inisiatif sosial berkelanjutan.',
            'scopes' => ['Youth Leadership', 'Education & E-Learning', 'Digital Literacy', 'STEM Learning', 'Volunteerism', 'Social Initiatives'],
        ],
        '02' => [
            'name' => 'Community Empowerment',
            'summary' => 'Pemberdayaan masyarakat melalui penguatan kapasitas lokal, pendampingan komunitas, transformasi digital, pengembangan pertanian berkelanjutan, serta penguatan ekonomi masyarakat.',
            'scopes' => ['Community Development', 'Digital Transformation', 'Regenerative Agriculture', 'MSME Development', 'Local Capacity Building'],
        ],
        '03' => [
            'name' => 'Environmental Conservation',
            'summary' => 'Perlindungan keanekaragaman hayati dan pemulihan ekosistem melalui konservasi, restorasi lingkungan, rehabilitasi lahan, serta pengelolaan sumber daya alam berbasis masyarakat.',
            'scopes' => ['Biodiversity Conservation', 'Ecosystem Restoration', 'Land Rehabilitation', 'Forest Conservation', 'Environmental Monitoring'],
        ],
        '04' => [
            'name' => 'Innovation & Research',
            'summary' => 'Pengembangan riset terapan dan inovasi teknologi tepat guna untuk menjawab tantangan sosial dan lingkungan melalui STEM, AI, IoT, AIoT, eksperimen, dan pengembangan solusi berbasis kebutuhan masyarakat.',
            'scopes' => ['Applied Research', 'AI & IoT', 'Appropriate Technology', 'Product Development', 'STEM Innovation', 'Field Experimentation'],
        ],
        '05' => [
            'name' => 'Disaster Resilience',
            'summary' => 'Membangun ketangguhan masyarakat dalam menghadapi risiko bencana melalui mitigasi, sistem peringatan dini, edukasi kebencanaan, keselamatan anak dan keluarga, serta kesiapsiagaan dan simulasi kedaruratan.',
            'scopes' => ['Disaster Mitigation', 'Early Warning Systems', 'Child & Family Safety', 'Emergency Preparedness', 'Disaster Education'],
        ],
        '06' => [
            'name' => 'Knowledge, Publication & Advocacy',
            'summary' => 'Pengembangan dan diseminasi pengetahuan melalui dokumentasi, pengelolaan data, publikasi ilmiah, penelitian, edukasi publik, serta advokasi berbasis bukti untuk mendorong perubahan sosial dan kebijakan.',
            'scopes' => ['Knowledge Management', 'Research Publication', 'Data & Documentation', 'Public Education', 'Policy Brief', 'Advocacy'],
        ],
    ];

    $meta = $officialAreaMeta[$pillarCode] ?? [
        'name' => $impactArea->name ?? 'Program Area',
        'summary' => $impactArea->description ?? '',
        'scopes' => $impactArea->focus_areas ?? [],
    ];

    $areaName = $meta['name'];
    $areaDesc = $meta['summary'] ?: ($impactArea->description ?? '');
    $areaScopes = !empty($meta['scopes']) ? $meta['scopes'] : ($impactArea->focus_areas ?? []);

    // =========================================================================
    // 100% DATA REAL DARI DATABASE KEGIATAN (programs) — TANPA ANGKA DUMMY
    // =========================================================================
    $realPrograms = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('programs')) {
            // 1. Dari relasi pivot program_impact_areas
            $relPrograms = $impactArea->programs()->orderByDesc('start_date')->get();

            // 2. Dari impact_stats->pillar_code atau program_area di tabel programs
            $jsonPrograms = \App\Models\Program::orderByDesc('start_date')->get()->filter(function ($p) use ($pillarCode, $areaName) {
                $stats = is_array($p->impact_stats) ? $p->impact_stats : [];
                $code = str_pad((string) ($stats['pillar_code'] ?? ''), 2, '0', STR_PAD_LEFT);
                $label = strtolower((string) ($stats['program_area'] ?? ''));
                return $code === $pillarCode || ($label !== '' && str_contains(strtolower($areaName), $label));
            });

            $realPrograms = $relPrograms->merge($jsonPrograms)->unique('id')->sortByDesc('start_date')->values();
        }
    } catch (\Throwable $e) {
        $realPrograms = collect();
    }

    $pickLocalized = function ($val, $fallback = '') use ($locale) {
        if (!is_array($val)) {
            return (string) ($val ?? $fallback);
        }
        $vals = array_values($val);
        return (string) ($val[$locale] ?? $val['id'] ?? ($vals[0] ?? $fallback));
    };

    // Hitung KPI 100% Sinkron dari Kegiatan Real di Bidang Ini
    $totalActivities = $realPrograms->count();
    $totalBeneficiaries = $realPrograms->sum(function ($p) {
        return (int) ($p->quota_used > 0 ? $p->quota_used : ($p->quota_total ?? 0));
    });
    $ongoingCount = $realPrograms->whereIn('status', ['ongoing', 'upcoming'])->count();
    $completedCount = $realPrograms->where('status', 'history')->count();
    $uniqueRegions = $realPrograms->map(function ($p) {
        $stats = is_array($p->impact_stats) ? $p->impact_stats : [];
        return $stats['city'] ?? $p->location_name ?? null;
    })->filter()->unique()->count();

    // Tambahan statistik publikasi & kajian khusus bidang 06 (Knowledge, Publication & Advocacy)
    $totalPublications = 0;
    if ($pillarCode === '06') {
        try {
            $pubCnt = \Illuminate\Support\Facades\Schema::hasTable('publications')
                ? \App\Models\Publication::where('is_verified', true)->count() : 0;
            $sciCnt = \Illuminate\Support\Facades\Schema::hasTable('scientific_articles')
                ? \App\Models\ScientificArticle::where('is_verified', true)->count() : 0;
            $totalPublications = $pubCnt + $sciCnt;
        } catch (\Throwable $e) {}
    }

    // Daftar Program Areas lainnya untuk navigasi cepat
    $otherAreas = [
        ['code' => '01', 'name' => 'Youth Development', 'slug' => 'youth-development'],
        ['code' => '02', 'name' => 'Community Empowerment', 'slug' => 'community-empowerment'],
        ['code' => '03', 'name' => 'Environmental Conservation', 'slug' => 'environmental-conservation'],
        ['code' => '04', 'name' => 'Innovation & Research', 'slug' => 'innovation-research'],
        ['code' => '05', 'name' => 'Disaster Resilience', 'slug' => 'disaster-resilience'],
        ['code' => '06', 'name' => 'Knowledge, Publication & Advocacy', 'slug' => 'knowledge-publication'],
    ];
@endphp

@section('title', $areaName . ' — Program Areas | SIYOTA.OR.ID')
@section('seo_title', $areaName . ' — Program Area Yayasan Yota Wujudkan Asa')
@section('seo_description', \Illuminate\Support\Str::limit($areaDesc, 160))

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Program Area ' . $pillarCode . ' · What We Do',
    'title' => $areaName,
    'subtitle' => $areaDesc,
    'breadcrumb' => $areaName,
])

{{-- 1. REAL LIVE METRICS STRIP (100% SINKRON DARI TABEL KEGIATAN / PROGRAMS) --}}
<section class="bg-white/85 backdrop-blur-sm border-b border-slate-200/70 py-10 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:divide-x lg:divide-slate-200">
            <div class="lg:pr-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Kegiatan Tercatat</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-1.5">{{ number_format($totalActivities) }}</p>
                <p class="text-xs text-[#144D29] mt-1">Tersinkronisasi langsung dari database</p>
            </div>
            <div class="lg:px-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">
                    {{ $pillarCode === '06' ? 'Publikasi & Kajian Terbit' : 'Penerima Manfaat / Peserta' }}
                </p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-1.5">
                    {{ $pillarCode === '06' ? number_format($totalPublications) : number_format($totalBeneficiaries) . ($totalBeneficiaries > 0 ? '+' : '') }}
                </p>
                <p class="text-xs text-slate-500 mt-1">
                    {{ $pillarCode === '06' ? 'Berita, artikel & kajian terverifikasi' : 'Akumulasi peserta kegiatan bidang ini' }}
                </p>
            </div>
            <div class="lg:px-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Wilayah Terjangkau</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-1.5">{{ number_format($uniqueRegions) }}</p>
                <p class="text-xs text-slate-500 mt-1">Kabupaten / Kota implementasi</p>
            </div>
            <div class="lg:pl-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Status Pelaksanaan</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#144D29] mt-1.5">
                    {{ $ongoingCount }} <span class="text-sm font-medium text-slate-500">Aktif</span> · {{ $completedCount }} <span class="text-sm font-medium text-slate-500">Selesai</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">Diperbarui otomatis saat ada kegiatan baru</p>
            </div>
        </div>
    </div>
</section>

{{-- 2. CAKUPAN BIDANG & DAFTAR KEGIATAN REAL --}}
<section class="py-16 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-14">

        {{-- Cakupan Ruang Lingkup --}}
        @if(!empty($areaScopes))
        <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-6 sm:p-8 border border-slate-200/80 shadow-xs">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-3">Cakupan Intervensi {{ $areaName }}</p>
            <div class="flex flex-wrap gap-2">
                @foreach($areaScopes as $scope)
                    <span class="px-3.5 py-1.5 rounded-full bg-[#F2F5F0] text-[#0D381E] text-xs font-semibold border border-slate-200/70">
                        {{ $scope }}
                    </span>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Daftar Program & Kegiatan Real dari Database --}}
        <div>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                        Action Portfolio · Data Real Lapangan
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight">
                        Program &amp; Kegiatan di Bidang {{ $areaName }}
                    </h2>
                </div>
                <a href="{{ route('public.programs.index') }}" class="text-sm font-semibold text-[#144D29] hover:text-[#0D381E]">
                    Lihat semua program →
                </a>
            </div>

            @if($realPrograms->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($realPrograms as $prog)
                @php
                    $pTitle = $pickLocalized($prog->title, 'Kegiatan YOTA');
                    $pGoal = $pickLocalized($prog->goal, '');
                    $pStats = is_array($prog->impact_stats) ? $prog->impact_stats : [];
                    $pCity = $pStats['city'] ?? $prog->location_name ?? 'Indonesia';
                    $pBen = (int) ($prog->quota_used > 0 ? $prog->quota_used : ($prog->quota_total ?? 0));
                    $pStatusLabel = match($prog->status) {
                        'ongoing' => 'Sedang Berjalan',
                        'upcoming' => 'Akan Datang',
                        'history' => 'Selesai',
                        default => 'Aktif'
                    };

                    $pImg = asset('noimage.svg');
                    $hasRealPhoto = false;
                    if (!empty($prog->banner_image)) {
                        $raw = ltrim((string) $prog->banner_image, '/');
                        if (str_starts_with($raw, 'http')) {
                            $pImg = $raw;
                            $hasRealPhoto = true;
                        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($raw)) {
                            $pImg = asset('storage/' . $raw);
                            $hasRealPhoto = true;
                        }
                    }
                @endphp
                <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col">
                    <a href="{{ route('public.programs.show', $prog->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-[#F2F5F0]">
                        <img src="{{ $pImg }}"
                             alt="{{ $pTitle }}"
                             loading="lazy"
                             class="w-full h-full {{ $hasRealPhoto ? 'object-cover group-hover:scale-105' : 'object-contain p-6' }} transition-transform duration-500">
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#0D381E] text-[11px] font-semibold shadow-sm">
                            {{ $pStatusLabel }}
                        </span>
                        @if($prog->start_date)
                        <span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-[#0D381E]/90 text-[#BEF264] text-[11px] font-semibold">
                            {{ $prog->start_date->format('Y') }}
                        </span>
                        @endif
                    </a>

                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <p class="text-xs font-semibold text-[#144D29] mb-1.5">{{ $pCity }}</p>
                            <h3 class="text-base font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors line-clamp-2 mb-2.5">
                                <a href="{{ route('public.programs.show', $prog->slug) }}">{{ $pTitle }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 mb-4">
                                {{ \Illuminate\Support\Str::limit(strip_tags($pGoal), 130) }}
                            </p>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                            <span class="text-slate-500">
                                @if($pBen > 0)
                                    <strong class="text-[#0D381E]">{{ number_format($pBen) }}+</strong> penerima manfaat
                                @else
                                    Program terdaftar
                                @endif
                            </span>
                            <a href="{{ route('public.programs.show', $prog->slug) }}" class="font-semibold text-[#144D29] hover:text-[#0D381E]">
                                Detail →
                            </a>
                        </div>
                    </div>
                </article>
                @endforeach
            </div>
            @else
            <div class="bg-white/95 rounded-2xl border border-slate-200/80 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Belum ada kegiatan" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Belum ada kegiatan tercatat pada bidang ini</h3>
                <p class="text-sm text-slate-500 mt-1">Kegiatan baru yang diinput di panel OMC akan otomatis tampil di sini.</p>
            </div>
            @endif
        </div>

        {{-- Navigasi Cepat ke 5 Program Areas Lainnya --}}
        <div class="pt-10 border-t border-slate-200/70">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-4">Jelajahi Bidang Program Lainnya</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($otherAreas as $oa)
                    @if($oa['code'] === $pillarCode) @continue @endif
                    <a href="{{ route('public.impact-areas.show', $oa['slug']) }}"
                       class="flex items-center justify-between p-4 rounded-xl bg-white/90 border border-slate-200/80 hover:border-[#144D29] hover:shadow-sm transition-all group">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="w-8 h-8 rounded-lg bg-[#F2F5F0] text-[#144D29] font-mono text-xs font-bold flex items-center justify-center shrink-0">{{ $oa['code'] }}</span>
                            <span class="text-sm font-semibold text-[#0D381E] group-hover:text-[#144D29] truncate">{{ $oa['name'] }}</span>
                        </div>
                        <span class="text-slate-400 group-hover:text-[#144D29] shrink-0 ml-2">→</span>
                    </a>
                @endforeach
            </div>
        </div>

    </div>
</section>
@endsection
