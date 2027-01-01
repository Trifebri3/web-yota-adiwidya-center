@extends('public.layouts.app')
@section('title', 'Kajian Ilmiah & Riset Terapan — SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Knowledge, Publication & Advocacy',
    'title' => 'Kajian Ilmiah & Riset Terapan',
    'subtitle' => __('scientific.hero_subtitle') ?: 'Publikasi penelitian, telaah ilmiah, dan analisis berbasis bukti untuk mendukung inovasi sosial dan kebijakan berkelanjutan.',
    'breadcrumb' => 'Kajian Ilmiah',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Search & Sort Toolbar --}}
        <form action="{{ route('public.kajianilmiah.index') }}" method="GET"
              class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-stretch md:items-center gap-3 mb-10">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="{{ __('scientific.search_placeholder') ?: 'Cari judul kajian, topik, atau penulis...' }}"
                       class="w-full bg-slate-50 border border-slate-200/70 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-[#144D29] focus:outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>

            <select name="sort" class="bg-slate-50 border border-slate-200/70 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-[#144D29] focus:outline-none">
                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Terlama</option>
                <option value="alphabetical" {{ request('sort') == 'alphabetical' ? 'selected' : '' }}>Judul (A–Z)</option>
            </select>

            <button type="submit" class="bg-[#144D29] hover:bg-[#0D381E] text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                Cari Kajian
            </button>

            @if(request('search') || request('sort'))
                <a href="{{ route('public.kajianilmiah.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-500 hover:text-rose-600 text-center">
                    Reset
                </a>
            @endif
        </form>

        <p class="text-xs font-medium text-slate-500 mb-6">
            Menampilkan <strong class="text-[#0D381E]">{{ $articles->total() }}</strong> naskah kajian ilmiah
        </p>

        {{-- Articles Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($articles as $art)
            @php
                $curLang = app()->getLocale();
                $artTitle = is_array($art->title) ? ($art->title[$curLang] ?? $art->title['id'] ?? 'Kajian Ilmiah') : $art->title;
                $artAbstract = is_array($art->abstract ?? null) ? ($art->abstract[$curLang] ?? $art->abstract['id'] ?? '') : ($art->abstract ?? '');
                $authorSuffix = $curLang === 'en' ? ', et al.' : ', dkk.';
                $authorName = $art->authors->count() > 0
                    ? $art->authors->first()->name . ($art->authors->count() > 1 ? $authorSuffix : '')
                    : ($art->hub_author_name
                        ? $art->hub_author_name . (!empty($art->co_authors) ? $authorSuffix : '')
                        : 'Tim Riset YOTA');
                $artBanner = asset('image/og-share.jpg');
                if (!empty($art->cover_image)) {
                    $rawCover = ltrim((string) $art->cover_image, '/');
                    $artBanner = \Illuminate\Support\Str::startsWith($rawCover, 'http')
                        ? $rawCover
                        : (\Illuminate\Support\Str::startsWith($rawCover, ['image/', 'pilar/']) ? asset($rawCover) : asset('storage/' . $rawCover));
                }
            @endphp
            <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col justify-between">
                <div>
                    <a href="{{ route('public.kajianilmiah.show', $art->slug) }}" class="block aspect-[16/9] overflow-hidden bg-[#052c24]">
                        <img src="{{ $artBanner }}" alt="{{ $artTitle }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </a>
                    <div class="p-7 pb-0">
                    <div class="flex items-center justify-between gap-2 mb-4">
                        <div class="flex items-center gap-1.5">
                            <span class="px-2.5 py-1 rounded-md bg-[#F2F5F0] text-[#144D29] text-[11px] font-semibold">
                                Kajian Ilmiah
                            </span>
                            <a href="{{ route('public.kajianilmiah.show', $art->slug) }}?download=ieee"
                               title="Unduh PDF Standar IEEE"
                               class="inline-flex items-center gap-1 px-2 py-1 rounded-md bg-rose-50 border border-rose-200 text-rose-700 text-[10px] font-extrabold hover:bg-rose-100 transition">
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>PDF</span>
                            </a>
                        </div>
                        <span class="text-xs text-slate-500">
                            {{ optional($art->published_at)->translatedFormat('d M Y') ?? '-' }}
                        </span>
                    </div>

                    <h2 class="text-lg font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors mb-3 line-clamp-3">
                        <a href="{{ route('public.kajianilmiah.show', $art->slug) }}">{{ $artTitle }}</a>
                    </h2>

                    @if($artAbstract)
                    <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mb-5">
                        {{ \Illuminate\Support\Str::limit(strip_tags($artAbstract), 130) }}
                    </p>
                    @endif
                    </div>
                </div>

                <div class="px-7 pb-7 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <div class="w-8 h-8 rounded-full bg-[#F2F5F0] text-[#144D29] flex items-center justify-center text-xs font-bold shrink-0">
                            {{ strtoupper(substr($authorName, 0, 1)) }}
                        </div>
                        <span class="text-xs font-medium text-slate-600 truncate">{{ $authorName }}</span>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('public.kajianilmiah.show', $art->slug) }}?download=ieee"
                           title="Unduh PDF Standar IEEE"
                           class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#052c24] text-[#BEF264] text-[11px] font-bold hover:bg-emerald-900 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            <span>PDF</span>
                        </a>
                        <a href="{{ route('public.kajianilmiah.show', $art->slug) }}"
                           class="text-xs font-semibold text-[#144D29] hover:text-[#0D381E]">
                            Baca →
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full bg-white/95 rounded-2xl border border-slate-200/80 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Belum ada kajian" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Belum ada kajian ilmiah ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1">Silakan ubah kata kunci pencarian Anda.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $articles->links() }}
        </div>
    </div>
</section>
@endsection
