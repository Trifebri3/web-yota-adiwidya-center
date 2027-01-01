@extends('omc.layouts.app')

@section('content')
<div class="p-6 md:p-10 font-['Plus_Jakarta_Sans']" x-data="{ lang: 'id' }">

    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-3xl font-black text-[#052c24] tracking-tighter uppercase">Edit <span class="text-slate-300 italic-none">Partner Details</span></h1>
            <p class="text-slate-400 text-sm font-medium">Perbarui profil kolaborasi dan identitas visual mitra.</p>
        </div>
        <a href="{{ route('omc.partners.index') }}" class="text-slate-400 hover:text-[#052c24] font-black text-xs uppercase tracking-widest transition-all">
            ← Cancel & Back
        </a>
    </div>

    <form action="{{ route('omc.partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        @csrf
        @method('PUT')

        {{-- Kolom Kiri: Main Info --}}
        <div class="lg:col-span-8 space-y-6">

            {{-- Nama Mitra --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-4">Official Name</label>
                <input type="text" name="name" value="{{ old('name', $partner->name) }}" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold focus:ring-2 focus:ring-lime-500 transition-all">
            </div>

            {{-- Tab Switcher Deskripsi --}}
            <div class="flex bg-slate-100 p-1.5 rounded-2xl w-fit border border-slate-200">
                <button type="button" @click="lang = 'id'" :class="lang === 'id' ? 'bg-white text-[#052c24] shadow-sm' : 'text-slate-400'" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">Indonesia</button>
                <button type="button" @click="lang = 'en'" :class="lang === 'en' ? 'bg-white text-[#052c24] shadow-sm' : 'text-slate-400'" class="px-6 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest transition-all">English</button>
            </div>

            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <div x-show="lang === 'id'">
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Profil Singkat (ID)</label>
                    <textarea name="description_id" rows="4" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-medium focus:ring-2 focus:ring-lime-500 transition-all">{{ old('description_id', $partner->description['id'] ?? '') }}</textarea>
                </div>
                <div x-show="lang === 'en'" x-cloak>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Partner Profile (EN)</label>
                    <textarea name="description_en" rows="4" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-medium focus:ring-2 focus:ring-lime-500 transition-all">{{ old('description_en', $partner->description['en'] ?? '') }}</textarea>
                </div>
            </div>

            {{-- Link Website --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Website URL</label>
                <div class="flex items-center bg-slate-50 rounded-2xl px-6">
                    <span class="text-slate-300 text-sm font-bold pr-4 border-r border-slate-200">https://</span>
                    <input type="text" name="website_url" value="{{ old('website_url', $partner->website_url) }}" class="w-full bg-transparent border-none py-4 text-sm font-bold focus:ring-0" placeholder="www.partner.com">
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Identity & Status --}}
        <div class="lg:col-span-4 space-y-6">

            {{-- Logo Preview & Upload --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-6">Partner Logo</label>

                {{-- Logo Aktif --}}
                <div class="mb-6 p-4 bg-slate-50 rounded-3xl border border-slate-100 flex items-center justify-center h-32 overflow-hidden">
                    <img src="{{ asset('storage/' . $partner->logo) }}" class="max-h-full max-w-full object-contain">
                </div>

                <div class="relative group cursor-pointer border-2 border-dashed border-slate-200 rounded-[2rem] p-4 hover:border-lime-500 transition-all text-center">
                    <input type="file" name="logo" class="absolute inset-0 opacity-0 cursor-pointer">
                    <div class="py-6">
                        <svg class="w-8 h-8 text-slate-200 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-[8px] font-black text-slate-400 uppercase tracking-widest">Change Logo (Optional)</p>
                    </div>
                </div>
            </div>

            {{-- Category & Sorting --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm space-y-6">
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Peran / Kategori Mitra</label>
                    <select name="type" required class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-black text-[#052c24] focus:ring-2 focus:ring-lime-500 transition-all">
                        @foreach([
                            'Funding_Sponsor' => 'Funding & Sponsor (Keduanya)',
                            'Funding' => 'Pendanaan / Hibah (Funding Saja)',
                            'Sponsor' => 'Sponsor (Sponsor Saja)',
                            'Collaboration' => 'Mitra Kolaborasi Program',
                            'Support' => 'Mitra Pendukung & Teknis (Support)',
                            'Beneficiary' => 'Lembaga / Komunitas Penerima Manfaat',
                            'Government' => 'Pemerintah & Instansi',
                            'Academic' => 'Universitas & Lembaga Riset',
                            'Community' => 'Komunitas & Organisasi Pemuda',
                            'NGO' => 'NGO / Yayasan',
                            'Corporate' => 'Corporate / Swasta',
                        ] as $val => $label)
                            <option value="{{ $val }}" {{ old('type', $partner->type) == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Display Order</label>
                    <input type="number" name="order" value="{{ old('order', $partner->order) }}" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-bold">
                </div>
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-slate-400 mb-3">Tier / Border Kartu</label>
                    <select name="tier" class="w-full bg-slate-50 border-none rounded-2xl px-6 py-4 text-sm font-black text-[#052c24] focus:ring-2 focus:ring-lime-500 transition-all">
                        <option value="standard" {{ old('tier', $partner->tier ?? 'standard') === 'standard' ? 'selected' : '' }}>Mitra Reguler (Border Standar)</option>
                        <option value="strategic" {{ old('tier', $partner->tier) === 'strategic' ? 'selected' : '' }}>Mitra Strategis (Border Hijau &amp; Aksen)</option>
                        <option value="major_donor" {{ old('tier', $partner->tier) === 'major_donor' ? 'selected' : '' }}>Donor Utama / Besar (Border Emas)</option>
                    </select>
                </div>

                {{-- Toggle Pin --}}
                <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Pin di Posisi Teratas</label>
                    <input type="hidden" name="is_pinned" value="0">
                    <input type="checkbox" name="is_pinned" value="1" {{ ($partner->is_pinned ?? false) ? 'checked' : '' }} class="w-5 h-5 text-lime-500 rounded-md border-slate-200 focus:ring-lime-500">
                </div>

                {{-- Toggle Status --}}
                <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                    <label class="text-[10px] font-black uppercase tracking-widest text-slate-400">Active Status</label>
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ $partner->is_active ? 'checked' : '' }} class="w-5 h-5 text-lime-500 rounded-md border-slate-200 focus:ring-lime-500">
                </div>
            </div>

            {{-- Submit Action --}}
            <div class="space-y-4">
                <button type="submit" class="w-full bg-[#052c24] text-[#BEF264] py-6 rounded-[2.5rem] font-black text-xs uppercase tracking-[0.3em] hover:bg-lime-500 hover:text-[#052c24] transition-all shadow-xl shadow-[#052c24]/20 active:scale-95">
                    Update Partner
                </button>
            </div>
        </div>
    </form>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection
