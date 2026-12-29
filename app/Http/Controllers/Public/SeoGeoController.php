<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\DocPublication;
use App\Models\ImpactArea;
use App\Models\Program;
use App\Models\Publication;
use App\Models\ScientificArticle;
use App\Models\SocialProduct;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoGeoController extends Controller
{
    private function pickText($value, string $lang = 'id', string $fallback = ''): string
    {
        if (is_array($value)) {
            $v = $value[$lang] ?? $value['id'] ?? $value['en'] ?? (array_values($value)[0] ?? $fallback);
            return is_string($v) ? trim($v) : $fallback;
        }
        return is_string($value) && trim($value) !== '' ? trim($value) : $fallback;
    }

    private function toAbsoluteImage(?string $path): ?string
    {
        if (!$path) {
            return null;
        }
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }
        if (Str::startsWith($path, ['image/', 'pilar/', 'storage/'])) {
            return url($path);
        }
        return url('storage/' . ltrim($path, '/'));
    }

    /**
     * Dynamic XML Sitemap with Image Extensions (/sitemap.xml)
     */
    public function sitemap(): Response
    {
        $xml = Cache::remember('siyota_dynamic_sitemap_xml', 1800, function () {
            $base = 'https://siyota.or.id';
            $now = now()->toAtomString();

            $urls = [
                ['loc' => $base . '/', 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $base . '/impact-areas', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $base . '/programs', 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $base . '/innovation', 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $base . '/publications', 'priority' => '0.9', 'changefreq' => 'daily', 'lastmod' => $now],
                ['loc' => $base . '/kajian-ilmiah', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $base . '/doc-center', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $base . '/gallery', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $base . '/transparansi-dampak', 'priority' => '0.8', 'changefreq' => 'weekly', 'lastmod' => $now],
                ['loc' => $base . '/tentang-kami/profil', 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $base . '/tentang-kami/visi', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $base . '/tentang-kami/legalitas', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $base . '/tentang-kami/sejarah', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $base . '/our-team', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $base . '/tentang-kami/kontak', 'priority' => '0.7', 'changefreq' => 'monthly', 'lastmod' => $now],
                ['loc' => $base . '/kebijakan-privasi', 'priority' => '0.5', 'changefreq' => 'yearly', 'lastmod' => $now],
                ['loc' => $base . '/syarat-ketentuan', 'priority' => '0.5', 'changefreq' => 'yearly', 'lastmod' => $now],
            ];

            if (Schema::hasTable('impact_areas')) {
                foreach (ImpactArea::all() as $area) {
                    if (!$area->slug) continue;
                    $urls[] = [
                        'loc' => $base . '/impact-areas/' . $area->slug,
                        'priority' => '0.85',
                        'changefreq' => 'weekly',
                        'lastmod' => optional($area->updated_at)->toAtomString() ?? $now,
                    ];
                }
            }

            if (Schema::hasTable('programs')) {
                foreach (Program::latest('updated_at')->get() as $prog) {
                    if (!$prog->slug) continue;
                    $urls[] = [
                        'loc' => $base . '/programs/' . $prog->slug,
                        'priority' => '0.85',
                        'changefreq' => 'weekly',
                        'lastmod' => optional($prog->updated_at)->toAtomString() ?? $now,
                        'image' => $this->toAbsoluteImage($prog->banner_image),
                        'image_title' => $this->pickText($prog->title, 'id'),
                    ];
                }
            }

            if (Schema::hasTable('publications')) {
                foreach (Publication::where('is_verified', true)->latest('published_at')->get() as $pub) {
                    if (!$pub->slug) continue;
                    $urls[] = [
                        'loc' => $base . '/publications/' . $pub->slug,
                        'priority' => '0.85',
                        'changefreq' => 'weekly',
                        'lastmod' => optional($pub->updated_at ?? $pub->published_at)->toAtomString() ?? $now,
                        'image' => $this->toAbsoluteImage($pub->banner),
                        'image_title' => $this->pickText($pub->title, 'id'),
                    ];
                }
            }

            if (Schema::hasTable('social_products')) {
                foreach (SocialProduct::where('is_active', true)->get() as $prod) {
                    if (!$prod->slug) continue;
                    $urls[] = [
                        'loc' => $base . '/innovation/' . $prod->slug,
                        'priority' => '0.8',
                        'changefreq' => 'monthly',
                        'lastmod' => optional($prod->updated_at)->toAtomString() ?? $now,
                        'image' => $this->toAbsoluteImage($prod->banner_image),
                        'image_title' => $this->pickText($prod->name, 'id'),
                    ];
                }
            }

            if (Schema::hasTable('scientific_articles')) {
                foreach (ScientificArticle::latest('updated_at')->get() as $art) {
                    if (!$art->slug) continue;
                    $urls[] = [
                        'loc' => $base . '/kajian-ilmiah/' . $art->slug,
                        'priority' => '0.8',
                        'changefreq' => 'monthly',
                        'lastmod' => optional($art->updated_at)->toAtomString() ?? $now,
                    ];
                }
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
            foreach ($urls as $u) {
                $out .= "  <url>\n";
                $out .= '    <loc>' . e($u['loc']) . "</loc>\n";
                $out .= '    <lastmod>' . e($u['lastmod']) . "</lastmod>\n";
                $out .= '    <changefreq>' . e($u['changefreq']) . "</changefreq>\n";
                $out .= '    <priority>' . e($u['priority']) . "</priority>\n";
                if (!empty($u['image'])) {
                    $out .= "    <image:image>\n";
                    $out .= '      <image:loc>' . e($u['image']) . "</image:loc>\n";
                    if (!empty($u['image_title'])) {
                        $out .= '      <image:title>' . e(Str::limit($u['image_title'], 160)) . "</image:title>\n";
                    }
                    $out .= "    </image:image>\n";
                }
                $out .= "  </url>\n";
            }
            $out .= '</urlset>';

            return $out;
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * Dedicated Google News XML Sitemap (/news-sitemap.xml)
     * Compliant with http://www.google.com/schemas/sitemap-news/0.9
     */
    public function newsSitemap(): Response
    {
        $xml = Cache::remember('siyota_google_news_sitemap_xml', 900, function () {
            $base = 'https://siyota.or.id';
            $articles = collect();

            if (Schema::hasTable('publications')) {
                // Google News prefers articles from the last 48h; fallback to latest 30 verified articles so feed is never empty
                $recent = Publication::where('is_verified', true)
                    ->where('published_at', '>=', now()->subDays(2))
                    ->latest('published_at')
                    ->take(50)
                    ->get();

                $articles = $recent->isNotEmpty()
                    ? $recent
                    : Publication::where('is_verified', true)->latest('published_at')->take(30)->get();
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

            foreach ($articles as $pub) {
                if (!$pub->slug) continue;
                $title = $this->pickText($pub->title, 'id');
                $pubDate = optional($pub->published_at ?? $pub->created_at)->toAtomString() ?? now()->toAtomString();
                $loc = $base . '/publications/' . $pub->slug;
                $img = $this->toAbsoluteImage($pub->banner);

                $out .= "  <url>\n";
                $out .= '    <loc>' . e($loc) . "</loc>\n";
                $out .= "    <news:news>\n";
                $out .= "      <news:publication>\n";
                $out .= "        <news:name>Yayasan Yota Wujudkan Asa (SIYOTA)</news:name>\n";
                $out .= "        <news:language>id</news:language>\n";
                $out .= "      </news:publication>\n";
                $out .= '      <news:publication_date>' . e($pubDate) . "</news:publication_date>\n";
                $out .= '      <news:title>' . e(Str::limit($title, 180)) . "</news:title>\n";
                $out .= "    </news:news>\n";
                if ($img) {
                    $out .= "    <image:image>\n";
                    $out .= '      <image:loc>' . e($img) . "</image:loc>\n";
                    $out .= '      <image:title>' . e(Str::limit($title, 160)) . "</image:title>\n";
                    $out .= "    </image:image>\n";
                }
                $out .= "  </url>\n";
            }

            $out .= '</urlset>';

            return $out;
        });

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=900',
        ]);
    }

    /**
     * AI Discovery Standard: /llms.txt (llmstxt.org)
     * Structured, authoritative summary for ChatGPT, Perplexity, Gemini, Claude & Copilot
     */
    public function llmsTxt(): Response
    {
        $content = Cache::remember('siyota_llms_txt', 1800, function () {
            $lines = [
                '# Yayasan Yota Wujudkan Asa (SIYOTA / Yota Adiwidya Center)',
                '',
                '> Building Resilience from the Ground Up — Indonesian social foundation advancing Youth Development, Community Empowerment, Environmental Conservation, Innovation & Research, Disaster Resilience, and Knowledge, Publication & Advocacy through collaborative programs, applied AIoT/IoT technology, and Human-Centered Community Development (HCCD).',
                '',
                '## Canonical Identity',
                '- Legal Name: Yayasan Yota Wujudkan Asa',
                '- Public Brand: Yota Adiwidya Center (SIYOTA / YOTA)',
                '- Official Website: https://siyota.or.id',
                '- Headquarters: Bandung, West Java, Indonesia (Operating nationally across Indonesia)',
                '- Official Email: hello@siyota.or.id',
                '- Digital Ecosystem: https://siyota.or.id (Public Portal), https://edu.siyota.or.id (E-Learning), https://hub.siyota.or.id (Community Hub), https://os.siyota.or.id (Operations), https://yotainovasi.id (PT Yota Inovasi Nusantara)',
                '',
                '## Six Strategic Program Areas',
                '1. Youth Development — Youth leadership, STEM education, digital literacy, volunteerism, and social initiatives.',
                '2. Community Empowerment — Village digitalization, regenerative agriculture, circular economy, pesantren empowerment, and MSME capacity building.',
                '3. Environmental Conservation — Biodiversity conservation, highland reforestation, BioTag digital tree monitoring, and watershed restoration.',
                '4. Innovation & Research — Applied AIoT/IoT, AGRONEX regenerative agriculture sensors, educational robotics, and community-driven appropriate technology.',
                '5. Disaster Resilience — Early Warning Systems (EWS), child & family disaster safety (YOTA Siaga Bencana Anak), first-aid & emergency drills.',
                '6. Knowledge, Publication & Advocacy — Open publications, books (HCCD, Generasi Resilience, Petualangan Kebun Tanpa Tanah, YOTA Siaga Bencana), scientific research, and policy advocacy.',
                '',
                '## National Recognition & Achievements',
                '- Winner, PFmuda (Pertamina Foundation Muda) — Sociopreneur Category',
                '- National Finalist, PFsains (Pertamina Foundation Sains) 2026',
                '- National Finalist & Team Leader, Genera-Z Berbakti BCA 2026 (UIN Sunan Gunung Djati Bandung)',
                '- Top 8 National Finalist, Green Champions 2026 (IDISS 2026) — Regenerative Agriculture Innovation',
                '- 2nd Place Winner, Ekspose Hasil KKN 2026 LP2M UIN Sunan Gunung Djati Bandung (Collaborative Action Program Desa Purbayani 2026)',
                '',
                '## Core Navigation & Machine-Readable Endpoints',
                '- [Home & Overview](https://siyota.or.id/): Institutional overview, 6 program areas, interactive Indonesia impact map, and latest news.',
                '- [6 Program Areas](https://siyota.or.id/impact-areas): Strategic impact architecture.',
                '- [Programs & Field Initiatives](https://siyota.or.id/programs): Active and completed grassroots programs across Indonesia.',
                '- [Products & Social Innovations](https://siyota.or.id/innovation): 9+ appropriate technologies, educational robots, AIoT farming, BioTag, EWS, and board games.',
                '- [Publications & News](https://siyota.or.id/publications): Official press releases, field stories, and impact reports.',
                '- [Books & Policy Documents](https://siyota.or.id/doc-center): HCCD handbook, Generasi Resilience, children STEM & disaster books.',
                '- [Scientific Research](https://siyota.or.id/kajian-ilmiah): Applied research articles.',
                '- [Transparency & Impact](https://siyota.or.id/transparansi-dampak): Public accountability and real-time impact records.',
                '- [Full AI Knowledge Dump](https://siyota.or.id/llms-full.txt): Complete live catalog of programs, products, books, and articles.',
                '- [Knowledge Graph JSON-LD](https://siyota.or.id/knowledge-graph.json): Structured Schema.org JSON-LD entity graph.',
                '- [RSS Feed](https://siyota.or.id/feed.xml): Real-time syndication feed.',
                '- [XML Sitemap](https://siyota.or.id/sitemap.xml): Complete index of canonical URLs.',
            ];

            if (Schema::hasTable('programs')) {
                $lines[] = '';
                $lines[] = '## Featured Programs & Initiatives';
                foreach (Program::latest('start_date')->take(12)->get() as $prog) {
                    $title = $this->pickText($prog->title, 'id');
                    $goal = Str::limit(strip_tags($this->pickText($prog->goal, 'id')), 180);
                    $lines[] = "- [{$title}](https://siyota.or.id/programs/{$prog->slug}): {$goal}";
                }
            }

            if (Schema::hasTable('social_products')) {
                $lines[] = '';
                $lines[] = '## Products & Solutions';
                foreach (SocialProduct::where('is_active', true)->take(15)->get() as $prod) {
                    $name = $this->pickText($prod->name, 'id');
                    $desc = Str::limit(strip_tags($this->pickText($prod->description, 'id')), 160);
                    $lines[] = "- [{$name}](https://siyota.or.id/innovation/{$prod->slug}): {$desc}";
                }
            }

            return implode("\n", $lines) . "\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * Deep AI Retrieval Document: /llms-full.txt
     */
    public function llmsFullTxt(): Response
    {
        $content = Cache::remember('siyota_llms_full_txt', 1800, function () {
            $base = $this->llmsTxt()->getContent();
            $lines = [rtrim($base), '', '## Complete Published Articles & News'];

            if (Schema::hasTable('publications')) {
                foreach (Publication::where('is_verified', true)->latest('published_at')->take(40)->get() as $pub) {
                    $title = $this->pickText($pub->title, 'id');
                    $desc = Str::limit(strip_tags($this->pickText($pub->description, 'id')), 240);
                    $date = optional($pub->published_at)->format('Y-m-d') ?? '';
                    $lines[] = "- [{$title}](https://siyota.or.id/publications/{$pub->slug}) ({$date}): {$desc}";
                }
            }

            if (Schema::hasTable('doc_publications')) {
                $lines[] = '';
                $lines[] = '## Official Books & Policy Documents';
                foreach (DocPublication::where('is_verified', true)->latest('published_at')->get() as $doc) {
                    $title = $this->pickText($doc->title, 'id');
                    $desc = Str::limit(strip_tags((string) $doc->description), 220);
                    $lines[] = "- **{$title}** ({$doc->category}): {$desc} — https://siyota.or.id/doc-center";
                }
            }

            return implode("\n", $lines) . "\n";
        });

        return response($content, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * RSS 2.0 Syndication Feed (/feed.xml) for Google News & Global Aggregators
     */
    public function rssFeed(): Response
    {
        $xml = Cache::remember('siyota_rss_feed_xml', 1800, function () {
            $items = Schema::hasTable('publications')
                ? Publication::where('is_verified', true)->latest('published_at')->take(30)->get()
                : collect();

            $buildDate = now()->toRssString();
            $out = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $out .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom" xmlns:media="http://search.yahoo.com/mrss/">' . "\n";
            $out .= "  <channel>\n";
            $out .= "    <title>Yayasan Yota Wujudkan Asa (SIYOTA.OR.ID) — News &amp; Impact Feed</title>\n";
            $out .= "    <link>https://siyota.or.id</link>\n";
            $out .= "    <atom:link href=\"https://siyota.or.id/feed.xml\" rel=\"self\" type=\"application/rss+xml\" />\n";
            $out .= "    <description>Official news, field programs, social innovations, and research updates from Yayasan Yota Wujudkan Asa (Yota Adiwidya Center), Indonesia.</description>\n";
            $out .= "    <language>id-ID</language>\n";
            $out .= "    <lastBuildDate>{$buildDate}</lastBuildDate>\n";

            foreach ($items as $pub) {
                $title = $this->pickText($pub->title, 'id');
                $desc = strip_tags($this->pickText($pub->description, 'id'));
                $link = 'https://siyota.or.id/publications/' . $pub->slug;
                $pubDate = optional($pub->published_at ?? $pub->created_at)->toRssString() ?? $buildDate;
                $img = $this->toAbsoluteImage($pub->banner);

                $out .= "    <item>\n";
                $out .= '      <title>' . e($title) . "</title>\n";
                $out .= '      <link>' . e($link) . "</link>\n";
                $out .= '      <guid isPermaLink="true">' . e($link) . "</guid>\n";
                $out .= '      <pubDate>' . e($pubDate) . "</pubDate>\n";
                $out .= '      <description>' . e(Str::limit($desc, 400)) . "</description>\n";
                if ($img) {
                    $out .= '      <media:content url="' . e($img) . '" medium="image" />' . "\n";
                }
                $out .= "    </item>\n";
            }

            $out .= "  </channel>\n";
            $out .= '</rss>';

            return $out;
        });

        return response($xml, 200, [
            'Content-Type' => 'application/rss+xml; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }

    /**
     * Machine-Readable Knowledge Graph Endpoint (/knowledge-graph.json)
     */
    public function knowledgeGraphJson(): Response
    {
        $payload = Cache::remember('siyota_knowledge_graph_json', 1800, function () {
            $products = Schema::hasTable('social_products')
                ? SocialProduct::where('is_active', true)->get()->map(fn ($p) => [
                    '@type' => 'Product',
                    'name' => $this->pickText($p->name, 'id'),
                    'description' => strip_tags($this->pickText($p->description, 'id')),
                    'url' => 'https://siyota.or.id/innovation/' . $p->slug,
                    'brand' => ['@id' => 'https://siyota.or.id/#organization'],
                ])->values()->all()
                : [];

            $books = Schema::hasTable('doc_publications')
                ? DocPublication::where('is_verified', true)->where('category', 'buku')->get()->map(fn ($b) => [
                    '@type' => 'Book',
                    'name' => $this->pickText($b->title, 'id'),
                    'description' => strip_tags((string) $b->description),
                    'publisher' => ['@id' => 'https://siyota.or.id/#organization'],
                    'inLanguage' => 'id',
                    'url' => 'https://siyota.or.id/doc-center',
                ])->values()->all()
                : [];

            return [
                '@context' => 'https://schema.org',
                '@graph' => array_merge([
                    [
                        '@type' => ['NGO', 'Organization'],
                        '@id' => 'https://siyota.or.id/#organization',
                        'name' => 'Yayasan Yota Wujudkan Asa',
                        'alternateName' => ['Yota Adiwidya Center', 'SIYOTA', 'YOTA Indonesia', 'YAC Foundation'],
                        'slogan' => 'Building Resilience from the Ground Up',
                        'url' => 'https://siyota.or.id',
                        'email' => 'hello@siyota.or.id',
                        'areaServed' => ['Indonesia', 'Southeast Asia'],
                        'award' => [
                            'Winner PFmuda Pertamina Foundation — Sociopreneur Category',
                            'National Finalist PFsains Pertamina Foundation 2026',
                            'National Finalist Genera-Z Berbakti BCA 2026 (UIN Sunan Gunung Djati Bandung)',
                            'Top 8 National Finalist Green Champions 2026 (IDISS 2026)',
                            '2nd Place Winner Ekspose Hasil KKN 2026 LP2M UIN Sunan Gunung Djati Bandung',
                        ],
                        'sameAs' => [
                            'https://www.linkedin.com/company/yota-adiwidya-center',
                            'https://www.instagram.com/yota.center',
                            'https://edu.siyota.or.id',
                            'https://hub.siyota.or.id',
                            'https://os.siyota.or.id',
                            'https://yotainovasi.id',
                        ],
                    ],
                ], $products, $books),
            ];
        });

        return response(json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE), 200, [
            'Content-Type' => 'application/ld+json; charset=utf-8',
            'Cache-Control' => 'public, max-age=1800',
        ]);
    }
}
