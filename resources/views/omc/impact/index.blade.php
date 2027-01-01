@extends('omc.layouts.app')

@section('content')
<div class="bg-white min-h-screen pt-32 px-4 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-4xl font-black uppercase tracking-tighter text-[#052c24]">Impact <span class="text-emerald-700">Statistics</span></h1>
                <p class="text-slate-500 font-medium">Kelola laporan dampak &amp; ubah angka yang otomatis dijumlahkan ke halaman publik.</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('public.impact.index') }}" target="_blank" class="px-6 py-4 rounded-2xl border border-slate-200 text-[#052c24] font-black text-xs uppercase tracking-widest hover:bg-slate-50 transition-all">
                    Lihat Publik (/impact) ↗
                </a>
                <a href="{{ route('omc.impact.create') }}" class="bg-[#052c24] text-[#BEF264] px-8 py-4 rounded-2xl font-black text-xs uppercase tracking-[0.2em] hover:bg-[#144D29] transition-all shadow-lg">
                    Buat Laporan Baru
                </a>
            </div>
        </div>

        {{-- Ringkasan Total yang Tampil di Publik (6 Pilar YOTA + YOTA OS) --}}
        <div class="mb-10 rounded-[2.5rem] bg-[#052c24] p-7 text-white">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-5">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[#BEF264]">Total Dampak Terpublikasi (6 Pilar + YOTA OS)</p>
                    <p class="text-xs text-emerald-100/80 mt-0.5">Angka di bawah ini adalah hasil penjumlahan otomatis seluruh laporan di tabel bawah. Klik "Ubah Angka" pada laporan untuk memperbarui.</p>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                @foreach($publicSummary as $item)
                    <div class="rounded-2xl bg-white/10 border border-white/10 px-4 py-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white truncate">{{ $item['label_id'] }}</p>
                            <p class="text-[10px] text-emerald-100/75 truncate mt-0.5">{{ $item['sub_id'] }}</p>
                        </div>
                        <span class="text-xl font-black text-[#BEF264] shrink-0">
                            {{ number_format($item['value'], 0, ',', '.') }}{{ $item['symbol'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-[3rem] border border-slate-100 shadow-2xl shadow-slate-200/50 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/50 border-b border-slate-100">
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-slate-400">Program & Kategori</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-slate-400">Ringkasan Dampak</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-slate-400">Dokumen</th>
                        <th class="px-8 py-6 text-[10px] font-black uppercase tracking-widest text-slate-400 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($reports as $report)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-8 py-6">
                            <p class="font-bold text-[#052c24] text-lg mb-1">{{ $report->title['id'] }}</p>
                            <span class="text-[10px] font-black uppercase tracking-widest text-blue-500 bg-blue-50 px-3 py-1 rounded-full">
                                {{ $report->category }}
                            </span>
                        </td>
                        <td class="px-8 py-6">
                            <div class="flex flex-wrap gap-2">
                                @if($report->stats_data)
                                    @foreach(array_slice($report->stats_data, 0, 3) as $stat)
                                        <div class="bg-slate-100 px-3 py-1 rounded-lg">
                                            <span class="font-black text-[#052c24] text-xs">{{ $stat['value'] }}</span>
                                            <span class="text-[9px] text-slate-400 uppercase font-bold">{{ $stat['label_id'] }}</span>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            @if($report->pdf_path)
                                <a href="{{ $report->pdf_path }}" target="_blank" class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-widest text-slate-400 hover:text-blue-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                    View PDF
                                </a>
                            @endif
                        </td>
                        <td class="px-8 py-6 text-center">
                            <div class="flex items-center justify-center gap-2">
                                <a href="{{ route('omc.impact.edit', $report->id) }}" class="px-4 py-2.5 bg-[#052c24] text-[#BEF264] rounded-xl text-[10px] font-black uppercase tracking-wider hover:bg-[#144D29] transition-all whitespace-nowrap">
                                    Ubah Angka
                                </a>
                                <form action="{{ route('omc.impact.destroy', $report->id) }}" method="POST" onsubmit="return confirm('Data dampak akan dihapus permanen?')">
                                    @csrf @method('DELETE')
                                    <button class="p-3 bg-slate-50 text-slate-400 rounded-2xl group-hover:bg-red-600 group-hover:text-white transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-8">
                {{ $reports->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
