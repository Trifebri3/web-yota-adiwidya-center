<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ScientificArticle;
use App\Models\ScientificDownloadLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PubKajianIlmiahController extends Controller
{
    /**
     * Menampilkan daftar kajian ilmiah untuk publik.
     */
    public function index(Request $request)
    {
        $query = ScientificArticle::with('authors')->where('is_verified', true);

        // 1. Fitur Search (Multibahasa JSON)
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('title->id', 'like', "%{$search}%")
                  ->orWhere('title->en', 'like', "%{$search}%")
                  ->orWhere('abstract->id', 'like', "%{$search}%");
            });
        }

        // 2. Filter Berdasarkan Penulis
        if ($request->filled('author')) {
            $query->whereHas('authors', function($q) use ($request) {
                $q->where('users.id', $request->get('author'));
            });
        }

        // 3. Sistem Sorting
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'oldest':
                $query->orderBy('published_at', 'asc');
                break;
            case 'alphabetical':
                $query->orderBy('title->id', 'asc');
                break;
            default:
                $query->orderBy('published_at', 'desc');
                break;
        }

        $articles = $query->paginate(12)->withQueryString();

        // Pastikan folder view sesuai: public/kajianilmiah/index.blade.php
        return view('public.kajianilmiah.index', compact('articles'));
    }

    /**
     * Menampilkan detail kajian ilmiah.
     */
    public function show($slug)
    {
        $article = ScientificArticle::with('authors')
            ->where('slug', $slug)
            ->where('is_verified', true)
            ->firstOrFail();

        return view('public.kajianilmiah.show', compact('article'));
    }

    /**
     * Mencatat email pengunduh dan menghasilkan PDF standar ilmiah IEEE (2 kolom).
     */
    public function downloadIeee(Request $request, $slug)
    {
        $article = ScientificArticle::with('authors')
            ->where('slug', $slug)
            ->where('is_verified', true)
            ->firstOrFail();

        $validated = $request->validate([
            'email' => 'required|email|max:190',
            'name' => 'nullable|string|max:120',
            'institution' => 'nullable|string|max:160',
            'lang' => 'nullable|in:id,en',
        ]);

        try {
            ScientificDownloadLog::create([
                'scientific_article_id' => $article->id,
                'email' => $validated['email'],
                'name' => $validated['name'] ?? null,
                'institution' => $validated['institution'] ?? null,
                'lang' => $validated['lang'] ?? 'id',
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 500),
            ]);
        } catch (\Throwable) {
            // Tetap izinkan unduh jika tabel log belum dimigrasi
        }

        $lang = $validated['lang'] ?? 'id';
        $manuscriptCode = 'SYT-SCI-' . strtoupper(substr(md5((string) $article->id), 0, 6));

        $pdf = Pdf::loadView('public.kajianilmiah.ieee-pdf', [
            'article' => $article,
            'lang' => $lang,
            'manuscriptCode' => $manuscriptCode,
            'downloaderEmail' => $validated['email'],
            'downloaderName' => $validated['name'] ?? null,
            'downloadedAt' => now()->format('d M Y H:i') . ' WIB',
        ])->setPaper('a4', 'portrait');

        return $pdf->download("IEEE-{$manuscriptCode}-{$article->slug}.pdf");
    }
}
