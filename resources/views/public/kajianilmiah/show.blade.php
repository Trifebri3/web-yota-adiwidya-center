@extends('public.layouts.app')

@php
    $articleBanner = asset('image/og-share.jpg');
    if (!empty($article->cover_image)) {
        $rawCover = ltrim((string) $article->cover_image, '/');
        $articleBanner = \Illuminate\Support\Str::startsWith($rawCover, 'http')
            ? $rawCover
            : (\Illuminate\Support\Str::startsWith($rawCover, ['image/', 'pilar/']) ? asset($rawCover) : asset('storage/' . $rawCover));
    }
@endphp

@section('content')
{{-- Load Serif Font untuk Nuansa Akademik --}}
<link href="https://fonts.googleapis.com/css2?family=Merriweather:ital,wght@0,300;0,400;0,700;1,300&display=swap" rel="stylesheet">

<div class="bg-white min-h-screen font-['Plus_Jakarta_Sans']" x-data="{ lang: 'id', citeTab: 'apa', citeCopied: false, showDownloadModal: @json(request()->query('download') === 'ieee'), protectToast: false, screenLocked: false, copyCitation(txt) { navigator.clipboard.writeText(txt); this.citeCopied = true; setTimeout(() => this.citeCopied = false, 2000); }, triggerProtectToast() { this.protectToast = true; setTimeout(() => this.protectToast = false, 2800); } }" @yota-protect-toast.window="triggerProtectToast()" @yota-screen-lock.window="screenLocked = $event.detail">
    {{-- Reading Progress Bar --}}
    <div class="fixed top-0 left-0 w-full h-1 bg-slate-100 z-[100]">
        <div class="h-full bg-[#BEF264] transition-all duration-150" id="reading-progress" style="width: 0%"></div>
    </div>

    {{-- Header Section (Editorial Academic) --}}
    <header class="bg-gradient-to-b from-[#F4F8F6] to-white pt-32 sm:pt-40 pb-14 px-4 border-b border-slate-200/80 relative overflow-hidden">
        <div class="max-w-5xl mx-auto relative z-10">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
                <a href="{{ route('public.kajianilmiah.index') }}" class="flex items-center gap-2 text-[11px] font-extrabold uppercase tracking-widest text-slate-500 hover:text-[#052c24] transition-all group">
                    <svg class="w-4 h-4 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    {{ __('scientific_show.back') }}
                </a>

                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="button" @click="showDownloadModal = true" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#BEF264] text-[#052c24] text-[11px] font-black hover:bg-lime-400 transition shadow-xs">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <span>Download PDF (IEEE)</span>
                    </button>
                    <a href="#yota-share-kit" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#052c24] text-white text-[11px] font-bold hover:bg-emerald-800 transition shadow-xs">
                        <span>Bagikan Story / Feed</span>
                    </a>
                    {{-- Language Switcher Luxury --}}
                    <div class="flex bg-slate-200/60 p-1 rounded-xl border border-slate-200">
                        <button @click="lang = 'id'" :class="lang === 'id' ? 'bg-white text-[#052c24] shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">ID</button>
                        <button @click="lang = 'en'" :class="lang === 'en' ? 'bg-white text-[#052c24] shadow-sm' : 'text-slate-500 hover:text-slate-700'" class="px-4 py-1.5 rounded-lg text-[10px] font-black uppercase tracking-widest transition-all">EN</button>
                    </div>
                </div>
            </div>

            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[#052c24] text-[10px] font-extrabold uppercase tracking-widest mb-5">
                <span>SIYOTA Scientific Repository</span>
                <span>·</span>
                <span>Peer-Reviewed Archive</span>
            </div>

            <h1 class="text-2xl sm:text-3xl md:text-[38px] font-black text-[#052c24] tracking-tight leading-[1.2] mb-10">
                <span x-show="lang === 'id'" x-transition:enter="transition opacity duration-300">{{ $article->title['id'] }}</span>
                <span x-show="lang === 'en'" x-transition:enter="transition opacity duration-300" x-cloak>{{ $article->title['en'] ?? $article->title['id'] }}</span>
            </h1>

            <div class="flex flex-wrap items-center gap-8 pt-8 border-t border-slate-200/80">
                <div class="flex items-center gap-4">
                    <div class="flex -space-x-3">
                        @forelse($article->authors as $author)
                            <div class="w-12 h-12 rounded-full bg-[#052c24] border-2 border-white flex items-center justify-center font-black text-[#BEF264] text-xs shadow-sm" title="{{ $author->name }}">
                                {{ substr($author->name, 0, 1) }}
                            </div>
                        @empty
                            <div class="w-12 h-12 rounded-full bg-[#052c24] border-2 border-white flex items-center justify-center font-black text-[#BEF264] text-xs">Y</div>
                        @endforelse
                    </div>
                    <div>
                        @php
                            $allAuthorsText = $article->authors->isEmpty()
                                ? ($article->hub_author_name
                                    ? $article->hub_author_name . (!empty($article->co_authors) ? ', ' . implode(', ', $article->co_authors) : '')
                                    : 'Scientific Node YOTA')
                                : $article->authors->pluck('name')->implode(', ');
                            $hasManyAuthors = $article->authors->count() > 2 || ($article->authors->isEmpty() && !empty($article->co_authors) && count($article->co_authors) >= 2);
                            $displayAuthors = $hasManyAuthors
                                ? ($article->authors->first()?->name ?? $article->hub_author_name) . ', dkk.'
                                : $allAuthorsText;
                        @endphp
                        <p class="text-[#052c24] font-extrabold text-sm leading-tight" title="{{ $allAuthorsText }}">
                            {{ $displayAuthors }}
                        </p>
                        <p class="text-slate-500 text-[10px] uppercase font-bold tracking-widest mt-0.5">{{ __('scientific_show.corresponding') }}</p>
                    </div>
                </div>

                <div class="hidden md:block w-px h-10 bg-slate-200"></div>

                <div>
                    <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest mb-0.5">{{ __('scientific_show.published') }}</p>
                    <p class="text-[#052c24] font-bold text-sm">{{ $article->published_at->translatedFormat('d F Y') }}</p>
                </div>

                <div class="hidden md:block w-px h-10 bg-slate-200"></div>

                <div>
                    <p class="text-slate-400 text-[10px] uppercase font-bold tracking-widest mb-0.5">ID Naskah</p>
                    <p class="text-[#052c24] font-mono font-bold text-xs">SYT-SCI-{{ strtoupper(substr(md5((string) $article->id), 0, 6)) }}</p>
                </div>
            </div>

            {{-- Banner Kajian Ilmiah --}}
            <div class="mt-10 rounded-[2rem] overflow-hidden border border-slate-200/80 shadow-md bg-[#052c24]">
                <img src="{{ $articleBanner }}" alt="{{ $article->title['id'] ?? 'Kajian Ilmiah' }}" class="w-full aspect-[16/9] sm:aspect-[21/9] object-cover">
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-20">

            {{-- Sidebar Navigation --}}
            <aside class="lg:col-span-3 hidden lg:block">
                <div class="sticky top-32 space-y-12">
                    <div>
                        <h4 class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-300 mb-8">{{ __('scientific_show.outline') }}</h4>
                        <nav class="space-y-4">
                            @foreach(['Abstract', 'Introduction', 'Methodology', 'Results', 'Discussion', 'Conclusion', 'References'] as $nav)
                            <a href="#{{ strtolower($nav) }}" class="text-[11px] font-black uppercase tracking-widest text-slate-400 hover:text-[#052c24] transition-all flex items-center gap-4 group">
                                <span class="w-0 h-px bg-[#BEF264] group-hover:w-6 transition-all"></span>
                                {{ $nav }}
                            </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="pt-8 border-t border-slate-100 space-y-3">
                        <button type="button" @click="showDownloadModal = true" class="w-full flex items-center justify-between bg-[#052c24] p-4 rounded-2xl group hover:shadow-xl hover:shadow-[#052c24]/25 transition-all">
                            <span class="text-white font-black text-[10px] uppercase tracking-[0.12em]">Download PDF (IEEE)</span>
                            <div class="bg-[#BEF264] p-2 rounded-lg text-[#052c24]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            </div>
                        </button>
                        <p class="text-[10px] text-slate-500 leading-relaxed">
                            Naskah dilindungi hak cipta (anti-copy). Unduh versi PDF standar ilmiah IEEE dengan memasukkan email Anda.
                        </p>
                    </div>

                    {{-- Academic Citation Box (APA / BibTeX) --}}
                    @php
                        $citeAuthors = $article->authors->isEmpty()
                            ? ($article->hub_author_name
                                ? $article->hub_author_name . (!empty($article->co_authors) ? ', dkk.' : '')
                                : 'YOTA Scientific Node')
                            : ($article->authors->count() > 2 ? $article->authors->first()->name . ', dkk.' : $article->authors->pluck('name')->implode(', '));
                        $citeYear = $article->published_at?->format('Y') ?? date('Y');
                        $citeTitle = $article->title['id'] ?? 'Kajian Ilmiah YOTA';
                        $apaCite = "{$citeAuthors} ({$citeYear}). {$citeTitle}. SIYOTA Scientific Repository. " . url()->current();
                        $bibCite = "@article{siyota{$citeYear},\n  author = {{$citeAuthors}},\n  title = {{$citeTitle}},\n  journal = {SIYOTA Scientific Repository},\n  year = {{$citeYear}},\n  url = {" . url()->current() . "}\n}";
                    @endphp
                    <div class="rounded-2xl border border-slate-200 bg-[#F8FAFC] p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-black uppercase tracking-widest text-[#052c24]">Sitasi Akademik</span>
                            <div class="flex gap-1">
                                <button type="button" @click="citeTab = 'apa'" :class="citeTab === 'apa' ? 'bg-[#052c24] text-white' : 'text-slate-500'" class="px-2 py-0.5 rounded text-[9px] font-bold">APA</button>
                                <button type="button" @click="citeTab = 'bib'" :class="citeTab === 'bib' ? 'bg-[#052c24] text-white' : 'text-slate-500'" class="px-2 py-0.5 rounded text-[9px] font-bold">BibTeX</button>
                            </div>
                        </div>
                        <p x-show="citeTab === 'apa'" class="text-[11px] text-slate-600 leading-relaxed break-words">{{ $apaCite }}</p>
                        <pre x-show="citeTab === 'bib'" x-cloak class="text-[10px] text-slate-600 overflow-x-auto whitespace-pre-wrap font-mono">{{ $bibCite }}</pre>
                        <button type="button"
                                @click="copyCitation(citeTab === 'apa' ? @js($apaCite) : @js($bibCite))"
                                class="w-full py-2 rounded-xl border border-slate-200 bg-white text-[11px] font-bold text-[#052c24] hover:border-[#052c24] transition">
                            <span x-text="citeCopied ? 'Sitasi Tersalin!' : 'Salin Sitasi'"></span>
                        </button>
                    </div>
                </div>
            </aside>

            {{-- Main Content Body (Dilindungi, Anti-Copy & Anti-Screenshot) --}}
            <div id="protected-scientific-article" class="lg:col-span-9 max-w-3xl relative protected-scientific-content select-none" oncontextmenu="return false;" ondragstart="return false;">
                {{-- Watermark diagonal tipis agar hasil tangkap layar tetap teridentifikasi --}}
                <div aria-hidden="true" class="pointer-events-none fixed inset-0 z-10 opacity-[0.035] overflow-hidden select-none" style="background-image: repeating-linear-gradient(-30deg, transparent, transparent 140px, rgba(5,44,36,0.12) 140px, rgba(5,44,36,0.12) 141px);"></div>

                {{-- Tirai Blur Anti-Screenshot saat PrintScreen / Snipping Tool / Kehilangan Fokus --}}
                <div x-show="screenLocked" x-cloak
                     class="sticky top-28 z-40 mb-6 rounded-2xl bg-[#052c24]/95 text-white p-6 shadow-2xl border border-[#BEF264]/50 text-center space-y-3">
                    <p class="text-xs font-black uppercase tracking-widest text-[#BEF264]">Layar Dikunci — Proteksi Anti-Screenshot</p>
                    <p class="text-xs text-slate-200 max-w-md mx-auto leading-relaxed">
                        Konten naskah dikaburkan otomatis saat jendela kehilangan fokus atau tombol tangkap layar terdeteksi. Silakan unduh versi PDF resmi standar IEEE.
                    </p>
                    <button type="button" @click="screenLocked = false" class="px-4 py-2 rounded-xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider">
                        Buka Kembali Naskah
                    </button>
                </div>

                <div :class="screenLocked ? 'blur-xl opacity-20 transition duration-150' : 'transition duration-150'">
                @php
                    $sections = [
                        'abstract' => 'abstract',
                        'introduction' => 'introduction',
                        'methodology' => 'methodology',
                        'results' => 'results',
                        'discussion' => 'discussion',
                        'conclusion' => 'conclusion',
                        'references' => 'references'
                    ];
                @endphp

                @foreach($sections as $id => $dbField)
                <section id="{{ $id }}" class="mb-32 scroll-mt-40 group">
                    <div class="flex items-center gap-6 mb-10">
                        <span class="text-[12px] font-black text-[#052c24] bg-[#BEF264] w-10 h-10 flex items-center justify-center rounded-xl shadow-sm italic group-hover:rotate-12 transition-transform">0{{ $loop->iteration }}</span>
                        <h2 class="text-2xl font-black text-[#052c24] uppercase italic tracking-tighter">{{ $id }}</h2>
                        <div class="h-px flex-grow bg-slate-100"></div>
                    </div>

                    <div class="yota-rich-prose prose prose-slate prose-xl max-w-none text-slate-700 leading-[1.8] scientific-body overflow-hidden">
                        <div x-show="lang === 'id'" x-transition:enter="transition opacity duration-500">{!! $article->{$dbField}['id'] !!}</div>
                        <div x-show="lang === 'en'" x-transition:enter="transition opacity duration-500" x-cloak>{!! $article->{$dbField}['en'] !!}</div>
                    </div>
                </section>
                @endforeach

                @include('public.partials.social-share-kit', [
                    'shareTitle' => $article->title['id'] ?? 'Kajian Ilmiah YOTA',
                    'shareDesc' => \Illuminate\Support\Str::limit(strip_tags((string) ($article->abstract['id'] ?? $article->abstract ?? '')), 150),
                    'shareCategory' => 'KAJIAN ILMIAH · YOTA',
                    'shareImage' => $articleBanner,
                    'shareUrl' => url()->current(),
                    'shareSlug' => $article->slug ?? 'kajian-ilmiah',
                ])

                @include('public.partials.related-recommendations')

                {{-- Trust Footer --}}
                <footer class="mt-14 p-10 bg-slate-50 rounded-[2.5rem] border border-slate-100 flex flex-col md:flex-row items-center gap-8">
                    <img src="{{ asset('image/haran-mascot-read.png') }}" class="w-32 h-32 grayscale brightness-110">
                    <div>
                        <h5 class="text-xs font-black text-[#052c24] uppercase tracking-widest mb-3">Arsip Terverifikasi</h5>
                        <p class="text-[11px] text-slate-400 font-medium leading-relaxed max-w-md italic">
                            {{ __('scientific_show.verified') }}
                        </p>
                    </div>
                </footer>
                </div>
            </div>
        </div>
    </main>

    {{-- Toast Peringatan Anti-Copy --}}
    <div x-show="protectToast" x-cloak x-transition
         class="fixed bottom-6 right-6 z-[120] max-w-sm rounded-2xl bg-[#052c24] text-white px-5 py-4 shadow-2xl border border-[#BEF264]/40 flex items-start gap-3">
        <span class="w-2.5 h-2.5 rounded-full bg-[#BEF264] mt-1.5 shrink-0"></span>
        <div>
            <p class="text-xs font-extrabold text-[#BEF264]">Naskah Dilindungi (Secret Archive)</p>
            <p class="text-[11px] text-slate-200 mt-0.5 leading-relaxed">
                Penyalinan teks dinonaktifkan. Gunakan tombol <strong>Download PDF (IEEE)</strong> atau <strong>Salin Sitasi</strong>.
            </p>
        </div>
    </div>

    {{-- Modal Input Email sebelum Download PDF Standar IEEE --}}
    <div x-show="showDownloadModal" x-cloak x-transition.opacity
         class="fixed inset-0 z-[130] bg-slate-950/60 backdrop-blur-xs flex items-center justify-center p-4"
         @keydown.escape.window="showDownloadModal = false">
        <div class="w-full max-w-md rounded-3xl bg-white p-7 shadow-2xl border border-slate-200" @click.outside="showDownloadModal = false">
            <div class="flex items-start justify-between gap-4 mb-5">
                <div>
                    <span class="inline-block px-2.5 py-0.5 rounded-full bg-[#BEF264] text-[#052c24] text-[10px] font-black uppercase tracking-wider mb-2">
                        IEEE Scientific Standard
                    </span>
                    <h3 class="text-lg font-black text-[#052c24]">Unduh Naskah PDF (IEEE)</h3>
                    <p class="text-xs text-slate-500 mt-1">Masukkan email Anda untuk mencatat akses arsip ilmiah dan mengunduh PDF format dua kolom standar IEEE.</p>
                </div>
                <button type="button" @click="showDownloadModal = false" class="text-slate-400 hover:text-slate-700 font-bold text-lg leading-none">×</button>
            </div>

            <form action="{{ route('public.kajianilmiah.download-ieee', $article->slug) }}" method="POST" class="space-y-4" @submit="setTimeout(() => showDownloadModal = false, 800)">
                @csrf
                <input type="hidden" name="lang" :value="lang">

                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Alamat Email *</label>
                    <input type="email" name="email" required placeholder="nama@institusi.ac.id"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-[#052c24] focus:border-[#052c24] focus:ring-2 focus:ring-[#BEF264] outline-none">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" placeholder="Opsional"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-[#052c24] focus:border-[#052c24] focus:ring-2 focus:ring-[#BEF264] outline-none">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">Institusi / Kampus</label>
                        <input type="text" name="institution" placeholder="Opsional"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm text-[#052c24] focus:border-[#052c24] focus:ring-2 focus:ring-[#BEF264] outline-none">
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="showDownloadModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-black uppercase tracking-wider hover:bg-emerald-900 transition shadow-md">
                        Unduh PDF IEEE
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Reading Progress
    window.onscroll = function() {
        let winScroll = document.body.scrollTop || document.documentElement.scrollTop;
        let height = document.documentElement.scrollHeight - document.documentElement.clientHeight;
        let scrolled = (winScroll / height) * 100;
        document.getElementById("reading-progress").style.width = scrolled + "%";
    };

    // Proteksi Naskah Ilmiah: Anti-Copy + Acak Clipboard jika dipaksa salin
    (function () {
        const protectedRoot = document.getElementById('protected-scientific-article');
        if (!protectedRoot) return;

        function scrambleText(input) {
            const chars = input.split('');
            const noise = '§∆ΩΨΦΣλμπ‡†※0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
            for (let i = chars.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [chars[i], chars[j]] = [chars[j], chars[i]];
            }
            return chars.map((ch, idx) => (idx % 4 === 0 && ch.trim() !== '') ? noise[Math.floor(Math.random() * noise.length)] : ch).join('');
        }

        function selectionInProtectedArea() {
            const sel = window.getSelection();
            if (!sel || sel.rangeCount === 0) return false;
            const node = sel.anchorNode;
            const focus = sel.focusNode;
            return (node && protectedRoot.contains(node)) || (focus && protectedRoot.contains(focus));
        }

        document.addEventListener('copy', function (e) {
            if (!selectionInProtectedArea()) return;
            e.preventDefault();
            const raw = (window.getSelection()?.toString() || 'SIYOTA PROTECTED ARCHIVE').slice(0, 800);
            const garbled = '[SIYOTA PROTECTED SCIENTIFIC ARCHIVE — COPY SCRAMBLED]\n' + scrambleText(raw);
            if (e.clipboardData) {
                e.clipboardData.setData('text/plain', garbled);
            }
            window.dispatchEvent(new CustomEvent('yota-protect-toast'));
        });

        document.addEventListener('cut', function (e) {
            if (!selectionInProtectedArea()) return;
            e.preventDefault();
            window.dispatchEvent(new CustomEvent('yota-protect-toast'));
        });

        document.addEventListener('keydown', function (e) {
            const key = (e.key || '').toLowerCase();
            if (key === 'printscreen' || ((e.metaKey || e.ctrlKey) && e.shiftKey && ['s', '3', '4', '5'].includes(key))) {
                e.preventDefault();
                window.dispatchEvent(new CustomEvent('yota-screen-lock', { detail: true }));
                window.dispatchEvent(new CustomEvent('yota-protect-toast'));
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText('[SIYOTA PROTECTED SCIENTIFIC ARCHIVE — SCREENSHOT BLOCKED]').catch(function () {});
                }
                return;
            }
            if ((e.ctrlKey || e.metaKey) && ['c', 'x', 's', 'p', 'u'].includes(key)) {
                if (key === 'c' || key === 'x') {
                    if (!selectionInProtectedArea()) return;
                }
                e.preventDefault();
                window.dispatchEvent(new CustomEvent('yota-protect-toast'));
            }
        });

        document.addEventListener('keyup', function (e) {
            if ((e.key || '').toLowerCase() === 'printscreen') {
                window.dispatchEvent(new CustomEvent('yota-screen-lock', { detail: true }));
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText('[SIYOTA PROTECTED SCIENTIFIC ARCHIVE — SCREENSHOT BLOCKED]').catch(function () {});
                }
            }
        });

        window.addEventListener('blur', function () {
            window.dispatchEvent(new CustomEvent('yota-screen-lock', { detail: true }));
        });

        window.addEventListener('focus', function () {
            window.dispatchEvent(new CustomEvent('yota-screen-lock', { detail: false }));
        });

        document.addEventListener('visibilitychange', function () {
            if (document.hidden) {
                window.dispatchEvent(new CustomEvent('yota-screen-lock', { detail: true }));
            }
        });
    })();
</script>

<style>
    .protected-scientific-content,
    .protected-scientific-content * {
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        user-select: none !important;
        -webkit-touch-callout: none !important;
    }
    @media print {
        .protected-scientific-content { display: none !important; }
    }
    /* Styling Pembersihan Gaya Word & Jurnal Luxury */
    .scientific-body { font-family: 'Merriweather', serif; text-align: justify; }
    .scientific-body * { color: inherit !important; font-size: unset !important; }
    .scientific-body p { margin-bottom: 2.2rem; }
    .scientific-body h3 { color: #052c24 !important; font-weight: 900 !important; text-transform: uppercase !important; font-size: 1.1rem !important; margin-top: 3rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
    .scientific-body blockquote { border-left: 6px solid #BEF264 !important; background: #f8fafc !important; padding: 2.5rem !important; font-style: italic !important; border-radius: 0 2rem 2rem 0 !important; }
    .scientific-body table { border-collapse: collapse; width: 100%; margin: 2rem 0; border: 1px solid #e2e8f0; }
    .scientific-body th, .scientific-body td { border: 1px solid #e2e8f0; padding: 1rem; text-align: left; font-size: 0.9rem !important; font-family: 'Plus Jakarta Sans', sans-serif !important; }
    [x-cloak] { display: none !important; }
</style>
@include('public.partials.rich-content-styles')
@endsection
