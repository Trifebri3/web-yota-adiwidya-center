@extends('omc.layouts.app')

@section('content')
<div class="bg-white min-h-screen pt-32 pb-20 px-4 font-['Plus_Jakarta_Sans']">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <h1 class="text-4xl font-black uppercase tracking-tighter text-[#052c24]">Impact <span class="text-emerald-700">Statistics</span></h1>
                <p class="text-slate-500 font-medium">Ubah langsung angka 6 Pilar YOTA yang tampil di beranda &amp; halaman publik /impact.</p>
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

        @if(session('success'))
            <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 px-5 py-4 text-sm font-bold text-[#052c24]">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('omc.impact.update-pillars') }}" method="POST" class="rounded-[2.5rem] bg-[#052c24] p-7 sm:p-10 text-white shadow-2xl">
            @csrf
            <div class="flex flex-wrap items-center justify-between gap-4 mb-7">
                <div>
                    <p class="text-[10px] font-black uppercase tracking-[0.25em] text-[#BEF264]">Editor Angka Publik (6 Pilar + YOTA OS)</p>
                    <p class="text-xs text-emerald-100/80 mt-1">Ubah angka di bawah lalu klik Simpan untuk memperbarui tampilan publik secara langsung.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button type="submit" name="reset_auto" value="1" class="px-4 py-3 rounded-xl border border-white/25 text-white text-[11px] font-bold hover:bg-white/10 transition">
                        Reset Otomatis (OS + Laporan)
                    </button>
                    <button type="submit" class="px-6 py-3 rounded-xl bg-[#BEF264] text-[#052c24] text-xs font-black uppercase tracking-wider hover:bg-lime-300 transition shadow-lg">
                        Simpan &amp; Ubah ke Publik
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach($publicSummary as $key => $item)
                    <div class="rounded-2xl bg-white/10 border border-white/15 p-5 flex flex-col justify-between gap-3">
                        <div>
                            <p class="text-sm font-black text-white">{{ $item['label_id'] }}</p>
                            <p class="text-xs text-emerald-100/75 mt-1">{{ $item['sub_id'] }}</p>
                        </div>
                        <div class="flex items-center gap-3 pt-2">
                            <label for="pillar_{{ $key }}" class="text-[10px] font-bold uppercase tracking-wider text-[#BEF264] shrink-0">Total Angka</label>
                            <input
                                id="pillar_{{ $key }}"
                                type="number"
                                min="0"
                                step="1"
                                name="pillars[{{ $key }}]"
                                value="{{ (int) round((float) $item['value']) }}"
                                class="w-full rounded-xl bg-white text-[#052c24] font-black text-lg px-4 py-2.5 border-none focus:ring-2 focus:ring-[#BEF264]"
                            />
                        </div>
                    </div>
                @endforeach
            </div>
        </form>
    </div>
</div>
@endsection
