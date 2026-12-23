<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\YotaOsTransparencyClient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicOsTransparencyController extends Controller
{
    public function __construct(private readonly YotaOsTransparencyClient $osClient) {}

    public function index(Request $request): View
    {
        $snapshot = $this->osClient->getSnapshot(forceRefresh: $request->boolean('refresh'));

        return view('public.transparansi.index', [
            'osTransparency' => $snapshot,
        ]);
    }

    public function webhookSync(Request $request): JsonResponse
    {
        $secret = (string) config('yota_os.sync_secret', '');
        if ($secret !== '') {
            $provided = (string) $request->header('X-YOTA-SYNC-SECRET', '');
            abort_unless(hash_equals($secret, $provided), 401, 'Invalid sync webhook secret.');
        }

        $this->osClient->clearCache();
        $fresh = $this->osClient->getSnapshot(forceRefresh: true);

        return response()->json([
            'success' => true,
            'message' => 'YOTA OS transparency cache refreshed.',
            'projects_count' => $fresh['summary']['projects_count'] ?? 0,
            'synced_at' => $fresh['synced_at'] ?? null,
        ]);
    }
}
