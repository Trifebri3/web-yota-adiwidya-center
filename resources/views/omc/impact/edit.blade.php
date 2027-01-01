@extends('omc.layouts.app')

@section('content')
<div class="bg-white min-h-screen pt-32 pb-20 px-4 font-['Plus_Jakarta_Sans']" x-data="{ stats: @js($impact->stats_data ?? []) }">
    <form action="{{ route('omc.impact.update', $impact->id) }}" method="POST" enctype="multipart/form-data" class="max-w-5xl mx-auto">
        @csrf
        @method('PUT')

        <header class="flex items-center justify-between mb-12">
            <div>
                <a href="{{ route('omc.impact.index') }}" class="text-[10px] font-black uppercase text-slate-400 tracking-widest flex items-center gap-2 mb-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg> Back
                </a>
                <h1 class="text-4xl font-black uppercase tracking-tighter text-[#052c24]">Update <span class="text-blue-600">Impact</span></h1>
            </div>
            <button type="submit" class="bg-[#052c24] text-[#BEF264] px-10 py-5 rounded-[2rem] font-black uppercase text-xs tracking-[0.2em] shadow-xl">Update Report</button>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10 mb-10">
            <div class="bg-slate-50 p-8 rounded-[2.5rem] space-y-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Judul (Indonesia)</label>
                    <input type="text" name="title[id]" value="{{ $impact->title['id'] }}" class="w-full border-none bg-white rounded-xl p-4 shadow-sm">
                </div>
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Title (English)</label>
                    <input type="text" name="title[en]" value="{{ $impact->title['en'] }}" class="w-full border-none bg-white rounded-xl p-4 shadow-sm">
                </div>
            </div>

            <div class="bg-slate-50 p-8 rounded-[2.5rem] space-y-6">
                <div>
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">PDF Link</label>
                    <input type="url" name="pdf_path" value="{{ $impact->pdf_path }}" class="w-full border-none bg-white rounded-xl p-4 shadow-sm">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Category</label>
                        <select name="category" class="w-full border-none bg-white rounded-xl p-4 shadow-sm text-xs font-bold">
                            @foreach(['Youth Development', 'Community Empowerment', 'Environmental Conservation', 'Innovation & Research', 'Disaster Resilience', 'Knowledge, Publication & Advocacy', 'Program', 'Lingkungan', 'Buku'] as $cat)
                                <option value="{{ $cat }}" {{ $impact->category == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 mb-2 block">Publish Date</label>
                        <input type="date" name="published_at" value="{{ $impact->published_at->format('Y-m-d') }}" class="w-full border-none bg-white rounded-xl p-4 shadow-sm">
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[#052c24] p-8 sm:p-10 rounded-[3rem] text-white">
            <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-sm font-black uppercase tracking-[0.25em] text-[#BEF264]">Edit Angka Dampak (6 Pilar &amp; Multiplier Effect)</h3>
                    <p class="text-xs text-emerald-100/80 mt-1">Setiap angka otomatis dijumlahkan ke total pilar masing-masing di halaman utama dan /impact.</p>
                </div>
                <button type="button" @click="stats.push({pillar: 'community-empowerment', label_id: '', label_en: '', value: '', sub_id: '', sub_en: ''})" class="px-4 py-2 rounded-xl bg-[#BEF264] text-[#052c24] text-[11px] font-black uppercase tracking-wider">
                    + Tambah Angka
                </button>
            </div>
            <div class="space-y-4">
                <template x-for="(stat, index) in stats" :key="index">
                    <div class="grid grid-cols-1 md:grid-cols-6 gap-3 bg-white/10 p-5 rounded-2xl relative border border-white/15">
                        <div>
                            <label class="text-[9px] font-bold uppercase text-emerald-200 block mb-1">Angka</label>
                            <input type="text" x-model="stat.value" :name="`stats_data[${index}][value]`" placeholder="Mis. 250+" class="w-full bg-white text-[#052c24] font-bold border-none rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="text-[9px] font-bold uppercase text-emerald-200 block mb-1">Pilar YOTA</label>
                            <select x-model="stat.pillar" :name="`stats_data[${index}][pillar]`" class="w-full bg-white text-[#052c24] font-semibold border-none rounded-lg px-2.5 py-2 text-xs">
                                <option value="">Otomatis (dari label)</option>
                                <option value="youth-development">01 · Youth Development</option>
                                <option value="community-empowerment">02 · Community Empowerment</option>
                                <option value="environmental-conservation">03 · Environmental Conservation</option>
                                <option value="innovation-research">04 · Innovation &amp; Research</option>
                                <option value="disaster-resilience">05 · Disaster Resilience</option>
                                <option value="knowledge-publication">06 · Knowledge &amp; Advocacy</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[9px] font-bold uppercase text-emerald-200 block mb-1">Label (ID)</label>
                            <input type="text" x-model="stat.label_id" :name="`stats_data[${index}][label_id]`" placeholder="Mis. Penerima Manfaat" class="w-full bg-white/15 border-none rounded-lg px-3 py-2 text-white placeholder-emerald-200/60 text-sm">
                        </div>
                        <div>
                            <label class="text-[9px] font-bold uppercase text-emerald-200 block mb-1">Label (EN)</label>
                            <input type="text" x-model="stat.label_en" :name="`stats_data[${index}][label_en]`" placeholder="Beneficiaries" class="w-full bg-white/15 border-none rounded-lg px-3 py-2 text-white placeholder-emerald-200/60 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="text-[9px] font-bold uppercase text-emerald-200 block mb-1">Keterangan / Efek Pengganda</label>
                            <input type="text" x-model="stat.sub_id" :name="`stats_data[${index}][sub_id]`" placeholder="Mis. 1 desa penerima fasilitas pengelolaan sampah" class="w-full bg-white/15 border-none rounded-lg px-3 py-2 text-white placeholder-emerald-200/60 text-sm">
                        </div>

                        <button type="button" @click="stats.splice(index, 1)" class="absolute -right-2 -top-2 bg-white text-rose-600 rounded-full p-1 shadow-lg" aria-label="Hapus metrik">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
                <button type="button" @click="stats.push({pillar: 'community-empowerment', label_id: '', label_en: '', value: '', sub_id: '', sub_en: ''})" class="w-full py-4 border-2 border-dashed border-emerald-400/50 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-white hover:text-[#052c24] transition-all">
                    + Tambah Baris Statistik Baru
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
