@php
    $osData = $osTransparency ?? app(\App\Services\YotaOsTransparencyClient::class)->getSnapshot();
    $osProjects = $osData['projects'] ?? [];
    $osSites = $osData['publicSites'] ?? [];
    $osCarbon = $osData['carbonSummary'] ?? ['gross_generated_tonnes' => 0, 'avoided_tonnes' => 0];
    $osSummary = $osData['summary'] ?? [];
    $osImpacts = $osData['verifiedImpacts'] ?? [];
@endphp

@if(!empty($osProjects))
<section id="transparansi-yota-os" class="py-10 md:py-20 bg-[#EFF4EE]/70 backdrop-blur-[2px]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 md:space-y-10">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#144D29] text-[10px] sm:text-xs font-semibold uppercase tracking-wider">
                    Sinkronisasi Langsung · os.siyota.or.id
                </span>
                <h2 class="text-xl sm:text-3xl font-bold text-slate-900 mt-1.5">
                    Transparansi Proyek, Progres &amp; Dampak Lapangan
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 mt-1 max-w-2xl">
                    Data proyek, capaian program, penerima manfaat, titik lokasi GIS, dan jejak karbon terverifikasi langsung dari YOTA OS.
                </p>
            </div>
            <a href="{{ route('public.transparansi.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#144D29] text-white text-xs sm:text-sm font-medium hover:bg-emerald-900 transition self-start">
                Portal Transparansi →
            </a>
        </div>

        <!-- 3 KPI Cards: Selalu 1 Baris (3 Kolom) di HP, Tablet & Desktop -->
        <div class="grid grid-cols-3 gap-2 sm:gap-4">
            <div class="rounded-xl sm:rounded-2xl bg-white p-2.5 sm:p-5 md:p-6 border border-slate-200/70 shadow-xs">
                <p class="text-[10px] sm:text-xs font-medium text-slate-500 leading-tight">Proyek &amp; Program</p>
                <p class="text-xs sm:text-xl md:text-2xl font-bold text-slate-900 mt-1 leading-tight">
                    {{ $osSummary['projects_count'] ?? 0 }} · {{ $osSummary['programs_count'] ?? 0 }}
                    <span class="hidden sm:inline text-base font-semibold text-slate-500">Program</span>
                </p>
                <p class="text-[9px] sm:text-xs text-[#144D29] font-medium mt-1">Progres {{ $osSummary['avg_progress_percent'] ?? 0 }}%</p>
            </div>

            <div class="rounded-xl sm:rounded-2xl bg-white p-2.5 sm:p-5 md:p-6 border border-slate-200/70 shadow-xs">
                <p class="text-[10px] sm:text-xs font-medium text-slate-500 leading-tight">Jejak Karbon</p>
                <p class="text-xs sm:text-xl md:text-2xl font-bold text-slate-900 mt-1 leading-tight">
                    {{ $osCarbon['gross_generated_tonnes'] ?? 0 }} t CO₂e
                </p>
                <p class="text-[9px] sm:text-xs text-slate-500 mt-1 leading-tight">
                    Terhindar: {{ $osCarbon['avoided_tonnes'] ?? 0 }} t
                </p>
            </div>

            <div class="rounded-xl sm:rounded-2xl bg-white p-2.5 sm:p-5 md:p-6 border border-slate-200/70 shadow-xs">
                <p class="text-[10px] sm:text-xs font-medium text-slate-500 leading-tight">Lokasi &amp; Penerima</p>
                <p class="text-xs sm:text-xl md:text-2xl font-bold text-slate-900 mt-1 leading-tight">
                    {{ $osSummary['public_sites_count'] ?? 0 }} · {{ number_format($osSummary['total_beneficiaries_target'] ?? 0) }}
                </p>
                <p class="text-[9px] sm:text-xs text-slate-500 mt-1 leading-tight">Jiwa terverifikasi</p>
            </div>
        </div>

        <!-- Program & Dokumentasi Lapangan: Horizontal di HP, Grid di Tablet/Desktop -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5 md:gap-6">
            @foreach($osProjects as $project)
                @foreach($project['programs'] ?? [] as $program)
                    <article class="rounded-2xl bg-white border border-slate-200/70 overflow-hidden shadow-xs flex flex-row sm:flex-col justify-between">
                        <div class="flex flex-row sm:flex-col flex-1 min-w-0">
                            <div class="relative w-24 sm:w-full sm:h-44 shrink-0 bg-emerald-950/10">
                                @if(!empty($program['photo_url']))
                                    <img src="{{ $program['photo_url'] }}" alt="{{ $program['name'] }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-[#144D29]/40 text-[10px] sm:text-xs font-semibold p-2 text-center">
                                        {{ $project['code'] }}
                                    </div>
                                @endif
                                <span class="hidden sm:inline-block absolute top-3 left-3 px-2.5 py-0.5 rounded-full bg-[#144D29] text-white text-[11px] font-semibold">
                                    {{ $program['code'] }}
                                </span>
                            </div>

                            <div class="p-3 sm:p-5 space-y-1.5 sm:space-y-2.5 flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 text-[10px] sm:text-xs">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#144D29] font-semibold truncate">
                                        {{ $program['status'] }}
                                    </span>
                                    <span class="font-semibold text-[#144D29] shrink-0">
                                        {{ $program['progress_percent'] }}%
                                    </span>
                                </div>
                                <h3 class="font-bold text-slate-900 text-sm sm:text-base leading-snug line-clamp-2">{{ $program['name'] }}</h3>
                                <p class="text-xs sm:text-sm text-slate-600 line-clamp-2 sm:line-clamp-3">{{ $program['description'] }}</p>
                                <div class="sm:hidden pt-1">
                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full bg-[#144D29]" style="width: {{ min(100, (float) $program['progress_percent']) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="hidden sm:block px-5 pb-5 space-y-2">
                            <div class="w-full h-2 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full bg-[#144D29]" style="width: {{ min(100, (float) $program['progress_percent']) }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $project['code'] }}</span>
                                <span>{{ $program['end_date'] ?? $program['start_date'] ?? '' }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            @endforeach
        </div>

        @if(!empty($osImpacts))
            <div class="rounded-2xl bg-white p-6 border border-slate-200/70 space-y-3">
                <h3 class="font-bold text-slate-900">Valuasi Dampak Terverifikasi (SROI / ROI)</h3>
                <div class="grid sm:grid-cols-3 gap-3">
                    @foreach($osImpacts as $impact)
                        <div class="rounded-xl bg-[#F2F5F0] p-4">
                            <span class="text-[11px] font-bold uppercase text-[#144D29]">{{ $impact['type'] }}</span>
                            <p class="font-semibold text-sm text-slate-900 mt-1">{{ $impact['outcome_name'] }}</p>
                            <p class="text-lg font-bold text-[#144D29] mt-1">{{ number_format($impact['calculated_ratio'], 2) }}x</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endif
