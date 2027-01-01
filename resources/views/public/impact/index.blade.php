@extends('public.layouts.app')

@section('content')
<main class="bg-[#FDFDFB] min-h-screen pt-44 pb-32 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6">

        {{-- 1. HERO & COUNTER (Hemat Ruang) --}}
        <header class="grid lg:grid-cols-2 gap-16 items-center mb-24">
            <div>
                <h2 class="text-xs font-black uppercase tracking-[0.5em] text-lime-600 mb-6">{{ __('impact.intelligence_tag') }}</h2>
                <h1 class="text-6xl md:text-7xl font-black text-[#052c24] leading-[0.85] tracking-tighter uppercase mb-10 italic">
                    {{ __('impact.hero_title') }} <br><span class="text-slate-300 not-italic">{{ __('impact.hero_subtitle') }}</span>
                </h1>
                <p class="text-xl text-slate-500 font-medium leading-relaxed max-w-xl">
                    {{ __('impact.hero_description') }}
                </p>
            </div>

            {{-- Grid Counter (Top 4) --}}
            <div class="grid grid-cols-2 gap-4">
                @foreach($globalStats as $stat)
                <div class="p-8 bg-[#052c24] rounded-[2.5rem] group hover:bg-lime-400 transition-all duration-500 shadow-xl shadow-[#052c24]/20">
                    <div class="text-4xl font-black text-lime-400 group-hover:text-[#052c24] transition-colors mb-2 tracking-tighter">
                        {{ number_format($stat['value'], 0, ',', '.') }}<span class="text-[0.6em] ml-1 opacity-80">{{ $stat['symbol'] }}</span>
                    </div>
                    <div class="text-[9px] font-black uppercase tracking-widest text-white/40 group-hover:text-[#052c24]/60">
                        {{ $stat['label_'.app()->getLocale()] ?? $stat['label_id'] }}
                    </div>
                </div>
                @endforeach
            </div>
        </header>

        {{-- 2. ANALYTICS & TABLE (Dashboard Style) --}}
        <div class="grid lg:grid-cols-12 gap-8 mb-32 items-start">

            {{-- Distribusi (Chart) --}}
            <div class="lg:col-span-4 bg-white rounded-[3rem] p-10 border border-slate-100 shadow-sm">
                <h3 class="text-sm font-black text-[#052c24] uppercase tracking-widest mb-10">{{ __('impact.distribution_title') }}</h3>
                <div class="relative w-full aspect-square mx-auto">
                    <canvas id="categoryChart"></canvas>
                    <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                        <span class="text-4xl font-black text-[#052c24]">{{ $totalCount }}</span>
                        <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Reports</span>
                    </div>
                </div>
            </div>

            {{-- Tabel Rekapitulasi (SEMUA DATA) --}}
            <div class="lg:col-span-8 bg-white rounded-[3rem] border border-slate-100 shadow-sm overflow-hidden flex flex-col h-full">
                <div class="p-8 border-b border-slate-50 flex justify-between items-center bg-slate-50/30">
                    <div>
                        <h3 class="text-xs font-black text-[#052c24] uppercase tracking-widest">Rekapitulasi Dampak (SROI &amp; Multiplier Effect)</h3>
                        <p class="text-[11px] text-slate-400 mt-1">Agregasi metrik langsung, fasilitas komunitas/desa, dan proyek YOTA OS.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <span class="w-2 h-2 bg-lime-500 rounded-full animate-pulse"></span>
                        <span class="text-[9px] font-black text-slate-400 uppercase italic">Live Data</span>
                    </div>
                </div>
                <div class="overflow-y-auto max-h-[450px] no-scrollbar">
                    <table class="w-full text-left">
                        <tbody class="divide-y divide-slate-50">
                            @foreach($tableStats as $stat)
                            <tr class="hover:bg-slate-50 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="text-sm font-black text-[#052c24] uppercase group-hover:text-lime-600">
                                        {{ $stat['label_'.app()->getLocale()] ?? $stat['label_id'] }}
                                    </div>
                                    <div class="text-[9px] text-slate-400 font-bold uppercase tracking-widest opacity-60">
                                        {{ $stat['sub_id'] ?: 'Verified Metric' }}
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <span class="text-2xl font-black text-[#052c24] tracking-tighter">
                                        {{ number_format($stat['value'], 0, ',', '.') }}<span class="text-lime-500 ml-0.5">{{ $stat['symbol'] }}</span>
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- Footer Tabel --}}
                <div class="mt-auto p-6 bg-slate-50/50 border-t border-slate-100 flex justify-between items-center">
                    <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">
                        Tersinkronisasi otomatis · Impact Report OMC &amp; YOTA OS
                    </p>
                    <span class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Total: {{ $tableStats->count() }} Kategori Dampak</span>
                </div>
            </div>
        </div>
        {{-- 2B. KONTRIBUSI TERHADAP UN SUSTAINABLE DEVELOPMENT GOALS (SDGs) --}}
        @php
            $activeSdg = (int) request()->query('sdg', 0);
            $sdgAlignments = [
                [
                    'num' => 4,
                    'color' => '#C5192D',
                    'name' => 'Quality Education',
                    'name_id' => 'Pendidikan Berkualitas',
                    'pillar' => '01 · Youth Development & 06 · Knowledge, Publication & Advocacy',
                    'desc' => 'Meningkatkan literasi anak & pemuda melalui buku edukatif, boardgame SAVIORA, pelatihan STEM, dan kelas gratis di YOTA EDU.',
                    'programs' => 'YOTA EDU, Buku Generasi Resilience, Literasi Sekolah',
                ],
                [
                    'num' => 9,
                    'color' => '#FD6925',
                    'name' => 'Industry, Innovation & Infrastructure',
                    'name_id' => 'Inovasi & Teknologi Tepat Guna',
                    'pillar' => '04 · Innovation & Research',
                    'desc' => 'Mengembangkan riset terapan dan teknologi tepat guna berbasis AIoT, robotika edukatif, serta perangkat pemantau lingkungan.',
                    'programs' => 'Smart Farming AIoT, Robotika Edukasi, Riset Terapan',
                ],
                [
                    'num' => 11,
                    'color' => '#FD9D24',
                    'name' => 'Sustainable Cities & Communities',
                    'name_id' => 'Komunitas & Desa Tangguh',
                    'pillar' => '05 · Disaster Resilience & 02 · Community Empowerment',
                    'desc' => 'Membangun kesiapsiagaan bencana ramah anak & keluarga, fasilitas pengelolaan sampah tingkat desa, serta ketangguhan komunitas lokal.',
                    'programs' => 'YOTA Siaga Bencana Anak, Pengabdian & Fasilitas Desa',
                ],
                [
                    'num' => 13,
                    'color' => '#3F7E44',
                    'name' => 'Climate Action',
                    'name_id' => 'Penanganan Perubahan Iklim',
                    'pillar' => '03 · Environmental Conservation',
                    'desc' => 'Aksi nyata mitigasi perubahan iklim melalui penghijauan kawasan sumber mata air, edukasi ekologi, dan pemantauan jejak karbon.',
                    'programs' => 'Konservasi Mata Air, Green Action Quest, Pemantauan Iklim',
                ],
                [
                    'num' => 15,
                    'color' => '#56C02B',
                    'name' => 'Life on Land',
                    'name_id' => 'Ekosistem Daratan',
                    'pillar' => '03 · Environmental Conservation',
                    'desc' => 'Pemulihan keanekaragaman hayati, rehabilitasi lahan kritis, dan penguatan ekonomi hijau berbasis pertanian regeneratif.',
                    'programs' => 'Penanaman Pohon Berkelanjutan, Pertanian Regeneratif',
                ],
                [
                    'num' => 17,
                    'color' => '#19486A',
                    'name' => 'Partnerships for the Goals',
                    'name_id' => 'Kemitraan untuk Tujuan',
                    'pillar' => '02 · Community Empowerment & 06 · Knowledge, Publication & Advocacy',
                    'desc' => 'Menghubungkan relawan muda, sekolah, komunitas desa, akademisi, dan mitra strategis melalui ekosistem terbuka SIYOTA.',
                    'programs' => 'YOTA HUB, Kolaborasi Mitra & Advokasi Kebijakan',
                ],
            ];
        @endphp
        <section id="sdgs" class="mb-28 scroll-mt-28">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.35em] text-lime-600 mb-2">Global Framework Alignment</p>
                    <h2 class="text-3xl md:text-4xl font-black text-[#052c24] tracking-tight">
                        Kontribusi terhadap UN SDGs
                    </h2>
                    <p class="text-sm text-slate-500 mt-2 max-w-2xl">
                        Setiap program dalam 6 Pilar YOTA dipetakan langsung ke Tujuan Pembangunan Berkelanjutan (SDGs) untuk memastikan dampak sosial dan ekologis yang terukur.
                    </p>
                </div>
                <a href="{{ route('public.impact-areas.index') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#052c24] text-[#BEF264] text-xs font-bold hover:bg-[#0D381E] transition self-start">
                    Lihat 6 Pilar Program ↗
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($sdgAlignments as $sdg)
                <article class="rounded-[2rem] bg-white border p-7 transition-all duration-300 shadow-sm hover:shadow-xl {{ $activeSdg === $sdg['num'] ? 'border-[#052c24] ring-2 ring-lime-400 shadow-lg' : 'border-slate-100' }}">
                    <div class="flex items-start justify-between gap-4 mb-5">
                        <div style="background-color: {{ $sdg['color'] }};" class="w-14 h-14 rounded-2xl flex flex-col items-center justify-center text-white font-black shadow-md shrink-0">
                            <span class="text-[9px] uppercase tracking-wider opacity-90">SDG</span>
                            <span class="text-xl leading-none">{{ $sdg['num'] }}</span>
                        </div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 bg-slate-100 px-3 py-1.5 rounded-full text-right">
                            {{ $sdg['pillar'] }}
                        </span>
                    </div>
                    <h3 class="text-lg font-black text-[#052c24] leading-snug">{{ $sdg['name'] }}</h3>
                    <p class="text-xs font-bold text-lime-700 mt-0.5 mb-3">{{ $sdg['name_id'] }}</p>
                    <p class="text-xs text-slate-600 leading-relaxed mb-4">{{ $sdg['desc'] }}</p>
                    <div class="pt-3 border-t border-slate-100 text-[11px] font-semibold text-[#052c24]">
                        Fokus Aksi: <span class="text-slate-500 font-medium">{{ $sdg['programs'] }}</span>
                    </div>
                </article>
                @endforeach
            </div>
        </section>

        {{-- 3. THE REPOSITORY: DOCUMENT GALLERY --}}
        <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-6">
            <h3 class="text-3xl font-black text-[#052c24] uppercase tracking-tighter">
                {{ __('impact.repository_title') }} <span class="text-lime-500">.</span>
            </h3>
            <div class="flex items-center gap-4">
                <form action="{{ route('public.impact.index') }}" method="GET" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="bg-white border border-slate-100 rounded-2xl px-6 py-3 text-[10px] font-bold uppercase tracking-widest w-64 focus:ring-2 focus:ring-lime-500 outline-none transition-all shadow-sm"
                           placeholder="{{ __('impact.search_placeholder') }}">
                </form>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
            @foreach($reports as $report)
            <article class="group bg-white rounded-[3.5rem] overflow-hidden border border-slate-50 shadow-sm hover:shadow-2xl transition-all duration-700 flex flex-col h-full">
                <a href="{{ route('public.impact.show', $report->slug) }}" class="block relative aspect-[4/5] overflow-hidden bg-slate-100">
                    @if($report->cover_image)
                        <img src="{{ asset('storage/'.$report->cover_image) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000">
                    @endif

                    <div class="absolute inset-0 bg-gradient-to-t from-[#052c24] via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-500 flex flex-col justify-end p-10">
                        <p class="text-lime-400 text-xs font-black uppercase tracking-[0.2em] transform translate-y-4 group-hover:translate-y-0 transition-transform">
                            Open Audit Report —→
                        </p>
                    </div>

                    <div class="absolute top-8 left-8">
                        <span class="px-5 py-2 bg-white/90 backdrop-blur rounded-full text-[9px] font-black uppercase tracking-widest text-[#052c24] shadow-xl">
                            {{ __('impact.categories.'.$report->category) }}
                        </span>
                    </div>
                </a>

                <div class="p-10 flex flex-col flex-grow">
                    <h3 class="text-2xl font-black text-[#052c24] leading-[1.1] mb-5 group-hover:text-lime-600 transition-colors">
                        {{ $report->title[app()->getLocale()] ?? $report->title['id'] }}
                    </h3>
                    <p class="text-slate-500 text-sm line-clamp-3 mb-10 font-medium leading-relaxed italic">
                        {{ $report->description[app()->getLocale()] ?? ($report->description['id'] ?? '') }}
                    </p>

                    <div class="mt-auto pt-8 border-t border-slate-50 flex items-center justify-between">
                        <div>
                            <span class="block text-[8px] font-black text-slate-300 uppercase tracking-widest mb-1">Impact Scale</span>
                            <span class="text-[10px] font-black text-[#052c24] uppercase tracking-tighter italic">{{ $report->province }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 bg-lime-500 rounded-full animate-pulse"></span>
                            <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest">{{ $report->published_at->format('M Y') }}</span>
                        </div>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

        <div class="mt-20 pt-10 border-t border-slate-100">
            {{ $reports->links() }}
        </div>
    </div>
</main>

{{-- Chart.js Integration --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('categoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($categoryDist->pluck('label')) !!},
            datasets: [{
                data: {!! json_encode($categoryDist->pluck('total')) !!},
                backgroundColor: {!! json_encode($categoryDist->pluck('color')) !!},
                borderWidth: 8,
                borderColor: '#ffffff',
                hoverOffset: 20
            }]
        },
        options: {
            cutout: '85%',
            plugins: { legend: { display: false } },
            animation: { animateScale: true }
        }
    });
</script>
@endsection
