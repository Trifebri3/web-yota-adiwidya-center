{{-- ========================================================================= --}}
{{-- JALUR KOLABORASI STAKEHOLDER (SIMPLE, SEAMLESS & ELEGANT YOTA STYLE)      --}}
{{-- ========================================================================= --}}
<section class="py-10 md:py-20 lg:py-24 bg-transparent font-['Plus_Jakarta_Sans']" aria-labelledby="pathways-heading">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="max-w-2xl mb-6 md:mb-12">
            <p class="text-[11px] md:text-xs font-semibold uppercase tracking-[0.16em] text-[#144D29] mb-1.5">
                Kolaborasi &amp; Partisipasi
            </p>
            <h2 id="pathways-heading" class="text-xl sm:text-3xl md:text-4xl font-bold text-[#0D381E] tracking-tight leading-tight">
                Bergerak bersama membangun dampak nyata
            </h2>
            <p class="text-xs sm:text-sm md:text-base text-slate-600 mt-2 leading-relaxed">
                Pilih jalur kolaborasi yang sesuai dengan peran dan kapasitas Anda bersama ekosistem Yayasan Yota Wujudkan Asa.
            </p>
        </div>

        {{-- Mobile: 2 Kolom Ringkas | Desktop: 4 Kolom --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 md:gap-6">

            {{-- 1. Pemuda & Relawan --}}
            <div class="bg-white/90 backdrop-blur-sm rounded-xl md:rounded-2xl p-3.5 md:p-6 border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-8 h-8 md:w-11 md:h-11 rounded-lg md:rounded-xl bg-[#F2F5F0] text-[#144D29] flex items-center justify-center mb-2.5 md:mb-5">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                    </div>
                    <p class="text-[10px] md:text-xs font-semibold text-[#144D29] mb-0.5 md:mb-1">Pemuda &amp; Relawan</p>
                    <h3 class="text-xs sm:text-sm md:text-base font-bold text-[#0D381E] leading-snug mb-1 md:mb-2">
                        Aksi Kerelawanan &amp; Belajar
                    </h3>
                    <p class="text-[11px] md:text-sm text-slate-600 leading-snug md:leading-relaxed line-clamp-2 md:line-clamp-none mb-3 md:mb-6">
                        Ikuti program kepemimpinan, pelatihan mitigasi bencana, dan aksi lapangan melalui YOTA Hub &amp; EDU.
                    </p>
                </div>
                <a href="https://hub.siyota.or.id" target="_blank"
                   class="inline-flex items-center justify-between text-[11px] md:text-sm font-semibold text-[#144D29] group-hover:text-[#0D381E] pt-2.5 md:pt-4 border-t border-slate-100">
                    <span>YOTA Hub</span>
                    <span>↗</span>
                </a>
            </div>

            {{-- 2. Komunitas & Desa Binaan --}}
            <div class="bg-white/90 backdrop-blur-sm rounded-xl md:rounded-2xl p-3.5 md:p-6 border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-8 h-8 md:w-11 md:h-11 rounded-lg md:rounded-xl bg-[#F2F5F0] text-[#144D29] flex items-center justify-center mb-2.5 md:mb-5">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="text-[10px] md:text-xs font-semibold text-[#144D29] mb-0.5 md:mb-1">Komunitas &amp; Desa</p>
                    <h3 class="text-xs sm:text-sm md:text-base font-bold text-[#0D381E] leading-snug mb-1 md:mb-2">
                        Pendampingan &amp; Desa Binaan
                    </h3>
                    <p class="text-[11px] md:text-sm text-slate-600 leading-snug md:leading-relaxed line-clamp-2 md:line-clamp-none mb-3 md:mb-6">
                        Penguatan kapasitas kelompok tani, kesiapsiagaan sekolah, dan penerapan teknologi tepat guna di desa.
                    </p>
                </div>
                <a href="{{ route('public.tentangkami.kontak', ['kemitraan' => 'komunitas']) }}"
                   class="inline-flex items-center justify-between text-[11px] md:text-sm font-semibold text-[#144D29] group-hover:text-[#0D381E] pt-2.5 md:pt-4 border-t border-slate-100">
                    <span>Pendampingan</span>
                    <span>→</span>
                </a>
            </div>

            {{-- 3. Akademisi & Peneliti --}}
            <div class="bg-white/90 backdrop-blur-sm rounded-xl md:rounded-2xl p-3.5 md:p-6 border border-slate-200/80 hover:border-[#144D29]/40 hover:shadow-md transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-8 h-8 md:w-11 md:h-11 rounded-lg md:rounded-xl bg-[#F2F5F0] text-[#144D29] flex items-center justify-center mb-2.5 md:mb-5">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <p class="text-[10px] md:text-xs font-semibold text-[#144D29] mb-0.5 md:mb-1">Akademisi &amp; Peneliti</p>
                    <h3 class="text-xs sm:text-sm md:text-base font-bold text-[#0D381E] leading-snug mb-1 md:mb-2">
                        Riset Terapan &amp; Publikasi
                    </h3>
                    <p class="text-[11px] md:text-sm text-slate-600 leading-snug md:leading-relaxed line-clamp-2 md:line-clamp-none mb-3 md:mb-6">
                        Kolaborasi kajian ilmiah, publikasi monograf terbuka, dan pengembangan inovasi sosial berbasis data.
                    </p>
                </div>
                <a href="{{ route('public.kajianilmiah.index') }}"
                   class="inline-flex items-center justify-between text-[11px] md:text-sm font-semibold text-[#144D29] group-hover:text-[#0D381E] pt-2.5 md:pt-4 border-t border-slate-100">
                    <span>Kajian Ilmiah</span>
                    <span>→</span>
                </a>
            </div>

            {{-- 4. Mitra & Filantropi --}}
            <div class="bg-[#0D381E] text-white rounded-xl md:rounded-2xl p-3.5 md:p-6 border border-[#144D29] hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                <div>
                    <div class="w-8 h-8 md:w-11 md:h-11 rounded-lg md:rounded-xl bg-white/10 text-[#BEF264] flex items-center justify-center mb-2.5 md:mb-5">
                        <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <p class="text-[10px] md:text-xs font-semibold text-[#BEF264] mb-0.5 md:mb-1">Mitra &amp; Filantropi</p>
                    <h3 class="text-xs sm:text-sm md:text-base font-bold text-white leading-snug mb-1 md:mb-2">
                        Kemitraan CSR &amp; Aksi
                    </h3>
                    <p class="text-[11px] md:text-sm text-slate-200/90 leading-snug md:leading-relaxed line-clamp-2 md:line-clamp-none mb-3 md:mb-6">
                        Perluas jangkauan program berdampak dengan pelaporan transparan dan terverifikasi melalui YOTA OS.
                    </p>
                </div>
                <a href="{{ route('public.campaign.index') }}"
                   class="inline-flex items-center justify-between text-sm font-semibold text-[#BEF264] group-hover:text-white pt-4 border-t border-white/15">
                    <span>Dukung Program Kami</span>
                    <span>→</span>
                </a>
            </div>

        </div>
    </div>
</section>
