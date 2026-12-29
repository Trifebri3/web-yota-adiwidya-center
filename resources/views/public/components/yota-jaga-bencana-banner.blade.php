@php
    $promo = \App\Http\Controllers\OMC\PromoBannerController::getConfig();
@endphp

@if(!empty($promo['is_active']))
{{-- ========================================================================= --}}
{{-- PROMO / IKLAN KEGIATAN BERANDA (DAPAT DI-ON/OFF & EDIT DARI ADMIN / OMC)  --}}
{{-- ========================================================================= --}}
<section class="py-5 md:py-7 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative overflow-hidden rounded-2xl md:rounded-3xl bg-gradient-to-r from-[#0B2E19] via-[#144D29] to-[#0D381E] text-white border border-[#BEF264]/25 shadow-lg">
            {{-- Subtle Decorative Glow --}}
            <div class="pointer-events-none absolute -right-16 -top-16 w-64 h-64 rounded-full bg-[#BEF264]/15 blur-3xl"></div>

            <div class="relative p-4 sm:p-6 md:p-7 flex flex-col lg:flex-row lg:items-center justify-between gap-4 md:gap-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3.5 sm:gap-5 min-w-0">
                    {{-- Banner Thumbnail --}}
                    @if(!empty($promo['image']))
                    <a href="{{ $promo['secondary_url'] ?: $promo['primary_url'] }}"
                       class="block w-full sm:w-44 md:w-52 aspect-[16/9] rounded-xl overflow-hidden shrink-0 border border-white/20 bg-[#143A47] shadow-sm">
                        <img src="{{ asset('storage/' . $promo['image']) }}"
                             alt="{{ $promo['title'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover">
                    </a>
                    @endif

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-1.5">
                            @if(!empty($promo['badge']))
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-[#BEF264] text-[#0D381E] text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#0D381E] animate-pulse"></span>
                                {{ $promo['badge'] }}
                            </span>
                            @endif
                            @if(!empty($promo['eyebrow']))
                            <span class="text-[11px] font-semibold text-emerald-200/90 uppercase tracking-wider">
                                {{ $promo['eyebrow'] }}
                            </span>
                            @endif
                        </div>

                        <h2 class="text-base sm:text-xl md:text-2xl font-bold text-white leading-snug">
                            {{ $promo['title'] }}
                        </h2>
                        <p class="text-xs sm:text-sm text-emerald-100/90 mt-1 line-clamp-2 max-w-2xl">
                            {{ $promo['description'] }}
                        </p>
                    </div>
                </div>

                {{-- Compact CTAs --}}
                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5 shrink-0">
                    @if(!empty($promo['primary_label']) && !empty($promo['primary_url']))
                    <a href="{{ $promo['primary_url'] }}"
                       @if(!empty($promo['primary_external'])) target="_blank" rel="noopener noreferrer" @endif
                       class="flex-1 sm:flex-none text-center inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#BEF264] hover:bg-white text-[#0D381E] text-xs sm:text-sm font-bold transition-colors shadow-sm">
                        <span>{{ $promo['primary_label'] }}</span>
                        <span>{{ !empty($promo['primary_external']) ? '↗' : '→' }}</span>
                    </a>
                    @endif

                    @if(!empty($promo['secondary_label']) && !empty($promo['secondary_url']))
                    <a href="{{ $promo['secondary_url'] }}"
                       class="flex-1 sm:flex-none text-center inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/20 text-xs sm:text-sm font-semibold transition-colors">
                        <span>{{ $promo['secondary_label'] }}</span>
                        <span>→</span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
@endif
