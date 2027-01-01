<?php

namespace App\Http\Controllers\OMC;

use App\Http\Controllers\Controller;
use App\Models\Publication;
use App\Models\ScientificArticle;
use App\Http\Requests\OMC\StorePublicationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\App;
use League\CommonMark\CommonMarkConverter;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $baseQuery = Publication::query()
            ->where(function ($q) {
                $q->where('source_platform', '!=', 'hub')
                    ->orWhereNull('source_platform')
                    ->orWhere('status', 'approved');
            })
            ->when($request->search, function ($query, $search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title->id', 'like', "%{$search}%")
                        ->orWhere('title->en', 'like', "%{$search}%");
                });
            });

        $totalViews = (clone $baseQuery)->sum('views');
        $publications = $baseQuery
            ->latest('published_at')
            ->paginate(10);

        return view('omc.publikasi.publikasiberita.index', compact('publications', 'totalViews'));
    }

    public function create()
    {
        return view('omc.publikasi.publikasiberita.create');
    }

    public function store(StorePublicationRequest $request)
    {
        $data = $request->validated();
        $converter = new CommonMarkConverter();

        // Banner
        $bannerPath = $request->file('banner')->store('omc/banners', 'public');

        // PDF (optional)
        $pdfPath = null;
        if ($request->hasFile('pdf_file')) {
            $pdfPath = $request->file('pdf_file')->store('omc/documents', 'public');
        }

        Publication::create([
            'slug'         => Str::slug($data['title_id']) . '-' . Str::random(5),
            'type'         => $data['type'],
            'author'       => auth()->user()->name,
            'banner'       => $bannerPath,
            'pdf_file'     => $pdfPath,
            'published_at' => $data['published_at'],
            'is_verified'  => true,

            'title' => [
                'id' => $data['title_id'],
                'en' => $data['title_en']
            ],
            'description' => [
                'id' => $data['desc_id'],
                'en' => $data['desc_en']
            ],
            'content' => [
                'id' => $this->normalizeContent($request->content_id, $converter),
                'en' => $this->normalizeContent($request->content_en, $converter),
            ],
        ]);

        return redirect()->route('omc.index')
            ->with('success', 'Publikasi Resmi Berhasil Diterbitkan!');
    }

    public function edit(Publication $publication)
    {
        return view('omc.publikasi.publikasiberita.edit', compact('publication'));
    }

    public function update(Request $request, Publication $publication)
    {
        $request->validate([
            'title_id'     => 'required|string|max:255',
            'title_en'     => 'required|string|max:255',
            'published_at' => 'required|date',
        ]);

        $converter = new CommonMarkConverter();

        $updateData = [
            'title' => [
                'id' => $request->title_id,
                'en' => $request->title_en
            ],
            'description' => [
                'id' => $request->desc_id,
                'en' => $request->desc_en
            ],
            'content' => [
                'id' => $this->normalizeContent($request->content_id, $converter),
                'en' => $this->normalizeContent($request->content_en, $converter),
            ],
            'published_at' => $request->published_at,
        ];

        if ($request->hasFile('banner')) {
            if ($publication->banner) {
                Storage::disk('public')->delete($publication->banner);
            }
            $updateData['banner'] = $request->file('banner')
                ->store('omc/banners', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            if ($publication->pdf_file) {
                Storage::disk('public')->delete($publication->pdf_file);
            }
            $updateData['pdf_file'] = $request->file('pdf_file')
                ->store('omc/documents', 'public');
        }

        $publication->update($updateData);

        return redirect()->route('omc.index')
            ->with('success', 'Data OMC Berhasil Diperbarui!');
    }

    public function destroy(Publication $publication)
    {
        if ($publication->banner) {
            Storage::disk('public')->delete($publication->banner);
        }
        if ($publication->pdf_file) {
            Storage::disk('public')->delete($publication->pdf_file);
        }

        $publication->delete();

        return redirect()->route('omc.index')
            ->with('success', 'Publikasi Berhasil Dihapus.');
    }

    public function show(Publication $publication)
    {
        $publication->increment('views');

        return view('omc.publikasi.publikasiberita.show', [
            'publication' => $publication,
            'locale'      => App::getLocale(),
        ]);
    }

    /**
     * Antrean Review & Revisi Kiriman Konten dari YOTA HUB.
     */
    public function reviewHub(Request $request)
    {
        $folder = (string) $request->query('folder', 'pending_review');
        $validFolders = ['pending_review', 'needs_revision', 'approved', 'rejected', 'all'];
        if (! in_array($folder, $validFolders, true)) {
            $folder = 'pending_review';
        }

        $hasPub = \Illuminate\Support\Facades\Schema::hasColumn('publications', 'source_platform');
        $hasSci = \Illuminate\Support\Facades\Schema::hasColumn('scientific_articles', 'source_platform');

        $counts = [
            'pending_review' => 0,
            'needs_revision' => 0,
            'approved' => 0,
            'rejected' => 0,
            'all' => 0,
        ];

        foreach (['pending_review', 'needs_revision', 'approved', 'rejected'] as $st) {
            $pCnt = $hasPub ? Publication::where('source_platform', 'hub')->where('status', $st)->count() : 0;
            $sCnt = $hasSci ? ScientificArticle::where('source_platform', 'hub')->where('status', $st)->count() : 0;
            $counts[$st] = $pCnt + $sCnt;
            $counts['all'] += $counts[$st];
        }

        $pubQuery = Publication::where('source_platform', 'hub');
        if ($folder !== 'all') {
            $pubQuery->where('status', $folder);
        }
        $submissions = $pubQuery
            ->latest('updated_at')
            ->paginate(6, ['*'], 'pub_page')
            ->withQueryString();

        $scientificSubmissions = $hasSci
            ? ScientificArticle::where('source_platform', 'hub')
                ->when($folder !== 'all', fn ($q) => $q->where('status', $folder))
                ->latest('updated_at')
                ->paginate(6, ['*'], 'sci_page')
                ->withQueryString()
            : collect();

        return view('omc.publikasi.publikasiberita.review-hub', compact('submissions', 'scientificSubmissions', 'folder', 'counts'));
    }

    public function approveHub(Request $request, Publication $publication)
    {
        $notes = $request->input('reviewer_notes');
        $logs = $this->appendRevisionLog($publication->revision_logs, 'approved', $notes ?: 'Naskah disetujui dan diterbitkan.');

        $publication->update([
            'status' => 'approved',
            'is_verified' => true,
            'published_at' => now(),
            'reviewer_notes' => $notes,
            'revision_logs' => $logs,
        ]);

        $this->notifyHubStatus($publication, 'approved', $notes, $logs);

        return redirect()->route('omc.review-hub')
            ->with('success', 'Konten dari YOTA HUB disetujui dan langsung tayang di SIYOTA.OR.ID.');
    }

    public function requestRevisionHub(Request $request, Publication $publication)
    {
        $request->validate([
            'reviewer_notes' => 'required|string|max:2000',
        ]);

        $logs = $this->appendRevisionLog($publication->revision_logs, 'needs_revision', $request->reviewer_notes);

        $publication->update([
            'status' => 'needs_revision',
            'is_verified' => false,
            'reviewer_notes' => $request->reviewer_notes,
            'revision_logs' => $logs,
        ]);

        $this->notifyHubStatus($publication, 'needs_revision', $request->reviewer_notes, $logs);

        return redirect()->route('omc.review-hub')
            ->with('success', 'Catatan revisi dikirim ke penulis di YOTA HUB.');
    }

    public function rejectHub(Request $request, Publication $publication)
    {
        $notes = $request->input('reviewer_notes') ?: 'Konten belum memenuhi standar publikasi YOTA.';
        $logs = $this->appendRevisionLog($publication->revision_logs, 'rejected', $notes);

        $publication->update([
            'status' => 'rejected',
            'is_verified' => false,
            'reviewer_notes' => $notes,
            'revision_logs' => $logs,
        ]);

        $this->notifyHubStatus($publication, 'rejected', $notes, $logs);

        return redirect()->route('omc.review-hub')
            ->with('success', 'Kiriman ditandai ditolak dan status disinkronkan ke YOTA HUB.');
    }

    public function destroyHub(Publication $publication)
    {
        $publication->delete();

        return redirect()->route('omc.review-hub')
            ->with('success', 'Kiriman publikasi dari HUB berhasil dihapus dari OMC.');
    }

    private function normalizeContent(?string $raw, CommonMarkConverter $converter): string
    {
        $text = trim((string) $raw);
        if ($text === '') {
            return '';
        }

        if ($text !== strip_tags($text)) {
            return preg_replace('/<(script|iframe|object|embed)\b[^>]*>.*?<\/\1>/is', '', $text) ?? $text;
        }

        return $converter->convert($text)->getContent();
    }

    public function approveScientificHub(Request $request, ScientificArticle $article)
    {
        $notes = $request->input('reviewer_notes');
        $logs = $this->appendRevisionLog($article->revision_logs, 'approved', $notes ?: 'Kajian ilmiah disetujui dan diterbitkan.');

        $article->update([
            'status' => 'approved',
            'is_verified' => true,
            'published_at' => now(),
            'reviewer_notes' => $notes,
            'revision_logs' => $logs,
        ]);

        $this->notifyHubStatusPayload(
            $article->hub_submission_id,
            'approved',
            $notes,
            $article->slug,
            route('public.kajianilmiah.show', $article->slug),
            $logs
        );

        return redirect()->route('omc.review-hub')
            ->with('success', 'Kajian Ilmiah dari YOTA HUB disetujui dan tayang di /kajian-ilmiah.');
    }

    public function requestRevisionScientificHub(Request $request, ScientificArticle $article)
    {
        $request->validate(['reviewer_notes' => 'required|string|max:2000']);
        $logs = $this->appendRevisionLog($article->revision_logs, 'needs_revision', $request->reviewer_notes);

        $article->update([
            'status' => 'needs_revision',
            'is_verified' => false,
            'reviewer_notes' => $request->reviewer_notes,
            'revision_logs' => $logs,
        ]);

        $this->notifyHubStatusPayload($article->hub_submission_id, 'needs_revision', $request->reviewer_notes, $article->slug, null, $logs);

        return redirect()->route('omc.review-hub')
            ->with('success', 'Catatan revisi Kajian Ilmiah dikirim ke penulis di YOTA HUB.');
    }

    public function rejectScientificHub(Request $request, ScientificArticle $article)
    {
        $notes = $request->input('reviewer_notes') ?: 'Kajian ilmiah belum memenuhi standar publikasi.';
        $logs = $this->appendRevisionLog($article->revision_logs, 'rejected', $notes);

        $article->update([
            'status' => 'rejected',
            'is_verified' => false,
            'reviewer_notes' => $notes,
            'revision_logs' => $logs,
        ]);

        $this->notifyHubStatusPayload($article->hub_submission_id, 'rejected', $notes, $article->slug, null, $logs);

        return redirect()->route('omc.review-hub')
            ->with('success', 'Kiriman Kajian Ilmiah ditolak dan disinkronkan ke YOTA HUB.');
    }

    public function destroyScientificHub(ScientificArticle $article)
    {
        $article->authors()->detach();
        $article->delete();

        return redirect()->route('omc.review-hub')
            ->with('success', 'Kiriman Kajian Ilmiah dari HUB berhasil dihapus dari OMC.');
    }

    private function appendRevisionLog($existing, string $action, ?string $message = ''): array
    {
        $logs = is_array($existing) ? $existing : [];
        $logs[] = [
            'sender' => (auth()->user()?->name ?? 'Admin OMC') . ' (OMC)',
            'role' => 'reviewer',
            'action' => $action,
            'message' => (string) ($message ?? ''),
            'at' => now()->format('d M Y H:i'),
        ];

        return $logs;
    }

    private function notifyHubStatus(Publication $publication, string $status, ?string $notes = null, array $logs = []): void
    {
        $this->notifyHubStatusPayload(
            $publication->hub_submission_id,
            $status,
            $notes,
            $publication->slug,
            $status === 'approved' ? route('public.publications.show', $publication->slug) : null,
            $logs
        );
    }

    private function notifyHubStatusPayload(?int $hubSubmissionId, string $status, ?string $notes, ?string $slug, ?string $publicUrl, array $logs = []): void
    {
        if (! $hubSubmissionId) {
            return;
        }

        $hubUrl = rtrim((string) env('YOTA_HUB_URL', 'https://hub.siyota.or.id'), '/');
        $syncKey = (string) env('ECOSYSTEM_SYNC_KEY', 'siyota-ecosystem-sync');

        try {
            Http::timeout(8)
                ->withHeaders(['X-Ecosystem-Key' => $syncKey])
                ->post("{$hubUrl}/api/ecosystem/publication-status", [
                    'hub_submission_id' => $hubSubmissionId,
                    'status' => $status,
                    'reviewer_notes' => $notes,
                    'revision_logs' => $logs,
                    'reviewed_by' => auth()->user()?->name ?? 'Admin OMC',
                    'public_slug' => $slug,
                    'public_url' => $publicUrl,
                ]);
        } catch (\Throwable) {
        }
    }
}
