@php
    use Illuminate\Support\Facades\File;
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $lang = app()->getLocale();
    $disk = Storage::disk('public');

    $roleMeta = [
        'funding' => [
            'id' => 'Pendanaan & Sponsor',
            'en' => 'Funding & Sponsors',
            'badge' => 'bg-amber-50 text-amber-800 border-amber-200',
        ],
        'collaboration' => [
            'id' => 'Kolaborasi Program',
            'en' => 'Program Collaboration',
            'badge' => 'bg-emerald-50 text-[#144D29] border-emerald-200',
        ],
        'support' => [
            'id' => 'Pendukung & Teknis',
            'en' => 'Support & Technical',
            'badge' => 'bg-sky-50 text-sky-800 border-sky-200',
        ],
        'institution' => [
            'id' => 'Pemerintah & Akademisi',
            'en' => 'Government & Academic',
            'badge' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
        ],
        'community' => [
            'id' => 'Komunitas & Jejaring',
            'en' => 'Communities & Youth',
            'badge' => 'bg-slate-100 text-slate-700 border-slate-200',
        ],
    ];

    $mapRole = static function (?string $rawType): string {
        $t = strtolower(trim((string) $rawType));
        return match ($t) {
            'funding', 'sponsor', 'donor', 'corporate' => 'funding',
            'collaboration', 'ngo' => 'collaboration',
            'support', 'technical', 'media' => 'support',
            'government', 'academic', 'university' => 'institution',
            default => 'community',
        };
    };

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
                $roleKey = $mapRole($p->type);
                $partnerItems->push([
                    'name' => $p->name ?: 'Mitra YOTA',
                    'logo_url' => asset('storage/' . $clean),
                    'url' => $p->website_url,
                    'role_key' => $roleKey,
                    'role_label' => $roleMeta[$roleKey][$lang] ?? $roleMeta[$roleKey]['id'],
                    'badge_cls' => $roleMeta[$roleKey]['badge'],
                ]);
                $seenLogos[$clean] = true;
            }
        }
    } catch (\Throwable $e) {
    }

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
                    'name' => 'Mitra YOTA ' . str_pad((string) $idx, 2, '0', STR_PAD_LEFT),
                    'logo_url' => asset('storage/' . $rel),
                    'url' => null,
                    'role_key' => 'collaboration',
                    'role_label' => $roleMeta['collaboration'][$lang] ?? $roleMeta['collaboration']['id'],
                    'badge_cls' => $roleMeta['collaboration']['badge'],
                ]);
                $seenLogos[$rel] = true;
                $idx++;
            }
        }
    }

    $availableRoles = collect($roleMeta)->filter(
        fn ($meta, $key) => $partnerItems->contains('role_key', $key)
    );
@endphp

@if($partnerItems->isNotEmpty())
<section class="bg-white/85 backdrop-blur-sm py-16 border-t border-slate-200/70 font-['Plus_Jakarta_Sans']" x-data="{ roleFilter: 'all' }">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="text-center mb-8">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold bg-[#144D29]/10 text-[#144D29] mb-3">
                {{ $lang == 'id' ? 'Jejaring Kolaborasi & Dukungan' : 'Collaboration & Support Network' }}
            </span>
            <h2 class="text-xl sm:text-2xl font-bold text-[#0D381E] tracking-tight">
                {{ $lang == 'id' ? 'Mitra Kolaborasi, Pendanaan, Dukungan & Komunitas' : 'Funding, Collaboration, Support & Community Partners' }}
            </h2>
        </div>

        {{-- Filter Peran Mitra --}}
        <div class="flex flex-wrap items-center justify-center gap-2 mb-10">
            <button type="button" @click="roleFilter = 'all'"
                    :class="roleFilter === 'all' ? 'bg-[#144D29] text-white border-[#144D29]' : 'bg-white text-slate-600 border-slate-200 hover:border-[#144D29]'"
                    class="px-4 py-2 rounded-full border text-xs font-bold transition">
                {{ $lang == 'id' ? 'Semua Mitra' : 'All Partners' }} ({{ $partnerItems->count() }})
            </button>
            @foreach($availableRoles as $key => $meta)
                <button type="button" @click="roleFilter = '{{ $key }}'"
                        :class="roleFilter === '{{ $key }}' ? 'bg-[#144D29] text-white border-[#144D29]' : 'bg-white text-slate-600 border-slate-200 hover:border-[#144D29]'"
                        class="px-4 py-2 rounded-full border text-xs font-bold transition">
                    {{ $meta[$lang] ?? $meta['id'] }} ({{ $partnerItems->where('role_key', $key)->count() }})
                </button>
            @endforeach
        </div>

        {{-- Grid Mitra Terkelompok & Jelas Perannya --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4">
            @foreach($partnerItems as $partner)
                <div x-show="roleFilter === 'all' || roleFilter === '{{ $partner['role_key'] }}'"
                     x-transition
                     class="rounded-2xl bg-white border border-slate-200/80 p-4 flex flex-col items-center justify-between gap-3 shadow-xs hover:shadow-md hover:border-[#144D29]/40 transition">
                    <span class="px-2.5 py-0.5 rounded-full border text-[10px] font-bold {{ $partner['badge_cls'] }}">
                        {{ $partner['role_label'] }}
                    </span>
                    <div class="h-16 w-full flex items-center justify-center px-2">
                        @if(!empty($partner['url']))
                            <a href="{{ $partner['url'] }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-full h-full">
                                <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['name'] }}" data-no-mascot-fallback="1" loading="lazy" class="max-h-14 max-w-full object-contain" />
                            </a>
                        @else
                            <img src="{{ $partner['logo_url'] }}" alt="{{ $partner['name'] }}" data-no-mascot-fallback="1" loading="lazy" class="max-h-14 max-w-full object-contain" />
                        @endif
                    </div>
                    <p class="text-[11px] font-bold text-[#0D381E] text-center line-clamp-1">{{ $partner['name'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-center gap-3 pt-8 mt-10 border-t border-slate-200/60">
            <img src="{{ asset('image/yota3.png') }}" alt="YOTA" class="w-5 h-5 opacity-60">
            <p class="text-slate-500 text-xs font-medium tracking-wide">
                {{ $lang == 'id' ? 'Bersama membangun ketangguhan masyarakat dari akar rumput' : 'Building community resilience from the ground up together' }}
            </p>
        </div>
    </div>
</section>
@endif
