{{-- ========================================================================= --}}
{{-- COOKIE CONSENT BANNER & VISITOR METADATA TELEMETRY (UU PDP / GDPR)        --}}
{{-- ========================================================================= --}}
<div id="yota-cookie-consent"
     x-data="yotaCookieManager()"
     x-init="init()"
     class="font-['Plus_Jakarta_Sans']">

    {{-- Floating Consent Bar --}}
    <div x-show="showBanner"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-6"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-6"
         style="display: none;"
         role="dialog"
         aria-label="Persetujuan Cookie SIYOTA"
         class="fixed bottom-4 left-4 right-4 md:left-6 md:right-auto md:max-w-xl z-[9998] bg-[#0D381E] text-white rounded-2xl shadow-2xl border border-white/15 p-5 sm:p-6">

        <div class="flex items-start gap-3.5">
            <div class="w-10 h-10 rounded-xl bg-white/10 text-[#BEF264] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div class="flex-1 min-w-0">
                <h3 class="text-sm font-bold text-white">Privasi &amp; Penggunaan Cookies</h3>
                <p class="text-xs text-slate-200/90 leading-relaxed mt-1">
                    SIYOTA.OR.ID menggunakan cookies untuk menjaga keamanan sesi, menyimpan preferensi bahasa, serta mengumpulkan metadata analitik pengunjung (perangkat, wilayah, halaman, dan sumber rujukan) guna meningkatkan kualitas layanan publik kami. Lihat <a href="{{ route('public.privacy') }}" class="text-[#BEF264] underline hover:text-white">Kebijakan Privasi</a> &amp; <a href="{{ route('public.terms') }}" class="text-[#BEF264] underline hover:text-white">Syarat &amp; Ketentuan</a>.
                </p>

                {{-- Custom Preferences Panel --}}
                <div x-show="showSettings" x-collapse class="mt-4 pt-3.5 border-t border-white/15 space-y-2.5 text-xs">
                    <label class="flex items-center justify-between gap-3">
                        <span>
                            <strong class="block text-white font-semibold">Cookies Esensial</strong>
                            <span class="text-slate-300 text-[11px]">Wajib untuk keamanan sesi, CSRF, dan pilihan bahasa.</span>
                        </span>
                        <input type="checkbox" checked disabled class="rounded accent-[#BEF264] w-4 h-4">
                    </label>
                    <label class="flex items-center justify-between gap-3 cursor-pointer">
                        <span>
                            <strong class="block text-white font-semibold">Analitik &amp; Metadata Pengunjung</strong>
                            <span class="text-slate-300 text-[11px]">Mencatat halaman, durasi baca, perangkat, browser, zona waktu, dan rujukan UTM.</span>
                        </span>
                        <input type="checkbox" x-model="prefs.analytics" class="rounded accent-[#BEF264] w-4 h-4">
                    </label>
                    <label class="flex items-center justify-between gap-3 cursor-pointer">
                        <span>
                            <strong class="block text-white font-semibold">Personalisasi Pengalaman</strong>
                            <span class="text-slate-300 text-[11px]">Menyimpan preferensi tampilan &amp; rekomendasi program relevan.</span>
                        </span>
                        <input type="checkbox" x-model="prefs.personalization" class="rounded accent-[#BEF264] w-4 h-4">
                    </label>
                </div>

                {{-- Actions --}}
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <button type="button"
                            @click="acceptAll()"
                            class="px-4 py-2 rounded-xl bg-[#BEF264] hover:bg-white text-[#0D381E] text-xs font-bold transition-colors">
                        Terima Semua
                    </button>
                    <button type="button"
                            x-show="!showSettings"
                            @click="acceptEssential()"
                            class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-semibold transition-colors">
                        Hanya Esensial
                    </button>
                    <button type="button"
                            x-show="showSettings"
                            @click="saveCustom()"
                            class="px-4 py-2 rounded-xl bg-white text-[#0D381E] text-xs font-bold hover:bg-slate-100 transition-colors">
                        Simpan Pilihan
                    </button>
                    <button type="button"
                            @click="showSettings = !showSettings"
                            class="px-3 py-2 rounded-xl text-slate-300 hover:text-white text-xs font-medium underline underline-offset-4">
                        <span x-text="showSettings ? 'Tutup Pengaturan' : 'Pengaturan'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function yotaCookieManager() {
        return {
            showBanner: false,
            showSettings: false,
            prefs: {
                essential: true,
                analytics: true,
                personalization: true,
            },
            pageViewId: null,
            startedAt: Date.now(),

            init() {
                const existing = this.readConsentCookie();
                if (!existing) {
                    this.showBanner = true;
                } else {
                    this.prefs.analytics = !!existing.analytics;
                    this.prefs.personalization = !!existing.personalization;
                    if (existing.analytics) {
                        this.collectMetadata();
                    }
                }

                window.addEventListener('yota:open-cookie-settings', () => {
                    this.showBanner = true;
                    this.showSettings = true;
                });

                document.addEventListener('visibilitychange', () => {
                    if (document.visibilityState === 'hidden') {
                        this.sendDuration();
                    }
                });
                window.addEventListener('pagehide', () => this.sendDuration());
            },

            readConsentCookie() {
                try {
                    const ls = window.localStorage.getItem('yota_consent_v1');
                    if (ls) return JSON.parse(ls);
                } catch (e) {}

                const clientMatch = document.cookie.match(/(?:^|;\s*)yota_consent_client=([^;]+)/);
                if (clientMatch) {
                    try {
                        return JSON.parse(decodeURIComponent(clientMatch[1]));
                    } catch (e) {}
                }

                const match = document.cookie.match(/(?:^|;\s*)yota_consent=([^;]+)/);
                if (!match) return null;
                try {
                    return JSON.parse(decodeURIComponent(match[1]));
                } catch (e) {
                    return null;
                }
            },

            persistClientConsent(status) {
                const payload = {
                    status,
                    essential: true,
                    analytics: !!this.prefs.analytics,
                    personalization: !!this.prefs.personalization,
                    updated_at: new Date().toISOString(),
                };
                try {
                    window.localStorage.setItem('yota_consent_v1', JSON.stringify(payload));
                } catch (e) {}
                try {
                    const maxAge = 60 * 60 * 24 * 365;
                    document.cookie = `yota_consent_client=${encodeURIComponent(JSON.stringify(payload))}; path=/; max-age=${maxAge}; SameSite=Lax`;
                } catch (e) {}
            },

            async saveConsent(status) {
                // Simpan langsung di browser & tutup banner seketika agar tidak muncul berulang saat pindah halaman
                this.persistClientConsent(status);
                this.showBanner = false;
                this.showSettings = false;

                try {
                    const res = await fetch('{{ route("telemetry.consent") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            status,
                            preferences: this.prefs,
                        }),
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.preferences && data.preferences.analytics) {
                            this.collectMetadata();
                        }
                    } else if (this.prefs.analytics) {
                        this.collectMetadata();
                    }
                } catch (e) {
                    if (this.prefs.analytics) {
                        this.collectMetadata();
                    }
                }
            },

            acceptAll() {
                this.prefs = { essential: true, analytics: true, personalization: true };
                this.saveConsent('accepted_all');
            },

            acceptEssential() {
                this.prefs = { essential: true, analytics: false, personalization: false };
                this.saveConsent('essential_only');
            },

            saveCustom() {
                this.saveConsent('custom');
            },

            buildPayload() {
                const params = new URLSearchParams(window.location.search);
                const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
                let tz = null;
                try {
                    tz = Intl.DateTimeFormat().resolvedOptions().timeZone;
                } catch (e) {}

                return {
                    url: window.location.href,
                    path: window.location.pathname,
                    page_title: document.title || '',
                    referrer: document.referrer || '',
                    utm_source: params.get('utm_source'),
                    utm_medium: params.get('utm_medium'),
                    utm_campaign: params.get('utm_campaign'),
                    utm_term: params.get('utm_term'),
                    utm_content: params.get('utm_content'),
                    language: navigator.language || '',
                    timezone: tz,
                    screen_resolution: `${window.screen.width}x${window.screen.height}`,
                    viewport: `${window.innerWidth}x${window.innerHeight}`,
                    network_type: conn && conn.effectiveType ? conn.effectiveType : null,
                    metadata: {
                        platform: navigator.platform || null,
                        languages: navigator.languages || [],
                        color_scheme: window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light',
                        touch_points: navigator.maxTouchPoints || 0,
                        pixel_ratio: window.devicePixelRatio || 1,
                        hardware_concurrency: navigator.hardwareConcurrency || null,
                        device_memory: navigator.deviceMemory || null,
                        cookies_enabled: navigator.cookieEnabled,
                    },
                };
            },

            async collectMetadata() {
                if (this.pageViewId) return;
                try {
                    const res = await fetch('{{ route("telemetry.collect") }}', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify(this.buildPayload()),
                    });
                    if (res.ok) {
                        const data = await res.json();
                        if (data.page_view_id) {
                            this.pageViewId = data.page_view_id;
                        }
                    }
                } catch (e) {}
            },

            sendDuration() {
                if (!this.pageViewId) return;
                const seconds = Math.max(1, Math.round((Date.now() - this.startedAt) / 1000));
                const payload = JSON.stringify({
                    url: window.location.href,
                    page_view_id: this.pageViewId,
                    duration_seconds: seconds,
                });
                if (navigator.sendBeacon) {
                    const blob = new Blob([payload], { type: 'application/json' });
                    navigator.sendBeacon('{{ route("telemetry.collect") }}', blob);
                }
            }
        };
    }
</script>
