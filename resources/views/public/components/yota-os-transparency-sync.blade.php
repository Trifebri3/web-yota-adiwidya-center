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
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="inline-flex items-center gap-2.5 rounded-2xl bg-white border border-slate-200/80 px-4 py-2 shadow-xs">
                        <img src="{{ asset('image/yota-os-logo.png') }}" alt="YOTA OS" class="h-7 sm:h-9 w-auto object-contain" />
                    </div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-[#144D29] text-[10px] sm:text-xs font-semibold uppercase tracking-wider">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse"></span>
                        Sinkronisasi Langsung · os.siyota.or.id
                    </span>
                </div>
                <h2 class="text-xl sm:text-3xl font-bold text-slate-900">
                    Proyek Terbaru yang Dikelola Melalui YOTA OS
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 max-w-2xl">
                    Data proyek lapangan terbaru, progres pelaksanaan, penerima manfaat, titik lokasi GIS, dan jejak karbon yang dikelola serta diverifikasi langsung melalui sistem operasional YOTA OS.
                </p>
            </div>
            <a href="{{ route('public.transparansi.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#144D29] text-white text-xs sm:text-sm font-medium hover:bg-emerald-900 transition self-start shrink-0">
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

        <!-- Program & Dokumentasi Lapangan: Maksimal 3 per Slide (Slideshow) + Tombol Lihat Selengkapnya -->
        @php
            $flatOsPrograms = [];
            foreach ($osProjects as $proj) {
                foreach (($proj['programs'] ?? []) as $prog) {
                    $flatOsPrograms[] = [
                        'project_code' => $proj['code'] ?? '',
                        'code' => $prog['code'] ?? '',
                        'name' => $prog['name'] ?? '',
                        'description' => $prog['description'] ?? '',
                        'status' => $prog['status'] ?? 'Aktif',
                        'progress_percent' => (float) ($prog['progress_percent'] ?? 0),
                        'photo_url' => $prog['photo_url'] ?? null,
                        'date_label' => $prog['end_date'] ?? ($prog['start_date'] ?? ''),
                    ];
                }
            }
            $totalOsPrograms = count($flatOsPrograms);
            $osSlides = array_chunk($flatOsPrograms, 3);
            $totalSlides = count($osSlides);
        @endphp

        @if($totalOsPrograms > 0)
        <div x-data="{
                slide: 0,
                total: {{ $totalSlides }},
                timer: null,
                next() { this.slide = (this.slide + 1) % this.total; },
                prev() { this.slide = (this.slide - 1 + this.total) % this.total; },
                start() { if (this.total > 1) { this.timer = setInterval(() => this.next(), 6500); } },
                stop() { if (this.timer) { clearInterval(this.timer); this.timer = null; } }
             }"
             x-init="start()"
             @mouseenter="stop()"
             @mouseleave="start()"
             class="space-y-4">

            {{-- Controls Bar --}}
            <div class="flex items-center justify-between gap-3">
                <p class="text-xs font-semibold text-slate-600">
                    Menampilkan <span class="text-[#144D29] font-bold">3</span> dari <span class="text-[#0D381E] font-bold">{{ $totalOsPrograms }}</span> program aktif
                </p>
                @if($totalSlides > 1)
                <div class="flex items-center gap-2">
                    <button type="button" @click="prev()" aria-label="Slide sebelumnya"
                            class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:border-[#144D29] text-[#0D381E] flex items-center justify-center shadow-xs transition">
                        ←
                    </button>
                    <div class="flex items-center gap-1.5">
                        @for($i = 0; $i < $totalSlides; $i++)
                            <button type="button" @click="slide = {{ $i }}"
                                    :class="slide === {{ $i }} ? 'w-5 bg-[#144D29]' : 'w-2 bg-slate-300'"
                                    class="h-2 rounded-full transition-all"
                                    aria-label="Slide {{ $i + 1 }}"></button>
                        @endfor
                    </div>
                    <button type="button" @click="next()" aria-label="Slide berikutnya"
                            class="w-8 h-8 rounded-full bg-white border border-slate-200 hover:border-[#144D29] text-[#0D381E] flex items-center justify-center shadow-xs transition">
                        →
                    </button>
                </div>
                @endif
            </div>

            {{-- Slides (Max 3 Cards per Slide) --}}
            @foreach($osSlides as $slideIdx => $slideItems)
            <div x-show="slide === {{ $slideIdx }}"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 @if($slideIdx > 0) style="display: none;" @endif
                 class="grid grid-cols-1 md:grid-cols-3 gap-3 md:gap-5">
                @foreach($slideItems as $program)
                    <article class="rounded-2xl bg-white border border-slate-200/70 overflow-hidden shadow-xs flex flex-row md:flex-col justify-between">
                        <div class="flex flex-row md:flex-col flex-1 min-w-0">
                            <div class="relative w-24 sm:w-28 md:w-full md:h-40 shrink-0 bg-[#F2F5F0]">
                                @if(!empty($program['photo_url']))
                                    <img src="{{ $program['photo_url'] }}" alt="{{ $program['name'] }}" class="w-full h-full object-cover" loading="lazy">
                                @else
                                    <img src="{{ asset('noimage.svg') }}" alt="{{ $program['name'] }}" class="w-full h-full object-contain p-3" loading="lazy">
                                @endif
                                <span class="hidden md:inline-block absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full bg-[#144D29] text-white text-[10px] font-semibold">
                                    {{ $program['code'] }}
                                </span>
                            </div>

                            <div class="p-3 md:p-4 space-y-1.5 flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2 text-[10px] sm:text-xs">
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#144D29] font-semibold truncate">
                                        {{ $program['status'] }}
                                    </span>
                                    <span class="font-semibold text-[#144D29] shrink-0">
                                        {{ $program['progress_percent'] }}%
                                    </span>
                                </div>
                                <h3 class="font-bold text-slate-900 text-xs sm:text-sm md:text-base leading-snug line-clamp-2">{{ $program['name'] }}</h3>
                                <p class="text-[11px] sm:text-xs text-slate-600 line-clamp-2">{{ $program['description'] }}</p>
                                <div class="md:hidden pt-1">
                                    <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                        <div class="h-full bg-[#144D29]" style="width: {{ min(100, $program['progress_percent']) }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="hidden md:block px-4 pb-4 space-y-1.5">
                            <div class="w-full h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full bg-[#144D29]" style="width: {{ min(100, $program['progress_percent']) }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span>{{ $program['project_code'] }}</span>
                                <span>{{ $program['date_label'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            @endforeach

            {{-- Footer CTA: Lihat Selengkapnya --}}
            <div class="pt-1 flex justify-center">
                <a href="{{ route('public.transparansi.index') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white hover:bg-[#144D29] text-[#144D29] hover:text-white border border-[#144D29]/25 text-xs sm:text-sm font-semibold shadow-xs transition-all">
                    <span>Lihat Selengkapnya ({{ $totalOsPrograms }} Program &amp; Dampak)</span>
                    <span>→</span>
                </a>
            </div>
        </div>
        @endif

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
