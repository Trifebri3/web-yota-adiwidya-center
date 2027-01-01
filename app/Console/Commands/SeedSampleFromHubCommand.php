<?php

namespace App\Console\Commands;

use App\Models\Publication;
use App\Models\ScientificArticle;
use App\Models\User;
use Illuminate\Console\Command;

class SeedSampleFromHubCommand extends Command
{
    protected $signature = 'publications:seed-hub-samples {--email=trifebriansah321@gmail.com}';

    protected $description = 'Buat contoh 1 artikel biasa (dari HUB, siap review OMC) dan 1 kajian ilmiah untuk akun Tri Febriansah';

    public function handle(): int
    {
        $email = (string) $this->option('email');
        $user = User::where('email', $email)->first();
        $authorName = $user?->name ?: 'Tri Febriansah';

        // 1. Contoh Artikel Biasa (Non-Official dari YOTA HUB -> masuk antrean Review OMC)
        $pubSlug = 'peran-pemuda-ketahanan-iklim-komunitas-hulu-sample';
        $pubTitleId = 'Peran Pemuda dalam Membangun Ketahanan Iklim Berbasis Komunitas di Kawasan Hulu';
        $pubTitleEn = 'The Role of Youth in Building Community-Based Climate Resilience in Upstream Areas';
        $pubSummary = 'Artikel kontribusi komunitas mengenai kolaborasi anak muda, literasi kebencanaan, dan aksi pelestarian mata air dari akar rumput.';
        $pubContent = '<p>Perubahan iklim tidak lagi menjadi isu yang jauh dari kehidupan sehari-hari masyarakat. Di berbagai wilayah hulu Jawa Barat, fluktuasi curah hujan ekstrem mulai berdampak langsung pada ketersediaan air bersih dan stabilitas lereng.</p>'
            . '<h2>Mengapa Aksi Komunitas Menjadi Kunci?</h2>'
            . '<p>Pendekatan berbasis komunitas memungkinkan warga lokal dan generasi muda menjadi garda terdepan dalam pemantauan lingkungan, edukasi mitigasi di sekolah, serta pemulihan tutupan vegetasi di sekitar sumber mata air.</p>'
            . '<blockquote>Ketahanan iklim bukan hanya tentang teknologi tinggi, melainkan tentang kepedulian kolektif yang bergerak konsisten dari tingkat desa.</blockquote>'
            . '<ul><li>Pemetaan titik rawan banjir dan longsor secara partisipatif bersama relawan lokal.</li><li>Integrasi edukasi kebencanaan kreatif untuk anak usia sekolah dasar.</li><li>Kolaborasi lintas sektor antara komunitas pemuda, pemerintah desa, dan akademisi.</li></ul>';

        $publication = Publication::updateOrCreate(
            ['slug' => $pubSlug],
            [
                'type' => 'artikel_umum',
                'author' => $authorName,
                'banner' => 'image/og-share.jpg',
                'is_verified' => false,
                'is_official' => false,
                'source_platform' => 'hub',
                'status' => 'pending_review',
                'hub_source_ref' => "Kontribusi YOTA HUB ({$email})",
                'published_at' => now(),
                'title' => ['id' => $pubTitleId, 'en' => $pubTitleEn],
                'description' => ['id' => $pubSummary, 'en' => $pubSummary],
                'content' => ['id' => $pubContent, 'en' => $pubContent],
            ]
        );

        // 2. Contoh Kajian Ilmiah (Terverifikasi -> tampil di /kajian-ilmiah dengan IEEE PDF & Anti-Copy)
        $sciSlug = 'model-partisipatif-deteksi-dini-kerentanan-lereng-cisewu-2026';
        $sci = ScientificArticle::updateOrCreate(
            ['slug' => $sciSlug],
            [
                'user_id' => $user?->id,
                'is_verified' => true,
                'published_at' => now(),
                'cover_image' => 'image/og-share.jpg',
                'title' => [
                    'id' => 'Model Partisipatif Deteksi Dini Kerentanan Lereng Berbasis Sensor IoT dan Edukasi Komunitas di Wilayah Hulu',
                    'en' => 'Participatory Early Detection Model for Slope Vulnerability Based on IoT Sensors and Community Education in Upstream Regions',
                ],
                'abstract' => [
                    'id' => '<p>Kajian ini merancang dan mengevaluasi model deteksi dini gerakan tanah berbasis sensor kelembapan tanah serta inklinometer berbiaya rendah yang dipadukan dengan kesiapsiagaan komunitas sekolah dan desa di kawasan hulu Jawa Barat. Hasil uji lapangan menunjukkan penurunan waktu respon peringatan dini hingga 42% dibandingkan pelaporan manual konvensional.</p>',
                    'en' => '<p>This study designs and evaluates a low-cost IoT-based landslide early detection model combining soil moisture and inclinometer sensors with school and village community preparedness in upstream West Java. Field trials demonstrate a 42% reduction in early warning response time compared to conventional manual reporting.</p>',
                ],
                'introduction' => [
                    'id' => '<p>Kawasan perbukitan vulkanik di Jawa Barat memiliki tingkat kerentanan gerakan tanah yang tinggi, terutama pada puncak musim hujan. Keterbatasan sistem pemantauan terdistribusi di tingkat desa sering menyebabkan keterlambatan evakuasi.</p><p>Integrasi teknologi tepat guna bersama partisipasi aktif relawan lokal menjadi solusi strategis untuk menjembatani kesenjangan informasi kebencanaan.</p>',
                    'en' => '<p>Volcanic hilly regions in West Java exhibit high landslide susceptibility during peak rainy seasons. Limited distributed monitoring at the village level often delays evacuation responses.</p>',
                ],
                'methodology' => [
                    'id' => '<p>Penelitian menggunakan pendekatan <em>Research and Development</em> (R&amp;D) dengan tiga tahapan utama: (1) kalibrasi sensor kelembapan tanah kapasitif dan sensor kemiringan MPU-6050, (2) integrasi telemetri ke dashboard SIYOTA, dan (3) simulasi respon komunitas bersama sekolah mitra.</p>'
                        . '<table><thead><tr><th>Parameter Uji</th><th>Ambang Waspada</th><th>Ambang Siaga</th></tr></thead><tbody><tr><td>Kelembapan Tanah</td><td>&gt; 70%</td><td>&gt; 85%</td></tr><tr><td>Kemiringan Lereng</td><td>&gt; 2.5 derajat</td><td>&gt; 5.0 derajat</td></tr></tbody></table>',
                    'en' => '<p>This research employs a Research and Development (R&amp;D) approach across three stages: sensor calibration, telemetry integration into the SIYOTA dashboard, and community response drills with partner schools.</p>',
                ],
                'results' => [
                    'id' => '<p>Pengujian selama 30 hari di titik pantau menunjukkan akurasi pembacaan kelembapan tanah sebesar 94,6% dan stabilitas pengiriman paket data sebesar 98,2%. Simulasi di tingkat komunitas berhasil menurunkan waktu respon warga di bawah 8 menit.</p>',
                    'en' => '<p>Thirty-day field testing achieved 94.6% soil moisture reading accuracy and 98.2% telemetry packet delivery stability, reducing community drill response time under 8 minutes.</p>',
                ],
                'discussion' => [
                    'id' => '<p>Keberhasilan sistem tidak semata ditentukan oleh keandalan perangkat keras, melainkan oleh pemahaman warga dalam membaca indikator warna peringatan serta keberadaan jalur evakuasi yang disepakati bersama.</p>',
                    'en' => '<p>System effectiveness depends not only on hardware reliability but also on community literacy in interpreting alert thresholds and agreed evacuation routes.</p>',
                ],
                'conclusion' => [
                    'id' => '<p>Integrasi sensor IoT berbiaya rendah dengan edukasi mitigasi berbasis komunitas terbukti efektif meningkatkan kesiapsiagaan bencana di tingkat tapak dan layak direplikasi pada wilayah rawan longsor lainnya.</p>',
                    'en' => '<p>Integrating low-cost IoT sensors with community-based mitigation education effectively improves grassroots disaster readiness and is replicable across other landslide-prone areas.</p>',
                ],
                'references' => [
                    'id' => '<ol><li>Febriansah, T., et al. (2026). <em>Community-Based Disaster Resilience Framework in West Java</em>. SIYOTA Scientific Repository.</li><li>BNPB. (2025). <em>Pedoman Sistem Peringatan Dini Gerakan Tanah Berbasis Masyarakat</em>. Jakarta.</li></ol>',
                    'en' => '<ol><li>Febriansah, T., et al. (2026). <em>Community-Based Disaster Resilience Framework in West Java</em>. SIYOTA Scientific Repository.</li><li>BNPB. (2025). <em>Community-Based Landslide Early Warning Guidelines</em>. Jakarta.</li></ol>',
                ],
            ]
        );

        if ($user) {
            $sci->authors()->syncWithoutDetaching([$user->id]);
        }

        $this->info("1. Artikel Biasa (Non-Official, status pending_review di /admin/omc/review-hub): ID #{$publication->id}");
        $this->info("2. Kajian Ilmiah (Terbit di /kajian-ilmiah/{$sci->slug}): ID #{$sci->id} (Author: {$authorName})");

        return self::SUCCESS;
    }
}
