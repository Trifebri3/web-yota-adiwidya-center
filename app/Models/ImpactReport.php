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
    $totals = [];

    $normalizeStat = static function (string $label): array {
        $slug = \Illuminate\Support\Str::slug($label);

        return match (true) {
            in_array($slug, ['penerima-manfaat', 'penerima-manfaat-langsung', 'total-penerima-manfaat', 'beneficiaries', 'peserta-terdampak'], true) => ['penerima-manfaat', 'Penerima Manfaat', 'Beneficiaries'],
            in_array($slug, ['relawan', 'relawan-terlibat', 'volunteer', 'volunteers'], true) => ['relawan', 'Relawan Terlibat', 'Volunteers'],
            in_array($slug, ['program', 'program-aksi', 'kegiatan', 'aksi-lapangan'], true) => ['program-aksi', 'Program & Aksi', 'Programs & Actions'],
            in_array($slug, ['pohon-tertanam', 'bibit-tertanam', 'penanaman-pohon'], true) => ['pohon-tertanam', 'Pohon Tertanam', 'Trees Planted'],
            default => [$slug, $label, $label],
        };
    };

    foreach ($allReports as $report) {
        if ($report->stats_data) {
            foreach ($report->stats_data as $stat) {
                [$key, $labelId, $labelEn] = $normalizeStat((string) ($stat['label_id'] ?? 'Dampak'));

                // Bersihkan angka: Hapus semua karakter kecuali angka dan titik
                $cleanValue = preg_replace('/[^0-9.]/', '', (string) ($stat['value'] ?? '0'));
                $value = (float) $cleanValue;
                $symbol = preg_replace('/[0-9.,\s]/', '', (string) ($stat['value'] ?? ''));

                if (!isset($totals[$key])) {
                    $totals[$key] = [
                        'value' => 0,
                        'label_id' => $labelId,
                        'label_en' => $stat['label_en'] ?? $labelEn,
                        'sub_id' => $stat['sub_id'] ?? '',
                        'symbol' => $symbol ?: '+',
                    ];
                }
                $totals[$key]['value'] += $value;
            }
        }
    }

    // Gabungkan data nyata dari YOTA OS (Proyek & Penerima Manfaat Lapangan)
    try {
        $osSnapshot = app(\App\Services\YotaOsTransparencyClient::class)->getSnapshot();
        $osBeneficiaries = (int) ($osSnapshot['summary']['total_beneficiaries_actual'] ?? 0);
        $osProjects = (int) ($osSnapshot['summary']['projects_count'] ?? 0);

        if ($osBeneficiaries > 0) {
            if (!isset($totals['penerima-manfaat'])) {
                $totals['penerima-manfaat'] = [
                    'value' => 0,
                    'label_id' => 'Penerima Manfaat',
                    'label_en' => 'Beneficiaries',
                    'sub_id' => 'Impact Report + YOTA OS',
                    'symbol' => '+',
                ];
            }
            $totals['penerima-manfaat']['value'] += $osBeneficiaries;
        }

        if ($osProjects > 0) {
            $totals['proyek-lapangan-yota-os'] = [
                'value' => $osProjects,
                'label_id' => 'Proyek Lapangan (YOTA OS)',
                'label_en' => 'Field Projects (YOTA OS)',
                'sub_id' => 'Tersinkronisasi langsung',
                'symbol' => '',
            ];
        }
    } catch (\Throwable) {
    }

    return collect($totals)->sortByDesc('value');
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
