@extends('public.layouts.app')

@section('title', 'Products & Solutions — Teknologi & Layanan YOTA | SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Our Products & Solutions',
    'title' => 'Produk, Teknologi & Layanan Sosial',
    'subtitle' => 'Katalog platform digital, perangkat AIoT tepat guna, layanan digitalisasi komunitas, dan produk edukasi yang dikembangkan ekosistem YOTA.',
    'breadcrumb' => 'Products & Solutions',
])

{{-- 4 Kategori Solusi Utama --}}
@include('public.components.products-solutions')

{{-- Katalog Produk dari Database --}}
<section class="py-16 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Filter Bar --}}
        <form action="{{ route('public.products.index') }}" method="GET" class="bg-white/95 backdrop-blur-sm p-3.5 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col md:flex-row gap-3 mb-12">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk, perangkat, atau solusi..." class="flex-1 bg-slate-50 border border-slate-200/70 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-[#144D29] focus:outline-none">
            <select name="category" class="bg-slate-50 border border-slate-200/70 rounded-xl px-4 py-2.5 text-sm font-medium text-slate-700 focus:ring-2 focus:ring-[#144D29] focus:outline-none">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-[#144D29] hover:bg-[#0D381E] text-white px-6 py-2.5 rounded-xl text-sm font-semibold transition-colors">
                Filter
            </button>
        </form>

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @forelse($products as $product)
            @php
                $prodImg = $product->banner_image ? asset('storage/' . $product->banner_image) : asset('noimage.svg');
            @endphp
            <article class="group bg-white/95 backdrop-blur-sm rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 flex flex-col">
                <a href="{{ route('public.products.show', $product->slug) }}" class="block aspect-[16/10] overflow-hidden bg-[#F2F5F0]">
                    <img src="{{ $prodImg }}" alt="{{ $product->translation('name') }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </a>
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-2.5 py-1 rounded-md bg-[#F2F5F0] text-[#144D29] text-[11px] font-semibold mb-3">
                            {{ $product->category ?? 'Solusi YOTA' }}
                        </span>
                        <h3 class="text-lg font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors mb-3">
                            <a href="{{ route('public.products.show', $product->slug) }}">{{ $product->translation('name') }}</a>
                        </h3>
                    </div>
                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-500">Produk &amp; Inovasi YOTA</span>
                        <a href="{{ route('public.products.show', $product->slug) }}" class="text-sm font-semibold text-[#144D29] hover:text-[#0D381E]">
                            Lihat Detail →
                        </a>
                    </div>
                </div>
            </article>
            @empty
            <div class="col-span-full bg-white/90 rounded-2xl border border-slate-200 p-12 text-center">
                <img src="{{ asset('noimage.svg') }}" alt="Belum ada produk" class="w-32 h-32 mx-auto object-contain mb-4">
                <h3 class="text-lg font-bold text-[#0D381E]">Produk belum ditemukan</h3>
                <p class="text-sm text-slate-500 mt-1">Coba kata kunci atau kategori lain.</p>
            </div>
            @endforelse
        </div>

        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection
