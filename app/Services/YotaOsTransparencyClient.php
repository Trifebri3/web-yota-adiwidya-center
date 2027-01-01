<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Throwable;

class YotaOsTransparencyClient
{
    public const CACHE_KEY = 'siyota.yota_os.public_transparency';

    /**
     * Fetch live whitelisted projects, programs, progress, GIS sites, carbon & verified impacts
     * from os.siyota.or.id with resilient caching and safe fallback.
     *
     * @return array<string, mixed>
     */
    public function getSnapshot(bool $forceRefresh = false): array
    {
        if ($forceRefresh) {
            Cache::forget(self::CACHE_KEY);
        }

        $ttl = (int) config('yota_os.cache_ttl', 300);

        $snapshot = Cache::remember(self::CACHE_KEY, $ttl, function () {
            try {
                $request = Http::acceptJson()->timeout(5);
                $apiKey = (string) config('yota_os.api_key', '');
                if ($apiKey !== '') {
                    $request = $request->withHeaders(['X-YOTA-SYNC-KEY' => $apiKey]);
                }

                $response = $request->get(config('yota_os.api_base_url').'/api/v1/public/transparency');

                if ($response->successful() && is_array($response->json('data'))) {
                    return $response->json('data') + ['connected' => true];
                }
            } catch (Throwable) {
                // Graceful fallback so siyota.or.id public website never breaks
            }

            return $this->emptyFallback();
        });

        return $this->redactMonetaryRecursive($snapshot);
    }

    /**
     * Sensor seluruh angka uang (Rp, IDR, USD, $) agar tidak tampil di halaman publik.
     *
     * @param  mixed  $value
     * @return mixed
     */
    private function redactMonetaryRecursive(mixed $value): mixed
    {
        if (is_array($value)) {
            foreach ($value as $k => $v) {
                $value[$k] = $this->redactMonetaryRecursive($v);
            }

            return $value;
        }

        if (is_string($value) && $value !== '') {
            return preg_replace(
                '/(?:[≤≥<>~≈]*\s*(?:Rp\.?|IDR|USD|\$)\s*[0-9][0-9.,]*(?:\s*(?:juta|miliar|milyar|ribu|rb|jt|k|m|b))?)/iu',
                '[nominal disensor]',
                $value
            ) ?? $value;
        }

        return $value;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, mixed>
     */
    private function emptyFallback(): array
    {
        return [
            'connected' => false,
            'summary' => [
                'projects_count' => 0,
                'programs_count' => 0,
                'public_sites_count' => 0,
                'total_beneficiaries_target' => 0,
                'total_beneficiaries_actual' => 0,
                'avg_progress_percent' => 0.0,
            ],
            'projects' => [],
            'publicSites' => [],
            'verifiedImpacts' => [],
            'carbonSummary' => [
                'gross_generated_tonnes' => 0.0,
                'avoided_tonnes' => 0.0,
            ],
            'synced_at' => null,
        ];
    }
}
