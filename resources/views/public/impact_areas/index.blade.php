@extends('public.layouts.app')

@section('title', '6 Program Areas — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'What We Do · Program Areas',
    'title' => 'Enam Bidang Program Utama YOTA',
    'subtitle' => 'We develop people, empower communities, protect ecosystems, and advance practical innovations for a more resilient future.',
    'breadcrumb' => 'Program Areas',
])

{{-- 6 Program Areas Grid (tanpa duplikasi judul) --}}
@include('public.partials.impact-areas', ['hideHeader' => true])

{{-- 4-Layer Institutional Intervention Architecture --}}
<section class="py-12 lg:py-16 bg-white/75 backdrop-blur-sm border-y border-slate-200/60 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="max-w-2xl mb-10">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                Kerangka Intervensi YOTA
            </p>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight">
                Empat lapisan kerja yang saling terhubung
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80">
                <span class="text-xs font-mono font-bold text-[#144D29]">01 · PROGRAM AREAS</span>
                <h3 class="text-base font-bold text-[#0D381E] mt-2 mb-1.5">Bidang Utama</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Enam bidang strategis pelaksanaan misi YOTA dari kepemudaan hingga advokasi pengetahuan.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80">
                <span class="text-xs font-mono font-bold text-[#144D29]">02 · INITIATIVES</span>
                <h3 class="text-base font-bold text-[#0D381E] mt-2 mb-1.5">Program &amp; Inisiatif</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Kerangka intervensi tematik seperti Collaborative Action 2026 &amp; YOTA Siaga Bencana Anak.</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200/80">
                <span class="text-xs font-mono font-bold text-[#144D29]">03 · PROJECTS</span>
                <h3 class="text-base font-bold text-[#0D381E] mt-2 mb-1.5">Proyek &amp; Aktivitas</h3>
                <p class="text-xs text-slate-600 leading-relaxed">Implementasi lapangan terukur pada lokasi, periode, dan komunitas dampingan tertentu.</p>
            </div>
            <div class="bg-[#0D381E] text-white rounded-2xl p-6 border border-[#144D29]">
                <span class="text-xs font-mono font-bold text-[#BEF264]">04 · SOLUTIONS</span>
                <h3 class="text-base font-bold text-white mt-2 mb-1.5">Products &amp; Services</h3>
                <p class="text-xs text-slate-200/90 leading-relaxed">Platform digital, perangkat AIoT (AGRONEX, BioTag), layanan komunitas, &amp; media edukasi.</p>
            </div>
        </div>
    </div>
</section>

{{-- Peta Satelit Persebaran Program & Kegiatan --}}
<section class="py-14 lg:py-20 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @include('public.components.pillar-program-map')
    </div>
</section>
@endsection
