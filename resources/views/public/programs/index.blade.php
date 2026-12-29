@extends('public.layouts.app')

@section('title', 'Our Initiatives — Program & Proyek YOTA | SIYOTA.OR.ID')

@section('content')
@php
    $locale = app()->getLocale();
    $currentStatus = request('status', 'all');
@endphp

@include('public.components.page-hero', [
    'eyebrow' => 'Our Initiatives · Programs & Projects',
    'title' => 'Program & Inisiatif Lapangan',
    'subtitle' => $locale == 'id'
        ? 'Jelajahi program kolaboratif, proyek desa binaan, dan aksi lapangan yang sedang maupun telah dijalankan bersama ekosistem YOTA.'
        : 'Explore collaborative programs, village initiatives, and field projects driven with the YOTA ecosystem.',
    'breadcrumb' => 'Our Initiatives',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Filter Status Pills --}}
        <div class="flex flex-wrap items-center gap-2.5 mb-10 pb-6 border-b border-slate-200/70">
            @php
                $statuses = [
                    'all' => 'Semua Program',
                    'ongoing' => 'Sedang Berjalan',
                    'upcoming' => 'Akan Datang',
                    'history' => 'Selesai',
                ];
            @endphp
            @foreach($statuses as $stKey => $stLabel)
                <a href="{{ $stKey === 'all' ? route('public.programs.index') : route('public.programs.index', ['status' => $stKey]) }}"
                   class="px-5 py-2.5 rounded-full text-xs font-semibold transition-all border {{ $currentStatus === $stKey ? 'bg-[#144D29] text-white border-[#144D29] shadow-sm' : 'bg-white/90 text-slate-600 border-slate-200 hover:border-[#144D29]/40 hover:text-[#144D29]' }}">
                    {{ $stLabel }}
                </a>
            @endforeach
        </div>

        {{-- Program Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($programs as $program)
            @php
                $pTitle = is_array($program->title) ? ($program->title[$locale] ?? $program->title['id'] ?? 'Program YOTA') : ($program->title ?? 'Program YOTA');
                $pImg = $program->banner_image
                    ? (str_starts_with($program->banner_image, 'http') ? $program->banner_image : asset('storage/' . $program->banner_image))
                    : asset('noimage.svg');
            @endphp
            <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col">
                <a href="{{ route('public.programs.show', $program->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-[#F2F5F0]">
                    <img src="{{ $pImg }}" alt="{{ $pTitle }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-[#0D381E] shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        <span>{{ $locale == 'id' ? ($program->status_label['id_text'] ?? 'Aktif') : ($program->status_label['text'] ?? 'Active') }}</span>
                    </span>
                </a>

                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors line-clamp-2 mb-2.5">
                            <a href="{{ route('public.programs.show', $program->slug) }}">{{ $pTitle }}</a>
                        </h3>
                        @if($program->location_name)
                        <div class="flex items-center gap-1.5 text-xs text-slate-500 mb-4">
                            <svg class="w-3.5 h-3.5 text-[#144D29] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span class="truncate">{{ $program->location_name }}</span>
                        </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                        @if($program->has_donation)
                            <span class="font-semibold text-[#144D29]">Capaian {{ $program->donation_percentage }}%</span>
                        @else
                            <span class="text-slate-500">Kuota: <strong class="text-[#0D381E]">{{ $program->quota_used }} / {{ $program->quota_total }}</strong></span>
                        @endif

                        <a href="{{ route('public.programs.show', $program->slug) }}"
                           class="inline-flex items-center gap-1 text-sm font-semibold text-[#144D29] hover:text-[#0D381E]">
                            <span>Detail</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full bg-white/90 rounded-2xl border border-slate-200 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Belum ada program" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Belum ada program pada kategori ini</h3>
                <p class="text-sm text-slate-500 mt-1">Silakan pilih filter status lain atau kembali lagi nanti.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $programs->links() }}
        </div>
    </div>
</section>
@endsection
