@extends('public.layouts.app')

@section('title', 'RUMA — Ruang Usaha Masyarakat | The Community Space by YOTA')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]" x-data="{ activeSector: 0 }">

    {{-- HERO RUMA: RUANG USAHA MASYARAKAT + OVERLAY GRADIENT & LOGO BESAR --}}
    <section class="bg-[#04211b] text-white pt-28 sm:pt-36 pb-16 sm:pb-24 relative overflow-hidden">
        <img src="{{ asset('image/ai-ruma-hero.jpg') }}" alt="" aria-hidden="true" class="absolute inset-0 w-full h-full object-cover opacity-20 scale-105 pointer-events-none">
        <div class="absolute inset-0 bg-gradient-to-br from-[#04211b]/95 via-[#052c24]/88 to-[#144D29]/75 pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-10">
                <div class="inline-flex items-center gap-4 px-5 py-3 rounded-3xl bg-white/10 border border-white/20 backdrop-blur-md shadow-xl">
                    <img src="{{ asset('image/logo-ruma.png') }}" alt="RUMA Ruang Usaha Masyarakat" class="h-16 sm:h-20 w-auto rounded-2xl bg-white px-3 py-1.5 object-contain shadow-md">
                    <div class="text-left leading-tight">
                        <span class="block text-[11px] font-black uppercase tracking-widest text-[#BEF264]">The Community Space by YOTA</span>
                        <span class="block text-base sm:text-lg font-black text-white mt-0.5">RUMA · Ruang Usaha Masyarakat</span>
                        <span class="block text-[11px] text-emerald-100/80">Pendampingan Hutan, Kebun &amp; Pertanian</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach([11, 13, 15, 17] as $sdgNum)
                        <a href="{{ url('/sdgs') }}" title="SDG {{ $sdgNum }}" class="rounded-xl bg-white/10 p-1 border border-white/15 hover:scale-105 hover:border-[#BEF264] transition">
                            <img src="{{ asset('image/sdgs/sdg-' . $sdgNum . '.png') }}" alt="SDG {{ $sdgNum }}" class="w-11 h-11 sm:w-12 sm:h-12 rounded-lg object-contain">
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-6">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#BEF264]/15 border border-[#BEF264]/40 text-[#BEF264] text-xs font-extrabold uppercase tracking-wider">
                        Ruang Usaha Masyarakat (RUMA)
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-black tracking-tight leading-[1.12]">
                        Pendampingan Kelompok Lokal untuk <span class="text-[#BEF264]">Hasil Hutan, Kebun &amp; Pertanian</span>.
                    </h1>
                    <p class="text-sm sm:text-base text-emerald-100/85 leading-relaxed max-w-2xl">
                        <strong>RUMA (Ruang Usaha Masyarakat)</strong> adalah sub-program <strong>The Community Space by YOTA</strong> yang mendampingi kelompok tani, LMDH, dan pengelola kebun lokal meningkatkan nilai tambah hasil hutan bukan kayu, perkebunan, serta pertanian regeneratif.
                    </p>
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <a href="https://form.siyota.or.id/f/registrasi-kelompok-ruma" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-white hover:-translate-y-0.5 transition shadow-lg">
                            <span>Daftar Kelompok RUMA</span>
                            <span>↗</span>
                        </a>
                        <a href="https://ruma.siyota.or.id" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                            <span>Buka Portal RUMA ↗</span>
                        </a>
                        <a href="{{ route('public.biotag') }}"
                           class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                            <span>Ketertelusuran BioTag →</span>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 grid grid-cols-2 gap-3.5">
                    <div class="col-span-2 rounded-3xl overflow-hidden border border-white/15 shadow-2xl aspect-[16/9] relative group">
                        <img src="{{ asset('image/ai-ruma-hero.jpg') }}" alt="Ilustrasi RUMA Ruang Usaha Masyarakat Hasil Hutan, Kebun & Pertanian" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#052c24]/85 via-transparent to-transparent flex items-end p-4">
                            <span class="text-xs font-bold text-[#BEF264]">Penguatan Ekonomi Hutan, Kebun &amp; Pertanian Lokal</span>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-gradient-to-br from-emerald-900/80 to-[#04211b]/90 p-4 flex flex-col justify-between">
                        <div class="w-10 h-10 rounded-xl bg-[#BEF264]/20 text-[#BEF264] flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-black text-[#BEF264]">Hutan, Kebun &amp; Tani</p>
                            <p class="text-[11px] text-emerald-100/80">Pendampingan Kelompok Lokal</p>
                        </div>
                    </div>
                    <div class="rounded-2xl overflow-hidden border border-white/15 bg-white p-4 flex flex-col justify-between items-center text-center">
                        <img src="{{ asset('image/logo-ruma.png') }}" alt="Logo RUMA" class="h-16 w-auto object-contain">
                        <p class="text-[11px] font-extrabold text-[#052c24]">Ruang Usaha Masyarakat</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INTERAKTIF 3 SEKTOR PENDAMPINGAN RUMA --}}
    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Fokus Pendampingan Kelompok Lokal</span>
                <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">3 Sektor Utama Ruang Usaha Masyarakat</h2>
            </div>
            <div class="flex flex-wrap gap-2">
                @foreach(['Hasil Hutan', 'Perkebunan & Kebun', 'Pertanian Regeneratif'] as $idx => $tabLabel)
                    <button type="button" @click="activeSector = {{ $idx }}"
                            :class="activeSector === {{ $idx }} ? 'bg-[#052c24] text-[#BEF264] border-[#052c24]' : 'bg-white text-slate-700 border-slate-200'"
                            class="px-4 py-2 rounded-full border text-xs font-extrabold transition">
                        {{ $tabLabel }}
                    </button>
                @endforeach
            </div>
        </div>

        @php
            $sectors = [
                [
                    'title' => 'Pengolahan & Tata Niaga Hasil Hutan',
                    'desc' => 'Pendampingan kelompok masyarakat desa hutan (LMDH) dan pengelola kawasan dalam pemanfaatan Hasil Hutan Bukan Kayu (HHBK) secara lestari tanpa merusak tegakan hutan.',
                    'img' => asset('image/ai-biotag-hero.jpg'),
                    'points' => ['Madu hutan, bambu, rotan & kopi agroforestri', 'Pengemasan & standardisasi mutu produk', 'Terhubung ke titik konservasi BioTag'],
                ],
                [
                    'title' => 'Penguatan Komoditas Kebun Rakyat',
                    'desc' => 'Meningkatkan kapasitas petani kebun (kakao, kopi, teh, kapulaga, dan rempah lokal) mulai dari pasca-panen, pencatatan kualitas, hingga akses pasar digital.',
                    'img' => asset('image/ai-digiservice-hero.jpg'),
                    'points' => ['Pendampingan pasca-panen & fermentasi', 'Branding komoditas kebun lokal', 'Integrasi etalase UMKM via DigiService'],
                ],
                [
                    'title' => 'Pertanian Regeneratif & Pangan Lokal',
                    'desc' => 'Mendukung kelompok tani dan pemuda tani menerapkan pertanian ramah lingkungan, kompos organik, pembibitan produktif, dan ketahanan pangan desa.',
                    'img' => asset('image/ai-ruma-hero.jpg'),
                    'points' => ['Pembibitan sayur & tanaman produktif', 'Kolaborasi agritech bersama mitra Startup', 'Akses pemasaran langsung ke konsumen'],
                ],
            ];
        @endphp

        <div class="rounded-3xl bg-white border border-slate-200/80 p-6 sm:p-10 shadow-xs">
            @foreach($sectors as $idx => $s)
                <div x-show="activeSector === {{ $idx }}" x-transition class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-6 space-y-4">
                        <h3 class="text-2xl font-black text-[#052c24]">{{ $s['title'] }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $s['desc'] }}</p>
                        <ul class="space-y-2.5 pt-2">
                            @foreach($s['points'] as $pt)
                                <li class="flex items-center gap-2.5 text-xs font-bold text-[#144D29]">
                                    <span class="w-6 h-6 rounded-lg bg-[#BEF264] text-[#052c24] flex items-center justify-center shrink-0">✓</span>
                                    <span>{{ $pt }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="lg:col-span-6 rounded-2xl overflow-hidden border border-slate-200 aspect-[16/10] bg-slate-100">
                        <img src="{{ $s['img'] }}" alt="{{ $s['title'] }}" class="w-full h-full object-cover">
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- SINERGI RUMA x DIGISERVICE x BIOTAG --}}
    <section class="py-14 bg-white border-t border-slate-200/80">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="rounded-2xl bg-[#F4F6F4] border border-slate-200 p-6 space-y-3">
                    <img src="{{ asset('image/logo-ruma.png') }}" alt="RUMA" class="h-10 w-auto object-contain">
                    <h3 class="text-base font-black text-[#052c24]">1. RUMA (Hulu &amp; Produksi)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Pendampingan kelompok tani, hutan, dan kebun dalam menjaga mutu panen &amp; kelembagaan usaha.</p>
                </div>
                <a href="{{ route('public.biotag') }}" class="rounded-2xl bg-[#F4F6F4] border border-slate-200 hover:border-[#144D29] p-6 space-y-3 transition">
                    <img src="{{ asset('image/logo-biotag.png') }}" alt="BioTag" class="h-10 w-auto object-contain">
                    <h3 class="text-base font-black text-[#052c24]">2. BioTag (Titik Pohon &amp; Traceability)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Pemetaan koordinat pohon, lahan kebun, dan sumber mata air secara transparan &amp; terukur.</p>
                </a>
                <a href="{{ route('public.digiservice') }}" class="rounded-2xl bg-[#F4F6F4] border border-slate-200 hover:border-[#144D29] p-6 space-y-3 transition">
                    <img src="{{ asset('image/logo-digiservice.png') }}" alt="DigiService" class="h-10 w-auto object-contain">
                    <h3 class="text-base font-black text-[#052c24]">3. DigiService (Hilir &amp; Digital)</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">Website etalase, cerita produk, dan portal informasi kelompok usaha agar menjangkau pasar luas.</p>
                </a>
            </div>
        </div>
    </section>

    @include('public.partials.subprogram-sdgs', ['sdgs' => [11, 13, 15, 17]])

</div>
@endsection
