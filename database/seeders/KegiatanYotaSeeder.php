<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\ImpactArea;
use App\Models\Program;
use App\Models\Publication;
use App\Models\SocialProduct;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class KegiatanYotaSeeder extends Seeder
{
    public function run(): void
    {
        $areasByCode = Schema::hasTable('impact_areas')
            ? ImpactArea::all()->keyBy('code')
            : collect();

        $activities = [
            [
                'slug' => 'collaborative-action-program-2026',
                'title_id' => 'Collaborative Action Program 2026: Menjaga yang Sudah Tumbuh di Desa Purbayani',
                'title_en' => 'Collaborative Action Program 2026: Sustaining Growth in Purbayani Village',
                'area_codes' => ['01', '02', '03'],
                'area_label' => 'Youth Development',
                'pub_type' => 'berita_resmi',
                'status' => 'ongoing',
                'date' => '2026-04-12',
                'end_date' => '2026-12-31',
                'location_name' => 'Desa Purbayani, Kec. Caringin, Kab. Garut, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Desa Purbayani, Kecamatan Caringin, Kabupaten Garut, Jawa Barat',
                'coordinates' => '-7.5150, 107.4795',
                'quota_total' => 100,
                'quota_used' => 65,
                'photos' => 6,
                'target_id' => 'Pemerintah Desa Purbayani, pemuda lokal, kelompok pengelola sampah, dan relawan CAP 2026',
                'target_en' => 'Purbayani Village Government, local youth, waste management groups, and CAP 2026 volunteers',
                'method_id' => 'Serah terima program kolaboratif, peningkatan kapasitas pengelolaan sampah desa, pendampingan masyarakat pesisir, inkubasi relawan muda, serta ekspos hasil kolaborasi.',
                'method_en' => 'Collaborative program handover, village waste management capacity building, coastal community mentoring, youth volunteer incubation, and impact exhibition.',
                'goal_id' => 'Menguatkan keberlanjutan pengelolaan sampah dan pemberdayaan masyarakat Desa Purbayani, Kecamatan Caringin, Kabupaten Garut melalui serah terima program dan peningkatan kapasitas kolaboratif bertema Menjaga yang Sudah Tumbuh — yang turut menghantarkan tim pemuda CAP 2026 meraih Juara 2 di Ekspose Hasil KKN UIN Bandung 2026.',
                'goal_en' => 'Strengthening sustainable village waste management and community empowerment in Purbayani, Caringin, Garut under the theme Sustaining What Has Grown — earning the CAP 2026 youth team 2nd Place at the UIN Bandung KKN Results Expo 2026.',
                'article_id' => '<p>Yayasan Yota Wujudkan Asa bersama <strong>PT Yota Inovasi Nusantara</strong> dan <strong>Pemerintah Desa Purbayani</strong> resmi menggelar rangkaian <strong>Collaborative Action Program (CAP) 2026</strong> bertema <strong><em>"Menjaga yang Sudah Tumbuh"</em></strong> di Desa Purbayani, Kecamatan Caringin, Kabupaten Garut, Jawa Barat.</p><p>Kegiatan ini mencakup <strong>serah terima dokumen program</strong> secara resmi bersama Pemerintah Desa Purbayani dan unsur Babinsa TNI AD setempat, dilanjutkan dengan sesi <strong>peningkatan kapasitas pengelolaan sampah desa</strong> yang melibatkan perangkat desa, tokoh masyarakat, kelompok pengelola sampah lokal, serta relawan muda YOTA.</p><p>Melalui pendekatan kolaboratif yang memadukan semangat pemuda, kearifan warga pesisir Garut selatan, metodologi <em>Human-Centered Community Development</em> (HCCD), dan inovasi digital desa, tim pemuda CAP 2026 juga berhasil meraih penghargaan <strong>Juara 2 pada ajang Ekspose Hasil KKN 2026 LP2M UIN Sunan Gunung Djati Bandung</strong>.</p>',
                'article_en' => '<p>Yayasan Yota Wujudkan Asa together with <strong>PT Yota Inovasi Nusantara</strong> and the <strong>Purbayani Village Government</strong> officially carried out <strong>Collaborative Action Program (CAP) 2026</strong> themed <strong><em>"Menjaga yang Sudah Tumbuh"</em></strong> in Purbayani Village, Caringin, Garut Regency, West Java.</p><p>The milestone featured the formal program handover with village leadership and local Babinsa representatives, community waste management workshops, and HCCD-driven digital village initiatives—earning the CAP 2026 youth team <strong>2nd Place at the 2026 KKN Results Expo hosted by LP2M UIN Sunan Gunung Djati Bandung</strong>.</p>',
            ],
            [
                'slug' => 'penjajakan-pesantren-ekonomi-sirkular',
                'title_id' => 'Penjajakan & Kunjungan Kerja Sama Pesantren Berbasis Ekonomi Sirkular',
                'title_en' => 'Partnership Exploration Visit to Circular Economy Pesantren',
                'area_codes' => ['02', '03', '04'],
                'area_label' => 'Community Empowerment',
                'pub_type' => 'berita_resmi',
                'status' => 'ongoing',
                'date' => '2026-04-10',
                'end_date' => '2026-12-31',
                'location_name' => 'Pesantren Ekonomi Sirkular Mitra, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Pesantren Mitra Ekonomi Sirkular, Jawa Barat',
                'coordinates' => '-7.2410, 107.8650',
                'quota_total' => 50,
                'quota_used' => 15,
                'photos' => 8,
                'target_id' => 'Pengasuh pesantren, pengelola unit usaha sirkular, santri, dan tim inovasi YOTA',
                'target_en' => 'Pesantren leadership, circular economy managers, students, and the YOTA innovation team',
                'method_id' => 'Silaturahmi kelembagaan, survei lapangan ekosistem pertanian-perikanan-pengolahan limbah organik terpadu, demo perangkat sensor IoT YOTA, dan perumusan rencana kerja sama.',
                'method_en' => 'Institutional dialogue, field assessment of integrated farming-aquaculture-organic waste systems, YOTA IoT sensor demonstration, and partnership co-design.',
                'goal_id' => 'Melakukan penjajakan dan kunjungan lapangan ke pesantren yang telah menerapkan ekosistem ekonomi sirkular untuk merancang kolaborasi jangka panjang dalam penguatan pertanian terpadu, teknologi monitoring IoT, dan kemandirian pangan pesantren.',
                'goal_en' => 'Conducting a partnership exploration visit to a circular-economy Islamic boarding school to co-design long-term collaboration in integrated agriculture, IoT monitoring, and food self-reliance.',
                'article_id' => '<p>Tim Yayasan Yota Wujudkan Asa melaksanakan <strong>kunjungan silaturahmi dan penjajakan kerja sama</strong> ke lingkungan pesantren yang telah mempraktikkan model <strong>ekonomi sirkular terpadu</strong> di Jawa Barat.</p><p>Dalam kunjungan ini, tim berdiskusi hangat bersama pengasuh dan pengelola pesantren sembari meninjau langsung berbagai unit ketahanan pangan dan pengelolaan lingkungan yang saling terhubung—mulai dari <strong>budidaya kebun buah naga dan tanaman pangan</strong>, <strong>kolam perikanan</strong>, <strong>unit pengolahan organik terpadu</strong>, hingga <strong>pengujian awal perangkat sensor IoT monitoring lingkungan dan benih tanaman</strong> bersama tim lapangan.</p><p>Ke depannya, Yayasan Yota Wujudkan Asa dan pihak pesantren merencanakan <strong>kolaborasi strategis berkelanjutan</strong> untuk mengintegrasikan teknologi tepat guna YOTA, pendampingan pemberdayaan komunitas, serta replikasi praktik baik ekonomi sirkular pesantren ke wilayah binaan lainnya.</p>',
                'article_en' => '<p>The Yayasan Yota Wujudkan Asa team conducted a <strong>partnership exploration and field assessment visit</strong> to an Islamic boarding school pioneering an <strong>integrated circular economy model</strong> in West Java.</p><p>Alongside warm dialogues with pesantren leadership, the team toured interconnected food-security and eco-management units—spanning dragon fruit and crop plots, aquaculture ponds, organic waste cycling—and showcased YOTA’s portable IoT monitoring prototypes to lay the groundwork for future collaboration.</p>',
            ],
            [
                'slug' => 'smart-hidroponik-pesantren',
                'title_id' => 'Smart Hidroponik Pesantren: Instalasi Agronex by YOTA & Edukasi Menanam Tanpa Tanah',
                'title_en' => 'Pesantren Smart Hydroponics: Agronex by YOTA Installation & Soilless Farming Education',
                'area_codes' => ['02', '04', '01'],
                'area_label' => 'Community Empowerment',
                'pub_type' => 'kegiatan_yota',
                'status' => 'ongoing',
                'date' => '2026-04-02',
                'end_date' => '2026-12-31',
                'location_name' => 'Lingkungan Pesantren Binaan, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => 'Pesantren Binaan YOTA, Kabupaten Bandung, Jawa Barat',
                'coordinates' => '-7.0185, 107.6140',
                'quota_total' => 40,
                'quota_used' => 30,
                'photos' => 6,
                'target_id' => 'Santri, pengurus pesantren, dan komunitas pendidikan pesantren binaan YOTA',
                'target_en' => 'Islamic boarding school students (santri), educators, and pesantren community members',
                'method_id' => 'Instalasi rak hidroponik bertingkat terhubung modul IoT Agronex by YOTA (AGR-SMRHYD-001), praktik penyemaian benih sayur, dan edukasi menggunakan buku Petualangan Kebun Tanpa Tanah.',
                'method_en' => 'Installation of multi-tier hydroponic racks powered by Agronex by YOTA IoT module (AGR-SMRHYD-001), hands-on vegetable seeding, and guided reading with the Petualangan Kebun Tanpa Tanah book.',
                'goal_id' => 'Memberdayakan komunitas pesantren dalam kemandirian pangan dan literasi teknologi melalui instalasi sistem Smart Hidroponik berbasis IoT Agronex by YOTA serta praktik penyemaian bayam merah menggunakan buku edukasi Petualangan Kebun Tanpa Tanah.',
                'goal_en' => 'Empowering pesantren communities toward food self-reliance and tech literacy through Agronex by YOTA IoT Smart Hydroponics and hands-on red spinach seeding guided by our Petualangan Kebun Tanpa Tanah book.',
                'article_id' => '<p>Melalui bidang <strong>Community Empowerment</strong>, Yayasan Yota Wujudkan Asa menghadirkan program <strong>Smart Hidroponik Pesantren</strong> untuk mendorong kemandirian pangan sekaligus memperkenalkan teknologi pertanian cerdas di lingkungan pesantren.</p><p>Dalam kegiatan ini, tim YOTA bersama para santri merakit instalasi pipa hidroponik bertingkat yang terintegrasi dengan modul kendali IoT <strong>Agronex by YOTA (AGR-SMRHYD-001)</strong>. Para santri juga langsung mempraktikkan proses <strong>penyemaian benih bayam merah</strong> di media tanam sambil belajar menggunakan buku edukasi terbitan YOTA, <strong><em>Petualangan Kebun Tanpa Tanah</em></strong> dan <strong><em>Petualangan YOTA: Robot Penyelamat Bumi</em></strong>.</p><p>Integrasi perangkat IoT, media buku ramah anak, dan pendampingan langsung ini membuktikan bahwa teknologi tepat guna dapat diterapkan secara sederhana, edukatif, dan berkelanjutan oleh komunitas pesantren.</p>',
                'article_en' => '<p>Under its <strong>Community Empowerment</strong> program area, Yayasan Yota Wujudkan Asa launched <strong>Pesantren Smart Hydroponics</strong> to foster food self-reliance and practical STEM literacy within Islamic boarding schools.</p><p>Students and YOTA facilitators assembled multi-tier hydroponic racks integrated with the <strong>Agronex by YOTA (AGR-SMRHYD-001)</strong> IoT controller, practiced seeding red spinach in rockwool trays, and learned with YOTA’s own illustrated books <em>Petualangan Kebun Tanpa Tanah</em> and <em>Petualangan YOTA</em>.</p>',
            ],
            [
                'slug' => 'pertanian-regeneratif-aren-kopi-garut',
                'title_id' => 'Pertanian Regeneratif & Konservasi Berbasis Aren dan Kopi di Kabupaten Garut',
                'title_en' => 'Regenerative Agriculture & Aren-Coffee Agroforestry Conservation in Garut',
                'area_codes' => ['03', '02', '04'],
                'area_label' => 'Environmental Conservation',
                'pub_type' => 'lingkungan',
                'status' => 'ongoing',
                'date' => '2026-03-28',
                'end_date' => '2026-12-31',
                'location_name' => 'Kabupaten Garut, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Lahan Agroforestri Aren & Kopi Dampingan YOTA, Kabupaten Garut',
                'coordinates' => '-7.2278, 107.9087',
                'quota_total' => 40,
                'quota_used' => 25,
                'photos' => 11,
                'target_id' => 'Petani lokal, kelompok tani aren dan kopi, serta tim riset lapangan di Kabupaten Garut',
                'target_en' => 'Local farmers, aren and coffee farming groups, and field researchers in Garut Regency',
                'method_id' => 'Pemetaan lahan agroforestri aren-kopi, pengukuran parameter tanah real-time dengan sensor IoT portabel YOTA, dan pendampingan budidaya regeneratif.',
                'method_en' => 'Aren-coffee agroforestry mapping, real-time soil parameter measurement using YOTA portable IoT sensors, and regenerative cultivation mentoring.',
                'goal_id' => 'Mengembangkan model pertanian regeneratif dan konservasi berbasis komoditas aren dan kopi di Kabupaten Garut melalui pemetaan lahan, pengukuran kesehatan tanah berbasis sensor IoT, serta pendampingan langsung bersama petani lokal.',
                'goal_en' => 'Developing a regenerative agriculture and conservation model anchored in aren (sugar palm) and coffee agroforestry in Garut through field mapping, IoT soil diagnostics, and farmer mentoring.',
                'article_id' => '<p>Yayasan Yota Wujudkan Asa terus memperkuat pendekatan <strong>pertanian regeneratif dan konservasi berbasis komoditas aren dan kopi</strong> di <strong>Kabupaten Garut, Jawa Barat</strong>. Sistem tumpang sari aren dan kopi dipilih karena mampu menjaga kestabilan lereng, melindungi tata air tanah, sekaligus memberikan nilai ekonomi berkelanjutan bagi petani desa.</p><p>Dalam kegiatan lapangan bersama petani setempat, tim YOTA melakukan <strong>observasi langsung tegakan pohon aren dan kebun kopi</strong>, pencatatan kondisi ekosistem lahan, serta <strong>pengukuran parameter tanah secara <em>real-time</em> menggunakan perangkat sensor IoT portabel</strong> yang terhubung ke aplikasi pemantauan digital.</p><p>Data ilmiah dari lapangan ini menjadi dasar perumusan rekomendasi pemulihan kesuburan tanah dan pola tanam regeneratif agar produktivitas petani meningkat selaras dengan kelestarian lingkungan di Garut.</p>',
                'article_en' => '<p>Yayasan Yota Wujudkan Asa is advancing a <strong>regenerative agriculture and conservation initiative centered on aren (sugar palm) and coffee agroforestry</strong> in <strong>Garut Regency, West Java</strong>.</p><p>Working directly alongside local farmers, the YOTA field team surveyed aren and coffee plots, documented ecosystem conditions, and performed <strong>real-time soil health measurements using portable IoT sensors</strong> connected to a mobile telemetry dashboard—building an evidence-based foundation for sustainable yields and watershed protection.</p>',
            ],
            [
                'slug' => 'penanaman-pohon-puncak-wali-kertasari',
                'title_id' => 'Aksi Penanaman 120+ Pohon di Puncak Wali, Kertasari, Kabupaten Bandung',
                'title_en' => '120+ Tree Planting Action at Puncak Wali, Kertasari, Bandung Regency',
                'area_codes' => ['03', '01'],
                'area_label' => 'Environmental Conservation',
                'pub_type' => 'lingkungan',
                'status' => 'history',
                'date' => '2026-04-05',
                'end_date' => '2026-04-05',
                'location_name' => 'Puncak Wali / Gunung Artapela, Desa Sukapura, Kec. Kertasari, Kab. Bandung',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => 'Puncak Wali / Kawasan Gunung Artapela, Desa Sukapura, Kecamatan Kertasari, Kabupaten Bandung',
                'coordinates' => '-7.2110, 107.6695',
                'quota_total' => 25,
                'quota_used' => 20,
                'photos' => 5,
                'target_id' => 'Relawan YOTA, Unit SAR Pramuka UIN SGD Bandung, dan masyarakat pengelola kawasan Kertasari',
                'target_en' => 'YOTA volunteers, Unit SAR Pramuka UIN SGD Bandung, and Kertasari local forest stewards',
                'method_id' => 'Penanaman langsung lebih dari 120 bibit pohon di kawasan hulu Puncak Wali / Gunung Artapela dan serah terima kolaborasi konservasi.',
                'method_en' => 'Direct planting of 120+ native tree seedlings in the Puncak Wali / Mount Artapela watershed alongside a conservation partnership handover.',
                'goal_id' => 'Memulihkan tutupan lahan kritis di kawasan hulu Kabupaten Bandung melalui penanaman lebih dari 120 bibit pohon di Puncak Wali / Gunung Artapela, Desa Sukapura, Kecamatan Kertasari bersama Unit SAR Pramuka UIN SGD Bandung.',
                'goal_en' => 'Restoring critical highland watershed cover in Bandung Regency by planting more than 120 tree seedlings at Puncak Wali / Mount Artapela, Sukapura Village, Kertasari in collaboration with Unit SAR Pramuka UIN SGD Bandung.',
                'article_id' => '<p>Sebagai wujud nyata komitmen pada bidang <strong>Environmental Conservation</strong>, Yayasan Yota Wujudkan Asa bersama <strong>Unit Search and Rescue (SAR) Pramuka UIN Sunan Gunung Djati Bandung</strong> (dalam momentum Milad Unit SAR ke-31) menyelenggarakan <strong>Aksi Penanaman Lebih dari 120 Pohon</strong> di kawasan <strong>Puncak Wali / Gunung Artapela, Desa Sukapura, Kecamatan Kertasari, Kabupaten Bandung, Jawa Barat</strong>.</p><p>Wilayah Kertasari merupakan kawasan hulu strategis penyangga Daerah Aliran Sungai (DAS) Citarum yang membutuhkan pemulihan tutupan vegetasi secara berkelanjutan. Para relawan YOTA, anggota Unit SAR, serta pengelola kawasan setempat bergotong royong membawa dan menanam lebih dari <strong>120 bibit pohon produktif dan konservasi</strong> langsung di lereng perbukitan.</p><p>Kegiatan juga diisi dengan penyerahan simbolis apresiasi kolaborasi konservasi antara Yota Adiwidya Center dan Unit SAR Pramuka UIN SGD Bandung sebagai komitmen jangka panjang menjaga kelestarian hutan hulu Jawa Barat.</p>',
                'article_en' => '<p>Advancing its <strong>Environmental Conservation</strong> mission, Yayasan Yota Wujudkan Asa partnered with <strong>Unit Search and Rescue (SAR) Pramuka UIN Sunan Gunung Djati Bandung</strong> to plant <strong>more than 120 tree seedlings</strong> at <strong>Puncak Wali / Mount Artapela, Sukapura Village, Kertasari, Bandung Regency</strong>.</p><p>Located in the strategic upper Citarum watershed, the highland planting drive mobilized youth volunteers, SAR members, and local stewards to restore critical hillside vegetation and strengthen long-term watershed conservation.</p>',
            ],
            [
                'slug' => 'biotag',
                'title_id' => 'BioTag: Sistem Penandaan Digital & Monitoring Konservasi Pohon YOTA',
                'title_en' => 'BioTag: YOTA Digital Tree Tagging & Conservation Monitoring System',
                'area_codes' => ['03', '04'],
                'area_label' => 'Environmental Conservation',
                'pub_type' => 'lingkungan',
                'status' => 'ongoing',
                'date' => '2026-03-20',
                'end_date' => '2026-12-31',
                'location_name' => 'Kawasan Konservasi & Desa Binaan Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => 'Kawasan Reboisasi & Konservasi Hutan Binaan YOTA, Jawa Barat',
                'coordinates' => '-7.1520, 107.5950',
                'quota_total' => 100,
                'quota_used' => 50,
                'photos' => 5,
                'target_id' => 'Kelompok tani hutan, relawan konservasi, dan pengelola kawasan reboisasi',
                'target_en' => 'Forest farmer groups, conservation volunteers, and reforestation managers',
                'method_id' => 'Pemasangan label penanda digital BioTag (QR/ID unik) pada pohon hasil penanaman, pencatatan geospasial, dan monitoring pertumbuhan berkala.',
                'method_en' => 'Installing BioTag digital identification markers (unique QR/ID) on planted trees, geospatial logging, and periodic growth monitoring.',
                'goal_id' => 'Menghadirkan solusi penandaan pohon digital BioTag agar setiap pohon yang ditanam dalam program konservasi YOTA memiliki identitas, catatan spesies, dan riwayat pemantauan pertumbuhan yang transparan dan terukur.',
                'goal_en' => 'Providing the BioTag digital tree-tagging solution so every tree planted in YOTA conservation programs has verifiable identity, species records, and transparent growth monitoring.',
                'article_id' => '<p><strong>BioTag</strong> adalah inovasi teknologi tepat guna yang dikembangkan oleh Yayasan Yota Wujudkan Asa untuk menjawab tantangan terbesar dalam kegiatan penanaman pohon: <strong>keberlanjutan pemantauan pasca-tanam</strong>.</p><p>Melalui pemasangan penanda fisik <strong>BioTag</strong> yang terhubung dengan identitas digital pada tiap pohon, relawan, pengelola hutan desa, maupun mitra dapat memindai dan mencatat data spesies, lokasi tanam, kondisi kesehatan, hingga perkembangan pertumbuhan pohon secara berkala. Pendekatan ini menjadikan aksi reboisasi lebih akuntabel, edukatif, dan terukur dampaknya bagi pemulihan ekosistem.</p>',
                'article_en' => '<p><strong>BioTag</strong> is an appropriate technology innovation developed by Yayasan Yota Wujudkan Asa to solve a core challenge in reforestation: <strong>post-planting survival monitoring</strong>.</p><p>By attaching durable physical BioTag markers linked to digital tree records, volunteers, village forest stewards, and partners can track species, growth progress, and conservation outcomes transparently over time.</p>',
            ],
            [
                'slug' => 'green-journey-edu-adventure-2024',
                'title_id' => 'Green Journey Edu Adventure 2024: Aksi Konservasi & Edukasi di Cisewu',
                'title_en' => 'Green Journey Edu Adventure 2024: Conservation & Education in Cisewu',
                'area_codes' => ['03', '01'],
                'area_label' => 'Environmental Conservation',
                'pub_type' => 'lingkungan',
                'status' => 'history',
                'date' => '2024-05-30',
                'end_date' => '2024-05-30',
                'location_name' => 'Cisewu, Kab. Garut, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Sumber Mata Air Ciawi Panggalih & SD Wilayah Cisewu, Kab. Garut',
                'coordinates' => '-7.3589, 107.4847',
                'quota_total' => 60,
                'quota_used' => 56,
                'photos' => 4,
                'target_id' => 'Siswa SD, anggota DKR Cisewu, dan pemuda lokal (56+ peserta)',
                'target_en' => 'Elementary students, DKR Cisewu scouts, and local youth (56+ participants)',
                'method_id' => 'Berkebun sayur kolaboratif, edukasi lingkungan interaktif di sekolah dasar, penanaman pohon di sumber mata air, dan forum pemuda.',
                'method_en' => 'Collaborative vegetable gardening, interactive environmental education in primary schools, tree planting at water springs, and youth dialogue.',
                'goal_id' => 'Menguatkan kepedulian ekologis generasi muda dan anak-anak di Kecamatan Cisewu, Garut melalui aksi nyata berkebun sayur bersama DKR Cisewu, edukasi lingkungan di sekolah dasar, serta penanaman pohon di kawasan Sumber Mata Air Ciawi Panggalih.',
                'goal_en' => 'Strengthening ecological stewardship among youth and children in Cisewu, Garut through collaborative gardening with DKR Cisewu, elementary school outreach, and tree planting at Ciawi Panggalih spring.',
                'article_id' => '<p>Pada <strong>30 Mei 2024</strong>, Yayasan Yota Wujudkan Asa menggelar <strong>Green Journey Edu Adventure 2024</strong> di Kecamatan Cisewu, Kabupaten Garut. Kegiatan lintas generasi ini melibatkan lebih dari <strong>56 peserta</strong> yang terdiri atas relawan YOTA, anggota Dewan Kerja Ranting (DKR) Cisewu, siswa sekolah dasar, serta pemuda setempat.</p><p>Rangkaian kegiatan dirancang untuk memadukan pembelajaran ekologis dengan aksi langsung di lapangan. Para peserta mengawali kegiatan dengan <strong>berkebun sayur bersama DKR Cisewu</strong> sebagai praktik ketahanan pangan lokal, dilanjutkan dengan <strong>edukasi lingkungan interaktif kepada anak-anak di sekolah dasar</strong> agar nilai cinta alam tertanam sejak dini.</p><p>Puncak kegiatan ditandai dengan <strong>penanaman pohon di kawasan Sumber Mata Air Ciawi Panggalih</strong> guna menjaga kelestarian daerah tangkapan air masyarakat sekitar, serta sesi edukasi kepemudaan yang mendorong inisiatif konservasi berkelanjutan di wilayah Garut selatan.</p>',
                'article_en' => '<p>On <strong>May 30, 2024</strong>, Yayasan Yota Wujudkan Asa held <strong>Green Journey Edu Adventure 2024</strong> in Cisewu, Garut Regency, bringing together more than <strong>56 participants</strong> including YOTA volunteers, DKR Cisewu scouts, elementary school students, and local youth.</p><p>Participants collaborated in community vegetable gardening, delivered interactive environmental lessons to elementary students, planted native trees around the <strong>Ciawi Panggalih water spring</strong>, and held a youth capacity-building session on local conservation leadership.</p>',
            ],
            [
                'slug' => 'kunjungan-edukasi-situ-sipatahunan-2024',
                'title_id' => 'Kunjungan Edukasi Pengelolaan Sampah & Aksi Bersih Situ Sipatahunan 2024',
                'title_en' => 'Waste Management Learning Visit & Situ Sipatahunan Cleanup 2024',
                'area_codes' => ['03', '02'],
                'area_label' => 'Environmental Conservation',
                'pub_type' => 'lingkungan',
                'status' => 'history',
                'date' => '2024-12-13',
                'end_date' => '2024-12-13',
                'location_name' => 'Situ Sipatahunan, Baleendah, Kab. Bandung',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => 'Bank Sampah Bersinar, Posko Satgas Citarum Harum & Situ Sipatahunan, Baleendah',
                'coordinates' => '-7.0056, 107.6247',
                'quota_total' => 30,
                'quota_used' => 25,
                'photos' => 2,
                'target_id' => 'Tim relawan YOTA, pegiat lingkungan, dan komunitas warga Baleendah',
                'target_en' => 'YOTA volunteers, environmental activists, and Baleendah local residents',
                'method_id' => 'Kunjungan studi pengelolaan sampah ke Bank Sampah Bersinar, koordinasi dengan Satgas Citarum Harum, dan aksi bersih lingkungan.',
                'method_en' => 'Field learning visit to Bank Sampah Bersinar, dialogue with Citarum Harum Task Force, and watershed cleanup action.',
                'goal_id' => 'Memperdalam kapasitas tim dalam tata kelola persampahan sirkular melalui kunjungan edukasi ke Bank Sampah Bersinar dan Satgas Citarum Harum, dilanjutkan aksi nyata bersih-bersih sampah di Situ Sipatahunan, Baleendah.',
                'goal_en' => 'Building practical circular waste management capacity through field visits to Bank Sampah Bersinar and the Citarum Harum Task Force, followed by a cleanup at Situ Sipatahunan, Baleendah.',
                'article_id' => '<p>Pada <strong>13 Desember 2024</strong>, tim Yayasan Yota Wujudkan Asa melaksanakan rangkaian <strong>Kunjungan Edukasi Pengelolaan Sampah dan Aksi Bersih Situ Sipatahunan</strong> di Kecamatan Baleendah, Kabupaten Bandung.</p><p>Tim mengunjungi <strong>Bank Sampah Bersinar</strong> untuk mempelajari secara langsung alur pemilahan, pencatatan, dan pengolahan sampah bernilai ekonomi berbasis komunitas. Kunjungan berlanjut ke <strong>Satgas Citarum Harum</strong> guna menyerap praktik baik pengendalian pencemaran daerah aliran sungai serta kolaborasi lintas pihak.</p><p>Sebagai wujud implementasi langsung, seluruh peserta menutup kegiatan dengan <strong>aksi bersih-bersih sampah di kawasan Situ Sipatahunan, Baleendah</strong> untuk menjaga kebersihan ruang air publik dan meningkatkan kesadaran masyarakat sekitar.</p>',
                'article_en' => '<p>On <strong>December 13, 2024</strong>, the YOTA team conducted a field learning visit to <strong>Bank Sampah Bersinar</strong> and the <strong>Citarum Harum Task Force</strong> in Baleendah, Bandung Regency, to study community-based circular waste management and watershed restoration.</p><p>The visit concluded with a hands-on cleanup action at <strong>Situ Sipatahunan</strong> to restore public water spaces and encourage local environmental stewardship.</p>',
            ],
            [
                'slug' => 'latihan-gabungan-pramuka-rural-2024',
                'title_id' => 'Latihan Gabungan Pramuka Penegak: Isu Lingkungan Wilayah Rural',
                'title_en' => 'Joint Senior Scout Training: Rural Environmental Issues',
                'area_codes' => ['01', '03'],
                'area_label' => 'Youth Development',
                'pub_type' => 'edukasi',
                'status' => 'history',
                'date' => '2024-11-27',
                'end_date' => '2024-11-27',
                'location_name' => 'Kabupaten Bandung, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => 'Lokasi Latihan Gabungan Pramuka Penegak, Jawa Barat',
                'coordinates' => '-7.0512, 107.6120',
                'quota_total' => 70,
                'quota_used' => 60,
                'photos' => 1,
                'target_id' => '60+ anggota Pramuka Penegak usia SMA/SMK sederajat',
                'target_en' => '60+ Senior Scouts (Pramuka Penegak)',
                'method_id' => 'Pemaparan materi interaktif dan diskusi pemetaan tantangan lingkungan perdesaan.',
                'method_en' => 'Interactive session and participatory mapping of rural environmental challenges.',
                'goal_id' => 'Membekali lebih dari 60 anggota Pramuka Penegak dengan wawasan kritis mengenai isu-isu lingkungan di wilayah perdesaan (rural) serta peran nyata pemuda sebagai agen konservasi.',
                'goal_en' => 'Equipping over 60 Senior Scouts with critical perspectives on rural environmental challenges and youth-led conservation actions.',
                'article_id' => '<p>Pada <strong>27 November 2024</strong>, Yayasan Yota Wujudkan Asa hadir sebagai pemateri dalam kegiatan <strong>Latihan Gabungan Pramuka Penegak</strong> yang diikuti oleh lebih dari <strong>60 pelajar Pramuka Penegak</strong>.</p><p>Dalam sesi ini, tim YOTA memaparkan berbagai tantangan lingkungan khas wilayah perdesaan (rural)—mulai dari pengelolaan sampah rumah tangga, perlindungan sumber mata air, hingga kesiapsiagaan menghadapi perubahan iklim. Peserta diajak berdiskusi aktif merumuskan aksi sederhana yang dapat langsung dijalankan di gugus depan dan desa masing-masing.</p>',
                'article_en' => '<p>On <strong>November 27, 2024</strong>, Yayasan Yota Wujudkan Asa delivered an environmental literacy session for more than <strong>60 Senior Scouts (Pramuka Penegak)</strong> focusing on rural sustainability challenges, watershed protection, and practical youth-led actions in their home villages.</p>',
            ],
            [
                'slug' => 'ngabuburit-bareng-yota-2025',
                'title_id' => 'Ngabuburit Bareng YOTA 2025 di Panti Asuhan RJ Pringga Noor Bandung',
                'title_en' => 'Ngabuburit Bareng YOTA 2025 at RJ Pringga Noor Orphanage Bandung',
                'area_codes' => ['02', '01'],
                'area_label' => 'Community Empowerment',
                'pub_type' => 'kegiatan_yota',
                'status' => 'history',
                'date' => '2025-03-18',
                'end_date' => '2025-03-18',
                'location_name' => 'Panti RJ Pringga Noor, Kota Bandung',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'detail_address' => 'Panti Asuhan RJ Pringga Noor, Kota Bandung, Jawa Barat',
                'coordinates' => '-6.9175, 107.6191',
                'quota_total' => 45,
                'quota_used' => 40,
                'photos' => 1,
                'target_id' => '40 anak asuh Panti RJ Pringga Noor Bandung',
                'target_en' => '40 children at RJ Pringga Noor Orphanage Bandung',
                'method_id' => 'Fun games edukatif, eksplorasi lingkungan sekitar, sesi belajar interaktif, dan penyaluran paket sembako.',
                'method_en' => 'Educational fun games, neighborhood environmental exploration, interactive learning, and staple food distribution.',
                'goal_id' => 'Menghadirkan ruang belajar ceria di bulan Ramadan bersama sekitar 40 anak di Panti RJ Pringga Noor Bandung melalui fun games, eksplorasi lingkungan, edukasi interaktif, serta berbagi paket sembako.',
                'goal_en' => 'Creating a joyful Ramadan learning experience for around 40 children at RJ Pringga Noor Orphanage in Bandung through fun games, environmental exploration, and staple food aid.',
                'article_id' => '<p>Menyambut semangat kebersamaan bulan Ramadan 2025, Yayasan Yota Wujudkan Asa menyelenggarakan <strong>Ngabuburit Bareng YOTA 2025</strong> bersama sekitar <strong>40 anak</strong> di <strong>Panti RJ Pringga Noor, Kota Bandung</strong>.</p><p>Kegiatan berlangsung hangat dan penuh keceriaan melalui rangkaian <em>fun games</em> edukatif, eksplorasi lingkungan sekitar panti untuk mengenal alam dan kebersihan lingkungan, serta sesi belajar bersama para relawan YOTA. Sebagai bentuk kepedulian sosial, YOTA juga menyerahkan <strong>bantuan paket sembako</strong> untuk mendukung kebutuhan harian panti.</p>',
                'article_en' => '<p>During Ramadan 2025, Yayasan Yota Wujudkan Asa hosted <strong>Ngabuburit Bareng YOTA 2025</strong> with approximately <strong>40 children</strong> at <strong>RJ Pringga Noor Orphanage in Bandung</strong>. The afternoon featured educational fun games, guided environmental exploration, interactive learning, and staple food package distribution.</p>',
            ],
            [
                'slug' => 'program-the-community-space',
                'title_id' => 'Program The Community Space: Layanan Digitalisasi untuk Komunitas & Lembaga',
                'title_en' => 'The Community Space: Digital Transformation Services for Communities',
                'area_codes' => ['02', '04'],
                'area_label' => 'Community Empowerment',
                'pub_type' => 'berita_resmi',
                'status' => 'ongoing',
                'date' => '2025-06-01',
                'end_date' => '2026-12-31',
                'location_name' => 'Bandung & Jawa Barat (community.siyota.org)',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'detail_address' => 'Layanan Digital Komunitas — community.siyota.org, Bandung',
                'coordinates' => '-6.9147, 107.6098',
                'quota_total' => 20,
                'quota_used' => 7,
                'photos' => 0,
                'target_id' => 'Komunitas lokal, organisasi sosial, dan lembaga pendidikan (7 lembaga penerima manfaat aktif)',
                'target_en' => 'Local communities, social organizations, and institutions (7 active beneficiary institutions)',
                'method_id' => 'Pendampingan transformasi digital, pembuatan website, tata kelola sistem informasi, dan publikasi digital komunitas.',
                'method_en' => 'Digital transformation coaching, website development, information systems setup, and digital outreach support.',
                'goal_id' => 'Menyediakan layanan digitalisasi berkelanjutan bagi komunitas dan lembaga lokal melalui platform The Community Space (community.siyota.org) yang saat ini telah mendampingi sekitar 7 lembaga penerima manfaat.',
                'goal_en' => 'Delivering ongoing digital transformation services for local communities and institutions via The Community Space (community.siyota.org), currently supporting 7 beneficiary institutions.',
                'article_id' => '<p><strong>Program The Community Space</strong> merupakan inisiatif berkelanjutan Yayasan Yota Wujudkan Asa yang berfokus pada <strong>layanan digitalisasi untuk komunitas, organisasi sosial, dan lembaga lokal</strong>. Informasi lengkap mengenai ekosistem layanan ini dapat diakses melalui portal <strong>community.siyota.org</strong>.</p><p>Hingga saat ini, program yang masih terus berjalan ini telah menjangkau sekitar <strong>7 lembaga penerima manfaat</strong> dalam penguatan kehadiran digital, pengelolaan informasi organisasi, serta pendampingan adopsi teknologi yang ramah pengguna agar komunitas lokal dapat memperluas dampak sosialnya secara mandiri.</p>',
                'article_en' => '<p><strong>The Community Space</strong> is an ongoing initiative by Yayasan Yota Wujudkan Asa dedicated to providing <strong>digital transformation services for grassroots communities and institutions</strong> (details at <strong>community.siyota.org</strong>). To date, the program supports <strong>7 beneficiary institutions</strong> in building sustainable digital presence and operational tools.</p>',
            ],
            [
                'slug' => 'scout-tech-resilience-2025',
                'title_id' => 'Scout Tech Resilience 2025: Pelatihan Intensif IoT untuk Mitigasi Bencana',
                'title_en' => 'Scout Tech Resilience 2025: Intensive IoT Training for Disaster Mitigation',
                'area_codes' => ['04', '05'],
                'area_label' => 'Innovation & Research',
                'pub_type' => 'bencana',
                'status' => 'history',
                'date' => '2025-05-10',
                'end_date' => '2025-05-17',
                'location_name' => 'Bandung, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'detail_address' => 'Workshop Inovasi & Mitigasi Bencana YOTA, Bandung',
                'coordinates' => '-6.9310, 107.6312',
                'quota_total' => 10,
                'quota_used' => 5,
                'photos' => 1,
                'target_id' => '5 pemuda & kader pramuka terpilih dalam pelatihan intensif 1 minggu',
                'target_en' => '5 selected youth & scout cadres in a 1-week intensive bootcamp',
                'method_id' => 'Pelatihan intensif 1 minggu meliputi perakitan sensor IoT, pemrograman mikrokontroler, dan uji coba sistem peringatan dini.',
                'method_en' => 'One-week intensive hands-on workshop covering IoT sensor assembly, microcontroller programming, and early warning prototyping.',
                'goal_id' => 'Melatih 5 pemuda secara intensif selama 1 minggu dalam merancang dan menerapkan teknologi Internet of Things (IoT) tepat guna untuk mendukung sistem mitigasi dan peringatan dini bencana.',
                'goal_en' => 'Intensively training 5 youth over one week to design and deploy practical Internet of Things (IoT) prototypes for disaster mitigation and early warning.',
                'article_id' => '<p>Melalui <strong>Scout Tech Resilience 2025</strong>, Yayasan Yota Wujudkan Asa menggelar <strong>pelatihan intensif Internet of Things (IoT) untuk mitigasi bencana</strong> yang berlangsung selama <strong>1 minggu penuh</strong> dan diikuti secara mendalam oleh <strong>5 pemuda</strong>.</p><p>Peserta dibimbing langsung mulai dari pengenalan arsitektur sensor kebencanaan, perakitan rangkaian elektronik, pemrograman mikrokontroler, hingga simulasi pembacaan data secara <em>real-time</em>. Format kelas kecil yang intensif memastikan setiap peserta mampu menghasilkan pemahaman teknis aplikatif untuk mendukung kesiapsiagaan bencana di lingkungannya.</p>',
                'article_en' => '<p><strong>Scout Tech Resilience 2025</strong> was a <strong>one-week intensive IoT for Disaster Mitigation workshop</strong> attended by <strong>5 youth participants</strong>. Through hands-on mentoring, participants learned sensor integration, microcontroller programming, and real-time early warning prototyping for community resilience.</p>',
            ],
            [
                'slug' => 'siyota-explore-day-2025',
                'title_id' => 'SIYOTA Explore Day 2025: Peringatan HPSN, Demo Robot YOTA & IoT Lingkungan',
                'title_en' => 'SIYOTA Explore Day 2025: National Waste Day, YOTA Robot & Environmental IoT Demo',
                'area_codes' => ['04', '03'],
                'area_label' => 'Innovation & Research',
                'pub_type' => 'lingkungan',
                'status' => 'history',
                'date' => '2025-02-22',
                'end_date' => '2025-02-22',
                'location_name' => 'Komplek Jatimekar 1, Baleendah, Kab. Bandung',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => 'Komplek Jatimekar 1, Kecamatan Baleendah, Kabupaten Bandung',
                'coordinates' => '-7.0012, 107.6184',
                'quota_total' => 15,
                'quota_used' => 8,
                'photos' => 2,
                'target_id' => '8 peserta komunitas warga & pemuda Komplek Jatimekar 1 Baleendah',
                'target_en' => '8 community and youth participants at Jatimekar 1, Baleendah',
                'method_id' => 'Edukasi lingkungan dalam rangka HPSN 2025, demonstrasi langsung robot YOTA, dan pengenalan perangkat IoT monitoring lingkungan.',
                'method_en' => 'Environmental education for National Waste Awareness Day 2025, live YOTA robotics demo, and environmental IoT showcase.',
                'goal_id' => 'Memperingati Hari Peduli Sampah Nasional (HPSN) 2025 di Komplek Jatimekar 1, Baleendah melalui edukasi isu lingkungan serta demonstrasi langsung robot YOTA dan alat IoT pemantau kondisi lingkungan.',
                'goal_en' => 'Commemorating National Waste Awareness Day (HPSN) 2025 in Jatimekar 1, Baleendah through environmental literacy and live demonstrations of YOTA robotics and environmental monitoring IoT devices.',
                'article_id' => '<p>Dalam rangka memperingati <strong>Hari Peduli Sampah Nasional (HPSN) 2025</strong>, Yayasan Yota Wujudkan Asa mengadakan <strong>SIYOTA Explore Day 2025</strong> pada <strong>22 Februari 2025</strong> di <strong>Komplek Jatimekar 1, Baleendah, Kabupaten Bandung</strong> dengan melibatkan <strong>8 peserta</strong>.</p><p>Selain diskusi edukatif mengenai isu pengelolaan sampah dan pelestarian lingkungan permukiman, peserta juga menyaksikan langsung <strong>demonstrasi Robot YOTA</strong> serta <strong>alat IoT untuk monitoring lingkungan</strong>. Pendekatan edukasi berbasis teknologi interaktif ini menghadirkan cara baru yang menyenangkan dalam memahami peran sains untuk menjaga bumi.</p>',
                'article_en' => '<p>On <strong>February 22, 2025</strong>, to mark <strong>National Waste Awareness Day (HPSN) 2025</strong>, Yayasan Yota Wujudkan Asa hosted <strong>SIYOTA Explore Day 2025</strong> at Komplek Jatimekar 1, Baleendah, engaging <strong>8 participants</strong> in environmental discussions alongside live demonstrations of YOTA robots and environmental monitoring IoT sensors.</p>',
            ],
            [
                'slug' => 'smart-santri-2025',
                'title_id' => 'SMART SANTRI 2025: Edukasi Robotik, Game & Demo Day di Pesantren Darul Falah',
                'title_en' => 'SMART SANTRI 2025: Robotics, Games & Demo Day at Darul Falah Islamic Boarding School',
                'area_codes' => ['01', '04'],
                'area_label' => 'Youth Development',
                'pub_type' => 'edukasi',
                'status' => 'history',
                'date' => '2025-03-10',
                'end_date' => '2025-03-17',
                'location_name' => 'Pesantren Darul Falah, Kp. Kiaragoong, Kab. Garut',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Pesantren Darul Falah, Kampung Kiaragoong, Jawa Barat',
                'coordinates' => '-7.2145, 107.8820',
                'quota_total' => 35,
                'quota_used' => 30,
                'photos' => 2,
                'target_id' => '30 santri Pesantren Darul Falah Kp. Kiaragoong beserta orang tua',
                'target_en' => '30 students of Darul Falah Islamic Boarding School and their parents',
                'method_id' => 'Program intensif 1 minggu selama Ramadan meliputi kelas robotik, gim edukatif, pembuatan produk kriya, dan Demo Day presentasi di depan orang tua.',
                'method_en' => 'One-week Ramadan program combining robotics education, educational games, craft creation, and a parent-attended Demo Day.',
                'goal_id' => 'Memperkenalkan literasi teknologi, robotik, dan kreativitas kriya kepada sekitar 30 santri Pesantren Darul Falah Kp. Kiaragoong selama 1 minggu bulan Ramadan 2025 yang ditutup dengan Demo Day di hadapan orang tua.',
                'goal_en' => 'Introducing robotics, creative technology, and hands-on craft making to around 30 students at Darul Falah Islamic Boarding School during Ramadan 2025, culminating in a Demo Day in front of parents.',
                'article_id' => '<p>Selama <strong>1 minggu pada bulan Ramadan 2025</strong>, Yayasan Yota Wujudkan Asa menggelar program <strong>SMART SANTRI 2025</strong> di <strong>Pesantren Darul Falah, Kampung Kiaragoong</strong>, yang diikuti oleh sekitar <strong>30 santri</strong>.</p><p>Para santri belajar secara aktif dan menyenangkan melalui kelas <strong>edukasi robotik</strong>, permainan edukatif yang melatih logika kolaborasi, serta pembuatan produk kriya kreatif. Rangkaian program ditutup dengan sesi <strong>Demo Day</strong> di mana para santri tampil percaya diri mempresentasikan hasil karya mereka langsung di hadapan orang tua dan pengurus pesantren.</p>',
                'article_en' => '<p>For <strong>one week during Ramadan 2025</strong>, Yayasan Yota Wujudkan Asa organized <strong>SMART SANTRI 2025</strong> at <strong>Darul Falah Islamic Boarding School, Kampung Kiaragoong</strong>, engaging approximately <strong>30 students</strong> in robotics workshops, educational games, and craft making—culminating in a proud <strong>Demo Day</strong> presentation before their parents.</p>',
            ],
            [
                'slug' => 'vivi-program-2026',
                'title_id' => 'VIVI Program 2026: Pelatihan P3K & Simulasi Tanggap Darurat Bersama SAR Pramuka UIN Bandung',
                'title_en' => 'VIVI Program 2026: First-Aid Training & Emergency Simulation with SAR Pramuka UIN Bandung',
                'area_codes' => ['05', '02'],
                'area_label' => 'Disaster Resilience',
                'pub_type' => 'bencana',
                'status' => 'ongoing',
                'date' => '2026-02-15',
                'end_date' => '2026-12-31',
                'location_name' => 'Bandung & 2 Lokasi Dampingan, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'detail_address' => 'Kolaborasi SAR Pramuka UIN Sunan Gunung Djati Bandung & Karang Taruna (2 Lokasi)',
                'coordinates' => '-6.9311, 107.7175',
                'quota_total' => 30,
                'quota_used' => 20,
                'photos' => 3,
                'target_id' => '20 pemuda Karang Taruna dan relawan di 2 lokasi implementasi',
                'target_en' => '20 Karang Taruna youth and volunteers across 2 implementation sites',
                'method_id' => 'Pelatihan pertolongan pertama, pembagian tas P3K lengkap, serta simulasi penanganan kedaruratan di 2 lokasi.',
                'method_en' => 'First-aid training, distribution of complete first-aid kits, and hands-on emergency response drills across 2 sites.',
                'goal_id' => 'Meningkatkan kesiapsiagaan pertolongan pertama pemuda Karang Taruna melalui kolaborasi bersama SAR Pramuka UIN Bandung, pembagian tas P3K lengkap, dan simulasi kedaruratan langsung di 2 lokasi.',
                'goal_en' => 'Enhancing youth first-aid readiness in collaboration with SAR Pramuka UIN Bandung through training, distribution of full first-aid kits, and emergency drills across 2 locations.',
                'article_id' => '<p>Melalui <strong>VIVI Program 2026</strong>, Yayasan Yota Wujudkan Asa berkolaborasi erat dengan <strong>SAR Pramuka UIN Bandung</strong> menyelenggarakan edukasi dan pelatihan kesiapsiagaan darurat bagi pemuda <strong>Karang Taruna</strong> dengan melibatkan sekitar <strong>20 peserta</strong> di <strong>2 lokasi</strong>.</p><p>Tidak hanya menerima materi teori, para peserta langsung mempraktikkan <strong>simulasi pertolongan pertama dan penanganan kedaruratan</strong> di lapangan. Sebagai dukungan peralatan operasional warga, YOTA bersama tim kolaborasi turut <strong>membagikan tas P3K lengkap</strong> agar pemuda setempat siap menjadi responden pertama saat kondisi darurat terjadi.</p>',
                'article_en' => '<p>Under <strong>VIVI Program 2026</strong>, Yayasan Yota Wujudkan Asa partnered with <strong>SAR Pramuka UIN Bandung</strong> to train around <strong>20 Karang Taruna youth</strong> across <strong>2 locations</strong> in practical emergency response, complete with hands-on drills and distribution of fully equipped first-aid kits.</p>',
            ],
            [
                'slug' => 'yetc-leader-2024',
                'title_id' => 'YETC Leader 2024: Forum Diskusi Daring & Studi Kasus Kepemimpinan Pemuda',
                'title_en' => 'YETC Leader 2024: Online Youth Leadership Forum & Case Study Lab',
                'area_codes' => ['01', '06'],
                'area_label' => 'Youth Development',
                'pub_type' => 'edukasi',
                'status' => 'history',
                'date' => '2024-08-17',
                'end_date' => '2024-08-31',
                'location_name' => 'Daring / Nasional (Bandung Hub)',
                'province' => 'Jawa Barat',
                'city' => 'Kota Bandung',
                'detail_address' => 'Forum Kepemimpinan Pemuda Daring — YOTA Digital Space',
                'coordinates' => '-6.9039, 107.6186',
                'quota_total' => 15,
                'quota_used' => 12,
                'photos' => 2,
                'target_id' => '12 pemuda terpilih lintas daerah',
                'target_en' => '12 selected young leaders across regions',
                'method_id' => 'Diskusi daring isu lingkungan dan sosial, bedah studi kasus, pemecahan masalah kolaboratif, dan latihan pemaparan pendapat.',
                'method_en' => 'Online social-environmental dialogues, structured case studies, collaborative problem solving, and public speaking practice.',
                'goal_id' => 'Melatih 12 anak muda dalam berpikir kritis, membedah studi kasus isu lingkungan dan sosial, merumuskan pemecahan masalah, serta mengasah keberanian memaparkan pendapat secara terstruktur secara daring.',
                'goal_en' => 'Developing critical thinking, structured problem solving, and public articulation skills among 12 young participants through online environmental and social case studies.',
                'article_id' => '<p><strong>YETC Leader 2024</strong> merupakan forum pengembangan kepemimpinan pemuda secara daring yang diikuti oleh <strong>12 anak muda</strong> terpilih. Program ini menjadi ruang aman dan terstruktur bagi generasi muda untuk mendalami berbagai tantangan lingkungan dan sosial aktual.</p><p>Sepanjang sesi, peserta mengikuti <strong>diskusi isu sosial-ekologis</strong>, menganalisis <strong>studi kasus nyata</strong>, merancang alternatif pemecahan masalah, serta berlatih memaparkan gagasan dan argumen di hadapan forum secara sistematis.</p>',
                'article_en' => '<p><strong>YETC Leader 2024</strong> convened <strong>12 young participants</strong> online to engage in environmental and social issue dialogues, real-world case study analysis, collaborative problem solving, and structured idea presentation.</p>',
            ],
            [
                'slug' => 'yota-care-2026',
                'title_id' => 'YOTA CARE 2026: Aksi Berbagi Sembako Bersama Pemuda Lokal untuk Lansia',
                'title_en' => 'YOTA CARE 2026: Local Youth Solidarity & Staple Food Aid for the Elderly',
                'area_codes' => ['02'],
                'area_label' => 'Community Empowerment',
                'pub_type' => 'kegiatan_yota',
                'status' => 'ongoing',
                'date' => '2026-03-05',
                'end_date' => '2026-12-31',
                'location_name' => 'Kp. Kiaragoong, Kab. Garut, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Kampung Kiaragoong, Jawa Barat',
                'coordinates' => '-7.2155, 107.8835',
                'quota_total' => 20,
                'quota_used' => 10,
                'photos' => 1,
                'target_id' => 'Warga lansia di Kampung Kiaragoong bersama pemuda lokal',
                'target_en' => 'Elderly residents in Kampung Kiaragoong alongside local youth',
                'method_id' => 'Kunjungan langsung dari rumah ke rumah bersama pemuda lokal untuk menyalurkan paket sembako bagi warga lansia.',
                'method_en' => 'Door-to-door solidarity visits with local youth to deliver staple food packages to elderly community members.',
                'goal_id' => 'Menumbuhkan solidaritas sosial antargenerasi bersama pemuda lokal Kampung Kiaragoong melalui penyaluran 4 paket sembako langsung kepada warga lansia yang membutuhkan.',
                'goal_en' => 'Fostering intergenerational solidarity with local youth in Kampung Kiaragoong through direct distribution of 4 staple food packages to elderly residents.',
                'article_id' => '<p>Melalui gerakan kepedulian <strong>YOTA CARE 2026</strong>, Yayasan Yota Wujudkan Asa bersinergi bersama <strong>pemuda lokal di Kampung Kiaragoong</strong> untuk menyalurkan bantuan kebutuhan pokok bagi warga lanjut usia.</p><p>Pada tahap ini, tim menyalurkan <strong>4 paket sembako</strong> secara langsung dari rumah ke rumah sambil bersilaturahmi dan mendengarkan kondisi warga lansia setempat. Meski sederhana, aksi ini menumbuhkan rasa saling peduli yang kuat di tengah komunitas desa.</p>',
                'article_en' => '<p>Through <strong>YOTA CARE 2026</strong>, Yayasan Yota Wujudkan Asa joined forces with <strong>local youth in Kampung Kiaragoong</strong> to deliver <strong>4 staple food packages</strong> directly to elderly residents, strengthening neighborhood care and grassroots solidarity.</p>',
            ],
            [
                'slug' => 'yota-goes-to-school-2025',
                'title_id' => 'YOTA Goes to School 2025: Distribusi 130 Buku ke 57 Sekolah, Kunjungan Industri & Reboisasi Malabar',
                'title_en' => 'YOTA Goes to School 2025: 130 Books Across 57 Schools, Industry Visit & Malabar Reforestation',
                'area_codes' => ['01', '03', '06'],
                'area_label' => 'Youth Development',
                'pub_type' => 'edukasi',
                'status' => 'history',
                'date' => '2025-07-15',
                'end_date' => '2025-07-17',
                'location_name' => 'Pangalengan, Kab. Bandung, Garut & Cianjur Selatan',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Bandung',
                'detail_address' => '57 Sekolah (Kab. Bandung, Garut, Cianjur Selatan), Naturflame Pangalengan & Gunung Malabar',
                'coordinates' => '-7.1778, 107.5715',
                'quota_total' => 200,
                'quota_used' => 160,
                'photos' => 7,
                'target_id' => '57 sekolah (52 Kab. Bandung, 4 Garut, 1 Cianjur Selatan) & 160 siswa edukasi langsung di Pangalengan',
                'target_en' => '57 schools (52 Bandung, 4 Garut, 1 South Cianjur) & 160 students directly reached in Pangalengan',
                'method_id' => 'Distribusi 130 buku edukasi bersama DPD KNPI Kab. Bandung, roadshow edukasi SD, kunjungan industri ramah lingkungan Naturflame, kemah 2 malam, dan reboisasi Gunung Malabar.',
                'method_en' => 'Distribution of 130 educational books with DPD KNPI Bandung, elementary school roadshows, eco-stove industry visit at Naturflame, 2-night camp, and Malabar reforestation.',
                'goal_id' => 'Memperluas akses literasi dan edukasi lingkungan melalui distribusi sekitar 130 buku edukasi anak ke 57 sekolah di Jawa Barat bersama DPD KNPI Kab. Bandung, edukasi langsung 160 siswa di Pangalengan, kunjungan industri Naturflame, serta reboisasi bersama LMDH Margamukti & Basecamp Malabar.',
                'goal_en' => 'Expanding children’s literacy and environmental education by distributing 130 books across 57 schools in West Java with DPD KNPI Bandung, directly teaching 160 students in Pangalengan, visiting Naturflame, and reforesting Mount Malabar.',
                'article_id' => '<p><strong>YOTA Goes to School 2025</strong> menjadi salah satu ekspedisi literasi dan lingkungan terbesar Yayasan Yota Wujudkan Asa bersama <strong>11 fasilitator</strong>. Bekerja sama dengan <strong>DPD KNPI Kabupaten Bandung</strong> dalam produksi buku, tim berhasil mendistribusikan total sekitar <strong>130 buku edukasi anak</strong> ke <strong>57 sekolah</strong>—terdiri atas <strong>52 sekolah di Kabupaten Bandung</strong>, <strong>4 sekolah di Kabupaten Garut</strong>, dan <strong>1 sekolah di Cianjur Selatan</strong>.</p><p>Rangkaian roadshow puncak berlangsung di <strong>Pangalengan, Kabupaten Bandung</strong>, mencakup <strong>kunjungan industri ke Naturflame</strong> (produsen kompor ramah lingkungan) serta sesi edukasi langsung kepada sekitar <strong>160 anak sekolah dasar</strong>.</p><p>Kegiatan yang juga diisi dengan <strong>kemah 2 malam</strong>, <em>fun games</em>, dan refleksi bersama di pemandian air panas ini ditutup secara bermakna dengan <strong>aksi reboisasi bersama LMDH Margamukti dan Basecamp Pendakian Malabar Besar</strong> sebagai wujud nyata menjaga hutan hulu Jawa Barat.</p>',
                'article_en' => '<p><strong>YOTA Goes to School 2025</strong> mobilized <strong>11 facilitators</strong> in partnership with <strong>DPD KNPI Bandung Regency</strong> to distribute approximately <strong>130 children’s educational books</strong> to <strong>57 schools</strong> (52 in Bandung Regency, 4 in Garut, and 1 in South Cianjur).</p><p>The final roadshow in <strong>Pangalengan</strong> featured an eco-innovation visit to <strong>Naturflame</strong> (eco-friendly stove manufacturer), direct outreach to <strong>160 elementary students</strong>, a 2-night volunteer camp, and a closing <strong>reforestation drive with LMDH Margamukti and Mount Malabar Basecamp</strong>.</p>',
            ],
            [
                'slug' => 'youth-empowerment-for-resilience-2026',
                'title_id' => 'Youth Empowerment for Resilience 2026: Forum Sustainability Anak Muda Cisewu',
                'title_en' => 'Youth Empowerment for Resilience 2026: Cisewu Youth Sustainability Forum',
                'area_codes' => ['01', '05'],
                'area_label' => 'Youth Development',
                'pub_type' => 'kegiatan_yota',
                'status' => 'ongoing',
                'date' => '2026-01-24',
                'end_date' => '2026-12-31',
                'location_name' => 'Kec. Cisewu, Kab. Garut, Jawa Barat',
                'province' => 'Jawa Barat',
                'city' => 'Kab. Garut',
                'detail_address' => 'Forum Anak Muda Kecamatan Cisewu, Kabupaten Garut',
                'coordinates' => '-7.3610, 107.4865',
                'quota_total' => 35,
                'quota_used' => 30,
                'photos' => 3,
                'target_id' => '30 peserta Forum Anak Muda Kecamatan Cisewu',
                'target_en' => '30 members of the Cisewu Youth Forum',
                'method_id' => 'Pemaparan materi sustainability & ketangguhan, diskusi kelompok partisipatif, perumusan gagasan, dan sesi presentasi.',
                'method_en' => 'Sustainability & resilience talks, participatory group discussions, idea co-design, and youth presentations.',
                'goal_id' => 'Memperkuat kapasitas sekitar 30 anak muda Kecamatan Cisewu, Garut dalam memahami prinsip keberlanjutan (sustainability) dan merancang inisiatif ketangguhan wilayah melalui pelatihan, diskusi, dan presentasi gagasan.',
                'goal_en' => 'Empowering around 30 young leaders from the Cisewu Youth Forum in Garut to explore sustainability principles and pitch community resilience initiatives.',
                'article_id' => '<p>Mengawali tahun 2026, Yayasan Yota Wujudkan Asa kembali bersinergi dengan <strong>Forum Anak Muda Kecamatan Cisewu, Kabupaten Garut</strong> dalam kegiatan <strong>Youth Empowerment for Resilience 2026</strong> yang dihadiri sekitar <strong>30 pemuda</strong>.</p><p>Mengusung tema <strong><em>Sustainability</em></strong>, pelatihan ini dirancang secara partisipatif mulai dari pemaparan materi keberlanjutan lingkungan dan sosial, diskusi kelompok untuk mengidentifikasi potensi serta tantangan di Cisewu, hingga sesi <strong>presentasi rancangan aksi</strong> oleh masing-masing kelompok pemuda.</p>',
                'article_en' => '<p><strong>Youth Empowerment for Resilience 2026</strong> brought together around <strong>30 participants</strong> from the <strong>Cisewu Youth Forum in Garut</strong> for a sustainability-focused training featuring expert talks, participatory group discussions, and youth action-plan presentations.</p>',
            ],
        ];

        $galleryOrder = 100;

        foreach ($activities as $item) {
            $bannerPath = $item['photos'] > 0
                ? "kegiatan-yota/{$item['slug']}/1.jpg"
                : '';

            $startDate = Carbon::parse($item['date']);
            $endDate = Carbon::parse($item['end_date']);

            // 1. Seed Program / Kegiatan (tampil di /programs & Peta Satelit)
            $program = Program::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => [
                        'id' => $item['title_id'],
                        'en' => $item['title_en'],
                    ],
                    'banner_image' => $bannerPath,
                    'published_by' => 'Yayasan Yota Wujudkan Asa',
                    'goal' => [
                        'id' => $item['goal_id'],
                        'en' => $item['goal_en'],
                    ],
                    'target_audience' => [
                        'id' => $item['target_id'],
                        'en' => $item['target_en'],
                    ],
                    'methodology' => [
                        'id' => $item['method_id'],
                        'en' => $item['method_en'],
                    ],
                    'location_name' => $item['location_name'],
                    'location_link' => 'https://www.google.com/maps/search/?api=1&query=' . urlencode($item['coordinates']),
                    'coordinates' => $item['coordinates'],
                    'quota_total' => $item['quota_total'],
                    'quota_used' => $item['quota_used'],
                    'target_amount' => 0,
                    'current_amount' => 0,
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                    'status' => $item['status'],
                    'impact_summary' => [
                        'id' => $item['goal_id'],
                        'en' => $item['goal_en'],
                    ],
                    'impact_stats' => [
                        'pillar_code' => $item['area_codes'][0],
                        'program_area' => $item['area_label'],
                        'province' => $item['province'],
                        'city' => $item['city'],
                        'detail_address' => $item['detail_address'],
                    ],
                ]
            );

            // Relasikan ke Program Areas (impact_areas)
            if (Schema::hasTable('program_impact_areas') && $areasByCode->isNotEmpty()) {
                $attachIds = [];
                foreach ($item['area_codes'] as $code) {
                    if (isset($areasByCode[$code])) {
                        $attachIds[] = $areasByCode[$code]->id;
                    }
                }
                if (!empty($attachIds)) {
                    $program->impactAreas()->syncWithoutDetaching($attachIds);
                }
            }

            // Susun galeri foto dokumentasi di dalam isi artikel jika foto > 1
            $extraPhotosHtml = '';
            if ($item['photos'] > 1) {
                $extraPhotosHtml .= '<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 my-6">';
                for ($p = 2; $p <= $item['photos']; $p++) {
                    $imgUrl = '/storage/kegiatan-yota/' . $item['slug'] . '/' . $p . '.jpg';
                    $extraPhotosHtml .= '<figure class="overflow-hidden rounded-xl border border-slate-200"><img src="' . $imgUrl . '" alt="' . e($item['title_id']) . ' - Dokumentasi ' . $p . '" class="w-full h-56 object-cover" loading="lazy"></figure>';
                }
                $extraPhotosHtml .= '</div>';
            }

            // 2. Seed Artikel Resmi di Publications (tampil di /publications & Beranda)
            Publication::updateOrCreate(
                ['slug' => 'berita-' . $item['slug']],
                [
                    'type' => $item['pub_type'],
                    'title' => [
                        'id' => $item['title_id'],
                        'en' => $item['title_en'],
                    ],
                    'description' => [
                        'id' => Str::limit($item['goal_id'], 180),
                        'en' => Str::limit($item['goal_en'], 180),
                    ],
                    'content' => [
                        'id' => $item['article_id'] . $extraPhotosHtml,
                        'en' => $item['article_en'] . $extraPhotosHtml,
                    ],
                    'banner' => $bannerPath,
                    'author' => 'Tim Redaksi & Lapangan YOTA',
                    'published_at' => $startDate,
                    'is_verified' => true,
                    'views' => 0,
                    'shares' => 0,
                    'comments_count' => 0,
                ]
            );

            // 3. Seed Semua Foto ke Galeri Dokumentasi (/gallery)
            if (Schema::hasTable('galleries') && $item['photos'] > 0) {
                for ($p = 1; $p <= $item['photos']; $p++) {
                    $galleryTitle = $item['photos'] > 1
                        ? $item['title_id'] . ' (#' . $p . ')'
                        : $item['title_id'];

                    Gallery::updateOrCreate(
                        ['slug' => Str::slug($item['slug'] . '-foto-' . $p)],
                        [
                            'title' => Str::limit($galleryTitle, 240, ''),
                            'image' => "kegiatan-yota/{$item['slug']}/{$p}.jpg",
                            'category' => $item['area_label'],
                            'description' => Str::limit($item['goal_id'], 220),
                            'is_active' => true,
                            'order' => $galleryOrder++,
                        ]
                    );
                }
            }
        }

        // Seed BioTag ke Katalog Products & Solutions (/innovation)
        if (Schema::hasTable('social_products')) {
            SocialProduct::updateOrCreate(
                ['slug' => 'biotag'],
                [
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
                    'is_active' => true,
                    'published_by' => 'Yota Adiwidya Center · Innovation & Research',
                ]
            );

            SocialProduct::updateOrCreate(
                ['slug' => 'board-game-chocostrategy'],
                [
                    'category' => 'Educational Products',
                    'banner_image' => 'products/boardgames/chocostrategy.jpg',
                    'name' => [
                        'id' => 'Board Game CHOCOSTRATEGY — Kebun Berkelanjutan',
                        'en' => 'CHOCOSTRATEGY Board Game — Sustainable Cacao Agroforestry',
                    ],
                    'description' => [
                        'id' => 'CHOCOSTRATEGY adalah permainan papan edukatif bertema agroforestri kakao berkelanjutan (SIYOTA Agroforestry) yang mengajak pemain menyeimbangkan produktivitas kebun dan kelestarian ekosistem melalui pengambilan keputusan strategis.',
                        'en' => 'CHOCOSTRATEGY is an educational board game on sustainable cacao agroforestry that teaches players to balance farm productivity and ecosystem conservation through strategic decision-making.',
                    ],
                    'features' => [
                        'id' => 'Dilengkapi Guide Book lengkap, Kartu Kebun Kakao, Kartu Tantangan, Kartu Aksi, Kartu Bonus, serta Kartu Spesial Penjaga Kakao dengan sistem skor Produksi & Konservasi.',
                        'en' => 'Includes a full Guide Book, Cacao Farm Cards, Challenge Cards, Action Cards, Bonus Cards, and Special Cacao Guardian Cards with Production & Conservation scoring.',
                    ],
                    'benefits' => [
                        'id' => 'Memperkenalkan konsep pertanian regeneratif, agroforestri, dan konservasi lingkungan secara menyenangkan bagi pelajar, pemuda, maupun komunitas petani.',
                        'en' => 'Introduces regenerative agriculture, agroforestry, and environmental stewardship in an engaging format for students, youth, and farming communities.',
                    ],
                    'is_active' => true,
                    'published_by' => 'Yota Adiwidya Center · Educational Products',
                ]
            );

            SocialProduct::updateOrCreate(
                ['slug' => 'board-game-saviora'],
                [
                    'category' => 'Educational Products',
                    'banner_image' => 'products/boardgames/saviora.jpg',
                    'name' => [
                        'id' => 'Board Game SAVIORA — Smart Action for Earth Rescue',
                        'en' => 'SAVIORA Board Game — Smart Action for Earth Rescue',
                    ],
                    'description' => [
                        'id' => 'SAVIORA (Smart Action for Earth Rescue) adalah board game edukasi kebencanaan dan teknologi IoT yang melatih pemain merancang sistem peringatan dini serta respons darurat berbasis sensor untuk menyelamatkan lingkungan dan masyarakat.',
                        'en' => 'SAVIORA (Smart Action for Earth Rescue) is an interactive disaster resilience and IoT education board game that trains players to design sensor-based early warning and emergency response systems.',
                    ],
                    'features' => [
                        'id' => 'Dilengkapi Guide Book, Papan Misi Pusat Komando, Kartu Bencana (Kebakaran Hutan, dll.), Kartu Sensor Detektif (Water Level Sensor), Kartu Mikrokontroler (ESP32, Heltec LoRa), dan Kartu Aksi Darurat.',
                        'en' => 'Includes a Guide Book, Command Center Game Board, Hazard Cards, Detective Sensor Cards (Water Level Sensor), Microcontroller Cards (ESP32, Heltec LoRa), and Emergency Action Cards.',
                    ],
                    'benefits' => [
                        'id' => 'Menggabungkan literasi STEM/IoT dengan kesiapsiagaan bencana secara seru dan kolaboratif bagi sekolah, pramuka, relawan, dan komunitas tangguh bencana.',
                        'en' => 'Blends STEM/IoT literacy with disaster preparedness in a fun, collaborative game for schools, scouts, volunteers, and resilient communities.',
                    ],
                    'is_active' => true,
                    'published_by' => 'Yota Adiwidya Center · Educational Products',
                ]
            );
        }

        // Update HeroSlide lama jika file gambarnya tidak ada di storage agar memakai foto resmi CAP 2026
        if (Schema::hasTable('hero_slides')) {
            foreach (\App\Models\HeroSlide::all() as $slide) {
                $raw = ltrim((string) ($slide->image ?? ''), '/');
                if ($raw === '' || !\Illuminate\Support\Facades\Storage::disk('public')->exists($raw)) {
                    $slide->update(['image' => 'kegiatan-yota/collaborative-action-program-2026/1.jpg']);
                }
            }
        }
    }
}
