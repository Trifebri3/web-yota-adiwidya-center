@php
    use App\Models\Post;
    use App\Models\ScientificArticle;
    use Illuminate\Support\Str;

    $lang = app()->getLocale();

    $featured = \App\Models\Publication::where('is_verified', true)
        ->latest('published_at')
        ->first();

    $news = \App\Models\Publication::where('is_verified', true)
        ->latest('published_at')
        ->skip(1)
        ->take(3)
        ->get();

    $opinion = Post::latest()->first();
    $scientific = ScientificArticle::where('is_verified', true)->latest('published_at')->first();

    $resolveImg = function (?string $path) {
        if (!$path) return asset('noimage.svg');
        $raw = ltrim($path, '/');
        if (str_starts_with($raw, 'http')) return $raw;
        return \Illuminate\Support\Facades\Storage::disk('public')->exists($raw)
            ? asset('storage/' . $raw)
            : asset('noimage.svg');
    };
@endphp

{{-- ========================================================================= --}}
{{-- PUBLIKASI, KABAR & KAJIAN ILMIAH (EDITORIAL MAGAZINE LAYOUT ALA CERAH)    --}}
{{-- ========================================================================= --}}
<section class="py-10 md:py-20 lg:py-24 bg-white/75 backdrop-blur-sm border-y border-slate-200/60 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-2 md:gap-4 mb-6 md:mb-12">
            <div>
                <p class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-[#144D29] mb-1.5">
                    Publikasi &amp; Pengetahuan
                </p>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Kabar terbaru, opini, dan kajian ilmiah
                </h2>
            </div>

            <a href="{{ route('public.publications.index') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors group">
                <span>Semua publikasi</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Editorial Grid: Left Featured + Right Clean Stack --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-start">

            {{-- Featured Publication (Compact Horizontal di HP, Featured Card di Desktop) --}}
            @if($featured)
            @php
                $featuredImage = $resolveImg($featured->banner ?? null);
                $featuredTitle = is_array($featured->title ?? null) ? ($featured->title[$lang] ?? array_values($featured->title)[0] ?? '') : ($featured->title ?? '');
                $featuredContent = is_array($featured->content ?? null) ? ($featured->content[$lang] ?? array_values($featured->content)[0] ?? '') : ($featured->content ?? '');
            @endphp
            <article class="lg:col-span-5 group bg-[#F6F8F5] rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-md transition-all duration-300 flex flex-row lg:flex-col">
                <a href="{{ route('public.publications.show', $featured->slug) }}" class="block w-28 sm:w-36 lg:w-full shrink-0 lg:aspect-[16/10] overflow-hidden bg-slate-200">
                    <img src="{{ $featuredImage }}"
                         alt="{{ $featuredTitle }}"
                         loading="lazy"
                         onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','bg-[#F2F5F0]','p-3');"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                </a>
                <div class="p-3.5 sm:p-5 lg:p-7 flex-1 min-w-0">
                    <div class="flex items-center gap-2 text-[10px] sm:text-xs font-semibold text-[#144D29] mb-1.5 lg:mb-3">
                        <span class="uppercase tracking-wider">{{ $featured->type ?? 'Publikasi' }}</span>
                        @if($featured->published_at)
                        <span class="text-slate-300">•</span>
                        <span class="text-slate-500 font-normal">{{ \Carbon\Carbon::parse($featured->published_at)->translatedFormat('d M Y') }}</span>
                        @endif
                    </div>
                    <h3 class="text-sm sm:text-lg lg:text-2xl font-bold text-[#0D381E] leading-snug mb-1.5 lg:mb-3 group-hover:text-[#144D29] transition-colors line-clamp-2 lg:line-clamp-3">
                        <a href="{{ route('public.publications.show', $featured->slug) }}">{{ $featuredTitle }}</a>
                    </h3>
                    <p class="hidden sm:block text-xs lg:text-sm text-slate-600 leading-relaxed line-clamp-2 lg:line-clamp-3 mb-3 lg:mb-5">
                        {{ Str::limit(strip_tags($featuredContent), 150) }}
                    </p>
                    <a href="{{ route('public.publications.show', $featured->slug) }}"
                       class="inline-flex items-center gap-1 text-xs lg:text-sm font-semibold text-[#144D29] hover:text-[#0D381E]">
                        <span>Baca selengkapnya</span>
                        <svg class="w-3.5 h-3.5 lg:w-4 lg:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </article>
            @endif

            {{-- Right Editorial List (7 cols) --}}
            <div class="lg:col-span-7 divide-y divide-slate-200/80 border-y border-slate-200/80">
                @foreach($news as $item)
                @php
                    $newsImage = $resolveImg($item->banner ?? null);
                    $newsTitle = is_array($item->title ?? null) ? ($item->title[$lang] ?? reset($item->title)) : ($item->title ?? '');
                    $newsContent = is_array($item->content ?? null) ? ($item->content[$lang] ?? reset($item->content)) : ($item->content ?? '');
                @endphp
                <a href="{{ route('public.publications.show', $item->slug) }}"
                   class="group py-5 flex items-start gap-5 hover:bg-[#F6F8F5]/70 px-3 -mx-3 rounded-xl transition-colors">
                    <div class="w-28 h-20 sm:w-36 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-slate-100">
                        <img src="{{ $newsImage }}"
                             alt="{{ $newsTitle }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','bg-[#F2F5F0]','p-3');"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 text-[11px] font-semibold text-[#144D29] uppercase tracking-wider mb-1.5">
                            <span>{{ $item->type ?? 'Berita' }}</span>
                            @if($item->published_at)
                            <span class="text-slate-300">•</span>
                            <span class="text-slate-500 font-normal normal-case">{{ \Carbon\Carbon::parse($item->published_at)->translatedFormat('d M Y') }}</span>
                            @endif
                        </div>
                        <h4 class="text-base font-bold text-[#0D381E] leading-snug line-clamp-2 group-hover:text-[#144D29] transition-colors">
                            {{ $newsTitle }}
                        </h4>
                        <p class="mt-1.5 text-xs text-slate-600 line-clamp-2 hidden sm:block">
                            {{ Str::limit(strip_tags($newsContent), 100) }}
                        </p>
                    </div>
                </a>
                @endforeach

                @if($scientific)
                @php
                    $scientificImage = $resolveImg($scientific->cover_image ?? null);
                    $sciTitle = is_array($scientific->title ?? null) ? ($scientific->title[$lang] ?? $scientific->title['id'] ?? '-') : ($scientific->title ?? '-');
                    $sciAbstract = is_array($scientific->abstract ?? null) ? ($scientific->abstract[$lang] ?? $scientific->abstract['id'] ?? '') : ($scientific->abstract ?? '');
                @endphp
                <a href="{{ route('public.kajianilmiah.show', $scientific->slug) }}"
                   class="group py-5 flex items-start gap-5 hover:bg-[#F6F8F5]/70 px-3 -mx-3 rounded-xl transition-colors">
                    <div class="w-28 h-20 sm:w-36 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-slate-100">
                        <img src="{{ $scientificImage }}"
                             alt="{{ $sciTitle }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','bg-[#F2F5F0]','p-3');"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1.5">
                            <span class="text-[11px] font-semibold text-emerald-700 uppercase tracking-wider">
                                Kajian Ilmiah
                            </span>
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded bg-rose-50 border border-rose-200 text-rose-700 text-[9px] font-extrabold uppercase">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                PDF IEEE
                            </span>
                        </div>
                        <h4 class="text-base font-bold text-[#0D381E] leading-snug line-clamp-2 group-hover:text-[#144D29] transition-colors">
                            {{ $sciTitle }}
                        </h4>
                        <p class="mt-1.5 text-xs text-slate-600 line-clamp-2 hidden sm:block">
                            {{ Str::limit(strip_tags($sciAbstract), 100) }}
                        </p>
                    </div>
                </a>
                @endif

                @if($opinion)
                @php
                    $opinionImage = $resolveImg($opinion->cover_image ?? null);
                @endphp
                <a href="https://siyota.or.id/cerita"
                   class="group py-5 flex items-start gap-5 hover:bg-[#F6F8F5]/70 px-3 -mx-3 rounded-xl transition-colors">
                    <div class="w-28 h-20 sm:w-36 sm:h-24 shrink-0 rounded-xl overflow-hidden bg-slate-100">
                        <img src="{{ $opinionImage }}"
                             alt="{{ $opinion->title }}"
                             loading="lazy"
                             onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','bg-[#F2F5F0]','p-3');"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-[11px] font-semibold text-[#144D29] uppercase tracking-wider mb-1.5">
                            {{ $opinion->type ?? 'Opini & Cerita' }}
                        </div>
                        <h4 class="text-base font-bold text-[#0D381E] leading-snug line-clamp-2 group-hover:text-[#144D29] transition-colors">
                            {{ $opinion->title }}
                        </h4>
                        <p class="mt-1.5 text-xs text-slate-600 line-clamp-2 hidden sm:block">
                            {{ Str::limit($opinion->excerpt, 100) }}
                        </p>
                    </div>
                </a>
                @endif
            </div>

        </div>

    </div>
</section>
