<?php

namespace Database\Seeders;

use App\Models\DocPublication;
use App\Models\Gallery;
use App\Models\Publication;
use App\Models\SocialProduct;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProdukBukuYotaSeeder extends Seeder
{
    public function run(): void
    {
        // =====================================================================
        // 1. 9 PRODUK & SOLUSI RESMI YOTA (/innovation)
        // =====================================================================
        if (Schema::hasTable('social_products')) {
            $products = [
                [
                    'slug' => 'robot-edukasi-yota',
                    'category' => 'Educational Products',
                    'banner_image' => '',
                    'name' => [
                        'id' => 'Robot Edukasi YOTA',
                        'en' => 'YOTA Educational Robot',
                    ],
                    'description' => [
                        'id' => 'Perangkat robotik edukatif ramah pemula yang dirancang YOTA untuk mengenalkan logika pemrograman, elektronika dasar, dan kreativitas STEM kepada anak-anak, santri, dan pelajar sekolah.',
                        'en' => 'Beginner-friendly educational robotics kit designed by YOTA to introduce programming logic, basic electronics, and STEM creativity to students and youth.',
                    ],
                    'features' => [
                        'id' => 'Desain modular mudah dirakit, kompatibel dengan mikrokontroler edukasi, dilengkapi modul pembelajaran interaktif dan skenario tantangan kelas.',
                        'en' => 'Modular easy-to-assemble kit, compatible with educational microcontrollers, paired with interactive learning modules and classroom challenges.',
                    ],
                    'benefits' => [
                        'id' => 'Meningkatkan literasi teknologi sejak dini di sekolah, pesantren, dan ruang belajar komunitas desa binaan.',
                        'en' => 'Builds early technology literacy across schools, Islamic boarding schools, and rural community learning spaces.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'early-warning-system-yota',
                    'category' => 'Technology & Innovation',
                    'banner_image' => '',
                    'name' => [
                        'id' => 'Early Warning System (EWS) YOTA',
                        'en' => 'YOTA Early Warning System (EWS)',
                    ],
                    'description' => [
                        'id' => 'Sistem peringatan dini kebencanaan berbasis sensor IoT untuk memantau potensi banjir, pergerakan tanah, dan kondisi lingkungan kritis secara real-time di wilayah rawan bencana.',
                        'en' => 'IoT sensor-based disaster early warning system providing real-time monitoring for floods, landslides, and critical environmental hazards in vulnerable communities.',
                    ],
                    'features' => [
                        'id' => 'Sensor deteksi ketinggian air & lingkungan, transmisi data nirkabel jarak jauh (LoRa/WiFi), notifikasi alarm otomatis, dan integrasi dasbor pemantauan.',
                        'en' => 'Water-level and environmental hazard sensors, long-range wireless telemetry (LoRa/WiFi), automated alert alarms, and monitoring dashboard integration.',
                    ],
                    'benefits' => [
                        'id' => 'Memberikan waktu respons evakuasi lebih cepat bagi masyarakat desa, sekolah, dan relawan tangguh bencana.',
                        'en' => 'Provides crucial early evacuation lead time for rural communities, schools, and local disaster response teams.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'aiot-pertanian-regeneratif',
                    'category' => 'Technology & Innovation',
                    'banner_image' => 'kegiatan-yota/pertanian-regeneratif-aren-kopi-garut/11.jpg',
                    'name' => [
                        'id' => 'AIoT Pertanian Regeneratif',
                        'en' => 'Regenerative Agriculture AIoT',
                    ],
                    'description' => [
                        'id' => 'Integrasi kecerdasan buatan (AI) dan Internet of Things (IoT) untuk mendukung praktik pertanian regeneratif yang memulihkan kesuburan tanah, menghemat air, dan meningkatkan ketahanan hasil panen.',
                        'en' => 'Integration of Artificial Intelligence (AI) and IoT to support regenerative farming practices that restore soil health, conserve water, and strengthen crop resilience.',
                    ],
                    'features' => [
                        'id' => 'Pemantauan kesehatan tanah & mikroklimat real-time, analitik rekomendasi budidaya berbasis AI, dan pencatatan kondisi lahan berkelanjutan.',
                        'en' => 'Real-time soil and microclimate sensing, AI-assisted cultivation recommendations, and sustainable land health tracking.',
                    ],
                    'benefits' => [
                        'id' => 'Membantu petani dan kelompok tani mengambil keputusan budidaya presisi sekaligus menjaga kelestarian ekosistem lahan.',
                        'en' => 'Empowers farmers and cooperatives with precision insights while regenerating local agricultural ecosystems.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'chatbot-yota',
                    'category' => 'Digital Platforms',
                    'banner_image' => '',
                    'name' => [
                        'id' => 'Chatbot YOTA',
                        'en' => 'YOTA AI Chatbot',
                    ],
                    'description' => [
                        'id' => 'Asisten percakapan cerdas berbasis AI yang dikembangkan YOTA untuk membantu akses cepat informasi program, edukasi kebencanaan, pendampingan belajar, dan layanan komunitas 24/7.',
                        'en' => 'AI-powered conversational assistant developed by YOTA for 24/7 access to program information, disaster preparedness guidance, learning support, and community services.',
                    ],
                    'features' => [
                        'id' => 'Respons interaktif bahasa Indonesia, basis pengetahuan terkurasi YOTA, dapat diintegrasikan ke website dan kanal pesan komunitas.',
                        'en' => 'Interactive Indonesian/English responses, curated YOTA knowledge base, and seamless integration across web and community messaging channels.',
                    ],
                    'benefits' => [
                        'id' => 'Mempercepat layanan informasi publik, edukasi mandiri, dan pendampingan masyarakat tanpa batas waktu.',
                        'en' => 'Accelerates public information access, self-guided learning, and continuous community assistance.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'alat-peraga-mitigasi-bencana',
                    'category' => 'Educational Products',
                    'banner_image' => '',
                    'name' => [
                        'id' => 'Alat Peraga Mitigasi Bencana',
                        'en' => 'Disaster Mitigation Simulation Kit',
                    ],
                    'description' => [
                        'id' => 'Perangkat peraga fisik dan media simulasi interaktif untuk memvisualisasikan mekanisme terjadinya bencana serta langkah penyelamatan diri yang aman bagi anak-anak dan masyarakat.',
                        'en' => 'Physical demonstration models and interactive simulation props designed to visualize disaster mechanisms and safe evacuation practices for children and communities.',
                    ],
                    'features' => [
                        'id' => 'Model peraga visual interaktif, aman digunakan di ruang kelas, dilengkapi skenario simulasi gempa, banjir, dan kebakaran.',
                        'en' => 'Interactive classroom-safe visual models complete with earthquake, flood, and fire preparedness simulation scenarios.',
                    ],
                    'benefits' => [
                        'id' => 'Membuat pembelajaran mitigasi bencana lebih konkret, mudah dipahami anak usia dini hingga remaja, dan aplikatif saat darurat.',
                        'en' => 'Makes disaster preparedness tangible, engaging for children and youth, and practical during real emergencies.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'aplikasi-edukasi-kebencanaan',
                    'category' => 'Digital Platforms',
                    'banner_image' => '',
                    'name' => [
                        'id' => 'Aplikasi Edukasi Kebencanaan',
                        'en' => 'Disaster Education Mobile & Web App',
                    ],
                    'description' => [
                        'id' => 'Aplikasi digital interaktif berisi modul kesiapsiagaan bencana, kuis tanggap darurat, panduan tas siaga, dan simulasi keselamatan untuk anak, keluarga, dan sekolah.',
                        'en' => 'Interactive digital application featuring disaster preparedness modules, emergency quizzes, go-bag checklists, and family/school safety simulations.',
                    ],
                    'features' => [
                        'id' => 'Materi visual ramah anak, latihan skenario darurat interaktif, daftar periksa kesiapsiagaan keluarga, dan akses ringan di perangkat seluler.',
                        'en' => 'Child-friendly visual modules, interactive emergency drills, family readiness checklists, and lightweight mobile-first access.',
                    ],
                    'benefits' => [
                        'id' => 'Memperluas jangkauan literasi kebencanaan secara digital bagi sekolah, guru, orang tua, dan relawan di seluruh Indonesia.',
                        'en' => 'Scales digital disaster literacy across schools, teachers, families, and volunteers nationwide.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'yota-e-learning',
                    'category' => 'Digital Platforms',
                    'banner_image' => '',
                    'name' => [
                        'id' => 'E-Learning YOTA (YOTA EDU)',
                        'en' => 'YOTA E-Learning Platform (YOTA EDU)',
                    ],
                    'description' => [
                        'id' => 'Platform pembelajaran digital terpadu ekosistem YOTA yang menyediakan Short Course, Self Learning, Course terstruktur, dan Learning Class bersertifikat untuk pemuda, relawan, dan masyarakat umum.',
                        'en' => 'Integrated digital learning platform of the YOTA ecosystem offering Short Courses, Self Learning, structured Courses, and certified Learning Classes for youth, volunteers, and the public.',
                    ],
                    'features' => [
                        'id' => 'Learning Path modular, evaluasi & tugas terpadu, pendampingan fasilitator, sertifikat digital terverifikasi, dan Single Sign-On YOTA ID.',
                        'en' => 'Modular Learning Paths, integrated assessments, facilitator mentoring, verifiable digital certificates, and YOTA ID Single Sign-On.',
                    ],
                    'benefits' => [
                        'id' => 'Membuka akses pembelajaran berkualitas lintas wilayah serta menghubungkan peningkatan kompetensi dengan kontribusi aksi nyata.',
                        'en' => 'Expands equitable access to quality learning across regions while linking competencies to real-world community impact.',
                    ],
                    'external_link' => 'https://edu.siyota.or.id',
                ],
                [
                    'slug' => 'biotag',
                    'category' => 'Technology & Innovation',
                    'banner_image' => 'kegiatan-yota/biotag/1.jpg',
                    'name' => [
                        'id' => 'BioTag — Penanda & Monitoring Pohon Digital',
                        'en' => 'BioTag — Digital Tree Tagging & Monitoring',
                    ],
                    'description' => [
                        'id' => 'BioTag adalah solusi penandaan pohon berbasis identitas digital (QR/ID unik) yang dikembangkan YOTA untuk memantau pertumbuhan, kesehatan, dan keberlangsungan hidup pohon pasca-penanaman secara transparan.',
                        'en' => 'BioTag is a digital tree-tagging and conservation monitoring solution developed by YOTA to transparently track tree species, survival, and growth after planting.',
                    ],
                    'features' => [
                        'id' => 'Penanda fisik tahan cuaca dengan kode unik, pencatatan spesies & tanggal tanam, pelacakan riwayat perawatan, serta integrasi pelaporan konservasi YOTA.',
                        'en' => 'Weather-resistant physical tree tags with unique IDs, species & planting logs, maintenance tracking, and YOTA conservation reporting integration.',
                    ],
                    'benefits' => [
                        'id' => 'Meningkatkan akuntabilitas program reboisasi, memudahkan pemantauan kelompok tani hutan & relawan, serta menjadi media edukasi keanekaragaman hayati bagi masyarakat.',
                        'en' => 'Improves reforestation accountability, simplifies monitoring for forest farmer groups and volunteers, and serves as an interactive biodiversity education tool.',
                    ],
                    'external_link' => null,
                ],
                [
                    'slug' => 'smart-farming-yota',
                    'category' => 'Technology & Innovation',
                    'banner_image' => 'kegiatan-yota/smart-hidroponik-pesantren/2.jpg',
                    'name' => [
                        'id' => 'Smart Farming YOTA',
                        'en' => 'YOTA Smart Farming System',
                    ],
                    'description' => [
                        'id' => 'Solusi pertanian cerdas berbasis sensor (SoilSense, WaterSense, dan otomasi irigasi) untuk membantu petani memantau kelembapan tanah, kualitas air, dan efisiensi pengelolaan lahan secara praktis.',
                        'en' => 'Sensor-driven smart agriculture suite (SoilSense, WaterSense, and automated irrigation) helping farmers monitor soil moisture, water quality, and field efficiency.',
                    ],
                    'features' => [
                        'id' => 'Sensor kelembapan tanah & pH, pemantauan ketersediaan air, otomasi penyiraman terjadwal, serta antarmuka monitoring ramah petani.',
                        'en' => 'Soil moisture & pH sensing, water monitoring, scheduled irrigation automation, and farmer-friendly monitoring dashboards.',
                    ],
                    'benefits' => [
                        'id' => 'Menghemat penggunaan air dan tenaga, menekan risiko gagal panen, serta mendorong modernisasi pertanian desa.',
                        'en' => 'Reduces water and labor waste, mitigates crop failure risks, and accelerates rural agricultural modernization.',
                    ],
                    'external_link' => null,
                ],
            ];

            foreach ($products as $p) {
                SocialProduct::updateOrCreate(
                    ['slug' => $p['slug']],
                    [
                        'category' => $p['category'],
                        'banner_image' => $p['banner_image'],
                        'name' => $p['name'],
                        'description' => $p['description'],
                        'features' => $p['features'],
                        'benefits' => $p['benefits'],
                        'external_link' => $p['external_link'],
                        'is_active' => true,
                        'published_by' => 'Yota Adiwidya Center · Products & Solutions',
                    ]
                );
            }
        }

        // =====================================================================
        // 2. 4 BUKU RESMI YOTA (/doc-center — kategori: buku)
        // =====================================================================
        if (Schema::hasTable('doc_publications')) {
            if (DB::getDriverName() === 'mysql') {
                try {
                    DB::statement("ALTER TABLE `doc_publications` MODIFY `category` VARCHAR(50) NOT NULL DEFAULT 'buku'");
                } catch (\Throwable $e) {
                    // Ignore if already altered or restricted
                }
            }

            $books = [
                [
                    'slug' => 'buku-hccd-human-centered-community-development',
                    'title' => [
                        'id' => 'HCCD (Human-Centered Community Development)',
                        'en' => 'HCCD (Human-Centered Community Development)',
                    ],
                    'description' => 'Panduan metodologi pengembangan komunitas berpusat pada manusia (Human-Centered Community Development) yang menjadi landasan perancangan program partisipatif Yayasan Yota Wujudkan Asa.',
                    'published_at' => Carbon::parse('2026-01-15'),
                ],
                [
                    'slug' => 'buku-generasi-resilience',
                    'title' => [
                        'id' => 'Buku Generasi Resilience',
                        'en' => 'Resilient Generation Book',
                    ],
                    'description' => 'Buku penguatan kapasitas dan kepemimpinan generasi muda dalam membangun ketangguhan sosial, ekologis, dan inovasi berkelanjutan dari akar rumput.',
                    'published_at' => Carbon::parse('2025-11-10'),
                ],
                [
                    'slug' => 'buku-anak-menanam-tanpa-tanah',
                    'title' => [
                        'id' => 'Petualangan Kebun Tanpa Tanah: Mengenal Hidroponik melalui STEAM',
                        'en' => 'Soilless Garden Adventure: Learning Hydroponics through STEAM',
                    ],
                    'description' => 'Buku bacaan edukatif ramah anak yang memperkenalkan teknik bercocok tanam modern tanpa tanah (hidroponik) melalui pendekatan STEAM dengan ilustrasi dan bahasa yang mudah dipahami.',
                    'cover_image' => 'docs/covers/buku-petualangan-kebun-tanpa-tanah.jpg',
                    'published_at' => Carbon::parse('2025-07-01'),
                ],
                [
                    'slug' => 'buku-anak-yota-siaga-bencana',
                    'title' => [
                        'id' => 'Buku Anak: YOTA Siaga Bencana',
                        'en' => 'Children’s Book: YOTA Disaster Preparedness',
                    ],
                    'description' => 'Buku edukasi keselamatan dan kesiapsiagaan bencana untuk anak usia sekolah dasar yang mengajarkan langkah perlindungan diri saat menghadapi gempa, banjir, dan situasi darurat secara ceria.',
                    'published_at' => Carbon::parse('2026-02-01'),
                ],
            ];

            foreach ($books as $b) {
                DocPublication::updateOrCreate(
                    ['slug' => $b['slug']],
                    [
                        'title' => $b['title'],
                        'category' => 'buku',
                        'description' => $b['description'],
                        'cover_image' => $b['cover_image'] ?? '',
                        'pdf_path' => '#',
                        'published_at' => $b['published_at'],
                        'is_verified' => true,
                    ]
                );
            }
        }

        // =====================================================================
        // 3. ARTIKEL PRESTASI: TRI FEBRIANSAH — FINALIS GENERA-Z BERBAKTI BCA 2026
        // =====================================================================
        if (Schema::hasTable('publications')) {
            Publication::updateOrCreate(
                ['slug' => 'tri-febriansah-direktur-eksekutif-yota-finalis-genera-z-berbakti-bca-2026-uin-bandung'],
                [
                    'type' => 'berita_resmi',
                    'title' => [
                        'id' => 'Tri Febriansah, Direktur Eksekutif YOTA, Pimpin Tim UIN Bandung Tembus Finalis Genera-Z Berbakti BCA 2026',
                        'en' => 'YOTA Executive Director Tri Febriansah Leads UIN Bandung Team to Genera-Z Berbakti BCA 2026 Finals',
                    ],
                    'description' => [
                        'id' => 'Direktur Eksekutif Yayasan Yota Wujudkan Asa, Tri Febriansah, terpilih sebagai Ketua Tim sekaligus Finalis Genera-Z Berbakti BCA 2026 mewakili UIN Sunan Gunung Djati Bandung dengan membawa inovasi pengabdian masyarakat berbasis teknologi tepat guna.',
                        'en' => 'Yayasan Yota Wujudkan Asa Executive Director Tri Febriansah led the UIN Sunan Gunung Djati Bandung delegation as Team Leader and Finalist of Genera-Z Berbakti BCA 2026 with community-driven appropriate technology innovations.',
                    ],
                    'content' => [
                        'id' => '<p>Kebanggaan tersendiri hadir bagi keluarga besar <strong>Yayasan Yota Wujudkan Asa (SIYOTA)</strong>. <strong>Tri Febriansah</strong>, Direktur Eksekutif YOTA, berhasil memimpin delegasi mahasiswa <strong>UIN Sunan Gunung Djati Bandung</strong> sebagai <strong>Ketua Tim sekaligus Finalis ajang nasional Genera-Z Berbakti BCA 2026</strong>.</p><p>Di panggung presentasi final Genera-Z Berbakti BCA 2026, Tri Febriansah memaparkan gagasan serta prototipe inovasi pengabdian masyarakat yang berangkat dari persoalan riil warga desa—memadukan pendekatan pemberdayaan komunitas (<em>Human-Centered Community Development</em>), penguatan UMKM, serta penerapan teknologi tepat guna yang dapat langsung dirasakan manfaatnya oleh masyarakat.</p><p>Capaian ini tidak hanya mencerminkan kapasitas kepemimpinan generasi muda di lingkungan kampus dan yayasan, tetapi juga memperkuat komitmen YOTA dalam menjembatani riset akademik, inovasi teknologi, dan aksi sosial nyata di akar rumput. Semangat kolaborasi yang dibawa dari panggung Genera-Z Berbakti BCA 2026 diharapkan terus menginspirasi para relawan, mahasiswa, dan mitra YOTA di seluruh Indonesia untuk membangun ketangguhan masyarakat secara berkelanjutan.</p>',
                        'en' => '<p>A proud milestone for <strong>Yayasan Yota Wujudkan Asa (SIYOTA)</strong>: Executive Director <strong>Tri Febriansah</strong> successfully led the <strong>UIN Sunan Gunung Djati Bandung</strong> student delegation as <strong>Team Leader and National Finalist of Genera-Z Berbakti BCA 2026</strong>.</p><p>On the national finals stage, Tri Febriansah presented a community-centered innovation prototype addressing real grassroots challenges—combining Human-Centered Community Development, local MSME empowerment, and practical appropriate technology built for lasting social impact.</p><p>This achievement reinforces YOTA’s commitment to bridging academic research, youth leadership, and tangible community resilience across Indonesia.</p>',
                    ],
                    'banner' => 'omc/banners/tri-febriansah-generaz-bca-2026.jpg',
                    'author' => 'Tim Redaksi YOTA',
                    'published_at' => Carbon::now(),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );
        }

        if (Schema::hasTable('publications')) {
            Publication::updateOrCreate(
                ['slug' => 'tim-dukungan-yota-raih-finalis-top-8-green-champions-2026-pertanian-regeneratif'],
                [
                    'type' => 'berita_resmi',
                    'title' => [
                        'id' => 'Tim Dukungan YOTA Tembus Finalis Top 8 Green Champions 2026 Lewat Inovasi Pertanian Regeneratif',
                        'en' => 'YOTA-Supported Team Named Top 8 Finalist at Green Champions 2026 with Regenerative Agriculture Innovation',
                    ],
                    'description' => [
                        'id' => 'Kelompok inovator muda yang didukung Yayasan Yota Wujudkan Asa berhasil meraih predikat Finalis Top 8 pada Awarding Day Green Champions 2026 (IDISS 2026) lewat gagasan dan solusi pertanian regeneratif berbasis teknologi.',
                        'en' => 'A young innovator team supported by Yayasan Yota Wujudkan Asa achieved Top 8 Finalist honors at the Green Champions 2026 Awarding Day (IDISS 2026) with a technology-enabled regenerative agriculture solution.',
                    ],
                    'content' => [
                        'id' => '<p>Prestasi membanggakan kembali ditorehkan oleh kelompok inovator muda yang didukung <strong>Yayasan Yota Wujudkan Asa (SIYOTA)</strong>. Pada ajang <strong>Awarding Day Green Champions 2026 — Indonesia Digital Innovation Sustainability Summit (IDISS 2026)</strong> yang diselenggarakan bersama <em>Green Democracy Institute</em>, tim berhasil menembus jajaran <strong>Finalis Top 8 Nasional</strong>.</p><p>Mengusung solusi <strong>pertanian regeneratif</strong> yang memadukan pemulihan kesuburan tanah, efisiensi sumber daya, serta pemanfaatan teknologi digital tepat guna bagi petani lokal, tim menunjukkan bahwa inovasi pemuda dapat menjawab tantangan krisis iklim sekaligus memperkuat ketahanan pangan masyarakat.</p><figure class="my-6 overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/green-champions-2026-2.jpg" alt="Panggung Awarding Day Green Champions 2026 IDISS" class="w-full max-h-[520px] object-contain bg-slate-950" loading="lazy"></figure><p>Dukungan pendampingan dan ekosistem inovasi YOTA menjadi bukti nyata komitmen yayasan dalam mendorong lahirnya generasi muda yang tidak hanya peduli terhadap isu lingkungan, tetapi juga mampu menghadirkan solusi berkelanjutan yang diakui di tingkat nasional.</p>',
                        'en' => '<p>A young innovator team supported by <strong>Yayasan Yota Wujudkan Asa (SIYOTA)</strong> earned <strong>Top 8 National Finalist</strong> honors at the <strong>Green Champions 2026 Awarding Day — Indonesia Digital Innovation Sustainability Summit (IDISS 2026)</strong> hosted with the Green Democracy Institute.</p><p>Championing a <strong>regenerative agriculture</strong> model that unites soil restoration, resource efficiency, and practical digital technology for local farmers, the team demonstrated how youth-led innovation can simultaneously tackle climate resilience and rural food security.</p><figure class="my-6 overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/green-champions-2026-2.jpg" alt="Green Champions 2026 Awarding Day Stage" class="w-full max-h-[520px] object-contain bg-slate-950" loading="lazy"></figure>',
                    ],
                    'banner' => 'omc/banners/green-champions-2026-1.jpg',
                    'author' => 'Tim Redaksi YOTA',
                    'published_at' => Carbon::now()->subMinute(),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );

            Publication::updateOrCreate(
                ['slug' => 'tim-pemuda-collaborative-action-2026-juara-2-expo-kkn-uin-bandung-2026'],
                [
                    'type' => 'berita_resmi',
                    'title' => [
                        'id' => 'Tim Pemuda Collaborative Action Program 2026 Raih Juara 2 pada Ekspose Hasil KKN UIN Bandung 2026',
                        'en' => 'Collaborative Action Program 2026 Youth Team Wins 2nd Place at UIN Bandung KKN Expo 2026',
                    ],
                    'description' => [
                        'id' => 'Kelompok pemuda pelaksana Collaborative Action Program (CAP) Desa Purbayani 2026 bersama YOTA Adiwidya Center berhasil meraih Juara 2 pada ajang Ekspose Hasil KKN 2026 LP2M UIN Sunan Gunung Djati Bandung.',
                        'en' => 'The Collaborative Action Program (CAP) Desa Purbayani 2026 youth team supported by YOTA Adiwidya Center won 2nd Place at the 2026 KKN Results Expo hosted by LP2M UIN Sunan Gunung Djati Bandung.',
                    ],
                    'content' => [
                        'id' => '<p>Prestasi membanggakan diraih oleh kelompok pemuda pelaksana <strong>Collaborative Action Program (CAP) Desa Purbayani 2026</strong> binaan <strong>Yayasan Yota Wujudkan Asa (YOTA Adiwidya Center)</strong>. Tim berhasil menyabet penghargaan <strong>Juara 2</strong> dalam ajang <strong>Ekspose Hasil KKN 2026</strong> bertema <em>“Mengekspose Hasil KKN Inovatif Berbasis Ekoteologi Menebar Rahmatan Lil Alamin”</em> yang diselenggarakan oleh <strong>LP2M Universitas Islam Negeri Sunan Gunung Djati Bandung</strong> di Aula Anwar Musaddad, Kampus 1 UIN SGD Bandung.</p><p>Di stan pameran Ekspose Hasil KKN 2026, tim memamerkan beragam luaran nyata hasil kolaborasi mahasiswa, masyarakat Desa Purbayani, dan ekosistem YOTA—mulai dari panduan metodologi <strong>HCCD (<em>Human-Centered Community Development</em>)</strong>, inisiatif <strong><em>Digital Village, Stronger Local Economy</em></strong>, prototipe <strong>pengolahan sampah organik berbasis budidaya maggot & ekonomi sirkular</strong>, maket desa, hingga <strong>portal digital interaktif Desa Purbayani</strong>.</p><div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-6"><figure class="overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/cap-2026-juara2-expo-kkn-2.jpg" alt="Stan pameran Collaborative Action Program 2026 menampilkan buku HCCD, Digital Village, dan budidaya maggot" class="w-full h-72 object-cover" loading="lazy"></figure><figure class="overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/cap-2026-juara2-expo-kkn-3.jpg" alt="Presentasi karya inovasi dan platform digital Collaborative Action Program 2026 di Expo KKN UIN Bandung" class="w-full h-72 object-cover" loading="lazy"></figure></div><p>Capaian Juara 2 ini menjadi pengakuan atas kuatnya kolaborasi lintas elemen antara generasi muda, kampus, dan masyarakat desa dalam menghadirkan program pengabdian yang berdampak nyata, terukur, dan berkelanjutan.</p>',
                        'en' => '<p>A proud milestone was achieved by the youth delegation of the <strong>Collaborative Action Program (CAP) Desa Purbayani 2026</strong>, supported by <strong>Yayasan Yota Wujudkan Asa (YOTA Adiwidya Center)</strong>, winning <strong>2nd Place</strong> at the <strong>2026 KKN Results Expo</strong> hosted by <strong>LP2M UIN Sunan Gunung Djati Bandung</strong> at Aula Anwar Musaddad.</p><p>At the exhibition booth, the team showcased concrete grassroots outcomes—including the <strong>HCCD (Human-Centered Community Development)</strong> handbook, the <strong>Digital Village, Stronger Local Economy</strong> initiative, a <strong>circular organic waste & maggot bioconversion</strong> showcase, village models, and the Desa Purbayani digital platform.</p><div class="grid grid-cols-1 md:grid-cols-2 gap-4 my-6"><figure class="overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/cap-2026-juara2-expo-kkn-2.jpg" alt="CAP 2026 exhibition booth displaying HCCD handbook, Digital Village, and maggot bioconversion" class="w-full h-72 object-cover" loading="lazy"></figure><figure class="overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/cap-2026-juara2-expo-kkn-3.jpg" alt="CAP 2026 booth presentation at UIN Bandung KKN Expo 2026" class="w-full h-72 object-cover" loading="lazy"></figure></div>',
                    ],
                    'banner' => 'omc/banners/cap-2026-juara2-expo-kkn-1.jpg',
                    'author' => 'Tim Redaksi YOTA',
                    'published_at' => Carbon::now()->addMinute(),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );

            Publication::updateOrCreate(
                ['slug' => 'yota-adiwidya-center-menang-pfmuda-pertamina-foundation-kategori-sociopreneur'],
                [
                    'type' => 'berita_resmi',
                    'title' => [
                        'id' => 'Yota Adiwidya Center Raih Kemenangan di Ajang PFmuda Pertamina Foundation Kategori Sociopreneur',
                        'en' => 'Yota Adiwidya Center Wins Pertamina Foundation PFmuda Award in the Sociopreneur Category',
                    ],
                    'description' => [
                        'id' => 'Yota Adiwidya Center (Yayasan Yota Wujudkan Asa) berhasil menjadi pemenang pada kompetisi proyek sosial nasional PFmuda yang diselenggarakan oleh Pertamina Foundation pada kategori Sociopreneur.',
                        'en' => 'Yota Adiwidya Center (Yayasan Yota Wujudkan Asa) has been named a winner of Pertamina Foundation’s national youth social project competition, PFmuda, in the Sociopreneur category.',
                    ],
                    'content' => [
                        'id' => '<p>Capaian strategis kembali diraih oleh <strong>Yota Adiwidya Center (Yayasan Yota Wujudkan Asa)</strong> di tingkat nasional. Yota Adiwidya Center resmi terpilih sebagai <strong>pemenang kompetisi proyek sosial PFmuda (Pertamina Foundation Muda)</strong> yang diselenggarakan oleh <strong>Pertamina Foundation</strong> pada <strong>Kategori Sociopreneur</strong>.</p><p>PFmuda merupakan program inkubasi dan kompetisi proyek sosial bergengsi dari Pertamina Foundation yang menjaring inisiatif-inisiatif terbaik generasi muda Indonesia dalam menjawab persoalan sosial, ekonomi, dan lingkungan secara berkelanjutan. Pada <strong>Kategori Sociopreneur</strong>, Yota Adiwidya Center dinilai unggul karena mampu merancang model kewirausahaan sosial yang memadukan pemberdayaan masyarakat akar rumput, pemanfaatan teknologi tepat guna, serta keberlanjutan ekonomi komunitas.</p><p>Melalui pendekatan <em>Human-Centered Community Development</em> (HCCD) dan ekosistem inovasi yang dibangun bersama pemuda serta komunitas lokal, Yota Adiwidya Center berkomitmen memastikan setiap intervensi tidak berhenti sebagai kegiatan sesaat, melainkan tumbuh menjadi solusi sosial-ekonomi yang mandiri dan terukur dampaknya.</p><p>Kemenangan di PFmuda Pertamina Foundation Kategori Sociopreneur ini menjadi pemacu semangat sekaligus penguatan kolaborasi bagi seluruh pengurus, relawan, dan mitra YOTA untuk terus memperluas skala dampak—membangun ketangguhan masyarakat Indonesia dari akar rumput (<em>Building Resilience from the Ground Up</em>).</p>',
                        'en' => '<p><strong>Yota Adiwidya Center (Yayasan Yota Wujudkan Asa)</strong> has achieved a major national milestone by winning <strong>PFmuda (Pertamina Foundation Muda)</strong>, the flagship youth social project competition organized by <strong>Pertamina Foundation</strong>, in the <strong>Sociopreneur Category</strong>.</p><p>Recognizing impactful youth-led initiatives across Indonesia, PFmuda’s Sociopreneur track spotlights ventures that unite social innovation, grassroots community empowerment, appropriate technology, and sustainable economic models. Yota Adiwidya Center stood out for its <em>Human-Centered Community Development</em> (HCCD) approach and measurable community resilience impact.</p><p>This recognition energizes YOTA’s team, volunteers, and partners to scale inclusive social entrepreneurship and continue <em>Building Resilience from the Ground Up</em> across Indonesia.</p>',
                    ],
                    'banner' => '',
                    'author' => 'Tim Redaksi YOTA',
                    'published_at' => Carbon::now()->addMinutes(2),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );

            Publication::updateOrCreate(
                ['slug' => 'kelompok-inovator-yota-finalis-pfsains-pertamina-foundation-2026'],
                [
                    'type' => 'berita_resmi',
                    'title' => [
                        'id' => 'Kelompok Inovator YOTA Tembus Finalis PFsains Pertamina Foundation 2026',
                        'en' => 'YOTA Innovator Team Named Finalist at Pertamina Foundation PFsains 2026',
                    ],
                    'description' => [
                        'id' => 'Kelompok riset dan inovasi binaan Yayasan Yota Wujudkan Asa (Yota Adiwidya Center) berhasil melaju sebagai Finalis ajang nasional PFsains 2026 yang diselenggarakan oleh Pertamina Foundation.',
                        'en' => 'A research and innovation team from Yayasan Yota Wujudkan Asa (Yota Adiwidya Center) has been selected as a National Finalist at Pertamina Foundation’s PFsains 2026.',
                    ],
                    'content' => [
                        'id' => '<p>Kabar membanggakan kembali datang dari ekosistem riset dan teknologi <strong>Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)</strong>. Kelompok inovator binaan YOTA berhasil menembus jajaran <strong>Finalis PFsains (Pertamina Foundation Sains) 2026</strong>, kompetisi inovasi sains dan teknologi energi serta keberlanjutan tingkat nasional yang diselenggarakan oleh <strong>Pertamina Foundation</strong>.</p><p>PFsains merupakan wadah apresiasi bagi para peneliti, akademisi, dan inovator muda Indonesia yang menghadirkan terobosan ilmiah serta teknologi tepat guna untuk mendukung transisi energi, efisiensi sumber daya, dan solusi berkelanjutan bagi masyarakat. Keberhasilan kelompok YOTA menembus tahap finalis menunjukkan kuatnya kualitas riset terapan dan pengembangan prototipe yang dibangun di bawah bidang <strong>Innovation & Research</strong> YOTA.</p><p>Pencapaian di PFsains 2026 ini melengkapi deretan prestasi Yota Adiwidya Center di kancah nasional bersama Pertamina Foundation—membuktikan bahwa riset ilmiah yang berakar pada kebutuhan nyata masyarakat mampu melahirkan inovasi berdampak luas dan berkelanjutan.</p>',
                        'en' => '<p>Another proud national achievement for <strong>Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)</strong>: a research and innovation team nurtured within the YOTA ecosystem has been named a <strong>National Finalist at PFsains (Pertamina Foundation Sains) 2026</strong>, organized by <strong>Pertamina Foundation</strong>.</p><p>PFsains spotlights high-impact scientific breakthroughs and practical technologies advancing sustainability, resource efficiency, and community resilience. Reaching the finalist stage underscores the strength of YOTA’s <strong>Innovation & Research</strong> program area in turning applied science into real-world grassroots solutions.</p>',
                    ],
                    'banner' => '',
                    'author' => 'Tim Redaksi YOTA',
                    'published_at' => Carbon::now()->addMinutes(3),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );

            Publication::updateOrCreate(
                ['slug' => 'sinergi-kolaboratif-yota-dan-mahasiswa-uin-bandung-dorong-pengelolaan-sampah-berkelanjutan-di-desa-purbayani'],
                [
                    'type' => 'lingkungan',
                    'title' => [
                        'id' => 'Sinergi Kolaboratif YOTA dan Mahasiswa UIN Bandung Dorong Pengelolaan Sampah Berkelanjutan di Desa Purbayani',
                        'en' => 'Collaborative Synergy of YOTA and UIN Bandung Students Advances Sustainable Waste Management in Purbayani Village',
                    ],
                    'description' => [
                        'id' => 'Garut, 2026 — PT YOTA INOVASI NUSANTARA bersinergi bersama Yayasan YOTA Wujudkan Asa, mahasiswa UIN Sunan Gunung Djati Bandung, Pemerintah Desa Purbayani, dan DLH Kabupaten Garut membangun saung maggot, mesin pencacah, komposter, serta edukasi pengelolaan sampah berkelanjutan di Desa Purbayani.',
                        'en' => 'Garut, 2026 — PT YOTA INOVASI NUSANTARA, Yayasan YOTA Wujudkan Asa, UIN Sunan Gunung Djati Bandung students, Purbayani Village Government, and Garut Environmental Agency built maggot bioconversion huts, shredders, composters, and community waste education in Purbayani Village.',
                    ],
                    'content' => [
                        'id' => '<p><strong>Garut, 2026</strong> — Upaya membangun lingkungan yang lebih bersih dan berkelanjutan membutuhkan kolaborasi dari berbagai pihak. Semangat tersebut diwujudkan melalui kegiatan sosial dan pengabdian masyarakat yang dilaksanakan secara kolaboratif oleh PT YOTA INOVASI NUSANTARA, melalui sinergi bersama Yayasan YOTA Wujudkan Asa, mahasiswa UIN Sunan Gunung Djati Bandung, Pemerintah Desa Purbayani, serta Dinas Lingkungan Hidup (DLH) Kabupaten Garut.</p>'
                            . '<figure class="my-6 overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/sinergi-kolaboratif-yota-uin-bandung-purbayani-2.jpg" alt="Sinergi Kolaboratif YOTA dan Mahasiswa UIN Bandung di Desa Purbayani" class="w-full max-h-[520px] object-cover" loading="lazy"></figure>'
                            . '<p>Kegiatan yang dilaksanakan di Desa Purbayani, Kabupaten Garut ini berfokus pada penguatan pengelolaan sampah, khususnya sampah organik yang berasal dari aktivitas masyarakat dan kegiatan wisata di kawasan pantai.</p>'
                            . '<p>Tingginya aktivitas wisata di kawasan tersebut turut menghasilkan timbulan sampah yang perlu mendapatkan penanganan secara tepat. Melihat kondisi tersebut, kolaborasi berbagai pihak diarahkan tidak hanya pada kegiatan bersih-bersih, tetapi pada pembangunan fasilitas pengelolaan sampah yang dapat dimanfaatkan dan dikembangkan oleh masyarakat secara berkelanjutan.</p>'
                            . '<h3>Membangun Fasilitas Pengelolaan Sampah dari Hulu</h3>'
                            . '<p>Melalui program ini, tim bersama masyarakat Desa Purbayani membangun sejumlah fasilitas pendukung pengelolaan sampah organik.</p>'
                            . '<p>Salah satu fasilitas utama yang dibangun adalah <strong>saung maggot</strong>, yang menjadi bagian dari upaya pemanfaatan sampah organik menjadi sumber daya yang memiliki nilai guna. Selain itu, program juga menghadirkan <strong>mesin pencacah, fasilitas komposter, perangkat pengolahan dan pembakaran sampah</strong>, serta berbagai sarana pendukung lainnya.</p>'
                            . '<p>Fasilitas tersebut diharapkan dapat menjadi bagian dari sistem pengelolaan sampah di tingkat desa, sehingga sampah yang dihasilkan dari aktivitas masyarakat maupun wisatawan dapat mulai ditangani secara lebih terstruktur. Tidak hanya membangun fasilitas, program ini juga dilengkapi dengan penyediaan tempat sampah di sejumlah titik strategis sebagai upaya mendorong kebiasaan membuang dan memilah sampah pada tempatnya.</p>'
                            . '<h3>Edukasi Menjadi Bagian Penting dari Program</h3>'
                            . '<figure class="my-6 overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/sinergi-kolaboratif-yota-uin-bandung-purbayani-3.jpg" alt="Edukasi Pengelolaan Sampah kepada Masyarakat dan Sekolah di Desa Purbayani" class="w-full max-h-[520px] object-cover" loading="lazy"></figure>'
                            . '<p>YOTA memandang bahwa pembangunan fasilitas tidak akan memberikan dampak maksimal tanpa adanya perubahan pengetahuan dan perilaku masyarakat. Karena itu, kegiatan juga diisi dengan edukasi kepada masyarakat dan sosialisasi mengenai pengelolaan sampah, termasuk pentingnya pemilahan dan pengolahan sampah sejak dari sumbernya.</p>'
                            . '<p>Edukasi juga dilakukan kepada lingkungan sekolah sebagai bagian dari upaya membangun kesadaran generasi muda terhadap persoalan lingkungan. Melalui pendekatan tersebut, anak-anak dan masyarakat tidak hanya diperkenalkan pada persoalan sampah, tetapi juga diajak memahami bahwa sampah dapat dikelola dan dimanfaatkan kembali apabila ditangani dengan metode yang tepat.</p>'
                            . '<h3>Kolaborasi sebagai Kekuatan Utama</h3>'
                            . '<p>Kegiatan di Desa Purbayani menjadi contoh bahwa persoalan sosial dan lingkungan membutuhkan pendekatan kolaboratif. PT YOTA INOVASI NUSANTARA bersama Yayasan YOTA Wujudkan Asa hadir membawa pendekatan dan dukungan program, sementara mahasiswa UIN Sunan Gunung Djati Bandung terlibat dalam proses pelaksanaan kegiatan sosial dan edukasi di lapangan. Di sisi lain, sinergi dengan Dinas Lingkungan Hidup Kabupaten Garut serta Pemerintah Desa Purbayani menjadi bagian penting dalam memastikan program dapat berjalan sesuai dengan kondisi dan kebutuhan masyarakat setempat.</p>'
                            . '<h3>Bukan Sekadar Membangun Fasilitas</h3>'
                            . '<figure class="my-6 overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/sinergi-kolaboratif-yota-uin-bandung-purbayani-4.jpg" alt="Pembangunan Kemandirian Pengelolaan Lingkungan Desa Purbayani" class="w-full max-h-[520px] object-cover" loading="lazy"></figure>'
                            . '<p>Bagi YOTA, program ini bukan sekadar tentang membangun saung maggot, memasang tempat sampah, atau menyediakan peralatan pengolahan sampah. Lebih dari itu, kegiatan ini merupakan bagian dari upaya membangun kesadaran dan kemandirian masyarakat dalam mengelola lingkungan di wilayahnya sendiri.</p>'
                            . '<p>Desa memiliki potensi besar untuk mengembangkan sistem pengelolaan sampah yang sesuai dengan karakter wilayahnya. Terlebih, Desa Purbayani memiliki aktivitas wisata yang menjadi bagian dari kehidupan ekonomi masyarakat. Karena itu, pengelolaan sampah menjadi bagian penting dalam menjaga keberlanjutan lingkungan sekaligus mendukung keberlangsungan aktivitas wisata di kawasan tersebut.</p>'
                            . '<h3>Menjadi Awal dari Kolaborasi yang Lebih Panjang</h3>'
                            . '<p>PT YOTA INOVASI NUSANTARA berharap kegiatan yang dilaksanakan di Desa Purbayani dapat menjadi awal yang baik dari kolaborasi jangka panjang antara YOTA, pemerintah desa, masyarakat, mahasiswa, serta berbagai pihak lainnya.</p>'
                            . '<blockquote>“Kami berharap apa yang dilakukan bersama di Desa Purbayani ini dapat menjadi awal yang baik. Bukan hanya berhenti pada pembangunan fasilitas, tetapi dapat terus berkembang menjadi gerakan bersama yang memberikan manfaat bagi masyarakat dan lingkungan.”</blockquote>'
                            . '<p>YOTA juga menyampaikan apresiasi dan terima kasih kepada seluruh pihak yang telah terlibat dalam pelaksanaan kegiatan, khususnya Pemerintah Desa Purbayani, Dinas Lingkungan Hidup Kabupaten Garut, mahasiswa UIN Sunan Gunung Djati Bandung, serta seluruh masyarakat yang telah menerima dan mendukung kegiatan ini.</p>'
                            . '<p>Sebab pada akhirnya, perubahan tidak selalu dimulai dari sesuatu yang besar. Ia dapat dimulai dari satu desa, satu fasilitas, satu kelompok masyarakat, dan sekelompok anak muda yang memilih untuk turun tangan. Dari Purbayani, sebuah langkah kecil untuk lingkungan diharapkan dapat tumbuh menjadi gerakan kolaboratif yang lebih besar.</p>',
                        'en' => '<p><strong>Garut, 2026</strong> — Building a cleaner and more sustainable environment requires multi-stakeholder collaboration. Through joint action uniting PT YOTA INOVASI NUSANTARA, Yayasan YOTA Wujudkan Asa, students of UIN Sunan Gunung Djati Bandung, the Purbayani Village Government, and the Garut Regency Environmental Agency (DLH), a sustainable waste management ecosystem has been established in coastal Purbayani Village.</p>'
                            . '<figure class="my-6 overflow-hidden rounded-2xl border border-slate-200"><img src="/storage/omc/banners/sinergi-kolaboratif-yota-uin-bandung-purbayani-2.jpg" alt="YOTA and UIN Bandung Collaborative Action in Purbayani" class="w-full max-h-[520px] object-cover" loading="lazy"></figure>'
                            . '<p>Key infrastructure built together with local residents includes a <strong>maggot bioconversion house (saung maggot)</strong>, organic waste shredder, composting units, and strategic waste bins—paired with community and school environmental literacy sessions so coastal tourism and village ecosystems thrive together sustainably.</p>',
                    ],
                    'banner' => 'omc/banners/sinergi-kolaboratif-yota-uin-bandung-purbayani.jpg',
                    'author' => 'Tim Riset YOIN & Redaksi YOTA',
                    'published_at' => Carbon::parse('2026-09-06 08:41:21'),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );

            Publication::updateOrCreate(
                ['slug' => 'yota-jaga-bencana-anak-2026-hadir-segera-open-recruitment-yuk-ikuti'],
                [
                    'type' => 'bencana',
                    'title' => [
                        'id' => 'YOTA Jaga Bencana Anak 2026 Hadir! Segera Open Recruitment Relawan & Kolaborator — Yuk Ikuti!',
                        'en' => 'YOTA Jaga Bencana Anak 2026 Is Here! Volunteer & Collaborator Open Recruitment Coming Soon — Join Us!',
                    ],
                    'description' => [
                        'id' => 'Program unggulan YOTA Jaga Bencana Anak 2026 resmi hadir membawa edukasi kesiapsiagaan bencana ramah anak, board game SAVIORA, robot edukasi, alat peraga mitigasi, dan simulasi sekolah. Segera Open Recruitment relawan muda — yuk ikuti melalui YOTA Hub!',
                        'en' => 'YOTA Jaga Bencana Anak 2026 launches child-friendly disaster preparedness education featuring the SAVIORA board game, educational robotics, mitigation kits, and school emergency drills. Open recruitment for youth volunteers opens soon via YOTA Hub!',
                    ],
                    'content' => [
                        'id' => '<p><strong>Bandung, 2026</strong> — Kabar gembira bagi seluruh generasi muda, pendidik, dan pegiat kemanusiaan di Indonesia! <strong>Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)</strong> secara resmi menghadirkan program unggulan <strong>YOTA Jaga Bencana Anak 2026</strong> di bawah bidang strategis <strong>Disaster Resilience</strong>.</p>'
                            . '<p>Berangkat dari kenyataan bahwa anak-anak merupakan salah satu kelompok paling rentan saat terjadi bencana alam seperti banjir, gempa bumi, dan cuaca ekstrem, <strong>YOTA Jaga Bencana Anak 2026</strong> dirancang khusus agar edukasi keselamatan bencana menjadi <strong>menyenangkan, mudah dipahami, dan aplikatif</strong> di lingkungan sekolah maupun keluarga.</p>'
                            . '<h3>Apa Saja yang Hadir di YOTA Jaga Bencana Anak 2026?</h3>'
                            . '<ul>'
                            . '<li><strong>Edukasi Interaktif &amp; Buku Anak YOTA Siaga Bencana:</strong> Pembelajaran langkah perlindungan diri saat darurat dengan bahasa ramah anak.</li>'
                            . '<li><strong>Permainan Edukatif &amp; Board Game SAVIORA:</strong> Bermain sambil belajar strategi evakuasi, pemetaan risiko, dan kerja sama tim menghadapi bencana.</li>'
                            . '<li><strong>Robot Edukasi, Alat Peraga Mitigasi &amp; Early Warning System (EWS):</strong> Pengenalan teknologi peringatan dini dan simulasi tanggap darurat secara langsung bersama siswa dan guru.</li>'
                            . '<li><strong>Simulasi Evakuasi Sekolah &amp; Komunitas:</strong> Latihan terpadu bersama relawan, guru, orang tua, dan pemangku kepentingan daerah.</li>'
                            . '</ul>'
                            . '<h3>Segera Open Recruitment — Yuk Ikuti!</h3>'
                            . '<p>Dalam waktu dekat, YOTA akan segera membuka <strong>Open Recruitment Relawan &amp; Kolaborator YOTA Jaga Bencana Anak 2026</strong> untuk mahasiswa, pemuda, fasilitator edukasi anak, tim kreatif &amp; dokumentasi, serta relawan teknologi kebencanaan.</p>'
                            . '<p>Jangan sampai terlewat! Segera siapkan akun Anda di <strong><a href="https://hub.siyota.or.id" target="_blank" rel="noopener">YOTA Hub (hub.siyota.or.id)</a></strong> dan pantau terus pembaruan resmi di <strong>siyota.or.id</strong> untuk jadwal pendaftaran, persyaratan, serta rangkaian pembekalan relawan. Mari bergerak bersama melindungi masa depan anak-anak Indonesia!</p>',
                        'en' => '<p><strong>Bandung, 2026</strong> — <strong>Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)</strong> proudly presents <strong>YOTA Jaga Bencana Anak 2026</strong> under our <strong>Disaster Resilience</strong> program area—bringing joyful, hands-on disaster preparedness to elementary schools and families.</p>'
                            . '<p>Combining the <strong>SAVIORA disaster-education board game</strong>, illustrated children’s books, educational robotics, early warning prototypes, and school evacuation drills, the initiative equips children with lifelong safety skills.</p>'
                            . '<p><strong>Open Recruitment Coming Soon!</strong> Youth volunteers, child-education facilitators, creative storytellers, and tech mentors are invited to pre-register via <strong><a href="https://hub.siyota.or.id" target="_blank" rel="noopener">YOTA Hub (hub.siyota.or.id)</a></strong>.</p>',
                    ],
                    'banner' => 'omc/banners/yota-jaga-bencana-anak-2026-banner.jpg',
                    'author' => 'Tim Redaksi & Program YOTA',
                    'published_at' => Carbon::now()->addMinutes(5),
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );
        }

        if (Schema::hasTable('galleries')) {
            Gallery::updateOrCreate(
                ['slug' => 'cap-2026-juara-2-expo-kkn-uin-bandung-1'],
                [
                    'title' => 'Juara 2 Ekspose Hasil KKN UIN Bandung 2026 — Tim Pemuda Collaborative Action Program 2026',
                    'image' => 'omc/banners/cap-2026-juara2-expo-kkn-1.jpg',
                    'category' => 'Youth Development',
                    'description' => 'Kelompok pemuda Collaborative Action Program Desa Purbayani 2026 meraih Juara 2 di Ekspose Hasil KKN 2026 LP2M UIN Sunan Gunung Djati Bandung.',
                    'is_active' => true,
                    'order' => 1,
                ]
            );
            Gallery::updateOrCreate(
                ['slug' => 'cap-2026-juara-2-expo-kkn-uin-bandung-2'],
                [
                    'title' => 'Booth Pameran Collaborative Action Program 2026 — HCCD, Digital Village & Maggot',
                    'image' => 'omc/banners/cap-2026-juara2-expo-kkn-2.jpg',
                    'category' => 'Youth Development',
                    'description' => 'Tampilan karya buku HCCD, infografis Digital Village, maket desa, dan budidaya maggot tim CAP 2026 di Expo KKN UIN Bandung.',
                    'is_active' => true,
                    'order' => 2,
                ]
            );
            Gallery::updateOrCreate(
                ['slug' => 'cap-2026-juara-2-expo-kkn-uin-bandung-3'],
                [
                    'title' => 'Showcase Platform Digital & Inovasi Desa Purbayani di Ekspose KKN UIN Bandung 2026',
                    'image' => 'omc/banners/cap-2026-juara2-expo-kkn-3.jpg',
                    'category' => 'Youth Development',
                    'description' => 'Tim Collaborative Action Program 2026 mempresentasikan ekosistem digital desa dan publikasi HCCD kepada pengunjung Expo KKN UIN Bandung.',
                    'is_active' => true,
                    'order' => 3,
                ]
            );
            Gallery::updateOrCreate(
                ['slug' => 'tri-febriansah-finalis-generaz-berbakti-bca-2026'],
                [
                    'title' => 'Tri Febriansah — Ketua Tim & Finalis Genera-Z Berbakti BCA 2026 (UIN Bandung)',
                    'image' => 'omc/banners/tri-febriansah-generaz-bca-2026.jpg',
                    'category' => 'Youth Development',
                    'description' => 'Presentasi finalis Genera-Z Berbakti BCA 2026 oleh Tri Febriansah, Direktur Eksekutif Yayasan Yota Wujudkan Asa mewakili UIN Sunan Gunung Djati Bandung.',
                    'is_active' => true,
                    'order' => 1,
                ]
            );
            Gallery::updateOrCreate(
                ['slug' => 'green-champions-2026-tim-pertanian-regeneratif-1'],
                [
                    'title' => 'Tim Dukungan YOTA — Finalis Top 8 Green Champions 2026 (IDISS 2026)',
                    'image' => 'omc/banners/green-champions-2026-1.jpg',
                    'category' => 'Innovation & Research',
                    'description' => 'Kelompok inovator muda dukungan YOTA yang menjadi Finalis Top 8 Green Champions 2026 dengan inovasi pertanian regeneratif.',
                    'is_active' => true,
                    'order' => 2,
                ]
            );
            Gallery::updateOrCreate(
                ['slug' => 'green-champions-2026-awarding-stage-2'],
                [
                    'title' => 'Awarding Day Green Champions 2026 — Penganugerahan Finalis Top 8 Pertanian Regeneratif',
                    'image' => 'omc/banners/green-champions-2026-2.jpg',
                    'category' => 'Innovation & Research',
                    'description' => 'Momen penganugerahan Finalis Top 8 Green Champions 2026 pada Indonesia Digital Innovation Sustainability Summit (IDISS 2026).',
                    'is_active' => true,
                    'order' => 3,
                ]
            );
        }
    }
}
