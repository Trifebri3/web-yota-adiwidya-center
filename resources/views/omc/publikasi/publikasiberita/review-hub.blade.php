@extends('omc.layouts.app')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-4">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-8 h-1 bg-[#BEF264] rounded-full"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400">Official Media Center · YOTA HUB Bridge</span>
                </div>
                <h1 class="text-3xl font-black text-[#052c24] tracking-tighter uppercase">Review &amp; Revisi Kontribusi HUB</h1>
                <p class="text-slate-500 text-sm font-medium mt-1">
                    Berita kegiatan/project dan artikel opini/umum (Non-Official) dari pengguna YOTA HUB wajib melalui review OMC sebelum tayang di publik.
                </p>
            </div>
            <a href="{{ route('omc.index') }}" class="px-5 py-3 rounded-2xl bg-white border border-slate-200 text-xs font-bold text-[#052c24] hover:border-[#052c24]">
                ← Kembali ke Publikasi
            </a>
        </div>

        @if(session('success'))
            <div class="rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-xs font-bold text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        {{-- Folder Status Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @foreach([
                'pending_review' => ['label' => 'Folder Menunggu Review', 'active' => 'bg-sky-700 text-white border-sky-700'],
                'needs_revision' => ['label' => 'Folder Revisi', 'active' => 'bg-amber-500 text-white border-amber-500'],
                'approved' => ['label' => 'Folder ACC / Terbit', 'active' => 'bg-[#052c24] text-[#BEF264] border-[#052c24]'],
                'rejected' => ['label' => 'Folder Ditolak', 'active' => 'bg-rose-600 text-white border-rose-600'],
                'all' => ['label' => 'Semua Kiriman', 'active' => 'bg-slate-800 text-white border-slate-800'],
            ] as $fKey => $fMeta)
                <a href="{{ route('omc.review-hub', ['folder' => $fKey]) }}"
                   class="px-4 py-2.5 rounded-full border text-xs font-extrabold transition {{ ($folder ?? 'pending_review') === $fKey ? $fMeta['active'] : 'bg-white text-slate-700 border-slate-200 hover:border-[#052c24]' }}">
                    {{ $fMeta['label'] }} ({{ $counts[$fKey] ?? 0 }})
                </a>
            @endforeach
        </div>

        <div class="space-y-5">
            @forelse($submissions as $item)
                @php
                    $statusBadge = match ($item->status) {
                        'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                        'needs_revision' => 'bg-amber-100 text-amber-800 border-amber-200',
                        'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
                        default => 'bg-sky-100 text-sky-800 border-sky-200',
                    };
                    $statusLabel = match ($item->status) {
                        'approved' => 'Disetujui & Tayang',
                        'needs_revision' => 'Perlu Revisi',
                        'rejected' => 'Ditolak',
                        default => 'Menunggu Review OMC',
                    };
                @endphp
                <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="space-y-1.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-black uppercase {{ $statusBadge }}">
                                    {{ $statusLabel }}
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[10px] font-bold uppercase">
                                    {{ str_replace('_', ' ', $item->type) }}
                                </span>
                                @if(! $item->is_official)
                                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-800 text-[10px] font-extrabold">
                                        Bukan Official (Kontribusi Komunitas)
                                    </span>
                                @endif
                            </div>
                            <h2 class="text-xl font-black text-[#052c24]">{{ $item->title['id'] ?? '-' }}</h2>
                            <p class="text-xs text-slate-500">
                                Penulis: <strong>{{ $item->author }}</strong>
                                @if(!empty($item->co_authors))
                                    · Kolaborator: <strong>{{ implode(', ', $item->co_authors) }}</strong>
                                @endif
                                @if($item->hub_source_ref)
                                    · Sumber Kegiatan/Project: <strong>{{ $item->hub_source_ref }}</strong>
                                @endif
                            </p>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            @if($item->status === 'approved')
                                <a href="{{ route('public.publications.show', $item->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-bold">
                                    Lihat di Publik ↗
                                </a>
                            @endif
                            <form action="{{ route('omc.review-hub.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus kiriman ini permanen dari OMC?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 text-rose-600 text-xs font-bold hover:bg-rose-50">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 text-xs text-slate-700 max-h-56 overflow-y-auto prose prose-sm max-w-none">
                        {!! $item->content['id'] ?? '' !!}
                    </div>

                    @if(!empty($item->revision_logs) || $item->reviewer_notes)
                        <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                            <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Riwayat Chat &amp; Revisi</p>
                            @if(!empty($item->revision_logs))
                                <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                    @foreach($item->revision_logs as $log)
                                        @php $isReviewer = ($log['role'] ?? '') === 'reviewer'; @endphp
                                        <div class="flex {{ $isReviewer ? 'justify-end' : 'justify-start' }}">
                                            <div class="max-w-[85%] rounded-2xl px-3.5 py-2 text-xs {{ $isReviewer ? 'bg-[#052c24] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                                                <div class="flex items-center justify-between gap-3 text-[10px] font-bold {{ $isReviewer ? 'text-[#BEF264]' : 'text-slate-500' }} mb-0.5">
                                                    <span>{{ $log['sender'] ?? 'Sistem' }}</span>
                                                    <span>{{ $log['at'] ?? '' }}</span>
                                                </div>
                                                <p class="leading-relaxed">{{ $log['message'] ?? '' }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($item->reviewer_notes)
                                <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-xs text-amber-900">
                                    <strong>Catatan Reviewer OMC:</strong> {{ $item->reviewer_notes }}
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 pt-2 border-t border-slate-100">
                        <form action="{{ route('omc.review-hub.approve', $item->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="reviewer_notes" placeholder="Catatan ACC (opsional)" class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-black uppercase hover:bg-emerald-900 shrink-0">
                                ACC &amp; Terbit
                            </button>
                        </form>

                        <form action="{{ route('omc.review-hub.revision', $item->id) }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="reviewer_notes" required placeholder="Alasan / poin revisi wajib diisi..." class="flex-1 rounded-xl border border-amber-300 px-3 py-2 text-xs">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-xs font-black uppercase hover:bg-amber-600 shrink-0">
                                Minta Revisi
                            </button>
                        </form>

                        <form action="{{ route('omc.review-hub.reject', $item->id) }}" method="POST" class="flex gap-2" onsubmit="return confirm('Tolak kiriman ini?')">
                            @csrf
                            <input type="text" name="reviewer_notes" placeholder="Alasan penolakan (opsional)" class="flex-1 rounded-xl border border-rose-200 px-3 py-2 text-xs">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-black uppercase hover:bg-rose-700 shrink-0">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center text-sm text-slate-500">
                    Belum ada kiriman berita atau artikel dari YOTA HUB.
                </div>
            @endforelse
        </div>

        <div>
            {{ $submissions->links() }}
        </div>

        @if(isset($scientificSubmissions) && $scientificSubmissions->isNotEmpty())
            <div class="pt-6 border-t border-slate-200 space-y-5">
                <h2 class="text-xl font-black text-[#052c24] uppercase tracking-tight">Antrean Kajian Ilmiah dari YOTA HUB ({{ $scientificSubmissions->count() }})</h2>
                @foreach($scientificSubmissions as $sci)
                    @php
                        $sciBadge = match ($sci->status) {
                            'approved' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'needs_revision' => 'bg-amber-100 text-amber-800 border-amber-200',
                            'rejected' => 'bg-rose-100 text-rose-800 border-rose-200',
                            default => 'bg-sky-100 text-sky-800 border-sky-200',
                        };
                    @endphp
                    <div class="bg-white rounded-3xl border border-emerald-200/80 p-6 shadow-xs space-y-4">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-black uppercase {{ $sciBadge }}">{{ $sci->status }}</span>
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-[#052c24] text-[10px] font-black uppercase">Kajian Ilmiah · IEEE</span>
                                </div>
                                <h3 class="text-xl font-black text-[#052c24]">{{ $sci->title['id'] ?? '-' }}</h3>
                                <p class="text-xs text-slate-500">
                                    Penulis: <strong>{{ $sci->hub_author_name ?? 'Peneliti YOTA HUB' }}</strong>
                                    @if(!empty($sci->co_authors))
                                        · Kolaborator: <strong>{{ implode(', ', $sci->co_authors) }}</strong>
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @if($sci->status === 'approved')
                                    <a href="{{ route('public.kajianilmiah.show', $sci->slug) }}" target="_blank" class="px-4 py-2 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-bold">
                                        Lihat Kajian ↗
                                    </a>
                                @endif
                                <form action="{{ route('omc.review-hub.scientific.destroy', $sci->id) }}" method="POST" onsubmit="return confirm('Hapus kajian ilmiah ini permanen dari OMC?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3.5 py-2 rounded-xl border border-rose-200 text-rose-600 text-xs font-bold hover:bg-rose-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4 text-xs text-slate-700 max-h-48 overflow-y-auto">
                            <strong>Abstrak:</strong> {!! $sci->abstract['id'] ?? '-' !!}
                        </div>

                        @if(!empty($sci->revision_logs) || $sci->reviewer_notes)
                            <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-2.5">
                                <p class="text-[10px] font-black uppercase tracking-widest text-slate-400">Riwayat Chat &amp; Revisi</p>
                                @if(!empty($sci->revision_logs))
                                    <div class="space-y-2 max-h-48 overflow-y-auto pr-1">
                                        @foreach($sci->revision_logs as $log)
                                            @php $isReviewer = ($log['role'] ?? '') === 'reviewer'; @endphp
                                            <div class="flex {{ $isReviewer ? 'justify-end' : 'justify-start' }}">
                                                <div class="max-w-[85%] rounded-2xl px-3.5 py-2 text-xs {{ $isReviewer ? 'bg-[#052c24] text-white' : 'bg-white border border-slate-200 text-slate-700' }}">
                                                    <div class="flex items-center justify-between gap-3 text-[10px] font-bold {{ $isReviewer ? 'text-[#BEF264]' : 'text-slate-500' }} mb-0.5">
                                                        <span>{{ $log['sender'] ?? 'Sistem' }}</span>
                                                        <span>{{ $log['at'] ?? '' }}</span>
                                                    </div>
                                                    <p class="leading-relaxed">{{ $log['message'] ?? '' }}</p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif($sci->reviewer_notes)
                                    <div class="rounded-xl bg-amber-50 border border-amber-200 px-3 py-2 text-xs text-amber-900">
                                        <strong>Catatan Reviewer OMC:</strong> {{ $sci->reviewer_notes }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 pt-2 border-t border-slate-100">
                            <form action="{{ route('omc.review-hub.scientific.approve', $sci->id) }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="reviewer_notes" placeholder="Catatan ACC (opsional)" class="flex-1 rounded-xl border border-slate-200 px-3 py-2 text-xs">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-[#052c24] text-[#BEF264] text-xs font-black uppercase shrink-0">ACC &amp; Terbit</button>
                            </form>
                            <form action="{{ route('omc.review-hub.scientific.revision', $sci->id) }}" method="POST" class="flex gap-2">
                                @csrf
                                <input type="text" name="reviewer_notes" required placeholder="Poin revisi wajib diisi..." class="flex-1 rounded-xl border border-amber-300 px-3 py-2 text-xs">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-amber-500 text-white text-xs font-black uppercase shrink-0">Minta Revisi</button>
                            </form>
                            <form action="{{ route('omc.review-hub.scientific.reject', $sci->id) }}" method="POST" class="flex gap-2" onsubmit="return confirm('Tolak kajian ilmiah ini?')">
                                @csrf
                                <input type="text" name="reviewer_notes" placeholder="Alasan penolakan (opsional)" class="flex-1 rounded-xl border border-rose-200 px-3 py-2 text-xs">
                                <button type="submit" class="px-4 py-2 rounded-xl bg-rose-600 text-white text-xs font-black uppercase shrink-0">Tolak</button>
                            </form>
                        </div>
                    </div>
                @endforeach
                @if(method_exists($scientificSubmissions, 'links') && $scientificSubmissions->hasPages())
                    <div class="pt-4">
                        {{ $scientificSubmissions->links() }}
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection
