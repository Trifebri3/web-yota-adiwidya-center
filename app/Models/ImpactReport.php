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

public static function getGlobalStatistics()
{
    $allReports = self::where('is_verified', true)->get();

    // Kategori besar berbasis SROI & Multiplier Effect (sederhana, terstruktur, dan otomatis terjumlahkan)
    $buckets = [
        'penerima-manfaat' => [
            'value' => 0,
            'label_id' => 'Penerima Manfaat & Jangkauan',
            'label_en' => 'Beneficiaries & Community Reach',
            'sub_id' => 'Penerima langsung + efek pengganda komunitas & desa (termasuk YOTA OS)',
            'symbol' => '+',
        ],
        'aksi-ekologi' => [
            'value' => 0,
            'label_id' => 'Aksi Ekologi & Lingkungan',
            'label_en' => 'Ecological & Waste Action',
            'sub_id' => 'Pohon tertanam, bibit produktif, dan pengelolaan sampah berkelanjutan',
            'symbol' => '+',
        ],
        'edukasi-inovasi' => [
            'value' => 0,
            'label_id' => 'Edukasi, Literasi & Inovasi',
            'label_en' => 'Education, Literacy & Innovation',
            'sub_id' => 'Buku, media ajar, boardgame, robotika & teknologi tepat guna (guna ulang)',
            'symbol' => '+',
        ],
        'wilayah-lembaga' => [
            'value' => 0,
            'label_id' => 'Wilayah, Sekolah & Lembaga',
            'label_en' => 'Regions, Schools & Institutions',
            'sub_id' => 'Sekolah, institusi, desa binaan, dan wilayah jangkauan program',
            'symbol' => '+',
        ],
        'penggerak-kolaborasi' => [
            'value' => 0,
            'label_id' => 'Relawan, Mitra & Proyek (OS)',
            'label_en' => 'Volunteers, Partners & OS Projects',
            'sub_id' => 'Penggerak lapangan, mitra kolaborasi & proyek aktif YOTA OS',
            'symbol' => '+',
        ],
        'dukungan-logistik' => [
            'value' => 0,
            'label_id' => 'Dukungan Logistik & Paket Sosial',
            'label_en' => 'Social Aid & Logistics Support',
            'sub_id' => 'Paket pangan, perlengkapan aktivitas, dan dukungan lapangan',
            'symbol' => '+',
        ],
    ];

    $classifyBucket = static function (string $label): ?string {
        $s = \Illuminate\Support\Str::slug($label);

        if (str_contains($s, 'day') || str_contains($s, 'hari') || str_contains($s, 'durasi')) {
            return null; // Durasi waktu tidak dijumlahkan sebagai volume penerima manfaat
        }
        if (preg_match('/(child|anak|youth|pemuda|beneficiar|penerima|reader|pembaca|siswa|peserta|warga|desa|village|communit|masyarakat)/', $s)) {
            return 'penerima-manfaat';
        }
        if (preg_match('/(tree|pohon|seed|bibit|trash|sampah|waste|lingkungan|ekologi|karbon|carbon|fasilitas)/', $s)) {
            return 'aksi-ekologi';
        }
        if (preg_match('/(book|buku|ebook|e-book|robot|boardgame|chatbot|inovasi|alat|perangkat|literasi|edukasi)/', $s)) {
            return 'edukasi-inovasi';
        }
        if (preg_match('/(school|sekolah|institut|lembaga|district|wilayah|kecamatan|kabupaten|provinsi)/', $s)) {
            return 'wilayah-lembaga';
        }
        if (preg_match('/(volunteer|relawan|partner|mitra|organizer|penyelenggara|proyek|project)/', $s)) {
            return 'penggerak-kolaborasi';
        }
        if (preg_match('/(cardboard|sembako|tumbler|paket|logistik|box)/', $s)) {
            return 'dukungan-logistik';
        }

        return 'penerima-manfaat';
    };

    foreach ($allReports as $report) {
        if ($report->stats_data) {
            foreach ($report->stats_data as $stat) {
                $bucketKey = $classifyBucket((string) ($stat['label_id'] ?? ''));
                if ($bucketKey === null) {
                    continue;
                }

                $cleanValue = preg_replace('/[^0-9.]/', '', (string) ($stat['value'] ?? '0'));
                $buckets[$bucketKey]['value'] += (float) $cleanValue;
            }
        }
    }

    // Tambahkan data nyata dari YOTA OS (Proyek & Penerima Manfaat Lapangan)
    try {
        $osSnapshot = app(\App\Services\YotaOsTransparencyClient::class)->getSnapshot();
        $osBeneficiaries = (int) ($osSnapshot['summary']['total_beneficiaries_actual'] ?? 0);
        $osProjects = (int) ($osSnapshot['summary']['projects_count'] ?? 0);

        $buckets['penerima-manfaat']['value'] += $osBeneficiaries;
        $buckets['penggerak-kolaborasi']['value'] += $osProjects;
    } catch (\Throwable) {
    }

    return collect($buckets)
        ->filter(fn (array $item) => $item['value'] > 0)
        ->sortByDesc('value');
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
