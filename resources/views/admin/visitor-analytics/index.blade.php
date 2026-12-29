<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analitik &amp; Metadata Pengunjung — SIYOTA.OR.ID</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#F6F8F5] text-slate-900 min-h-screen">
    <div class="bg-[#0D381E] text-white border-b-4 border-[#BEF264]">
        <div class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.18em] text-[#BEF264] font-semibold">SIYOTA.OR.ID • Cookie &amp; Telemetry</p>
                <h1 class="text-2xl font-bold mt-1">Analitik &amp; Metadata Pengunjung</h1>
            </div>
            @php
                $isOmcContext = request()->routeIs('omc.*');
                $exportUrl = $isOmcContext ? route('omc.visitor-analytics.export') : route('admin.visitor-analytics.export');
                $backUrl = $isOmcContext ? route('omc.index') : route('admin.dashboard');
                $backLabel = $isOmcContext ? '← Kembali ke OMC' : '← Kembali ke Admin';
            @endphp
            <div class="flex items-center gap-3">
                <a href="{{ $exportUrl }}" class="px-4 py-2 rounded-xl bg-[#BEF264] text-[#0D381E] text-sm font-semibold hover:bg-white transition">
                    Export CSV
                </a>
                <a href="{{ $backUrl }}" class="px-4 py-2 rounded-xl bg-white/10 text-white text-sm font-medium hover:bg-white/20 transition">
                    {{ $backLabel }}
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-8 space-y-8">
        {{-- KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <div class="bg-white rounded-2xl p-6 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pengunjung Unik</p>
                <p class="text-3xl font-bold text-[#0D381E] mt-2">{{ number_format($totalVisitors) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Kunjungan Halaman</p>
                <p class="text-3xl font-bold text-[#0D381E] mt-2">{{ number_format($totalPageViews) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kunjungan Hari Ini</p>
                <p class="text-3xl font-bold text-[#144D29] mt-2">{{ number_format($todayViews) }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 border border-slate-200">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Persetujuan Cookie Analitik</p>
                <p class="text-3xl font-bold text-emerald-700 mt-2">
                    {{ $totalVisitors > 0 ? round(($acceptedAnalytics / $totalVisitors) * 100) : 0 }}%
                </p>
                <p class="text-xs text-slate-500 mt-1">{{ number_format($acceptedAnalytics) }} profil menyetujui</p>
            </div>
        </div>

        {{-- Breakdown Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 border border-slate-200 lg:col-span-2">
                <h2 class="text-base font-bold text-[#0D381E] mb-4">Halaman Terpopuler</h2>
                <div class="divide-y divide-slate-100 text-sm">
                    @forelse($topPages as $page)
                        <div class="py-2.5 flex items-center justify-between gap-4">
                            <span class="font-medium text-slate-800 truncate">{{ $page->path }}</span>
                            <div class="flex items-center gap-4 shrink-0 text-xs text-slate-500">
                                <span>~{{ $page->avg_duration ?? 0 }} dtk</span>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#F2F5F0] text-[#144D29] font-semibold">{{ number_format($page->views) }} views</span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500 py-4">Belum ada data kunjungan tercatat.</p>
                    @endforelse
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-2xl p-6 border border-slate-200">
                    <h2 class="text-base font-bold text-[#0D381E] mb-4">Negara (Cloudflare Geo)</h2>
                    <div class="space-y-2.5 text-sm">
                        @forelse($topCountries as $c)
                            <div class="flex items-center justify-between">
                                <span class="font-medium text-slate-700">{{ $c->country }}</span>
                                <span class="font-semibold text-[#144D29]">{{ number_format($c->total) }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada data.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-2xl p-6 border border-slate-200">
                    <h2 class="text-base font-bold text-[#0D381E] mb-4">Perangkat Pengunjung</h2>
                    <div class="space-y-2.5 text-sm">
                        @forelse($deviceBreakdown as $d)
                            <div class="flex items-center justify-between">
                                <span class="capitalize font-medium text-slate-700">{{ $d->device_type }}</span>
                                <span class="font-semibold text-[#144D29]">{{ number_format($d->total) }}</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada data.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Visitor Metadata Table --}}
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-[#0D381E]">Log Metadata Pengunjung Terbaru</h2>
                <span class="text-xs text-slate-500">Menampilkan 25 kunjungan terakhir</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs text-left">
                    <thead class="bg-slate-50 text-slate-600 uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">Waktu</th>
                            <th class="px-4 py-3">Halaman</th>
                            <th class="px-4 py-3">IP &amp; Negara</th>
                            <th class="px-4 py-3">Perangkat / OS / Browser</th>
                            <th class="px-4 py-3">Layar &amp; Zona Waktu</th>
                            <th class="px-4 py-3">Referrer / UTM</th>
                            <th class="px-4 py-3">Durasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($recentViews as $v)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ optional($v->visited_at)->format('d/m H:i:s') }}</td>
                                <td class="px-4 py-3 max-w-[220px] truncate font-medium text-slate-900" title="{{ $v->url }}">{{ $v->path }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <span class="font-mono text-slate-700">{{ $v->ip_address }}</span>
                                    @if($v->country)
                                        <span class="ml-1 px-1.5 py-0.5 rounded bg-emerald-50 text-emerald-800 font-semibold">{{ $v->country }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-700">{{ ucfirst($v->device_type ?? '-') }} • {{ $v->os }} • {{ $v->browser }}</td>
                                <td class="px-4 py-3 whitespace-nowrap text-slate-600">{{ $v->screen_resolution ?? '-' }} • {{ $v->timezone ?? '-' }}</td>
                                <td class="px-4 py-3 max-w-[180px] truncate text-slate-600" title="{{ $v->referrer }}">
                                    {{ $v->utm_source ? 'UTM: '.$v->utm_source : ($v->referrer ?: 'Direct') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap font-semibold text-[#144D29]">{{ $v->duration_seconds }}s</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada metadata pengunjung yang tercatat.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $recentViews->links() }}
            </div>
        </div>
    </div>
</body>
</html>
