@extends('public.layouts.app')

@section('title', 'RUMA — The Community Space by YOTA | SIYOTA.OR.ID')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]" x-data="{ activePillar: 0 }">

    {{-- HERO SPLIT + GALERI VISUAL --}}
    <section class="bg-[#052c24] text-white pt-28 sm:pt-36 pb-16 sm:pb-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#BEF264 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl bg-white/10 border border-white/15 backdrop-blur-xs">
                    <img src="{{ asset('image/logo.png') }}" alt="YOTA Adiwidya Center" class="h-7 w-auto object-contain">
                    <div class="text-left leading-tight">
                        <span class="block text-[10px] font-black uppercase tracking-widest text-[#BEF264]">The Community Space by YOTA</span>
                        <span class="block text-xs font-bold text-white">Sub-Program: RUMA</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('public.digiservice') }}" class="px-4 py-2 rounded-full bg-white/10 text-white hover:bg-white/20 text-xs font-bold transition">
                        DigiService
                    </a>
                    <a href="{{ route('public.ruma') }}" class="px-4 py-2 rounded-full bg-[#BEF264] text-[#052c24] text-xs font-black shadow-sm">
                        RUMA
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#BEF264]/15 border border-[#BEF264]/40 text-[#BEF264] text-xs font-extrabold uppercase tracking-wider">
                        Rumah Kolaborasi &amp; Ketangguhan Komunitas
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.12]">
                        RUMA: Ruang Tumbuh Bersama untuk <span class="text-[#BEF264]">Komunitas &amp; Aksi Nyata</span>.
                    </h1>
                    <p class="text-sm sm:text-base text-emerald-100/85 leading-relaxed max-w-2xl">
                        <strong>RUMA</strong> adalah bagian dari <strong>The Community Space by YOTA</strong> yang menjadi rumah kolaborasi, pendampingan program akar rumput, serta penguatan kapasitas komunitas dan keluarga tangguh.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="https://ruma.siyota.or.id" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-white hover:-translate-y-0.5 transition shadow-lg">
                            <span>Buka Portal RUMA</span>
                            <span>↗</span>
                        </a>
                        <a href="{{ route('public.digiservice') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                            <span>Lihat DigiService</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="col-span-2 rounded-3xl overflow-hidden border border-white/15 shadow-2xl aspect-[16/9] relative group">
                        <img src="{{ asset('image/fyota1.jpg') }}" alt="Aktivitas RUMA" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#052c24]/85 via-transparent to-transparent flex items-end p-4">
                            <span class="text-xs font-bold text-[#BEF264]">Pendampingan Program &amp; Komunitas Lokal</span>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 aspect-[4/3]">
                        <img src="{{ asset('image/e1.jpg') }}" alt="Edukasi Komunitas" class="w-full h-full object-cover">
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-white/10 p-4 flex flex-col justify-between">
                        <img src="{{ asset('image/yota2.png') }}" alt="Ilustrasi RUMA" class="w-12 h-12 object-contain">
                        <div>
                            <p class="text-xs font-black text-[#BEF264]">Ekosistem Terhubung</p>
                            <p class="text-[11px] text-emerald-100/80">HUB · EDU · OS · DigiService</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTERAKTIF PILAR RUMA --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Ekosistem The Community Space</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Jelajahi Pilar Layanan RUMA</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach(['Inisiatif & Mentoring', 'Sinergi HUB & OS', 'Integrasi DigiService'] as $idx => $tabLabel)
                    <button type="button" @click="activePillar = {{ $idx }}"
                            :class="activePillar === {{ $idx }} ? 'bg-[#052c24] text-[#BEF264] border-[#052c24]' : 'bg-white text-slate-700 border-slate-200'"
                            class="px-4 py-2 rounded-full border text-xs font-extrabold transition">
                        {{ $tabLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        @php
            $rumaPillars = [
                [
                    'title' => 'Rumah Inisiatif & Mentoring',
                    'desc' => 'Mendampingi komunitas lokal merumuskan program sosial, konservasi, dan literasi dari tahap ide hingga eksekusi lapangan bersama mentor praktisi.',
                    'img' => asset('image/kerja2.png'),
                    'points' => ['Klinik Ide & Perencanaan Program', 'Pendampingan Mentor Berpengalaman', 'Evaluasi Dampak Berkelanjutan'],
                ],
                [
                    'title' => 'Sinergi Ekosistem YOTA HUB & OS',
                    'desc' => 'Terhubung langsung dengan relawan, event, kelas YOTA EDU, dan sistem manajemen aksi lapangan YOTA OS secara transparan.',
                    'img' => asset('image/hub.png'),
                    'points' => ['Rekam Jejak & Sertifikasi Relawan', 'Akses Kelas YOTA EDU', 'Pelaporan Transparan via YOTA OS'],
                ],
                [
                    'title' => 'Integrasi Penuh dengan DigiService',
                    'desc' => 'Komunitas dampingan RUMA berkesempatan mendapatkan dukungan transformasi digital dan website melalui program DigiService.',
                    'img' => asset('image/foto1.jpg'),
                    'points' => ['Website Profil & Katalog Gratis', 'Publikasi Cerita di SIYOTA.OR.ID', 'Pelatihan Pengelolaan Konten Digital'],
                ],
            ];
        @endphp

        <div class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-10 shadow-xs">
            @foreach($rumaPillars as $idx => $p)
                <div x-show="activePillar === {{ $idx }}" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 space-y-4">
                        <h3 class="text-2xl font-black text-[#052c24]">{{ $p['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $p['desc'] }}</p>
                        <ul class="space-y-2.5 pt-2">
                            @foreach($p['points'] as $pt)
                                <li class="flex items-center gap-2.5 text-xs font-bold text-[#144D29]">
                                    <span class="w-6 h-6 rounded-lg bg-[#BEF264] text-[#052c24] flex items-center justify-center shrink-0">✓</span>
                                    <span>{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="lg:col-span-6 rounded-2xl overflow-hidden border border-slate-200 aspect-[16/10] bg-slate-100">
                        <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
