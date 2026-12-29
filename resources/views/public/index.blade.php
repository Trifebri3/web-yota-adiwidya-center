@extends('public.layouts.app')

@section('title', 'Yayasan Yota Wujudkan Asa | SIYOTA.or.id — Building Resilience from the Ground Up')
@section('seo_title', 'Yayasan Yota Wujudkan Asa (SIYOTA) — Building Resilience from the Ground Up')
@section('seo_description', 'Yayasan Yota Wujudkan Asa adalah yayasan sosial yang menggerakkan 6 Program Areas: Youth Development, Community Empowerment, Environmental Conservation, Innovation & Research, Disaster Resilience, serta Knowledge, Publication & Advocacy.')
@section('og_image', asset('image/og-share.jpg'))

@section('content')

{{-- 1. HERO EDITORIAL + BUILDING RESILIENCE FROM THE GROUND UP --}}
@include('public.components.hero-pertamina-slider')

{{-- 1B. PROMO KEGIATAN: YOTA JAGA BENCANA ANAK 2026 (SEGERA OPEN RECRUITMENT) --}}
@include('public.components.yota-jaga-bencana-banner')

{{-- 2. WHAT WE DO — SIX PROGRAM AREAS (ENAM BIDANG PROGRAM UTAMA) --}}
@include('public.partials.impact-areas')

{{-- 3. OUR INITIATIVES — PROGRAM & PROYEK BERJALAN --}}
@include('public.components.active-programs-tracker')

{{-- 4. LIVE TRANSPARANSI PROYEK, PROGRES & DAMPAK DARI os.siyota.or.id --}}
@include('public.components.yota-os-transparency-sync')

{{-- 5. PETA SATELIT PERSEBARAN PROGRAM & KEGIATAN --}}
<section class="py-12 lg:py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @include('public.components.pillar-program-map')
    </div>
</section>

{{-- 6. OUR PRODUCTS & SOLUTIONS (PLATFORM, TEKNOLOGI, LAYANAN & EDUKASI) --}}
@include('public.components.products-solutions')

{{-- 7. PUBLIKASI, KABAR TERBARU & KAJIAN ILMIAH --}}
@include('public.partials.publikasi')

{{-- 8. JALUR KOLABORASI & PARTISIPASI STAKEHOLDER --}}
@include('public.components.stakeholder-journeys')

{{-- 9. JEJARING MITRA STRATEGIS --}}
@include('public.partials.mitra')

@endsection
