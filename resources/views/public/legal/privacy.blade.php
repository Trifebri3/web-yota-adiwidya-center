@extends('public.layouts.app')

@section('title', 'Kebijakan Privasi | Yayasan Yota Wujudkan Asa (SIYOTA.OR.ID)')
@section('seo_description', 'Kebijakan Privasi resmi Yayasan Yota Wujudkan Asa (Yota Adiwidya Center) sesuai UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi (UU PDP), UU ITE, dan UUD 1945.')
@section('og_title', 'Kebijakan Privasi — SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Tata Kelola & Pelindungan Data',
    'title' => 'Kebijakan Privasi',
    'subtitle' => 'Komitmen Yayasan Yota Wujudkan Asa (Yota Adiwidya Center) dalam melindungi data pribadi pengunjung, relawan, penerima manfaat, dan mitra sesuai hukum Republik Indonesia.',
    'breadcrumb' => 'Kebijakan Privasi',
])

<section class="py-14 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">

            {{-- Sidebar Daftar Isi --}}
            <aside class="lg:col-span-4">
                <div class="sticky top-28 bg-white/90 backdrop-blur-sm border border-slate-200/80 rounded-2xl p-6 shadow-sm space-y-5">
                    <div>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#144D29]/10 text-[#144D29]">
                            Pembaruan Terakhir: {{ now()->translatedFormat('d F Y') }}
                        </span>
                        <h2 class="text-base font-bold text-[#0D381E] mt-3">Daftar Isi</h2>
                    </div>

                    <nav class="space-y-2 text-sm text-slate-600">
                        <a href="#dasar-hukum" class="block hover:text-[#144D29] transition-colors">1. Dasar Hukum &amp; Ruang Lingkup</a>
                        <a href="#pengendali-data" class="block hover:text-[#144D29] transition-colors">2. Identitas Pengendali Data</a>
                        <a href="#data-dikumpulkan" class="block hover:text-[#144D29] transition-colors">3. Jenis Data yang Dikumpulkan</a>
                        <a href="#tujuan-pemrosesan" class="block hover:text-[#144D29] transition-colors">4. Tujuan Pemrosesan Data</a>
                        <a href="#cookies-telemetri" class="block hover:text-[#144D29] transition-colors">5. Cookies &amp; Metadata Pengunjung</a>
                        <a href="#keamanan-retensi" class="block hover:text-[#144D29] transition-colors">6. Keamanan &amp; Jangka Waktu Penyimpanan</a>
                        <a href="#hak-subjek-data" class="block hover:text-[#144D29] transition-colors">7. Hak Subjek Data Pribadi</a>
                        <a href="#perlindungan-anak" class="block hover:text-[#144D29] transition-colors">8. Pelindungan Data Anak</a>
                        <a href="#pihak-ketiga" class="block hover:text-[#144D29] transition-colors">9. Pembagian Data &amp; Tautan Pihak Ketiga</a>
                        <a href="#kontak-privasi" class="block hover:text-[#144D29] transition-colors">10. Kontak &amp; Pengaduan Privasi</a>
                    </nav>

                    <div class="pt-4 border-t border-slate-200/80 space-y-2.5">
                        <button type="button"
                                onclick="window.dispatchEvent(new CustomEvent('yota:open-cookie-settings'))"
                                class="w-full px-4 py-2.5 rounded-xl bg-[#144D29] hover:bg-[#0D381E] text-white text-xs font-semibold transition-colors">
                            Atur Preferensi Cookie Anda
                        </button>
                        <a href="{{ route('public.terms') }}"
                           class="block w-full text-center px-4 py-2.5 rounded-xl border border-slate-200 hover:border-[#144D29] text-slate-700 hover:text-[#144D29] text-xs font-semibold transition-colors">
                            Baca Syarat &amp; Ketentuan →
                        </a>
                    </div>
                </div>
            </aside>

            {{-- Konten Utama --}}
            <div class="lg:col-span-8">
                <article class="bg-white/95 backdrop-blur-sm border border-slate-200/80 rounded-3xl p-7 sm:p-10 shadow-sm space-y-10 text-slate-700 leading-relaxed">

                    <div class="p-5 rounded-2xl bg-[#F2F7F3] border border-[#144D29]/15 text-sm text-[#0D381E]">
                        <p class="font-semibold mb-1">Ringkasan Komitmen Privasi</p>
                        <p class="text-slate-700">
                            <strong>Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)</strong> menghormati hak konstitusional setiap warga negara atas perlindungan diri pribadi sebagaimana diamanatkan dalam <strong>Pasal 28G ayat (1) UUD Negara Republik Indonesia Tahun 1945</strong>. Kami memproses data pribadi secara sah, terbatas, transparan, akurat, dan aman.
                        </p>
                    </div>

                    <section id="dasar-hukum" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">1. Dasar Hukum &amp; Ruang Lingkup</h2>
                        <p>
                            Kebijakan Privasi ini berlaku untuk seluruh situs web dan ekosistem digital yang dikelola oleh Yayasan Yota Wujudkan Asa, meliputi <code>siyota.or.id</code> beserta layanan subdomain terintegrasi (<code>core.siyota.or.id</code>, <code>os.siyota.or.id</code>, <code>edu.siyota.or.id</code>, <code>hub.siyota.or.id</code>, dan layanan terkait lainnya).
                        </p>
                        <p>Kebijakan ini disusun berlandaskan peraturan perundang-undangan yang berlaku di Negara Kesatuan Republik Indonesia:</p>
                        <ul class="list-disc pl-6 space-y-1.5 text-sm">
                            <li><strong>Undang-Undang Dasar Negara Republik Indonesia Tahun 1945</strong> Pasal 28G ayat (1) tentang hak atas perlindungan diri pribadi dan rasa aman;</li>
                            <li><strong>Undang-Undang Nomor 27 Tahun 2022</strong> tentang Pelindungan Data Pribadi (UU PDP);</li>
                            <li><strong>Undang-Undang Nomor 11 Tahun 2008</strong> sebagaimana telah diubah terakhir dengan <strong>UU Nomor 1 Tahun 2024</strong> tentang Informasi dan Transaksi Elektronik (UU ITE);</li>
                            <li><strong>Peraturan Pemerintah Nomor 71 Tahun 2019</strong> tentang Penyelenggaraan Sistem dan Transaksi Elektronik (PP PSTE);</li>
                            <li><strong>Permenkominfo Nomor 20 Tahun 2016</strong> tentang Perlindungan Data Pribadi dalam Sistem Elektronik serta praktik terbaik internasional (selaras prinsip GDPR).</li>
                        </ul>
                    </section>

                    <section id="pengendali-data" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">2. Identitas Pengendali Data</h2>
                        <p>
                            Pengendali Data Pribadi atas layanan ini adalah <strong>Yayasan Yota Wujudkan Asa</strong> (dikenal secara publik sebagai <strong>Yota Adiwidya Center / SIYOTA</strong>), badan hukum yayasan nirlaba yang berdiri dan beroperasi secara sah berdasarkan hukum Republik Indonesia.
                        </p>
                    </section>

                    <section id="data-dikumpulkan" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">3. Jenis Data yang Dikumpulkan</h2>
                        <p>Kami hanya mengumpulkan data yang relevan sesuai interaksi Anda dengan layanan SIYOTA:</p>
                        <ul class="list-disc pl-6 space-y-2 text-sm">
                            <li><strong>Data yang Anda Berikan Secara Langsung:</strong> Nama lengkap, alamat email, nomor telepon, institusi/organisasi, pesan kontak, formulir pendaftaran relawan/program, maupun dokumen pendukung yang Anda kirimkan secara sukarela.</li>
                            <li><strong>Data Teknis &amp; Metadata Pengunjung (dengan Persetujuan Cookies):</strong> Alamat IP (diproses secara aman/anonimisasi analitik), jenis perangkat dan sistem operasi, tipe peramban (<em>browser</em>), resolusi layar, zona waktu, bahasa pilihan, halaman yang dikunjungi, durasi kunjungan, serta parameter rujukan (<em>referrer</em> / UTM).</li>
                            <li><strong>Data Akun Ekosistem Internal:</strong> Khusus bagi pengguna terdaftar di ekosistem SIYOTA (pengurus, relawan, peserta pelatihan), meliputi kredensial terenkripsi, profil keanggotaan, dan riwayat partisipasi program.</li>
                        </ul>
                    </section>

                    <section id="tujuan-pemrosesan" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">4. Tujuan &amp; Dasar Pemrosesan Data</h2>
                        <p>Data pribadi diproses secara terbatas untuk tujuan berikut:</p>
                        <ul class="list-disc pl-6 space-y-1.5 text-sm">
                            <li>Menyediakan, mengoperasikan, dan menjaga keamanan teknis situs web serta aplikasi ekosistem SIYOTA;</li>
                            <li>Memproses pendaftaran program, kegiatan kerelawanan, kolaborasi kemitraan, dan menjawab pertanyaan publik;</li>
                            <li>Melakukan analisis statistik agregat guna meningkatkan kualitas publikasi, transparansi dampak, dan pengalaman pengguna;</li>
                            <li>Memenuhi kewajiban hukum, pelaporan akuntabilitas yayasan, serta pencegahan penyalahgunaan sistem siber.</li>
                        </ul>
                        <p class="text-sm text-slate-600">
                            Kami <strong>tidak pernah menjual, menyewakan, atau memperdagangkan</strong> data pribadi Anda kepada pihak ketiga mana pun untuk kepentingan komersial.
                        </p>
                    </section>

                    <section id="cookies-telemetri" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">5. Cookies &amp; Metadata Pengunjung</h2>
                        <p>
                            Situs ini menggunakan <em>cookies</em> dan teknologi penyimpanan lokal yang terbagi dalam tiga kategori:
                        </p>
                        <ul class="list-disc pl-6 space-y-1.5 text-sm">
                            <li><strong>Cookies Esensial (Wajib):</strong> Diperlukan agar situs berfungsi dengan aman (perlindungan CSRF, sesi login, dan preferensi bahasa).</li>
                            <li><strong>Cookies Analitik &amp; Metadata (Opsional):</strong> Membantu kami memahami minat pembaca, performa halaman, dan jangkauan geografis program secara agregat. Hanya aktif bila Anda memberikan persetujuan.</li>
                            <li><strong>Cookies Personalisasi (Opsional):</strong> Menyimpan preferensi tampilan agar navigasi Anda lebih nyaman.</li>
                        </ul>
                        <p class="text-sm">
                            Anda dapat mengubah atau menarik kembali persetujuan cookies kapan saja melalui tombol <strong>"Pengaturan Cookie"</strong> di bagian bawah halaman.
                        </p>
                    </section>

                    <section id="keamanan-retensi" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">6. Keamanan &amp; Jangka Waktu Penyimpanan</h2>
                        <p>
                            Kami menerapkan langkah pengamanan teknis dan organisasional yang wajar, termasuk enkripsi komunikasi HTTPS/TLS, pembatasan hak akses berbasis peran (<em>Role-Based Access Control</em>), audit log, serta pencadangan berkala.
                        </p>
                        <p>
                            Data pribadi disimpan hanya selama diperlukan untuk memenuhi tujuan pengumpulannya atau selama diwajibkan oleh ketentuan peraturan perundang-undangan yang berlaku, setelah itu data akan dihapus atau dianonimkan secara aman.
                        </p>
                    </section>

                    <section id="hak-subjek-data" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">7. Hak Subjek Data Pribadi (UU PDP)</h2>
                        <p>Sesuai Pasal 5 hingga Pasal 13 UU No. 27 Tahun 2022 tentang Pelindungan Data Pribadi, Anda berhak untuk:</p>
                        <ul class="list-disc pl-6 space-y-1.5 text-sm">
                            <li>Mendapatkan informasi yang jelas mengenai tujuan, dasar hukum, dan akuntabilitas pemrosesan data Anda;</li>
                            <li>Melengkapi, memperbarui, dan/atau memperbaiki kesalahan atau ketidakakuratan data pribadi Anda;</li>
                            <li>Mengakses dan memperoleh salinan data pribadi yang kami simpan;</li>
                            <li>Mengakhiri pemrosesan, menghapus, dan/atau memusnahkan data pribadi Anda;</li>
                            <li>Menarik kembali persetujuan pemrosesan data pribadi yang telah diberikan sebelumnya;</li>
                            <li>Mengajukan keberatan atas pemrosesan data atau menunda/membatasi pemrosesan secara proporsional.</li>
                        </ul>
                    </section>

                    <section id="perlindungan-anak" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">8. Pelindungan Data Anak</h2>
                        <p>
                            Sebagai yayasan yang turut menjalankan program edukasi dan kesiapsiagaan bencana bagi anak, kami menjunjung tinggi prinsip perlindungan anak. Dokumentasi visual dan data peserta di bawah usia 18 tahun hanya dipublikasikan atau diproses berdasarkan persetujuan orang tua, wali, atau pihak sekolah/pesantren mitra sesuai ketentuan Pasal 25 UU PDP.
                        </p>
                    </section>

                    <section id="pihak-ketiga" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">9. Pembagian Data &amp; Tautan Pihak Ketiga</h2>
                        <p>
                            Kami hanya dapat membagikan data secara terbatas kepada penyedia infrastruktur teknologi tepercaya (seperti layanan server, surat elektronik, atau peta digital) yang terikat kewajiban kerahasiaan, atau apabila diwajibkan secara sah oleh perintah pengadilan/otoritas berwenang berdasarkan hukum Indonesia.
                        </p>
                        <p>
                            Situs ini dapat memuat tautan ke situs web pihak ketiga. Kami tidak bertanggung jawab atas kebijakan privasi atau konten situs eksternal tersebut.
                        </p>
                    </section>

                    <section id="kontak-privasi" class="scroll-mt-28 space-y-3">
                        <h2 class="text-xl font-bold text-[#0D381E]">10. Perubahan Kebijakan &amp; Kontak Resmi</h2>
                        <p>
                            Yayasan Yota Wujudkan Asa dapat memperbarui Kebijakan Privasi ini sewaktu-waktu menyesuaikan perkembangan layanan atau regulasi. Setiap pembaruan akan diumumkan pada halaman ini beserta tanggal berlaku terbaru.
                        </p>
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200 text-sm space-y-1.5">
                            <p class="font-bold text-[#0D381E]">Pejabat / Tim Pelindungan Data — Yayasan Yota Wujudkan Asa</p>
                            <p>Email Resmi: <a href="mailto:hello@siyota.or.id" class="text-[#144D29] font-semibold hover:underline">hello@siyota.or.id</a></p>
                            <p>Situs Web: <a href="https://siyota.or.id" class="text-[#144D29] font-semibold hover:underline">https://siyota.or.id</a></p>
                            <p>Halaman Kontak: <a href="{{ route('public.tentangkami.kontak') }}" class="text-[#144D29] font-semibold hover:underline">Hubungi Yayasan Yota Wujudkan Asa</a></p>
                        </div>
                    </section>

                </article>
            </div>
        </div>
    </div>
</section>
@endsection
