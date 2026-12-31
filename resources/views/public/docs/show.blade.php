@extends('public.layouts.app')

@php
    $locale = app()->getLocale();
    $docTitle = is_array($doc->title) ? ($doc->title[$locale] ?? $doc->title['id'] ?? 'Dokumen YOTA') : $doc->title;
    $docDesc = is_array($doc->description) ? ($doc->description[$locale] ?? $doc->description['id'] ?? '') : ($doc->description ?? '');
    $docCat = is_array($doc->category_label) ? ($doc->category_label[$locale] ?? $doc->category_label['id'] ?? 'Buku & Monograf') : ($doc->category_label ?? 'Buku & Monograf');

    $coverSrc = asset('noimage.svg');
    if ($doc->cover_image) {
        $coverSrc = \Illuminate\Support\Str::startsWith($doc->cover_image, 'http')
            ? $doc->cover_image
            : (\Illuminate\Support\Str::startsWith($doc->cover_image, ['pilar/', 'image/'])
                ? asset($doc->cover_image)
                : asset('storage/' . $doc->cover_image));
    }
@endphp

@section('title', $docTitle . ' | SIYOTA.OR.ID')
@section('seo_description', \Illuminate\Support\Str::limit(strip_tags((string) $docDesc), 155))
@section('og_title', $docTitle . ' — SIYOTA.OR.ID')
@section('og_image', $coverSrc)

@section('content')
<article class="bg-[#FDFDFB] min-h-screen pt-28 sm:pt-36 pb-24 font-['Plus_Jakarta_Sans']">
    <div class="max-w-5xl mx-auto px-5 sm:px-8">

        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <a href="{{ route('public.docs.index') }}"
               class="inline-flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-500 hover:text-[#144D29] transition-colors">
                <span>← Kembali ke Pustaka Dokumen</span>
            </a>

            <a href="#yota-share-kit"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#052c24] hover:bg-emerald-800 text-white text-xs font-bold transition shadow-xs">
                <span>Buat Story / Feed</span>
            </a>
        </div>

        {{-- Detail Card: Cover + Deskripsi + Akses Dokumen --}}
        <section class="rounded-[2rem] border border-slate-200/80 bg-white p-6 sm:p-10 shadow-sm grid grid-cols-1 md:grid-cols-[300px_minmax(0,1fr)] gap-8 items-start">
            <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl border border-slate-200 bg-[#F2F5F0] shadow-md">
                <img src="{{ $coverSrc }}" alt="{{ $docTitle }}" class="h-full w-full object-cover">
                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#0D381E] text-[11px] font-bold shadow-sm">
                    {{ $docCat }}
                </span>
            </div>

            <div class="flex flex-col justify-between space-y-6">
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#144D29] text-[11px] font-bold">
                            {{ $docCat }}
                        </span>
                        <span class="text-xs font-semibold text-slate-500">
                            Diterbitkan {{ optional($doc->published_at)->translatedFormat('d F Y') ?? '-' }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-black text-[#0D381E] leading-tight tracking-tight">
                        {{ $docTitle }}
                    </h1>

                    <div class="prose prose-slate max-w-none text-sm sm:text-base text-slate-600 leading-relaxed">
                        {!! nl2br(e($docDesc ?: 'Publikasi, buku, monograf, dan dokumen strategis resmi Yayasan Yota Wujudkan Asa.')) !!}
                    </div>
                </div>

                <div class="pt-5 border-t border-slate-100 flex flex-wrap items-center gap-3">
                    @if(!empty($doc->pdf_path))
                    <a href="{{ $doc->pdf_path }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-[#144D29] hover:bg-[#0D381E] text-white text-xs sm:text-sm font-bold transition shadow-sm">
                        <span>Buka / Unduh Dokumen</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                    </a>
                    @endif

                    <a href="#yota-share-kit"
                       class="inline-flex items-center gap-2 px-5 py-3 rounded-xl border border-slate-200 bg-white hover:border-[#144D29] text-[#144D29] text-xs sm:text-sm font-bold transition">
                        <span>Bagikan Story & Feed</span>
                    </a>
                </div>
            </div>
        </section>

        {{-- YOTA Share Studio (Story & Feed + Logo YOTA + QR Code Aktif) --}}
        @include('public.partials.social-share-kit', [
            'shareTitle' => $docTitle,
            'shareDesc' => $docDesc ?: 'Publikasi dan dokumen resmi Yayasan Yota Wujudkan Asa.',
            'shareCategory' => $docCat,
            'shareImage' => $coverSrc,
            'shareUrl' => url()->current(),
            'shareSlug' => \Illuminate\Support\Str::slug($docTitle),
        ])

        @include('public.partials.related-recommendations', ['excludeDocId' => $doc->id])
    </div>
</article>
@endsection
