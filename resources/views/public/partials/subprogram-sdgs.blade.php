@php
    $sdgCatalog = [
        4  => ['img' => 'image/sdgs/sdg-4.png',  'title' => 'SDG 4 · Pendidikan Berkualitas & Literasi Digital'],
        9  => ['img' => 'image/sdgs/sdg-9.png',  'title' => 'SDG 9 · Inovasi & Infrastruktur Digital'],
        11 => ['img' => 'image/sdgs/sdg-11.png', 'title' => 'SDG 11 · Komunitas & Desa Berkelanjutan'],
        13 => ['img' => 'image/sdgs/sdg-13.png', 'title' => 'SDG 13 · Penanganan Perubahan Iklim'],
        15 => ['img' => 'image/sdgs/sdg-15.png', 'title' => 'SDG 15 · Ekosistem Daratan, Hutan & Biodiversitas'],
        17 => ['img' => 'image/sdgs/sdg-17.png', 'title' => 'SDG 17 · Kemitraan untuk Mencapai Tujuan'],
    ];
    $selectedSdgs = $sdgs ?? [11, 13, 15, 17];
@endphp

<section class="py-12 bg-white border-t border-slate-200/80 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="max-w-xl">
                <span class="text-[11px] font-black uppercase tracking-widest text-emerald-700">Kontribusi Tujuan Pembangunan Berkelanjutan</span>
                <h2 class="text-xl sm:text-2xl font-black text-[#052c24] mt-1">Keselarasan dengan SDGs</h2>
                <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                    Setiap inisiatif di bawah The Community Space berkontribusi langsung terhadap target pencapaian Sustainable Development Goals (SDGs).
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                @foreach($selectedSdgs as $num)
                    @if(isset($sdgCatalog[$num]))
                        <a href="{{ url('/sdgs') }}" title="{{ $sdgCatalog[$num]['title'] }}"
                           class="group flex items-center gap-2.5 rounded-2xl bg-[#F4F6F4] border border-slate-200/80 p-2 pr-3.5 hover:border-[#144D29] hover:shadow-sm transition">
                            <img src="{{ asset($sdgCatalog[$num]['img']) }}" alt="{{ $sdgCatalog[$num]['title'] }}" class="w-12 h-12 rounded-xl object-contain shrink-0 group-hover:scale-105 transition-transform">
                            <span class="text-[11px] font-extrabold text-[#052c24] max-w-[130px] leading-tight">{{ $sdgCatalog[$num]['title'] }}</span>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
</section>
