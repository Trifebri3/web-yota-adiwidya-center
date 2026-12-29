<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YotaOsTransparencySyncTest extends TestCase
{
    public function test_siyota_fetches_and_renders_synced_projects_from_yota_os(): void
    {
        Cache::flush();
        config()->set('yota_os.api_base_url', 'https://os.siyota.or.id');
        config()->set('yota_os.api_key', 'sync-key-test');

        Http::fake([
            'https://os.siyota.or.id/api/v1/public/transparency' => Http::response([
                'success' => true,
                'source' => 'os.siyota.or.id',
                'data' => [
                    'summary' => [
                        'projects_count' => 1,
                        'programs_count' => 1,
                        'public_sites_count' => 1,
                        'total_beneficiaries_target' => 127,
                        'total_beneficiaries_actual' => 127,
                        'avg_progress_percent' => 100.0,
                    ],
                    'projects' => [
                        [
                            'id' => 1,
                            'code' => 'PRJ-CAP-2026',
                            'name' => 'Collaborative Action Program Purbayani 2026',
                            'status' => 'Selesai',
                            'target_beneficiaries' => 127,
                            'programs' => [
                                [
                                    'id' => 1,
                                    'code' => 'CAP-04',
                                    'name' => 'Digitalisasi UMKM, Promosi Kawasan & Pemetaan GIS',
                                    'description' => 'Pendataan 83 UMKM lokal dan pemetaan 37 titik GIS.',
                                    'status' => 'Selesai',
                                    'progress_percent' => 100,
                                    'start_date' => '05 Jul 2026',
                                    'end_date' => '05 Jul 2026',
                                    'photo_url' => null,
                                ],
                            ],
                        ],
                    ],
                    'publicSites' => [
                        [
                            'project_code' => 'PRJ-CAP-2026',
                            'name' => 'Desa Purbayani & TPS3R Bale Resik (Garut)',
                            'address' => 'Desa Purbayani, Garut, Jawa Barat',
                            'program_name' => 'Aksi Bersih Pesisir & Pengelolaan Sampah TPS3R',
                            'status' => 'completed',
                            'beneficiary_target' => 127,
                            'actual_beneficiaries' => 127,
                        ],
                    ],
                    'verifiedImpacts' => [],
                    'carbonSummary' => ['gross_generated_tonnes' => 0, 'avoided_tonnes' => 0],
                    'synced_at' => now()->toIso8601String(),
                ],
            ], 200),
        ]);

        $this->get('/transparansi-dampak')
            ->assertOk()
            ->assertSee('Digitalisasi UMKM, Promosi Kawasan &amp; Pemetaan GIS', false)
            ->assertSee('Desa Purbayani &amp; TPS3R Bale Resik (Garut)', false);
    }

    public function test_webhook_sync_validates_secret_and_refreshes_cache(): void
    {
        config()->set('yota_os.sync_secret', 'webhook-secret-999');

        Http::fake([
            '*/api/v1/public/transparency' => Http::response([
                'success' => true,
                'data' => [
                    'summary' => ['projects_count' => 2],
                    'projects' => [],
                    'publicSites' => [],
                    'verifiedImpacts' => [],
                    'carbonSummary' => ['gross_generated_tonnes' => 0, 'avoided_tonnes' => 0],
                    'synced_at' => now()->toIso8601String(),
                ],
            ], 200),
        ]);

        $this->postJson('/api/sync/yota-os')->assertStatus(401);

        $this->withHeaders(['X-YOTA-SYNC-SECRET' => 'webhook-secret-999'])
            ->postJson('/api/sync/yota-os')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('projects_count', 2);
    }
}
