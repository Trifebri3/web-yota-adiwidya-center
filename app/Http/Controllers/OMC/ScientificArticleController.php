<?php

namespace App\Http\Controllers\OMC;

use App\Http\Controllers\Controller;
use App\Models\ScientificArticle;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use League\CommonMark\CommonMarkConverter;

class ScientificArticleController extends Controller
{
    public function index()
    {
        // Load relasi 'authors' (Many-to-Many) untuk menghindari N+1
        $query = ScientificArticle::with('authors');
        if (\Illuminate\Support\Facades\Schema::hasColumn('scientific_articles', 'source_platform')) {
            $query->where(function ($q) {
                $q->where('source_platform', '!=', 'hub')
                    ->orWhereNull('source_platform')
                    ->orWhere('status', 'approved');
            });
        }
        $articles = $query->latest()->paginate(10);
        return view('omc.publikasi.ilmiah.index', compact('articles'));
    }

    public function create()
    {
        $users = User::all();
        return view('omc.publikasi.ilmiah.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title_id' => 'required',
            'abstract_id' => 'required',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'pdf_file' => 'nullable|mimes:pdf|max:10240',
        ]);

        $converter = new CommonMarkConverter();

        $bannerPath = $request->file('banner') ? $request->file('banner')->store('omc/scientific/banners', 'public') : null;
        $pdfPath = $request->file('pdf_file') ? $request->file('pdf_file')->store('omc/scientific/docs', 'public') : null;

        // 1. Simpan Data Artikel
        $article = ScientificArticle::create([
            'slug' => Str::slug($request->title_id) . '-' . Str::random(5),
            'published_at' => $request->published_at ?? now(),
            'cover_image' => $bannerPath,
            'pdf_version' => $pdfPath,
            'is_verified' => true,
            'title' => ['id' => $request->title_id, 'en' => $request->title_en ?? $request->title_id],
            'abstract' => [
                'id' => $this->normalizeContent($request->abstract_id, $converter),
                'en' => $this->normalizeContent($request->abstract_en, $converter),
            ],
            'introduction' => [
                'id' => $this->normalizeContent($request->intro_id, $converter),
                'en' => $this->normalizeContent($request->intro_en, $converter),
            ],
            'methodology' => [
                'id' => $this->normalizeContent($request->method_id, $converter),
                'en' => $this->normalizeContent($request->method_en, $converter),
            ],
            'results' => [
                'id' => $this->normalizeContent($request->result_id, $converter),
                'en' => $this->normalizeContent($request->result_en, $converter),
            ],
            'discussion' => [
                'id' => $this->normalizeContent($request->discussion_id, $converter),
                'en' => $this->normalizeContent($request->discussion_en, $converter),
            ],
            'conclusion' => [
                'id' => $this->normalizeContent($request->conclusion_id, $converter),
                'en' => $this->normalizeContent($request->conclusion_en, $converter),
            ],
            'references' => [
                'id' => $this->normalizeContent($request->ref_id, $converter),
                'en' => $this->normalizeContent($request->ref_en, $converter),
            ],
        ]);

        // 2. Simpan Relasi Penulis (Pivot) agar terhitung di statistik user
        $authorIds = $request->input('user_ids', []);
        if (!empty($authorIds) && !in_array('default', $authorIds)) {
            $article->authors()->attach($authorIds);
        }

        return redirect()->route('omc.scientific.index')->with('success', 'Artikel Ilmiah Berhasil Terbit!');
    }

    public function edit(ScientificArticle $article)
    {
        $users = User::all();
        // Load authors agar checkbox/select di view terisi otomatis
        $article->load('authors');
        return view('omc.publikasi.ilmiah.edit', compact('article', 'users'));
    }

    public function update(Request $request, ScientificArticle $article)
    {
        $converter = new CommonMarkConverter();

        $updateData = [
            'title' => ['id' => $request->title_id, 'en' => $request->title_en ?? $request->title_id],
            'abstract' => [
                'id' => $this->normalizeContent($request->abstract_id, $converter),
                'en' => $this->normalizeContent($request->abstract_en, $converter),
            ],
            'introduction' => [
                'id' => $this->normalizeContent($request->intro_id, $converter),
                'en' => $this->normalizeContent($request->intro_en, $converter),
            ],
            'methodology' => [
                'id' => $this->normalizeContent($request->method_id, $converter),
                'en' => $this->normalizeContent($request->method_en, $converter),
            ],
            'results' => [
                'id' => $this->normalizeContent($request->result_id, $converter),
                'en' => $this->normalizeContent($request->result_en, $converter),
            ],
            'discussion' => [
                'id' => $this->normalizeContent($request->discussion_id, $converter),
                'en' => $this->normalizeContent($request->discussion_en, $converter),
            ],
            'conclusion' => [
                'id' => $this->normalizeContent($request->conclusion_id, $converter),
                'en' => $this->normalizeContent($request->conclusion_en, $converter),
            ],
            'references' => [
                'id' => $this->normalizeContent($request->ref_id, $converter),
                'en' => $this->normalizeContent($request->ref_en, $converter),
            ],
        ];

        // Handle Banner Update
        if ($request->hasFile('banner')) {
            if ($article->cover_image) Storage::disk('public')->delete($article->cover_image);
            $updateData['cover_image'] = $request->file('banner')->store('omc/scientific/banners', 'public');
        }

        // Handle PDF Update
        if ($request->hasFile('pdf_file')) {
            if ($article->pdf_version) Storage::disk('public')->delete($article->pdf_version);
            $updateData['pdf_version'] = $request->file('pdf_file')->store('omc/scientific/docs', 'public');
        }

        $article->update($updateData);

        // 3. Update/Sync Relasi Penulis (Hapus yang lama, ganti yang baru dipilih)
        $authorIds = $request->input('user_ids', []);
        if (in_array('default', $authorIds) || empty($authorIds)) {
            $article->authors()->detach(); // Jadi default (PIK)
        } else {
            $article->authors()->sync($authorIds);
        }

        return redirect()->route('omc.scientific.index')->with('success', 'Artikel Ilmiah Diperbarui!');
    }

    public function destroy(ScientificArticle $article)
    {
        if ($article->cover_image) Storage::disk('public')->delete($article->cover_image);
        if ($article->pdf_version) Storage::disk('public')->delete($article->pdf_version);

        // Hapus relasi di pivot sebelum artikel dihapus
        $article->authors()->detach();
        $article->delete();

        return redirect()->route('omc.scientific.index')->with('success', 'Artikel Ilmiah Dihapus!');
    }

    public function show(ScientificArticle $article)
    {
        // Load authors agar di view bisa memanggil $article->authors
        $article->load('authors');
        return view('omc.publikasi.ilmiah.show', compact('article'));
    }

    /**
     * Unggah gambar inline untuk Rich Text Editor kajian ilmiah.
     */
    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:4096',
        ]);

        $path = $request->file('image')->store('omc/scientific/inline-images', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    /**
     * Pertahankan HTML dari Rich Text Editor / Word copy-paste, atau konversi Markdown jika teks polos.
     */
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
}
