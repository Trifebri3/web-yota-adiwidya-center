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
            'author_note' => 'nullable|string|max:1000',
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

            $sciLogs = is_array($existingSci?->revision_logs) ? $existingSci->revision_logs : [];
            $sciLogs[] = [
                'sender' => $validated['author_name'],
                'role' => 'author',
                'action' => $existingSci ? 'resubmit' : 'submit',
                'message' => $validated['author_note'] ?: ($existingSci ? 'Mengirim ulang hasil revisi naskah.' : 'Mengajukan naskah baru untuk review OMC.'),
                'at' => now()->format('d M Y H:i'),
            ];

            $sciPayload = [
                'cover_image' => $validated['banner_url'] ?: 'image/og-share.jpg',
                'is_verified' => false,
                'source_platform' => 'hub',
                'hub_submission_id' => $validated['hub_submission_id'],
                'status' => 'pending_review',
                'reviewer_notes' => null,
                'revision_logs' => $sciLogs,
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

        $pubLogs = is_array($existing?->revision_logs) ? $existing->revision_logs : [];
        $pubLogs[] = [
            'sender' => $validated['author_name'],
            'role' => 'author',
            'action' => $existing ? 'resubmit' : 'submit',
            'message' => $validated['author_note'] ?: ($existing ? 'Mengirim ulang hasil revisi naskah.' : 'Mengajukan naskah baru untuk review OMC.'),
            'at' => now()->format('d M Y H:i'),
        ];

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
            'revision_logs' => $pubLogs,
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

    public function deleteSubmission(Request $request, int $hubSubmissionId): JsonResponse
    {
        $expectedKey = (string) env('ECOSYSTEM_SYNC_KEY', 'siyota-ecosystem-sync');
        $providedKey = (string) $request->header('X-Ecosystem-Key', '');
        abort_unless($expectedKey !== '' && hash_equals($expectedKey, $providedKey), 401, 'Unauthorized ecosystem key.');

        $deletedPub = Publication::where('source_platform', 'hub')
            ->where('hub_submission_id', $hubSubmissionId)
            ->delete();

        $deletedSci = ScientificArticle::where('source_platform', 'hub')
            ->where('hub_submission_id', $hubSubmissionId)
            ->delete();

        $title = trim((string) $request->input('title', ''));
        if ($deletedPub === 0 && $deletedSci === 0 && $title !== '') {
            Publication::where('source_platform', 'hub')
                ->where('title->id', $title)
                ->delete();

            ScientificArticle::where('source_platform', 'hub')
                ->where('title->id', $title)
                ->delete();
        }

        return response()->json(['status' => 'deleted']);
    }

    public function checkStatuses(Request $request): JsonResponse
    {
        $expectedKey = (string) env('ECOSYSTEM_SYNC_KEY', 'siyota-ecosystem-sync');
        $providedKey = (string) $request->header('X-Ecosystem-Key', '');
        abort_unless($expectedKey !== '' && hash_equals($expectedKey, $providedKey), 401, 'Unauthorized ecosystem key.');

        $ids = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($v) => (int) trim($v))
            ->filter(fn ($v) => $v > 0)
            ->values()
            ->all();

        if (empty($ids)) {
            return response()->json(['data' => []]);
        }

        $items = [];

        foreach (Publication::where('source_platform', 'hub')->whereIn('hub_submission_id', $ids)->get() as $pub) {
            $items[(string) $pub->hub_submission_id] = [
                'status' => $pub->status,
                'reviewer_notes' => $pub->reviewer_notes,
                'revision_logs' => $pub->revision_logs ?? [],
                'public_slug' => $pub->slug,
                'public_url' => $pub->status === 'approved' ? route('public.publications.show', $pub->slug) : null,
            ];
        }

        foreach (ScientificArticle::where('source_platform', 'hub')->whereIn('hub_submission_id', $ids)->get() as $sci) {
            $items[(string) $sci->hub_submission_id] = [
                'status' => $sci->status,
                'reviewer_notes' => $sci->reviewer_notes,
                'revision_logs' => $sci->revision_logs ?? [],
                'public_slug' => $sci->slug,
                'public_url' => $sci->status === 'approved' ? route('public.kajianilmiah.show', $sci->slug) : null,
            ];
        }

        return response()->json(['data' => $items]);
    }

    public function receiveAuthorComment(Request $request, int $hubSubmissionId): JsonResponse
    {
        $expectedKey = (string) env('ECOSYSTEM_SYNC_KEY', 'siyota-ecosystem-sync');
        $providedKey = (string) $request->header('X-Ecosystem-Key', '');
        abort_unless($expectedKey !== '' && hash_equals($expectedKey, $providedKey), 401, 'Unauthorized ecosystem key.');

        $entry = $request->validate([
            'sender' => 'required|string|max:160',
            'role' => 'required|string|max:24',
            'action' => 'required|string|max:32',
            'message' => 'required|string|max:1500',
            'at' => 'required|string|max:40',
        ]);

        foreach (Publication::where('source_platform', 'hub')->where('hub_submission_id', $hubSubmissionId)->get() as $pub) {
            $logs = is_array($pub->revision_logs) ? $pub->revision_logs : [];
            $logs[] = $entry;
            $pub->update(['revision_logs' => $logs]);
        }

        foreach (ScientificArticle::where('source_platform', 'hub')->where('hub_submission_id', $hubSubmissionId)->get() as $sci) {
            $logs = is_array($sci->revision_logs) ? $sci->revision_logs : [];
            $logs[] = $entry;
            $sci->update(['revision_logs' => $logs]);
        }

        return response()->json(['status' => 'appended']);
    }
}
