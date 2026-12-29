@extends('public.layouts.app')
@section('title', 'Galeri Dokumentasi Aksi — SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Visual Documentation',
    'title' => 'Galeri Dokumentasi Aksi & Dampak',
    'subtitle' => 'Arsip visual perjalanan kolaborasi, kegiatan lapangan, dan inovasi sosial Yayasan Yota Wujudkan Asa.',
    'breadcrumb' => 'Galeri Dokumentasi',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Category Filter Pills --}}
        <div class="flex flex-wrap items-center gap-2.5 mb-10 pb-6 border-b border-slate-200/70">
            <a href="{{ route('public.gallery.index') }}"
               class="px-5 py-2.5 rounded-full text-xs font-semibold transition-all border {{ !request('category') ? 'bg-[#144D29] text-white border-[#144D29] shadow-sm' : 'bg-white/90 text-slate-600 border-slate-200 hover:border-[#144D29]/40 hover:text-[#144D29]' }}">
                Semua Foto
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('public.gallery.index', ['category' => $cat]) }}"
                   class="px-5 py-2.5 rounded-full text-xs font-semibold transition-all border {{ request('category') == $cat ? 'bg-[#144D29] text-white border-[#144D29] shadow-sm' : 'bg-white/90 text-slate-600 border-slate-200 hover:border-[#144D29]/40 hover:text-[#144D29]' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        {{-- Gallery Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7" id="gallery-container">
            @forelse($galleries as $gallery)
            @php
                $gImg = $gallery->image ? asset('storage/' . $gallery->image) : asset('noimage.svg');
            @endphp
            <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 cursor-pointer flex flex-col"
                     onclick="openLightbox(@js($gImg), @js($gallery->title), @js($gallery->category))">
                <div class="relative aspect-[4/3] overflow-hidden bg-[#F2F5F0]">
                    <img src="{{ $gImg }}"
                         alt="{{ $gallery->title }}"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    @if($gallery->category)
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#0D381E] text-[11px] font-semibold shadow-sm">
                        {{ $gallery->category }}
                    </span>
                    @endif
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-base font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors line-clamp-2">
                            {{ $gallery->title }}
                        </h3>
                        @if($gallery->description)
                        <p class="text-xs text-slate-600 mt-2 line-clamp-2 leading-relaxed">
                            {{ $gallery->description }}
                        </p>
                        @endif
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full bg-white/95 rounded-2xl border border-slate-200/80 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Belum ada dokumentasi" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Belum ada dokumentasi pada kategori ini</h3>
                <p class="text-sm text-slate-500 mt-1">Silakan pilih kategori foto lainnya.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $galleries->links() }}
        </div>
    </div>
</section>

{{-- Clean Fullscreen Lightbox --}}
<div id="lightbox" class="fixed inset-0 bg-[#071E11]/95 backdrop-blur-md z-[9999] hidden flex items-center justify-center p-6 md:p-12" onclick="if (event.target === this) closeLightbox();">
    <button type="button" onclick="closeLightbox()" aria-label="Tutup pratinjau foto"
            class="absolute top-6 right-6 w-11 h-11 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition-colors">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    <div class="max-w-5xl w-full flex flex-col items-center">
        <img id="lightbox-img" src="" alt="" class="max-h-[75vh] w-auto rounded-2xl shadow-2xl border border-white/15 mb-5">
        <div class="text-center max-w-2xl">
            <span id="lightbox-cat" class="text-[#BEF264] text-xs font-semibold uppercase tracking-wider block mb-1"></span>
            <h2 id="lightbox-title" class="text-xl md:text-2xl font-bold text-white leading-snug"></h2>
        </div>
    </div>
</div>

<script>
    function openLightbox(src, title, cat) {
        document.getElementById('lightbox-img').src = src;
        document.getElementById('lightbox-img').alt = title || '';
        document.getElementById('lightbox-title').innerText = title || '';
        document.getElementById('lightbox-cat').innerText = cat || '';
        document.getElementById('lightbox').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeLightbox() {
        document.getElementById('lightbox').classList.add('hidden');
        document.body.style.overflow = '';
    }
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeLightbox();
    });
</script>
@endsection
