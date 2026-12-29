@extends('public.layouts.app')

@php
    $locale = app()->getLocale();
    $pickLocalized = function ($val, $fallback = '') use ($locale) {
        if (!is_array($val)) {
            return (string) ($val ?? $fallback);
        }
        $vals = array_values($val);
        return (string) ($val[$locale] ?? $val['id'] ?? ($vals[0] ?? $fallback));
    };

    $pTitle = $pickLocalized($program->title ?? null, 'Program YOTA');
    $pGoal = $pickLocalized($program->goal ?? null, '');
    $pTarget = $pickLocalized($program->target_audience ?? null, '');
    $pMethod = $pickLocalized($program->methodology ?? null, '');
    $pImpact = $pickLocalized($program->impact_summary ?? null, '');
    $pStats = is_array($program->impact_stats) ? $program->impact_stats : [];
    $pArea = $pStats['program_area'] ?? 'Inisiatif YOTA';
    $pCity = $pStats['city'] ?? $program->location_name ?? 'Indonesia';
    $pBen = (int) ($program->quota_used > 0 ? $program->quota_used : ($program->quota_total ?? 0));

    $pStatusLabel = match($program->status) {
        'ongoing' => 'Sedang Berjalan',
        'upcoming' => 'Akan Datang',
        'history' => 'Selesai',
        default => 'Aktif'
    };

    // Foto Banner Utama
    $bannerSrc = asset('image/hero-cap-2026.jpg');
    $hasBannerPhoto = false;
    if (!empty($program->banner_image)) {
        $raw = ltrim((string) $program->banner_image, '/');
        if (str_starts_with($raw, 'http')) {
            $bannerSrc = $raw;
            $hasBannerPhoto = true;
        } elseif (str_starts_with($raw, 'pilar/') || str_starts_with($raw, 'image/')) {
            $bannerSrc = asset($raw);
            $hasBannerPhoto = true;
        } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($raw)) {
            $bannerSrc = asset('storage/' . $raw);
            $hasBannerPhoto = true;
        }
    }

    // Kumpulkan Semua Foto Dokumentasi Kegiatan (banner + foto tambahan di folder kegiatan-yota/<slug>/)
    $docPhotos = [];
    if ($hasBannerPhoto) {
        $docPhotos[] = $bannerSrc;
    }
    $kegiatanDir = 'kegiatan-yota/' . ($program->slug ?? '');
    if (!empty($program->slug) && \Illuminate\Support\Facades\Storage::disk('public')->exists($kegiatanDir)) {
        $files = \Illuminate\Support\Facades\Storage::disk('public')->files($kegiatanDir);
        natsort($files);
        foreach ($files as $f) {
            if (preg_match('/\.(jpg|jpeg|png|webp)$/i', $f)) {
                $url = asset('storage/' . $f);
                if (!in_array($url, $docPhotos, true)) {
                    $docPhotos[] = $url;
                }
            }
        }
    }

    // Cek apakah ada artikel terkait di tabel publications
    $relatedArticle = null;
    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('publications') && !empty($program->slug)) {
            $relatedArticle = \App\Models\Publication::where('slug', 'berita-' . $program->slug)->first();
        }
    } catch (\Throwable $e) {}
@endphp

@section('title', $pTitle . ' — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')
@section('seo_title', $pTitle . ' — Program YOTA')
@section('seo_description', \Illuminate\Support\Str::limit(strip_tags($pGoal), 160))
@section('og_title', $pTitle)
@section('og_image', $bannerSrc)

@section('content')
<div class="bg-transparent min-h-screen pb-24 font-['Plus_Jakarta_Sans']">

    {{-- 1. HIGH-CONTRAST EDITORIAL HERO BANNER --}}
    <section class="relative min-h-[340px] sm:min-h-[400px] w-full overflow-hidden bg-[#0D381E] border-b-4 border-[#BEF264] flex items-end">
        <img src="{{ $bannerSrc }}"
             alt="{{ $pTitle }}"
             data-no-mascot-fallback="1"
             onerror="this.onerror=null;this.src='{{ asset('image/hero-cap-2026.jpg') }}';"
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#071E11]/55"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#071E11]/95 via-[#0B2C19]/75 to-transparent"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-6 lg:px-8 w-full py-12 sm:py-16">
            <nav class="flex items-center gap-2 text-xs text-slate-300/85 mb-5" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-[#BEF264] transition-colors">Beranda</a>
                <span>/</span>
                <a href="{{ route('public.programs.index') }}" class="hover:text-[#BEF264] transition-colors">Program &amp; Kegiatan</a>
                <span>/</span>
                <span class="text-[#BEF264] font-medium truncate max-w-[240px]">{{ $pTitle }}</span>
            </nav>

            <div class="flex flex-wrap items-center gap-2.5 mb-4">
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-[#BEF264] text-[#0D381E] text-xs font-semibold">
                    <span>{{ $pStatusLabel }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/15 backdrop-blur-sm text-white text-xs font-medium border border-white/20">
                    <span>{{ $pArea }}</span>
                </span>
                <span class="inline-flex items-center gap-1.5 px-3.5 py-1 rounded-full bg-white/10 backdrop-blur-sm text-slate-200 text-xs font-medium border border-white/15">
                    <span>{{ $pCity }}</span>
                </span>
                @if($program->start_date)
                <span class="text-xs text-slate-300 font-medium ml-1">
                    {{ $program->start_date->translatedFormat('d M Y') }}
                </span>
                @endif
            </div>

            <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-bold text-white leading-[1.16] tracking-tight">
                {{ $pTitle }}
            </h1>
        </div>
    </section>

    {{-- 2. KONTEN UTAMA BERSIH: DESKRIPSI, TARGET, TUJUAN & FOTO DOKUMENTASI --}}
    <div class="max-w-5xl mx-auto px-6 lg:px-8 mt-10 space-y-8">

        {{-- Deskripsi & Tujuan --}}
        <section class="bg-white/95 backdrop-blur-sm rounded-3xl p-7 sm:p-10 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-3">
                Deskripsi &amp; Tujuan Kegiatan
            </p>
            <div class="text-slate-700 text-base sm:text-lg leading-relaxed">
                {!! nl2br(e($pGoal ?: 'Kegiatan pemberdayaan dan aksi nyata Yayasan Yota Wujudkan Asa.')) !!}
            </div>

            @if($pImpact && $pImpact !== $pGoal)
            <div class="mt-6 pt-6 border-t border-slate-100">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">Ringkasan Dampak</p>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{ $pImpact }}</p>
            </div>
            @endif
        </section>

        {{-- Target Sasaran, Metode & Ringkasan Penerima Manfaat --}}
        <section class="grid grid-cols-1 md:grid-cols-3 gap-5">
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#144D29] mb-2">Target Sasaran</p>
                <p class="text-sm font-medium text-[#0D381E] leading-relaxed">
                    {{ $pTarget ?: 'Masyarakat, pemuda, dan komunitas dampingan YOTA.' }}
                </p>
            </div>

            <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/80 shadow-xs">
                <p class="text-xs font-semibold uppercase tracking-wider text-[#144D29] mb-2">Pendekatan &amp; Metode</p>
                <p class="text-sm font-medium text-[#0D381E] leading-relaxed">
                    {{ $pMethod ?: 'Pelaksanaan kolaboratif berbasis kebutuhan lapangan.' }}
                </p>
            </div>

            <div class="bg-[#0D381E] text-white rounded-2xl p-6 border border-[#144D29] shadow-xs flex flex-col justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#BEF264] mb-2">Wilayah &amp; Capaian</p>
                    <p class="text-2xl font-bold text-white">
                        {{ $pBen > 0 ? number_format($pBen) . '+ Penerima Manfaat' : 'Terlaksana' }}
                    </p>
                </div>
                <p class="text-xs text-slate-300 mt-3">{{ $pCity }}</p>
            </div>
        </section>

        {{-- Galeri Foto Dokumentasi Kegiatan --}}
        <section class="bg-white/95 backdrop-blur-sm rounded-3xl p-7 sm:p-10 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between gap-4 mb-6">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-1">Dokumentasi Lapangan</p>
                    <h2 class="text-xl sm:text-2xl font-bold text-[#0D381E]">Foto Kegiatan</h2>
                </div>
                @if(count($docPhotos) > 0)
                    <span class="text-xs font-semibold text-slate-500">{{ count($docPhotos) }} Foto</span>
                @endif
            </div>

            @if(count($docPhotos) > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 {{ count($docPhotos) >= 3 ? 'lg:grid-cols-3' : '' }} gap-4">
                    @foreach($docPhotos as $idx => $photoUrl)
                        <button type="button"
                                onclick="openProgramPhoto(@js($photoUrl))"
                                class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-[#F2F5F0] border border-slate-200/80 focus:outline-none focus:ring-2 focus:ring-[#144D29]">
                            <img src="{{ $photoUrl }}"
                                 alt="{{ $pTitle }} — Foto {{ $idx + 1 }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        </button>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-[#F6F8F5] border border-slate-200/70 p-10 text-center">
                    <img src="{{ asset('noimage.svg') }}" alt="Belum ada foto" class="w-28 h-28 mx-auto object-contain mb-3">
                    <p class="text-sm text-slate-500">Dokumentasi foto untuk kegiatan ini akan segera ditambahkan.</p>
                </div>
            @endif
        </section>

        {{-- Navigasi Bawah --}}
        <div class="flex flex-wrap items-center justify-between gap-4 pt-2">
            <a href="{{ route('public.programs.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white/95 border border-slate-200 hover:border-[#144D29] text-sm font-semibold text-[#0D381E] transition-colors">
                <span>← Kembali ke Daftar Program</span>
            </a>

            @if($relatedArticle)
                <a href="{{ route('public.publications.show', $relatedArticle->slug) }}"
                   class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-[#144D29] hover:bg-[#0D381E] text-white text-sm font-semibold transition-colors">
                    <span>Baca Artikel Lengkap</span>
                    <span>→</span>
                </a>
            @endif
        </div>

    </div>
</div>

{{-- Lightbox Preview Foto --}}
<div id="programPhotoModal"
     class="fixed inset-0 bg-[#071E11]/95 backdrop-blur-md z-[9999] hidden flex items-center justify-center p-6"
     onclick="if (event.target === this) closeProgramPhoto();">
    <button type="button" onclick="closeProgramPhoto()" aria-label="Tutup foto"
            class="absolute top-6 right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <img id="programPhotoModalImg" src="" alt="{{ $pTitle }}" class="max-h-[85vh] max-w-[92vw] rounded-2xl shadow-2xl border border-white/15">
</div>

<script>
    function openProgramPhoto(url) {
        document.getElementById('programPhotoModalImg').src = url;
        document.getElementById('programPhotoModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeProgramPhoto() {
        document.getElementById('programPhotoModal').classList.add('hidden');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeProgramPhoto();
    });
</script>
@endsection
