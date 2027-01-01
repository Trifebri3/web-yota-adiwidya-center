<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80 transition-all font-['Plus_Jakarta_Sans']" role="banner">
    <div class="max-w-7xl mx-auto px-4 lg:px-6">
        <div class="flex justify-between items-center h-20 gap-3">

            {{-- 1. LOGO & BRANDING --}}
            <div class="flex-shrink-0 flex items-center gap-3">
                <a href="/" class="flex items-center gap-3 group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#144D29] rounded-lg" aria-label="Beranda Yayasan Yota Wujudkan Asa">
                    <img src="{{ asset('image/logo.png') }}" alt="Logo Yayasan Yota Wujudkan Asa" class="h-9 xl:h-10 w-auto transition-opacity group-hover:opacity-90" width="150" height="40" />
                </a>
            </div>

            {{-- 2. DESKTOP NAVIGATION MENU (Editorial CERAH-inspired, clean sentence-case) --}}
            <nav class="flex items-center gap-0.5 xl:gap-1.5 text-[13px] xl:text-[14px] font-medium text-slate-700 whitespace-nowrap" role="navigation" aria-label="Navigasi Utama">

                {{-- Beranda --}}
                <a href="/" class="whitespace-nowrap px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] {{ request()->is('/') ? 'text-[#144D29] font-semibold' : '' }}">
                    {{ __('header.home') ?? 'Beranda' }}
                </a>

                {{-- DROPDOWN: WHAT WE DO / PROGRAM AREAS --}}
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <button type="button"
                            class="whitespace-nowrap flex items-center gap-1 px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] focus:outline-none {{ request()->is('programs*') || request()->is('impact*') ? 'text-[#144D29] font-semibold' : '' }}"
                            :aria-expanded="open"
                            aria-haspopup="true">
                        <span>Program Areas</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-[#144D29]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms class="absolute left-0 w-72 pt-2 z-50" style="display: none;">
                        <div class="bg-white shadow-xl rounded-2xl p-2.5 border border-slate-200/80">
                            <a href="{{ route('public.impact-areas.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">6 Program Areas</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Enam bidang utama pelaksanaan misi YOTA</span>
                            </a>
                            <a href="{{ route('public.programs.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">Our Initiatives</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Program &amp; proyek lapangan berjalan</span>
                            </a>
                            <a href="{{ route('public.transparansi.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">Transparansi &amp; Dampak</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Progres proyek &amp; peta lokasi aksi</span>
                            </a>
                            <div class="my-1.5 border-t border-slate-100"></div>
                            <a href="https://hub.siyota.or.id" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-sm font-medium text-[#144D29] hover:bg-[#F2F5F0] transition-colors">
                                <span class="inline-flex items-center gap-2"><img src="{{ asset('image/yota-hub-icon.png') }}" alt="YOTA Hub" class="w-4 h-4 object-contain shrink-0" />YOTA Hub (Ruang Aksi &amp; Relawan)</span>
                                <span class="text-xs">↗</span>
                            </a>
                            <a href="https://edu.siyota.or.id" target="_blank" class="flex items-center justify-between px-3.5 py-2 rounded-xl text-sm font-medium text-[#144D29] hover:bg-[#F2F5F0] transition-colors">
                                <span class="inline-flex items-center gap-2"><img src="{{ asset('image/yota-edu-icon.png') }}" alt="YOTA Edu" class="w-4 h-4 object-contain shrink-0" />YOTA EDU (Learning Platform)</span>
                                <span class="text-xs">↗</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- DROPDOWN: PRODUCTS & SOLUTIONS --}}
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <button type="button"
                            class="whitespace-nowrap flex items-center gap-1 px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] focus:outline-none {{ request()->is('innovation*') || request()->is('digiservice*') || request()->is('ruma*') || request()->is('biotag*') ? 'text-[#144D29] font-semibold bg-[#F2F5F0]' : '' }}"
                            :aria-expanded="open"
                            aria-haspopup="true">
                        <span>Products &amp; Solutions</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-[#144D29]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms class="absolute left-0 w-80 pt-2 z-50" style="display: none;">
                        <div class="bg-white shadow-xl rounded-2xl p-2.5 border border-slate-200/80">
                            <a href="{{ route('public.products.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">Katalog Produk &amp; Inovasi</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Teknologi tepat guna &amp; perangkat YOTA</span>
                            </a>
                            <div class="my-1.5 border-t border-slate-100"></div>
                            <p class="px-3.5 py-1 text-[10px] font-extrabold uppercase tracking-wider text-slate-400">The Community Space</p>
                            <a href="{{ route('public.digiservice') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <img src="{{ asset('image/logo-digiservice.png') }}" alt="DigiService" class="w-6 h-6 object-contain shrink-0" />
                                <div>
                                    <span class="block text-sm font-semibold text-[#0D381E]">DigiService</span>
                                    <span class="block text-[11px] text-slate-500">Website CMS &amp; Transformasi Digital</span>
                                </div>
                            </a>
                            <a href="{{ route('public.ruma') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <img src="{{ asset('image/logo-ruma.png') }}" alt="RUMA" class="w-6 h-6 object-contain shrink-0" />
                                <div>
                                    <span class="block text-sm font-semibold text-[#0D381E]">RUMA (Ruang Usaha Masyarakat)</span>
                                    <span class="block text-[11px] text-slate-500">Pendampingan Hutan, Kebun &amp; Tani</span>
                                </div>
                            </a>
                            <a href="{{ route('public.biotag') }}" class="flex items-center gap-3 px-3.5 py-2 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <img src="{{ asset('image/logo-biotag.png') }}" alt="BioTag" class="w-6 h-6 object-contain shrink-0" />
                                <div>
                                    <span class="block text-sm font-semibold text-[#0D381E]">BioTag by YOTA</span>
                                    <span class="block text-[11px] text-slate-500">Geo-Tagging Titik Pohon &amp; Konservasi</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- YOTA HUB --}}
                <a href="{{ route('public.hub.index') }}" class="whitespace-nowrap inline-flex items-center gap-1.5 px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] {{ request()->is('hub*') ? 'text-[#144D29] font-semibold bg-[#F2F5F0]' : '' }}">
                    <img src="{{ asset('image/yota-hub-icon.png') }}" alt="YOTA Hub" class="w-4 h-4 object-contain shrink-0" />
                    <span>YOTA Hub</span>
                </a>

                {{-- DROPDOWN: PUBLIKASI & RISET --}}
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <button type="button"
                            class="whitespace-nowrap flex items-center gap-1 px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] focus:outline-none {{ request()->is('publications*') || request()->is('kajian-ilmiah*') || request()->is('doc-center*') ? 'text-[#144D29] font-semibold' : '' }}"
                            :aria-expanded="open"
                            aria-haspopup="true">
                        <span>{{ __('header.publication') ?? 'Publikasi' }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-[#144D29]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms class="absolute left-0 w-72 pt-2 z-50" style="display: none;">
                        <div class="bg-white shadow-xl rounded-2xl p-2.5 border border-slate-200/80">
                            <a href="{{ route('public.publications.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">{{ __('header.pub_sub.berita') ?? 'Berita & Kabar' }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Rilis terbaru & cerita lapangan</span>
                            </a>
                            <a href="{{ route('public.kajianilmiah.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">{{ __('header.pub_sub.blog') ?? 'Kajian & Riset' }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Artikel ilmiah & analisis kebijakan</span>
                            </a>
                            <a href="{{ route('public.docs.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">{{ __('header.pub_sub.buku') ?? 'Buku & Monograf' }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Pustaka & dokumen terbuka</span>
                            </a>
                            <a href="{{ route('public.products.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">{{ __('header.pub_sub.produk') ?? 'Inovasi Sosial' }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Teknologi tepat guna YOTA</span>
                            </a>
                            <a href="{{ route('public.gallery.index') }}" class="block px-3.5 py-2.5 rounded-xl hover:bg-[#F2F5F0] transition-colors">
                                <span class="block text-sm font-semibold text-slate-900">{{ __('header.pub_sub.gallery') ?? 'Galeri Dokumentasi' }}</span>
                                <span class="block text-xs text-slate-500 mt-0.5">Arsip foto kegiatan lapangan</span>
                            </a>
                        </div>
                    </div>
                </div>

                {{-- DROPDOWN: TENTANG KAMI --}}
                <div class="relative group" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @keydown.escape="open = false">
                    <button type="button"
                            class="whitespace-nowrap flex items-center gap-1 px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] focus:outline-none {{ request()->is('tentang-kami*') || request()->is('our-team*') ? 'text-[#144D29] font-semibold' : '' }}"
                            :aria-expanded="open"
                            aria-haspopup="true">
                        <span>{{ __('header.about') ?? 'Tentang Kami' }}</span>
                        <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-[#144D29]' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition.opacity.duration.150ms class="absolute left-0 w-64 pt-2 z-50" style="display: none;">
                        <div class="bg-white shadow-xl rounded-2xl p-2.5 border border-slate-200/80">
                            <a href="{{ route('public.tentangkami.profil') }}" class="block px-3.5 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-[#F2F5F0] hover:text-[#144D29] transition-colors">
                                {{ __('header.about_sub.profile') ?? 'Profil Organisasi' }}
                            </a>
                            <a href="{{ route('public.tentangkami.visi') }}" class="block px-3.5 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-[#F2F5F0] hover:text-[#144D29] transition-colors">
                                {{ __('header.about_sub.vision') ?? 'Visi & Misi' }}
                            </a>
                            <a href="{{ route('public.team') }}" class="block px-3.5 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-[#F2F5F0] hover:text-[#144D29] transition-colors">
                                {{ __('header.program_sub.team') ?? 'Struktur Tim & Dewan' }}
                            </a>
                            <a href="{{ route('public.tentangkami.legalitas') }}" class="block px-3.5 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-[#F2F5F0] hover:text-[#144D29] transition-colors">
                                {{ __('header.about_sub.legality') ?? 'Legalitas & Tata Kelola' }}
                            </a>
                            <a href="{{ route('public.tentangkami.sejarah') }}" class="block px-3.5 py-2 rounded-xl text-sm font-medium text-slate-700 hover:bg-[#F2F5F0] hover:text-[#144D29] transition-colors">
                                {{ __('header.about_sub.history') ?? 'Sejarah & Jejak Langkah' }}
                            </a>
                        </div>
                    </div>
                </div>

                {{-- KONTAK --}}
                <a href="{{ route('public.tentangkami.kontak') }}" class="whitespace-nowrap px-2.5 xl:px-3 py-2 rounded-lg transition-colors hover:text-[#144D29] hover:bg-[#F2F5F0] {{ request()->is('tentang-kami/kontak') ? 'text-[#144D29] font-semibold' : '' }}">
                    {{ __('header.contact') ?? 'Kontak' }}
                </a>

            </nav>

            {{-- 3. LANGUAGE SWITCHER & PRIMARY CTA --}}
            <div class="flex items-center gap-2.5 xl:gap-3 shrink-0">
                <div class="flex items-center gap-0.5 text-xs font-semibold border border-slate-200 rounded-full p-0.5 bg-slate-50 select-none shrink-0">
                    <a href="{{ route('lang.switch', 'id') }}"
                       class="px-2 py-1 rounded-full transition-colors {{ app()->getLocale() == 'id' ? 'bg-[#144D29] text-white' : 'text-slate-500 hover:text-slate-900' }}"
                       aria-label="Ganti Bahasa ke Indonesia">ID</a>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="px-2 py-1 rounded-full transition-colors {{ app()->getLocale() == 'en' ? 'bg-[#144D29] text-white' : 'text-slate-500 hover:text-slate-900' }}"
                       aria-label="Switch Language to English">EN</a>
                </div>

                <a href="{{ route('public.campaign.index') }}"
                   class="whitespace-nowrap inline-flex items-center gap-2 bg-[#144D29] text-white hover:bg-[#0D381E] px-4 py-2 rounded-full font-semibold text-xs xl:text-sm transition-all shadow-sm shrink-0">
                    <span>{{ __('header.donate') ?? 'Dukung Aksi' }}</span>
                    <svg class="w-4 h-4 text-[#BEF264] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

        </div>
    </div>
</header>
