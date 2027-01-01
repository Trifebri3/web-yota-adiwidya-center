<!DOCTYPE html>
<html lang="{{ $lang }}">
<head>
    <meta charset="utf-8">
    <title>{{ $article->title[$lang] ?? $article->title['id'] ?? 'SIYOTA Scientific Paper' }}</title>
    <style>
        @page {
            margin: 18mm 14mm 18mm 14mm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 9.5pt;
            line-height: 1.38;
            color: #111827;
            margin: 0;
            padding: 0;
        }
        .ieee-running-header {
            border-bottom: 0.75pt solid #144D29;
            padding-bottom: 4px;
            margin-bottom: 12px;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 7pt;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
        .ieee-running-header table {
            width: 100%;
            border-collapse: collapse;
        }
        .ieee-title {
            font-size: 17pt;
            font-weight: bold;
            text-align: center;
            line-height: 1.2;
            color: #052c24;
            margin: 0 12px 10px 12px;
        }
        .ieee-authors {
            text-align: center;
            font-size: 10pt;
            margin-bottom: 3px;
            font-weight: bold;
        }
        .ieee-affiliation {
            text-align: center;
            font-size: 8.5pt;
            font-style: italic;
            color: #475569;
            margin-bottom: 12px;
        }
        .ieee-abstract-box {
            border-top: 0.75pt solid #cbd5e1;
            border-bottom: 0.75pt solid #cbd5e1;
            padding: 8px 0 10px 0;
            margin-bottom: 12px;
            text-align: justify;
        }
        .ieee-abstract-label {
            font-weight: bold;
            font-style: italic;
        }
        .ieee-keywords {
            margin-top: 6px;
            font-size: 8.5pt;
        }
        .ieee-two-col {
            column-count: 2;
            column-gap: 16px;
            text-align: justify;
        }
        .ieee-section-heading {
            text-align: center;
            font-size: 9.5pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            margin: 12px 0 6px 0;
            color: #052c24;
            break-after: avoid;
        }
        .ieee-section-body p {
            margin: 0 0 6px 0;
            text-indent: 12px;
        }
        .ieee-section-body p:first-child {
            text-indent: 0;
        }
        .ieee-section-body h3, .ieee-section-body h4 {
            font-size: 9pt;
            font-weight: bold;
            font-style: italic;
            margin: 8px 0 4px 0;
        }
        .ieee-section-body ul, .ieee-section-body ol {
            margin: 4px 0 6px 16px;
            padding: 0;
        }
        .ieee-section-body table {
            width: 100%;
            border-collapse: collapse;
            margin: 6px 0;
            font-size: 7.5pt;
        }
        .ieee-section-body th, .ieee-section-body td {
            border: 0.5pt solid #94a3b8;
            padding: 3px 4px;
        }
        .ieee-footer {
            position: fixed;
            bottom: -11mm;
            left: 0;
            right: 0;
            border-top: 0.5pt solid #cbd5e1;
            padding-top: 3px;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 6.5pt;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    @php
        $title = $article->title[$lang] ?? $article->title['id'] ?? 'Kajian Ilmiah SIYOTA';
        $authors = $article->authors->isEmpty()
            ? ($article->hub_author_name
                ? $article->hub_author_name . (!empty($article->co_authors) ? ', ' . implode(', ', $article->co_authors) : '')
                : 'Scientific Node YOTA')
            : $article->authors->pluck('name')->implode(', ');
        $abstractHtml = $article->abstract[$lang] ?? $article->abstract['id'] ?? '';
        $abstractText = trim(strip_tags((string) $abstractHtml));
        $pubDate = $article->published_at ? $article->published_at->format('d F Y') : date('d F Y');
        $ieeeSections = [
            'I. INTRODUCTION' => 'introduction',
            'II. METHODOLOGY' => 'methodology',
            'III. RESULTS' => 'results',
            'IV. DISCUSSION' => 'discussion',
            'V. CONCLUSION' => 'conclusion',
            'REFERENCES' => 'references',
        ];
    @endphp

    <div class="ieee-running-header">
        <table>
            <tr>
                <td style="text-align: left;"><strong>SIYOTA SCIENTIFIC REPOSITORY</strong> · PEER-REVIEWED ARCHIVE</td>
                <td style="text-align: right;">ID: {{ $manuscriptCode }} · {{ $pubDate }}</td>
            </tr>
        </table>
    </div>

    <h1 class="ieee-title">{{ $title }}</h1>
    <div class="ieee-authors">{{ $authors }}</div>
    <div class="ieee-affiliation">
        Yayasan Yota Wujudkan Asa (Adiwidya Center) · Research &amp; Innovation Division, Indonesia<br>
        Repository URL: {{ route('public.kajianilmiah.show', $article->slug) }}
    </div>

    @if($abstractText !== '')
        <div class="ieee-abstract-box">
            <span class="ieee-abstract-label">Abstract—</span>{{ $abstractText }}
            <div class="ieee-keywords">
                <span class="ieee-abstract-label">Index Terms—</span>SIYOTA, Scientific Archive, Resilience, Community Impact, {{ $manuscriptCode }}.
            </div>
        </div>
    @endif

    <div class="ieee-two-col">
        @foreach($ieeeSections as $heading => $field)
            @php
                $rawContent = $article->{$field}[$lang] ?? $article->{$field}['id'] ?? '';
                $cleanContent = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', (string) $rawContent);
            @endphp
            @if(trim(strip_tags($cleanContent)) !== '')
                <div class="ieee-section-heading">{{ $heading }}</div>
                <div class="ieee-section-body">
                    {!! $cleanContent !!}
                </div>
            @endif
        @endforeach
    </div>

    <div class="ieee-footer">
        SIYOTA Adiwidya Center · IEEE-Formatted Scientific Manuscript ({{ $manuscriptCode }}) · Downloaded by {{ $downloaderEmail }} on {{ $downloadedAt }} · Protected Archive
    </div>
</body>
</html>
