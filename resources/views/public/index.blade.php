@extends('public.layouts.app')

@section('title', 'Yayasan Yota Wujudkan Asa | SIYOTA.or.id — Inisiatif Berkelanjutan 6 Pilar')
@section('seo_title', 'Yayasan Yota Wujudkan Asa (SIYOTA) — Ketahanan Peradaban & 6 Pilar Aksi')
@section('seo_description', 'Yayasan Yota Wujudkan Asa adalah organisasi nirlaba nasional yang berfokus pada 6 pilar strategis: Youth Development, Community Empowerment, Environmental Conservation, Innovation & Research, Disaster Resilience, dan Knowledge & Publication.')
@section('og_image', asset('image/og-share.jpg'))

@section('content')

{{-- 1. HERO EDITORIAL + RINGKASAN IDENTITAS & DAMPAK --}}
@include('public.components.hero-pertamina-slider')

{{-- 2. PROGRAM & AKSI AKTIF BERJALAN --}}
@include('public.components.active-programs-tracker')

{{-- 3. SINKRONISASI LIVE PROYEK, PROGRES & DAMPAK DARI os.siyota.or.id --}}
@include('public.components.yota-os-transparency-sync')

{{-- 4. 6 PILAR STRATEGIS + PETA SATELIT PERSEBARAN PROGRAM & KEGIATAN --}}
@include('public.partials.impact-areas')

{{-- 5. PUBLIKASI, KABAR TERBARU & KAJIAN ILMIAH --}}
@include('public.partials.publikasi')

{{-- 6. JALUR KOLABORASI & PARTISIPASI STAKEHOLDER --}}
@include('public.components.stakeholder-journeys')

{{-- 7. JEJARING MITRA STRATEGIS --}}
@include('public.partials.mitra')

@endsection
