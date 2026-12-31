@extends('public.layouts.app')

@php
    $prodName = $product->translation('name');
    $prodBanner = $product->banner_image ? asset('storage/' . $product->banner_image) : asset('image/foto1.jpg');
@endphp

@section('title', $prodName . ' — Products & Solutions | SIYOTA.OR.ID')

@section('content')
<div class="bg-transparent min-h-screen pb-24 font-['Plus_Jakarta_Sans']">

    {{-- High-Contrast Editorial Product Hero --}}
    <section class="relative min-h-[360px] sm:min-h-[420px] w-full overflow-hidden bg-[#0D381E] border-b-4 border-[#BEF264] flex items-end">
        <img src="{{ $prodBanner }}"
             alt="{{ $prodName }}"
             data-no-mascot-fallback="1"
             onerror="this.onerror=null;this.src='{{ asset('image/foto1.jpg') }}';"
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#071E11]/55"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#071E11]/95 via-[#0B2C19]/75 to-transparent"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-6 lg:px-8 w-full py-12 sm:py-16">
            <nav class="flex items-center gap-2 text-xs text-slate-300/85 mb-5" aria-label="Breadcrumb">
                <a href="{{ url('/') }}" class="hover:text-[#BEF264] transition-colors">Beranda</a>
                <span>/</span>
                <a href="{{ route('public.products.index') }}" class="hover:text-[#BEF264] transition-colors">Products &amp; Solutions</a>
                <span>/</span>
                <span class="text-[#BEF264] font-medium truncate max-w-[240px]">{{ $prodName }}</span>
            </nav>

            <span class="inline-block px-3.5 py-1 rounded-full bg-[#BEF264] text-[#0D381E] text-xs font-semibold mb-4">
                {{ $product->category ?? 'Solusi YOTA' }}
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white leading-[1.14] tracking-tight max-w-4xl">
                {{ $prodName }}
            </h1>
        </div>
    </section>

    {{-- Main Content & Resource Hub --}}
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">

            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white/95 backdrop-blur-sm p-7 sm:p-10 rounded-2xl border border-slate-200/80 shadow-sm">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-3">Tentang Inovasi</p>
                    <div class="text-slate-700 text-base leading-relaxed">
                        {!! nl2br(e($product->translation('description'))) !!}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white/95 backdrop-blur-sm p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h2 class="text-sm font-bold text-[#0D381E] mb-3">Fungsi Utama</h2>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $product->translation('features') ?: '-' }}</p>
                    </div>
                    <div class="bg-white/95 backdrop-blur-sm p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                        <h2 class="text-sm font-bold text-[#0D381E] mb-3">Manfaat Sosial</h2>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $product->translation('benefits') ?: '-' }}</p>
                    </div>
                </div>

                @php
                    $galleryPaths = is_array($product->gallery_images ?? null) ? array_values(array_filter($product->gallery_images)) : [];
                    $galleryUrls = array_map(fn($p) => asset('storage/' . $p), $galleryPaths);
                    $shareImages = array_values(array_unique(array_merge([$prodBanner], $galleryUrls)));
                @endphp

                @if(count($galleryUrls) > 0)
                    <div class="bg-white/95 backdrop-blur-sm p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <h2 class="text-sm font-bold text-[#0D381E]">Dokumentasi & Galeri Foto</h2>
                            <span class="text-xs font-medium text-slate-500">{{ count($galleryUrls) }} foto</span>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3.5">
                            @foreach($galleryUrls as $idx => $gUrl)
                                <a href="{{ $gUrl }}" target="_blank" rel="noopener noreferrer"
                                   class="group relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-100 border border-slate-200/80 block">
                                    <img src="{{ $gUrl }}" alt="{{ $prodName }} - Foto {{ $idx + 1 }}"
                                         class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" loading="lazy">
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="bg-[#0D381E] p-7 sm:p-8 rounded-2xl text-white sticky top-28 border border-[#144D29] shadow-lg">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#BEF264] mb-1">Resource Hub</p>
                    <h2 class="text-xl font-bold mb-6">Akses &amp; Dokumentasi</h2>

                    <div class="space-y-3">
                        @if($product->pdf_url)
                        <a href="{{ $product->pdf_url }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-between bg-white/10 hover:bg-[#BEF264] hover:text-[#0D381E] p-4 rounded-xl transition-all text-sm font-semibold">
                            <span>Unduh Panduan (PDF)</span>
                            <span>↓</span>
                        </a>
                        @endif

                        @if($product->video_url)
                        <a href="{{ $product->video_url }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-between bg-white/10 hover:bg-white hover:text-[#0D381E] p-4 rounded-xl transition-all text-sm font-semibold">
                            <span>Tonton Video Demo</span>
                            <span>▶</span>
                        </a>
                        @endif

                        @if($product->external_link)
                        <a href="{{ $product->external_link }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center justify-between bg-[#BEF264] text-[#0D381E] hover:bg-white p-4 rounded-xl transition-all text-sm font-bold">
                            <span>Kunjungi Platform / Situs</span>
                            <span>↗</span>
                        </a>
                        @endif

                        <a href="{{ route('public.tentangkami.kontak', ['kemitraan' => 'riset']) }}"
                           class="flex items-center justify-between bg-white/10 hover:bg-white/20 p-4 rounded-xl transition-all text-sm font-medium border border-white/15">
                            <span>Ajukan Demo / Adopsi</span>
                            <span>→</span>
                        </a>
                        <a href="#yota-share-kit"
                           class="flex items-center justify-between bg-white/10 hover:bg-white/20 p-4 rounded-xl transition-all text-sm font-bold border border-white/15">
                            <span>Bagikan Story &amp; Feed</span>
                            <span>↗</span>
                        </a>
                    </div>

                    @if($product->published_by)
                    <div class="mt-8 pt-6 border-t border-white/15">
                        <p class="text-[11px] uppercase tracking-wider text-slate-300/80 mb-1">Dikembangkan Oleh</p>
                        <p class="font-semibold text-[#BEF264] text-sm">{{ $product->published_by }}</p>
                    </div>
                    @endif
                </div>
            </aside>

        </div>

        @include('public.partials.social-share-kit', [
            'shareTitle' => $prodName,
            'shareDesc' => \Illuminate\Support\Str::limit(strip_tags((string) $product->translation('description')), 150),
            'shareCategory' => strtoupper((string) ($product->category ?? 'INOVASI YOTA')),
            'shareImage' => $prodBanner,
            'shareImages' => $shareImages,
            'shareUrl' => url()->current(),
            'shareSlug' => \Illuminate\Support\Str::slug($prodName),
        ])

        @include('public.partials.related-recommendations', ['excludeProdId' => $product->id])
    </div>
</div>
@endsection
