@php
    $promo = \App\Http\Controllers\OMC\PromoBannerController::getConfig();
@endphp

{{-- ========================================================================= --}}
{{-- TOP RUNNING TEXT / ANNOUNCEMENT TICKER (HOVER TO PAUSE, CLICKABLE CTAS)   --}}
{{-- ========================================================================= --}}
<div class="w-full bg-[#092414] text-white border-b border-[#BEF264]/20 overflow-hidden relative z-30 font-['Plus_Jakarta_Sans'] group">
    <div class="flex items-center">
        {{-- Fixed Left Label Badge --}}
        <div class="shrink-0 bg-[#BEF264] text-[#0D381E] px-3 sm:px-4 py-2 text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider flex items-center gap-1.5 z-10 shadow-md">
            <span class="w-1.5 h-1.5 rounded-full bg-[#0D381E] animate-pulse"></span>
            <span>Info YOTA</span>
        </div>

        {{-- Smooth Infinite Marquee Track --}}
        <div class="flex-1 overflow-hidden relative py-2">
            <div class="flex w-max animate-yota-ticker group-hover:[animation-play-state:paused]">
                @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                <div class="flex items-center gap-6 sm:gap-8 pr-8 whitespace-nowrap text-xs">
                    @if(!empty($promo['is_active']))
                        <a href="{{ $promo['secondary_url'] ?: $promo['primary_url'] }}"
                           class="inline-flex items-center gap-2 hover:text-[#BEF264] transition-colors">
                            <span class="px-2 py-0.5 rounded-full bg-[#BEF264]/20 text-[#BEF264] text-[10px] font-bold uppercase">
                                {{ $promo['badge'] ?: 'Segera Open Recruitment' }}
                            </span>
                            <span class="font-bold text-white">{{ $promo['title'] }}</span>
                            <span class="text-emerald-200/80 hidden sm:inline">— {{ \Illuminate\Support\Str::limit($promo['description'], 95) }}</span>
                            <span class="text-[#BEF264] font-semibold underline underline-offset-2">Baca Info →</span>
                        </a>
                        <span class="text-[#BEF264]/40">•</span>
                    @endif

                    <a href="https://hub.siyota.or.id" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-[#BEF264] font-semibold transition-colors">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#BEF264]"></span>
                        <span>Daftar Kegiatan &amp; Relawan (YOTA Hub · Volunteer) ↗</span>
                    </a>
                    <span class="text-[#BEF264]/40">•</span>

                    <a href="https://edu.siyota.or.id" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-[#BEF264] font-semibold transition-colors">
                        <span class="px-1.5 py-0.5 rounded bg-[#BEF264] text-[#0D381E] text-[9px] font-extrabold uppercase">Gratis</span>
                        <span>Ikuti Kursus Gratis (YOTA EDU · E-Learning &amp; Sertifikat) ↗</span>
                    </a>
                    <span class="text-[#BEF264]/40">•</span>

                    <a href="{{ route('public.tentangkami.kontak', ['kemitraan' => 'layanan-digital-gratis']) }}"
                       class="inline-flex items-center gap-1.5 text-emerald-100 hover:text-[#BEF264] font-semibold transition-colors">
                        <span class="px-1.5 py-0.5 rounded bg-white/15 text-[#BEF264] text-[9px] font-extrabold uppercase">Gratis</span>
                        <span>Layanan Digital Gratis (Digitalisasi Desa, Sekolah &amp; Komunitas) →</span>
                    </a>
                    <span class="text-[#BEF264]/40">•</span>
                </div>
                @endfor
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes yotaTopTicker {
        0% { transform: translateX(0); }
        100% { transform: translateX(-50%); }
    }
    .animate-yota-ticker {
        animation: yotaTopTicker 38s linear infinite;
    }
</style>
