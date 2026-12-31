@extends('public.layouts.app')

@section('title', 'Buku, Monograf & Dokumen Kebijakan | SIYOTA.OR.ID')
@section('seo_description', 'Akses dokumen resmi, policy brief, laporan tahunan, dan buku publikasi strategis Yayasan Yota Wujudkan Asa.')
@section('og_title', 'Buku, Monograf & Dokumen Kebijakan — SIYOTA.OR.ID')

@section('content')
@php
    $locale = app()->getLocale();
    $docs = \App\Models\DocPublication::getGallery();
    $tabs = [
        'all' => 'Semua Dokumen',
        'buku' => 'Buku & Monograf',
        'annual_report' => 'Laporan Tahunan',
        'policy_brief' => 'Policy Brief',
        'official_statement' => 'Pernyataan Resmi',
    ];
@endphp

@include('public.components.page-hero', [
    'eyebrow' => 'Knowledge, Publication & Advocacy',
    'title' => 'Buku, Monograf & Dokumen Kebijakan',
    'subtitle' => 'Pustaka terbuka, policy brief, laporan tahunan, dan publikasi resmi Yayasan Yota Wujudkan Asa.',
    'breadcrumb' => 'Buku & Monograf',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']" x-data="{ activeTab: 'all' }">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Filter Tabs --}}
        <div class="flex flex-wrap items-center gap-2.5 mb-10 pb-6 border-b border-slate-200/70">
            @foreach($tabs as $key => $label)
                <button type="button"
                        @click="activeTab = '{{ $key }}'"
                        :class="activeTab === '{{ $key }}' ? 'bg-[#144D29] text-white border-[#144D29] shadow-sm' : 'bg-white/90 text-slate-600 border-slate-200 hover:border-[#144D29]/40 hover:text-[#144D29]'"
                        class="px-5 py-2.5 rounded-full text-xs font-semibold transition-all border">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        {{-- Document Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($docs as $doc)
            @php
                $docTitle = is_array($doc->title) ? ($doc->title[$locale] ?? $doc->title['id'] ?? 'Dokumen YOTA') : $doc->title;
                $docDesc = is_array($doc->description) ? ($doc->description[$locale] ?? $doc->description['id'] ?? '') : ($doc->description ?? '');
                $docCat = is_array($doc->category_label) ? ($doc->category_label[$locale] ?? $doc->category_label['id'] ?? 'Dokumen') : ($doc->category_label ?? 'Dokumen');

                $coverSrc = asset('noimage.svg');
                if ($doc->cover_image) {
                    $coverSrc = \Illuminate\Support\Str::startsWith($doc->cover_image, 'http')
                        ? $doc->cover_image
                        : (\Illuminate\Support\Str::startsWith($doc->cover_image, ['pilar/', 'image/'])
                            ? asset($doc->cover_image)
                            : asset('storage/' . $doc->cover_image));
                }
            @endphp
            <article x-show="activeTab === 'all' || activeTab === '{{ $doc->category }}'"
                     x-transition
                     class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col">

                {{-- Cover A4 --}}
                <a href="{{ route('public.docs.show', $doc->id) }}" class="relative block aspect-[4/5] overflow-hidden bg-[#F2F5F0]">
                    <img src="{{ $coverSrc }}"
                         alt="{{ $docTitle }}"
                         loading="lazy"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#0D381E] text-[11px] font-semibold shadow-sm">
                        {{ $docCat }}
                    </span>
                </a>

                {{-- Body --}}
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <a href="{{ route('public.docs.show', $doc->id) }}" class="block">
                            <h3 class="text-lg font-bold text-[#0D381E] leading-snug mb-2 line-clamp-2 group-hover:text-[#144D29] transition-colors">
                                {{ $docTitle }}
                            </h3>
                        </a>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mb-5">
                            {{ $docDesc ?: 'Publikasi dan dokumen resmi Yayasan Yota Wujudkan Asa.' }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="text-xs text-slate-500">
                            {{ optional($doc->published_at)->translatedFormat('d M Y') ?? '-' }}
                        </span>
                        <a href="{{ route('public.docs.show', $doc->id) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-[#144D29] hover:bg-[#0D381E] text-white text-xs font-semibold transition-colors">
                            <span>Lihat Detail</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full bg-white/95 rounded-2xl border border-slate-200/80 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Belum ada dokumen" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Belum ada dokumen terpublikasi</h3>
                <p class="text-sm text-slate-500 mt-1">Pustaka dokumen dan monograf resmi YOTA akan segera tersedia di sini.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>
@endsection
