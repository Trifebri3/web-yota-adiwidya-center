<footer class="bg-[#0D381E] text-slate-300 pt-16 pb-12 font-['Plus_Jakarta_Sans'] border-t-4 border-[#BEF264] relative overflow-hidden" role="contentinfo">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 relative z-10">

        {{-- Baris Atas: Logo Putih Resmi YOTA, Deskripsi & Buletin --}}
        <div class="grid lg:grid-cols-12 gap-10 items-center mb-12 pb-12 border-b border-white/10">
            <div class="lg:col-span-5">
                <a href="/" class="inline-flex items-center gap-3.5 group">
                    <img src="{{ asset('image/logo.png') }}" alt="Yota Adiwidya Center" class="h-10 w-auto brightness-0 invert" width="145" height="40">
                    <div class="border-l border-white/20 pl-3.5">
                        <span class="block text-sm font-bold tracking-wide text-white">SIYOTA.OR.ID</span>
                        <span class="block text-[11px] text-[#BEF264] font-medium">Yayasan Yota Wujudkan Asa</span>
                    </div>
                </a>
                <p class="mt-5 text-slate-300/90 leading-relaxed text-sm font-normal max-w-md">
                    Building Resilience from the Ground Up — Yayasan sosial yang menggerakkan pengembangan pemuda, pemberdayaan masyarakat, konservasi lingkungan, inovasi terapan, ketahanan bencana, serta publikasi &amp; advokasi pengetahuan.
                </p>
            </div>

            <div class="lg:col-span-7">
                <div class="bg-white/5 p-6 md:p-7 rounded-2xl border border-white/10 flex flex-col md:flex-row items-center gap-5">
                    <div class="flex-shrink-0 text-left w-full md:w-auto">
                        <h3 class="text-base font-semibold text-white mb-1">Kabar Dampak &amp; Buletin</h3>
                        <p class="text-xs text-slate-300/80">Dapatkan rilis program, riset, dan peluang kolaborasi berkala.</p>
                    </div>
                    <form action="#" method="POST" class="flex w-full gap-2.5" onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan buletin kabar dampak SIYOTA!');">
                        @csrf
                        <input type="email"
                               name="subscriber_email"
                               required
                               autocomplete="email"
                               placeholder="Alamat email Anda..."
                               aria-label="Alamat email untuk berlangganan buletin"
                               class="flex-1 bg-black/25 border border-white/15 rounded-xl px-4 py-2.5 text-sm text-white placeholder-slate-400 focus:outline-none focus:border-[#BEF264] transition-all">
                        <button type="submit"
                                class="bg-[#BEF264] hover:bg-white text-[#0D381E] font-semibold px-5 py-2.5 rounded-xl transition-all duration-200 text-sm shrink-0">
                            Langganan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Baris Tengah: Link Navigasi Rapi --}}
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-8 mb-12">

            {{-- Kolom 1: Tentang Kami --}}
            <div>
                <h4 class="font-semibold mb-4 text-xs uppercase tracking-[0.15em] text-[#BEF264]">Tentang Kami</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('public.tentangkami.profil') }}" class="hover:text-white transition-colors">Profil Lembaga</a></li>
                    <li><a href="{{ route('public.tentangkami.visi') }}" class="hover:text-white transition-colors">Visi &amp; Misi</a></li>
                    <li><a href="{{ route('public.tentangkami.legalitas') }}" class="hover:text-white transition-colors">Legalitas &amp; Tata Kelola</a></li>
                    <li><a href="{{ route('public.tentangkami.sejarah') }}" class="hover:text-white transition-colors">Jejak Langkah</a></li>
                    <li><a href="{{ route('public.team') }}" class="hover:text-white transition-colors">Struktur Tim</a></li>
                </ul>
            </div>

            {{-- Kolom 2: Program Areas & Ekosistem --}}
            <div>
                <h4 class="font-semibold mb-4 text-xs uppercase tracking-[0.15em] text-[#BEF264]">Program Areas</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('public.impact-areas.index') }}" class="hover:text-white transition-colors">6 Program Areas</a></li>
                    <li><a href="{{ route('public.programs.index') }}" class="hover:text-white transition-colors">Our Initiatives</a></li>
                    <li><a href="{{ route('public.products.index') }}" class="hover:text-white transition-colors">Products &amp; Solutions</a></li>
                    <li><a href="{{ route('public.transparansi.index') }}" class="hover:text-white transition-colors">Transparansi &amp; Peta Aksi</a></li>
                    <li><a href="https://hub.siyota.or.id" target="_blank" class="hover:text-white transition-colors">YOTA Hub (Relawan) ↗</a></li>
                </ul>
            </div>

            {{-- Kolom 3: Publikasi & Riset --}}
            <div>
                <h4 class="font-semibold mb-4 text-xs uppercase tracking-[0.15em] text-[#BEF264]">Publikasi &amp; Riset</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('public.publications.index') }}" class="hover:text-white transition-colors">Berita &amp; Pengumuman</a></li>
                    <li><a href="{{ route('public.kajianilmiah.index') }}" class="hover:text-white transition-colors">Kajian Ilmiah Terapan</a></li>
                    <li><a href="{{ route('public.docs.index') }}" class="hover:text-white transition-colors">Buku &amp; Monograf</a></li>
                    <li><a href="{{ route('public.products.index') }}" class="hover:text-white transition-colors">Inovasi Produk Sosial</a></li>
                    <li><a href="{{ route('public.gallery.index') }}" class="hover:text-white transition-colors">Galeri Dokumentasi</a></li>
                </ul>
            </div>

            {{-- Kolom 4: Kolaborasi --}}
            <div>
                <h4 class="font-semibold mb-4 text-xs uppercase tracking-[0.15em] text-[#BEF264]">Kolaborasi</h4>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li><a href="{{ route('public.campaign.index') }}" class="hover:text-white transition-colors">Dukungan &amp; Donasi</a></li>
                    <li><a href="{{ route('public.partners.index') }}" class="hover:text-white transition-colors">Mitra Strategis</a></li>
                    <li><a href="{{ route('public.tentangkami.kontak') }}" class="hover:text-white transition-colors">Ajukan Kerja Sama</a></li>
                    <li><a href="{{ route('public.reviews.index') }}" class="hover:text-white transition-colors">Testimoni Mitra</a></li>
                </ul>
            </div>

            {{-- Kolom 5: Sekretariat --}}
            <div class="col-span-2 md:col-span-4 lg:col-span-1">
                <h4 class="font-semibold mb-4 text-xs uppercase tracking-[0.15em] text-[#BEF264]">Sekretariat</h4>
                <div class="text-sm space-y-2.5 leading-relaxed text-slate-300">
                    <p>
                        <strong class="text-white block font-semibold">Kantor Pusat</strong>
                        Bandung, Jawa Barat, Indonesia
                    </p>
                    <p>
                        <strong class="text-white block font-semibold">Email</strong>
                        <a href="mailto:hello@siyota.or.id" class="hover:text-[#BEF264] transition-colors">hello@siyota.or.id</a>
                    </p>
                    <p>
                        <strong class="text-white block font-semibold">Telepon / WA</strong>
                        <a href="https://wa.me/6285117713303" target="_blank" class="hover:text-[#BEF264] transition-colors">+62 851-1771-3303</a>
                    </p>
                </div>
            </div>

        </div>

        {{-- Baris Bawah: Copyright & Media Sosial --}}
        <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-6">
            <div class="flex flex-col sm:flex-row items-center gap-4 text-center sm:text-left">
                <p class="text-xs text-slate-400">
                    &copy; {{ date('Y') }} Yayasan Yota Wujudkan Asa. Seluruh Hak Cipta Dilindungi.
                </p>
                <div class="flex items-center gap-3 text-xs text-slate-400">
                    <a href="{{ route('public.tentangkami.legalitas') }}" class="hover:text-white transition-colors">Kebijakan Privasi</a>
                    <span>•</span>
                    <a href="{{ route('public.tentangkami.legalitas') }}" class="hover:text-white transition-colors">Syarat &amp; Ketentuan</a>
                    <span>•</span>
                    <button type="button" onclick="window.dispatchEvent(new CustomEvent('yota:open-cookie-settings'))" class="hover:text-[#BEF264] transition-colors">Pengaturan Cookie</button>
                </div>
            </div>

            <div class="flex items-center gap-2.5">
                <a href="https://www.linkedin.com/company/yota-adiwidya-center" target="_blank" rel="noopener noreferrer"
                   aria-label="LinkedIn Yayasan Yota Wujudkan Asa"
                   class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#BEF264] hover:text-[#0D381E] transition-all text-xs font-bold">
                    in
                </a>
                <a href="https://www.instagram.com/yota.center" target="_blank" rel="noopener noreferrer"
                   aria-label="Instagram Yayasan Yota Wujudkan Asa"
                   class="w-9 h-9 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#BEF264] hover:text-[#0D381E] transition-all text-xs font-bold">
                    ig
                </a>
                <a href="https://hub.siyota.or.id" target="_blank" rel="noopener noreferrer"
                   aria-label="YOTA Hub Platform"
                   class="px-3.5 h-9 rounded-full bg-white/10 flex items-center justify-center text-white hover:bg-[#BEF264] hover:text-[#0D381E] transition-all text-xs font-semibold">
                    YOTA Hub ↗
                </a>
            </div>
        </div>

    </div>
</footer>
