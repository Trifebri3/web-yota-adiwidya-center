@extends('public.layouts.app')

@section('title', 'YOTA BioTag — Connecting Trees, Technology, People & Planet | SIYOTA.OR.ID')
@section('seo_description', 'YOTA BioTag adalah ekosistem pengelolaan konservasi berbasis sains, identitas digital pohon (QR/NFC), pemetaan geospasial, partisipasi komunitas, dan peluang ekonomi hijau.')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

<style>
    .biotag-contour {
        background-image: radial-gradient(circle at 20% 20%, rgba(184, 219, 118, 0.08) 0%, transparent 45%),
                          repeating-radial-gradient(circle at 80% 30%, rgba(23, 60, 44, 0.04) 0, rgba(23, 60, 44, 0.04) 1px, transparent 1px, transparent 28px);
    }
    @keyframes scanBeam {
        0%, 100% { transform: translateY(0%); opacity: 0.85; }
        50% { transform: translateY(180%); opacity: 0.35; }
    }
    .biotag-scan-line {
        animation: scanBeam 2.8s ease-in-out infinite;
    }
    @media (prefers-reduced-motion: reduce) {
        .biotag-scan-line { animation: none; }
    }
</style>

<script>
function biotagExperience() {
    return {
        activeHotspot: 0,
        activePillar: 0,
        activePhase: 0,
        activePassport: 0,
        activeMapLayer: 'zones',
        activeZoneId: null,
        activeTreeId: 'BT-KP-001',
        carbonYear: 5,
        zoneMap: null,
        treeMap: null,
        hotspots: [
            {
                id: 0,
                label: 'Tajuk & Fotosintesis',
                tag: 'Kanopi',
                x: '50%',
                y: '22%',
                title: 'Serapan Karbon & Mikroklimat',
                desc: 'Daun menyerap karbon dioksida melalui fotosintesis, menurunkan suhu permukaan tanah, dan menjaga kelembapan udara di sekitar kawasan.'
            },
            {
                id: 1,
                label: 'Identitas Non-Invasif',
                tag: 'BioTag QR/NFC',
                x: '49%',
                y: '52%',
                title: 'Tag Aman Tanpa Melukai Batang',
                desc: 'Dipasang dengan tali fleksibel yang mengikuti pertumbuhan diameter batang. Tidak dipaku dan tidak menghambat aliran nutrisi pohon.'
            },
            {
                id: 2,
                label: 'Akar & Lapisan Tanah',
                tag: 'Zona Tanah',
                x: '50%',
                y: '80%',
                title: 'Resapan Air & Unsur Hara',
                desc: 'Perakaran mengikat tanah agar tidak longsor, membantu air hujan meresap ke cadangan air tanah, serta menjaga kesuburan mikroba.'
            }
        ],
        pillars: [
            { num: '01', title: 'Digital Tree Identity', short: 'Identitas unik tiap pohon', desc: 'Setiap pohon yang ditanam dicatat dengan kode QR atau NFC khusus sehingga riwayatnya jelas, tidak fiktif, dan mudah dikenali.' },
            { num: '02', title: 'Science-Based Conservation', short: 'Berbasis kajian ilmiah', desc: 'Pemilihan lokasi, jenis pohon, dan jarak tanam didasarkan pada data tanah, iklim lokal, dan kebutuhan ekosistem setempat.' },
            { num: '03', title: 'Remote Conservation Monitoring', short: 'Pantau kawasan jarak jauh', desc: 'Kondisi kawasan dapat dipantau lewat dashboard geospasial, foto lapangan berkala, citra satelit, drone, maupun sensor jika tersedia.' },
            { num: '04', title: 'Community-Based Conservation', short: 'Dikelola bersama warga', desc: 'Kelompok masyarakat, relawan, mahasiswa, dan pemuda menjadi penjaga langsung kawasan konservasi dengan peran yang tercatat.' },
            { num: '05', title: 'Green Economy & Green Jobs', short: 'Membuka peluang ekonomi hijau', desc: 'Mendorong lahirnya keahlian dan usaha baru di bidang pembibitan, perawatan pohon, pemetaan GIS, hingga hasil hutan bukan kayu.' },
            { num: '06', title: 'Carbon & Environmental Tracking', short: 'Estimasi dampak terukur', desc: 'Pertumbuhan batang dan tinggi pohon dihitung dengan persamaan alometrik dan acuan IPCC untuk memperkirakan simpanan biomassa dan karbon.' }
        ],
        phases: [
            { code: 'Phase 01', title: 'Site Assessment', desc: 'Mengenali kondisi awal lahan sebelum menanam agar program tepat sasaran.', points: ['Kajian lokasi & batas kawasan', 'Identifikasi penggunaan lahan eksisting', 'Pemetaan topografi & kemiringan', 'Identifikasi risiko lingkungan & vegetasi awal'] },
            { code: 'Phase 02', title: 'Environmental & Soil Assessment', desc: 'Memeriksa kualitas tanah dan lingkungan sebagai dasar ilmiah.', points: ['Analisis iklim lokal & curah hujan', 'Pengujian pH, unsur hara, & kelembapan tanah', 'Pengukuran daya serap air (infiltrasi)', 'Pemetaan biodiversitas & baseline awal'] },
            { code: 'Phase 03', title: 'Conservation Planning', desc: 'Merancang jenis tanaman dan zona agar fungsi ekologis dan ekonomi seimbang.', points: ['Pemilihan spesies berbasis literatur ilmiah', 'Klasifikasi pohon pangan, kayu, & konservasi', 'Pemetaan kesesuaian lahan & zonasi', 'Penentuan target ekologis jangka panjang'] },
            { code: 'Phase 04', title: 'Nursery & Preparation', desc: 'Menyiapkan bibit sehat sekaligus membekali kelompok pengelola.', points: ['Pengadaan & pengembangan bibit lokal', 'Pelibatan kelompok masyarakat & pemuda', 'Pelatihan teknis penanaman & perawatan', 'Penyiapan identitas digital pohon (QR/NFC)'] },
            { code: 'Phase 05', title: 'Planting & BioTag Installation', desc: 'Menanam di titik yang tepat dan mencatat data kelahiran pohon ke sistem.', points: ['Penanaman sesuai hasil kajian zona', 'Registrasi pohon ke database YOTA OS', 'Pemasangan QR Code / NFC Tag yang aman', 'Geotagging titik & dokumentasi foto awal'] },
            { code: 'Phase 06', title: 'Monitoring & Maintenance', desc: 'Merawat dan memantau pohon secara rutin agar tingkat hidupnya tinggi.', points: ['Pemantauan kesehatan daun & batang', 'Pengukuran tinggi dan diameter berkala', 'Penyulaman jika ada bibit gagal tumbuh', 'Pembaruan data lapangan & pantauan jarak jauh'] },
            { code: 'Phase 07', title: 'Environmental Impact Tracking', desc: 'Mengukur perubahan nyata pada vegetasi, keanekaragaman hayati, dan warga.', points: ['Estimasi biomassa & simpanan karbon', 'Evaluasi tingkat kelangsungan hidup pohon', 'Pemantauan tutupan vegetasi & biodiversitas', 'Pengukuran dampak sosial dan ekonomi lokal'] },
            { code: 'Phase 08', title: 'Tree Adoption (Coming Soon)', desc: 'Membuka ruang bagi individu, komunitas, dan mitra mendukung perawatan pohon.', points: ['Adopsi pohon individu & kelompok komunitas', 'Dukungan kawasan konservasi oleh mitra', 'Laporan perkembangan pohon secara berkala', 'Transparansi dana (aktif setelah sistem siap)'] }
        ],
        passports: [
            {
                id: 'BT-KP-001',
                localName: 'Rasamala',
                scientificName: 'Altingia excelsa',
                category: 'Pohon Konservasi & Penyerap Air',
                seedOrigin: 'Pembibitan Komunitas Lokal (Simulasi)',
                plantedAt: '18 Nov 2026',
                location: 'Zona A — Penyangga Hulu (Demo Data)',
                coords: '-6.90120, 107.76840',
                soil: 'pH 6.3 · Lempung Berhumus · Kelembapan 72%',
                height: '245 cm',
                diameter: '6.4 cm',
                health: 'Sehat · Tumbuh Aktif',
                growthHistory: 'Nov 2026: 120 cm → Des 2026: 245 cm (Demo)',
                biomass: '14.2 kg (Estimasi Demo)',
                carbon: '6.7 kg C / ~24.5 kg CO₂e (Estimasi Demo)',
                guardian: 'Kelompok Penjaga Zona A (Demo)',
                maintenance: 'Pembersihan gulma & cek ajir (20 Des 2026)',
                adoption: 'Coming Soon',
                updatedAt: '28 Des 2026',
                photo: '{{ asset('image/biotag-tree-1.jpg') }}'
            },
            {
                id: 'BT-KP-014',
                localName: 'Bambu Tali Konservasi',
                scientificName: 'Gigantochloa apus',
                category: 'Tanaman Penahan Lereng',
                seedOrigin: 'Rumpun Induk Lokal (Simulasi)',
                plantedAt: '22 Nov 2026',
                location: 'Zona B — Lereng Penahan Erosi (Demo Data)',
                coords: '-6.90260, 107.77120',
                soil: 'pH 5.9 · Tanah Liat Berpasir · Kelembapan 64%',
                height: '320 cm',
                diameter: '7.0 cm',
                health: 'Sehat · Perakaran Kuat',
                growthHistory: 'Nov 2026: 180 cm → Des 2026: 320 cm (Demo)',
                biomass: '19.8 kg (Estimasi Demo)',
                carbon: '9.3 kg C / ~34.1 kg CO₂e (Estimasi Demo)',
                guardian: 'Kelompok Penjaga Zona B (Demo)',
                maintenance: 'Penambahan mulsa organik (24 Des 2026)',
                adoption: 'Coming Soon',
                updatedAt: '29 Des 2026',
                photo: '{{ asset('image/biotag-tree-2.jpg') }}'
            },
            {
                id: 'BT-KP-029',
                localName: 'Kopi Arabika Naungan',
                scientificName: 'Coffea arabica',
                category: 'Pohon Pangan & Agroforestri',
                seedOrigin: 'Kebun Bibit Kelompok Tani (Simulasi)',
                plantedAt: '10 Nov 2026',
                location: 'Zona C — Agroforestri Produktif (Demo Data)',
                coords: '-6.90410, 107.76950',
                soil: 'pH 6.4 · Kaya Bahan Organik · Kelembapan 69%',
                height: '165 cm',
                diameter: '3.8 cm',
                health: 'Sangat Sehat · Berbunga Awal',
                growthHistory: 'Nov 2026: 95 cm → Des 2026: 165 cm (Demo)',
                biomass: '6.8 kg (Estimasi Demo)',
                carbon: '3.2 kg C / ~11.7 kg CO₂e (Estimasi Demo)',
                guardian: 'Kelompok Agroforestri Muda (Demo)',
                maintenance: 'Pemangkasan cabang air & kompos (27 Des 2026)',
                adoption: 'Coming Soon',
                updatedAt: '30 Des 2026',
                photo: '{{ asset('image/biotag-tree-3.jpg') }}'
            }
        ],
        zones: [
            {
                id: 'zona-a',
                code: 'ZONA A',
                name: 'Zona Penyangga Hulu & Mata Air',
                elevation: '1.150 – 1.280 mdpl',
                slope: '18° – 25° (Sedang)',
                color: '#B8DB76',
                polygon: [[-6.9002, 107.7668], [-6.9002, 107.7702], [-6.9025, 107.7704], [-6.9026, 107.7666]],
                soil: { ph: '6.3 (Netral-Subur)', nitrogen: '0.42% (Tinggi)', phosphorus: '26 ppm (Optimal)', kalium: '210 ppm (Tinggi)', organic: '4.8%', moisture: '72%' },
                summary: 'Area tangkapan air dengan fokus pohon konservasi berakar dalam untuk menjaga resapan air.',
                trees: [
                    { id: 'BT-KP-001', species: 'Rasamala (Altingia excelsa)', lat: -6.9012, lng: 107.7684, coords: '-6.90120, 107.76840', lastChecked: '28 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 95, photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Tajuk daun rimbun, tag non-invasif aman, perakaran stabil.' },
                    { id: 'BT-KP-002', species: 'Puspa (Schima wallichii)', lat: -6.9018, lng: 107.7694, coords: '-6.90180, 107.76940', lastChecked: '26 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 91, photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Tunas baru bermunculan pasca musim hujan.' }
                ]
            },
            {
                id: 'zona-b',
                code: 'ZONA B',
                name: 'Zona Konservasi Lereng',
                elevation: '980 – 1.140 mdpl',
                slope: '28° – 36° (Curam)',
                color: '#819B69',
                polygon: [[-6.9004, 107.7708], [-6.9005, 107.7742], [-6.9029, 107.7740], [-6.9027, 107.7707]],
                soil: { ph: '5.9 (Agak Masam)', nitrogen: '0.34% (Sedang)', phosphorus: '19 ppm (Sedang)', kalium: '185 ppm (Cukup)', organic: '3.9%', moisture: '64%' },
                summary: 'Area penguatan tebing dengan bambu dan tanaman pengikat tanah untuk mencegah erosi.',
                trees: [
                    { id: 'BT-KP-014', species: 'Bambu Tali (Gigantochloa apus)', lat: -6.9016, lng: 107.7720, coords: '-6.90160, 107.77200', lastChecked: '29 Des 2026', health: 'Sehat · Perakaran Kuat', healthScore: 94, photo: '{{ asset('image/biotag-tree-2.jpg') }}', note: 'Akar serabut padat menahan limpasan air lereng.' },
                    { id: 'BT-KP-015', species: 'Kaliandra Penstabil Tanah', lat: -6.9022, lng: 107.7731, coords: '-6.90220, 107.77310', lastChecked: '24 Des 2026', health: 'Pantau Gulma', healthScore: 80, photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Dijadwalkan pembersihan gulma minggu depan.' }
                ]
            },
            {
                id: 'zona-c',
                code: 'ZONA C',
                name: 'Zona Agroforestri & Pohon Pangan',
                elevation: '860 – 970 mdpl',
                slope: '10° – 16° (Landai)',
                color: '#386641',
                polygon: [[-6.9030, 107.7672], [-6.9031, 107.7735], [-6.9052, 107.7732], [-6.9050, 107.7674]],
                soil: { ph: '6.4 (Ideal Produktif)', nitrogen: '0.45% (Tinggi)', phosphorus: '28 ppm (Tinggi)', kalium: '235 ppm (Tinggi)', organic: '5.2%', moisture: '69%' },
                summary: 'Kombinasi pohon pelindung dengan tanaman pangan bernilai ekonomi bagi kelompok pengelola.',
                trees: [
                    { id: 'BT-KP-029', species: 'Kopi Arabika Naungan', lat: -6.9041, lng: 107.7695, coords: '-6.90410, 107.76950', lastChecked: '30 Des 2026', health: 'Sangat Sehat · Berbunga', healthScore: 97, photo: '{{ asset('image/biotag-tree-3.jpg') }}', note: 'Naungan ideal 45%, bebas hama penggerek.' },
                    { id: 'BT-KP-030', species: 'Alpukat Pelindung Tajuk', lat: -6.9044, lng: 107.7718, coords: '-6.90440, 107.77180', lastChecked: '27 Des 2026', health: 'Sehat · Tumbuh Aktif', healthScore: 92, photo: '{{ asset('image/biotag-tree-1.jpg') }}', note: 'Cabang primer simetris dan daun hijau segar.' }
                ]
            }
        ],
        init() {
            this.$nextTick(() => this.initZoneMap());
        },
        initZoneMap() {
            if (this.zoneMap || !window.L || !this.$refs.zoneMapContainer) return;
            this.zoneMap = L.map(this.$refs.zoneMapContainer, { attributionControl: false, scrollWheelZoom: false }).setView([-6.9025, 107.7702], 16);
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }).addTo(this.zoneMap);
            const bounds = [];
            this.zones.forEach((zone) => {
                const poly = L.polygon(zone.polygon, { color: zone.color, weight: 2.5, fillColor: zone.color, fillOpacity: 0.26 }).addTo(this.zoneMap);
                poly.bindTooltip(`${zone.code} · ${zone.name} (${zone.trees.length} Titik Demo)`, { sticky: true });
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
            this.treeMap = L.map(this.$refs.treeMapContainer, { attributionControl: false, scrollWheelZoom: false });
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19 }).addTo(this.treeMap);
            const poly = L.polygon(zone.polygon, { color: zone.color, weight: 2.5, fillColor: zone.color, fillOpacity: 0.14 }).addTo(this.treeMap);
            this.treeMap.fitBounds(poly.getBounds(), { padding: [28, 28] });
            zone.trees.forEach((tree) => {
                const icon = L.divIcon({
                    className: 'biotag-pin-wrapper',
                    html: `<div style="background:#173C2C;color:#B8DB76;border:2px solid #B8DB76;padding:3px 8px;border-radius:9999px;font-size:10px;font-weight:800;white-space:nowrap;box-shadow:0 4px 12px rgba(0,0,0,0.45);">${tree.id}</div>`,
                    iconSize: [78, 24],
                    iconAnchor: [39, 12]
                });
                const marker = L.marker([tree.lat, tree.lng], { icon }).addTo(this.treeMap);
                marker.on('click', () => this.selectTree(tree.id));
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
        },
        get carbonSimulation() {
            const stages = {
                1: { height: '1.3 m', dbh: '2.1 cm', biomass: '2.4 kg', co2: '4.2 kg CO₂e', unc: '±25%', stage: 'Fase Bibit Awal — Fokus adaptasi akar.' },
                3: { height: '3.8 m', dbh: '6.8 cm', biomass: '18.5 kg', co2: '32.0 kg CO₂e', unc: '±20%', stage: 'Fase Pertumbuhan Aktif — Tajuk mulai menutup tanah.' },
                5: { height: '6.9 m', dbh: '12.4 cm', biomass: '64.0 kg', co2: '110.4 kg CO₂e', unc: '±18%', stage: 'Fase Pohon Muda — Penyerapan karbon meningkat cepat.' },
                10: { height: '13.5 m', dbh: '23.8 cm', biomass: '268.0 kg', co2: '462.3 kg CO₂e', unc: '±15%', stage: 'Fase Tegakan Dewasa — Penyimpanan karbon & mikroklimat stabil.' }
            };
            return stages[this.carbonYear] || stages[5];
        }
    };
}
</script>

<div class="bg-[#F6F5EF] text-[#202820] min-h-screen font-['Plus_Jakarta_Sans']" x-data="biotagExperience()">

    {{-- 1. CINEMATIC HERO EXPERIENCE --}}
    <section class="relative min-h-[88vh] flex items-end bg-[#173C2C] text-[#F6F5EF] pt-28 pb-16 sm:pb-24 overflow-hidden">
        <img src="{{ asset('image/biotag-hero-forest.jpg') }}" alt="Lanskap hutan tropis pegunungan Jawa Barat di pagi hari"
             class="absolute inset-0 w-full h-full object-cover opacity-55 scale-105">
        <div class="absolute inset-0 bg-gradient-to-t from-[#173C2C] via-[#173C2C]/70 to-[#173C2C]/35"></div>

        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10 w-full space-y-10">
            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-white/15 pb-6">
                <div class="flex items-center gap-4">
                    <img src="{{ asset('image/logo-biotag.png') }}" alt="Logo YOTA BioTag" class="h-14 sm:h-16 w-auto rounded-xl bg-white px-3 py-1.5 object-contain shadow-lg">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-[0.2em] text-[#B8DB76]">Living Intelligence · SIYOTA Ecosystem</span>
                        <span class="block text-sm sm:text-base font-extrabold text-white">YOTA BioTag — Connecting Trees, Technology, People &amp; Planet</span>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    @foreach([13, 15, 11, 17] as $sdgNum)
                        <a href="{{ url('/sdgs') }}" title="SDG {{ $sdgNum }}" class="rounded-lg bg-white/10 p-1 border border-white/15 hover:border-[#B8DB76] transition">
                            <img src="{{ asset('image/sdgs/sdg-' . $sdgNum . '.png') }}" alt="SDG {{ $sdgNum }}" class="w-9 h-9 sm:w-10 sm:h-10 rounded object-contain">
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-end">
                <div class="lg:col-span-8 space-y-5">
                    <p class="text-xs font-extrabold uppercase tracking-[0.22em] text-[#B8DB76]">
                        Every Tree Has an Identity. Every Action Creates Impact.
                    </p>
                    <h1 class="text-4xl sm:text-6xl font-black tracking-tight leading-[1.05] text-white">
                        Every Tree Has a Story.<br>
                        <span class="text-[#B8DB76]">Every Forest Has a Future.</span>
                    </h1>
                    <p class="text-base sm:text-lg text-[#F6F5EF]/90 max-w-2xl leading-relaxed">
                        Setiap pohon memiliki identitas, pertumbuhannya dapat dipantau secara terbuka, dan setiap aksi konservasi memberi dampak yang terukur—menghubungkan alam, riset ilmiah, teknologi digital, dan masyarakat.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="https://form.siyota.or.id/f/registrasi-kolaborasi-biotag" target="_blank" rel="noopener noreferrer"
                           class="px-6 py-3.5 rounded-xl bg-[#B8DB76] text-[#173C2C] text-xs font-black uppercase tracking-wider hover:bg-white transition shadow-lg">
                            Be Part of the Living Forest ↗
                        </a>
                        <a href="#living-tree"
                           class="px-5 py-3.5 rounded-xl border border-white/30 text-white text-xs font-bold hover:bg-white/10 transition">
                            Explore BioTag →
                        </a>
                        <a href="#tree-adoption"
                           class="px-5 py-3.5 rounded-xl border border-white/20 text-[#B8DB76] text-xs font-bold hover:bg-white/10 transition">
                            Adopt a Tree — Coming Soon
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-4 border-l border-[#B8DB76]/40 pl-5 space-y-3 text-xs text-[#F6F5EF]/85">
                    <p class="text-[10px] font-black uppercase tracking-widest text-[#B8DB76]">Lapisan Data Konseptual</p>
                    <div class="flex justify-between border-b border-white/10 pb-2">
                        <span>Pendekatan</span>
                        <span class="font-bold text-white">Sains + Komunitas + GIS</span>
                    </div>
                    <div class="flex justify-between border-b border-white/10 pb-2">
                        <span>Identifikasi Pohon</span>
                        <span class="font-bold text-white">QR Code / NFC (Non-Invasif)</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Rencana Pilot Project</span>
                        <span class="font-bold text-[#B8DB76]">Kiara Payung, Sumedang</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- VIDEO PENGENALAN YOTA BIOTAG --}}
    <section class="py-14 bg-[#173C2C] border-t border-white/10 text-[#F6F5EF]">
        <div class="max-w-5xl mx-auto px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#B8DB76]">Video Pengenalan Program</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-white mt-1">Mengenal Ekosistem YOTA BioTag</h2>
                </div>
                <a href="{{ asset('video/biotag-intro.mp4') }}" download="YOTA-BioTag-Intro.mp4"
                   class="px-4 py-2 rounded-lg border border-white/25 text-xs font-bold text-[#B8DB76] hover:bg-white/10 transition">
                    Unduh Video (MP4) ↓
                </a>
            </div>
            <div class="rounded-2xl overflow-hidden border border-white/15 bg-black shadow-2xl aspect-video">
                <video controls playsinline preload="metadata" poster="{{ asset('image/biotag-hero-forest.jpg') }}" class="w-full h-full object-cover">
                    <source src="{{ asset('video/biotag-intro.mp4') }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutaran video HTML5.
                </video>
            </div>
        </div>
    </section>

    {{-- 2. THE PROBLEM — WHY CONSERVATION NEEDS TO CHANGE --}}
    <section class="py-20 bg-white border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5 space-y-4">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">01 · Mengapa Konservasi Perlu Berubah</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C] leading-tight">
                    Menanam Pohon Tidak Cukup Berhenti di Acara Seremonial.
                </h2>
            </div>
            <div class="lg:col-span-7 space-y-6 text-sm sm:text-base text-[#202820]/80 leading-relaxed">
                <p>
                    Banyak gerakan tanam pohon ramai saat pembukaan, lalu terhenti begitu saja. Setelah bibit masuk ke tanah, sering kali tidak ada yang tahu apakah pohonnya masih hidup, dirawat, atau justru mati karena kurang air dan tertutup gulma.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2 border-t border-[#202820]/10">
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider text-[#8C735A] mb-2">Pola Lama</p>
                        <ul class="space-y-2 text-xs text-[#202820]/75">
                            <li>• Fokus hanya pada jumlah bibit yang ditanam di awal.</li>
                            <li>• Minim data jenis tanah, kesesuaian lahan, dan perawatan.</li>
                            <li>• Tidak ada jejak pertumbuhan atau laporan jangka panjang.</li>
                        </ul>
                    </div>
                    <div>
                        <p class="text-xs font-black uppercase tracking-wider text-[#386641] mb-2">Pendekatan YOTA BioTag</p>
                        <ul class="space-y-2 text-xs text-[#202820]">
                            <li>• Kajian tanah &amp; zonasi dilakukan sebelum menanam.</li>
                            <li>• Setiap pohon punya identitas digital &amp; kelompok penjaga.</li>
                            <li>• Pertumbuhan, kesehatan, dan dampak dipantau berkelanjutan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. INTRODUCING BIOTAG & SIGNATURE VISUAL: THE LIVING TREE --}}
    <section id="living-tree" class="py-20 biotag-contour">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-12">
            <div class="max-w-3xl space-y-3">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">02 · Apa Itu YOTA BioTag</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C]">Dari Sekadar Objek Tanam Menjadi Ekosistem Data Hidup.</h2>
                <p class="text-sm sm:text-base text-[#202820]/80 leading-relaxed">
                    YOTA BioTag memberi identitas digital unik pada setiap pohon lewat QR Code atau NFC Tag. Identitas ini terhubung dengan sistem digital untuk mencatat lokasi, kondisi tanah, pertumbuhan, riwayat perawatan, hingga estimasi manfaat lingkungannya.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                {{-- Signature Visual Asset + Interactive Hotspots --}}
                <div class="lg:col-span-6 relative rounded-2xl overflow-hidden border border-[#202820]/15 bg-[#173C2C] shadow-xl">
                    <img src="{{ asset('image/biotag-living-tree.jpg') }}" alt="Ilustrasi ilmiah pohon tropis lengkap dengan penampang akar dan lapisan tanah"
                         class="w-full h-[460px] sm:h-[520px] object-cover" loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#173C2C]/70 via-transparent to-transparent pointer-events-none"></div>

                    <template x-for="spot in hotspots" :key="spot.id">
                        <button type="button" @click="activeHotspot = spot.id"
                                :style="`left: ${spot.x}; top: ${spot.y};`"
                                class="absolute -translate-x-1/2 -translate-y-1/2 flex items-center gap-2 px-3 py-1.5 rounded-full text-[11px] font-black transition shadow-lg"
                                :class="activeHotspot === spot.id ? 'bg-[#B8DB76] text-[#173C2C] ring-4 ring-[#B8DB76]/40 scale-105' : 'bg-[#173C2C]/90 text-white border border-white/30 hover:bg-[#B8DB76] hover:text-[#173C2C]'">
                            <span class="w-2 h-2 rounded-full" :class="activeHotspot === spot.id ? 'bg-[#173C2C]' : 'bg-[#B8DB76]'"></span>
                            <span x-text="spot.tag"></span>
                        </button>
                    </template>

                    <div class="absolute bottom-3 left-3 right-3 text-[10px] text-white/80 bg-[#173C2C]/80 backdrop-blur-sm px-3 py-2 rounded-lg">
                        Visualisasi konseptual pohon &amp; penampang tanah. Klik titik penanda di atas pohon untuk melihat detailnya.
                    </div>
                </div>

                {{-- Detail Panel --}}
                <div class="lg:col-span-6 space-y-6">
                    <div class="flex flex-wrap gap-2">
                        <template x-for="spot in hotspots" :key="'tab-' + spot.id">
                            <button type="button" @click="activeHotspot = spot.id"
                                    :class="activeHotspot === spot.id ? 'bg-[#173C2C] text-[#B8DB76]' : 'bg-white text-[#202820] border border-[#202820]/15'"
                                    class="px-4 py-2 rounded-lg text-xs font-extrabold transition" x-text="spot.label"></button>
                        </template>
                    </div>

                    <template x-for="spot in hotspots" :key="'panel-' + spot.id">
                        <div x-show="activeHotspot === spot.id" class="bg-white border border-[#202820]/10 rounded-2xl p-6 sm:p-8 space-y-4 shadow-sm">
                            <span class="text-[11px] font-black uppercase tracking-widest text-[#386641]" x-text="spot.tag"></span>
                            <h3 class="text-2xl font-black text-[#173C2C]" x-text="spot.title"></h3>
                            <p class="text-sm text-[#202820]/80 leading-relaxed" x-text="spot.desc"></p>
                        </div>
                    </template>

                    <div class="border-l-4 border-[#386641] pl-5 py-1 text-xs text-[#202820]/80 leading-relaxed">
                        <strong class="text-[#173C2C]">Prinsip Pemasangan Aman:</strong> BioTag tidak pernah dipaku ke batang pohon. Pengikat dibuat lentur dan dapat dilonggarkan seiring membesarnya lingkar batang agar pohon tetap tumbuh sehat tanpa luka.
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. HOW BIOTAG WORKS — REALISTIC PRODUCT VISUALIZATION --}}
    <section class="py-20 bg-[#173C2C] text-[#F6F5EF]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-5">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#B8DB76]">03 · Cara Kerja BioTag</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white leading-tight">
                    Satu Pemindaian Cepat untuk Membuka Riwayat Lengkap Pohon.
                </h2>
                <p class="text-sm sm:text-base text-[#F6F5EF]/85 leading-relaxed">
                    Saat relawan, peneliti, atau pengunjung memindai QR Code maupun NFC Tag pada batang pohon menggunakan ponsel, sistem langsung membuka halaman <strong>Digital Tree Passport</strong> pohon tersebut.
                </p>
                <div class="space-y-3 text-xs text-[#F6F5EF]/85 pt-2">
                    <div class="flex items-start gap-3">
                        <span class="font-mono font-black text-[#B8DB76]">01</span>
                        <p><strong>Identitas Fisik Tahan Cuaca:</strong> Tag aluminium/polimer tahan hujan &amp; panas diikat aman pada batang.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="font-mono font-black text-[#B8DB76]">02</span>
                        <p><strong>Pindai dengan Smartphone:</strong> Tidak butuh alat khusus; cukup kamera HP atau NFC reader.</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <span class="font-mono font-black text-[#B8DB76]">03</span>
                        <p><strong>Catatan Penting:</strong> Tag QR/NFC berfungsi sebagai tanda identitas digital yang terhubung ke sistem, bukan perangkat pelacak GPS aktif.</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                <div class="sm:col-span-7 rounded-2xl overflow-hidden border border-white/15 shadow-2xl">
                    <img src="{{ asset('image/biotag-tag-macro.jpg') }}" alt="Foto makro tag QR/NFC BioTag yang dipasang aman pada kulit kayu pohon"
                         class="w-full h-72 sm:h-80 object-cover" loading="lazy">
                </div>
                <div class="sm:col-span-5 rounded-2xl bg-[#202820] border border-[#B8DB76]/30 p-5 space-y-3">
                    <div class="flex items-center justify-between text-[10px] font-bold uppercase text-[#B8DB76]">
                        <span>Demo Scan QR</span>
                        <span>Simulasi</span>
                    </div>
                    <div class="relative mx-auto w-28 h-28 bg-white rounded-xl p-2.5 overflow-hidden flex items-center justify-center">
                        {{-- Ilustrasi Pola QR Demo --}}
                        <svg viewBox="0 0 100 100" class="w-full h-full text-[#173C2C]" aria-label="Pola QR Demo">
                            <rect x="6" y="6" width="26" height="26" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="14" y="14" width="10" height="10" fill="currentColor"/>
                            <rect x="68" y="6" width="26" height="26" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="76" y="14" width="10" height="10" fill="currentColor"/>
                            <rect x="6" y="68" width="26" height="26" fill="none" stroke="currentColor" stroke-width="6"/>
                            <rect x="14" y="76" width="10" height="10" fill="currentColor"/>
                            <rect x="42" y="12" width="8" height="8" fill="currentColor"/>
                            <rect x="42" y="38" width="16" height="16" fill="currentColor"/>
                            <rect x="64" y="46" width="10" height="10" fill="currentColor"/>
                            <rect x="46" y="68" width="12" height="12" fill="currentColor"/>
                            <rect x="70" y="70" width="20" height="20" fill="currentColor"/>
                        </svg>
                        <div class="biotag-scan-line absolute inset-x-0 top-0 h-1 bg-[#B8DB76] shadow-[0_0_8px_#B8DB76]"></div>
                    </div>
                    <p class="text-[11px] text-center text-[#F6F5EF]/80 leading-snug">
                        Ilustrasi QR demo. Memindai tag asli akan membuka Passport Pohon pada ekosistem SIYOTA.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. SIX CORE PILLARS (EDITORIAL INDEX) --}}
    <section class="py-20 bg-white border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl space-y-2">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">04 · Enam Pilar Utama BioTag</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C]">Fondasi Ekosistem Konservasi Terintegrasi</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7 divide-y divide-[#202820]/10 border-y border-[#202820]/10">
                    <template x-for="(p, idx) in pillars" :key="p.num">
                        <button type="button" @click="activePillar = idx"
                                class="w-full py-4 px-3 text-left flex items-center justify-between gap-4 transition"
                                :class="activePillar === idx ? 'bg-[#F6F5EF]' : 'hover:bg-[#F6F5EF]/50'">
                            <div class="flex items-baseline gap-4">
                                <span class="font-mono text-xs font-black text-[#386641]" x-text="p.num"></span>
                                <div>
                                    <h3 class="text-base sm:text-lg font-black text-[#173C2C]" x-text="p.title"></h3>
                                    <p class="text-xs text-[#202820]/65" x-text="p.short"></p>
                                </div>
                            </div>
                            <span class="text-sm font-black text-[#386641]">→</span>
                        </button>
                    </template>
                </div>

                <div class="lg:col-span-5 lg:sticky lg:top-28 rounded-2xl bg-[#173C2C] text-[#F6F5EF] p-7 sm:p-8 space-y-4">
                    <span class="font-mono text-xs font-black text-[#B8DB76]" x-text="'PILAR ' + pillars[activePillar].num"></span>
                    <h3 class="text-2xl font-black text-white" x-text="pillars[activePillar].title"></h3>
                    <p class="text-sm text-[#F6F5EF]/85 leading-relaxed" x-text="pillars[activePillar].desc"></p>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. CONSERVATION JOURNEY (8 PHASES END-TO-END) --}}
    <section class="py-20 bg-[#F6F5EF] border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">05 · Alur Program End-to-End</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C] mt-1">Conservation Journey (Phase 01 – 08)</h2>
                </div>
                <p class="text-xs text-[#202820]/70 max-w-md">
                    Perjalanan konservasi dari tahap riset lahan hingga pemantauan dampak jangka panjang. Klik tiap fase untuk melihat aktivitas utamanya.
                </p>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-8 gap-2">
                <template x-for="(ph, idx) in phases" :key="ph.code">
                    <button type="button" @click="activePhase = idx"
                            :class="activePhase === idx ? 'bg-[#173C2C] text-[#B8DB76] border-[#173C2C]' : 'bg-white text-[#202820] border-[#202820]/15 hover:border-[#386641]'"
                            class="rounded-xl border p-3 text-left transition">
                        <span class="block text-[10px] font-mono font-black opacity-80" x-text="ph.code"></span>
                        <span class="block text-xs font-extrabold mt-1 leading-snug" x-text="ph.title"></span>
                    </button>
                </template>
            </div>

            <div class="rounded-2xl bg-white border border-[#202820]/10 p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-6 space-y-3">
                    <span class="font-mono text-xs font-black text-[#386641]" x-text="phases[activePhase].code"></span>
                    <h3 class="text-2xl sm:text-3xl font-black text-[#173C2C]" x-text="phases[activePhase].title"></h3>
                    <p class="text-sm text-[#202820]/80 leading-relaxed" x-text="phases[activePhase].desc"></p>
                </div>
                <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <template x-for="(pt, pIdx) in phases[activePhase].points" :key="pIdx">
                        <div class="rounded-xl bg-[#F6F5EF] p-4 border border-[#202820]/10 text-xs font-bold text-[#173C2C]" x-text="pt"></div>
                    </template>
                </div>
            </div>
        </div>
    </section>

    {{-- 7. INTERACTIVE DIGITAL TREE PASSPORT --}}
    <section class="py-20 bg-white border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">06 · Digital Tree Passport (Demo Data)</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C] mt-1">Contoh Kartu Identitas Digital Pohon</h2>
                </div>
                <div class="flex flex-wrap gap-2">
                    <template x-for="(tree, idx) in passports" :key="tree.id">
                        <button type="button" @click="activePassport = idx"
                                :class="activePassport === idx ? 'bg-[#173C2C] text-[#B8DB76]' : 'bg-[#F6F5EF] text-[#202820] border border-[#202820]/15'"
                                class="px-4 py-2 rounded-lg text-xs font-extrabold transition" x-text="tree.id + ' · ' + tree.localName"></button>
                    </template>
                </div>
            </div>

            <div class="rounded-2xl border border-[#202820]/15 bg-[#F6F5EF] p-6 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
                <div class="lg:col-span-4 space-y-4">
                    <div class="rounded-xl overflow-hidden border border-[#202820]/15 aspect-[4/3] relative">
                        <img :src="passports[activePassport].photo" :alt="passports[activePassport].localName" class="w-full h-full object-cover" loading="lazy">
                        <span class="absolute top-3 left-3 px-2.5 py-1 rounded bg-[#173C2C] text-[#B8DB76] text-[10px] font-black">DEMO DATA</span>
                    </div>
                    <div class="bg-white rounded-xl p-4 border border-[#202820]/10 space-y-1">
                        <p class="text-[10px] font-bold uppercase text-[#8C735A]">BioTag ID</p>
                        <p class="text-lg font-mono font-black text-[#173C2C]" x-text="passports[activePassport].id"></p>
                        <p class="text-sm font-black text-[#202820]" x-text="passports[activePassport].localName"></p>
                        <p class="text-xs italic text-[#202820]/70" x-text="passports[activePassport].scientificName"></p>
                    </div>
                </div>

                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Kategori Pohon</p><p class="font-extrabold mt-1" x-text="passports[activePassport].category"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Asal Bibit</p><p class="font-extrabold mt-1" x-text="passports[activePassport].seedOrigin"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Tanggal Tanam</p><p class="font-extrabold mt-1" x-text="passports[activePassport].plantedAt"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Lokasi &amp; Koordinat</p><p class="font-bold mt-1" x-text="passports[activePassport].location"></p><p class="font-mono text-[11px] text-[#386641]" x-text="passports[activePassport].coords"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Kondisi Tanah</p><p class="font-extrabold mt-1" x-text="passports[activePassport].soil"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Tinggi &amp; Diameter</p><p class="font-extrabold mt-1" x-text="passports[activePassport].height + ' · Ø ' + passports[activePassport].diameter"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Status Kesehatan</p><p class="font-extrabold text-[#386641] mt-1" x-text="passports[activePassport].health"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Riwayat Pertumbuhan</p><p class="font-bold mt-1" x-text="passports[activePassport].growthHistory"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Estimasi Biomassa &amp; Karbon</p><p class="font-bold mt-1" x-text="passports[activePassport].biomass"></p><p class="text-[11px] text-[#386641]" x-text="passports[activePassport].carbon"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Kelompok Pengelola</p><p class="font-extrabold mt-1" x-text="passports[activePassport].guardian"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Riwayat Pemeliharaan</p><p class="font-bold mt-1" x-text="passports[activePassport].maintenance"></p></div>
                    <div class="bg-white rounded-xl p-3.5 border border-[#202820]/10"><p class="text-[10px] uppercase font-bold text-[#8C735A]">Status Adopsi &amp; Pembaruan</p><p class="font-extrabold text-[#8C735A] mt-1" x-text="passports[activePassport].adoption + ' · Update ' + passports[activePassport].updatedAt"></p></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. CONSERVATION INTELLIGENCE DASHBOARD & INTERACTIVE MAP --}}
    <section id="simulasi-biotag" class="py-20 bg-[#F6F5EF] border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">07 · Conservation Intelligence Dashboard (Demo Data)</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C] mt-1">Peta Satelit Zona &amp; Pemantauan Kawasan</h2>
                    <p class="text-xs text-[#202820]/75 mt-1">Seluruh angka dan titik di bawah adalah <strong>Demo Data</strong> simulasi sistem. Klik zona pada peta satelit untuk melihat titik pohon, ketinggian, dan rata-rata unsur hara tanah.</p>
                </div>
                <div class="flex items-center gap-2">
                    <button x-show="activeZoneId !== null" x-cloak type="button" @click="backToZones()"
                            class="px-4 py-2 rounded-lg bg-white border border-[#202820]/20 text-xs font-extrabold text-[#173C2C] hover:border-[#386641] transition">
                        ← Kembali ke Peta Zona
                    </button>
                </div>
            </div>

            {{-- Layer Switcher --}}
            <div class="flex flex-wrap gap-2">
                @foreach(['zones' => 'Conservation Zones', 'inventory' => 'Tree Inventory', 'terrain' => 'Terrain & Elevation', 'soil' => 'Soil Assessment', 'vegetation' => 'Vegetation Monitoring', 'carbon' => 'Carbon Estimation'] as $lKey => $lLabel)
                    <button type="button" @click="activeMapLayer = '{{ $lKey }}'"
                            :class="activeMapLayer === '{{ $lKey }}' ? 'bg-[#173C2C] text-[#B8DB76]' : 'bg-white text-[#202820] border border-[#202820]/15'"
                            class="px-3.5 py-2 rounded-lg text-xs font-bold transition">
                        {{ $lLabel }}
                    </button>
                @endforeach
            </div>

            {{-- LEVEL 1: PETA ZONA KAWASAN --}}
            <div x-show="activeZoneId === null" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-7 rounded-2xl bg-[#173C2C] p-4 sm:p-5 text-white shadow-xl">
                    <div class="flex items-center justify-between mb-3 text-xs">
                        <span class="font-black text-[#B8DB76] uppercase">Citra Satelit Zona Kawasan (Demo Data)</span>
                        <span class="text-white/75">Klik Zona untuk Masuk</span>
                    </div>
                    <div x-ref="zoneMapContainer" class="rounded-xl overflow-hidden h-[340px] sm:h-[400px] bg-[#202820]"></div>
                </div>

                <div class="lg:col-span-5 space-y-3">
                    <template x-for="zone in zones" :key="zone.id">
                        <button type="button" @click="enterZone(zone.id)"
                                class="w-full rounded-xl bg-white border border-[#202820]/15 hover:border-[#386641] p-5 text-left transition flex flex-col gap-2">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-mono font-black text-[#386641]" x-text="zone.code"></span>
                                <span class="font-bold text-[#8C735A]" x-text="zone.elevation"></span>
                            </div>
                            <h3 class="text-base font-black text-[#173C2C]" x-text="zone.name"></h3>
                            <p class="text-xs text-[#202820]/75" x-text="zone.summary"></p>
                            <span class="text-[11px] font-extrabold text-[#386641] pt-1" x-text="zone.trees.length + ' Titik Pohon Simulasi · Masuk ke Zona →'"></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- LEVEL 2: DALAM ZONA --}}
            <div x-show="activeZoneId !== null" x-cloak class="space-y-6">
                <template x-if="currentZone">
                    <div class="space-y-6">
                        <div class="rounded-2xl bg-white border border-[#202820]/15 p-6 space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#202820]/10 pb-4">
                                <div>
                                    <span class="font-mono text-xs font-black text-[#386641]" x-text="currentZone.code + ' · DEMO DATA'"></span>
                                    <h3 class="text-xl font-black text-[#173C2C]" x-text="currentZone.name"></h3>
                                </div>
                                <div class="flex gap-4 text-xs">
                                    <div><p class="text-[10px] uppercase font-bold text-[#8C735A]">Ketinggian</p><p class="font-black" x-text="currentZone.elevation"></p></div>
                                    <div><p class="text-[10px] uppercase font-bold text-[#8C735A]">Kemiringan</p><p class="font-black" x-text="currentZone.slope"></p></div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 text-xs">
                                <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">pH Tanah</p><p class="font-extrabold mt-1" x-text="currentZone.soil.ph"></p></div>
                                <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Nitrogen (N)</p><p class="font-extrabold mt-1" x-text="currentZone.soil.nitrogen"></p></div>
                                <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Fosfor (P)</p><p class="font-extrabold mt-1" x-text="currentZone.soil.phosphorus"></p></div>
                                <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Kalium (K)</p><p class="font-extrabold mt-1" x-text="currentZone.soil.kalium"></p></div>
                                <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Bahan Organik</p><p class="font-extrabold mt-1" x-text="currentZone.soil.organic"></p></div>
                                <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Kelembapan</p><p class="font-extrabold text-[#386641] mt-1" x-text="currentZone.soil.moisture"></p></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                            <div class="lg:col-span-6 rounded-2xl bg-[#173C2C] p-5 text-white space-y-3">
                                <div class="flex justify-between text-xs">
                                    <span class="font-black text-[#B8DB76]">Peta Titik Pohon (<span x-text="currentZone.code"></span>)</span>
                                    <span class="text-white/75">Klik pin pohon</span>
                                </div>
                                <div x-ref="treeMapContainer" class="rounded-xl h-[320px] overflow-hidden bg-[#202820]"></div>
                            </div>

                            <div class="lg:col-span-6 rounded-2xl bg-white border border-[#202820]/15 p-6">
                                <template x-if="currentTree">
                                    <div class="space-y-4">
                                        <div class="relative rounded-xl overflow-hidden aspect-[16/9]">
                                            <img :src="currentTree.photo" :alt="currentTree.species" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-gradient-to-t from-[#173C2C]/90 via-transparent to-transparent flex items-end justify-between p-4 text-white">
                                                <div>
                                                    <span class="px-2 py-0.5 rounded bg-[#B8DB76] text-[#173C2C] text-[10px] font-black" x-text="currentTree.id"></span>
                                                    <h4 class="text-base font-black mt-1" x-text="currentTree.species"></h4>
                                                </div>
                                                <span class="text-xs font-extrabold text-[#B8DB76]" x-text="currentTree.health"></span>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-2 gap-3 text-xs">
                                            <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Koordinat GPS</p><p class="font-mono font-extrabold text-[#386641] mt-1" x-text="currentTree.coords"></p></div>
                                            <div class="rounded-xl bg-[#F6F5EF] p-3"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Terakhir Dicek</p><p class="font-extrabold mt-1" x-text="currentTree.lastChecked"></p></div>
                                        </div>
                                        <p class="text-xs text-[#202820]/80 leading-relaxed" x-text="currentTree.note"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Ringkasan Modul Dashboard Intelligence (Demo Data) --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-2 text-xs">
                <div class="bg-white rounded-xl p-4 border border-[#202820]/10"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Survival Rate (Demo)</p><p class="text-xl font-black text-[#173C2C] mt-1">Simulasi 92%</p><p class="text-[11px] text-[#202820]/65 mt-0.5">Menunggu data lapangan aktual</p></div>
                <div class="bg-white rounded-xl p-4 border border-[#202820]/10"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Maintenance Schedule</p><p class="text-xl font-black text-[#173C2C] mt-1">Terjadwal</p><p class="text-[11px] text-[#202820]/65 mt-0.5">Pembersihan gulma &amp; penyulaman</p></div>
                <div class="bg-white rounded-xl p-4 border border-[#202820]/10"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Environmental Alerts</p><p class="text-xl font-black text-[#386641] mt-1">Aktif</p><p class="text-[11px] text-[#202820]/65 mt-0.5">Deteksi kekeringan &amp; gangguan gulma</p></div>
                <div class="bg-white rounded-xl p-4 border border-[#202820]/10"><p class="text-[10px] font-bold uppercase text-[#8C735A]">Biodiversity &amp; Impact Report</p><p class="text-xl font-black text-[#173C2C] mt-1">Terhubung OS</p><p class="text-[11px] text-[#202820]/65 mt-0.5">Laporan terbuka berbasis data</p></div>
            </div>
        </div>
    </section>

    {{-- 9. COMMUNITY-BASED CONSERVATION --}}
    <section class="py-20 bg-white border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 rounded-2xl overflow-hidden border border-[#202820]/15 shadow-lg">
                <img src="{{ asset('image/digiservice-komunitas.jpg') }}" alt="Kelompok pengelola lokal dan relawan berdiskusi bersama dalam program konservasi"
                     class="w-full h-80 sm:h-96 object-cover" loading="lazy">
            </div>
            <div class="lg:col-span-6 space-y-5">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">08 · Community-Based Conservation</span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C]">Konservasi Digerakkan oleh Kelompok Pengelola Lokal.</h2>
                <p class="text-sm sm:text-base text-[#202820]/80 leading-relaxed">
                    Hutan tidak bisa dijaga dari balik meja saja. BioTag menempatkan masyarakat sekitar, pemuda, mahasiswa, dan relawan sebagai pengelola utama kawasan dengan pembagian tanggung jawab yang adil dan tercatat.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs font-bold text-[#173C2C]">
                    <div class="rounded-xl bg-[#F6F5EF] p-3.5">• Pembentukan kelompok konservasi</div>
                    <div class="rounded-xl bg-[#F6F5EF] p-3.5">• Pembagian zona tanggung jawab</div>
                    <div class="rounded-xl bg-[#F6F5EF] p-3.5">• Jadwal &amp; tugas pemeliharaan</div>
                    <div class="rounded-xl bg-[#F6F5EF] p-3.5">• Pelatihan teknis &amp; portofolio kontribusi</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 10. GREEN JOBS & GREEN ECONOMY — HUMAN DOCUMENTARY --}}
    <section class="py-20 bg-[#F6F5EF] border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-end">
                <div class="lg:col-span-7 space-y-3">
                    <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">09 · Green Jobs &amp; Green Economy</span>
                    <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C]">Menumbuhkan Peluang Keahlian dan Ekonomi Hijau Secara Bertahap.</h2>
                </div>
                <p class="lg:col-span-5 text-xs sm:text-sm text-[#202820]/75 leading-relaxed">
                    Peran dan peluang ekonomi di bawah ini dirancang untuk dikembangkan bertahap seiring berjalannya pilot project dan kesiapan ekosistem—bukan klaim lapangan kerja yang sudah tersedia instan.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 space-y-4">
                    <img src="{{ asset('image/biotag-tree-3.jpg') }}" alt="Pengelolaan tanaman agroforestri kopi di bawah pohon pelindung"
                         class="w-full h-64 object-cover rounded-2xl border border-[#202820]/15" loading="lazy">
                    <div class="bg-white rounded-2xl p-6 border border-[#202820]/10 space-y-3">
                        <h3 class="text-base font-black text-[#173C2C]">8 Potensi Ekonomi Berkelanjutan</h3>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-[#202820]/80">
                            <li>• Pembibitan tanaman lokal</li>
                            <li>• Jasa pemeliharaan kawasan</li>
                            <li>• Jasa monitoring lingkungan</li>
                            <li>• Pengembangan teknologi konservasi</li>
                            <li>• Hasil pangan dari pohon</li>
                            <li>• Edukasi &amp; ekowisata</li>
                            <li>• Kemitraan lingkungan</li>
                            <li>• Adopsi pohon berkelanjutan</li>
                        </ul>
                    </div>
                </div>

                <div class="lg:col-span-7 bg-white rounded-2xl p-6 sm:p-8 border border-[#202820]/10 space-y-5">
                    <h3 class="text-lg font-black text-[#173C2C]">11 Peran Masa Depan dalam Ekosistem BioTag</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                        @foreach([
                            ['Tree Guardian', 'Merawat dan menjaga pohon di zona tanggung jawabnya.'],
                            ['Nursery Specialist', 'Mengelola pembibitan lokal yang sehat dan adaptif.'],
                            ['Conservation Field Officer', 'Mengawal penanaman dan perawatan teknis di lapangan.'],
                            ['Environmental Data Collector', 'Mencatat tinggi, diameter, tanah, dan foto berkala.'],
                            ['Biodiversity Observer', 'Mengamati flora, fauna, dan burung di sekitar kawasan.'],
                            ['GIS & Mapping Specialist', 'Memetakan kontur, batas zona, dan titik konservasi.'],
                            ['Drone Mapping Operator', 'Memantau tutupan kanopi dari udara bila perangkat tersedia.'],
                            ['Carbon Monitoring Specialist', 'Menghitung estimasi biomassa dan karbon sesuai metodologi.'],
                            ['Community Facilitator', 'Mendampingi kelompok warga dan relawan lokal.'],
                            ['Environmental Educator', 'Mengedukasi sekolah, pelajar, dan pengunjung kawasan.'],
                            ['Agroforestry Entrepreneur', 'Mengembangkan nilai tambah pangan dan hasil hutan bukan kayu.'],
                        ] as [$role, $rDesc])
                            <div class="rounded-xl bg-[#F6F5EF] p-3.5 border border-[#202820]/10">
                                <p class="font-black text-[#173C2C]">{{ $role }}</p>
                                <p class="text-[#202820]/75 mt-0.5">{{ $rDesc }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 11. CARBON TRACKING & SCIENTIFIC INTEGRITY --}}
    <section class="py-20 bg-[#173C2C] text-[#F6F5EF]">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-10">
            <div class="max-w-3xl space-y-3">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#B8DB76]">10 · Carbon Tracking &amp; Scientific Integrity</span>
                <h2 class="text-3xl sm:text-4xl font-black text-white">Estimasi Karbon yang Jujur dan Dapat Dipertanggungjawabkan.</h2>
                <p class="text-sm text-[#F6F5EF]/85 leading-relaxed">
                    Perhitungan biomassa dan karbon menggunakan diameter batang, tinggi pohon, densitas kayu, serta persamaan alometrik dan panduan IPCC. Estimasi pertumbuhan pohon <strong>tidak disamakan</strong> dengan kredit karbon tersertifikasi.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                {{-- Simulasi Pertumbuhan Interaktif --}}
                <div class="lg:col-span-6 rounded-2xl bg-[#202820] border border-white/15 p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black uppercase text-[#B8DB76]">Simulasi Pertumbuhan Pohon (Ilustrasi)</span>
                        <div class="flex gap-1.5">
                            @foreach([1, 3, 5, 10] as $yr)
                                <button type="button" @click="carbonYear = {{ $yr }}"
                                        :class="carbonYear === {{ $yr }} ? 'bg-[#B8DB76] text-[#173C2C]' : 'bg-white/10 text-white'"
                                        class="px-3 py-1 rounded-md text-xs font-black transition">Th {{ $yr }}</button>
                            @endforeach
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs">
                        <div class="rounded-xl bg-white/5 p-3.5"><p class="text-[10px] text-white/60 uppercase">Tinggi</p><p class="text-base font-black text-white mt-1" x-text="carbonSimulation.height"></p></div>
                        <div class="rounded-xl bg-white/5 p-3.5"><p class="text-[10px] text-white/60 uppercase">Diameter</p><p class="text-base font-black text-white mt-1" x-text="carbonSimulation.dbh"></p></div>
                        <div class="rounded-xl bg-white/5 p-3.5"><p class="text-[10px] text-white/60 uppercase">Biomassa</p><p class="text-base font-black text-[#B8DB76] mt-1" x-text="carbonSimulation.biomass"></p></div>
                        <div class="rounded-xl bg-white/5 p-3.5"><p class="text-[10px] text-white/60 uppercase">Estimasi CO₂e</p><p class="text-base font-black text-[#B8DB76] mt-1" x-text="carbonSimulation.co2"></p></div>
                    </div>

                    <div class="text-xs text-[#F6F5EF]/80 border-t border-white/10 pt-4 flex flex-wrap justify-between gap-2">
                        <span x-text="carbonSimulation.stage"></span>
                        <span class="font-mono text-[#B8DB76]" x-text="'Uncertainty: ' + carbonSimulation.unc"></span>
                    </div>
                </div>

                {{-- 5 Istilah Penting --}}
                <div class="lg:col-span-6 space-y-3 text-xs">
                    @foreach([
                        ['Carbon Stock', 'Jumlah karbon yang tersimpan di dalam batang, cabang, daun, dan akar pohon pada satu waktu tertentu.'],
                        ['Carbon Sequestration', 'Proses penyerapan karbon dari udara oleh pohon selama masa pertumbuhannya.'],
                        ['Estimated CO₂ Equivalent', 'Angka konversi simpanan karbon menjadi satuan setara karbon dioksida berdasarkan rumus ilmiah.'],
                        ['Measurement Uncertainty', 'Batas ketidakpastian pengukuran lapangan karena variasi jenis kayu, bentuk pohon, dan kondisi tanah.'],
                        ['Verified Carbon Credits', 'Unit karbon resmi yang hanya bisa diklaim jika lolos metodologi, validasi, verifikasi, additionality, permanence, dan registrasi legal.'],
                    ] as [$term, $tDesc])
                        <div class="rounded-xl bg-white/5 border border-white/10 p-4">
                            <p class="font-black text-[#B8DB76]">{{ $term }}</p>
                            <p class="text-[#F6F5EF]/80 mt-1 leading-relaxed">{{ $tDesc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- 12. PILOT PROJECT — KIARA PAYUNG --}}
    <section class="py-20 bg-white border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5 space-y-4">
                <span class="inline-block px-3 py-1 rounded bg-[#F6F5EF] border border-[#8C735A]/30 text-[#8C735A] text-[10px] font-black uppercase tracking-wider">
                    Rencana Pilot Project · Tahap Persiapan
                </span>
                <h2 class="text-3xl font-black text-[#173C2C]">Bumi Perkemahan Kiara Payung, Jatinangor, Sumedang</h2>
                <p class="text-sm text-[#202820]/80 leading-relaxed">
                    Kawasan ini direncanakan sebagai lokasi uji coba penerapan ekosistem YOTA BioTag. Statusnya saat ini adalah <strong>rencana pilot project</strong> sambil menunggu konfirmasi pelaksanaan dan persetujuan resmi dari pengelola kawasan.
                </p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs font-bold text-[#173C2C]">
                @foreach([
                    'Kajian karakteristik lokasi',
                    'Analisis tanah & iklim lokal',
                    'Pemetaan zonasi konservasi',
                    'Pengembangan pohon pangan',
                    'Pengembangan pohon kayu',
                    'Pengembangan pohon konservasi',
                    'Implementasi identitas digital',
                    'Monitoring pertumbuhan jangka panjang',
                    'Pelibatan warga & pemuda setempat'
                ] as $ppItem)
                    <div class="rounded-xl bg-[#F6F5EF] p-4 border border-[#202820]/10">{{ $ppItem }}</div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 13. TREE ADOPTION — COMING SOON --}}
    <section id="tree-adoption" class="py-20 bg-[#F6F5EF] border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6 space-y-4">
                <span class="inline-block px-3 py-1 rounded bg-[#173C2C] text-[#B8DB76] text-[10px] font-black uppercase tracking-widest">
                    Tree Adoption · Coming Soon
                </span>
                <h2 class="text-3xl sm:text-4xl font-black text-[#173C2C]">Adopsi Pohon yang Transparan dan Terhubung Langsung dengan Penjaganya.</h2>
                <p class="text-sm text-[#202820]/80 leading-relaxed">
                    Nantinya, individu, komunitas, maupun perusahaan dapat mendukung perawatan pohon tertentu—melihat foto pertumbuhannya, lokasi zonanya, kelompok penjaga yang merawatnya, serta laporan penggunaan dana secara terbuka.
                </p>
                <p class="text-xs text-[#8C735A] font-bold">
                    Catatan: Fitur transaksi adopsi pohon belum diaktifkan hingga sistem pembayaran, persetujuan pengelola kawasan, dan mekanisme perawatan siap sepenuhnya.
                </p>
            </div>
            <div class="lg:col-span-6 bg-white rounded-2xl border border-[#202820]/15 p-6 grid grid-cols-1 sm:grid-cols-12 gap-5 items-center shadow-sm">
                <div class="sm:col-span-5 rounded-xl overflow-hidden aspect-[4/5]">
                    <img src="{{ asset('image/biotag-tree-1.jpg') }}" alt="Konsep profil adopsi pohon BioTag" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="sm:col-span-7 space-y-3 text-xs">
                    <span class="text-[10px] font-black uppercase text-[#386641]">Konsep Profil Adopsi (Coming Soon)</span>
                    <h3 class="text-lg font-black text-[#173C2C]">Rasamala · Zona Penyangga</h3>
                    <p class="text-[#202820]/75">Dirawat oleh Kelompok Penjaga Lokal dengan pembaruan foto &amp; tinggi batang tiap kuartal.</p>
                    <div class="pt-2 border-t border-[#202820]/10 space-y-1 text-[11px]">
                        <p><strong>Status:</strong> Menunggu Peluncuran Resmi</p>
                        <p><strong>Transparansi:</strong> Laporan Perawatan &amp; Dana</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 14. SCIENTIFIC REFERENCES & SIYOTA ECOSYSTEM INTEGRATION --}}
    <section class="py-20 bg-white border-b border-[#202820]/10">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12">
            <div class="lg:col-span-6 space-y-4">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">11 · Scientific References</span>
                <h2 class="text-2xl font-black text-[#173C2C]">Acuan Metodologi &amp; Referensi Ilmiah</h2>
                <ul class="space-y-3 text-xs text-[#202820]/80 leading-relaxed">
                    <li class="p-3.5 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <strong>IPCC Guidelines for National Greenhouse Gas Inventories (AFOLU):</strong> Acuan standar estimasi stok biomassa dan karbon di sektor kehutanan dan penggunaan lahan.
                    </li>
                    <li class="p-3.5 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <strong>Chave et al. (2014) — Improved Allometric Models:</strong> Persamaan alometrik untuk memperkirakan biomassa di atas permukaan tanah pada hutan tropis berbasis diameter, tinggi, dan kerapatan kayu.
                    </li>
                    <li class="p-3.5 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <strong>Kajian Tanah, Hidrologi &amp; Kesesuaian Lahan Lokal:</strong> Pengukuran pH, NPK, bahan organik, dan infiltrasi air sebagai baseline konservasi kawasan.
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-6 space-y-4">
                <span class="text-[11px] font-black uppercase tracking-[0.2em] text-[#386641]">12 · Integrasi Ekosistem SIYOTA</span>
                <h2 class="text-2xl font-black text-[#173C2C]">Terhubung Melalui Satu Identitas: YOTA ID</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                    <div class="p-4 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <p class="font-black text-[#173C2C]">SIYOTA Main</p>
                        <p class="text-[#202820]/75 mt-1">Pusat informasi publik, program, dampak, kemitraan, dan akses BioTag.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <p class="font-black text-[#173C2C]">YOTA HUB</p>
                        <p class="text-[#202820]/75 mt-1">Pendaftaran relawan, kelompok konservasi, portofolio, dan partisipasi warga.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <p class="font-black text-[#173C2C]">YOTA EDU</p>
                        <p class="text-[#202820]/75 mt-1">Pembelajaran konservasi, uji tanah, agroforestri, GIS, green jobs, dan karbon.</p>
                    </div>
                    <div class="p-4 rounded-xl bg-[#F6F5EF] border border-[#202820]/10">
                        <p class="font-black text-[#173C2C]">YOTA OS</p>
                        <p class="text-[#202820]/75 mt-1">Operasional lapangan, pembagian tugas, inventarisasi pohon, dan pelaporan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 15 & 16. PARTNERSHIP & FINAL CALL TO ACTION --}}
    <section class="py-20 bg-[#173C2C] text-[#F6F5EF]">
        <div class="max-w-5xl mx-auto px-6 lg:px-8 text-center space-y-6">
            <span class="text-[11px] font-black uppercase tracking-[0.22em] text-[#B8DB76]">Partnership &amp; Collaboration</span>
            <h2 class="text-3xl sm:text-5xl font-black text-white leading-tight">
                Be Part of the Living Forest.
            </h2>
            <p class="text-sm sm:text-base text-[#F6F5EF]/85 max-w-2xl mx-auto leading-relaxed">
                Terbuka untuk komunitas lokal, relawan, peneliti, kampus, sekolah, pemerintah, serta mitra pendanaan yang ingin membangun konservasi yang jujur, terukur, dan berkelanjutan.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                <a href="https://form.siyota.or.id/f/registrasi-kolaborasi-biotag" target="_blank" rel="noopener noreferrer"
                   class="px-6 py-3.5 rounded-xl bg-[#B8DB76] text-[#173C2C] text-xs font-black uppercase tracking-wider hover:bg-white transition shadow-lg">
                    Be Part of the Living Forest ↗
                </a>
                <a href="https://form.siyota.or.id/f/registrasi-kolaborasi-biotag" target="_blank" rel="noopener noreferrer"
                   class="px-5 py-3.5 rounded-xl border border-white/30 text-white text-xs font-bold hover:bg-white/10 transition">
                    Become a Tree Guardian
                </a>
                <a href="{{ route('public.partners.index') }}"
                   class="px-5 py-3.5 rounded-xl border border-white/30 text-white text-xs font-bold hover:bg-white/10 transition">
                    Partner With Us
                </a>
                <a href="{{ route('public.ruma') }}"
                   class="px-5 py-3.5 rounded-xl border border-white/20 text-[#B8DB76] text-xs font-bold hover:bg-white/10 transition">
                    Lihat Ekosistem RUMA →
                </a>
            </div>
        </div>
    </section>

</div>
@endsection
