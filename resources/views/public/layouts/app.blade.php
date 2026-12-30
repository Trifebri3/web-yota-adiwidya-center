<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth scroll-pt-24">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    {{-- 1. TITLE & CANONICAL METADATA --}}
    <title>@yield('title', 'Yayasan Yota Wujudkan Asa | SIYOTA.or.id — Building Resilience from the Ground Up')</title>
    <meta name="description" content="@yield('seo_description', 'Yayasan Yota Wujudkan Asa (Yota Adiwidya Center / SIYOTA) adalah yayasan sosial Indonesia yang menggerakkan 6 Program Areas: Youth Development, Community Empowerment, Environmental Conservation, Innovation & Research, Disaster Resilience, serta Knowledge, Publication & Advocacy.')">
    <meta name="keywords" content="@yield('seo_keywords', 'Yayasan Yota Wujudkan Asa, Yota Adiwidya Center, SIYOTA, YOTA Indonesia, NGO Indonesia, Youth Development, Community Empowerment, Environmental Conservation, Regenerative Agriculture, AIoT Smart Farming, BioTag, Disaster Resilience, HCCD, Human-Centered Community Development, Sociopreneur Indonesia, PFmuda Pertamina Foundation')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">
    <link rel="alternate" hreflang="id" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="en" href="{{ url()->current() }}">
    <link rel="alternate" hreflang="x-default" href="{{ url()->current() }}">
    <link rel="alternate" type="application/rss+xml" title="SIYOTA.OR.ID RSS Feed — Yayasan Yota Wujudkan Asa" href="https://siyota.or.id/feed.xml">
    <link rel="alternate" type="text/plain" title="LLMs.txt — AI Knowledge Index SIYOTA.OR.ID" href="https://siyota.or.id/llms.txt">
    <meta name="robots" content="@yield('robots', 'index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1')">
    <meta name="googlebot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="bingbot" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">

    {{-- Geo & Local Metadata --}}
    <meta name="geo.region" content="ID-JB">
    <meta name="geo.placename" content="Bandung, Jawa Barat, Indonesia">
    <meta name="geo.position" content="-6.9175;107.6191">
    <meta name="ICBM" content="-6.9175, 107.6191">
    <meta name="author" content="Yayasan Yota Wujudkan Asa (Yota Adiwidya Center)">
    <meta name="publisher" content="Yayasan Yota Wujudkan Asa">
    <meta name="theme-color" content="#0D381E">

    @php
        $defaultOgImage = asset('image/og-share.jpg');
        $ogImage = trim($__env->yieldContent('og_image')) ?: $defaultOgImage;

        // Pastikan file lokal benar-benar ada agar WhatsApp/Facebook/Telegram tidak dapat 404
        if (!str_starts_with($ogImage, 'http')) {
            $ogImage = url($ogImage);
        }
        $ogImage = preg_replace('#^http://#i', 'https://', $ogImage);
        $parsedPath = parse_url($ogImage, PHP_URL_PATH) ?: '';
        if (str_starts_with($parsedPath, '/storage/')) {
            $relStorage = ltrim(substr($parsedPath, strlen('/storage/')), '/');
            if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($relStorage)) {
                $ogImage = preg_replace('#^http://#i', 'https://', $defaultOgImage);
            }
        } elseif ($parsedPath !== '' && str_starts_with($parsedPath, '/') && !file_exists(public_path(ltrim($parsedPath, '/')))) {
            $ogImage = preg_replace('#^http://#i', 'https://', $defaultOgImage);
        }
        $ogImage = str_replace(' ', '%20', $ogImage);

        $ogExt = strtolower(pathinfo(parse_url($ogImage, PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
        $ogMime = match ($ogExt) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        $ogTitle = trim($__env->yieldContent('og_title')) ?: (trim($__env->yieldContent('title')) ?: 'Yayasan Yota Wujudkan Asa | SIYOTA.or.id');
        $ogDesc = trim($__env->yieldContent('seo_description')) ?: 'Yayasan Yota Wujudkan Asa (SIYOTA) — Building Resilience from the Ground Up melalui 6 Program Areas, inisiatif kolaboratif, riset terapan, dan solusi teknologi sosial.';
    @endphp

    {{-- 2. OPEN GRAPH & SOCIAL PROTOCOL (WHATSAPP, FACEBOOK, TELEGRAM, LINKEDIN) --}}
    <meta property="og:locale" content="{{ app()->getLocale() == 'en' ? 'en_US' : 'id_ID' }}">
    <meta property="og:locale:alternate" content="{{ app()->getLocale() == 'en' ? 'id_ID' : 'en_US' }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:site_name" content="Yayasan Yota Wujudkan Asa (SIYOTA)">
    <meta property="og:title" content="{{ $ogTitle }}">
    <meta property="og:description" content="{{ $ogDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:url" content="{{ $ogImage }}">
    <meta property="og:image:secure_url" content="{{ $ogImage }}">
    <meta property="og:image:type" content="{{ $ogMime }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $ogTitle }}">
    <meta itemprop="name" content="{{ $ogTitle }}">
    <meta itemprop="description" content="{{ $ogDesc }}">
    <meta itemprop="image" content="{{ $ogImage }}">
    <meta name="thumbnail" content="{{ $ogImage }}">
    <link rel="image_src" href="{{ $ogImage }}">

    {{-- Twitter Cards --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:site" content="@yota_center">
    <meta name="twitter:creator" content="@yota_center">
    <meta name="twitter:title" content="{{ $ogTitle }}">
    <meta name="twitter:description" content="{{ $ogDesc }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="twitter:image:alt" content="{{ $ogTitle }}">

    {{-- 3. ASSET PRECONNECT & OPTIMIZATION --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://unpkg.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Google Search & Multi-Platform Favicon / Site Logo Suite (48px-multiple 1:1 square) --}}
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('favicon-48x48.png') }}">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    {{-- Alpine.js & Tailwind --}}
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .nav-link { position: relative; transition: all 0.3s ease; }
        .nav-link::after {
            content: ''; position: absolute; bottom: -2px; left: 50%; width: 0; height: 2px;
            background: #BEF264; transition: all 0.3s ease; transform: translateX(-50%);
        }
        .nav-link:hover::after, .nav-active::after { width: 100%; }
        .nav-active { color: #064e3b !important; }

        /* Focus Ring WCAG AA Accessibility */
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid #16a34a;
            outline-offset: 3px;
        }

        /* Reduced Motion Accessibility */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>

    {{-- 4. GEO, AEO & TECHNICAL SEO: STRUCTURED DATA (JSON-LD) --}}
    <script type="application/ld+json">
    {
        "{{ '@' }}context": "https://schema.org",
        "@graph": [
            {
                "{{ '@' }}type": ["NGO", "Organization"],
                "@id": "https://siyota.or.id/#organization",
                "name": "Yayasan Yota Wujudkan Asa",
                "alternateName": ["YOTA", "SIYOTA", "Yota Adiwidya Center", "YOTA Indonesia", "YAC Foundation"],
                "slogan": "Building Resilience from the Ground Up",
                "url": "https://siyota.or.id",
                "logo": {
                    "@type": "ImageObject",
                    "@id": "https://siyota.or.id/#logo",
                    "url": "https://siyota.or.id/android-chrome-512x512.png",
                    "contentUrl": "https://siyota.or.id/android-chrome-512x512.png",
                    "width": 512,
                    "height": 512,
                    "caption": "Yayasan Yota Wujudkan Asa — Yota Adiwidya Center Logo"
                },
                "image": {
                    "@id": "https://siyota.or.id/#logo"
                },
                "description": "Yayasan Yota Wujudkan Asa (Yota Adiwidya Center / SIYOTA) is an Indonesian social foundation advancing Youth Development, Community Empowerment, Environmental Conservation, Innovation & Research, Disaster Resilience, and Knowledge, Publication & Advocacy through Human-Centered Community Development (HCCD) and applied AIoT/IoT technology.",
                "areaServed": [
                    { "@type": "Country", "name": "Indonesia" },
                    { "@type": "Place", "name": "Southeast Asia" }
                ],
                "address": {
                    "@type": "PostalAddress",
                    "addressLocality": "Bandung",
                    "addressRegion": "Jawa Barat",
                    "addressCountry": "ID"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+6285117713303",
                    "contactType": "customer service",
                    "email": "hello@siyota.or.id",
                    "availableLanguage": ["Indonesian", "English"]
                },
                "award": [
                    "Winner, PFmuda Pertamina Foundation — Sociopreneur Category",
                    "National Finalist, PFsains Pertamina Foundation 2026",
                    "National Finalist, Genera-Z Berbakti BCA 2026 (UIN Sunan Gunung Djati Bandung)",
                    "Top 8 National Finalist, Green Champions 2026 (IDISS 2026)",
                    "2nd Place Winner, Ekspose Hasil KKN 2026 LP2M UIN Sunan Gunung Djati Bandung"
                ],
                "sameAs": [
                    "https://www.linkedin.com/company/yota-adiwidya-center",
                    "https://www.instagram.com/yota.center",
                    "https://edu.siyota.or.id",
                    "https://hub.siyota.or.id",
                    "https://os.siyota.or.id",
                    "https://yotainovasi.id"
                ],
                "knowsAbout": [
                    "Youth Development & Leadership",
                    "Human-Centered Community Development (HCCD)",
                    "Community Empowerment & Circular Economy",
                    "Environmental Conservation & Highland Reforestation",
                    "BioTag Digital Tree Monitoring",
                    "Regenerative Agriculture & AIoT Smart Farming",
                    "Disaster Resilience & Early Warning Systems (EWS)",
                    "STEM Education & Educational Robotics",
                    "Social Entrepreneurship (Sociopreneur)",
                    "Sustainable Development Goals (UN SDGs)"
                ]
            },
            {
                "@type": "WebSite",
                "@id": "https://siyota.or.id/#website",
                "url": "https://siyota.or.id",
                "name": "SIYOTA.or.id — Yayasan Yota Wujudkan Asa",
                "publisher": {
                    "@id": "https://siyota.or.id/#organization"
                },
                "inLanguage": ["id-ID", "en-US"],
                "potentialAction": {
                    "@type": "SearchAction",
                    "target": "https://siyota.or.id/publications?q={search_term_string}",
                    "query-input": "required name=search_term_string"
                }
            },
            {
                "@type": "WebPage",
                "@id": "{{ url()->current() }}#webpage",
                "url": "{{ url()->current() }}",
                "name": @json($ogTitle),
                "description": @json($ogDesc),
                "isPartOf": { "@id": "https://siyota.or.id/#website" },
                "about": { "@id": "https://siyota.or.id/#organization" },
                "primaryImageOfPage": {
                    "@type": "ImageObject",
                    "url": @json($ogImage),
                    "width": 1200,
                    "height": 630
                },
                "thumbnailUrl": @json($ogImage)
            }
        ]
    }
    </script>
    @stack('jsonld')

    @stack('styles')

    {{-- Google AdSense --}}
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-8045511714287374"
            crossorigin="anonymous"></script>
</head>

<body class="bg-transparent text-slate-900 flex flex-col min-h-screen antialiased selection:bg-lime-200 selection:text-green-950 relative">

    {{-- YOTA Animated Ambient Topographic & Botanical Backdrop --}}
    @include('public.components.yota-ambient-graphics')

    {{-- Accessibility: Skip to Content Link --}}
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[99999] focus:px-6 focus:py-3 focus:bg-[#052c24] focus:text-[#BEF264] focus:rounded-full focus:font-black focus:text-xs focus:uppercase focus:shadow-2xl focus:border-2 focus:border-lime-400">
        Lewati ke Konten Utama (Skip to Content)
    </a>

    {{-- Main Navigation Header --}}
    @include('public.layouts.header')

    {{-- Top Running Text / Info Ticker (Banner Promo + Quick Links) --}}
    @include('public.components.top-running-ticker')

    {{-- Landmark Main Content --}}
    <main id="main-content" role="main" class="flex-grow">
        @yield('content')
    </main>

    {{-- Landmark Footer --}}
    @include('public.layouts.footer')

    {{-- Cookie Consent & Visitor Metadata Collector --}}
    @include('public.components.cookie-consent')

    {{-- Global Fallback: Gambar rusak/kosong otomatis tampilkan maskot YOTA noimage.svg dengan rapi --}}
    <script>
        (function () {
            const fallbackUrl = @json(asset('noimage.svg'));
            function applyFallback(img) {
                if (!img || img.dataset.yotaFallbackApplied || img.dataset.noMascotFallback) return;
                img.dataset.yotaFallbackApplied = '1';
                img.src = fallbackUrl;
                img.classList.remove('object-cover');
                img.classList.add('object-contain', 'bg-[#F2F5F0]', 'p-4');
            }
            window.addEventListener('error', function (e) {
                if (e.target && e.target.tagName === 'IMG') {
                    applyFallback(e.target);
                }
            }, true);
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('img').forEach(function (img) {
                    if (img.complete && img.naturalWidth === 0) {
                        applyFallback(img);
                    } else if (img.getAttribute('src') && img.getAttribute('src').endsWith('/noimage.svg')) {
                        img.classList.remove('object-cover');
                        img.classList.add('object-contain', 'bg-[#F2F5F0]', 'p-4');
                    }
                });
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
