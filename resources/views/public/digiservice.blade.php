@extends('public.layouts.app')

@section('title', 'DigiService — The Community Space by YOTA | SIYOTA.OR.ID')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]">

    {{-- Sub-Brand Header Bar (The Community Space -> DigiService & RUMA) --}}
    <section class="bg-[#052c24] text-white pt-28 sm:pt-36 pb-16 sm:pb-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#BEF264 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl bg-white/10 border border-white/15">
                    <img src="{{ asset('image/logo.png') }}" alt="YOTA Adiwidya Center" class="h-7 w-auto object-contain">
                    <div class="text-left leading-tight">
                        <span class="block text-[10px] font-black uppercase tracking-widest text-[#BEF264]">The Community Space by YOTA</span>
                        <span class="block text-xs font-bold text-white">Sub-Program: DigiService</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('public.digiservice') }}" class="px-4 py-2 rounded-full bg-[#BEF264] text-[#052c24] text-xs font-black">
                        DigiService
                    </a>
                    <a href="{{ route('public.ruma') }}" class="px-4 py-2 rounded-full bg-white/10 text-white hover:bg-white/20 text-xs font-bold transition">
                        RUMA
                    </a>
                </div>
            </div>

            <div class="max-w-3xl space-y-6">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#BEF264]/15 border border-[#BEF264]/40 text-[#BEF264] text-xs font-extrabold uppercase tracking-wider">
                    100% Impact, No Gatekeeping!
                </span>
                <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.12]">
                    Ubah Ide Jadi <span class="text-[#BEF264]">Dampak</span> Lewat Sentuhan Digital.
                </h1>
                <p class="text-sm sm:text-base text-emerald-100/85 leading-relaxed max-w-2xl">
                    <strong>DigiService</strong> (bagian dari ekosistem <strong>The Community Space by YOTA</strong>) hadir buat kamu yang lagi merintis, minim modal, tapi punya mimpi besar buat umat. Kolaborasi bareng bikin narasi lokalmu mendunia!
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="https://community.siyota.org/register" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-white transition shadow-lg">
                        <span>Mulai Kolaborasi</span>
                        <span>→</span>
                    </a>
                    <a href="#tentang-digiservice"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                        <span>Tentang Kami</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Zero to Hero & Philosophy --}}
    <section id="tentang-digiservice" class="py-16 bg-white border-b border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Zero to Hero · Social Impact</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] tracking-tight">
                    Gerak Bareng untuk Dampak Nyata: Menghubungkan Cerita Lokal, Menguatkan Akar Budaya.
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Kami percaya, perubahan besar tidak selalu lahir dari ruang yang ramai. Justru sering muncul dari desa, komunitas kecil, dan ruang sosial yang selama ini berjalan dalam senyap.
                </p>
                <blockquote class="rounded-2xl bg-[#F4F6F4] border-l-4 border-[#144D29] p-5 text-sm font-semibold italic text-[#052c24]">
                    “Kami berpihak pada mereka yang berani memulai, meski dengan keterbatasan, demi dampak yang lebih luas.”
                </blockquote>
            </div>
            <div class="lg:col-span-5 grid grid-cols-2 gap-4">
                @foreach([
                    ['title' => 'Baru Mulai', 'sub' => 'Pendampingan dari nol'],
                    ['title' => 'Modal Terbatas', 'sub' => 'Opsi gratis tanpa biaya'],
                    ['title' => 'Revenue Awal', 'sub' => 'Siap tumbuh berkelanjutan'],
                    ['title' => 'Misi Sosial', 'sub' => 'Berorientasi manfaat umat'],
                ] as $card)
                    <div class="rounded-2xl bg-[#F4F6F4] border border-slate-200/80 p-5">
                        <p class="text-base font-black text-[#144D29]">{{ $card['title'] }}</p>
                        <p class="text-xs text-slate-600 mt-1">{{ $card['sub'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Target Ekosistem --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Siapa yang Kami Dampingi</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Ekosistem Komunitas &amp; Lembaga</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach([
                ['title' => 'Desa Wisata', 'desc' => 'Mengangkat potensi alam dan cerita lokal agar dikenal lebih luas.'],
                ['title' => 'Komunitas Budaya', 'desc' => 'Menjaga tradisi, seni, dan identitas lokal agar tetap hidup.'],
                ['title' => 'Pelaku UMKM Lokal', 'desc' => 'Mendampingi usaha kecil merintis ekosistem digital yang sehat.'],
                ['title' => 'Sekolah & Pesantren', 'desc' => 'Transformasi pendidikan dengan teknologi yang inklusif.'],
                ['title' => 'Org. Kepemudaan', 'desc' => 'Ruang tumbuh ide, kolaborasi, dan inovasi anak muda.'],
                ['title' => 'Pemerintah Desa', 'desc' => 'Mendorong keterbukaan informasi pelayanan publik digital.'],
            ] as $target)
                <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs">
                    <h3 class="text-base font-extrabold text-[#052c24]">{{ $target['title'] }}</h3>
                    <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $target['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Layanan Digital & Paket Program --}}
    <section class="py-16 bg-white border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-10">
            <div class="max-w-2xl">
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Kolaborasi yang Berdampak</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Layanan Digital yang Relevan &amp; Membumi</h2>
                <p class="text-sm text-slate-600 mt-2">
                    Kami bantu komunitas, UMKM, dan ruang sosial naik kelas lewat solusi digital yang simpel, fungsional, dan bisa dikelola bareng. Bukan cuma online — tapi berdaya.
                </p>
            </div>

            <div class="rounded-3xl bg-[#F4F6F4] border border-slate-200 p-6 sm:p-8 space-y-5">
                <h3 class="text-lg font-black text-[#052c24]">Website CMS &amp; Profil Digital</h3>
                <p class="text-xs sm:text-sm text-slate-600">Platform digital yang kami rancang supaya komunitas bisa mengelola cerita, karya, dan informasi mereka sendiri — tanpa ribet, tanpa bergantung terus.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    @foreach([
                        ['Profil Digital', 'Rumah online untuk identitas dan cerita komunitas.'],
                        ['Katalog & Layanan', 'Etalase produk, jasa, atau potensi lokal.'],
                        ['Ruang Cerita', 'Artikel, dokumentasi, dan update kegiatan.'],
                        ['Terhubung Sosial Media', 'Sekali posting, nyebar ke berbagai kanal.'],
                    ] as [$t, $d])
                        <div class="rounded-2xl bg-white border border-slate-200 p-4">
                            <p class="text-xs font-extrabold text-[#144D29]">{{ $t }}</p>
                            <p class="text-[11px] text-slate-600 mt-1">{{ $d }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="rounded-3xl bg-[#052c24] text-white p-7 space-y-4 shadow-lg">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#BEF264] text-[#052c24] text-[10px] font-black uppercase">Favorit Komunitas</span>
                    <h3 class="text-xl font-black">Program Community Service — Gratis, Tanpa Biaya</h3>
                    <p class="text-xs text-emerald-100/85">Buat kamu yang baru mulai dan pengen punya jejak digital yang rapi tanpa harus mikir biaya.</p>
                    <ul class="space-y-2 text-xs text-emerald-50">
                        <li>• Subdomain di jaringan yota.id / siyota.org</li>
                        <li>• Hosting dikelola tim YOTA</li>
                        <li>• Pendampingan konten intensif</li>
                    </ul>
                </div>

                <div class="rounded-3xl bg-white border-2 border-[#144D29] p-7 space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-emerald-100 text-[#144D29] text-[10px] font-black uppercase">Custom</span>
                    <h3 class="text-xl font-black text-[#052c24]">Program Mandiri (Custom) — Fleksibel &amp; Mandiri</h3>
                    <p class="text-xs text-slate-600">Cocok buat mitra yang butuh identitas digital sepenuhnya milik sendiri dengan kontrol penuh.</p>
                    <ul class="space-y-2 text-xs text-slate-700">
                        <li>• Domain eksklusif (.com/.id/dll)</li>
                        <li>• Branding penuh sesuai karakter lembaga</li>
                        <li>• Akses admin luas &amp; mandiri</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- 4 Pilar Transformasi Digital --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Platform Kolaborasi Transformasi Digital</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Katalisator Ekonomi Kreatif &amp; Wisata Berkelanjutan</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach([
                ['Digitalisasi UMKM', 'Membantu pelaku usaha lokal bermigrasi ke ekosistem digital (produk & jasa) dengan cepat, mudah, dan terintegrasi.', ['Branding Digital', 'Katalog Produk']],
                ['Destinasi Wisata', 'Digitalisasi destinasi wisata alam dan budaya untuk meningkatkan eksposur narasi lokal secara nasional maupun global.', ['Storytelling Wisata', 'Reservasi Informasi']],
                ['Portal Informasi', 'Penyediaan portal berita & informasi lokal berbasis CMS guna memperkuat literasi digital masyarakat di tingkat desa.', ['News Portal', 'Literasi Digital']],
                ['Capacity Building', 'Peningkatan kapasitas mitra melalui workshop, diskusi strategi pemasaran digital, dan pengelolaan konten berkelanjutan.', ['Workshop Intensif', 'Konsultasi Strategi']],
            ] as [$title, $desc, $tags])
                <div class="rounded-2xl bg-white border border-slate-200/80 p-6 flex flex-col justify-between gap-4">
                    <div>
                        <h3 class="text-base font-extrabold text-[#052c24]">{{ $title }}</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $desc }}</p>
                    </div>
                    <div class="flex flex-wrap gap-1.5">
                        @foreach($tags as $tag)
                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-[#144D29] text-[10px] font-bold">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- The Roadmap (5 Langkah) --}}
    <section class="py-16 bg-white border-y border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">The Roadmap</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Perjalanan Kolaborasi Kita</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                @foreach([
                    ['01', 'Registrasi & Asesmen', 'Daftarkan akun diri & lembaga Anda, lalu lengkapi Dokumen Asesmen Awal sebagai potret kebutuhan komunitas.'],
                    ['02', 'Verifikasi & Dialog', 'Tim meninjau dokumen Anda dan menjadwalkan Meeting Strategis untuk menyelaraskan visi.'],
                    ['03', 'Administrasi & MoU', 'Pengisian data konten detail serta penandatanganan Nota Kesepahaman (MoU) kolaborasi.'],
                    ['04', 'Tracing & Development', 'Pantau progres pembuatan sistem secara transparan: Review → Pembuatan → Finalisasi.'],
                    ['05', 'Deploy & Pendampingan', 'Setelah demo disetujui, website resmi deploy beserta pendampingan penggunaan dan diskusi rutin.'],
                ] as [$num, $title, $desc])
                    <div class="rounded-2xl bg-[#F4F6F4] border border-slate-200/80 p-5 space-y-2">
                        <span class="inline-block px-2.5 py-0.5 rounded-lg bg-[#052c24] text-[#BEF264] text-[10px] font-black">Langkah {{ $num }}</span>
                        <h3 class="text-sm font-extrabold text-[#052c24]">{{ $title }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Bestie Kolaborasi & Jejaring --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-10">
        <div class="rounded-3xl bg-[#052c24] text-white p-8 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-3">
                <span class="text-[11px] font-black uppercase tracking-widest text-[#BEF264]">More Than Just a Website!</span>
                <h2 class="text-2xl sm:text-3xl font-black">Gak Cuma Jadi Website, Tapi Jadi Bestie Kolaborasi!</h2>
                <p class="text-xs sm:text-sm text-emerald-100/85 leading-relaxed">
                    Begitu bergabung di The Community Space (DigiService &amp; RUMA), Anda otomatis masuk ke ekosistem komunitas seluruh Indonesia.
                </p>
            </div>
            <div class="lg:col-span-5 space-y-3">
                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-xs font-extrabold text-[#BEF264]">Forum Diskusi Online</p>
                    <p class="text-xs text-emerald-50 mt-1">Berbagi cerita, tantangan, dan inspirasi lintas komunitas Indonesia.</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4">
                    <p class="text-xs font-extrabold text-[#BEF264]">Seminar Strategis</p>
                    <p class="text-xs text-emerald-50 mt-1">Belajar strategi branding, leadership, dan manajemen digital bersama para praktisi.</p>
                </div>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-lg font-black text-[#052c24]">Jejaring Komunitas &amp; Mitra Awal</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach([
                    ['UNIT SEARCH AND RESCUE PRAMUKA UIN BANDUNG', '#Organisasi Kepemudaan'],
                    ['DAYAN HOME STAY', '#Desa Wisata'],
                    ['Healing In Bontang', '#Desa Wisata'],
                    ['Pemuda Pelopor Kabupaten Bandung', '#Organisasi Kepemudaan'],
                ] as [$org, $tag])
                    <div class="rounded-2xl bg-white border border-slate-200 p-5">
                        <span class="text-[10px] font-bold text-emerald-700">{{ $tag }}</span>
                        <p class="text-xs font-extrabold text-[#052c24] mt-1">{{ $org }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

</div>
@endsection
