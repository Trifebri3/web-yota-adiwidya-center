<header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-slate-200/80 xl:hidden font-['Plus_Jakarta_Sans']" role="banner">
    <div class="px-5 h-20 flex justify-between items-center">
        <a href="/" class="focus:outline-none focus-visible:ring-2 focus-visible:ring-[#144D29] rounded-lg" aria-label="Beranda Yayasan Yota Wujudkan Asa">
            <img src="{{ asset('image/logo.png') }}" alt="Logo Yayasan Yota Wujudkan Asa" class="h-9 w-auto" width="130" height="36" />
        </a>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('public.campaign.index') }}"
               class="bg-[#144D29] text-white px-4 py-2 rounded-full font-semibold text-xs shadow-sm">
                Dukung Aksi
            </a>
            <button type="button"
                    @click="mobileMenuOpen = true"
                    class="p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center text-[#0D381E] bg-[#F2F5F0] rounded-xl transition-all active:scale-95"
                    aria-label="Buka Menu Navigasi"
                    :aria-expanded="mobileMenuOpen">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
</header>

{{-- MOBILE FULLSCREEN DRAWER --}}
<div x-show="mobileMenuOpen"
     x-transition:enter="transition ease-out duration-250"
     x-transition:enter-start="opacity-0 translate-x-full"
     x-transition:enter-end="opacity-100 translate-x-0"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 translate-x-0"
     x-transition:leave-end="opacity-0 translate-x-full"
     class="fixed inset-0 z-[9999] bg-white overflow-y-auto font-['Plus_Jakarta_Sans']"
     role="dialog"
     aria-modal="true"
     aria-label="Menu Navigasi Mobile"
     style="display: none;">

    <div class="px-6 py-5 flex justify-between items-center border-b border-slate-100 sticky top-0 bg-white/95 backdrop-blur z-10">
        <img src="{{ asset('image/logo.png') }}" alt="Logo" class="h-8 w-auto" />
        <button type="button"
                @click="mobileMenuOpen = false"
                class="p-2.5 min-w-[44px] min-h-[44px] flex items-center justify-center text-slate-600 bg-slate-100 rounded-full hover:bg-slate-200 transition-colors"
                aria-label="Tutup Menu Navigasi">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <div class="px-6 py-6 space-y-2 pb-28 text-slate-800">
        <nav class="divide-y divide-slate-100" role="navigation">
            <a href="/" class="block text-lg font-semibold text-[#0D381E] py-3.5">Beranda</a>

            <div x-data="{ open: false }" class="py-1">
                <button type="button" @click="open = !open" class="flex justify-between items-center w-full py-3 text-lg font-semibold text-slate-900">
                    <span>Program Areas</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform text-[#144D29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="open" x-collapse class="pl-3 pb-3 space-y-2 text-sm text-slate-600">
                    <a href="{{ route('public.impact-areas.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">6 Program Areas</a>
                    <a href="{{ route('public.programs.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Our Initiatives</a>
                    <a href="{{ route('public.transparansi.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Transparansi &amp; Dampak</a>
                    <a href="https://hub.siyota.or.id" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2 py-1.5 font-medium text-[#144D29]">
                        <img src="{{ asset('image/yota-hub-icon.png') }}" alt="YOTA Hub" class="w-4 h-4 object-contain shrink-0" />
                        <span>YOTA Hub (Relawan &amp; Aksi) ↗</span>
                    </a>
                    <a href="https://edu.siyota.or.id" target="_blank" class="flex items-center gap-2 py-1.5 font-medium text-[#144D29]">
                        <img src="{{ asset('image/yota-edu-icon.png') }}" alt="YOTA Edu" class="w-4 h-4 object-contain shrink-0" />
                        <span>YOTA EDU (Belajar) ↗</span>
                    </a>
                </div>
            </div>

            <div x-data="{ open: false }" class="py-1">
                <button type="button" @click="open = !open" class="flex justify-between items-center w-full py-3 text-lg font-semibold text-slate-900">
                    <span>Products &amp; Solutions</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform text-[#144D29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="open" x-collapse class="pl-3 pb-3 space-y-2 text-sm text-slate-600">
                    <a href="{{ route('public.products.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Katalog Produk &amp; Inovasi</a>
                    <a href="{{ route('public.digiservice') }}" class="flex items-center gap-2 py-1.5 font-medium text-[#144D29]">
                        <img src="{{ asset('image/logo-digiservice.png') }}" alt="DigiService" class="w-4 h-4 object-contain shrink-0" />
                        <span>DigiService</span>
                    </a>
                    <a href="{{ route('public.ruma') }}" class="flex items-center gap-2 py-1.5 font-medium text-[#144D29]">
                        <img src="{{ asset('image/logo-ruma.png') }}" alt="RUMA" class="w-4 h-4 object-contain shrink-0" />
                        <span>RUMA (Ruang Usaha Masyarakat)</span>
                    </a>
                    <a href="{{ route('public.biotag') }}" class="flex items-center gap-2 py-1.5 font-medium text-[#144D29]">
                        <img src="{{ asset('image/logo-biotag.png') }}" alt="BioTag" class="w-4 h-4 object-contain shrink-0" />
                        <span>BioTag by YOTA</span>
                    </a>
                </div>
            </div>
            <a href="{{ route('public.hub.index') }}" class="flex items-center gap-2 text-lg font-semibold text-[#144D29] py-3.5">
                <img src="{{ asset('image/yota-hub-icon.png') }}" alt="YOTA Hub" class="w-5 h-5 object-contain shrink-0" />
                <span>YOTA Hub</span>
            </a>

            <div x-data="{ open: false }" class="py-1">
                <button type="button" @click="open = !open" class="flex justify-between items-center w-full py-3 text-lg font-semibold text-slate-900">
                    <span>Publikasi</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform text-[#144D29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="open" x-collapse class="pl-3 pb-3 space-y-2 text-sm text-slate-600">
                    <a href="{{ route('public.publications.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Berita &amp; Kabar</a>
                    <a href="{{ route('public.kajianilmiah.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Kajian &amp; Riset</a>
                    <a href="{{ route('public.docs.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Buku &amp; Monograf</a>
                    <a href="{{ route('public.gallery.index') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Galeri Dokumentasi</a>
                </div>
            </div>

            <div x-data="{ open: false }" class="py-1">
                <button type="button" @click="open = !open" class="flex justify-between items-center w-full py-3 text-lg font-semibold text-slate-900">
                    <span>Tentang Kami</span>
                    <svg :class="open ? 'rotate-180' : ''" class="w-4 h-4 transition-transform text-[#144D29]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
                <div x-show="open" x-collapse class="pl-3 pb-3 space-y-2 text-sm text-slate-600">
                    <a href="{{ route('public.tentangkami.profil') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Profil Organisasi</a>
                    <a href="{{ route('public.tentangkami.visi') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Visi &amp; Misi</a>
                    <a href="{{ route('public.team') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Struktur Tim &amp; Dewan</a>
                    <a href="{{ route('public.tentangkami.legalitas') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Legalitas &amp; Tata Kelola</a>
                    <a href="{{ route('public.tentangkami.sejarah') }}" class="block py-1.5 font-medium hover:text-[#144D29]">Sejarah &amp; Jejak Langkah</a>
                </div>
            </div>

            <a href="{{ route('public.tentangkami.kontak') }}" class="block text-lg font-semibold text-slate-900 py-3.5">Kontak</a>
        </nav>

        <div class="pt-6 flex items-center gap-2">
            <a href="{{ route('lang.switch', 'id') }}" class="px-4 py-2 rounded-full text-xs font-semibold {{ app()->getLocale() == 'id' ? 'bg-[#144D29] text-white' : 'bg-slate-100 text-slate-600' }}">Bahasa Indonesia</a>
            <a href="{{ route('lang.switch', 'en') }}" class="px-4 py-2 rounded-full text-xs font-semibold {{ app()->getLocale() == 'en' ? 'bg-[#144D29] text-white' : 'bg-slate-100 text-slate-600' }}">English</a>
        </div>
    </div>
</div>
