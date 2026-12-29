@php
    $lang = app()->getLocale();
    $activeProgramsList = collect();

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('programs')) {
            $activeProgramsList = \App\Models\Program::active()->with('impactAreas')->latest('start_date')->take(3)->get();
        }
    } catch (\Throwable $e) {
        $activeProgramsList = collect();
    }

    if ($activeProgramsList->isEmpty()) {
        $activeProgramsList = collect([
            (object)[
                'id' => 1,
                'title' => 'CAP 2026: Collaborative Action Program',
                'slug' => 'cap-2026',
                'phase' => 'Open Recruitment',
                'goal' => 'Program inkubasi kolaborasi sosial bersama mahasiswa, komunitas, dan relawan profesional di Jawa Barat.',
                'url' => route('public.programs.index'),
                'image' => asset('image/foto1.jpg'),
            ],
            (object)[
                'id' => 2,
                'title' => 'YOTA Siaga Bencana Anak',
                'slug' => 'yota-bencana',
                'phase' => 'Tahap Persiapan',
                'goal' => 'Penguatan kapasitas kesiapsiagaan bencana dan edukasi mitigasi berbasis sekolah dan desa binaan.',
                'url' => route('public.programs.index'),
                'image' => asset('image/bg.jpg'),
            ],
            (object)[
                'id' => 3,
                'title' => 'Inovasi AgroSense: Smart Agriculture Desa Binaan',
                'slug' => 'smart-agriculture-agrosense',
                'phase' => 'Sedang Berjalan',
                'goal' => 'Pendampingan pertanian cerdas berbasis data dan sensor untuk mendukung kemandirian kelompok tani.',
                'url' => route('public.programs.index'),
                'image' => asset('image/e1.jpg'),
            ],
        ]);
    }
@endphp

{{-- ========================================================================= --}}
{{-- PROGRAM & AKSI AKTIF (EDITORIAL CARDS — BERSIH & TERBACA)                 --}}
{{-- ========================================================================= --}}
<section class="bg-transparent py-10 md:py-20 lg:py-24 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-2 md:gap-4 mb-6 md:mb-12">
            <div>
                <p class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-[#144D29] mb-1.5">
                    Our Initiatives · Programs &amp; Projects
                </p>
                <h2 class="text-xl sm:text-3xl md:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Inisiatif dan proyek yang sedang kami jalankan
                </h2>
            </div>

            <a href="{{ route('public.programs.index') }}"
               class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors group">
                <span>Lihat semua program</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Mobile: Horizontal Compact Cards (Foto Kiri, Info Kanan) | Tablet & Desktop: 3-Column Editorial Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3.5 md:gap-7">
            @foreach($activeProgramsList as $prog)
            @php
                $title = is_array($prog->title ?? null) ? ($prog->title[$lang] ?? array_values($prog->title)[0] ?? 'Program YOTA') : ($prog->title ?? 'Program YOTA');
                $phase = $prog->phase ?? 'Sedang Berjalan';
                $goalText = '';
                if (!empty($prog->goal)) {
                    $goalText = is_array($prog->goal) ? ($prog->goal[$lang] ?? array_values($prog->goal)[0] ?? '') : $prog->goal;
                }
                $detailUrl = isset($prog->slug) ? route('public.programs.show', $prog->slug) : ($prog->url ?? route('public.programs.index'));

                $img = asset('noimage.svg');
                if (!empty($prog->image)) {
                    $img = $prog->image;
                } elseif (!empty($prog->banner_image)) {
                    $raw = ltrim((string) $prog->banner_image, '/');
                    if (str_starts_with($raw, 'http')) {
                        $img = $raw;
                    } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($raw)) {
                        $img = asset('storage/' . $raw);
                    }
                }
            @endphp

            <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-lg transition-all duration-300 flex flex-row md:flex-col">
                {{-- Foto: Kiri (Mobile) | Atas 16:10 (Tablet & Desktop) --}}
                <a href="{{ $detailUrl }}" class="block relative w-28 sm:w-36 md:w-full shrink-0 md:aspect-[16/10] overflow-hidden bg-slate-100">
                    <img src="{{ $img }}"
                         alt="{{ $title }}"
                         loading="lazy"
                         decoding="async"
                         onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','bg-[#F2F5F0]','p-3');"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="hidden md:inline-flex absolute top-3.5 left-3.5 items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-[#0D381E] shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        <span>{{ $phase }}</span>
                    </span>
                </a>

                {{-- Konten Kanan (Mobile) | Bawah (Tablet & Desktop) --}}
                <div class="p-3 sm:p-4 md:p-6 flex-1 min-w-0 flex flex-col justify-between">
                    <div>
                        <span class="md:hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-[#144D29] mb-1.5">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                            <span>{{ $phase }}</span>
                        </span>
                        <h3 class="text-sm sm:text-base md:text-lg font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors line-clamp-2 mb-1 md:mb-2.5">
                            <a href="{{ $detailUrl }}">{{ $title }}</a>
                        </h3>
                        <p class="text-xs md:text-sm text-slate-600 leading-relaxed line-clamp-2 md:line-clamp-3 mb-2.5 md:mb-5">
                            {{ \Illuminate\Support\Str::limit(strip_tags($goalText ?: 'Program kolaborasi nyata YOTA Adiwidya Center untuk memperkuat dampak berkelanjutan di masyarakat.'), 125) }}
                        </p>
                    </div>

                    <div class="pt-2 md:pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="hidden md:inline text-xs text-slate-500 font-medium">TOR, Panduan &amp; Pendaftaran</span>
                        <a href="{{ $detailUrl }}"
                           class="inline-flex items-center gap-1 text-xs md:text-sm font-semibold text-[#144D29] hover:text-[#0D381E] group/link">
                            <span>Lihat detail</span>
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4 group-hover/link:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

    </div>
</section>
