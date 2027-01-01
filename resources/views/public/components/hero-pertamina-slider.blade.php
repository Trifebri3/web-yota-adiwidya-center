@php
    // Ambil slide dari controller jika ada, atau query langsung dengan fallback aman
    $heroSlidesList = $heroSlides ?? null;

    if (!$heroSlidesList) {
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('hero_slides')) {
                $heroSlidesList = \App\Models\HeroSlide::active()->ordered()->get();
            }
        } catch (\Throwable $e) {
            $heroSlidesList = collect();
        }
    }

    if (!$heroSlidesList || $heroSlidesList->isEmpty()) {
        $heroSlidesList = collect([
            (object)[
                'id' => 1,
                'category' => 'YAYASAN YOTA WUJUDKAN ASA',
                'title' => 'Mewujudkan Ketahanan Peradaban Melalui Aksi Nyata dan Inovasi Berkelanjutan',
                'summary' => 'Bersama pemuda, komunitas lokal, peneliti, dan mitra strategis untuk memperkuat pendidikan, lingkungan, ketahanan bencana, dan pemberdayaan masyarakat di Indonesia.',
                'button_text' => 'Jelajahi Program',
                'button_link' => route('public.programs.index'),
                'image_url' => asset('image/foto1.jpg'),
            ],
        ]);
    }

    $slidesArray = $heroSlidesList->map(function($slide) {
        $fallbackImg = asset('image/hero-cap-2026.jpg');
        $imgUrl = $fallbackImg;

        $rawPath = !empty($slide->image) ? ltrim((string) $slide->image, '/') : '';

        if ($rawPath !== '') {
            if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
                $imgUrl = $rawPath;
            } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($rawPath)) {
                $imgUrl = asset('storage/' . $rawPath);
            } elseif (file_exists(public_path($rawPath))) {
                $imgUrl = asset($rawPath);
            }
        } elseif (!empty($slide->image_url)) {
            $candidate = (string) $slide->image_url;
            if (str_contains($candidate, '/storage/')) {
                $rel = ltrim(explode('/storage/', $candidate, 2)[1] ?? '', '/');
                if ($rel !== '' && \Illuminate\Support\Facades\Storage::disk('public')->exists($rel)) {
                    $imgUrl = $candidate;
                }
            } else {
                $imgUrl = $candidate;
            }
        }

        return [
            'id' => $slide->id,
            'category' => $slide->category ?? 'INISIATIF UTAMA',
            'title' => $slide->title,
            'summary' => $slide->summary ?? '',
            'button_text' => $slide->button_text ?? 'Baca Selengkapnya',
            'button_link' => $slide->button_link ?? '#',
            'image' => $imgUrl,
        ];
    })->values();
@endphp

{{-- ========================================================================= --}}
{{-- HERO EDITORIAL (GAYA TENANG & BERWIBAWA ALA CERAH + IDENTITAS YOTA)        --}}
{{-- ========================================================================= --}}
<section class="relative w-full bg-[#0D381E] text-white overflow-hidden select-none font-['Plus_Jakarta_Sans']"
    x-data="{
        slides: {{ Js::from($slidesArray) }},
        active: 0,
        autoplay: true,
        progress: 0,
        progressIntervalId: null,
        duration: 7000,
        stepTime: 50,

        init() {
            if (this.slides.length > 1) {
                this.startTimer();
            }
        },
        startTimer() {
            this.progress = 0;
            clearInterval(this.progressIntervalId);
            if (!this.autoplay || this.slides.length <= 1) return;
            const step = (this.stepTime / this.duration) * 100;
            this.progressIntervalId = setInterval(() => {
                this.progress += step;
                if (this.progress >= 100) {
                    this.nextSlide();
                }
            }, this.stepTime);
        },
        nextSlide() {
            this.active = (this.active + 1) % this.slides.length;
            this.startTimer();
        },
        prevSlide() {
            this.active = (this.active - 1 + this.slides.length) % this.slides.length;
            this.startTimer();
        },
        goToSlide(idx) {
            this.active = idx;
            this.startTimer();
        }
    }"
    @mouseenter="autoplay = false; clearInterval(progressIntervalId);"
    @mouseleave="autoplay = true; startTimer();"
    @keydown.right.window="nextSlide()"
    @keydown.left.window="prevSlide()"
>
    <div class="relative w-full min-h-[540px] sm:min-h-[600px] lg:min-h-[660px] flex items-center">

        {{-- Slides Stack --}}
        <template x-for="(slide, index) in slides" :key="slide.id">
            <div
                class="absolute inset-0 transition-opacity duration-700 ease-in-out"
                :class="active === index ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'"
            >
                {{-- Full-bleed Photo --}}
                <div class="absolute inset-0 overflow-hidden bg-[#082414]">
                    <img
                        :src="slide.image"
                        :alt="slide.title"
                        :fetchpriority="index === 0 ? 'high' : 'auto'"
                        :loading="index === 0 ? 'eager' : 'lazy'"
                        decoding="async"
                        data-no-mascot-fallback="1"
                        onerror="this.onerror=null;this.src='{{ asset('image/hero-cap-2026.jpg') }}';"
                        class="w-full h-full object-cover object-center"
                        width="1920"
                        height="800"
                    />
                </div>

                {{-- High-Contrast Adaptive Forest Green Scrim (Teks putih selalu tajam di atas foto terang maupun gelap) --}}
                <div class="absolute inset-0 bg-[#071E11]/45"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-[#071E11]/95 via-[#0B2C19]/85 to-[#0D381E]/35"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-[#071E11]/90 via-transparent to-[#071E11]/30"></div>

                {{-- Content --}}
                <div class="relative h-full max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 flex flex-col justify-start pt-8 pb-48 sm:justify-center sm:py-24 z-20">
                    <div class="max-w-3xl">
                        {{-- Eyebrow with YOTA Lime Accent Bar --}}
                        <div class="inline-flex items-center gap-2.5 sm:gap-3 mb-3.5 sm:mb-5">
                            <span class="w-6 sm:w-8 h-[2px] bg-[#BEF264] rounded-full"></span>
                            <span class="text-[11px] sm:text-[13px] font-semibold uppercase tracking-[0.18em] text-[#BEF264]" x-text="slide.category"></span>
                        </div>

                        {{-- Main Editorial Headline --}}
                        <h1 class="text-2xl sm:text-4xl md:text-5xl lg:text-[52px] font-bold tracking-tight text-white mb-3.5 sm:mb-5 leading-[1.15] sm:leading-[1.12]"
                            x-text="slide.title">
                        </h1>

                        {{-- Concise Summary --}}
                        <p class="text-xs sm:text-base md:text-lg text-slate-200/90 mb-6 sm:mb-9 leading-relaxed font-normal line-clamp-3 max-w-2xl"
                           x-text="slide.summary">
                        </p>

                        {{-- Clean Primary & Secondary CTAs --}}
                        <div class="flex flex-wrap items-center gap-2.5 sm:gap-3.5">
                            <a :href="slide.button_link"
                               class="inline-flex items-center gap-2 bg-[#BEF264] hover:bg-white text-[#0D381E] px-5 py-2.5 sm:px-7 sm:py-3.5 rounded-full font-semibold text-xs sm:text-sm transition-all duration-200 shadow-sm">
                                <span x-text="slide.button_text"></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="{{ route('public.programs.index') }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3.5 rounded-full border border-white/40 hover:border-white hover:bg-white/10 text-white font-medium text-xs sm:text-sm transition-all duration-200">
                                <span>Lihat Program Kami</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Bottom Bar: Slide Controls + Official UN SDGs Alignment Strip --}}
        <div class="absolute bottom-4 sm:bottom-8 left-0 right-0 z-30">
            <div class="max-w-7xl mx-auto px-5 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="flex items-center justify-between sm:justify-start gap-3">
                    <div class="flex items-center gap-2" x-show="slides.length > 1">
                        <template x-for="(slide, idx) in slides" :key="slide.id">
                            <button type="button"
                                    @click="goToSlide(idx)"
                                    :aria-label="'Slide ' + (idx + 1)"
                                    class="h-1.5 rounded-full transition-all duration-300"
                                    :class="active === idx ? 'w-10 bg-[#BEF264]' : 'w-3 bg-white/35 hover:bg-white/60'">
                            </button>
                        </template>
                    </div>
                    <div class="flex sm:hidden items-center gap-2" x-show="slides.length > 1">
                        <button type="button" @click="prevSlide()" aria-label="Slide sebelumnya"
                                class="w-9 h-9 rounded-full border border-white/25 hover:border-white hover:bg-white/10 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" @click="nextSlide()" aria-label="Slide berikutnya"
                                class="w-9 h-9 rounded-full border border-white/25 hover:border-white hover:bg-white/10 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-2.5 sm:gap-3">
                    {{-- SDGs Relevant to YOTA Vision & 6 Pillars (Tampil di Mobile & Desktop) --}}
                    <div class="flex items-center gap-1.5 sm:gap-2 rounded-2xl bg-black/40 backdrop-blur-md border border-white/15 px-2.5 sm:px-3 py-1.5 sm:py-2 overflow-x-auto">
                        <span class="text-[8px] sm:text-[9px] font-bold uppercase tracking-[0.12em] text-white/85 pr-0.5 whitespace-nowrap">UN SDGs</span>
                        @foreach([
                            ['num' => 4,  'title' => 'SDG 4: Quality Education'],
                            ['num' => 9,  'title' => 'SDG 9: Industry, Innovation & Infrastructure'],
                            ['num' => 11, 'title' => 'SDG 11: Sustainable Cities & Communities'],
                            ['num' => 13, 'title' => 'SDG 13: Climate Action'],
                            ['num' => 15, 'title' => 'SDG 15: Life on Land'],
                            ['num' => 17, 'title' => 'SDG 17: Partnerships for the Goals'],
                        ] as $sdg)
                            <a href="{{ route('public.transparansi.index', ['sdg' => $sdg['num']]) }}#sdgs"
                               title="{{ $sdg['title'] }} — Klik untuk detail di Transparansi & Dampak"
                               class="block shrink-0 rounded-lg overflow-hidden shadow-sm ring-1 ring-white/25 hover:scale-110 hover:ring-white transition-transform">
                                <img src="{{ asset('image/sdgs/sdg-' . $sdg['num'] . '.png') }}"
                                     alt="{{ $sdg['title'] }}"
                                     class="w-7 h-7 sm:w-9 sm:h-9 object-cover block" loading="lazy" />
                            </a>
                        @endforeach
                    </div>

                    <div class="hidden sm:flex items-center gap-2" x-show="slides.length > 1">
                        <button type="button" @click="prevSlide()" aria-label="Slide sebelumnya"
                                class="w-10 h-10 rounded-full border border-white/25 hover:border-white hover:bg-white/10 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        </button>
                        <button type="button" @click="nextSlide()" aria-label="Slide berikutnya"
                                class="w-10 h-10 rounded-full border border-white/25 hover:border-white hover:bg-white/10 flex items-center justify-center text-white transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>

{{-- ========================================================================= --}}
{{-- INSTITUTIONAL MISSION & IMPACT SNAPSHOT (100% SINKRON DARI DATABASE)      --}}
{{-- ========================================================================= --}}
@php
    $liveProgramCount = 0;
    $livePubCount = 0;
    $liveBeneficiariesDisplay = '1.000+';
    $liveOsProjectsCount = 0;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('programs')) {
            $liveProgramCount = \App\Models\Program::count();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('publications')) {
            $livePubCount += \App\Models\Publication::where('is_verified', true)->count();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('scientific_articles')) {
            $livePubCount += \App\Models\ScientificArticle::where('is_verified', true)->count();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('impact_reports')) {
            $totalBeneficiaries = \App\Models\ImpactReport::getTotalBeneficiaries();
            if ($totalBeneficiaries > 0) {
                $liveBeneficiariesDisplay = number_format($totalBeneficiaries, 0, ',', '.') . '+';
            }
            $osSnapshot = app(\App\Services\YotaOsTransparencyClient::class)->getSnapshot();
            $liveOsProjectsCount = (int) ($osSnapshot['summary']['projects_count'] ?? 0);
        }
    } catch (\Throwable $e) {}
    $liveProgramTotal = $liveProgramCount + $liveOsProjectsCount;
@endphp
<section class="bg-white/80 backdrop-blur-sm border-b border-slate-200/60 py-8 md:py-12 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-6 lg:gap-10 items-center">
            <div class="lg:col-span-6">
                <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-1.5">
                    Building Resilience from the Ground Up
                </p>
                <h2 class="text-lg sm:text-2xl lg:text-3xl font-bold text-[#0D381E] leading-snug tracking-tight">
                    Mengembangkan manusia, memberdayakan masyarakat, menjaga ekosistem, dan memajukan inovasi nyata.
                </h2>
            </div>
            <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-5 lg:border-l lg:border-slate-200 lg:pl-8">
                <a href="{{ route('public.impact-areas.index') }}" class="group block rounded-xl p-2 -m-2 hover:bg-[#F2F5F0] transition">
                    <div class="text-lg sm:text-2xl md:text-3xl font-bold text-[#144D29] tracking-tight group-hover:text-[#0D381E]">6</div>
                    <div class="text-[10px] sm:text-xs text-slate-600 mt-0.5 leading-tight">Bidang Program</div>
                </a>
                <a href="{{ route('public.transparansi.index') }}" class="group block rounded-xl p-2 -m-2 hover:bg-[#F2F5F0] transition">
                    <div class="text-lg sm:text-2xl md:text-3xl font-bold text-[#144D29] tracking-tight group-hover:text-[#0D381E]">{{ $liveBeneficiariesDisplay }}</div>
                    <div class="text-[10px] sm:text-xs text-slate-600 mt-0.5 leading-tight">Penerima Manfaat ↗</div>
                </a>
                <a href="{{ route('public.programs.index') }}" class="group block rounded-xl p-2 -m-2 hover:bg-[#F2F5F0] transition">
                    <div class="text-lg sm:text-2xl md:text-3xl font-bold text-[#144D29] tracking-tight group-hover:text-[#0D381E]">{{ $liveProgramTotal }}</div>
                    <div class="text-[10px] sm:text-xs text-slate-600 mt-0.5 leading-tight">Program &amp; Aksi ↗</div>
                </a>
                <a href="{{ route('public.publications.index') }}" class="group block rounded-xl p-2 -m-2 hover:bg-[#F2F5F0] transition">
                    <div class="text-lg sm:text-2xl md:text-3xl font-bold text-[#144D29] tracking-tight group-hover:text-[#0D381E]">{{ $livePubCount }}</div>
                    <div class="text-[10px] sm:text-xs text-slate-600 mt-0.5 leading-tight">Publikasi &amp; Riset ↗</div>
                </a>
            </div>
        </div>

        {{-- 3 Tombol Aksi Cepat Menonjol & Hemat Ruang (Daftar Hub/Relawan, Kursus Gratis EDU, Layanan Digital Gratis) --}}
        <div class="mt-6 pt-5 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-3 gap-3 md:gap-4">
            <a href="https://hub.siyota.or.id" target="_blank" rel="noopener noreferrer"
               class="group flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-gradient-to-r from-[#0D381E] to-[#144D29] hover:from-[#092715] hover:to-[#0D381E] text-white transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 ring-1 ring-[#144D29]/20">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-white flex items-center justify-center shrink-0 shadow-xs p-1.5">
                        <img src="{{ asset('image/yota-hub-icon.png') }}" alt="YOTA Hub" class="w-full h-full object-contain" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="block text-xs sm:text-sm font-extrabold leading-tight truncate">Daftar Kegiatan &amp; Relawan</span>
                        </div>
                        <span class="block text-[10px] sm:text-[11px] text-emerald-100/90 truncate mt-0.5">Portal YOTA Hub · Volunteer</span>
                    </div>
                </div>
                <span class="w-7 h-7 rounded-full bg-white/15 text-[#BEF264] flex items-center justify-center font-bold text-sm shrink-0 group-hover:translate-x-0.5 transition-transform">↗</span>
            </a>

            <a href="https://edu.siyota.or.id" target="_blank" rel="noopener noreferrer"
               class="group flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-[#BEF264] hover:bg-[#b0eb4d] text-[#0D381E] transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 ring-1 ring-[#144D29]/15">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-white flex items-center justify-center shrink-0 shadow-xs p-1.5">
                        <img src="{{ asset('image/yota-edu-icon.png') }}" alt="YOTA Edu" class="w-full h-full object-contain" />
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="block text-xs sm:text-sm font-extrabold leading-tight truncate">Ikuti Kursus Gratis</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#0D381E] text-[#BEF264] text-[9px] font-extrabold uppercase tracking-wider shrink-0">Gratis</span>
                        </div>
                        <span class="block text-[10px] sm:text-[11px] text-[#0D381E]/80 font-medium truncate mt-0.5">YOTA EDU · E-Learning &amp; Sertifikat</span>
                    </div>
                </div>
                <span class="w-7 h-7 rounded-full bg-[#0D381E]/10 text-[#0D381E] flex items-center justify-center font-bold text-sm shrink-0 group-hover:translate-x-0.5 transition-transform">↗</span>
            </a>

            <a href="{{ route('public.tentangkami.kontak', ['kemitraan' => 'layanan-digital-gratis']) }}"
               class="group flex items-center justify-between gap-3 px-4 py-3.5 rounded-2xl bg-gradient-to-r from-[#0E4A36] to-[#166534] hover:from-[#0B3A2A] hover:to-[#14532D] text-white transition-all duration-200 shadow-md hover:shadow-lg hover:-translate-y-0.5 ring-1 ring-emerald-900/20">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-9 h-9 rounded-xl bg-white text-[#0D381E] flex items-center justify-center shrink-0 shadow-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="block text-xs sm:text-sm font-extrabold leading-tight truncate">Layanan Digital Gratis</span>
                            <span class="px-1.5 py-0.5 rounded-md bg-[#BEF264] text-[#0D381E] text-[9px] font-extrabold uppercase tracking-wider shrink-0">Gratis</span>
                        </div>
                        <span class="block text-[10px] sm:text-[11px] text-emerald-100/90 truncate mt-0.5">Digitalisasi Desa, Sekolah &amp; Komunitas</span>
                    </div>
                </div>
                <span class="w-7 h-7 rounded-full bg-white/15 text-[#BEF264] flex items-center justify-center font-bold text-sm shrink-0 group-hover:translate-x-0.5 transition-transform">→</span>
            </a>
        </div>
    </div>
</section>
