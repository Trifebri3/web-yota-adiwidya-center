<?php

namespace App\Http\Controllers;

use App\Models\VisitorPageView;
use App\Models\VisitorProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VisitorTelemetryController extends Controller
{
    public function saveConsent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|in:accepted_all,essential_only,custom',
            'preferences' => 'nullable|array',
            'preferences.essential' => 'nullable|boolean',
            'preferences.analytics' => 'nullable|boolean',
            'preferences.personalization' => 'nullable|boolean',
        ]);

        $status = $validated['status'];
        $prefs = [
            'essential' => true,
            'analytics' => $status === 'accepted_all'
                ? true
                : ($status === 'essential_only' ? false : (bool) ($validated['preferences']['analytics'] ?? false)),
            'personalization' => $status === 'accepted_all'
                ? true
                : ($status === 'essential_only' ? false : (bool) ($validated['preferences']['personalization'] ?? false)),
        ];

        $visitorUuid = $this->resolveVisitorUuid($request);
        $now = now();

        if (Schema::hasTable('visitor_profiles')) {
            $ua = (string) $request->userAgent();
            $parsed = $this->parseUserAgent($ua);
            $ip = $this->resolveClientIp($request);
            $country = $this->resolveCountry($request);

            $profile = VisitorProfile::firstOrNew(['visitor_uuid' => $visitorUuid]);
            $profile->consent_status = $status;
            $profile->consent_preferences = $prefs;
            $profile->consented_at = $now;
            $profile->user_id = $request->user()?->id ?? $profile->user_id;
            $profile->ip_address = $ip;
            $profile->country = $country ?? $profile->country;
            $profile->device_type = $parsed['device_type'];
            $profile->browser = $parsed['browser'];
            $profile->os = $parsed['os'];
            $profile->user_agent = Str::limit($ua, 1000, '');
            $profile->first_seen_at = $profile->first_seen_at ?? $now;
            $profile->last_seen_at = $now;
            $profile->save();
        }

        $isSecure = $request->isSecure();
        $consentCookiePayload = json_encode([
            'status' => $status,
            'essential' => true,
            'analytics' => $prefs['analytics'],
            'personalization' => $prefs['personalization'],
            'updated_at' => $now->toIso8601String(),
        ]);

        return response()
            ->json([
                'ok' => true,
                'visitor_uuid' => $visitorUuid,
                'status' => $status,
                'preferences' => $prefs,
            ])
            ->withCookie(Cookie::make('yota_vid', $visitorUuid, 60 * 24 * 365, '/', null, $isSecure, true, false, 'Lax'))
            ->withCookie(Cookie::make('yota_consent', $consentCookiePayload, 60 * 24 * 180, '/', null, $isSecure, false, false, 'Lax'));
    }

    public function collect(Request $request): JsonResponse
    {
        if (!Schema::hasTable('visitor_profiles') || !Schema::hasTable('visitor_page_views')) {
            return response()->json(['ok' => false, 'reason' => 'tables_not_ready'], 200);
        }

        $consent = $this->readConsentCookie($request);
        if (!$consent || empty($consent['analytics'])) {
            return response()->json(['ok' => true, 'skipped' => 'analytics_not_consented']);
        }

        $data = $request->validate([
            'url' => 'required|string|max:2000',
            'path' => 'nullable|string|max:500',
            'page_title' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:2000',
            'utm_source' => 'nullable|string|max:120',
            'utm_medium' => 'nullable|string|max:120',
            'utm_campaign' => 'nullable|string|max:120',
            'utm_term' => 'nullable|string|max:120',
            'utm_content' => 'nullable|string|max:120',
            'language' => 'nullable|string|max:32',
            'timezone' => 'nullable|string|max:64',
            'screen_resolution' => 'nullable|string|max:32',
            'viewport' => 'nullable|string|max:32',
            'network_type' => 'nullable|string|max:32',
            'duration_seconds' => 'nullable|integer|min:0|max:86400',
            'page_view_id' => 'nullable|integer',
            'metadata' => 'nullable|array',
        ]);

        // Update durasi kunjungan saja jika page_view_id dikirim saat leaving page (sendBeacon)
        if (!empty($data['page_view_id']) && isset($data['duration_seconds'])) {
            VisitorPageView::where('id', $data['page_view_id'])
                ->update(['duration_seconds' => (int) $data['duration_seconds']]);

            return response()->json(['ok' => true, 'updated' => true]);
        }

        $visitorUuid = $this->resolveVisitorUuid($request);
        $ua = (string) $request->userAgent();
        $parsed = $this->parseUserAgent($ua);
        $ip = $this->resolveClientIp($request);
        $country = $this->resolveCountry($request);
        $region = $request->header('CF-Region') ?: null;
        $city = $request->header('CF-IPCity') ?: null;
        $now = now();

        $profile = VisitorProfile::firstOrNew(['visitor_uuid' => $visitorUuid]);
        $isNew = !$profile->exists;

        $profile->user_id = $request->user()?->id ?? $profile->user_id;
        $profile->consent_status = $consent['status'] ?? 'accepted_all';
        $profile->consent_preferences = [
            'essential' => true,
            'analytics' => (bool) ($consent['analytics'] ?? true),
            'personalization' => (bool) ($consent['personalization'] ?? false),
        ];
        $profile->ip_address = $ip;
        $profile->country = $country ?? $profile->country;
        $profile->region = $region ?? $profile->region;
        $profile->city = $city ?? $profile->city;
        $profile->timezone = $data['timezone'] ?? $profile->timezone;
        $profile->device_type = $parsed['device_type'];
        $profile->browser = $parsed['browser'];
        $profile->os = $parsed['os'];
        $profile->language = $data['language'] ?? $request->getPreferredLanguage() ?? $profile->language;
        $profile->screen_resolution = $data['screen_resolution'] ?? $profile->screen_resolution;
        $profile->viewport = $data['viewport'] ?? $profile->viewport;
        $profile->network_type = $data['network_type'] ?? $profile->network_type;
        $profile->user_agent = Str::limit($ua, 1000, '');
        $profile->first_seen_at = $profile->first_seen_at ?? $now;
        $profile->last_seen_at = $now;

        if ($isNew) {
            $profile->first_referrer = $data['referrer'] ?? null;
            $profile->first_utm_source = $data['utm_source'] ?? null;
            $profile->first_utm_medium = $data['utm_medium'] ?? null;
            $profile->first_utm_campaign = $data['utm_campaign'] ?? null;
            $profile->visit_count = 1;
        } else {
            $profile->visit_count = ($profile->visit_count ?? 0) + 1;
        }

        $profile->save();

        $path = $data['path'] ?? parse_url($data['url'], PHP_URL_PATH) ?: '/';

        $pageView = VisitorPageView::create([
            'visitor_profile_id' => $profile->id,
            'session_id' => $request->session()->getId(),
            'url' => Str::limit($data['url'], 1900, ''),
            'path' => Str::limit($path, 500, ''),
            'page_title' => isset($data['page_title']) ? Str::limit($data['page_title'], 255, '') : null,
            'referrer' => isset($data['referrer']) ? Str::limit($data['referrer'], 1900, '') : null,
            'utm_source' => $data['utm_source'] ?? null,
            'utm_medium' => $data['utm_medium'] ?? null,
            'utm_campaign' => $data['utm_campaign'] ?? null,
            'utm_term' => $data['utm_term'] ?? null,
            'utm_content' => $data['utm_content'] ?? null,
            'ip_address' => $ip,
            'country' => $country,
            'device_type' => $parsed['device_type'],
            'browser' => $parsed['browser'],
            'os' => $parsed['os'],
            'language' => $profile->language,
            'timezone' => $profile->timezone,
            'screen_resolution' => $profile->screen_resolution,
            'viewport' => $profile->viewport,
            'duration_seconds' => (int) ($data['duration_seconds'] ?? 0),
            'metadata' => $data['metadata'] ?? null,
            'visited_at' => $now,
        ]);

        return response()->json([
            'ok' => true,
            'page_view_id' => $pageView->id,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $totalVisitors = VisitorProfile::count();
        $totalPageViews = VisitorPageView::count();
        $acceptedAnalytics = VisitorProfile::whereIn('consent_status', ['accepted_all', 'custom'])
            ->whereJsonContains('consent_preferences->analytics', true)
            ->count();
        $todayViews = VisitorPageView::whereDate('visited_at', today())->count();

        $topPages = VisitorPageView::select('path', DB::raw('COUNT(*) as views'), DB::raw('ROUND(AVG(duration_seconds)) as avg_duration'))
            ->groupBy('path')
            ->orderByDesc('views')
            ->limit(10)
            ->get();

        $topCountries = VisitorProfile::select(DB::raw("COALESCE(country, 'Unknown') as country"), DB::raw('COUNT(*) as total'))
            ->groupBy('country')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $deviceBreakdown = VisitorProfile::select(DB::raw("COALESCE(device_type, 'unknown') as device_type"), DB::raw('COUNT(*) as total'))
            ->groupBy('device_type')
            ->orderByDesc('total')
            ->get();

        $recentViews = VisitorPageView::with('profile')
            ->latest('visited_at')
            ->paginate(25);

        return view('admin.visitor-analytics.index', compact(
            'totalVisitors',
            'totalPageViews',
            'acceptedAnalytics',
            'todayViews',
            'topPages',
            'topCountries',
            'deviceBreakdown',
            'recentViews'
        ));
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'siyota-visitor-metadata-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'Visited At', 'Visitor UUID', 'Consent', 'IP Address', 'Country', 'Timezone',
                'Device', 'Browser', 'OS', 'Language', 'Screen', 'Viewport',
                'Path', 'Page Title', 'Referrer', 'UTM Source', 'UTM Medium', 'UTM Campaign', 'Duration (s)'
            ]);

            VisitorPageView::with('profile')->latest('visited_at')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        optional($row->visited_at)->toDateTimeString(),
                        $row->profile->visitor_uuid ?? '-',
                        $row->profile->consent_status ?? '-',
                        $row->ip_address,
                        $row->country,
                        $row->timezone,
                        $row->device_type,
                        $row->browser,
                        $row->os,
                        $row->language,
                        $row->screen_resolution,
                        $row->viewport,
                        $row->path,
                        $row->page_title,
                        $row->referrer,
                        $row->utm_source,
                        $row->utm_medium,
                        $row->utm_campaign,
                        $row->duration_seconds,
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function resolveVisitorUuid(Request $request): string
    {
        $existing = (string) $request->cookie('yota_vid', '');
        if ($existing !== '' && preg_match('/^[a-f0-9\-]{32,64}$/i', $existing)) {
            return $existing;
        }
        return (string) Str::uuid();
    }

    private function readConsentCookie(Request $request): ?array
    {
        $raw = $request->cookie('yota_consent');
        if (!$raw) {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }

    private function resolveClientIp(Request $request): ?string
    {
        $cfIp = $request->header('CF-Connecting-IP');
        if ($cfIp) {
            return trim($cfIp);
        }
        $xff = $request->header('X-Forwarded-For');
        if ($xff) {
            return trim(explode(',', $xff)[0]);
        }
        return $request->ip();
    }

    private function resolveCountry(Request $request): ?string
    {
        $cfCountry = $request->header('CF-IPCountry');
        if ($cfCountry && strtoupper($cfCountry) !== 'XX') {
            return strtoupper(trim($cfCountry));
        }
        return null;
    }

    private function parseUserAgent(string $ua): array
    {
        $lower = strtolower($ua);

        $deviceType = 'desktop';
        if (preg_match('/bot|crawl|spider|slurp|mediapartners/i', $lower)) {
            $deviceType = 'bot';
        } elseif (preg_match('/ipad|tablet|playbook|silk/i', $lower)) {
            $deviceType = 'tablet';
        } elseif (preg_match('/mobile|android|iphone|ipod|blackberry|iemobile|opera mini/i', $lower)) {
            $deviceType = 'mobile';
        }

        $browser = 'Other';
        if (str_contains($lower, 'edg/')) {
            $browser = 'Edge';
        } elseif (str_contains($lower, 'opr/') || str_contains($lower, 'opera')) {
            $browser = 'Opera';
        } elseif (str_contains($lower, 'chrome') && !str_contains($lower, 'edg')) {
            $browser = 'Chrome';
        } elseif (str_contains($lower, 'safari') && !str_contains($lower, 'chrome')) {
            $browser = 'Safari';
        } elseif (str_contains($lower, 'firefox')) {
            $browser = 'Firefox';
        }

        $os = 'Other';
        if (str_contains($lower, 'windows')) {
            $os = 'Windows';
        } elseif (str_contains($lower, 'android')) {
            $os = 'Android';
        } elseif (str_contains($lower, 'iphone') || str_contains($lower, 'ipad') || str_contains($lower, 'ios')) {
            $os = 'iOS';
        } elseif (str_contains($lower, 'mac os') || str_contains($lower, 'macintosh')) {
            $os = 'macOS';
        } elseif (str_contains($lower, 'linux')) {
            $os = 'Linux';
        }

        return [
            'device_type' => $deviceType,
            'browser' => $browser,
            'os' => $os,
        ];
    }
}
