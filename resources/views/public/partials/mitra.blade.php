@php
    $lang = app()->getLocale();
    $allPartnerItems = \App\Models\Partner::getActiveCatalog();
    $partnerItems = $allPartnerItems->filter(fn ($p) => !empty($p['logo_url']))->values();
    $roleDefinitions = \App\Models\Partner::roleDefinitions();
@endphp

@if($allPartnerItems->isNotEmpty())
<section class="bg-white/85 backdrop-blur-sm py-14 border-t border-slate-200/70 overflow-hidden font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#144D29]/10 text-[#144D29] mb-2.5">
                {{ $lang == 'id' ? 'Jejaring Kolaborasi & Dukungan' : 'Collaboration & Support Network' }}
            </span>
            <h2 class="text-xl sm:text-2xl font-bold text-[#0D381E] tracking-tight">
                {{ $lang == 'id' ? 'Mitra Kolaborasi, Pendanaan, Dukungan & Penerima Manfaat' : 'Funding, Collaboration, Support & Beneficiary Partners' }}
            </h2>
        </div>
        <a href="{{ route('public.partners.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#144D29] text-[#BEF264] text-xs font-bold hover:bg-[#0D381E] transition self-start shrink-0">
            <span>{{ $lang == 'id' ? 'Lihat Semua Mitra & Perannya' : 'View All Partners & Roles' }} ({{ $allPartnerItems->count() }})</span>
            <span>→</span>
        </a>
    </div>

    {{-- Jumlah Mitra per Kategori (Tampil di Tablet/Desktop, hemat ruang di HP) --}}
    <div class="hidden md:flex max-w-7xl mx-auto px-6 lg:px-8 mb-6 flex-wrap items-center gap-2">
        @foreach($roleDefinitions as $roleKey => $meta)
            @php $roleCount = $allPartnerItems->where('role_key', $roleKey)->count(); @endphp
            @if($roleCount > 0)
                <a href="{{ route('public.partners.index', ['role' => $roleKey]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-bold transition hover:shadow-xs {{ $meta['badge'] }}">
                    <span>{{ $meta[$lang] ?? $meta['id'] }}</span>
                    <span class="px-1.5 py-0.2 rounded-full bg-white/80 text-[#0D381E] font-extrabold">{{ $roleCount }}</span>
                </a>
            @endif
        @endforeach
    </div>

    {{-- Hemat ruang: Marquee 1 baris sejajar dengan badge peran jelas di setiap kartu --}}
    <style>
        @keyframes yotaPartnerMarquee {
            0% { transform: translateX(0); }
            100% { transform: translateX(-100%); }
        }
        .yota-partner-track {
            animation: yotaPartnerMarquee 42s linear infinite;
            will-change: transform;
        }
        .yota-partner-marquee:hover .yota-partner-track {
            animation-play-state: paused;
        }
    </style>

    @if($partnerItems->isNotEmpty())
    <div class="relative flex overflow-x-hidden yota-partner-marquee py-2">
        <div class="flex shrink-0 yota-partner-track whitespace-nowrap items-stretch gap-5 pr-5">
            @foreach($partnerItems as $partner)
                <a href="{{ route('public.partners.index', ['role' => $partner['role_key']]) }}"
                   class="shrink-0 flex flex-col items-center justify-between w-44 h-28 px-4 py-3 rounded-2xl {{ $partner['card_border_cls'] ?? 'bg-white border border-slate-200/80' }} shadow-xs hover:shadow-md transition-all duration-300">
                    <div class="flex items-center gap-1 max-w-full">
                        @if(!empty($partner['tier_badge_cls']))
                            <span class="px-1.5 py-0.5 rounded-full border text-[8px] font-extrabold {{ $partner['tier_badge_cls'] }}">
                                {{ $partner['tier_label'] }}
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full border text-[9px] font-bold {{ $partner['badge_cls'] }}">
                                {{ $partner['role_label'] }}
                            </span>
                        @endif
                    </div>
                    <div class="flex-1 flex items-center justify-center w-full py-1">
                        <img src="{{ $partner['logo_url'] }}"
                             alt="{{ $partner['name'] }}"
                             title="{{ $partner['name'] }} · {{ $partner['role_label'] }}"
                             data-no-mascot-fallback="1"
                             loading="lazy"
                             class="max-h-12 max-w-[130px] object-contain opacity-95">
                    </div>
                </a>
            @endforeach
        </div>

        <div class="flex shrink-0 yota-partner-track whitespace-nowrap items-stretch gap-5 pr-5" aria-hidden="true">
            @foreach($partnerItems as $partner)
                <a href="{{ route('public.partners.index', ['role' => $partner['role_key']]) }}"
                   class="shrink-0 flex flex-col items-center justify-between w-44 h-28 px-4 py-3 rounded-2xl {{ $partner['card_border_cls'] ?? 'bg-white border border-slate-200/80' }} shadow-xs hover:shadow-md transition-all duration-300">
                    <div class="flex items-center gap-1 max-w-full">
                        @if(!empty($partner['tier_badge_cls']))
                            <span class="px-1.5 py-0.5 rounded-full border text-[8px] font-extrabold {{ $partner['tier_badge_cls'] }}">
                                {{ $partner['tier_label'] }}
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full border text-[9px] font-bold {{ $partner['badge_cls'] }}">
                                {{ $partner['role_label'] }}
                            </span>
                        @endif
                    </div>
                    <div class="flex-1 flex items-center justify-center w-full py-1">
                        <img src="{{ $partner['logo_url'] }}"
                             alt="{{ $partner['name'] }}"
                             data-no-mascot-fallback="1"
                             loading="lazy"
                             class="max-h-12 max-w-[130px] object-contain opacity-95">
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-8">
        <div class="flex items-center justify-center gap-3 pt-5 border-t border-slate-200/60">
            <img src="{{ asset('image/yota3.png') }}" alt="YOTA" class="w-5 h-5 opacity-60">
            <p class="text-slate-500 text-xs font-medium tracking-wide">
                {{ $lang == 'id' ? 'Klik logo atau tombol di atas untuk melihat rincian peran setiap mitra' : 'Click any logo or button above to explore partner roles and details' }}
            </p>
        </div>
    </div>
</section>
@endif
