@extends('public.layouts.app')

@section('title', 'Transparansi Program & Dampak Lapangan — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@php
    $summary = $osTransparency['summary'] ?? [];
    $carbon = $osTransparency['carbonSummary'] ?? ['gross_generated_tonnes' => 0, 'avoided_tonnes' => 0];
    $publicSites = $osTransparency['publicSites'] ?? [];
    $projects = $osTransparency['projects'] ?? [];
@endphp

@include('public.components.page-hero', [
    'eyebrow' => 'Open Accountability · YOTA OS Live Sync',
    'title' => 'Transparansi Program & Dampak Lapangan',
    'subtitle' => 'Data terbuka mengenai progres pelaksanaan program, penerima manfaat, titik lokasi implementasi, serta jejak karbon terverifikasi langsung dari os.siyota.or.id.',
    'breadcrumb' => 'Transparansi & Dampak',
])

{{-- Executive KPI Strip (Gaya CERAH: Tenang, Hairline, Terukur) --}}
<section class="bg-white/80 backdrop-blur-sm border-b border-slate-200/70 py-12 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:divide-x lg:divide-slate-200">
            <div class="lg:pr-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Proyek &amp; Program Publik</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-2">
                    {{ $summary['projects_count'] ?? 0 }} <span class="text-base font-medium text-slate-500">/ {{ $summary['programs_count'] ?? 0 }}</span>
                </p>
                <p class="text-xs text-[#144D29] mt-1">Rata-rata progres {{ $summary['avg_progress_percent'] ?? 0 }}%</p>
            </div>
            <div class="lg:px-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Target Penerima Manfaat</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-2">
                    {{ number_format($summary['total_beneficiaries_target'] ?? 0) }}
                </p>
                <p class="text-xs text-slate-500 mt-1">Jiwa di {{ $summary['public_sites_count'] ?? count($publicSites) }} lokasi publik</p>
            </div>
            <div class="lg:px-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jejak Karbon Bruto</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#0D381E] mt-2">
                    {{ $carbon['gross_generated_tonnes'] ?? 0 }} <span class="text-sm font-medium text-slate-500">t CO₂e</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">Tercatat terverifikasi YOTA OS</p>
            </div>
            <div class="lg:pl-6">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Emisi Terhindar</p>
                <p class="text-2xl sm:text-3xl font-bold text-[#144D29] mt-2">
                    {{ $carbon['avoided_tonnes'] ?? 0 }} <span class="text-sm font-medium text-slate-500">t CO₂e</span>
                </p>
                <p class="text-xs text-slate-500 mt-1">Dilaporkan terpisah &amp; transparan</p>
            </div>
        </div>
    </div>
</section>

{{-- Live Sync Proyek & Program dari YOTA OS --}}
@if(!empty($projects))
    @include('public.components.yota-os-transparency-sync', ['osTransparency' => $osTransparency])
@else
    <section class="py-16 bg-transparent font-['Plus_Jakarta_Sans']">
        <div class="max-w-3xl mx-auto px-6 text-center">
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 p-10">
                <img src="{{ asset('noimage.svg') }}" alt="Sinkronisasi YOTA OS" class="w-32 h-32 mx-auto object-contain mb-4">
                <h2 class="text-xl font-bold text-[#0D381E]">Data proyek sedang disinkronkan dari YOTA OS</h2>
                <p class="text-sm text-slate-600 mt-2">
                    Proyek publik yang sudah dipublikasikan di <span class="font-semibold text-[#144D29]">os.siyota.or.id</span> akan tampil secara otomatis di halaman ini.
                </p>
            </div>
        </div>
    </section>
@endif

{{-- Lokasi Implementasi Publik --}}
@if(!empty($publicSites))
<section class="py-16 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 space-y-8">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                Verified Field Locations
            </p>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight">
                Lokasi implementasi publik terverifikasi
            </h2>
            <p class="text-sm text-slate-600 mt-2">
                Titik lokasi kegiatan yang telah memperoleh persetujuan publikasi privasi dari tim lapangan YOTA OS.
            </p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($publicSites as $site)
                <article class="bg-white/95 backdrop-blur-sm rounded-2xl border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-md transition-all p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="text-xs font-mono font-semibold text-[#144D29]">{{ $site['project_code'] }}</span>
                            <span class="px-2.5 py-0.5 rounded-full bg-[#F2F5F0] text-[#144D29] text-[11px] font-semibold">
                                {{ $site['status'] }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-[#0D381E] leading-snug mb-1.5">{{ $site['name'] }}</h3>
                        <p class="text-xs text-slate-500 mb-4">{{ $site['address'] }}</p>
                    </div>
                    <div class="pt-4 border-t border-slate-100 space-y-1 text-xs">
                        <p class="text-slate-700"><span class="text-slate-500">Program:</span> <strong>{{ $site['program_name'] ?? '-' }}</strong></p>
                        <p class="font-semibold text-[#144D29]">
                            Penerima Manfaat: {{ $site['actual_beneficiaries'] }} / {{ $site['beneficiary_target'] }} jiwa
                        </p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Peta Satelit Program & Kegiatan --}}
<section class="py-12 lg:py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @include('public.components.pillar-program-map')
    </div>
</section>
@endsection
