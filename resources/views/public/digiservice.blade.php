@extends('public.layouts.app')

@section('title', 'DigiService — The Community Space by YOTA | SIYOTA.OR.ID')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]"
     x-data="{
        activeTarget: 0,
        activePackage: 'gratis',
        activeStep: 0,
        activeShowcase: 0,
        openFaq: 0
     }">

    {{-- HERO INTERAKTIF DENGAN OVERLAY GRADIENT & LOGO BESAR --}}
    <section class="bg-[#04211b] text-white pt-28 sm:pt-36 pb-16 sm:pb-24 relative overflow-hidden">
        <img src="{{ asset('image/ai-digiservice-hero.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-20 scale-105 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-[#04211b]/95 via-[#052c24]/88 to-[#144D29]/75 pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
                <div class="inline-flex items-center gap-4 px-5 py-3 rounded-3xl bg-white/10 border border-white/20 backdrop-blur-md shadow-xl">
                    <img src="{{ asset('image/logo-digiservice.png') }}" alt="DigiService by YOTA" class="h-16 w-16 sm:h-20 sm:w-20 rounded-2xl bg-white p-2 object-contain shadow-md">
                    <div class="text-left leading-tight">
                        <span class="block text-[11px] font-black uppercase tracking-widest text-[#BEF264]">The Community Space by YOTA</span>
                        <span class="block text-base sm:text-lg font-black text-white mt-0.5">DigiService</span>
                        <span class="block text-[11px] text-emerald-100/80">Website CMS &amp; Transformasi Digital</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach([4, 9, 11, 17] as $sdgNum)
                        <a href="{{ url('/sdgs') }}" title="SDG {{ $sdgNum }}" class="rounded-xl bg-white/10 p-1 border border-white/15 hover:scale-105 hover:border-[#BEF264] transition">
                            <img src="{{ asset('image/sdgs/sdg-' . $sdgNum . '.png') }}" alt="SDG {{ $sdgNum }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-lg object-contain">
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#BEF264]/15 border border-[#BEF264]/40 text-[#BEF264] text-xs font-extrabold uppercase tracking-wider">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        <span>100% Impact, No Gatekeeping!</span>
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.12]">
                        Ubah Ide Jadi <span class="text-[#BEF264]">Dampak</span> Lewat Sentuhan Digital.
                    </h1>
                    <p class="text-sm sm:text-base text-emerald-100/85 leading-relaxed max-w-2xl">
                        <strong>DigiService</strong> (bagian dari ekosistem <strong>The Community Space by YOTA</strong>) hadir untuk komunitas yang sedang merintis, minim modal, namun memiliki mimpi besar bagi masyarakat. Kolaborasi bersama agar narasi lokalmu mendunia.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="https://form.siyota.or.id/f/registrasi-program-digiservice" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-white hover:-translate-y-0.5 transition shadow-lg">
                            <span>Mulai Kolaborasi</span>
                            <span>→</span>
                        </a>
                        <a href="#roadmap-digiservice"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                            <span>Lihat Alur Program</span>
                        </a>
                    </div>
                </div>

                {{-- Kolase Foto & Ilustrasi Ekosistem --}}
                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="col-span-2 rounded-3xl overflow-hidden border border-white/15 shadow-2xl aspect-[16/9] relative group">
                        <img src="{{ asset('image/ai-digiservice-hero.jpg') }}" alt="Ilustrasi DigiService Transformasi Digital Komunitas" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#052c24]/85 via-transparent to-transparent flex items-end p-4">
                            <span class="text-xs font-bold text-[#BEF264]">Transformasi Digital Berbasis Akar Rumput</span>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-gradient-to-br from-emerald-900/80 to-[#04211b]/90 p-4 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#BEF264]/20 text-[#BEF264] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-[#BEF264]">Website CMS Mandiri</p>
                            <p class="text-[11px] text-emerald-100/80">Katalog UMKM &amp; Portal Desa</p>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-white p-4 flex flex-col justify-between items-center text-center">
                        <img src="{{ asset('image/logo-digiservice.png') }}" alt="Logo DigiService" class="h-14 w-14 object-contain">
                        <div>
                            <p class="text-xs font-black text-[#052c24]">Zero to Hero</p>
                            <p class="text-[11px] text-slate-500">Dari nol hingga mandiri digital</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTERAKTIF TARGET EKOSISTEM --}}
    <section class="py-16 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Pilih Profil Komunitas Anda</span>
                    <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Layanan Digital yang Relevan &amp; Membumi</h2>
                </div>
                <p class="text-xs text-slate-500 max-w-md">Klik kategori di bawah untuk melihat bagaimana DigiService membantu kebutuhan digital lembaga Anda.</p>
            </div>

            @php
                $targets = [
                    ['title' => 'Desa Wisata', 'tag' => 'Pariwisata & Alam', 'desc' => 'Mengangkat potensi alam dan cerita lokal agar dikenal lebih luas secara nasional hingga global.', 'features' => ['Website Profil Destinasi', 'Peta & Rute Wisata', 'Kanal Cerita Budaya', 'Integrasi Reservasi']],
                    ['title' => 'Komunitas Budaya', 'tag' => 'Seni & Tradisi', 'desc' => 'Menjaga tradisi, seni, dan identitas lokal agar tetap hidup dan terarsip rapi secara digital.', 'features' => ['Arsip Karya & Sejarah', 'Agenda Pertunjukan', 'Profil Pelaku Seni', 'Galeri Dokumentasi']],
                    ['title' => 'Pelaku UMKM Lokal', 'tag' => 'Ekonomi Kreatif', 'desc' => 'Mendampingi usaha kecil merintis ekosistem digital yang sehat tanpa biaya awal yang memberatkan.', 'features' => ['Etalase Katalog Produk', 'Tombol Order WhatsApp', 'Branding Produk Lokal', 'Pendampingan Konten']],
                    ['title' => 'Sekolah & Pesantren', 'tag' => 'Pendidikan Inklusif', 'desc' => 'Transformasi pendidikan dan literasi digital dengan teknologi yang mudah dikelola pengajar maupun santri.', 'features' => ['Portal Informasi Sekolah', 'Publikasi Karya Siswa', 'Integrasi YOTA EDU', 'Pelatihan Pengelola']],
                    ['title' => 'Org. Kepemudaan', 'tag' => 'Gerakan Anak Muda', 'desc' => 'Ruang tumbuh ide, kolaborasi, dan publikasi aksi sosial anak muda di daerah.', 'features' => ['Portal Berita Kegiatan', 'Etalase Program Pemuda', 'Terhubung YOTA HUB', 'Rekam Jejak Aksi']],
                    ['title' => 'Pemerintah Desa', 'tag' => 'Layanan Publik', 'desc' => 'Mendorong keterbukaan informasi pelayanan publik dan transparansi program desa berbasis CMS.', 'features' => ['Portal Kabar Desa', 'Transparansi Program', 'Layanan Informasi Warga', 'Admin Mudah Dipakai']],
                ];
            @endphp

            <div class="flex flex-wrap gap-2">
                @foreach($targets as $idx => $t)
                    <button type="button" @click="activeTarget = {{ $idx }}"
                            :class="activeTarget === {{ $idx }} ? 'bg-[#052c24] text-[#BEF264] border-[#052c24] shadow-md' : 'bg-[#F4F6F4] text-slate-700 border-slate-200 hover:border-[#144D29]'"
                            class="px-4 py-2.5 rounded-full border text-xs font-extrabold transition">
                        {{ $t['title'] }}
                    </button>
                @endforeach
            </div>

            <div class="rounded-3xl bg-[#F4F6F4] border border-slate-200/80 p-6 sm:p-8">
                @foreach($targets as $idx => $t)
                    <div x-show="activeTarget === {{ $idx }}" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-3">
                            <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-[#144D29] text-[10px] font-black uppercase">{{ $t['tag'] }}</span>
                            <h3 class="text-2xl font-black text-[#052c24]">{{ $t['title'] }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $t['desc'] }}</p>
                        </div>
                        <div class="lg:col-span-5 grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($t['features'] as $feat)
                                <div class="rounded-2xl bg-white border border-slate-200 p-4 flex items-center gap-2.5">
                                    <span class="w-6 h-6 rounded-lg bg-[#BEF264] text-[#052c24] flex items-center justify-center shrink-0">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span class="text-xs font-bold text-[#052c24]">{{ $feat }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- INTERAKTIF PILIHAN PAKET (GRATIS VS CUSTOM) --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Skema Kolaborasi</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Pilih Paket Sesuai Tahap Komunitasmu</h2>
            </div>
            <div class="inline-flex p-1 rounded-2xl bg-white border border-slate-200 shadow-xs self-start">
                <button type="button" @click="activePackage = 'gratis'"
                        :class="activePackage === 'gratis' ? 'bg-[#052c24] text-[#BEF264]' : 'text-slate-600'"
                        class="px-4 py-2 rounded-xl text-xs font-black transition">Community Service (Gratis)</button>
                <button type="button" @click="activePackage = 'custom'"
                        :class="activePackage === 'custom' ? 'bg-[#052c24] text-[#BEF264]' : 'text-slate-600'"
                        class="px-4 py-2 rounded-xl text-xs font-black transition">Program Mandiri (Custom)</button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div :class="activePackage === 'gratis' ? 'ring-4 ring-[#BEF264] scale-[1.01]' : 'opacity-85'"
                 class="rounded-3xl bg-[#052c24] text-white p-8 space-y-5 shadow-xl transition-all">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-[#BEF264] text-[#052c24] text-[10px] font-black uppercase">Favorit Komunitas</span>
                    <span class="text-sm font-black text-[#BEF264]">Rp 0 / Gratis</span>
                </div>
                <h3 class="text-2xl font-black">Program Community Service</h3>
                <p class="text-xs text-emerald-100/85 leading-relaxed">Buat kamu yang baru mulai dan ingin punya jejak digital rapi tanpa memikirkan biaya infrastruktur.</p>
                <ul class="space-y-2.5 text-xs text-emerald-50">
                    <li class="flex items-center gap-2"><span class="text-[#BEF264]">✓</span> Subdomain di jaringan yota.id / siyota.org</li>
                    <li class="flex items-center gap-2"><span class="text-[#BEF264]">✓</span> Hosting &amp; pemeliharaan dikelola tim YOTA</li>
                    <li class="flex items-center gap-2"><span class="text-[#BEF264]">✓</span> Pendampingan konten intensif</li>
                </ul>
                <a href="https://form.siyota.or.id/f/registrasi-program-digiservice" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase">
                    Daftar Community Service →
                </a>
            </div>

            <div :class="activePackage === 'custom' ? 'ring-4 ring-[#144D29]/40 scale-[1.01]' : 'opacity-90'"
                 class="rounded-3xl bg-white border-2 border-[#144D29] p-8 space-y-5 shadow-sm transition-all">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-[#144D29] text-[10px] font-black uppercase">Fleksibel &amp; Mandiri</span>
                    <span class="text-sm font-black text-[#144D29]">Custom</span>
                </div>
                <h3 class="text-2xl font-black text-[#052c24]">Program Mandiri (Custom)</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Cocok untuk mitra yang membutuhkan identitas digital sepenuhnya milik sendiri dengan kontrol penuh.</p>
                <ul class="space-y-2.5 text-xs text-slate-700">
                    <li class="flex items-center gap-2"><span class="text-[#144D29] font-black">✓</span> Domain eksklusif (.com / .id / .or.id)</li>
                    <li class="flex items-center gap-2"><span class="text-[#144D29] font-black">✓</span> Branding penuh sesuai karakter lembaga</li>
                    <li class="flex items-center gap-2"><span class="text-[#144D29] font-black">✓</span> Akses admin luas &amp; mandiri</li>
                </ul>
                <a href="https://form.siyota.or.id/f/registrasi-program-digiservice" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-black uppercase">
                    Konsultasi Paket Custom →
                </a>
            </div>
        </div>
    </section>

    {{-- INTERAKTIF 5-STEP ROADMAP --}}
    <section id="roadmap-digiservice" class="py-16 bg-white border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">The Roadmap (Interaktif)</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Perjalanan Kolaborasi Kita</h2>
            </div>

            @php
                $steps = [
                    ['01', 'Registrasi & Asesmen', 'Daftarkan akun diri & lembaga Anda, lalu lengkapi Dokumen Asesmen Awal sebagai potret kebutuhan komunitas.', 'Output: Profil Kebutuhan & Kesiapan'],
                    ['02', 'Verifikasi & Dialog', 'Tim YOTA meninjau dokumen dan mengundang Anda ke Jadwal Meeting Strategis untuk menyelaraskan visi.', 'Output: Kesepakatan Ruang Lingkup'],
                    ['03', 'Administrasi & MoU', 'Pengisian data konten detail serta penandatanganan Nota Kesepahaman (MoU) kolaborasi jangka panjang.', 'Output: MoU & Materi Konten'],
                    ['04', 'Tracing & Development', 'Pantau progres pembuatan sistem secara transparan melalui dashboard: Review → Pembuatan → Finalisasi.', 'Output: Staging & Demo Website'],
                    ['05', 'Deploy & Pendampingan', 'Setelah demo disetujui, website resmi deploy beserta pendampingan penggunaan dan diskusi rutin.', 'Output: Website Live + Bestie Kolaborasi'],
                ];
            @endphp

            <div class="grid grid-cols-2 sm:grid-cols-5 gap-3">
                @foreach($steps as $sIdx => [$num, $sTitle, $sDesc, $sOut])
                    <button type="button" @click="activeStep = {{ $sIdx }}"
                            :class="activeStep === {{ $sIdx }} ? 'bg-[#052c24] text-white border-[#052c24] shadow-md' : 'bg-[#F4F6F4] text-[#052c24] border-slate-200 hover:border-[#144D29]'"
                            class="rounded-2xl border p-4 text-left transition">
                        <span :class="activeStep === {{ $sIdx }} ? 'bg-[#BEF264] text-[#052c24]' : 'bg-white text-[#144D29]'"
                              class="inline-block px-2 py-0.5 rounded text-[10px] font-black mb-2">Langkah {{ $num }}</span>
                        <p class="text-xs font-extrabold">{{ $sTitle }}</p>
                    </button>
                @endforeach
            </div>

            <div class="rounded-3xl bg-[#F4F6F4] border border-slate-200 p-6 sm:p-8">
                @foreach($steps as $sIdx => [$num, $sTitle, $sDesc, $sOut])
                    <div x-show="activeStep === {{ $sIdx }}" x-transition class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                        <div class="space-y-2 max-w-2xl">
                            <span class="text-xs font-black text-emerald-700 uppercase">Tahap {{ $num }}</span>
                            <h3 class="text-xl font-black text-[#052c24]">{{ $sTitle }}</h3>
                            <p class="text-sm text-slate-600 leading-relaxed">{{ $sDesc }}</p>
                        </div>
                        <div class="rounded-2xl bg-white border border-slate-200 px-5 py-4 shrink-0">
                            <p class="text-[10px] font-black uppercase text-slate-400">Hasil Tahap Ini</p>
                            <p class="text-xs font-extrabold text-[#144D29] mt-1">{{ $sOut }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONTOH WEBSITE & PURWARUPA DIGISERVICE --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Contoh Website DigiService</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Showcase Model Website &amp; CMS Komunitas</h2>
                <p class="text-xs text-slate-600 mt-1">Pilih kategori di bawah untuk melihat pratinjau struktur website yang dapat dibangun melalui program DigiService.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach(['Portal Desa Wisata', 'Katalog UMKM', 'Sekolah & Pesantren', 'Komunitas Pemuda'] as $wIdx => $wLabel)
                    <button type="button" @click="activeShowcase = {{ $wIdx }}"
                            :class="activeShowcase === {{ $wIdx }} ? 'bg-[#052c24] text-[#BEF264] border-[#052c24]' : 'bg-white text-slate-700 border-slate-200 hover:border-[#144D29]'"
                            class="px-4 py-2 rounded-full border text-xs font-extrabold transition">
                        {{ $wLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        @php
            $showcases = [
                [
                    'badge' => 'Destinasi & Storytelling',
                    'brand' => 'Pesona Lembah Hijau',
                    'title' => 'Portal Desa Wisata & Ekowisata',
                    'url' => 'wisata-desa.siyota.org',
                    'tier' => 'Community Service (Gratis)',
                    'photo' => asset('image/digiservice-wisata.jpg'),
                    'cta' => 'Reservasi Kunjungan',
                    'desc' => 'Menampilkan potensi alam, rute kunjungan, cerita budaya lokal, paket edukasi wisata, serta tombol reservasi informasi terhubung WhatsApp atau formulir.',
                    'features' => ['Galeri Destinasi & Peta Rute', 'Artikel Cerita Lokal (CMS)', 'Formulir Reservasi Kunjungan', 'Optimasi Tampilan Mobile'],
                    'cards' => [
                        ['Pesona Alam & Air Terjun', 'Rute Trekking', asset('image/digiservice-wisata.jpg')],
                        ['Paket Edukasi Budaya', 'Mulai Rp 35rb', asset('image/ai-ruma-hero.jpg')],
                        ['Homestay & Pemandu', '12 Unit Siap', asset('image/ai-digiservice-hero.jpg')],
                    ],
                ],
                [
                    'badge' => 'Digitalisasi UMKM',
                    'brand' => 'Karya Lokal Nusantara',
                    'title' => 'Katalog Produk & Profil Usaha Lokal',
                    'url' => 'katalog-umkm.siyota.org',
                    'tier' => 'Community Service / Custom',
                    'photo' => asset('image/digiservice-umkm.jpg'),
                    'cta' => 'Pesan via WhatsApp',
                    'desc' => 'Membantu kelompok usaha dan pengrajin menampilkan katalog produk lengkap dengan harga, deskripsi bahan, kisah produksi, dan tautan pemesanan langsung.',
                    'features' => ['Etalase Produk per Kategori', 'Profil Pengrajin & Kelompok', 'Tombol Order Langsung', 'Update Stok & Harga Mudah'],
                    'cards' => [
                        ['Kopi & Madu Hutan', 'Rp 45.000', asset('image/digiservice-umkm.jpg')],
                        ['Anyaman Bambu Alami', 'Rp 85.000', asset('image/ai-ruma-hero.jpg')],
                        ['Olahan Pangan Sehat', 'Tersedia', asset('image/ai-digiservice-hero.jpg')],
                    ],
                ],
                [
                    'badge' => 'Lembaga Pendidikan',
                    'brand' => 'Portal Pendidikan Terpadu',
                    'title' => 'Portal Informasi Sekolah & Pesantren',
                    'url' => 'pesantren-digital.siyota.org',
                    'tier' => 'Community Service (Gratis)',
                    'photo' => asset('image/digiservice-sekolah.jpg'),
                    'cta' => 'Info Pendaftaran',
                    'desc' => 'Menghadirkan pusat informasi resmi lembaga pendidikan: profil kurikulum, berita kegiatan santri/siswa, galeri prestasi, dan alur pendaftaran peserta didik baru.',
                    'features' => ['Berita & Pengumuman Resmi', 'Profil Program & Asrama', 'Info Pendaftaran Online', 'Arsip Dokumen & Unduhan'],
                    'cards' => [
                        ['Berita Kegiatan Santri', 'Update Mingguan', asset('image/digiservice-sekolah.jpg')],
                        ['Kurikulum & Ekskul', '6 Program', asset('image/ai-digiservice-hero.jpg')],
                        ['Portal Informasi PPDB', 'Buka Online', asset('image/digiservice-komunitas.jpg')],
                    ],
                ],
                [
                    'badge' => 'Organisasi & Pemuda',
                    'brand' => 'Ruang Gerak Pemuda',
                    'title' => 'Hub Gerakan Sosial & Komunitas',
                    'url' => 'gerakan-pemuda.siyota.org',
                    'tier' => 'Community Service / Custom',
                    'photo' => asset('image/digiservice-komunitas.jpg'),
                    'cta' => 'Gabung Relawan',
                    'desc' => 'Wadah publikasi resmi organisasi kepemudaan, karang taruna, atau komunitas budaya untuk mendokumentasikan aksi sosial dan membuka kolaborasi relawan.',
                    'features' => ['Agenda & Rekap Kegiatan', 'Pendaftaran Anggota/Relawan', 'Laporan Dampak Sederhana', 'Integrasi Media Sosial'],
                    'cards' => [
                        ['Aksi Sosial & Lingkungan', 'Aktif Bulanan', asset('image/digiservice-komunitas.jpg')],
                        ['Open Recruitment Relawan', 'Formulir Online', asset('image/digiservice-sekolah.jpg')],
                        ['Jurnal & Dokumentasi', 'Arsip CMS', asset('image/digiservice-wisata.jpg')],
                    ],
                ],
            ];
        @endphp

        <div class="rounded-3xl bg-white border border-slate-200 p-6 sm:p-8 shadow-xs">
            @foreach($showcases as $wIdx => $sc)
                <div x-show="activeShowcase === {{ $wIdx }}" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    {{-- MINI BROWSER MOCKUP REALISTIS --}}
                    <div class="lg:col-span-7 rounded-2xl border border-slate-200 overflow-hidden shadow-xl bg-[#F8FAF8]">
                        <div class="bg-slate-100 border-b border-slate-200 px-4 py-2.5 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
                            </div>
                            <div class="flex-1 max-w-sm bg-white border border-slate-200 rounded-lg px-3 py-1 text-[11px] font-mono text-slate-500 truncate text-center">
                                https://{{ $sc['url'] }}
                            </div>
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-[#144D29] text-[10px] font-black">LIVE CMS</span>
                        </div>
                        <div class="p-4 sm:p-5 space-y-4">
                            {{-- Mini Website Navbar --}}
                            <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-white border border-slate-200/80 text-[10px]">
                                <span class="font-black text-[#052c24]">{{ $sc['brand'] }}</span>
                                <div class="hidden sm:flex items-center gap-3 text-slate-500 font-bold">
                                    <span class="text-[#144D29]">Beranda</span>
                                    <span>Program</span>
                                    <span>Galeri</span>
                                    <span>Kontak</span>
                                </div>
                                <span class="px-2.5 py-1 rounded-md bg-[#052c24] text-[#BEF264] font-black">{{ $sc['cta'] }}</span>
                            </div>

                            {{-- Mini Hero dengan Foto Realistis --}}
                            <div class="relative rounded-2xl overflow-hidden min-h-[175px] flex items-end p-5 text-white shadow-sm">
                                <img src="{{ $sc['photo'] }}" alt="{{ $sc['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#04211b]/95 via-[#052c24]/65 to-[#052c24]/25"></div>
                                <div class="relative z-10 space-y-1.5 max-w-md">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#BEF264] text-[#052c24] text-[9px] font-black uppercase">{{ $sc['badge'] }}</span>
                                    <h4 class="text-base sm:text-lg font-black leading-tight">{{ $sc['title'] }}</h4>
                                    <p class="text-[11px] text-emerald-100/90 line-clamp-2">{{ $sc['desc'] }}</p>
                                </div>
                            </div>

                            {{-- 3 Mini Cards dengan Foto Asli --}}
                            <div class="grid grid-cols-3 gap-2.5">
                                @foreach($sc['cards'] as [$cardTitle, $cardMeta, $cardImg])
                                    <div class="rounded-xl bg-white border border-slate-200 overflow-hidden shadow-2xs">
                                        <div class="h-16 overflow-hidden relative">
                                            <img src="{{ $cardImg }}" alt="{{ $cardTitle }}" class="w-full h-full object-cover">
                                            <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-[#052c24]/85 text-[#BEF264] text-[8px] font-black">{{ $cardMeta }}</span>
                                        </div>
                                        <div class="p-2.5">
                                            <p class="text-[10px] font-extrabold text-[#052c24] leading-snug">{{ $cardTitle }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- DETAIL FITUR & CTA --}}
                    <div class="lg:col-span-5 space-y-5">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#144D29] text-[10px] font-black uppercase">{{ $sc['tier'] }}</span>
                            <h3 class="text-2xl font-black text-[#052c24] mt-2">{{ $sc['title'] }}</h3>
                            <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">{{ $sc['desc'] }}</p>
                        </div>
                        <div class="space-y-2">
                            @foreach($sc['features'] as $feat)
                                <div class="rounded-xl bg-[#F4F6F4] px-4 py-2.5 flex items-center gap-2.5 text-xs font-bold text-[#052c24]">
                                    <span class="w-5 h-5 rounded-md bg-[#BEF264] text-[#052c24] flex items-center justify-center text-[10px] font-black shrink-0">✓</span>
                                    <span>{{ $feat }}</span>
                                </div>
                            @endforeach
                        </div>
                        <a href="https://form.siyota.or.id/f/registrasi-program-digiservice" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-black uppercase hover:bg-[#144D29] transition">
                            <span>Ajukan Website Model Ini</span>
                            <span>↗</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- FAQ INTERAKTIF --}}
    <section class="py-16 max-w-4xl mx-auto px-6 lg:px-8 space-y-6">
        <div class="text-center">
            <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Tanya Jawab</span>
            <h2 class="text-2xl font-black text-[#052c24] mt-1">Pertanyaan yang Sering Diajukan</h2>
        </div>

        @foreach([
            ['Apakah Program Community Service benar-benar gratis?', 'Ya, 100% gratis untuk komunitas/lembaga sosial yang memenuhi asesmen awal. Subdomain dan hosting dikelola oleh tim YOTA.'],
            ['Berapa lama proses pembuatan hingga website tayang?', 'Rata-rata 7–14 hari kerja setelah materi konten dan MoU dilengkapi pada Langkah 03.'],
            ['Apa bedanya DigiService dan RUMA?', 'DigiService berfokus pada transformasi digital (website, CMS, katalog UMKM, portal desa), sedangkan RUMA (Ruang Usaha Masyarakat) berfokus pada pendampingan kelompok lokal untuk hasil hutan, kebun, dan pertanian.'],
        ] as $fIdx => [$q, $a])
            <div class="rounded-2xl bg-white border border-slate-200 overflow-hidden">
                <button type="button" @click="openFaq = (openFaq === {{ $fIdx }} ? -1 : {{ $fIdx }})"
                        class="w-full px-6 py-4 text-left flex items-center justify-between gap-4 font-extrabold text-sm text-[#052c24]">
                    <span>{{ $q }}</span>
                    <span class="text-lg font-black text-[#144D29]" x-text="openFaq === {{ $fIdx }} ? '−' : '+'"></span>
                </button>
                <div x-show="openFaq === {{ $fIdx }}" x-transition class="px-6 pb-4 text-xs text-slate-600 leading-relaxed">
                    {{ $a }}
                </div>
            </div>
        @endforeach
    </section>

    @include('public.partials.subprogram-sdgs', ['sdgs' => [4, 9, 11, 17]])

</div>
@endsection
