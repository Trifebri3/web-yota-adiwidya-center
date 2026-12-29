@extends('public.layouts.app')

@section('title', 'Products & Solutions — Teknologi & Layanan YOTA | SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Our Products & Solutions',
    'title' => 'Produk, Teknologi & Layanan Sosial',
    'subtitle' => 'Solusi digital, perangkat AIoT tepat guna, layanan digitalisasi komunitas, dan produk edukasi yang dikembangkan ekosistem YOTA untuk mendukung berbagai bidang program.',
    'breadcrumb' => 'Products & Solutions',
])

{{-- 4 Kategori Solusi Utama (tanpa duplikasi judul) --}}
@include('public.components.products-solutions', ['hideHeader' => true])

{{-- Katalog Produk & Inovasi dari Database --}}
<section class="py-16 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    Katalog Inovasi Terpublikasi
                </p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight">
                    Eksplorasi produk &amp; prototipe YOTA
                </h2>
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <form action="{{ route('public.products.index') }}" method="GET"
              class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row gap-3 mb-10">
            <div class="relative flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk, perangkat IoT, atau solusi..."
                       class="w-full bg-slate-50 border border-slate-200/70 rounded-xl pl-10 pr-4 py-2.5 text-sm focus:ring-2 focus:ring-[#144D29] focus:outline-none">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            <select name="category" class="bg-slate-50 border border-slate-200/70 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-[#144D29] focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#144D29] hover:bg-[#0D381E] text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                Terapkan Filter
            </button>
        </form>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($products as $product)
            @php
                $prodImg = $product->banner_image ? asset('storage/' . $product->banner_image) : asset('noimage.svg');
                $prodDesc = $product->translation('description');
            @endphp
            <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col">
                <a href="{{ route('public.products.show', $product->slug) }}" class="block relative aspect-[16/10] overflow-hidden bg-[#F2F5F0]">
                    <img src="{{ $prodImg }}" alt="{{ $product->translation('name') }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#0D381E] text-[11px] font-semibold shadow-sm">
                        {{ $product->category ?? 'Solusi YOTA' }}
                    </span>
                </a>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors mb-2.5">
                            <a href="{{ route('public.products.show', $product->slug) }}">{{ $product->translation('name') }}</a>
                        </h3>
                        @if($prodDesc)
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mb-5">
                            {{ \Illuminate\Support\Str::limit(strip_tags($prodDesc), 120) }}
                        </p>
                        @endif
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-500 font-medium">{{ $product->published_by ?: 'YOTA Innovation' }}</span>
                        <a href="{{ route('public.products.show', $product->slug) }}" class="inline-flex items-center gap-1 text-sm font-semibold text-[#144D29] hover:text-[#0D381E]">
                            <span>Lihat Detail</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full bg-white/95 rounded-2xl border border-slate-200/80 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Produk belum ditemukan" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Produk belum ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1">Coba kata kunci atau kategori lain, atau hubungi tim kami untuk kebutuhan khusus.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>

        {{-- Partnership & Demo CTA Band --}}
        <div class="mt-16 bg-[#0D381E] text-white rounded-3xl p-8 sm:p-10 border border-[#144D29] flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#BEF264] mb-2">Kolaborasi &amp; Adopsi Solusi</p>
                <h3 class="text-2xl sm:text-3xl font-bold leading-snug">
                    Ingin menerapkan teknologi atau layanan digital YOTA di komunitas Anda?
                </h3>
                <p class="text-sm text-slate-200/90 mt-2">
                    Diskusikan kebutuhan desa binaan, institusi pendidikan, atau program CSR Anda bersama tim inovasi kami.
                </p>
            </div>
            <a href="{{ route('public.tentangkami.kontak', ['kemitraan' => 'riset']) }}"
               class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-[#BEF264] hover:bg-white text-[#0D381E] text-sm font-semibold transition-colors shrink-0">
                <span>Ajukan Konsultasi</span>
                <span>→</span>
            </a>
        </div>

    </div>
</section>
@endsection
