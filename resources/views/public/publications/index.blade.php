@extends('public.layouts.app')

@section('title', 'Publikasi, Berita & Catatan Lapangan — SIYOTA.OR.ID')

@section('content')
@php
    $locale = app()->getLocale();
    $categories = [
        'all' => 'Semua Berita',
        'berita_resmi' => 'Berita Resmi',
        'kegiatan_yota' => 'Aksi Lapangan',
        'lingkungan' => 'Konservasi',
        'bencana' => 'Ketangguhan Bencana',
        'edukasi' => 'Pendidikan & STEM',
        'opini' => 'Opini & Kolom',
    ];
@endphp

@include('public.components.page-hero', [
    'eyebrow' => 'Knowledge, Publication & Advocacy',
    'title' => 'Berita, Rilis & Catatan Lapangan',
    'subtitle' => 'Arsip liputan resmi, rilis kegiatan, cerita masyarakat dampingan, dan wacana keberlanjutan dari seluruh inisiatif Yayasan Yota Wujudkan Asa.',
    'breadcrumb' => 'Publikasi',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Filter & Search Bar --}}
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-10 pb-6 border-b border-slate-200/70">
            <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0">
                @foreach($categories as $catKey => $catLabel)
                    <a href="{{ request()->fullUrlWithQuery(['type' => $catKey, 'page' => 1]) }}"
                       class="px-4 py-2 rounded-full text-xs font-semibold whitespace-nowrap transition-all border {{ request('type', 'all') == $catKey ? 'bg-[#144D29] text-white border-[#144D29]' : 'bg-white/90 text-slate-600 border-slate-200 hover:border-[#144D29]/40 hover:text-[#144D29]' }}">
                        {{ $catLabel }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-2.5">
                <form action="{{ route('public.publications.index') }}" method="GET" class="relative flex-1 lg:w-64">
                    <input type="hidden" name="type" value="{{ request('type', 'all') }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita atau topik..."
                           class="w-full bg-white/95 border border-slate-200 rounded-xl pl-9 pr-4 py-2 text-xs focus:ring-2 focus:ring-[#144D29] focus:outline-none">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </form>

                <select onchange="location = this.value;" class="bg-white/95 border border-slate-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0D381E] focus:ring-2 focus:ring-[#144D29] focus:outline-none cursor-pointer">
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'latest']) }}" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'popular']) }}" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                    <option value="{{ request()->fullUrlWithQuery(['sort' => 'trending']) }}" {{ request('sort') == 'trending' ? 'selected' : '' }}>Trending</option>
                </select>
            </div>
        </div>

        {{-- Featured Story --}}
        @if($publications->onFirstPage() && $publications->isNotEmpty() && !request('search') && request('type', 'all') == 'all')
            @php
                $featured = $publications->first();
                $featTitle = is_array($featured->title) ? ($featured->title[$locale] ?? $featured->title['id'] ?? 'Publikasi YOTA') : $featured->title;
                $featDesc = is_array($featured->content ?? $featured->description)
                    ? (($featured->content[$locale] ?? $featured->description[$locale] ?? reset($featured->content ?? [])) ?? '')
                    : ($featured->description ?? '');
                $featBanner = !empty($featured->banner)
                    ? (str_starts_with($featured->banner, 'http') ? $featured->banner : asset('storage/' . $featured->banner))
                    : asset('noimage.svg');
            @endphp
            <article class="group grid grid-cols-1 lg:grid-cols-12 bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 shadow-sm hover:shadow-lg transition-all duration-300 mb-12">
                <a href="{{ route('public.publications.show', $featured->slug) }}" class="lg:col-span-7 aspect-[16/10] lg:aspect-auto lg:min-h-[380px] overflow-hidden bg-[#F2F5F0]">
                    <img src="{{ $featBanner }}" alt="{{ $featTitle }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </a>
                <div class="lg:col-span-5 p-7 sm:p-9 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-2 text-xs font-semibold text-[#144D29] mb-3">
                            <span class="uppercase tracking-wider">{{ str_replace('_', ' ', $featured->type ?? 'Publikasi') }}</span>
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500 font-normal">{{ optional($featured->published_at)->translatedFormat('d M Y') ?? 'Terbaru' }}</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors mb-4">
                            <a href="{{ route('public.publications.show', $featured->slug) }}">{{ $featTitle }}</a>
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-4">
                            {{ \Illuminate\Support\Str::limit(strip_tags($featDesc), 200) }}
                        </p>
                    </div>
                    <div class="pt-6 mt-6 border-t border-slate-100">
                        <a href="{{ route('public.publications.show', $featured->slug) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-[#144D29] hover:text-[#0D381E]">
                            <span>Baca selengkapnya</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        {{-- Publications Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($publications as $pub)
                @if($publications->onFirstPage() && $loop->first && !request('search') && request('type', 'all') == 'all')
                    @continue
                @endif
                @php
                    $pTitle = is_array($pub->title) ? ($pub->title[$locale] ?? $pub->title['id'] ?? 'Publikasi YOTA') : $pub->title;
                    $pDesc = is_array($pub->content ?? $pub->description)
                        ? (($pub->content[$locale] ?? $pub->description[$locale] ?? '') ?? '')
                        : ($pub->description ?? '');
                    $pBanner = !empty($pub->banner)
                        ? (str_starts_with($pub->banner, 'http') ? $pub->banner : asset('storage/' . $pub->banner))
                        : asset('noimage.svg');
                @endphp
                <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col">
                    <a href="{{ route('public.publications.show', $pub->slug) }}" class="block aspect-[16/10] overflow-hidden bg-[#F2F5F0]">
                        <img src="{{ $pBanner }}" alt="{{ $pTitle }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2 text-[11px] font-semibold text-[#144D29] mb-2">
                                <span class="uppercase tracking-wider">{{ str_replace('_', ' ', $pub->type ?? 'Berita') }}</span>
                                <span class="text-slate-300">•</span>
                                <span class="text-slate-500 font-normal">{{ optional($pub->published_at)->translatedFormat('d M Y') ?? 'Terbaru' }}</span>
                            </div>
                            <h3 class="text-base font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors line-clamp-2 mb-2.5">
                                <a href="{{ route('public.publications.show', $pub->slug) }}">{{ $pTitle }}</a>
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3 mb-4">
                                {{ \Illuminate\Support\Str::limit(strip_tags($pDesc), 120) }}
                            </p>
                        </div>
                        <div class="pt-3.5 border-t border-slate-100">
                            <a href="{{ route('public.publications.show', $pub->slug) }}" class="text-xs font-semibold text-[#144D29] hover:text-[#0D381E]">
                                Baca artikel →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white/90 rounded-2xl border border-slate-200 p-12 text-center">
                    <img src="{{ asset('noimage.svg') }}" alt="Belum ada berita" class="w-32 h-32 mx-auto object-contain mb-4">
                    <h3 class="text-lg font-bold text-[#0D381E]">Belum ada publikasi ditemukan</h3>
                    <p class="text-sm text-slate-500 mt-1">Silakan ubah kata kunci atau pilih kategori lain.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $publications->links() }}
        </div>
    </div>
</section>
@endsection
