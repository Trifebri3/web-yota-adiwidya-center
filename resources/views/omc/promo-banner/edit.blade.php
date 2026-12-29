<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Banner Promo Beranda — SIYOTA.OR.ID</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-[#F6F8F5] text-slate-900 min-h-screen">
    @php
        $isOmc = request()->routeIs('omc.*');
        $updateUrl = $isOmc ? route('omc.promo-banner.update') : route('admin.promo-banner.update');
        $backUrl = $isOmc ? route('omc.index') : route('admin.dashboard');
    @endphp

    <div class="bg-[#0D381E] text-white border-b-4 border-[#BEF264]">
        <div class="max-w-5xl mx-auto px-6 py-5 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs uppercase tracking-[0.18em] text-[#BEF264] font-semibold">SIYOTA.OR.ID · Kontrol Banner Iklan Kegiatan</p>
                <h1 class="text-2xl font-bold mt-1">Banner Promo Beranda</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ url('/') }}" target="_blank" class="px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-sm font-medium transition">
                    Lihat Beranda ↗
                </a>
                <a href="{{ $backUrl }}" class="px-4 py-2 rounded-xl bg-[#BEF264] text-[#0D381E] text-sm font-semibold hover:bg-white transition">
                    ← Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="max-w-5xl mx-auto px-6 py-8 space-y-6">
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ $updateUrl }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-6">
            @csrf

            {{-- Big ON/OFF Switch --}}
            <div class="flex flex-wrap items-center justify-between gap-4 p-4 rounded-2xl {{ $promo['is_active'] ? 'bg-emerald-50 border border-emerald-200' : 'bg-slate-100 border border-slate-200' }}">
                <div>
                    <p class="text-sm font-bold text-[#0D381E]">Status Tampil di Beranda</p>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Aktifkan untuk menampilkan banner promo kegiatan di halaman depan, atau matikan untuk menyembunyikannya sewaktu-waktu.
                    </p>
                </div>
                <label class="inline-flex items-center gap-3 cursor-pointer select-none">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" {{ $promo['is_active'] ? 'checked' : '' }}
                           class="w-5 h-5 rounded accent-[#144D29] cursor-pointer">
                    <span class="text-sm font-bold {{ $promo['is_active'] ? 'text-[#144D29]' : 'text-slate-500' }}">
                        {{ $promo['is_active'] ? 'AKTIF (Tampil)' : 'NONAKTIF (Disembunyikan)' }}
                    </span>
                </label>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Label Badge (Hijau Muda)</label>
                    <input type="text" name="badge" value="{{ old('badge', $promo['badge']) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Label Bidang / Tahun</label>
                    <input type="text" name="eyebrow" value="{{ old('eyebrow', $promo['eyebrow']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Judul Utama Banner</label>
                <input type="text" name="title" value="{{ old('title', $promo['title']) }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm font-semibold focus:border-[#144D29] focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Deskripsi Singkat</label>
                <textarea name="description" rows="3" required
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">{{ old('description', $promo['description']) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Teks Tombol Utama</label>
                    <input type="text" name="primary_label" value="{{ old('primary_label', $promo['primary_label']) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">URL Tombol Utama</label>
                    <input type="text" name="primary_url" value="{{ old('primary_url', $promo['primary_url']) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Teks Tombol Kedua (Opsional)</label>
                    <input type="text" name="secondary_label" value="{{ old('secondary_label', $promo['secondary_label']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">URL Tombol Kedua (Opsional)</label>
                    <input type="text" name="secondary_url" value="{{ old('secondary_url', $promo['secondary_url']) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-[#144D29] focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-center pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ganti Gambar Banner (Opsional, 16:9)</label>
                    <input type="file" name="image_file" accept="image/*"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-[#F2F5F0] file:text-[#144D29] file:font-semibold">
                </div>
                @if(!empty($promo['image']))
                <div class="rounded-xl overflow-hidden border border-slate-200 max-w-xs">
                    <img src="{{ asset('storage/' . $promo['image']) }}" alt="Preview Banner" class="w-full aspect-[16/9] object-cover">
                </div>
                @endif
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-[#144D29] hover:bg-[#0D381E] text-white text-sm font-bold shadow-sm transition">
                    Simpan Pengaturan Banner
                </button>
            </div>
        </form>
    </div>
</body>
</html>
