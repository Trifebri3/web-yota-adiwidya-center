<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Terjadi Kendala') — SIYOTA.OR.ID</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes yotaMascotBob {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }
        .yota-mascot-bob { animation: yotaMascotBob 3.8s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-b from-[#FAFBF9] via-[#F4F8F3] to-[#ECF3EA] text-slate-900 flex flex-col justify-between antialiased">

    {{-- Minimal Header --}}
    <header class="w-full py-6 px-6 lg:px-8">
        <div class="max-w-5xl mx-auto flex items-center justify-between">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3">
                <img src="{{ asset('image/logo.png') }}" alt="Yayasan Yota Wujudkan Asa" class="h-9 w-auto">
            </a>
            <a href="{{ url('/') }}" class="text-sm font-semibold text-[#144D29] hover:text-[#0D381E] transition-colors">
                ← Beranda SIYOTA
            </a>
        </div>
    </header>

    {{-- Center Friendly Error Card (Tanpa Angka Error Teknis) --}}
    <main class="flex-1 flex items-center justify-center px-6 py-10">
        <div class="max-w-xl w-full bg-white/95 backdrop-blur-sm rounded-3xl border border-slate-200/80 shadow-lg p-8 sm:p-11 text-center">

            {{-- Maskot YOTA "Maaf ya!" --}}
            <div class="mx-auto w-44 h-44 sm:w-52 sm:h-52 rounded-3xl bg-[#F2F5F0] border border-emerald-900/10 flex items-center justify-center p-5 mb-7">
                <img src="{{ asset('noimage.svg') }}" alt="Maskot YOTA Adiwidya Center" class="w-full h-full object-contain yota-mascot-bob">
            </div>

            {{-- Label Status Ramah (Bukan Angka) --}}
            <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#F2F5F0] text-[#144D29] text-xs font-semibold mb-4">
                <span class="w-2 h-2 rounded-full bg-[#144D29]"></span>
                <span>@yield('badge', 'Pemberitahuan Layanan')</span>
            </span>

            {{-- Judul Jelas --}}
            <h1 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight leading-snug mb-3">
                @yield('heading')
            </h1>

            {{-- Keterangan Lengkap & Mudah Dipahami --}}
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed mb-8">
                @yield('description')
            </p>

            {{-- Tombol Aksi --}}
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#144D29] hover:bg-[#0D381E] text-white text-sm font-semibold transition-all shadow-sm">
                    <span>Kembali ke Beranda</span>
                </a>
                <button type="button"
                        onclick="window.history.length > 1 ? window.history.back() : window.location.href='{{ url('/') }}'"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-full bg-[#F2F5F0] hover:bg-slate-200/80 text-[#0D381E] text-sm font-semibold transition-all">
                    <span>Halaman Sebelumnya</span>
                </button>
            </div>

            <p class="mt-7 pt-5 border-t border-slate-100 text-xs text-slate-500">
                Butuh bantuan lebih lanjut? Hubungi kami di
                <a href="mailto:hello@siyota.or.id" class="font-semibold text-[#144D29] hover:underline">hello@siyota.or.id</a>
            </p>
        </div>
    </main>

    {{-- Minimal Footer --}}
    <footer class="py-6 text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} Yayasan Yota Wujudkan Asa · SIYOTA.OR.ID
    </footer>

</body>
</html>
