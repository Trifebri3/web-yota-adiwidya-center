@php
    $shareTitle = $shareTitle ?? 'Publikasi YOTA';
    $shareDesc = strip_tags((string) ($shareDesc ?? ''));
    $shareCategory = strtoupper((string) ($shareCategory ?? 'WARTA YOTA'));
    $shareImage = $shareImage ?? asset('image/og-share.jpg');
    $shareImages = isset($shareImages) && is_array($shareImages) && count($shareImages) > 0
        ? array_values(array_unique(array_filter($shareImages)))
        : [$shareImage];
    $shareUrl = $shareUrl ?? url()->current();
    $shareSlug = $shareSlug ?? \Illuminate\Support\Str::slug($shareTitle);
    $trackUrl = $trackUrl ?? null;
    $logoUrl = asset('image/logoputih.png');
@endphp

<section id="yota-share-kit" class="mt-12 rounded-[2rem] border border-emerald-900/15 bg-gradient-to-br from-[#052c24] via-[#0b3f33] to-[#082e26] p-6 sm:p-8 text-white shadow-xl">
    <div class="flex flex-col lg:flex-row lg:items-start gap-8">
        <!-- Kiri: Kontrol & Tombol Share -->
        <div class="flex-1 space-y-5">
            <div class="space-y-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-lime-400/20 border border-lime-300/30 px-3 py-1 text-[10px] font-black uppercase tracking-widest text-lime-300">
                    YOTA Share Studio
                </span>
                <h3 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                    Bagikan ke Story IG, WhatsApp, atau Feed
                </h3>
                <p class="text-xs sm:text-sm text-emerald-100/80 leading-relaxed">
                    Poster otomatis lengkap dengan <strong>Logo YOTA</strong>, gambar berita, dan <strong>QR Code aktif</strong> untuk dibaca nanti. Unduh gambar atau bagikan langsung beserta tautan aktifnya.
                </p>
            </div>

            <!-- Pilihan Format -->
            <div class="space-y-2">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Pilih Format Poster:</p>
                <div class="inline-flex rounded-2xl bg-white/10 p-1 border border-white/15">
                    <button type="button" id="yota-btn-story"
                            onclick="window.yotaShareKit && window.yotaShareKit.setFormat('story')"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all bg-lime-400 text-[#052c24]">
                        Story (1080 × 1920 · 9:16)
                    </button>
                    <button type="button" id="yota-btn-feed"
                            onclick="window.yotaShareKit && window.yotaShareKit.setFormat('feed')"
                            class="px-4 py-2 rounded-xl text-xs font-bold transition-all text-white hover:bg-white/10">
                        Feed (1080 × 1350 · 4:5)
                    </button>
                </div>
            </div>

            <!-- Aksi Utama: Download & Share Langsung -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <button type="button"
                        onclick="window.yotaShareKit && window.yotaShareKit.downloadImage()"
                        class="flex items-center justify-center gap-2 rounded-2xl bg-white px-5 py-3.5 text-xs font-black text-[#052c24] shadow-md transition hover:bg-lime-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 15V3"/></svg>
                    <span id="yota-download-label">Unduh Gambar Story (PNG)</span>
                </button>

                <button type="button"
                        onclick="window.yotaShareKit && window.yotaShareKit.nativeShare()"
                        class="flex items-center justify-center gap-2 rounded-2xl bg-lime-400 px-5 py-3.5 text-xs font-black text-[#052c24] shadow-md transition hover:bg-lime-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/></svg>
                    <span>Share Story + Link Aktif</span>
                </button>
            </div>

            <!-- Tombol Bagikan Tautan Aktif -->
            <div class="space-y-2 pt-2 border-t border-white/15">
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/80">Bagikan Tautan Aktif:</p>
                <div class="flex flex-wrap gap-2">
                    <a href="https://wa.me/?text={{ urlencode($shareTitle . "\n\nBaca selengkapnya:\n" . $shareUrl) }}"
                       target="_blank" rel="noopener noreferrer"
                       onclick="window.yotaShareKit && window.yotaShareKit.track()"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-emerald-500/25 border border-emerald-300/30 px-3.5 py-2 text-xs font-bold text-white hover:bg-emerald-500/40 transition">
                        WhatsApp
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}"
                       target="_blank" rel="noopener noreferrer"
                       onclick="window.yotaShareKit && window.yotaShareKit.track()"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs font-bold text-white hover:bg-white/20 transition">
                        Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($shareTitle) }}&url={{ urlencode($shareUrl) }}"
                       target="_blank" rel="noopener noreferrer"
                       onclick="window.yotaShareKit && window.yotaShareKit.track()"
                       class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs font-bold text-white hover:bg-white/20 transition">
                        X / Twitter
                    </a>
                    <button type="button" id="yota-copy-link-btn"
                            onclick="window.yotaShareKit && window.yotaShareKit.copyLink()"
                            class="inline-flex items-center gap-1.5 rounded-xl bg-white/10 border border-white/20 px-3.5 py-2 text-xs font-bold text-white hover:bg-white/20 transition">
                        Salin Link Artikel
                    </button>
                </div>
                <p id="yota-share-feedback" class="hidden text-xs font-semibold text-lime-300"></p>
            </div>
        </div>

        <!-- Kanan: Preview Poster Otomatis -->
        <div class="w-full lg:w-[300px] shrink-0 flex flex-col items-center">
            <div class="rounded-2xl border border-white/20 bg-black/25 p-2.5 shadow-2xl">
                <canvas id="yota-share-canvas" width="1080" height="1920" class="w-[230px] sm:w-[250px] h-auto rounded-xl bg-[#052c24]"></canvas>
            </div>
            <p id="yota-canvas-status" class="mt-2 text-[11px] font-medium text-emerald-100/75">Pratinjau otomatis dengan Logo YOTA & QR</p>
        </div>
    </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.4/build/qrcode.min.js"></script>
<script>
(function () {
    const cfg = {
        title: @json($shareTitle),
        desc: @json(\Illuminate\Support\Str::limit($shareDesc, 420)),
        category: @json($shareCategory),
        imageUrl: @json($shareImage),
        images: @json(array_slice($shareImages, 0, 3)),
        logoUrl: @json($logoUrl),
        articleUrl: @json($shareUrl),
        slug: @json($shareSlug),
        trackUrl: @json($trackUrl),
        csrf: @json(csrf_token()),
    };

    let currentFormat = 'story';

    function loadImg(src) {
        return new Promise((resolve) => {
            if (!src) return resolve(null);
            const img = new Image();
            img.crossOrigin = 'anonymous';
            img.onload = () => resolve(img);
            img.onerror = () => resolve(null);
            img.src = src;
        });
    }

    function wrapLines(ctx, text, maxWidth, maxLines) {
        const words = String(text || '').split(/\s+/).filter(Boolean);
        const lines = [];
        let line = '';
        for (const word of words) {
            const test = line ? line + ' ' + word : word;
            if (ctx.measureText(test).width > maxWidth && line) {
                lines.push(line);
                line = word;
                if (lines.length >= maxLines) break;
            } else {
                line = test;
            }
        }
        if (line && lines.length < maxLines) lines.push(line);
        if (lines.length === maxLines && words.length > lines.join(' ').split(' ').length) {
            lines[maxLines - 1] = lines[maxLines - 1].replace(/\s+\S*$/, '') + '...';
        }
        return lines;
    }

    function roundRect(ctx, x, y, w, h, r) {
        ctx.beginPath();
        ctx.moveTo(x + r, y);
        ctx.arcTo(x + w, y, x + w, y + h, r);
        ctx.arcTo(x + w, y + h, x, y + h, r);
        ctx.arcTo(x, y + h, x, y, r);
        ctx.arcTo(x, y, x + w, y, r);
        ctx.closePath();
    }

    async function generateQrCanvas(url, size) {
        const qrCanvas = document.createElement('canvas');
        qrCanvas.width = size;
        qrCanvas.height = size;
        if (window.QRCode && typeof window.QRCode.toCanvas === 'function') {
            await window.QRCode.toCanvas(qrCanvas, url, {
                width: size,
                margin: 1,
                color: { dark: '#052c24', light: '#ffffff' },
            });
            return qrCanvas;
        }
        const fallback = await loadImg('https://api.qrserver.com/v1/create-qr-code/?size=' + size + 'x' + size + '&data=' + encodeURIComponent(url));
        if (fallback) {
            qrCanvas.getContext('2d').drawImage(fallback, 0, 0, size, size);
        }
        return qrCanvas;
    }

    async function renderPoster() {
        const canvas = document.getElementById('yota-share-canvas');
        if (!canvas) return;
        const isStory = currentFormat === 'story';
        const W = 1080;
        const H = isStory ? 1920 : 1350;
        canvas.width = W;
        canvas.height = H;
        const ctx = canvas.getContext('2d');

        // Background gradient
        const grad = ctx.createLinearGradient(0, 0, W, H);
        grad.addColorStop(0, '#052c24');
        grad.addColorStop(0.55, '#0b4437');
        grad.addColorStop(1, '#072b23');
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, W, H);

        // Decorative subtle circle glow
        ctx.fillStyle = 'rgba(163, 230, 53, 0.08)';
        ctx.beginPath();
        ctx.arc(W - 80, 140, 260, 0, Math.PI * 2);
        ctx.fill();

        const imageList = (Array.isArray(cfg.images) && cfg.images.length > 0 ? cfg.images : [cfg.imageUrl]).slice(0, 3);
        const [loadedImgs, logoImg, qrCanvas] = await Promise.all([
            Promise.all(imageList.map(url => loadImg(url))),
            loadImg(cfg.logoUrl),
            generateQrCanvas(cfg.articleUrl, isStory ? 210 : 170),
        ]);
        const validImgs = loadedImgs.filter(Boolean);

        const pad = 72;
        let y = isStory ? 84 : 60;

        // Header: YOTA Logo + Brand
        if (logoImg) {
            const logoH = isStory ? 78 : 66;
            const logoW = (logoImg.width / Math.max(1, logoImg.height)) * logoH;
            ctx.drawImage(logoImg, pad, y, logoW, logoH);
        } else {
            ctx.fillStyle = '#ffffff';
            ctx.font = '800 38px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('SIYOTA', pad, y + 44);
        }

        // Category pill on right
        ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
        const catText = cfg.category || 'WARTA YOTA';
        const catW = Math.min(460, ctx.measureText(catText).width + 48);
        roundRect(ctx, W - pad - catW, y + 12, catW, 50, 25);
        ctx.fillStyle = 'rgba(163, 230, 53, 0.22)';
        ctx.fill();
        ctx.fillStyle = '#d9f99d';
        ctx.fillText(catText, W - pad - catW + 24, y + 44);

        y += isStory ? 124 : 96;

        // Cover Image Card / Multi-Image Collage
        const imgW = W - pad * 2;
        const imgH = isStory ? 680 : 450;
        const drawTile = (img, rx, ry, rw, rh, radius) => {
            ctx.save();
            roundRect(ctx, rx, ry, rw, rh, radius);
            ctx.clip();
            const scale = Math.max(rw / img.width, rh / img.height);
            const dw = img.width * scale;
            const dh = img.height * scale;
            ctx.drawImage(img, rx + (rw - dw) / 2, ry + (rh - dh) / 2, dw, dh);
            ctx.restore();
        };

        if (validImgs.length >= 3) {
            const gap = 14;
            const leftW = Math.round((imgW - gap) * 0.6);
            const rightW = imgW - gap - leftW;
            const rightH = Math.round((imgH - gap) / 2);
            drawTile(validImgs[0], pad, y, leftW, imgH, 32);
            drawTile(validImgs[1], pad + leftW + gap, y, rightW, rightH, 26);
            drawTile(validImgs[2], pad + leftW + gap, y + rightH + gap, rightW, imgH - rightH - gap, 26);
        } else if (validImgs.length === 2) {
            const gap = 14;
            const halfW = Math.round((imgW - gap) / 2);
            drawTile(validImgs[0], pad, y, halfW, imgH, 32);
            drawTile(validImgs[1], pad + halfW + gap, y, imgW - halfW - gap, imgH, 32);
        } else if (validImgs.length === 1) {
            drawTile(validImgs[0], pad, y, imgW, imgH, 36);
        } else {
            ctx.save();
            roundRect(ctx, pad, y, imgW, imgH, 36);
            ctx.clip();
            ctx.fillStyle = '#0f4734';
            ctx.fillRect(pad, y, imgW, imgH);
            ctx.restore();
        }

        y += imgH + (isStory ? 62 : 44);

        // Title
        ctx.fillStyle = '#ffffff';
        ctx.font = isStory ? '800 56px "Plus Jakarta Sans", sans-serif' : '800 44px "Plus Jakarta Sans", sans-serif';
        const titleLines = wrapLines(ctx, cfg.title, imgW, isStory ? 4 : 3);
        const lineHeight = isStory ? 72 : 58;
        titleLines.forEach((ln) => {
            ctx.fillText(ln, pad, y);
            y += lineHeight;
        });

        // Excerpt (fuller, up to 8 lines on Story, 4 on Feed)
        if (cfg.desc) {
            y += 14;
            ctx.fillStyle = 'rgba(226, 244, 233, 0.92)';
            ctx.font = isStory ? '500 31px "Plus Jakarta Sans", sans-serif' : '500 26px "Plus Jakarta Sans", sans-serif';
            const descLines = wrapLines(ctx, cfg.desc, imgW, isStory ? 8 : 4);
            const descLineH = isStory ? 45 : 37;
            descLines.forEach((ln) => {
                ctx.fillText(ln, pad, y);
                y += descLineH;
            });
        }

        // Bottom White QR Card
        const cardH = isStory ? 270 : 210;
        const cardY = H - pad - cardH;

        // Dynamic Glass Highlight Strip above QR Card when space permits
        if (isStory && y + 150 < cardY) {
            const stripH = 112;
            const stripY = cardY - stripH - 28;
            roundRect(ctx, pad, stripY, imgW, stripH, 26);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.08)';
            ctx.fill();
            ctx.strokeStyle = 'rgba(217, 249, 157, 0.25)';
            ctx.lineWidth = 2;
            ctx.stroke();

            ctx.fillStyle = '#d9f99d';
            ctx.font = '800 22px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('YAYASAN YOTA WUJUDKAN ASA · SIYOTA.OR.ID', pad + 28, stripY + 44);
            ctx.fillStyle = 'rgba(255, 255, 255, 0.85)';
            ctx.font = '500 23px "Plus Jakarta Sans", sans-serif';
            ctx.fillText('Akses naskah lengkap, dokumentasi, dan tautan resmi di bawah.', pad + 28, stripY + 82);
        }

        roundRect(ctx, pad, cardY, imgW, cardH, 34);
        ctx.fillStyle = '#ffffff';
        ctx.fill();

        const qrSize = isStory ? 210 : 170;
        const qrX = pad + 30;
        const qrY = cardY + (cardH - qrSize) / 2;
        ctx.drawImage(qrCanvas, qrX, qrY, qrSize, qrSize);

        const textX = qrX + qrSize + 32;
        ctx.fillStyle = '#052c24';
        ctx.font = '800 30px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('Scan QR untuk baca artikel', textX, qrY + 56);
        ctx.fillStyle = '#475569';
        ctx.font = '600 24px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('atau klik tautan aktif di Story / Post:', textX, qrY + 100);
        ctx.fillStyle = '#0f766e';
        ctx.font = '700 23px "Plus Jakarta Sans", sans-serif';
        ctx.fillText('siyota.or.id', textX, qrY + 148);
    }

    function showFeedback(msg) {
        const el = document.getElementById('yota-share-feedback');
        if (!el) return;
        el.textContent = msg;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 3500);
    }

    function trackShare() {
        if (!cfg.trackUrl) return;
        fetch(cfg.trackUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
        }).catch(() => {});
    }

    window.yotaShareKit = {
        setFormat(fmt) {
            currentFormat = fmt;
            const btnStory = document.getElementById('yota-btn-story');
            const btnFeed = document.getElementById('yota-btn-feed');
            const dlLabel = document.getElementById('yota-download-label');
            if (fmt === 'story') {
                btnStory.className = 'px-4 py-2 rounded-xl text-xs font-bold transition-all bg-lime-400 text-[#052c24]';
                btnFeed.className = 'px-4 py-2 rounded-xl text-xs font-bold transition-all text-white hover:bg-white/10';
                dlLabel.textContent = 'Unduh Gambar Story (PNG)';
            } else {
                btnFeed.className = 'px-4 py-2 rounded-xl text-xs font-bold transition-all bg-lime-400 text-[#052c24]';
                btnStory.className = 'px-4 py-2 rounded-xl text-xs font-bold transition-all text-white hover:bg-white/10';
                dlLabel.textContent = 'Unduh Gambar Feed (PNG)';
            }
            renderPoster();
        },
        downloadImage() {
            const canvas = document.getElementById('yota-share-canvas');
            if (!canvas) return;
            const link = document.createElement('a');
            link.download = `yota-${currentFormat}-${cfg.slug || 'artikel'}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
            trackShare();
            showFeedback('Gambar berhasil diunduh!');
        },
        async nativeShare() {
            const canvas = document.getElementById('yota-share-canvas');
            if (!canvas) return;
            trackShare();
            canvas.toBlob(async (blob) => {
                if (blob && navigator.canShare) {
                    const file = new File([blob], `yota-${currentFormat}-${cfg.slug || 'artikel'}.png`, { type: 'image/png' });
                    if (navigator.canShare({ files: [file] })) {
                        try {
                            await navigator.share({
                                files: [file],
                                title: cfg.title,
                                text: `${cfg.title}\n\nBaca selengkapnya: ${cfg.articleUrl}`,
                                url: cfg.articleUrl,
                            });
                            return;
                        } catch (e) { /* user cancelled or fallback */ }
                    }
                }
                if (navigator.share) {
                    try {
                        await navigator.share({ title: cfg.title, text: cfg.title, url: cfg.articleUrl });
                        return;
                    } catch (e) { /* fallback */ }
                }
                this.downloadImage();
                this.copyLink();
                showFeedback('Gambar diunduh & tautan aktif disalin! Tempel link saat posting Story.');
            }, 'image/png');
        },
        copyLink() {
            navigator.clipboard.writeText(cfg.articleUrl);
            trackShare();
            showFeedback('Tautan aktif artikel berhasil disalin!');
        },
        track: trackShare,
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', renderPoster);
    } else {
        renderPoster();
    }
})();
</script>
