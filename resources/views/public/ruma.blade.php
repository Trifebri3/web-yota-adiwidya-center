@extends('public.layouts.app')

@section('title', 'RUMA — The Community Space by YOTA | SIYOTA.OR.ID')

@section('content')
<div class="bg-[#F4F6F4] min-h-screen font-['Plus_Jakarta_Sans'] text-[#052c24]">

    <section class="bg-[#052c24] text-white pt-28 sm:pt-36 pb-16 sm:pb-24 relative overflow-hidden">
        <div class="absolute inset-0 opacity-10 pointer-events-none" style="background-image: radial-gradient(#BEF264 1px, transparent 1px); background-size: 28px 28px;"></div>
        <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <div class="inline-flex items-center gap-3 px-4 py-2 rounded-2xl bg-white/10 border border-white/15">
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
                    <a href="{{ route('public.ruma') }}" class="px-4 py-2 rounded-full bg-[#BEF264] text-[#052c24] text-xs font-black">
                        RUMA
                    </a>
                </div>
            </div>

            <div class="max-w-3xl space-y-6">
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
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-white transition shadow-lg">
                        <span>Buka Portal RUMA</span>
                        <span>↗</span>
                    </a>
                    <a href="{{ route('public.digiservice') }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-2xl border border-white/25 text-white text-xs font-bold hover:bg-white/10 transition">
                        <span>Lihat DigiService</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="max-w-2xl">
            <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Ekosistem The Community Space</span>
            <h2 class="text-2xl sm:text-3xl font-black text-[#052c24] mt-1">Pilar Layanan RUMA</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach([
                ['Rumah Inisiatif & Mentoring', 'Mendampingi komunitas lokal merumuskan program sosial, konservasi, dan literasi dari tahap ide hingga eksekusi lapangan.'],
                ['Sinergi Ekosistem YOTA HUB', 'Terhubung langsung dengan relawan, event, kelas YOTA EDU, dan sistem manajemen aksi lapangan YOTA OS.'],
                ['Integrasi DigiService', 'Komunitas dampingan RUMA berkesempatan mendapatkan dukungan transformasi digital dan website melalui program DigiService.'],
            ] as [$title, $desc])
                <div class="rounded-3xl bg-white border border-slate-200/80 p-7 shadow-xs space-y-2">
                    <h3 class="text-base font-extrabold text-[#052c24]">{{ $title }}</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

</div>
@endsection
