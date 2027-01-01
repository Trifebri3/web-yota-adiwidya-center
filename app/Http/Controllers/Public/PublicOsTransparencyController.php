<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ImpactArea;
use App\Models\Program;
use App\Models\Publication;
use App\Services\YotaOsTransparencyClient;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PublicOsTransparencyController extends Controller
{
    public function __construct(private readonly YotaOsTransparencyClient $osClient) {}

    public function index(Request $request): View
    {
        $snapshot = $this->osClient->getSnapshot(forceRefresh: $request->boolean('refresh'));

        $globalStats = collect();
        $totalBeneficiaries = 0;
        $impactReports = collect();
        try {
            if (Schema::hasTable('impact_reports')) {
                $globalStats = \App\Models\ImpactReport::getGlobalStatistics(includeZero: true);
                $totalBeneficiaries = \App\Models\ImpactReport::getTotalBeneficiaries();
                $impactReports = \App\Models\ImpactReport::where('is_verified', true)->latest()->take(9)->get();
            }
        } catch (Throwable) {
        }

        return view('public.transparansi.index', [
            'osTransparency' => $snapshot,
            'globalStats' => $globalStats,
            'totalBeneficiaries' => $totalBeneficiaries,
            'impactReports' => $impactReports,
        ]);
    }

    private function authorizeWebhook(Request $request): void
    {
        $secret = (string) config('yota_os.sync_secret', '');
        if ($secret !== '') {
            $provided = (string) $request->header('X-YOTA-SYNC-SECRET', '');
            abort_unless(hash_equals($secret, $provided), 401, 'Invalid sync webhook secret.');
        }
    }

    private function flushSeoCaches(): void
    {
        foreach ([
            'siyota_dynamic_sitemap_xml',
            'siyota_google_news_sitemap_xml',
            'siyota_llms_txt',
            'siyota_llms_full_txt',
            'siyota_rss_feed_xml',
            'siyota_knowledge_graph_json',
        ] as $key) {
            Cache::forget($key);
        }
    }

    private function mapOsStatus(string $osStatus): string
    {
        $s = strtolower(trim($osStatus));
        if (in_array($s, ['completed', 'closed', 'archived', 'history', 'done'], true)) {
            return 'history';
        }
        if (in_array($s, ['planned', 'draft', 'upcoming'], true)) {
            return 'upcoming';
        }
        return 'ongoing';
    }

    private function upsertProgramPayload(array $data): ?Program
    {
        if (!Schema::hasTable('programs')) {
            return null;
        }

        $name = trim((string) ($data['name'] ?? 'Program YOTA'));
        $code = trim((string) ($data['code'] ?? ''));
        $slug = !empty($data['slug'])
            ? Str::slug((string) $data['slug'])
            : Str::slug($name . ($code ? '-' . $code : ''));

        $existing = Program::where('slug', $slug)->first();

        $banner = $existing?->banner_image ?? '';
        if (!empty($data['banner_url']) && is_string($data['banner_url'])) {
            $downloaded = $this->downloadAndCompressBanner($data['banner_url'], 'kegiatan-yota/os-' . $slug . '.jpg');
            if ($downloaded) {
                $banner = $downloaded;
            }
        }

        $desc = trim((string) ($data['description'] ?? ''));
        $goal = trim((string) ($data['objectives'] ?? $desc ?: $name));
        $province = trim((string) ($data['province'] ?? 'Jawa Barat'));
        $city = trim((string) ($data['city'] ?? 'Kab. Bandung'));
        $locationName = trim((string) ($data['location_name'] ?? ($city . ', ' . $province)));
        $pillarCode = trim((string) ($data['pillar_code'] ?? '02'));
        $programArea = trim((string) ($data['program_area'] ?? 'Community Empowerment'));

        $existingStats = is_array($existing?->impact_stats) ? $existing->impact_stats : [];
        $stats = array_merge($existingStats, [
            'pillar_code' => $pillarCode,
            'program_area' => $programArea,
            'province' => $province,
            'city' => $city,
            'os_project_code' => $code,
            'progress_percent' => (float) ($data['progress_percent'] ?? 0),
            'beneficiaries_target' => (int) ($data['target_beneficiaries'] ?? 0),
            'beneficiaries_actual' => (int) ($data['actual_beneficiaries'] ?? 0),
            'programs_count' => (int) ($data['programs_count'] ?? 0),
            'synced_from_os' => true,
            'os_synced_at' => now()->toIso8601String(),
        ]);

        $program = Program::updateOrCreate(
            ['slug' => $slug],
            [
                'title' => [
                    'id' => $name,
                    'en' => trim((string) ($data['name_en'] ?? $name)),
                ],
                'banner_image' => $banner,
                'published_by' => 'YOTA OS · Yayasan Yota Wujudkan Asa',
                'goal' => [
                    'id' => $goal,
                    'en' => trim((string) ($data['objectives_en'] ?? $goal)),
                ],
                'target_audience' => [
                    'id' => trim((string) ($data['target_audience'] ?? 'Masyarakat dan penerima manfaat program')),
                    'en' => trim((string) ($data['target_audience_en'] ?? 'Program beneficiaries and partner communities')),
                ],
                'methodology' => [
                    'id' => $desc ?: $goal,
                    'en' => trim((string) ($data['description_en'] ?? $desc ?: $goal)),
                ],
                'location_name' => $locationName,
                'coordinates' => trim((string) ($data['coordinates'] ?? '-6.9175, 107.6191')),
                'quota_total' => max(1, (int) ($data['target_beneficiaries'] ?? 100)),
                'quota_used' => max(0, (int) ($data['actual_beneficiaries'] ?? 0)),
                'target_amount' => 0,
                'current_amount' => 0,
                'start_date' => !empty($data['start_date']) ? Carbon::parse($data['start_date']) : now(),
                'end_date' => !empty($data['end_date']) ? Carbon::parse($data['end_date']) : now()->addMonths(6),
                'status' => $this->mapOsStatus((string) ($data['status'] ?? 'ongoing')),
                'impact_summary' => [
                    'id' => trim((string) ($data['impact_summary'] ?? $goal)),
                    'en' => trim((string) ($data['impact_summary_en'] ?? $goal)),
                ],
                'impact_stats' => $stats,
            ]
        );

        if (Schema::hasTable('program_impact_areas') && Schema::hasTable('impact_areas')) {
            $area = ImpactArea::where('code', $pillarCode)->first();
            if ($area) {
                $program->impactAreas()->syncWithoutDetaching([$area->id]);
            }
        }

        return $program;
    }

    private function downloadAndCompressBanner(string $url, string $relativeDest): ?string
    {
        if (!Str::startsWith($url, ['http://', 'https://'])) {
            return null;
        }
        try {
            $resp = Http::timeout(8)->get($url);
            if (!$resp->successful()) {
                return null;
            }
            $img = @imagecreatefromstring($resp->body());
            if (!$img) {
                return null;
            }
            $w = imagesx($img);
            $h = imagesy($img);
            $max = 1280;
            if ($w > $max || $h > $max) {
                $ratio = min($max / $w, $max / $h);
                $dst = imagecreatetruecolor((int) round($w * $ratio), (int) round($h * $ratio));
                imagecopyresampled($dst, $img, 0, 0, 0, 0, (int) round($w * $ratio), (int) round($h * $ratio), $w, $h);
                imagedestroy($img);
                $img = $dst;
            }
            imageinterlace($img, true);

            $fullDest = storage_path('app/public/' . ltrim($relativeDest, '/'));
            $dir = dirname($fullDest);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            imagejpeg($img, $fullDest, 68);
            @chmod($fullDest, 0644);
            imagedestroy($img);

            return ltrim($relativeDest, '/');
        } catch (Throwable) {
            return null;
        }
    }

    public function webhookSync(Request $request): JsonResponse
    {
        $this->authorizeWebhook($request);

        $this->osClient->clearCache();
        $fresh = $this->osClient->getSnapshot(forceRefresh: true);

        $syncedCount = 0;
        foreach (($fresh['projects'] ?? []) as $proj) {
            if (!is_array($proj) || empty($proj['name'])) {
                continue;
            }
            $firstPhoto = null;
            foreach (($proj['programs'] ?? []) as $pr) {
                if (!empty($pr['photo_url'])) {
                    $firstPhoto = $pr['photo_url'];
                    break;
                }
            }
            $this->upsertProgramPayload([
                'code' => $proj['code'] ?? '',
                'name' => $proj['name'],
                'description' => $proj['description'] ?? '',
                'objectives' => $proj['objectives'] ?? ($proj['description'] ?? ''),
                'status' => $proj['status'] ?? 'ongoing',
                'target_beneficiaries' => $proj['target_beneficiaries'] ?? 0,
                'actual_beneficiaries' => $proj['actual_beneficiaries'] ?? 0,
                'progress_percent' => $proj['progress_percent'] ?? 0,
                'programs_count' => is_array($proj['programs'] ?? null) ? count($proj['programs']) : 0,
                'start_date' => $proj['start_date'] ?? null,
                'end_date' => $proj['end_date'] ?? null,
                'banner_url' => $firstPhoto,
            ]);
            $syncedCount++;
        }

        $this->flushSeoCaches();

        return response()->json([
            'success' => true,
            'message' => 'YOTA OS transparency cache & programs synced to siyota.or.id.',
            'projects_count' => $fresh['summary']['projects_count'] ?? $syncedCount,
            'synced_programs' => $syncedCount,
            'synced_at' => $fresh['synced_at'] ?? now()->toIso8601String(),
        ]);
    }

    /**
     * Direct Project/Program & Impact Sync from YOTA OS (PO / Board / SuperAdmin)
     */
    public function syncProject(Request $request): JsonResponse
    {
        $this->authorizeWebhook($request);

        $validated = $request->validate([
            'code' => ['nullable', 'string', 'max:60'],
            'slug' => ['nullable', 'string', 'max:180'],
            'name' => ['required', 'string', 'max:255'],
            'name_en' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'objectives' => ['nullable', 'string'],
            'impact_summary' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:50'],
            'target_beneficiaries' => ['nullable', 'integer', 'min:0'],
            'actual_beneficiaries' => ['nullable', 'integer', 'min:0'],
            'progress_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'programs_count' => ['nullable', 'integer', 'min:0'],
            'pillar_code' => ['nullable', 'string', 'max:10'],
            'program_area' => ['nullable', 'string', 'max:120'],
            'province' => ['nullable', 'string', 'max:120'],
            'city' => ['nullable', 'string', 'max:120'],
            'location_name' => ['nullable', 'string', 'max:255'],
            'coordinates' => ['nullable', 'string', 'max:60'],
            'start_date' => ['nullable', 'string'],
            'end_date' => ['nullable', 'string'],
            'banner_url' => ['nullable', 'string', 'max:1000'],
        ]);

        $program = $this->upsertProgramPayload($validated);
        $this->osClient->clearCache();
        $this->flushSeoCaches();

        return response()->json([
            'success' => true,
            'message' => 'Program & data dampak berhasil disinkronkan ke siyota.or.id.',
            'program_slug' => $program?->slug,
            'program_url' => $program ? url('/programs/' . $program->slug) : null,
        ]);
    }

    /**
     * Direct Article Publication from YOTA OS Project Officer -> siyota.or.id/publications/{slug}
     */
    public function publishArticle(Request $request): JsonResponse
    {
        $this->authorizeWebhook($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'title_en' => ['nullable', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:180'],
            'type' => ['nullable', 'string', 'max:50'],
            'description' => ['required', 'string', 'max:1000'],
            'content' => ['required', 'string'],
            'author' => ['nullable', 'string', 'max:120'],
            'banner_url' => ['nullable', 'string', 'max:1000'],
            'project_code' => ['nullable', 'string', 'max:60'],
            'published_at' => ['nullable', 'string'],
        ]);

        $slug = !empty($validated['slug'])
            ? Str::slug($validated['slug'])
            : Str::slug($validated['title']);

        $bannerPath = '';
        if (!empty($validated['banner_url'])) {
            $downloaded = $this->downloadAndCompressBanner(
                $validated['banner_url'],
                'omc/banners/os-' . Str::limit($slug, 80, '') . '.jpg'
            );
            if ($downloaded) {
                $bannerPath = $downloaded;
            }
        }

        $bodyHtml = str_contains($validated['content'], '<p>')
            ? $validated['content']
            : collect(preg_split('/\r\n|\r|\n/', trim($validated['content'])))
                ->filter(fn ($line) => trim($line) !== '')
                ->map(fn ($line) => '<p>' . e(trim($line)) . '</p>')
                ->implode('');

        $pub = Publication::updateOrCreate(
            ['slug' => $slug],
            [
                'type' => $validated['type'] ?: 'kegiatan_yota',
                'title' => [
                    'id' => $validated['title'],
                    'en' => $validated['title_en'] ?: $validated['title'],
                ],
                'description' => [
                    'id' => $validated['description'],
                    'en' => $validated['description'],
                ],
                'content' => [
                    'id' => $bodyHtml,
                    'en' => $bodyHtml,
                ],
                'banner' => $bannerPath,
                'author' => $validated['author'] ?: 'Project Officer · YOTA OS',
                'published_at' => !empty($validated['published_at'])
                    ? Carbon::parse($validated['published_at'])
                    : now(),
                'is_verified' => true,
            ]
        );

        $this->flushSeoCaches();

        return response()->json([
            'success' => true,
            'message' => 'Artikel berhasil dipublikasikan langsung ke siyota.or.id & Google News Sitemap.',
            'slug' => $pub->slug,
            'url' => url('/publications/' . $pub->slug),
        ]);
    }
}
