@extends('public.layouts.app')

@section('title', 'BioTag by YOTA — Pemetaan Titik Pohon & Konservasi | SIYOTA.OR.ID')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<script>
function biotagExplorer() {
    return {
        activeFeature: 0,
        activeZoneId: null,
        activeTreeId: 'BT-ZA-001',
        zoneMap: null,
        treeMap: null,
        treeMarkers: {},
        zones: [
            {
                id: 'zona-a',
                code: 'ZONA A',
                name: 'Zona Penyangga Mata Air',
                elevation: '1.150 – 1.290 mdpl',
                slope: '18° – 25° (Sedang)',
                color: '#BEF264',
                polygon: [
                    [-7.1810, 107.6110],
                    [-7.1810, 107.6155],
                    [-7.1848, 107.6158],
                    [-7.1850, 107.6108]
                ],
                soil: {
                    ph: '6.3 (Netral-Subur)',
                    nitrogen: '0.42% (Tinggi)',
                    phosphorus: '26 ppm (Optimal)',
                    kalium: '210 ppm (Tinggi)',
                    organic: '4.8% (Bahan Organik)',
                    moisture: '72%'
                },
                summary: 'Area tangkapan air dengan tutupan tajuk rapat dan tingkat kelembapan tanah stabil sepanjang tahun.',
                trees: [
                    { id: 'BT-ZA-001', species: 'Pohon Endemik Penyerap Air', planted: '14 Jan 2026', height: '245 cm', diameter: '6.4 cm', lat: -7.1822, lng: 107.6124, coords: '-7.18220, 107.61240', lastChecked: '28 Des 2026', health: 'Sangat Sehat', healthScore: 96, healthColor: 'emerald', photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Tajuk daun rimbun, tag identitas terpasang rapi, perakaran kuat menahan resapan air.' },
                    { id: 'BT-ZA-002', species: 'Bambu Konservasi Hulu', planted: '20 Feb 2026', height: '380 cm', diameter: '8.1 cm', lat: -7.1828, lng: 107.6143, coords: '-7.18280, 107.61430', lastChecked: '26 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 92, healthColor: 'emerald', photo: '{{ asset('image/biotag-tree-2.jpg') }}', note: 'Rumpun mulai melebar, efektif mengikat tanah di tepi alur air.' },
                    { id: 'BT-ZA-003', species: 'Suren Pelindung Kanopi', planted: '05 Mar 2026', height: '190 cm', diameter: '4.2 cm', lat: -7.1839, lng: 107.6131, coords: '-7.18390, 107.61310', lastChecked: '22 Des 2026', health: 'Pantau Hama Ringan', healthScore: 78, healthColor: 'amber', photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Pertumbuhan batang baik, perlu pembersihan gulma di sekitar pangkal.' }
                ]
            },
            {
                id: 'zona-b',
                code: 'ZONA B',
                name: 'Zona Konservasi Lereng',
                elevation: '980 – 1.140 mdpl',
                slope: '28° – 38° (Curam)',
                color: '#34D399',
                polygon: [
                    [-7.1812, 107.6164],
                    [-7.1815, 107.6215],
                    [-7.1852, 107.6210],
                    [-7.1850, 107.6162]
                ],
                soil: {
                    ph: '5.9 (Agak Masam)',
                    nitrogen: '0.34% (Sedang)',
                    phosphorus: '19 ppm (Sedang)',
                    kalium: '185 ppm (Cukup)',
                    organic: '3.9% (Bahan Organik)',
                    moisture: '64%'
                },
                summary: 'Area penguatan tebing dan mitigasi erosi dengan kombinasi tanaman berakar dalam dan penahan lereng.',
                trees: [
                    { id: 'BT-ZB-011', species: 'Bambu Tali Penahan Tebing', planted: '10 Feb 2026', height: '320 cm', diameter: '7.0 cm', lat: -7.1826, lng: 107.6180, coords: '-7.18260, 107.61800', lastChecked: '29 Des 2026', health: 'Sehat · Akar Kuat', healthScore: 94, healthColor: 'emerald', photo: '{{ asset('image/biotag-tree-2.jpg') }}', note: 'Struktur akar serabut padat menahan limpasan air hujan.' },
                    { id: 'BT-ZB-012', species: 'Kaliandra Penstabil Tanah', planted: '18 Mar 2026', height: '215 cm', diameter: '4.9 cm', lat: -7.1838, lng: 107.6198, coords: '-7.18380, 107.61980', lastChecked: '24 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 89, healthColor: 'emerald', photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Bintil akar pengikat nitrogen berkembang sangat baik.' }
                ]
            },
            {
                id: 'zona-c',
                code: 'ZONA C',
                name: 'Zona Agroforestri Produktif',
                elevation: '820 – 970 mdpl',
                slope: '10° – 16° (Landai)',
                color: '#A3E635',
                polygon: [
                    [-7.1856, 107.6115],
                    [-7.1856, 107.6208],
                    [-7.1892, 107.6202],
                    [-7.1890, 107.6118]
                ],
                soil: {
                    ph: '6.4 (Ideal Produktif)',
                    nitrogen: '0.45% (Tinggi)',
                    phosphorus: '28 ppm (Tinggi)',
                    kalium: '235 ppm (Tinggi)',
                    organic: '5.2% (Kaya Humus)',
                    moisture: '69%'
                },
                summary: 'Zona integrasi tanaman pelindung hutan dengan komoditas kebun bernilai ekonomi bagi kelompok pengelola.',
                trees: [
                    { id: 'BT-ZC-021', species: 'Kopi Arabika Naungan', planted: '02 Jan 2026', height: '165 cm', diameter: '3.8 cm', lat: -7.1870, lng: 107.6142, coords: '-7.18700, 107.61420', lastChecked: '30 Des 2026', health: 'Sangat Sehat · Berbunga', healthScore: 97, healthColor: 'emerald', photo: '{{ asset('image/biotag-tree-3.jpg') }}', note: 'Mulai memasuki fase generatif dengan naungan optimal 45%.' },
                    { id: 'BT-ZC-022', species: 'Alpukat Pelindung Tajuk', planted: '12 Feb 2026', height: '230 cm', diameter: '5.6 cm', lat: -7.1875, lng: 107.6182, coords: '-7.18750, 107.61820', lastChecked: '27 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 91, healthColor: 'emerald', photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Cabang primer simetris dan bebas serangan hama batang.' }
                ]
            }
        ],
        init() {
            this.$nextTick(() => this.initZoneMap());
        },
        initZoneMap() {
            if (this.zoneMap || !window.L || !this.$refs.zoneMapContainer) return;
            this.zoneMap = L.map(this.$refs.zoneMapContainer, { attributionControl: false, scrollWheelZoom: false }).setView([-7.1850, 107.6160], 15);
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }).addTo(this.zoneMap);
            const bounds = [];
            this.zones.forEach((zone) => {
                const poly = L.polygon(zone.polygon, { color: zone.color, weight: 2.5, fillColor: zone.color, fillOpacity: 0.24 }).addTo(this.zoneMap);
                poly.bindTooltip(`${zone.code} · ${zone.name} (${zone.trees.length} Titik)`, { sticky: true });
                poly.on('click', () => this.enterZone(zone.id));
                zone.polygon.forEach(pt => bounds.push(pt));
            });
            if (bounds.length) this.zoneMap.fitBounds(bounds, { padding: [24, 24] });
        },
        renderTreeMap(zone) {
            if (!window.L || !this.$refs.treeMapContainer) return;
            if (this.treeMap) {
                this.treeMap.remove();
                this.treeMap = null;
            }
            this.treeMarkers = {};
            this.treeMap = L.map(this.$refs.treeMapContainer, { attributionControl: false, scrollWheelZoom: false });
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }).addTo(this.treeMap);
            const poly = L.polygon(zone.polygon, { color: zone.color, weight: 2.5, fillColor: zone.color, fillOpacity: 0.14 }).addTo(this.treeMap);
            this.treeMap.fitBounds(poly.getBounds(), { padding: [28, 28] });
            zone.trees.forEach((tree) => {
                const icon = L.divIcon({
                    className: 'biotag-pin-wrapper',
                    html: `<div style="background:#052c24;color:#BEF264;border:2px solid #BEF264;padding:3px 8px;border-radius:9999px;font-size:10px;font-weight:800;white-space:nowrap;box-shadow:0 4px 12px rgba(0,0,0,0.45);">${tree.id}</div>`,
                    iconSize: [78, 24],
                    iconAnchor: [39, 12]
                });
                const marker = L.marker([tree.lat, tree.lng], { icon }).addTo(this.treeMap);
                marker.on('click', () => this.selectTree(tree.id));
                this.treeMarkers[tree.id] = marker;
            });
        },
        selectTree(treeId) {
            this.activeTreeId = treeId;
            const tree = this.currentTree;
            if (tree && this.treeMap) {
                this.treeMap.panTo([tree.lat, tree.lng], { animate: true });
            }
        },
        get currentZone() {
            return this.zones.find(z => z.id === this.activeZoneId) || null;
        },
        get currentTree() {
            if (!this.currentZone) return null;
            return this.currentZone.trees.find(t => t.id === this.activeTreeId) || this.currentZone.trees[0];
        },
        enterZone(zoneId) {
            this.activeZoneId = zoneId;
            const z = this.zones.find(item => item.id === zoneId);
            if (z && z.trees.length) {
                this.activeTreeId = z.trees[0].id;
                this.$nextTick(() => this.renderTreeMap(z));
            }
        },
        backToZones() {
            this.activeZoneId = null;
            this.$nextTick(() => {
                if (this.zoneMap) this.zoneMap.invalidateSize();
            });
        }
    };
}
</script>

<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]"
     x-data="biotagExplorer()">

    {{-- HERO BIOTAG BY YOTA + OVERLAY GRADIENT & LOGO BESAR --}}
    <section class="bg-[#04211b] text-white pt-28 sm:pt-36 pb-16 sm:pb-24 relative overflow-hidden">
        <img src="{{ asset('image/ai-biotag-hero.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-20 scale-105 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-[#04211b]/95 via-[#052c24]/88 to-[#144D29]/75 pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
                <div class="inline-flex items-center gap-4 px-5 py-3 rounded-3xl bg-white/10 border border-white/20 backdrop-blur-md shadow-xl">
                    <img src="{{ asset('image/logo-biotag.png') }}" alt="BioTag by Yota" class="h-16 sm:h-20 w-auto rounded-2xl bg-white px-3 py-1.5 object-contain shadow-md">
                    <div class="text-left leading-tight">
                        <span class="block text-[11px] font-black uppercase tracking-widest text-[#BEF264]">The Community Space by YOTA</span>
                        <span class="block text-base sm:text-lg font-black text-white mt-0.5">BioTag by Yota</span>
                        <span class="block text-[11px] text-emerald-100/80">Geo-Tagging Titik Pohon &amp; Konservasi</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach([13, 15, 11, 17] as $sdgNum)
                        <a href="{{ url('/sdgs') }}" title="SDG {{ $sdgNum }}" class="rounded-xl bg-white/10 p-1 border border-white/15 hover:scale-105 hover:border-[#BEF264] transition">
                            <img src="{{ asset('image/sdgs/sdg-' . $sdgNum . '.png') }}" alt="SDG {{ $sdgNum }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-lg object-contain">
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#BEF264]/15 border border-[#BEF264]/40 text-[#BEF264] text-xs font-extrabold uppercase tracking-wider">
                        Geo-Tagging Titik Pohon &amp; Biodiversitas
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.12]">
                        Setiap Pohon Terdata, <span class="text-[#BEF264]">Mata Air &amp; Hutan Terjaga</span>.
                    </h1>
                    <p class="text-sm sm:text-base text-emerald-100/85 leading-relaxed max-w-2xl">
                        <strong>BioTag by YOTA</strong> adalah sistem pemetaan titik pohon berbasis koordinat GPS, penandaan QR konservasi, dan pemantauan pertumbuhan tanaman di kawasan sumber mata air, hutan lindung, serta lahan agroforestri mitra <strong>RUMA</strong>.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="https://form.siyota.or.id/f/registrasi-kolaborasi-biotag" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-white hover:-translate-y-0.5 transition shadow-lg">
                            <span>Daftar Kolaborasi Tanam &amp; Pemetaan</span>
                            <span>↗</span>
                        </a>
                        <a href="#simulasi-biotag"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                            <span>Jelajahi Titik Pohon →</span>
                        </a>
                        <a href="{{ route('public.ruma') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                            <span>Lihat Program RUMA</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="col-span-2 rounded-3xl overflow-hidden border border-white/15 shadow-2xl aspect-[16/9] relative group">
                        <img src="{{ asset('image/ai-biotag-hero.jpg') }}" alt="Ilustrasi BioTag Geo-Tagging Titik Pohon & Sumber Mata Air" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#052c24]/85 via-transparent to-transparent flex items-end p-4">
                            <span class="text-xs font-bold text-[#BEF264]">180+ Titik Pohon Tertanam &amp; Terpantau</span>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-white p-4 flex flex-col justify-between items-center text-center">
                        <img src="{{ asset('image/logo-biotag.png') }}" alt="Logo BioTag by Yota" class="h-14 w-auto object-contain">
                        <p class="text-[11px] font-extrabold text-[#052c24] mt-1">Tree Geo-Tagging</p>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-white/10 p-4 flex flex-col justify-between">
                        <span class="text-2xl font-black text-[#BEF264]">GPS + QR</span>
                        <p class="text-[11px] text-emerald-100/85">Terintegrasi ke YOTA OS &amp; Transparansi Dampak</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTERAKTIF FITUR BIOTAG --}}
    <section class="py-16 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Bagaimana BioTag Bekerja</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Sistem Pemantauan Konservasi Terukur</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach(['Geo-Tagging Pohon', 'Identitas QR Tag', 'Pantau Mata Air', 'Sinkron YOTA OS'] as $fIdx => $fLabel)
                        <button type="button" @click="activeFeature = {{ $fIdx }}"
                                :class="activeFeature === {{ $fIdx }} ? 'bg-[#052c24] text-[#BEF264] border-[#052c24]' : 'bg-[#F4F6F4] text-slate-700 border-slate-200'"
                                class="px-4 py-2 rounded-full border text-xs font-extrabold transition">
                            {{ $fLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            @php
                $features = [
                    ['Geo-Tagging Titik Pohon (GPS)', 'Setiap bibit atau pohon pelindung yang ditanam dicatat koordinat lintang dan bujurnya secara akurat agar tidak fiktif dan mudah diverifikasi di lapangan.', ['Koordinat GPS Presisi', 'Data Jenis & Tanggal Tanam', 'Nama Relawan / Kelompok Penanam']],
                    ['Penandaan Tag & Riwayat Tumbuh', 'Pohon dilengkapi kode identifikasi unik (ID Tag) untuk mencatat perkembangan tinggi, diameter batang, serta kondisi kesehatan secara berkala.', ['ID Pohon Unik', 'Log Monitoring Berkala', 'Foto Kondisi Terbaru']],
                    ['Perlindungan Kawasan Sumber Mata Air', 'Memfokuskan penanaman dan pemantauan pada zona tangkapan air (catchment area), hulu sungai, serta lahan rawan longsor bersama kelompok lokal.', ['Zona Mata Air Hulu', 'Mitigasi Erosi & Longsor', 'Konservasi Flora Lokal']],
                    ['Terintegrasi dengan YOTA OS & Transparansi', 'Data titik pohon dan proyek konservasi langsung terhubung dengan sistem manajemen YOTA OS dan ditampilkan pada halaman Transparansi Dampak.', ['Audit Jejak Karbon', 'Laporan Terbuka ke Donatur', 'Sinkronisasi Program RUMA']],
                ];
            @endphp

            <div class="rounded-3xl bg-[#F4F6F4] border border-slate-200/80 p-6 sm:p-8">
                @foreach($features as $fIdx => [$fTitle, $fDesc, $fPoints])
                    <div x-show="activeFeature === {{ $fIdx }}" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-3">
                            <h3 class="text-2xl font-black text-[#052c24]">{{ $fTitle }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $fDesc }}</p>
                        </div>
                        <div class="lg:col-span-5 space-y-2.5">
                            @foreach($fPoints as $pt)
                                <div class="rounded-2xl bg-white border border-slate-200 p-4 flex items-center gap-3">
                                    <span class="w-6 h-6 rounded-lg bg-[#BEF264] text-[#052c24] flex items-center justify-center text-xs font-black shrink-0">✓</span>
                                    <span class="text-xs font-bold text-[#052c24]">{{ $pt }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- INTERAKTIF PETA ZONA & INSPEKTOR TITIK POHON BIOTAG --}}
    <section id="simulasi-biotag" class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Simulasi Peta Zona &amp; Titik Lapangan</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Peta Interaktif Zona &amp; Titik Pohon BioTag</h2>
                <p class="text-xs text-slate-600 mt-1">Klik salah satu zona kawasan pada peta untuk masuk, lalu klik titik pohon untuk melihat foto identitas, koordinat, kondisi kesehatan, dan unsur hara zona.</p>
            </div>
            <div x-show="activeZoneId !== null" x-cloak>
                <button type="button" @click="backToZones()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-[#052c24] hover:border-[#144D29] shadow-xs transition">
                    <span>← Kembali ke Peta Zona Kawasan</span>
                </button>
            </div>
        </div>

        {{-- LEVEL 1: PETA ZONA KAWASAN (SATELIT REALISTIS TANPA LABEL NAMA TEMPAT) --}}
        <div x-show="activeZoneId === null" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 rounded-3xl bg-[#04211b] border border-emerald-900/40 p-5 sm:p-6 text-white shadow-xl relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-[#BEF264] text-[10px] font-black uppercase tracking-wider">Peta Satelit Zona Kawasan</span>
                    <span class="text-[11px] text-emerald-100/75">Klik Area Zona untuk Masuk</span>
                </div>

                <div x-ref="zoneMapContainer" class="relative z-10 rounded-2xl border border-white/15 overflow-hidden h-[340px] sm:h-[400px] bg-[#062b23]"></div>
            </div>

            {{-- DAFTAR ZONA KAWASAN --}}
            <div class="lg:col-span-5 space-y-3.5">
                <template x-for="zone in zones" :key="zone.id">
                    <button type="button" @click="enterZone(zone.id)"
                            class="w-full rounded-2xl bg-white border border-slate-200 hover:border-[#144D29] p-5 text-left transition shadow-xs hover:shadow-md flex flex-col gap-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="px-2.5 py-0.5 rounded-md bg-emerald-50 text-[#144D29] text-[10px] font-black uppercase" x-text="zone.code"></span>
                            <span class="text-[11px] font-bold text-emerald-700" x-text="zone.elevation"></span>
                        </div>
                        <div>
                            <h3 class="text-base font-black text-[#052c24]" x-text="zone.name"></h3>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed" x-text="zone.summary"></p>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-[11px] font-extrabold text-[#144D29]">
                            <span x-text="zone.trees.length + ' Titik Pohon Terdata'"></span>
                            <span>Masuk ke Zona →</span>
                        </div>
                    </button>
                </template>
            </div>
        </div>

        {{-- LEVEL 2: DALAM ZONA (PETA TITIK POHON + INFO ZONA + DETAIL TITIK) --}}
        <div x-show="activeZoneId !== null" x-cloak x-transition class="space-y-6">
            <template x-if="currentZone">
                <div class="space-y-6">
                    {{-- PANEL INFORMASI ZONA (KETINGGIAN & RATA-RATA UNSUR HARA TANAH) --}}
                    <div class="rounded-3xl bg-white border border-slate-200 p-6 shadow-xs space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-100 pb-4">
                            <div>
                                <span class="px-2.5 py-0.5 rounded bg-emerald-100 text-[#144D29] text-[10px] font-black uppercase" x-text="currentZone.code"></span>
                                <h3 class="text-xl sm:text-2xl font-black text-[#052c24] mt-1" x-text="currentZone.name"></h3>
                                <p class="text-xs text-slate-600 mt-0.5" x-text="currentZone.summary"></p>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <div class="rounded-2xl bg-[#F4F6F4] px-4 py-2.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Ketinggian Zona</p>
                                    <p class="text-sm font-black text-[#052c24]" x-text="currentZone.elevation"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F4F6F4] px-4 py-2.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Kemiringan Lereng</p>
                                    <p class="text-sm font-black text-[#052c24]" x-text="currentZone.slope"></p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <p class="text-[11px] font-black uppercase tracking-widest text-emerald-700 mb-3">Rata-Rata Unsur Hara &amp; Kondisi Tanah Zona</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
                                <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">pH Tanah</p>
                                    <p class="font-extrabold text-[#052c24] mt-1" x-text="currentZone.soil.ph"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Nitrogen (N)</p>
                                    <p class="font-extrabold text-[#052c24] mt-1" x-text="currentZone.soil.nitrogen"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Fosfor (P)</p>
                                    <p class="font-extrabold text-[#052c24] mt-1" x-text="currentZone.soil.phosphorus"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Kalium (K)</p>
                                    <p class="font-extrabold text-[#052c24] mt-1" x-text="currentZone.soil.kalium"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Bahan Organik</p>
                                    <p class="font-extrabold text-[#052c24] mt-1" x-text="currentZone.soil.organic"></p>
                                </div>
                                <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                    <p class="text-[10px] font-bold uppercase text-slate-400">Kelembapan</p>
                                    <p class="font-extrabold text-[#144D29] mt-1" x-text="currentZone.soil.moisture"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- PETA TITIK POHON DI DALAM ZONA + DETAIL TITIK POHON --}}
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                        <div class="lg:col-span-6 rounded-3xl bg-[#04211b] text-white p-5 sm:p-6 shadow-xl space-y-4">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-black text-[#BEF264]">Peta Titik Pohon (<span x-text="currentZone.code"></span>)</span>
                                <span class="text-[11px] text-emerald-100/80">Klik pin pohon untuk detail</span>
                            </div>

                            <div x-ref="treeMapContainer" class="relative z-10 rounded-2xl border border-white/15 h-[320px] sm:h-[360px] overflow-hidden bg-[#07352b]"></div>

                            <div class="flex flex-wrap gap-2">
                                <template x-for="tree in currentZone.trees" :key="'btn-' + tree.id">
                                    <button type="button" @click="selectTree(tree.id)"
                                            :class="activeTreeId === tree.id ? 'bg-[#BEF264] text-[#052c24]' : 'bg-white/10 text-white hover:bg-white/20'"
                                            class="px-3 py-1.5 rounded-xl text-[11px] font-bold transition" x-text="tree.id + ' · ' + tree.species">
                                    </button>
                                </template>
                            </div>
                        </div>

                        {{-- DETAIL TITIK POHON (FOTO IDENTITAS, KOORDINAT, TERAKHIR DICEK, KESEHATAN) --}}
                        <div class="lg:col-span-6 rounded-3xl bg-white border border-slate-200 p-6 shadow-xs">
                            <template x-if="currentTree">
                                <div class="space-y-5">
                                    <div class="relative rounded-2xl overflow-hidden aspect-[16/9] border border-slate-200">
                                        <img :src="currentTree.photo" :alt="currentTree.species" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-t from-[#052c24]/90 via-transparent to-transparent flex items-end justify-between p-4">
                                            <div>
                                                <span class="inline-block px-2.5 py-0.5 rounded bg-[#BEF264] text-[#052c24] text-[10px] font-black" x-text="currentTree.id"></span>
                                                <h4 class="text-base sm:text-lg font-black text-white mt-1" x-text="currentTree.species"></h4>
                                            </div>
                                            <span class="px-3 py-1 rounded-full text-[11px] font-extrabold bg-white text-[#052c24]" x-text="currentTree.health"></span>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-2 gap-3 text-xs">
                                        <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                            <p class="text-[10px] font-bold uppercase text-slate-400">Koordinat GPS</p>
                                            <p class="font-mono font-extrabold text-[#144D29] mt-1" x-text="currentTree.coords"></p>
                                        </div>
                                        <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                            <p class="text-[10px] font-bold uppercase text-slate-400">Terakhir Dicek</p>
                                            <p class="font-extrabold text-[#052c24] mt-1" x-text="currentTree.lastChecked"></p>
                                        </div>
                                        <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                            <p class="text-[10px] font-bold uppercase text-slate-400">Kesehatan Pohon</p>
                                            <p class="font-extrabold text-emerald-700 mt-1" x-text="currentTree.health + ' (' + currentTree.healthScore + '%)'"></p>
                                        </div>
                                        <div class="rounded-2xl bg-[#F4F6F4] p-3.5">
                                            <p class="text-[10px] font-bold uppercase text-slate-400">Tinggi &amp; Batang</p>
                                            <p class="font-extrabold text-[#052c24] mt-1" x-text="currentTree.height + ' · Ø ' + currentTree.diameter"></p>
                                        </div>
                                    </div>

                                    <div class="rounded-2xl bg-emerald-50/70 border border-emerald-200/80 p-4 text-xs">
                                        <p class="text-[10px] font-black uppercase text-emerald-800">Catatan Monitoring Terakhir (<span x-text="'Tanam: ' + currentTree.planted"></span>)</p>
                                        <p class="text-slate-700 mt-1 leading-relaxed" x-text="currentTree.note"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    @include('public.partials.subprogram-sdgs', ['sdgs' => [13, 15, 11, 17]])

</div>
@endsection
