@extends('public.layouts.app')

@section('title', 'BioTag by YOTA — Pemetaan Titik Pohon & Konservasi | SIYOTA.OR.ID')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]"
     x-data="{ activeFeature: 0, activeTree: 0 }">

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
                    ['Perlindungan Kawasan Sumber Mata Air', 'Memfokuskan penanaman dan pemantauan pada zona tangkapan air (catchment area), hulu sungai, serta lahan rawan longsor bersama LMDH.', ['Zona Mata Air Hulu', 'Mitigasi Erosi & Longsor', 'Konservasi Flora Lokal']],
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

    {{-- INTERAKTIF SIMULASI / CONTOH TITIK POHON BIOTAG --}}
    <section id="simulasi-biotag" class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div>
            <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Contoh Data Titik Lapangan</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Inspektor Titik Pohon BioTag</h2>
            <p class="text-xs text-slate-600 mt-1">Pilih salah satu tag pohon di bawah untuk melihat detail pencatatan geo-tagging.</p>
        </div>

        @php
            $sampleTrees = [
                ['code' => 'BT-CSW-001', 'species' => 'Kopi Arabika & Pohon Pelindung', 'location' => 'Kawasan Mata Air Cisewu, Garut', 'coords' => '-7.38124, 107.49812', 'partner' => 'LMDH Marga Mukti × RUMA', 'status' => 'Sehat · Tumbuh Aktif'],
                ['code' => 'BT-ARM-014', 'species' => 'Bambu Konservasi Penahan Lereng', 'location' => 'Zona Hulu Girimulya / Artapela', 'coords' => '-7.16420, 107.72190', 'partner' => 'Basecamp Artapela × SAR Pramuka UIN', 'status' => 'Sehat · Penguatan Akar'],
                ['code' => 'BT-PNR-042', 'species' => 'Pohon Endemik Penyerap Air', 'location' => 'Panorama Puncak Besar', 'coords' => '-7.21850, 107.68440', 'partner' => 'Panorama Puncak Besar × YOTA', 'status' => 'Terverifikasi Lapangan'],
            ];
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <div class="lg:col-span-5 space-y-3">
                @foreach($sampleTrees as $tIdx => $tree)
                    <button type="button" @click="activeTree = {{ $tIdx }}"
                            :class="activeTree === {{ $tIdx }} ? 'bg-[#052c24] text-white border-[#052c24] shadow-md' : 'bg-white text-[#052c24] border-slate-200 hover:border-[#144D29]'"
                            class="w-full rounded-2xl border p-4 text-left transition flex items-center justify-between gap-3">
                        <div>
                            <span :class="activeTree === {{ $tIdx }} ? 'bg-[#BEF264] text-[#052c24]' : 'bg-emerald-50 text-[#144D29]'"
                                  class="inline-block px-2.5 py-0.5 rounded text-[10px] font-black mb-1">{{ $tree['code'] }}</span>
                            <p class="text-sm font-extrabold">{{ $tree['species'] }}</p>
                            <p :class="activeTree === {{ $tIdx }} ? 'text-emerald-100/80' : 'text-slate-500'" class="text-xs">{{ $tree['location'] }}</p>
                        </div>
                        <span class="text-sm font-black">→</span>
                    </button>
                @endforeach
            </div>

            <div class="lg:col-span-7 rounded-3xl bg-white border border-slate-200 p-7 shadow-xs">
                @foreach($sampleTrees as $tIdx => $tree)
                    <div x-show="activeTree === {{ $tIdx }}" x-transition class="space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                            <div>
                                <span class="text-[10px] font-black uppercase tracking-widest text-emerald-700">Tag ID: {{ $tree['code'] }}</span>
                                <h3 class="text-xl font-black text-[#052c24] mt-0.5">{{ $tree['species'] }}</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">{{ $tree['status'] }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div class="rounded-2xl bg-[#F4F6F4] p-4">
                                <p class="text-[10px] font-bold uppercase text-slate-400">Lokasi Kawasan</p>
                                <p class="font-extrabold text-[#052c24] mt-1">{{ $tree['location'] }}</p>
                            </div>
                            <div class="rounded-2xl bg-[#F4F6F4] p-4">
                                <p class="text-[10px] font-bold uppercase text-slate-400">Koordinat GPS</p>
                                <p class="font-mono font-extrabold text-[#144D29] mt-1">{{ $tree['coords'] }}</p>
                            </div>
                            <div class="sm:col-span-2 rounded-2xl bg-[#F4F6F4] p-4">
                                <p class="text-[10px] font-bold uppercase text-slate-400">Kelompok &amp; Mitra Pengelola</p>
                                <p class="font-extrabold text-[#052c24] mt-1">{{ $tree['partner'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('public.partials.subprogram-sdgs', ['sdgs' => [13, 15, 11, 17]])

</div>
@endsection
