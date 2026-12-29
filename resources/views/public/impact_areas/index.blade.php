@extends('public.layouts.app')

@section('title', '6 Program Areas — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'What We Do · Program Areas',
    'title' => 'Enam Bidang Program Utama YOTA',
    'subtitle' => 'Kerangka terpadu pelaksanaan misi Yayasan Yota Wujudkan Asa: mengembangkan manusia, memberdayakan masyarakat, menjaga ekosistem, dan memajukan inovasi nyata.',
    'breadcrumb' => 'Program Areas',
])

{{-- 6 Program Areas Grid --}}
@include('public.partials.impact-areas')

{{-- Peta Satelit Persebaran Program & Kegiatan --}}
<section class="py-12 lg:py-16 bg-transparent">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        @include('public.components.pillar-program-map')
    </div>
</section>
@endsection
