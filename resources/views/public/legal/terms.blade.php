@extends('public.layouts.app')

@section('title', 'Syarat & Ketentuan | Yayasan Yota Wujudkan Asa (SIYOTA.OR.ID)')
@section('seo_description', 'Syarat dan Ketentuan Penggunaan portal dan ekosistem digital Yayasan Yota Wujudkan Asa (Yota Adiwidya Center) sesuai UUD 1945, UU Yayasan, UU ITE, UU Hak Cipta, dan UU PDP.')
@section('og_title', 'Syarat & Ketentuan Penggunaan — SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Ketentuan Penggunaan Layanan',
    'title' => 'Syarat & Ketentuan',
    'subtitle' => 'Ketentuan resmi penggunaan situs web, publikasi, dan ekosistem digital Yayasan Yota Wujudkan Asa (Yota Adiwidya Center) sesuai hukum Negara Kesatuan Republik Indonesia.',
    'breadcrumb' => 'Syarat & Ketentuan',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- Sidebar Daftar Isi --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-28 bg-white/90 backdrop-blur-sm border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-5">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#144D29]/10 text-[#144D29]">
                            Berlaku Efektif: {{ now()->translatedFormat('d F Y') }}
                        </span>
                        <h2 class="text-base font-bold text-[#0D381E] mt-3">Daftar Isi</h2>
                    </div>

                    <nav class="space-y-2 text-sm text-slate-600">
                        <a href="#penerimaan" class="block hover:text-[#144D29] transition-colors">1. Penerimaan Ketentuan</a>
                        <a href="#ruang-lingkup" class="block hover:text-[#144D29] transition-colors">2. Ruang Lingkup Layanan</a>
                        <a href="#hak-cipta" class="block hover:text-[#144D29] transition-colors">3. Hak Kekayaan Intelektual</a>
                        <a href="#etika-penggunaan" class="block hover:text-[#144D29] transition-colors">4. Etika &amp; Larangan Penggunaan</a>
                        <a href="#program-relawan" class="block hover:text-[#144D29] transition-colors">5. Partisipasi Program &amp; Kemitraan</a>
                        <a href="#penafian" class="block hover:text-[#144D29] transition-colors">6. Penafian &amp; Batasan Tanggung Jawab</a>
                        <a href="#tautan-eksternal" class="block hover:text-[#144D29] transition-colors">7. Tautan ke Situs Pihak Ketiga</a>
                        <a href="#hukum-sengketa" class="block hover:text-[#144D29] transition-colors">8. Hukum yang Berlaku &amp; Sengketa</a>
                        <a href="#perubahan-kontak" class="block hover:text-[#144D29] transition-colors">9. Perubahan &amp; Kontak Resmi</a>
                    </nav>

                    <div class="pt-4 border-t border-slate-200/80 space-y-2.5">
                        <a href="{{ route('public.privacy') }}"
                           class="block w-full text-center px-4 py-2.5 rounded-xl bg-[#144D29] hover:bg-[#0D381E] text-white text-xs font-semibold transition-colors">
                            Baca Kebijakan Privasi →
                        </a>
                        <a href="{{ route('public.tentangkami.legalitas') }}"
                           class="block w-full text-center px-4 py-2.5 rounded-xl border border-slate-200 hover:border-[#144D29] text-slate-700 hover:text-[#144D29] text-xs font-semibold transition-colors">
                            Lihat Legalitas Yayasan
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Konten Utama --}}
            <div class="lg:col-span-8">
                <article class="bg-white/95 backdrop-blur-sm border border-slate-200/80 rounded-3xl p-7 sm:p-10 shadow-sm space-y-10 text-slate-700 leading-relaxed">

                    <div class="p-5 rounded-2xl bg-[#F2F7F3] border border-[#144D29]/15 text-sm text-[#0D381E]">
                        <p class="font-semibold mb-1">Landasan Hukum Penggunaan</p>
                        <p class="text-slate-700">
                            Dengan mengakses atau menggunakan situs <strong>siyota.or.id</strong> dan layanan digital terkait milik <strong>Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)</strong>, Anda menyatakan telah membaca, memahami, dan menyetujui untuk terikat oleh Syarat &amp; Ketentuan ini sesuai <strong>UUD Negara Republik Indonesia Tahun 1945</strong>, <strong>UU Yayasan</strong>, <strong>UU ITE</strong>, <strong>UU Hak Cipta</strong>, dan <strong>UU Pelindungan Data Pribadi</strong>.
                        </p>
                    </div>

                    <section id="penerimaan" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">1. Penerimaan Ketentuan</h2>
                        <p>
                            Syarat &amp; Ketentuan ini mengatur hubungan hukum antara Anda sebagai pengunjung, pembaca, relawan, peserta program, atau mitra dengan <strong>Yayasan Yota Wujudkan Asa</strong> selaku pengelola resmi situs web dan ekosistem digital SIYOTA. Apabila Anda tidak menyetujui sebagian atau seluruh isi ketentuan ini, mohon untuk tidak melanjutkan penggunaan layanan kami.
                        </p>
                    </section>

                    <section id="ruang-lingkup" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">2. Ruang Lingkup Layanan</h2>
                        <p>
                            Portal <code>siyota.or.id</code> berfungsi sebagai pusat informasi publik, publikasi pengetahuan, transparansi program, katalog produk/inovasi sosial, dan pintu gerbang menuju ekosistem digital SIYOTA (<code>edu.siyota.or.id</code>, <code>hub.siyota.or.id</code>, <code>os.siyota.or.id</code>, <code>core.siyota.or.id</code>). Seluruh kegiatan yayasan bersifat sosial, pendidikan, kemanusiaan, riset, dan pelestarian lingkungan secara nirlaba berdasarkan <strong>UU No. 16 Tahun 2001 jo. UU No. 28 Tahun 2004 tentang Yayasan</strong>.
                        </p>
                    </section>

                    <section id="hak-cipta" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">3. Hak Kekayaan Intelektual (UU Hak Cipta)</h2>
                        <p>
                            Seluruh materi yang terdapat pada situs ini—termasuk namun tidak terbatas pada logo <em>Yota Adiwidya Center / SIYOTA</em>, teks artikel, buku, modul pembelajaran (seperti HCCD, Generasi Resilience, dan buku anak YOTA), desain grafis, foto dokumentasi, video, perangkat lunak, dan data riset—dilindungi oleh <strong>Undang-Undang Nomor 28 Tahun 2014 tentang Hak Cipta</strong>.
                        </p>
                        <ul class="list-disc pl-6 space-y-1.5 text-sm">
                            <li>Anda diperkenankan membaca, mengutip, atau membagikan tautan konten untuk kepentingan pendidikan, riset, dan informasi non-komersial dengan <strong>wajib mencantumkan atribusi sumber resmi Yayasan Yota Wujudkan Asa (siyota.or.id)</strong>.</li>
                            <li>Dilarang memperbanyak, memodifikasi, mendistribusikan ulang secara komersial, atau mengklaim karya, logo, foto, dan publikasi YOTA tanpa izin tertulis resmi dari pengurus yayasan.</li>
                        </ul>
                    </section>

                    <section id="etika-penggunaan" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">4. Etika &amp; Larangan Penggunaan (UU ITE)</h2>
                        <p>Dalam menggunakan layanan kami, pengguna wajib mematuhi norma hukum dan kesusilaan berdasarkan <strong>UU ITE (UU No. 11 Tahun 2008 jo. UU No. 1 Tahun 2024)</strong> dan dilarang keras melakukan tindakan berikut:</p>
                        <ul class="list-disc pl-6 space-y-1.5 text-sm">
                            <li>Melakukan peretasan, pemindaian kerentanan tanpa izin, serangan DDoS, injeksi kode berbahaya, atau upaya mengganggu stabilitas server dan keamanan sistem SIYOTA;</li>
                            <li>Mengumpulkan data secara massal otomatis (<em>scraping</em> ilegal) untuk penyalahgunaan data pribadi maupun spam;</li>
                            <li>Mengirimkan konten yang melanggar hukum, mengandung fitnah, ujaran kebencian (SARA), penipuan, atau mengatasnamakan Yayasan Yota Wujudkan Asa secara tidak sah;</li>
                            <li>Menyalahgunakan akses akun internal atau kredensial milik pihak lain.</li>
                        </ul>
                    </section>

                    <section id="program-relawan" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">5. Partisipasi Program, Kerelawanan &amp; Kemitraan</h2>
                        <p>
                            Setiap pendaftaran program, kegiatan kerelawanan, kolaborasi riset, maupun pengajuan kemitraan melalui formulir resmi SIYOTA tunduk pada proses verifikasi, kuota, dan ketentuan teknis masing-masing program. Yayasan berhak menerima, meninjau, atau membatalkan partisipasi apabila ditemukan informasi yang tidak akurat atau pelanggaran kode etik relawan.
                        </p>
                    </section>

                    <section id="penafian" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">6. Penafian (Disclaimer) &amp; Batasan Tanggung Jawab</h2>
                        <p>
                            Kami senantiasa berupaya menjaga keakuratan, kelengkapan, dan keterkinian seluruh informasi publikasi, peta dampak, serta layanan digital di situs ini. Meski demikian, layanan disediakan sebagaimana adanya (<em>“as is”</em>). Yayasan Yota Wujudkan Asa tidak bertanggung jawab atas kerugian tidak langsung yang timbul akibat gangguan jaringan internet, pemeliharaan sistem terjadwal, keadaan kahar (<em>force majeure</em>), maupun penyalahgunaan informasi oleh pihak ketiga di luar kendali kami.
                        </p>
                    </section>

                    <section id="tautan-eksternal" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">7. Tautan ke Situs Pihak Ketiga</h2>
                        <p>
                            Situs ini dapat menyertakan tautan referensi menuju mitra, perguruan tinggi, lembaga donor, media sosial, atau sumber bacaan eksternal. Keberadaan tautan tersebut bertujuan memberi kemudahan informasi dan tidak menjadikan kami bertanggung jawab atas isi maupun kebijakan layanan pihak ketiga.
                        </p>
                    </section>

                    <section id="hukum-sengketa" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">8. Hukum yang Berlaku &amp; Penyelesaian Sengketa</h2>
                        <p>
                            Syarat &amp; Ketentuan ini diatur dan ditafsirkan sepenuhnya berdasarkan hukum yang berlaku di <strong>Negara Kesatuan Republik Indonesia</strong>. Apabila timbul perselisihan terkait penggunaan layanan ini, para pihak sepakat untuk mengutamakan penyelesaian secara <strong>musyawarah untuk mufakat</strong>. Apabila belum tercapai kesepakatan, penyelesaian akan ditempuh melalui mekanisme hukum yang berlaku di wilayah hukum Republik Indonesia.
                        </p>
                    </section>

                    <section id="perubahan-kontak" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">9. Perubahan Ketentuan &amp; Kontak Resmi</h2>
                        <p>
                            Yayasan Yota Wujudkan Asa berhak memperbarui Syarat &amp; Ketentuan ini sewaktu-waktu tanpa pemberitahuan terpisah. Penggunaan berkelanjutan atas situs setelah perubahan dipublikasikan dianggap sebagai persetujuan Anda terhadap ketentuan yang diperbarui.
                        </p>
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-sm space-y-1.5">
                            <p class="font-bold text-[#0D381E]">Sekretariat Resmi — Yayasan Yota Wujudkan Asa</p>
                            <p>Email: <a href="mailto:hello@siyota.or.id" class="text-[#144D29] font-semibold hover:underline">hello@siyota.or.id</a></p>
                            <p>Situs Web: <a href="https://siyota.or.id" class="text-[#144D29] font-semibold hover:underline">https://siyota.or.id</a></p>
                            <p>Kebijakan Terkait: <a href="{{ route('public.privacy') }}" class="text-[#144D29] font-semibold hover:underline">Kebijakan Privasi (UU PDP)</a></p>
                        </div>
                    </section>

                </article>
            </div>
        </div>
    </div>
</section>
@endsection
