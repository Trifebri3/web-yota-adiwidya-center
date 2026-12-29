@php
    $lang = app()->getLocale();

    // 1. Ambil semua kegiatan/program dari database
    $dbPrograms = collect();
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('programs')) {
            $dbPrograms = \App\Models\Program::orderByDesc('start_date')->get();
        }
    } catch (\Throwable $e) {
        $dbPrograms = collect();
    }

    // Koordinat pusat Kabupaten/Kota (TIDAK menampilkan koordinat alamat spesifik demi privasi)
    $regencyCenters = [
        'Kota Bandung'       => ['lat' => -6.9175, 'lng' => 107.6191, 'province' => 'Jawa Barat'],
        'Kab. Bandung'       => ['lat' => -7.0253, 'lng' => 107.5198, 'province' => 'Jawa Barat'],
        'Kab. Bandung Barat' => ['lat' => -6.8402, 'lng' => 107.5143, 'province' => 'Jawa Barat'],
        'Kab. Garut'         => ['lat' => -7.2278, 'lng' => 107.9087, 'province' => 'Jawa Barat'],
        'Kab. Cianjur'       => ['lat' => -6.8167, 'lng' => 107.1333, 'province' => 'Jawa Barat'],
        'Kab. Sumedang'      => ['lat' => -6.8586, 'lng' => 107.9266, 'province' => 'Jawa Barat'],
        'Kab. Tasikmalaya'   => ['lat' => -7.3506, 'lng' => 108.2172, 'province' => 'Jawa Barat'],
        'Kab. Bogor'         => ['lat' => -6.5971, 'lng' => 106.8060, 'province' => 'Jawa Barat'],
        'DKI Jakarta'        => ['lat' => -6.2088, 'lng' => 106.8456, 'province' => 'DKI Jakarta'],
        'Kab. Sleman'        => ['lat' => -7.7156, 'lng' => 110.3556, 'province' => 'D.I. Yogyakarta'],
        'Kota Yogyakarta'    => ['lat' => -7.7956, 'lng' => 110.3695, 'province' => 'D.I. Yogyakarta'],
        'Kota Semarang'      => ['lat' => -6.9667, 'lng' => 110.4167, 'province' => 'Jawa Tengah'],
        'Kota Surabaya'      => ['lat' => -7.2575, 'lng' => 112.7521, 'province' => 'Jawa Timur'],
        'Kota Malang'        => ['lat' => -7.9667, 'lng' => 112.6333, 'province' => 'Jawa Timur'],
        'Kota Denpasar'      => ['lat' => -8.6705, 'lng' => 115.2126, 'province' => 'Bali'],
    ];

    $detectRegency = function ($dbp) use ($regencyCenters) {
        $stats = is_array($dbp->impact_stats) ? $dbp->impact_stats : [];
        $cityRaw = trim((string) ($stats['city'] ?? ''));
        $locRaw = trim((string) ($dbp->location_name ?? ''));
        $hay = strtolower($cityRaw . ' ' . $locRaw);

        if (str_contains($hay, 'garut') || str_contains($hay, 'cisewu') || str_contains($hay, 'kiaragoong')) return 'Kab. Garut';
        if (str_contains($hay, 'bandung barat') || str_contains($hay, 'lembang') || str_contains($hay, 'padalarang')) return 'Kab. Bandung Barat';
        if (str_contains($hay, 'baleendah') || str_contains($hay, 'pangalengan') || str_contains($hay, 'kab. bandung') || str_contains($hay, 'kabupaten bandung') || str_contains($hay, 'soreang') || str_contains($hay, 'malabar')) return 'Kab. Bandung';
        if (str_contains($hay, 'cianjur')) return 'Kab. Cianjur';
        if (str_contains($hay, 'sumedang')) return 'Kab. Sumedang';
        if (str_contains($hay, 'tasikmalaya')) return 'Kab. Tasikmalaya';
        if (str_contains($hay, 'bogor')) return 'Kab. Bogor';
        if (str_contains($hay, 'jakarta')) return 'DKI Jakarta';
        if (str_contains($hay, 'sleman')) return 'Kab. Sleman';
        if (str_contains($hay, 'yogyakarta') || str_contains($hay, 'jogja')) return 'Kota Yogyakarta';
        if (str_contains($hay, 'semarang')) return 'Kota Semarang';
        if (str_contains($hay, 'surabaya')) return 'Kota Surabaya';
        if (str_contains($hay, 'malang')) return 'Kota Malang';
        if (str_contains($hay, 'bali') || str_contains($hay, 'denpasar')) return 'Kota Denpasar';

        return 'Kota Bandung';
    };

    $regenciesAgg = [];
    $milestonesByYear = [];

    foreach ($dbPrograms as $dbp) {
        $regencyName = $detectRegency($dbp);
        $center = $regencyCenters[$regencyName] ?? ['lat' => -6.9175, 'lng' => 107.6191, 'province' => 'Jawa Barat'];

        $pickLocalized = function ($val, $fallback = '') use ($lang) {
            if (!is_array($val)) {
                return (string) ($val ?? $fallback);
            }
            $vals = array_values($val);
            return (string) ($val[$lang] ?? $val['id'] ?? ($vals[0] ?? $fallback));
        };

        $pTitle = $pickLocalized($dbp->title, 'Kegiatan YOTA');
        $pGoal = $pickLocalized($dbp->goal, '');
        $pImpact = $pickLocalized($dbp->impact_summary ?? null, '');
        $pTarget = $pickLocalized($dbp->target_audience ?? null, '');
        $stats = is_array($dbp->impact_stats) ? $dbp->impact_stats : [];
        $programArea = $stats['program_area'] ?? 'Inisiatif YOTA';

        $beneficiariesCount = (int) ($dbp->quota_used > 0 ? $dbp->quota_used : ($dbp->quota_total ?? 0));

        // Foto dokumentasi (dengan fallback maskot noimage.svg)
        $pImage = asset('noimage.svg');
        $hasRealPhoto = false;
        if (!empty($dbp->banner_image)) {
            $rawBanner = ltrim((string) $dbp->banner_image, '/');
            if (str_starts_with($rawBanner, 'http://') || str_starts_with($rawBanner, 'https://')) {
                $pImage = $rawBanner;
                $hasRealPhoto = true;
            } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($rawBanner)) {
                $pImage = asset('storage/' . $rawBanner);
                $hasRealPhoto = true;
            }
        }

        // Kumpulkan foto tambahan jika berasal dari folder kegiatan-yota/<slug>/
        $extraDocs = [];
        if ($hasRealPhoto) {
            $extraDocs[] = $pImage;
            $slugDir = 'kegiatan-yota/' . $dbp->slug;
            for ($k = 2; $k <= 4; $k++) {
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists("{$slugDir}/{$k}.jpg")) {
                    $extraDocs[] = asset("storage/{$slugDir}/{$k}.jpg");
                }
            }
        }

        $pStatus = match($dbp->status) {
            'ongoing' => 'Sedang Berjalan',
            'upcoming' => 'Akan Datang',
            'history' => 'Selesai',
            default => 'Aktif'
        };

        $year = $dbp->start_date ? (string) $dbp->start_date->format('Y') : '2026';
        $monthLabel = $dbp->start_date ? $dbp->start_date->translatedFormat('M Y') : $year;

        // Agregasi per Kabupaten/Kota (Hanya ringkasan dampak, bukan titik lokasi persis)
        if (!isset($regenciesAgg[$regencyName])) {
            $regenciesAgg[$regencyName] = [
                'regency' => $regencyName,
                'province' => $center['province'],
                'lat' => $center['lat'],
                'lng' => $center['lng'],
                'activities_count' => 0,
                'beneficiaries_total' => 0,
                'areas' => [],
                'activities' => [],
            ];
        }
        $regenciesAgg[$regencyName]['activities_count']++;
        $regenciesAgg[$regencyName]['beneficiaries_total'] += $beneficiariesCount;
        if (!in_array($programArea, $regenciesAgg[$regencyName]['areas'], true)) {
            $regenciesAgg[$regencyName]['areas'][] = $programArea;
        }
        $regenciesAgg[$regencyName]['activities'][] = [
            'title' => $pTitle,
            'year' => $year,
            'status' => $pStatus,
            'beneficiaries' => $beneficiariesCount,
            'url' => route('public.programs.show', $dbp->slug ?? $dbp->id),
        ];

        // Susun Milestone Kegiatan per Tahun
        $milestonesByYear[$year][] = [
            'id' => $dbp->id,
            'slug' => $dbp->slug,
            'title' => $pTitle,
            'year' => $year,
            'month' => $monthLabel,
            'regency' => $regencyName,
            'province' => $center['province'],
            'program_area' => $programArea,
            'status' => $pStatus,
            'beneficiaries' => $beneficiariesCount,
            'target_audience' => strip_tags((string) $pTarget),
            'description' => strip_tags((string) $pGoal),
            'impact' => strip_tags((string) ($pImpact ?: $pGoal)),
            'image' => $pImage,
            'has_photo' => $hasRealPhoto,
            'docs' => $extraDocs,
            'url' => route('public.programs.show', $dbp->slug ?? $dbp->id),
        ];
    }

    // Urutkan kabupaten berdasarkan jumlah kegiatan terbanyak
    $regencyList = collect($regenciesAgg)->sortByDesc('activities_count')->values();
    $totalRegencies = $regencyList->count();
    $totalActivities = $dbPrograms->count();

    // Agregasi per Provinsi untuk Choropleth Polygon Indonesia
    $provincesAgg = [];
    foreach ($regencyList as $reg) {
        $pKey = strtoupper($reg['province']);
        if ($pKey === 'D.I. YOGYAKARTA') $pKey = 'DAERAH ISTIMEWA YOGYAKARTA';
        if (!isset($provincesAgg[$pKey])) {
            $provincesAgg[$pKey] = [
                'province' => $reg['province'],
                'activities_count' => 0,
                'beneficiaries_total' => 0,
                'regencies' => [],
                'areas' => [],
            ];
        }
        $provincesAgg[$pKey]['activities_count'] += $reg['activities_count'];
        $provincesAgg[$pKey]['beneficiaries_total'] += $reg['beneficiaries_total'];
        $provincesAgg[$pKey]['regencies'][] = $reg['regency'];
        foreach ($reg['areas'] as $ar) {
            if (!in_array($ar, $provincesAgg[$pKey]['areas'], true)) {
                $provincesAgg[$pKey]['areas'][] = $ar;
            }
        }
    }

    // Urutkan tahun milestone dari terbaru ke terlama
    krsort($milestonesByYear);
    $yearsList = array_keys($milestonesByYear);
    $defaultYear = $yearsList[0] ?? '2026';
@endphp

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<style>
    .yota-regency-pin {
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .yota-regency-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 9999px;
        background: #0D381E;
        color: #ffffff;
        border: 2px solid #BEF264;
        box-shadow: 0 10px 25px rgba(7, 30, 17, 0.45);
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        transition: transform 0.2s ease, background-color 0.2s ease;
    }
    .yota-regency-badge:hover {
        transform: scale(1.08);
        background: #144D29;
    }
    .yota-regency-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 20px;
        height: 20px;
        padding: 0 5px;
        border-radius: 9999px;
        background: #BEF264;
        color: #0D381E;
        font-size: 10px;
        font-weight: 800;
    }
    .leaflet-popup-content-wrapper {
        border-radius: 1.25rem !important;
        padding: 0 !important;
        overflow: hidden !important;
        box-shadow: 0 20px 45px -12px rgba(7, 30, 17, 0.35) !important;
    }
    .leaflet-popup-content {
        margin: 0 !important;
    }
    .leaflet-container {
        font-family: 'Plus Jakarta Sans', sans-serif !important;
    }
</style>

{{-- ========================================================================= --}}
{{-- BAGIAN 1: PETA SATELIT BESAR — SEBARAN DAMPAK PER KABUPATEN / KOTA        --}}
{{-- ========================================================================= --}}
<div class="font-['Plus_Jakarta_Sans'] space-y-16" id="sebaran-pilar">

    <div>
        {{-- Header Peta --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-6">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    Sebaran Wilayah Dampak · Agregasi Kabupaten/Kota
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Peta Dampak YOTA per Kabupaten &amp; Kota
                </h2>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Klik titik Kabupaten atau Kota di peta untuk melihat ringkasan jumlah kegiatan, penerima manfaat, dan bidang program yang berjalan di wilayah tersebut.
                </p>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-2xl bg-white/95 border border-slate-200/80 shadow-xs text-xs">
                    <span class="text-slate-500">Wilayah Terjangkau:</span>
                    <strong class="text-[#0D381E] ml-1">{{ $totalRegencies }} Kab/Kota</strong>
                </div>
                <div class="px-4 py-2.5 rounded-2xl bg-[#0D381E] text-white shadow-xs text-xs">
                    <span class="text-slate-300">Total Kegiatan:</span>
                    <strong class="text-[#BEF264] ml-1">{{ $totalActivities }} Aksi</strong>
                </div>
            </div>
        </div>

        {{-- Chips Pilih Cepat per Kabupaten/Kota --}}
        @if($totalRegencies > 0)
        <div class="flex items-center gap-2 overflow-x-auto pb-3 mb-4 select-none">
            <button type="button"
                    onclick="yotaFocusAllRegencies()"
                    class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-[#0D381E] text-white border border-[#0D381E] hover:bg-[#144D29] transition-colors">
                Semua Wilayah ({{ $totalRegencies }})
            </button>
            @foreach($regencyList as $reg)
                <button type="button"
                        onclick="yotaFocusRegency(@js($reg['regency']))"
                        class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap bg-white/95 text-slate-700 border border-slate-200 hover:border-[#144D29] hover:text-[#144D29] transition-colors flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#144D29]"></span>
                    <span>{{ $reg['regency'] }}</span>
                    <span class="text-[11px] text-slate-400">({{ $reg['activities_count'] }})</span>
                </button>
            @endforeach
        </div>
        @endif

        {{-- FULL-WIDTH LARGE SATELLITE MAP --}}
        <div class="relative w-full h-[500px] sm:h-[580px] lg:h-[640px] rounded-3xl overflow-hidden border border-slate-200/90 shadow-lg bg-slate-900">
            <div id="yotaRegencyMap" class="w-full h-full z-10"></div>

            {{-- Floating Reset Button --}}
            <div class="absolute top-4 right-4 z-20">
                <button type="button" onclick="yotaFocusAllRegencies()"
                        class="px-4 py-2 rounded-xl bg-white/95 backdrop-blur text-xs font-semibold text-[#0D381E] shadow-md border border-slate-200 hover:bg-white transition-all flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-[#144D29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                    <span>Fokus Semua Wilayah</span>
                </button>
            </div>

            {{-- Floating Privacy-Safe Legend --}}
            <div class="absolute bottom-4 left-4 z-20 bg-white/95 backdrop-blur-md px-4 py-2 rounded-xl shadow-md border border-slate-200 hidden sm:flex items-center gap-2.5 text-xs text-[#0D381E]">
                <span class="w-2.5 h-2.5 rounded-full bg-[#144D29] ring-2 ring-[#BEF264]"></span>
                <span class="font-semibold">Agregasi Dampak Tingkat Kabupaten/Kota</span>
            </div>
        </div>
    </div>

    {{-- ========================================================================= --}}
    {{-- BAGIAN 2: MILESTONE KEGIATAN PER TAHUN (TERPISAH DARI PETA, INTERAKTIF)   --}}
    {{-- ========================================================================= --}}
    @if(!empty($yearsList))
    <div id="milestone-kegiatan"
         class="pt-12 border-t border-slate-200/70"
         x-data="{
            milestonesByYear: {{ Js::from($milestonesByYear) }},
            activeYear: '{{ $defaultYear }}',
            selectedId: {{ $milestonesByYear[$defaultYear][0]['id'] ?? 0 }},
            get currentList() {
                return this.milestonesByYear[this.activeYear] || [];
            },
            get activeItem() {
                return this.currentList.find(i => i.id === this.selectedId) || this.currentList[0] || null;
            },
            selectYear(y) {
                this.activeYear = y;
                const list = this.milestonesByYear[y] || [];
                this.selectedId = list.length ? list[0].id : 0;
            }
         }">

        {{-- Header Milestone + Tab Tahun --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    Jejak Aksi &amp; Dokumentasi
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Milestone Kegiatan YOTA per Tahun
                </h2>
                <p class="text-sm text-slate-600 mt-2">
                    Pilih tahun dan klik setiap kegiatan untuk melihat deskripsi, dokumentasi lapangan, serta ringkasan dampaknya.
                </p>
            </div>

            {{-- Year Switcher Tabs --}}
            <div class="inline-flex flex-wrap items-center gap-2 p-1.5 bg-white/95 rounded-2xl border border-slate-200/80 shadow-xs self-start md:self-auto">
                @foreach($yearsList as $yr)
                    <button type="button"
                            @click="selectYear('{{ $yr }}')"
                            :class="activeYear === '{{ $yr }}' ? 'bg-[#0D381E] text-[#BEF264] shadow-sm' : 'text-slate-600 hover:text-[#0D381E] hover:bg-slate-50'"
                            class="px-5 py-2 rounded-xl text-sm font-bold transition-all">
                        {{ $yr }}
                        <span class="text-[11px] opacity-75 ml-1">({{ count($milestonesByYear[$yr]) }})</span>
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Interactive Split Layout: Left Vertical Timeline List | Right Rich Detail Card --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- LEFT: Clickable Vertical Milestone Timeline (5 cols) --}}
            <div class="lg:col-span-5 relative">
                <div class="absolute left-5 top-4 bottom-4 w-px bg-slate-200/90 hidden sm:block"></div>
                <div class="space-y-3 max-h-[620px] overflow-y-auto pr-1">
                    <template x-for="item in currentList" :key="item.id">
                        <button type="button"
                                @click="selectedId = item.id"
                                :class="activeItem && activeItem.id === item.id
                                    ? 'bg-[#0D381E] text-white border-[#0D381E] shadow-md'
                                    : 'bg-white/95 text-slate-800 border-slate-200/80 hover:border-[#144D29]/50 hover:bg-white'"
                                class="w-full text-left relative rounded-2xl p-4 sm:pl-12 border transition-all duration-200 group">

                            {{-- Timeline Dot --}}
                            <span class="hidden sm:flex absolute left-3.5 top-5 w-3.5 h-3.5 rounded-full border-2 transition-colors"
                                  :class="activeItem && activeItem.id === item.id
                                      ? 'bg-[#BEF264] border-[#0D381E]'
                                      : 'bg-white border-[#144D29] group-hover:bg-[#144D29]'"></span>

                            <div class="flex items-center justify-between gap-2 text-[11px] mb-1">
                                <span class="font-semibold"
                                      :class="activeItem && activeItem.id === item.id ? 'text-[#BEF264]' : 'text-[#144D29]'"
                                      x-text="item.month"></span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-medium"
                                      :class="activeItem && activeItem.id === item.id ? 'bg-white/10 text-slate-200' : 'bg-[#F2F5F0] text-slate-600'"
                                      x-text="item.regency"></span>
                            </div>

                            <h3 class="text-sm font-bold leading-snug line-clamp-2" x-text="item.title"></h3>

                            <div class="mt-2 flex items-center justify-between text-[11px]"
                                 :class="activeItem && activeItem.id === item.id ? 'text-slate-300' : 'text-slate-500'">
                                <span x-text="item.program_area"></span>
                                <span x-show="item.beneficiaries > 0" x-text="item.beneficiaries + ' penerima manfaat'"></span>
                            </div>
                        </button>
                    </template>
                </div>
            </div>

            {{-- RIGHT: Interactive Detail, Documentation & Impact Panel (7 cols) --}}
            <div class="lg:col-span-7">
                <template x-if="activeItem">
                    <div class="bg-white/95 backdrop-blur-sm rounded-3xl overflow-hidden border border-slate-200/80 shadow-md">
                        {{-- Primary Photo --}}
                        <div class="relative h-64 sm:h-72 bg-[#F2F5F0] overflow-hidden">
                            <img :src="activeItem.image"
                                 :alt="activeItem.title"
                                 :class="activeItem.has_photo ? 'w-full h-full object-cover' : 'w-full h-full object-contain p-8'"
                                 onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.className='w-full h-full object-contain p-8 bg-[#F2F5F0]';">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent pointer-events-none" x-show="activeItem.has_photo"></div>
                            <div class="absolute top-4 left-4 flex flex-wrap gap-2">
                                <span class="px-3 py-1 rounded-full bg-[#0D381E]/90 text-[#BEF264] text-xs font-semibold backdrop-blur-sm" x-text="activeItem.program_area"></span>
                                <span class="px-3 py-1 rounded-full bg-white/95 text-[#0D381E] text-xs font-semibold shadow-sm" x-text="activeItem.month"></span>
                            </div>
                        </div>

                        <div class="p-7 sm:p-8 space-y-6">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500 mb-2">
                                    <span class="font-semibold text-[#144D29]" x-text="activeItem.regency + ', ' + activeItem.province"></span>
                                    <span>•</span>
                                    <span x-text="activeItem.status"></span>
                                </div>
                                <h3 class="text-xl sm:text-2xl font-bold text-[#0D381E] leading-snug" x-text="activeItem.title"></h3>
                            </div>

                            {{-- Deskripsi Kegiatan --}}
                            <div>
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-1.5">Deskripsi Kegiatan</h4>
                                <p class="text-sm text-slate-600 leading-relaxed" x-text="activeItem.description"></p>
                            </div>

                            {{-- Ringkasan Dampak & Penerima Manfaat --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-[#F6F8F5] border border-slate-200/70">
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 block">Estimasi Penerima Manfaat</span>
                                    <span class="text-lg font-bold text-[#0D381E]" x-text="activeItem.beneficiaries > 0 ? activeItem.beneficiaries.toLocaleString('id-ID') + '+ Orang' : 'Terdaftar'"></span>
                                </div>
                                <div>
                                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 block">Sasaran &amp; Dampak</span>
                                    <span class="text-xs font-medium text-slate-700 line-clamp-2" x-text="activeItem.target_audience || activeItem.impact"></span>
                                </div>
                            </div>

                            {{-- Mini Galeri Dokumentasi Tambahan (jika ada > 1 foto) --}}
                            <div x-show="activeItem.docs && activeItem.docs.length > 1">
                                <h4 class="text-xs font-semibold uppercase tracking-wider text-slate-400 mb-2.5">Dokumentasi Lapangan</h4>
                                <div class="grid grid-cols-3 sm:grid-cols-4 gap-2.5">
                                    <template x-for="(docImg, idx) in activeItem.docs" :key="idx">
                                        <button type="button"
                                                @click="activeItem.image = docImg; activeItem.has_photo = true;"
                                                class="aspect-[4/3] rounded-xl overflow-hidden border-2 transition-all"
                                                :class="activeItem.image === docImg ? 'border-[#144D29]' : 'border-transparent opacity-80 hover:opacity-100'">
                                            <img :src="docImg" alt="Dokumentasi" class="w-full h-full object-cover" loading="lazy">
                                        </button>
                                    </template>
                                </div>
                            </div>

                            {{-- CTA Link --}}
                            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <a :href="activeItem.url"
                                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#144D29] hover:bg-[#0D381E] text-white text-xs font-semibold transition-colors">
                                    <span>Buka Detail Kegiatan</span>
                                    <span>→</span>
                                </a>
                                <a href="{{ route('public.publications.index') }}"
                                   class="text-xs font-semibold text-[#144D29] hover:text-[#0D381E]">
                                    Baca Berita &amp; Artikel →
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

        </div>
    </div>
    @endif

</div>

<script>
    (function () {
        const regenciesData = @json($regencyList->values());
        const provincesAgg = @json($provincesAgg);
        const geoJsonUrl = @json(asset('data/indonesia-provinces.geojson'));
        let regencyMap = null;
        let regencyMarkers = {};

        function normalizeProvName(raw) {
            if (!raw) return '';
            const up = String(raw).trim().toUpperCase();
            if (up === 'PROBANTEN') return 'BANTEN';
            if (up === 'DI. ACEH') return 'ACEH';
            if (up === 'NUSATENGGARA BARAT') return 'NUSA TENGGARA BARAT';
            return up;
        }

        function getProvinceStyle(feature) {
            const rawName = (feature.properties && (feature.properties.Propinsi || feature.properties.PROVINSI || feature.properties.name)) || '';
            const key = normalizeProvName(rawName);
            const agg = provincesAgg[key] || provincesAgg[rawName.toUpperCase()] || null;
            const count = agg ? agg.activities_count : 0;

            // Gradasi hijau YOTA seperti peta choropleth satelit Indonesia
            let fillColor = '#6EE7B7';
            let fillOpacity = 0.36;
            if (count >= 10) {
                fillColor = '#144D29';
                fillOpacity = 0.78;
            } else if (count >= 4) {
                fillColor = '#15803D';
                fillOpacity = 0.70;
            } else if (count >= 1) {
                fillColor = '#22C55E';
                fillOpacity = 0.60;
            }

            return {
                color: '#ffffff',
                weight: 1.3,
                opacity: 0.92,
                fillColor: fillColor,
                fillOpacity: fillOpacity
            };
        }

        function initYotaRegencyMap() {
            const el = document.getElementById('yotaRegencyMap');
            if (!el || regencyMap) return;

            // Fokus awal Nusantara (seperti referensi peta satelit Indonesia)
            regencyMap = L.map('yotaRegencyMap', {
                center: [-2.2, 117.5],
                zoom: 5,
                minZoom: 4,
                maxZoom: 15,
                scrollWheelZoom: false,
                zoomControl: false
            });

            L.control.zoom({ position: 'bottomright' }).addTo(regencyMap);

            // Basemap Satelit Realistis + Label Wilayah
            const satBase = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; Esri &mdash; YOTA Adiwidya Center',
                maxZoom: 15
            });
            const satLabels = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Reference/World_Boundaries_and_Places/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 15,
                opacity: 0.92
            });
            const satelliteGroup = L.layerGroup([satBase, satLabels]).addTo(regencyMap);

            const topoLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}', {
                attribution: '&copy; Esri &mdash; YOTA',
                maxZoom: 15
            });

            L.control.layers({
                'Satelit Realistis': satelliteGroup,
                'Topografi Wilayah': topoLayer
            }, null, { position: 'topleft' }).addTo(regencyMap);

            // 1. Layer Poligon Choropleth Seluruh Indonesia (Batas Putih + Gradasi Hijau YOTA)
            fetch(geoJsonUrl)
                .then(res => res.json())
                .then(geoData => {
                    L.geoJSON(geoData, {
                        style: getProvinceStyle,
                        onEachFeature: function (feature, layer) {
                            const rawName = (feature.properties && (feature.properties.Propinsi || feature.properties.name)) || 'Indonesia';
                            const key = normalizeProvName(rawName);
                            const agg = provincesAgg[key] || provincesAgg[rawName.toUpperCase()] || null;
                            const labelName = agg ? agg.province : rawName.toLowerCase().replace(/\b\w/g, c => c.toUpperCase());

                            layer.bindTooltip(
                                agg
                                    ? `<strong>${labelName}</strong> · ${agg.activities_count} kegiatan (${Number(agg.beneficiaries_total).toLocaleString('id-ID')}+ penerima manfaat)`
                                    : `<strong>${labelName}</strong> · Wilayah Ekspansi YOTA`,
                                { sticky: true, direction: 'top' }
                            );

                            layer.on({
                                mouseover: function (e) {
                                    e.target.setStyle({
                                        weight: 2.2,
                                        color: '#BEF264',
                                        fillOpacity: agg ? 0.85 : 0.52
                                    });
                                },
                                mouseout: function (e) {
                                    e.target.setStyle(getProvinceStyle(feature));
                                },
                                click: function (e) {
                                    regencyMap.fitBounds(e.target.getBounds(), { padding: [40, 40], maxZoom: 9 });
                                }
                            });
                        }
                    }).addTo(regencyMap);
                })
                .catch(() => {});

            // 2. Pin Agregat per Kabupaten/Kota (Bukan titik alamat persis)
            regenciesData.forEach(reg => {
                const icon = L.divIcon({
                    className: 'yota-regency-pin',
                    html: `<div class="yota-regency-badge">
                               <span>${reg.regency}</span>
                               <span class="yota-regency-count">${reg.activities_count}</span>
                           </div>`,
                    iconSize: [140, 34],
                    iconAnchor: [70, 17]
                });

                const actsHtml = (reg.activities || []).slice(0, 6).map(a =>
                    `<li class="flex items-start justify-between gap-2 py-1 border-b border-slate-100 last:border-0">
                        <a href="${a.url}" class="text-[11px] font-semibold text-[#0D381E] hover:text-[#144D29] leading-snug">${a.title}</a>
                        <span class="text-[10px] text-slate-400 shrink-0">${a.year}</span>
                     </li>`
                ).join('');

                const areasHtml = (reg.areas || []).slice(0, 3).map(ar =>
                    `<span class="px-2 py-0.5 rounded bg-[#F2F5F0] text-[#144D29] text-[10px] font-semibold">${ar}</span>`
                ).join(' ');

                const popupHtml = `
                    <div class="w-72 sm:w-80 bg-white font-['Plus_Jakarta_Sans']">
                        <div class="bg-[#0D381E] text-white px-5 py-4">
                            <p class="text-[10px] uppercase tracking-widest text-[#BEF264] font-semibold">${reg.province}</p>
                            <h4 class="text-base font-bold mt-0.5">${reg.regency}</h4>
                        </div>
                        <div class="p-4 space-y-3">
                            <div class="grid grid-cols-2 gap-2.5">
                                <div class="p-2.5 rounded-xl bg-[#F6F8F5] border border-slate-100">
                                    <span class="block text-[10px] text-slate-500">Total Kegiatan</span>
                                    <span class="text-base font-bold text-[#0D381E]">${reg.activities_count} Aksi</span>
                                </div>
                                <div class="p-2.5 rounded-xl bg-[#F6F8F5] border border-slate-100">
                                    <span class="block text-[10px] text-slate-500">Penerima Manfaat</span>
                                    <span class="text-base font-bold text-[#144D29]">${Number(reg.beneficiaries_total).toLocaleString('id-ID')}+</span>
                                </div>
                            </div>
                            <div class="flex flex-wrap gap-1">${areasHtml}</div>
                            <div>
                                <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-1">Kegiatan di Wilayah Ini</p>
                                <ul class="max-h-36 overflow-y-auto">${actsHtml}</ul>
                            </div>
                        </div>
                    </div>
                `;

                const marker = L.marker([reg.lat, reg.lng], { icon }).addTo(regencyMap);
                marker.bindPopup(popupHtml, { maxWidth: 340 });
                regencyMarkers[reg.regency] = { marker, reg };
            });
        }

        window.yotaFocusRegency = function (name) {
            const entry = regencyMarkers[name];
            if (!entry || !regencyMap) return;
            regencyMap.flyTo([entry.reg.lat, entry.reg.lng], 10, { duration: 0.9 });
            setTimeout(() => entry.marker.openPopup(), 450);
        };

        window.yotaFocusAllRegencies = function () {
            if (!regencyMap) return;
            regencyMap.flyTo([-2.2, 117.5], 5, { duration: 0.8 });
            regencyMap.closePopup();
        };

        document.addEventListener('DOMContentLoaded', initYotaRegencyMap);
    })();
</script>
