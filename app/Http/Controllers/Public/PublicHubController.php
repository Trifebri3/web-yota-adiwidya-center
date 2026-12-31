<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\View\View;

class PublicHubController extends Controller
{
    public function index(): View
    {
        $hubUrl = rtrim((string) env('YOTA_HUB_URL', 'https://hub.siyota.or.id'), '/');
        $cacheKey = 'yota_hub_public_catalog_v2';
        $catalog = Cache::get($cacheKey);

        if (! is_array($catalog)) {
            try {
                $response = Http::timeout(4)
                    ->acceptJson()
                    ->get($hubUrl . '/api/public/catalog');

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json) && array_key_exists('opportunities', $json)) {
                        $catalog = [
                            'is_live' => true,
                            'synced_at' => $json['synced_at'] ?? null,
                            'stats' => $json['stats'] ?? [],
                            'opportunities' => is_array($json['opportunities']) ? $json['opportunities'] : [],
                        ];
                        Cache::put($cacheKey, $catalog, 60);
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan error koneksi sementara; jangan cache kegagalan
            }
        }

        $opportunities = $catalog['opportunities'] ?? [];
        $isLiveSynced = (bool) ($catalog['is_live'] ?? false);
        $stats = $catalog['stats'] ?? [
            'published_events' => count($opportunities),
            'communities' => 0,
        ];

        return view('public.hub', [
            'hubUrl' => $hubUrl,
            'opportunities' => $opportunities,
            'isLiveSynced' => $isLiveSynced,
            'stats' => $stats,
        ]);
    }

    private function defaultOpportunities(string $hubUrl): array
    {
        return [
            [
                'id' => 'tree',
                'name' => 'Tanam pohon bersama',
                'category' => 'Volunteer',
                'mode' => 'Bandung · Tatap muka',
                'desc' => 'Turun langsung bersama komunitas dalam aksi lingkungan dan pemulihan ekosistem.',
                'cover' => 'photo-tree',
                'icon' => 'Trees',
                'intent' => 'Menjadi volunteer',
                'details' => [
                    'Penanaman dan perawatan bibit bersama komunitas.',
                    'Kolaborasi dengan relawan dan mitra lokal.',
                    'Rekam kontribusi dalam portofolio setelah verifikasi.',
                ],
                'cta' => 'Minat ikut aksi',
                'hub_url' => $hubUrl . '/kegiatan',
            ],
            [
                'id' => 'talk',
                'name' => 'Future Skills Talk',
                'category' => 'Seminar',
                'mode' => 'Online · Webinar',
                'desc' => 'Temukan wawasan baru tentang pengembangan diri, teknologi dan peluang karier.',
                'cover' => 'blue',
                'icon' => 'Mic',
                'intent' => 'Mengikuti seminar',
                'details' => [
                    'Diskusi dan pembelajaran bersama narasumber.',
                    'Pendaftaran melalui HUB dan akses tiket elektronik.',
                    'Piagam mengikuti persyaratan penyelenggara.',
                ],
                'cta' => 'Minat ikut seminar',
                'hub_url' => $hubUrl . '/kegiatan',
            ],
            [
                'id' => 'competition',
                'name' => 'Create for the Future',
                'category' => 'Lomba',
                'mode' => 'Online · Individu atau tim',
                'desc' => 'Ubah ide menjadi karya inovatif dan tampilkan kontribusimu dalam sebuah kompetisi.',
                'cover' => 'gold',
                'icon' => 'Trophy',
                'intent' => 'Mengikuti lomba dan challenge',
                'details' => [
                    'Pilih challenge yang sesuai minat.',
                    'Kirim karya atau perkembangan proyek sesuai ketentuan.',
                    'Hadiah dan penilaian mengikuti aturan setiap challenge.',
                ],
                'cta' => 'Minat ikut lomba',
                'hub_url' => $hubUrl . '/kegiatan',
            ],
            [
                'id' => 'course',
                'name' => 'Disaster Ready',
                'category' => 'Belajar',
                'mode' => 'Online · YOTA EDU',
                'desc' => 'Pelajari kesiapsiagaan melalui materi dan aktivitas pembelajaran yang ramah pemula.',
                'cover' => 'photo-workshop',
                'icon' => 'BookOpen',
                'intent' => 'Mengembangkan kompetensi',
                'details' => [
                    'Pembelajaran formal dan materi bertahap melalui EDU.',
                    'Kuis dan kegiatan kesiapsiagaan yang relevan.',
                    'Kredensial sesuai syarat program.',
                ],
                'cta' => 'Mulai belajar',
                'hub_url' => 'https://edu.siyota.or.id',
            ],
            [
                'id' => 'quest',
                'name' => 'Green Action Quest',
                'category' => 'Challenge',
                'mode' => 'Fleksibel · Mandiri atau tim',
                'desc' => 'Ambil misi kecil, dokumentasikan aksi, dan bangun kebiasaan yang berdampak.',
                'cover' => 'dark',
                'icon' => 'Flag',
                'intent' => 'Mengikuti lomba dan challenge',
                'details' => [
                    'Misi sesuai brief dan persyaratan penyelenggara.',
                    'Unggah hasil karya atau bukti aktivitas sesuai panduan.',
                    'XP dan reward mengikuti verifikasi.',
                ],
                'cta' => 'Mulai petualangan',
                'hub_url' => $hubUrl . '/misi',
            ],
            [
                'id' => 'idea',
                'name' => 'Ruang Ide & Kolaborasi',
                'category' => 'Kolaborasi',
                'mode' => 'Digital · Komunitas',
                'desc' => 'Bawa gagasanmu, temukan rekan, dan kembangkan proyek bersama Sobat YOTA.',
                'cover' => 'gray',
                'icon' => 'Handshake',
                'intent' => 'Mengembangkan ide bersama',
                'details' => [
                    'Ajukan ide dan undang pengguna lain untuk berkolaborasi.',
                    'Bagikan perkembangan dan dokumentasi yang sesuai.',
                    'Pendampingan atau kolaborasi resmi dapat difasilitasi sesuai evaluasi.',
                ],
                'cta' => 'Ajukan ide',
                'hub_url' => $hubUrl . '/komunitas',
            ],
        ];
    }
}
