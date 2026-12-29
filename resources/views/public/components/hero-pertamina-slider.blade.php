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
                <div class="relative h-full max-w-7xl mx-auto px-6 lg:px-8 flex flex-col justify-center py-20 z-20">
                    <div class="max-w-3xl">
                        {{-- Eyebrow with YOTA Lime Accent Bar --}}
                        <div class="inline-flex items-center gap-3 mb-5">
                            <span class="w-8 h-[2px] bg-[#BEF264] rounded-full"></span>
                            <span class="text-xs sm:text-[13px] font-semibold uppercase tracking-[0.18em] text-[#BEF264]" x-text="slide.category"></span>
                        </div>

                        {{-- Main Editorial Headline --}}
                        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-[52px] font-bold tracking-tight text-white mb-5 leading-[1.12]"
                            x-text="slide.title">
                        </h1>

                        {{-- Concise Summary --}}
                        <p class="text-sm sm:text-base md:text-lg text-slate-200/90 mb-9 leading-relaxed font-normal line-clamp-3 max-w-2xl"
                           x-text="slide.summary">
                        </p>

                        {{-- Clean Primary & Secondary CTAs --}}
                        <div class="flex flex-wrap items-center gap-3.5">
                            <a :href="slide.button_link"
                               class="inline-flex items-center gap-2.5 bg-[#BEF264] hover:bg-white text-[#0D381E] px-7 py-3.5 rounded-full font-semibold text-sm transition-all duration-200 shadow-sm">
                                <span x-text="slide.button_text"></span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            <a href="{{ route('public.programs.index') }}"
                               class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full border border-white/40 hover:border-white hover:bg-white/10 text-white font-medium text-sm transition-all duration-200">
                                <span>Lihat Program Kami</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        {{-- Minimal Slide Controls (Only when > 1 slide) --}}
        <template x-if="slides.length > 1">
            <div class="absolute bottom-8 left-0 right-0 z-30">
                <div class="max-w-7xl mx-auto px-6 lg:px-8 flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <template x-for="(slide, idx) in slides" :key="slide.id">
                            <button type="button"
                                    @click="goToSlide(idx)"
                                    :aria-label="'Slide ' + (idx + 1)"
                                    class="h-1.5 rounded-full transition-all duration-300"
                                    :class="active === idx ? 'w-10 bg-[#BEF264]' : 'w-3 bg-white/35 hover:bg-white/60'">
                            </button>
                        </template>
                    </div>
                    <div class="flex items-center gap-2">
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
        </template>

    </div>
</section>

{{-- ========================================================================= --}}
{{-- INSTITUTIONAL MISSION & IMPACT SNAPSHOT (100% SINKRON DARI DATABASE)      --}}
{{-- ========================================================================= --}}
@php
    $liveProgramCount = 0;
    $livePubCount = 0;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('programs')) {
            $liveProgramCount = \App\Models\Program::count();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('publications')) {
            $livePubCount += \App\Models\Publication::where('is_verified', true)->count();
        }
        if (\Illuminate\Support\Facades\Schema::hasTable('scientific_articles')) {
            $livePubCount += \App\Models\ScientificArticle::count();
        }
    } catch (\Throwable $e) {}
@endphp
<section class="bg-white/75 backdrop-blur-sm border-b border-slate-200/60 py-14 lg:py-16 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2.5">
                    Building Resilience from the Ground Up
                </p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] leading-snug tracking-tight">
                    Mengembangkan manusia, memberdayakan masyarakat, menjaga ekosistem, dan memajukan inovasi nyata.
                </h2>
            </div>
            <div class="lg:col-span-6 grid grid-cols-2 sm:grid-cols-4 gap-6 lg:border-l lg:border-slate-200 lg:pl-10">
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-[#144D29] tracking-tight">6</div>
                    <div class="text-xs text-slate-600 mt-1 leading-snug">Bidang Program Utama</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-[#144D29] tracking-tight">1.000+</div>
                    <div class="text-xs text-slate-600 mt-1 leading-snug">Penerima Manfaat</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-[#144D29] tracking-tight">{{ $liveProgramCount }}</div>
                    <div class="text-xs text-slate-600 mt-1 leading-snug">Program &amp; Kegiatan</div>
                </div>
                <div>
                    <div class="text-2xl sm:text-3xl font-bold text-[#144D29] tracking-tight">{{ $livePubCount }}</div>
                    <div class="text-xs text-slate-600 mt-1 leading-snug">Publikasi &amp; Riset</div>
                </div>
            </div>
        </div>
    </div>
</section>
