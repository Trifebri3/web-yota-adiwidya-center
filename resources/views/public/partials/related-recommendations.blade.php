@php
    $locale = app()->getLocale();
    $excludePubId = $excludePubId ?? null;
    $excludeProdId = $excludeProdId ?? null;
    $excludeDocId = $excludeDocId ?? null;

    $relArticles = \App\Models\Publication::query()
        ->where('is_verified', true)
        ->when($excludePubId, fn ($q) => $q->where('id', '!=', $excludePubId))
        ->latest('published_at')
        ->limit(2)
        ->get();

    $relProducts = \App\Models\SocialProduct::query()
        ->where('is_active', true)
        ->when($excludeProdId, fn ($q) => $q->where('id', '!=', $excludeProdId))
        ->latest()
        ->limit(2)
        ->get();

    $relDocs = \App\Models\DocPublication::verified()
        ->when($excludeDocId, fn ($q) => $q->where('id', '!=', $excludeDocId))
        ->latest()
        ->limit(2)
        ->get();
@endphp

<section class="mt-14 pt-10 border-t border-slate-200/80 font-['Plus_Jakarta_Sans']">
    <div class="mb-6">
        <span class="text-[10px] font-black uppercase tracking-widest text-emerald-700">Ekosistem Pengetahuan YOTA</span>
        <h3 class="text-xl sm:text-2xl font-black text-[#052c24] tracking-tight mt-1">
            Rekomendasi Artikel, Produk &amp; Publikasi Relevan
        </h3>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        {{-- 1. Artikel & Warta Gerakan --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-black uppercase tracking-wider text-[#052c24]">Artikel &amp; Warta</span>
                <a href="{{ route('public.publications.index') }}" class="text-[11px] font-bold text-emerald-700 hover:underline">Semua →</a>
            </div>
            @forelse($relArticles as $art)
                @php
                    $t = is_array($art->title) ? ($art->title[$locale] ?? $art->title['id'] ?? 'Publikasi') : $art->title;
                @endphp
                <a href="{{ route('public.publications.show', $art->slug) }}" class="block group rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 hover:border-emerald-300 transition">
                    <span class="text-[10px] font-bold uppercase text-emerald-700">{{ $art->type ?? 'Warta' }}</span>
                    <p class="mt-1 text-xs sm:text-sm font-bold text-[#052c24] line-clamp-2 group-hover:text-emerald-700">{{ $t }}</p>
                    <p class="mt-1.5 text-[11px] text-slate-400">{{ optional($art->published_at)->translatedFormat('d M Y') }}</p>
                </a>
            @empty
                <p class="text-xs text-slate-400">Belum ada artikel tambahan.</p>
            @endforelse
        </div>

        {{-- 2. Produk & Solusi Inovasi --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-black uppercase tracking-wider text-[#052c24]">Products &amp; Solutions</span>
                <a href="{{ route('public.products.index') }}" class="text-[11px] font-bold text-emerald-700 hover:underline">Semua →</a>
            </div>
            @forelse($relProducts as $prod)
                <a href="{{ route('public.products.show', $prod->slug) }}" class="block group rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 hover:border-emerald-300 transition">
                    <span class="text-[10px] font-bold uppercase text-emerald-700">{{ $prod->category ?? 'Inovasi' }}</span>
                    <p class="mt-1 text-xs sm:text-sm font-bold text-[#052c24] line-clamp-2 group-hover:text-emerald-700">{{ $prod->translation('name') }}</p>
                    <p class="mt-1.5 text-[11px] text-slate-500 line-clamp-1">{{ strip_tags((string) $prod->translation('description')) }}</p>
                </a>
            @empty
                <p class="text-xs text-slate-400">Belum ada produk inovasi.</p>
            @endforelse
        </div>

        {{-- 3. Buku, Monograf & Dokumen --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <span class="text-xs font-black uppercase tracking-wider text-[#052c24]">Buku &amp; Publikasi</span>
                <a href="{{ route('public.docs.index') }}" class="text-[11px] font-bold text-emerald-700 hover:underline">Semua →</a>
            </div>
            @forelse($relDocs as $d)
                @php
                    $dt = is_array($d->title) ? ($d->title[$locale] ?? $d->title['id'] ?? 'Dokumen') : $d->title;
                    $dc = is_array($d->category_label) ? ($d->category_label[$locale] ?? $d->category_label['id'] ?? 'Publikasi') : ($d->category_label ?? 'Publikasi');
                @endphp
                <a href="{{ route('public.docs.show', $d->id) }}" class="block group rounded-xl border border-slate-100 bg-slate-50/70 p-3.5 hover:border-emerald-300 transition">
                    <span class="text-[10px] font-bold uppercase text-emerald-700">{{ $dc }}</span>
                    <p class="mt-1 text-xs sm:text-sm font-bold text-[#052c24] line-clamp-2 group-hover:text-emerald-700">{{ $dt }}</p>
                    <p class="mt-1.5 text-[11px] text-slate-400">{{ optional($d->published_at)->translatedFormat('d M Y') }}</p>
                </a>
            @empty
                <p class="text-xs text-slate-400">Belum ada publikasi buku/dokumen.</p>
            @endforelse
        </div>
    </div>
</section>
