@extends('public.layouts.app')

@section('title', 'Jejaring Mitra, Pendanaan & Penerima Manfaat — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@php
    $lang = app()->getLocale();
    $initialRole = request()->query('role', 'all');
    $partnerItems = $partnerItems ?? \App\Models\Partner::getActiveCatalog();
    $roleDefinitions = $roleDefinitions ?? \App\Models\Partner::roleDefinitions();
@endphp

@include('public.components.page-hero', [
    'eyebrow' => 'Collaboration & Accountability Network',
    'title' => $lang === 'id' ? 'Mitra Kolaborasi, Pendanaan & Penerima Manfaat' : 'Funding, Collaboration & Beneficiary Partners',
    'subtitle' => $lang === 'id'
        ? 'Pengelompokan transparan seluruh mitra pemberi dana/sponsor, kolaborator program, pendukung teknis, instansi, dan lembaga penerima manfaat.'
        : 'Transparent grouping of all funding sponsors, program collaborators, technical supporters, institutions, and beneficiaries.',
    'breadcrumb' => 'Jejaring Mitra',
])

<section class="py-12 md:py-16 bg-[#F4F6F4] font-['Plus_Jakarta_Sans']" x-data="{ activeRole: @js($initialRole) }">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-10">
        {{-- Filter Kategori --}}
        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="activeRole = 'all'"
                    :class="activeRole === 'all' ? 'bg-[#144D29] text-white border-[#144D29]' : 'bg-white text-slate-700 border-slate-200 hover:border-[#144D29]'"
                    class="px-4 py-2 rounded-full border text-xs font-bold transition">
                Semua ({{ $partnerItems->count() }})
            </button>
            @foreach($roleDefinitions as $key => $meta)
                @php $cnt = $partnerItems->where('role_key', $key)->count(); @endphp
                @if($cnt > 0)
                    <button type="button" @click="activeRole = '{{ $key }}'"
                            :class="activeRole === '{{ $key }}' ? 'bg-[#144D29] text-white border-[#144D29]' : 'bg-white text-slate-700 border-slate-200 hover:border-[#144D29]'"
                            class="px-4 py-2 rounded-full border text-xs font-bold transition">
                        {{ $meta[$lang] ?? $meta['id'] }} ({{ $cnt }})
                    </button>
                @endif
            @endforeach
        </div>

        {{-- Kelompok per Peran + Penjelasan --}}
        @foreach($roleDefinitions as $key => $meta)
            @php $groupItems = $partnerItems->where('role_key', $key); @endphp
            @if($groupItems->isNotEmpty())
                <div x-show="activeRole === 'all' || activeRole === '{{ $key }}'" x-transition class="space-y-5">
                    <div class="border-b border-slate-200 pb-4 flex flex-col sm:flex-row sm:items-end justify-between gap-2">
                        <div>
                            <span class="inline-block px-3 py-1 rounded-full border text-[11px] font-bold mb-2 {{ $meta['badge'] }}">
                                {{ $meta[$lang] ?? $meta['id'] }}
                            </span>
                            <p class="text-sm text-slate-600">{{ $lang === 'en' ? $meta['desc_en'] : $meta['desc_id'] }}</p>
                        </div>
                        <span class="text-xs font-bold text-slate-500 shrink-0">{{ $groupItems->count() }} Mitra</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5">
                        @foreach($groupItems as $partner)
                            <article class="rounded-2xl {{ $partner['card_border_cls'] ?? 'bg-white border border-slate-200/80' }} p-5 flex flex-col justify-between gap-4 shadow-xs hover:shadow-md transition">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold {{ $partner['badge_cls'] }}">
                                        {{ $partner['role_label'] }}
                                    </span>
                                    @if(!empty($partner['tier_badge_cls']))
                                        <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-extrabold {{ $partner['tier_badge_cls'] }}">
                                            {{ $partner['tier_label'] }}
                                        </span>
                                    @endif
                                </div>
                                <div class="h-20 w-full flex items-center justify-center rounded-xl bg-[#F8FAF8] p-3">
                                    @php
                                        $initials = collect(preg_split('/\s+/', trim($partner['name'])))
                                            ->filter()
                                            ->take(2)
                                            ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                            ->implode('');
                                    @endphp
                                    @if(!empty($partner['logo_url']))
                                        <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['name'] }}" data-no-mascot-fallback="1" loading="lazy"
                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                             class="max-h-14 max-w-full object-contain" />
                                        <div style="display:none;" class="w-12 h-12 rounded-xl bg-[#144D29]/10 text-[#144D29] font-extrabold text-sm items-center justify-center tracking-wider">
                                            {{ $initials ?: 'YT' }}
                                        </div>
                                    @else
                                        <div class="w-12 h-12 rounded-xl bg-[#144D29]/10 text-[#144D29] font-extrabold text-sm flex items-center justify-center tracking-wider">
                                            {{ $initials ?: 'YT' }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-[#0D381E]">{{ $partner['name'] }}</h3>
                                    @if(!empty($partner['desc']))
                                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $partner['desc'] }}</p>
                                    @endif
                                </div>
                                @if(!empty($partner['url']))
                                    <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#144D29] hover:underline">
                                        Kunjungi Situs ↗
                                    </a>
                                @endif
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>
</section>
@endsection
