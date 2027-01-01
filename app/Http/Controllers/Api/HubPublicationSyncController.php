<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\ScientificArticle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class HubPublicationSyncController extends Controller
{
    public function receiveSubmission(Request $request): JsonResponse
    {
        $expectedKey = (string) env('ECOSYSTEM_SYNC_KEY', 'siyota-ecosystem-sync');
        $providedKey = (string) $request->header('X-Ecosystem-Key', '');
        abort_unless($expectedKey !== '' && hash_equals($expectedKey, $providedKey), 401, 'Unauthorized ecosystem key.');

        $validated = $request->validate([
            'hub_submission_id' => 'required|integer',
            'kind' => 'required|in:berita,opini,artikel_umum,kajian_ilmiah',
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'scientific_sections' => 'nullable|array',
            'author_name' => 'required|string|max:160',
            'co_authors' => 'nullable|array',
            'source_ref' => 'nullable|string|max:255',
            'banner_url' => 'nullable|string|max:500',
            'is_official' => 'nullable|boolean',
        ]);

        if ($validated['kind'] === 'kajian_ilmiah') {
            $sec = $validated['scientific_sections'] ?? [];
            $format = function (?string $txt): string {
                $t = trim((string) $txt);
                if ($t === '') return '';
                return $t !== strip_tags($t) ? $t : '<p>' . nl2br(e($t)) . '</p>';
            };

            $existingSci = ScientificArticle::where('source_platform', 'hub')
                ->where('hub_submission_id', $validated['hub_submission_id'])
                ->first();

            $sciPayload = [
                'cover_image' => $validated['banner_url'] ?: 'image/og-share.jpg',
                'is_verified' => false,
                'source_platform' => 'hub',
                'hub_submission_id' => $validated['hub_submission_id'],
                'status' => 'pending_review',
                'reviewer_notes' => null,
                'hub_author_name' => $validated['author_name'],
                'co_authors' => $validated['co_authors'] ?? [],
                'published_at' => now(),
                'title' => ['id' => $validated['title'], 'en' => $validated['title']],
                'abstract' => ['id' => $format($sec['abstract'] ?? $validated['content']), 'en' => $format($sec['abstract'] ?? $validated['content'])],
                'introduction' => ['id' => $format($sec['introduction'] ?? ''), 'en' => $format($sec['introduction'] ?? '')],
                'methodology' => ['id' => $format($sec['methodology'] ?? ''), 'en' => $format($sec['methodology'] ?? '')],
                'results' => ['id' => $format($sec['results'] ?? ''), 'en' => $format($sec['results'] ?? '')],
                'discussion' => ['id' => $format($sec['discussion'] ?? ''), 'en' => $format($sec['discussion'] ?? '')],
                'conclusion' => ['id' => $format($sec['conclusion'] ?? ''), 'en' => $format($sec['conclusion'] ?? '')],
                'references' => ['id' => $format($sec['references'] ?? ''), 'en' => $format($sec['references'] ?? '')],
            ];

            if ($existingSci) {
                $existingSci->update($sciPayload);
                $sci = $existingSci;
            } else {
                $sciPayload['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
                $sci = ScientificArticle::create($sciPayload);
            }

            return response()->json([
                'status' => 'queued_for_review',
                'scientific_article_id' => $sci->id,
                'slug' => $sci->slug,
            ]);
        }

        $typeMap = [
            'berita' => 'kegiatan_yota',
            'opini' => 'opini',
            'artikel_umum' => 'artikel_umum',
        ];

        $isOfficial = $validated['kind'] === 'berita'
            ? (bool) ($validated['is_official'] ?? false)
            : false;

        $existing = Publication::where('source_platform', 'hub')
            ->where('hub_submission_id', $validated['hub_submission_id'])
            ->first();

        $summary = $validated['summary'] ?: Str::limit(strip_tags($validated['content']), 180);

        $payload = [
            'type' => $typeMap[$validated['kind']] ?? 'opini',
            'author' => $validated['author_name'],
            'banner' => $validated['banner_url'] ?: 'image/og-share.jpg',
            'is_verified' => false,
            'is_official' => $isOfficial,
            'source_platform' => 'hub',
            'hub_submission_id' => $validated['hub_submission_id'],
            'status' => 'pending_review',
            'reviewer_notes' => null,
            'co_authors' => $validated['co_authors'] ?? [],
            'hub_source_ref' => $validated['source_ref'] ?? null,
            'published_at' => now(),
            'title' => [
                'id' => $validated['title'],
                'en' => $validated['title'],
            ],
            'description' => [
                'id' => $summary,
                'en' => $summary,
            ],
            'content' => [
                'id' => $validated['content'],
                'en' => $validated['content'],
            ],
        ];

        if ($existing) {
            $existing->update($payload);
            $pub = $existing;
        } else {
            $payload['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
            $pub = Publication::create($payload);
        }

        return response()->json([
            'status' => 'queued_for_review',
            'publication_id' => $pub->id,
            'slug' => $pub->slug,
        ]);
    }
}
