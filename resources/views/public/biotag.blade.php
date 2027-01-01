@extends('public.layouts.app')

@section('title', 'BioTag by YOTA — Pemetaan Titik Pohon & Konservasi | SIYOTA.OR.ID')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]"
     x-data="{
        activeFeature: 0,
        activeZoneId: null,
        activeTreeId: 'BT-ZA-001',
        zones: [
            {
                id: 'zona-a',
                code: 'ZONA A',
                name: 'Zona Penyangga Mata Air',
                elevation: '1.150 – 1.290 mdpl',
                slope: '18° – 25° (Sedang)',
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
                    { id: 'BT-ZA-001', species: 'Pohon Endemik Penyerap Air', planted: '14 Jan 2026', height: '245 cm', diameter: '6.4 cm', coords: '-7.3812, 107.4981', lastChecked: '28 Des 2026', health: 'Sangat Sehat', healthScore: 96, healthColor: 'emerald', x: 28, y: 38, photo: '{{ asset('image/ai-biotag-hero.jpg') }}', note: 'Tajuk daun rimbun, perakaran kuat menahan resapan air.' },
                    { id: 'BT-ZA-002', species: 'Bambu Konservasi Hulu', planted: '20 Feb 2026', height: '380 cm', diameter: '8.1 cm', coords: '-7.3819, 107.4987', lastChecked: '26 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 92, healthColor: 'emerald', x: 64, y: 32, photo: '{{ asset('image/ai-ruma-hero.jpg') }}', note: 'Rumpun mulai melebar, efektif mengikat tanah di tepi alur air.' },
                    { id: 'BT-ZA-003', species: 'Suren Pelindung Kanopi', planted: '05 Mar 2026', height: '190 cm', diameter: '4.2 cm', coords: '-7.3825, 107.4979', lastChecked: '22 Des 2026', health: 'Pantau Hama Ringan', healthScore: 78, healthColor: 'amber', x: 48, y: 68, photo: '{{ asset('image/ai-biotag-hero.jpg') }}', note: 'Pertumbuhan batang baik, perlu pembersihan gulma di sekitar pangkal.' }
                ]
            },
            {
                id: 'zona-b',
                code: 'ZONA B',
                name: 'Zona Konservasi Lereng',
                elevation: '980 – 1.140 mdpl',
                slope: '28° – 38° (Curam)',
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
                    { id: 'BT-ZB-011', species: 'Bambu Tali Penahan Tebing', planted: '10 Feb 2026', height: '320 cm', diameter: '7.0 cm', coords: '-7.3904, 107.5012', lastChecked: '29 Des 2026', health: 'Sehat · Akar Kuat', healthScore: 94, healthColor: 'emerald', x: 35, y: 45, photo: '{{ asset('image/ai-ruma-hero.jpg') }}', note: 'Struktur akar serabut padat menahan limpasan air hujan.' },
                    { id: 'BT-ZB-012', species: 'Kaliandra Penstabil Tanah', planted: '18 Mar 2026', height: '215 cm', diameter: '4.9 cm', coords: '-7.3910, 107.5018', lastChecked: '24 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 89, healthColor: 'emerald', x: 70, y: 55, photo: '{{ asset('image/ai-biotag-hero.jpg') }}', note: 'Bintil akar pengikat nitrogen berkembang sangat baik.' }
                ]
            },
            {
                id: 'zona-c',
                code: 'ZONA C',
                name: 'Zona Agroforestri Produktif',
                elevation: '820 – 970 mdpl',
                slope: '10° – 16° (Landai)',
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
                    { id: 'BT-ZC-021', species: 'Kopi Arabika Naungan', planted: '02 Jan 2026', height: '165 cm', diameter: '3.8 cm', coords: '-7.4015, 107.5103', lastChecked: '30 Des 2026', health: 'Sangat Sehat · Berbunga', healthScore: 97, healthColor: 'emerald', x: 32, y: 58, photo: '{{ asset('image/ai-ruma-hero.jpg') }}', note: 'Mulai memasuki fase generatif dengan naungan optimal 45%.' },
                    { id: 'BT-ZC-022', species: 'Alpukat Pelindung Tajuk', planted: '12 Feb 2026', height: '230 cm', diameter: '5.6 cm', coords: '-7.4021, 107.5110', lastChecked: '27 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 91, healthColor: 'emerald', x: 66, y: 38, photo: '{{ asset('image/ai-biotag-hero.jpg') }}', note: 'Cabang primer simetris dan bebas serangan hama batang.' }
                ]
            }
        ],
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
            }
        }
     }">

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
                <button type="button" @click="activeZoneId = null"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-[#052c24] hover:border-[#144D29] shadow-xs transition">
                    <span>← Kembali ke Peta Zona Kawasan</span>
                </button>
            </div>
        </div>

        {{-- LEVEL 1: PETA ZONA KAWASAN --}}
        <div x-show="activeZoneId === null" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            <div class="lg:col-span-7 rounded-3xl bg-[#04211b] border border-emerald-900/40 p-5 sm:p-6 text-white shadow-xl relative overflow-hidden">
                <div class="flex items-center justify-between mb-4">
                    <span class="px-3 py-1 rounded-full bg-white/10 text-[#BEF264] text-[10px] font-black uppercase tracking-wider">Peta Topografi Zona Kawasan</span>
                    <span class="text-[11px] text-emerald-100/75">Klik Zona untuk Masuk</span>
                </div>

                {{-- SVG PETA KAWASAN INTERAKTIF --}}
                <div class="relative rounded-2xl bg-[#062b23] border border-white/10 overflow-hidden aspect-[16/10]">
                    <svg viewBox="0 0 800 500" class="w-full h-full">
                        {{-- Garis kontur topografi --}}
                        <path d="M0,120 Q200,80 400,130 T800,100" fill="none" stroke="rgba(190,242,100,0.12)" stroke-width="1.5"/>
                        <path d="M0,220 Q220,170 430,240 T800,190" fill="none" stroke="rgba(190,242,100,0.12)" stroke-width="1.5"/>
                        <path d="M0,330 Q260,290 480,350 T800,310" fill="none" stroke="rgba(190,242,100,0.12)" stroke-width="1.5"/>
                        <path d="M120,0 Q180,250 140,500" fill="none" stroke="rgba(56,189,248,0.22)" stroke-width="3" stroke-dasharray="6 6"/>

                        {{-- Zona A --}}
                        <g @click="enterZone('zona-a')" class="cursor-pointer group">
                            <path d="M60,70 L320,55 L350,235 L95,250 Z" fill="rgba(190,242,100,0.18)" stroke="#BEF264" stroke-width="2.5" class="group-hover:fill-[rgba(190,242,100,0.32)] transition"/>
                            <circle cx="155" cy="140" r="6" fill="#BEF264"/>
                            <circle cx="235" cy="120" r="6" fill="#BEF264"/>
                            <circle cx="205" cy="195" r="6" fill="#BEF264"/>
                            <text x="115" y="105" fill="#FFFFFF" font-size="15" font-weight="800">ZONA A · Mata Air</text>
                            <text x="115" y="228" fill="#BEF264" font-size="12" font-weight="700">3 Titik Pohon · Klik Masuk →</text>
                        </g>

                        {{-- Zona B --}}
                        <g @click="enterZone('zona-b')" class="cursor-pointer group">
                            <path d="M390,75 L730,90 L705,275 L375,245 Z" fill="rgba(52,211,153,0.16)" stroke="#34D399" stroke-width="2.5" class="group-hover:fill-[rgba(52,211,153,0.30)] transition"/>
                            <circle cx="490" cy="160" r="6" fill="#34D399"/>
                            <circle cx="615" cy="180" r="6" fill="#34D399"/>
                            <text x="425" y="120" fill="#FFFFFF" font-size="15" font-weight="800">ZONA B · Lereng Konservasi</text>
                            <text x="425" y="228" fill="#6EE7B7" font-size="12" font-weight="700">2 Titik Pohon · Klik Masuk →</text>
                        </g>

                        {{-- Zona C --}}
                        <g @click="enterZone('zona-c')" class="cursor-pointer group">
                            <path d="M130,285 L645,295 L685,445 L100,435 Z" fill="rgba(163,230,53,0.15)" stroke="#A3E635" stroke-width="2.5" class="group-hover:fill-[rgba(163,230,53,0.28)] transition"/>
                            <circle cx="290" cy="365" r="6" fill="#A3E635"/>
                            <circle cx="485" cy="350" r="6" fill="#A3E635"/>
                            <text x="165" y="330" fill="#FFFFFF" font-size="15" font-weight="800">ZONA C · Agroforestri Produktif</text>
                            <text x="165" y="415" fill="#BEF264" font-size="12" font-weight="700">2 Titik Pohon · Klik Masuk →</text>
                        </g>
                    </svg>
                </div>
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

                            <div class="relative rounded-2xl bg-[#07352b] border border-white/15 aspect-[4/3] overflow-hidden">
                                {{-- Grid & Kontur Zona --}}
                                <svg viewBox="0 0 400 300" class="absolute inset-0 w-full h-full pointer-events-none">
                                    <path d="M0,75 Q120,45 250,90 T400,65" fill="none" stroke="rgba(190,242,100,0.16)" stroke-width="1.5"/>
                                    <path d="M0,165 Q140,130 270,180 T400,150" fill="none" stroke="rgba(190,242,100,0.16)" stroke-width="1.5"/>
                                    <path d="M0,245 Q160,220 290,255 T400,235" fill="none" stroke="rgba(190,242,100,0.16)" stroke-width="1.5"/>
                                </svg>

                                {{-- Pin Titik Pohon --}}
                                <template x-for="tree in currentZone.trees" :key="tree.id">
                                    <button type="button" @click="activeTreeId = tree.id"
                                            :style="`left: ${tree.x}%; top: ${tree.y}%;`"
                                            class="absolute -translate-x-1/2 -translate-y-1/2 group focus:outline-none">
                                        <span class="flex items-center gap-1.5 px-2.5 py-1.5 rounded-full text-[10px] font-black shadow-lg transition"
                                              :class="activeTreeId === tree.id ? 'bg-[#BEF264] text-[#052c24] scale-110 ring-4 ring-[#BEF264]/35' : 'bg-white text-[#052c24] hover:bg-[#BEF264]'">
                                            <span class="w-2 h-2 rounded-full" :class="tree.healthColor === 'emerald' ? 'bg-emerald-600' : 'bg-amber-500'"></span>
                                            <span x-text="tree.id"></span>
                                        </span>
                                    </button>
                                </template>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <template x-for="tree in currentZone.trees" :key="'btn-' + tree.id">
                                    <button type="button" @click="activeTreeId = tree.id"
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
