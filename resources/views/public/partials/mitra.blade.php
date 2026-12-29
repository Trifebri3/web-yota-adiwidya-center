@php
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $lang = app()->getLocale();
    $disk = Storage::disk('public');

    // 1. Ambil partner aktif dari database yang file logonya benar-benar ada
    $partnerItems = collect();
    $seenLogos = [];

    try {
        $dbPartners = \App\Models\Partner::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        foreach ($dbPartners as $p) {
            $clean = ltrim((string) $p->logo, '/');
            $clean = preg_replace('#^(storage/|public/)#', '', $clean);
            if ($clean && !Str::contains($clean, '/') && $disk->exists('partners/' . $clean)) {
                $clean = 'partners/' . $clean;
            }
            if ($clean && $disk->exists($clean)) {
                $partnerItems->push([
                    'name' => $p->name ?: 'Mitra YOTA',
                    'logo_url' => asset('storage/' . $clean),
                    'url' => $p->website_url,
                ]);
                $seenLogos[$clean] = true;
            }
        }
    } catch (\Throwable $e) {
        // Fallback ke file fisik di storage/app/public/partners
    }

    // 2. Auto-sinkron file logo fisik yang ada di storage/app/public/partners agar semua logo pasti tampil
    $partnersDir = storage_path('app/public/partners');
    if (File::isDirectory($partnersDir)) {
        $validExts = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        $files = collect(File::files($partnersDir))
            ->filter(fn ($f) => in_array(strtolower($f->getExtension()), $validExts, true))
            ->sortBy(fn ($f) => $f->getFilename());

        $idx = $partnerItems->count() + 1;
        foreach ($files as $file) {
            $rel = 'partners/' . $file->getFilename();
            if (!isset($seenLogos[$rel])) {
                $partnerItems->push([
                    'name' => 'Mitra Strategis YOTA ' . str_pad((string) $idx, 2, '0', STR_PAD_LEFT),
                    'logo_url' => asset('storage/' . $rel),
                    'url' => null,
                ]);
                $seenLogos[$rel] = true;
                $idx++;
            }
        }
    }
@endphp

@if($partnerItems->isNotEmpty())
<section class="bg-white/85 backdrop-blur-sm py-16 border-t border-slate-200/70 overflow-hidden font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 mb-10 text-center">
        <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#144D29]/10 text-[#144D29] mb-3">
            {{ $lang == 'id' ? 'Jejaring Kolaborasi' : 'Collaboration Network' }}
        </span>
        <h2 class="text-xl sm:text-2xl font-bold text-[#0D381E] tracking-tight">
            {{ $lang == 'id' ? 'Dipercaya oleh Mitra Strategis, Kampus & Komunitas' : 'Trusted by Strategic Partners, Universities & Communities' }}
        </h2>
    </div>

    <div class="relative flex overflow-x-hidden group py-2">
        {{-- Marquee Track 1 --}}
        <div class="flex animate-marquee whitespace-nowrap items-center gap-6 pr-6">
            @foreach($partnerItems as $partner)
                <div class="shrink-0 flex items-center justify-center w-44 h-24 px-5 py-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#144D29]/30 transition-all duration-300">
                    @if(!empty($partner['url']))
                        <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-full h-full">
                            <img src="{{ $partner['logo_url'] }}"
                                 alt="{{ $partner['name'] }}"
                                 title="{{ $partner['name'] }}"
                                 data-no-mascot-fallback="1"
                                 loading="lazy"
                                 class="max-h-14 max-w-[136px] object-contain opacity-90 hover:opacity-100 transition-opacity">
                        </a>
                    @else
                        <img src="{{ $partner['logo_url'] }}"
                             alt="{{ $partner['name'] }}"
                             title="{{ $partner['name'] }}"
                             data-no-mascot-fallback="1"
                             loading="lazy"
                             class="max-h-14 max-w-[136px] object-contain opacity-90 hover:opacity-100 transition-opacity">
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Marquee Track 2 (Duplicate untuk seamless infinite loop) --}}
        <div class="flex animate-marquee whitespace-nowrap items-center gap-6 pr-6" aria-hidden="true">
            @foreach($partnerItems as $partner)
                <div class="shrink-0 flex items-center justify-center w-44 h-24 px-5 py-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-xs hover:shadow-md hover:border-[#144D29]/30 transition-all duration-300">
                    <img src="{{ $partner['logo_url'] }}"
                         alt="{{ $partner['name'] }}"
                         title="{{ $partner['name'] }}"
                         data-no-mascot-fallback="1"
                         loading="lazy"
                         class="max-h-14 max-w-[136px] object-contain opacity-90 hover:opacity-100 transition-opacity">
                </div>
            @endforeach
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 lg:px-8 mt-10">
        <div class="flex items-center justify-center gap-3 pt-6 border-t border-slate-200/60">
            <img src="{{ asset('image/yota3.png') }}" alt="YOTA" class="w-5 h-5 opacity-60">
            <p class="text-slate-500 text-xs font-medium tracking-wide">
                {{ $lang == 'id' ? 'Bersama membangun ketangguhan masyarakat dari akar rumput' : 'Building community resilience from the ground up together' }}
            </p>
        </div>
    </div>
</section>

<style>
    @keyframes yotaPartnerMarquee {
        0% { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }
    .animate-marquee {
        animation: yotaPartnerMarquee 45s linear infinite;
    }
    .group:hover .animate-marquee {
        animation-play-state: paused;
    }
</style>
@endif
