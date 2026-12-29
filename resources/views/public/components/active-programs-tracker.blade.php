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
<section class="bg-transparent py-20 lg:py-24 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-12">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    Our Initiatives · Programs &amp; Projects
                </p>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                    Inisiatif dan proyek yang sedang kami jalankan
                </h2>
            </div>

            <a href="{{ route('public.programs.index') }}"
               class="inline-flex items-center gap-2 text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors group">
                <span>Lihat semua program</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        {{-- Editorial 3-Column Card Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
            @foreach($activeProgramsList as $prog)
            @php
                $title = is_array($prog->title ?? null) ? ($prog->title[$lang] ?? reset($prog->title)) : ($prog->title ?? 'Program YOTA');
                $phase = $prog->phase ?? 'Sedang Berjalan';
                $goalText = '';
                if (!empty($prog->goal)) {
                    $goalText = is_array($prog->goal) ? ($prog->goal[$lang] ?? reset($prog->goal)) : $prog->goal;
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

            <article class="group bg-white rounded-2xl overflow-hidden border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-lg transition-all duration-300 flex flex-col">
                {{-- Clean 16:10 Image (Tanpa teks bertumpuk di atas foto) --}}
                <a href="{{ $detailUrl }}" class="block relative aspect-[16/10] overflow-hidden bg-slate-100">
                    <img src="{{ $img }}"
                         alt="{{ $title }}"
                         loading="lazy"
                         decoding="async"
                         onerror="this.onerror=null;this.src='{{ asset('noimage.svg') }}';this.classList.remove('object-cover');this.classList.add('object-contain','bg-[#F2F5F0]','p-4');"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-semibold bg-white/95 text-[#0D381E] shadow-sm">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                        <span>{{ $phase }}</span>
                    </span>
                </a>

                {{-- Clean Body --}}
                <div class="p-6 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-[#0D381E] leading-snug group-hover:text-[#144D29] transition-colors line-clamp-2 mb-2.5">
                            <a href="{{ $detailUrl }}">{{ $title }}</a>
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mb-5">
                            {{ \Illuminate\Support\Str::limit(strip_tags($goalText ?: 'Program kolaborasi nyata YOTA Adiwidya Center untuk memperkuat dampak berkelanjutan di masyarakat.'), 125) }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="text-xs text-slate-500 font-medium">TOR, Panduan &amp; Pendaftaran</span>
                        <a href="{{ $detailUrl }}"
                           class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#144D29] hover:text-[#0D381E] group/link">
                            <span>Detail</span>
                            <svg class="w-4 h-4 group-hover/link:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>
            </article>
            @endforeach
        </div>

    </div>
</section>
