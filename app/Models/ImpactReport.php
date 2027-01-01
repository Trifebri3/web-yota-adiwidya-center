<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ImpactReport extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'description', 'cover_image',
        'pdf_path', 'goals', 'targets', 'location', 'methodology','province',      // Pastikan ada
    'impact_value',  // TAMBAHKAN INI
        'stats_data', 'impact_stories', 'published_at', 'is_verified'
    ];

    protected $casts = [
        'title' => 'json', 'description' => 'json', 'goals' => 'json',
        'targets' => 'json', 'methodology' => 'json', 'stats_data' => 'json',
        'impact_stories' => 'json', 'published_at' => 'date', 'impact_value' => 'float'
    ];

    protected static function boot() {
        parent::boot();
        static::creating(fn($model) => $model->slug = Str::slug($model->title['id']) . '-' . Str::random(5));
    }

    // app/Models/ImpactReport.php

public static function getLatestFootprint()
{
    // Mengambil laporan terbaru yang memiliki data statistik
    return self::where('is_verified', true)
               ->whereNotNull('stats_data')
               ->latest()
               ->first();
}
// app/Models/ImpactReport.php

public static function getGlobalStatistics(bool $includeZero = false)
{
    $allReports = self::where('is_verified', true)->get();

    // 6 Pilar Resmi Yayasan Yota Wujudkan Asa (SROI & Multiplier Effect)
    $pillars = [
        'youth-development' => [
            'value' => 0,
            'label_id' => '01 · Youth Development',
            'label_en' => '01 · Youth Development',
            'sub_id' => 'Anak, pemuda, sekolah, relawan & pembelajaran STEM',
            'symbol' => '+',
        ],
        'community-empowerment' => [
            'value' => 0,
            'label_id' => '02 · Community Empowerment',
            'label_en' => '02 · Community Empowerment',
            'sub_id' => 'Penerima manfaat desa/komunitas, mitra & dampak YOTA OS',
            'symbol' => '+',
        ],
        'environmental-conservation' => [
            'value' => 0,
            'label_id' => '03 · Environmental Conservation',
            'label_en' => '03 · Environmental Conservation',
            'sub_id' => 'Pohon tertanam, bibit produktif & pengelolaan sampah',
            'symbol' => '+',
        ],
        'innovation-research' => [
            'value' => 0,
            'label_id' => '04 · Innovation & Research',
            'label_en' => '04 · Innovation & Research',
            'sub_id' => 'Robotika, chatbot, boardgame & teknologi tepat guna',
            'symbol' => '+',
        ],
        'disaster-resilience' => [
            'value' => 260,
            'label_id' => '05 · Disaster Resilience',
            'label_en' => '05 · Disaster Resilience',
            'sub_id' => 'Buku edukasi mitigasi di 60 sekolah & edukasi 200+ anak SD',
            'detail_id' => 'Program YOTA Siaga & Scout Tech Resilience telah mendistribusikan buku edukasi mitigasi bencana ke 60 sekolah serta memberikan edukasi kesiapsiagaan langsung kepada lebih dari 200 anak SD.',
            'symbol' => '+',
        ],
        'knowledge-publication' => [
            'value' => 0,
            'label_id' => '06 · Knowledge, Publication & Advocacy',
            'label_en' => '06 · Knowledge, Publication & Advocacy',
            'sub_id' => 'Buku fisik, e-book, pembaca digital & publikasi riset',
            'symbol' => '+',
        ],
    ];

    $classifyPillar = static function (string $label, string $reportCategory = ''): ?string {
        $s = \Illuminate\Support\Str::slug($label);
        $cat = \Illuminate\Support\Str::slug($reportCategory);

        if (str_contains($s, 'day') || str_contains($s, 'hari') || str_contains($s, 'durasi')) {
            return null;
        }
        if (preg_match('/(tree|pohon|seed|bibit|trash|sampah|waste|lingkungan|ekologi|karbon|carbon|fasilitas)/', $s)) {
            return 'environmental-conservation';
        }
        if (preg_match('/(robot|chatbot|boardgame|inovasi|alat|perangkat|tech|iot|ai)/', $s)) {
            return 'innovation-research';
        }
        if (preg_match('/(book|buku|ebook|e-book|reader|pembaca|literasi|publikasi|riset|kajian)/', $s)) {
            return 'knowledge-publication';
        }
        if (preg_match('/(bencana|disaster|siaga|resilience|mitigasi)/', $s) || str_contains($cat, 'disaster') || str_contains($cat, 'bencana')) {
            return 'disaster-resilience';
        }
        if (preg_match('/(child|anak|youth|pemuda|school|sekolah|volunteer|relawan|siswa)/', $s)) {
            return 'youth-development';
        }
        if (preg_match('/(beneficiar|penerima|warga|desa|village|communit|masyarakat|partner|mitra|organizer|district|wilayah|institution|lembaga|cardboard|sembako|tumbler|paket)/', $s)) {
            return 'community-empowerment';
        }

        return 'community-empowerment';
    };

    foreach ($allReports as $report) {
        if ($report->stats_data) {
            foreach ($report->stats_data as $stat) {
                $explicitPillar = $stat['pillar'] ?? null;
                $pillarKey = ($explicitPillar && isset($pillars[$explicitPillar]))
                    ? $explicitPillar
                    : $classifyPillar((string) ($stat['label_id'] ?? ''), (string) ($report->category ?? ''));
                if ($pillarKey === null) {
                    continue;
                }

                $cleanValue = preg_replace('/[^0-9.]/', '', (string) ($stat['value'] ?? '0'));
                $pillars[$pillarKey]['value'] += (float) $cleanValue;
            }
        }
    }

    // Gabungkan data nyata dari YOTA OS (Penerima Manfaat & Proyek Lapangan)
    try {
        $osSnapshot = app(\App\Services\YotaOsTransparencyClient::class)->getSnapshot();
        $osBeneficiaries = (int) ($osSnapshot['summary']['total_beneficiaries_actual'] ?? 0);
        $osProjects = (int) ($osSnapshot['summary']['projects_count'] ?? 0);

        $pillars['community-empowerment']['value'] += $osBeneficiaries;
        $pillars['innovation-research']['value'] += $osProjects;
    } catch (\Throwable) {
    }

    // Terapkan penyesuaian manual admin dari /admin/omc/impact jika ada
    $overrideFile = storage_path('app/impact_pillar_overrides.json');
    if (is_file($overrideFile)) {
        $overrides = json_decode((string) file_get_contents($overrideFile), true);
        if (is_array($overrides)) {
            foreach ($overrides as $k => $v) {
                if (isset($pillars[$k]) && is_numeric($v)) {
                    $pillars[$k]['value'] = (float) $v;
                }
            }
        }
    }

    $result = collect($pillars);
    if (! $includeZero) {
        $result = $result->filter(fn (array $item) => $item['value'] > 0);
    }

    return $result->sortByDesc('value');
}

public static function getTotalBeneficiaries(): int
{
    $stats = self::getGlobalStatistics();
    $youth = (int) round((float) ($stats->get('youth-development')['value'] ?? 0));
    $community = (int) round((float) ($stats->get('community-empowerment')['value'] ?? 0));
    $resilience = (int) round((float) ($stats->get('disaster-resilience')['value'] ?? 0));
    $knowledge = (int) round((float) ($stats->get('knowledge-publication')['value'] ?? 0));

    return $youth + $community + $resilience + $knowledge;
}
// app/Models/ImpactReport.php

public static function getImpactTrends()
{
    // Mengambil data 6 bulan terakhir untuk grafik (kompatibel dengan MySQL ONLY_FULL_GROUP_BY)
    return self::where('is_verified', true)
        ->whereNotNull('published_at')
        ->selectRaw('MONTHNAME(published_at) as month, MIN(published_at) as first_published_at, COUNT(*) as total_reports')
        ->groupBy('month')
        ->orderBy('first_published_at', 'ASC')
        ->get();
}
}
