@extends('public.layouts.app')
@section('title', 'Visi & Misi — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Tentang Kami · Arah Strategis',
    'title' => __('vision.title') ?: 'Visi & Misi Yayasan',
    'subtitle' => __('vision.subtitle') ?: 'Arah jangka panjang Yayasan Yota Wujudkan Asa dalam membangun ketangguhan masyarakat dari akar rumput.',
    'breadcrumb' => 'Visi & Misi',
])

{{-- 1. VISI UTAMA (Editorial Statement Card) --}}
<section class="py-16 lg:py-20 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="bg-white/95 backdrop-blur-sm rounded-3xl border border-slate-200/80 shadow-sm p-8 sm:p-12 lg:p-14 mb-16 relative overflow-hidden">
            <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#144D29]"></div>
            <div class="max-w-4xl pl-2">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-3">
                    {{ __('vision.vision_label') ?: 'Visi Kami' }}
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0D381E] leading-[1.25] tracking-tight">
                    {{ __('vision.vision_text') }}
                </h2>
            </div>
        </div>

        {{-- 2. MISI STRATEGIS --}}
        <div class="mb-20">
            <div class="max-w-2xl mb-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">Misi Kami</p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] tracking-tight">
                    Langkah strategis mewujudkan misi yayasan
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach(__('vision.missions') as $index => $mission)
                <article class="bg-white/95 backdrop-blur-sm rounded-2xl p-7 border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-md transition-all flex items-start gap-5">
                    <span class="w-10 h-10 shrink-0 rounded-xl bg-[#F2F5F0] text-[#144D29] font-mono text-sm font-bold flex items-center justify-center">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <div>
                        <h3 class="text-lg font-bold text-[#0D381E] leading-snug mb-2">
                            {{ $mission['title'] }}
                        </h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $mission['desc'] }}
                        </p>
                    </div>
                </article>
                @endforeach
            </div>
        </div>

        {{-- 3. NILAI-NILAI INTI (Deep Forest YOTA Band) --}}
        <div class="bg-[#0D381E] text-white rounded-3xl p-8 sm:p-12 lg:p-14 border border-[#144D29] relative overflow-hidden">
            <div class="max-w-2xl mb-10">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#BEF264] mb-2">
                    {{ __('vision.values_label') ?: 'Nilai Inti Organisasi' }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">
                    Prinsip yang memandu setiap langkah YOTA
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(__('vision.values') as $name => $desc)
                <div class="bg-white/5 border border-white/10 rounded-2xl p-6 hover:bg-white/10 transition-colors">
                    <div class="w-8 h-8 rounded-lg bg-[#BEF264]/15 text-[#BEF264] flex items-center justify-center mb-4">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-white mb-2">{{ $name }}</h3>
                    <p class="text-xs text-slate-300 leading-relaxed">{{ $desc }}</p>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</section>

{{-- 4. TUJUAN & EVOLUSI KELEMBAGAAN --}}
<section class="py-16 lg:py-20 bg-white/75 backdrop-blur-sm border-y border-slate-200/60 font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="grid lg:grid-cols-12 gap-10 items-start mb-14">
            <div class="lg:col-span-5">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    {{ __('purpose.tagline') ?: 'Tujuan Kelembagaan' }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-bold text-[#0D381E] leading-tight tracking-tight">
                    {{ __('purpose.evolution_title') }}
                </h2>
            </div>
            <div class="lg:col-span-7">
                <div class="p-6 sm:p-8 bg-[#F6F8F5] rounded-2xl border-l-4 border-[#144D29]">
                    <p class="text-sm sm:text-base text-slate-700 leading-relaxed">
                        {!! __('purpose.evolution_desc') !!}
                    </p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach(__('purpose.items') as $number => $item)
            <article class="bg-white rounded-2xl p-7 border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-md transition-all">
                <span class="inline-block font-mono text-xs font-bold text-[#144D29] bg-[#F2F5F0] px-2.5 py-1 rounded-md mb-4">
                    {{ $number }}
                </span>
                <h3 class="text-lg font-bold text-[#0D381E] mb-2.5 leading-snug">
                    {{ $item['title'] }}
                </h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    {{ $item['desc'] }}
                </p>
            </article>
            @endforeach
        </div>

    </div>
</section>

{{-- 5. PENDEKATAN & CARA KERJA YOTA --}}
<section class="py-16 lg:py-24 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
            <div class="max-w-2xl">
                <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">
                    {{ __('approach.tagline') ?: 'Metodologi Kerja' }}
                </p>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-[#0D381E] leading-tight tracking-tight">
                    {{ __('approach.title') }} {{ __('approach.title_accent') }}
                </h2>
            </div>
            <p class="max-w-md text-sm text-slate-600 leading-relaxed lg:border-l lg:border-slate-200 lg:pl-6">
                {{ __('approach.subtitle') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">
            @foreach(__('approach.steps') as $num => $step)
            <div class="bg-white/95 backdrop-blur-sm rounded-2xl p-6 border border-slate-200/80 hover:border-[#144D29]/45 transition-all">
                <span class="text-2xl font-mono font-bold text-[#144D29]/35 block mb-4">{{ $num }}</span>
                <h3 class="text-base font-bold text-[#0D381E] mb-2">{{ $step['label'] }}</h3>
                <p class="text-xs text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
            </div>
            @endforeach
        </div>

        {{-- Prinsip Kerja --}}
        <div class="bg-white/95 backdrop-blur-sm rounded-3xl p-8 sm:p-10 border border-slate-200/80 shadow-sm">
            <div class="grid lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-[#144D29] mb-2">Filosofi Kerja</p>
                    <h3 class="text-xl sm:text-2xl font-bold text-[#0D381E] leading-snug mb-2">
                        {{ __('approach.philosophy_title') }}
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Prinsip kerja yang memastikan setiap inisiatif berakar kuat di masyarakat dan membawa dampak nyata.
                    </p>
                </div>
                <div class="lg:col-span-8 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach(__('approach.principles') as $key => $val)
                    <div class="p-5 rounded-2xl bg-[#F6F8F5] border border-slate-200/70">
                        <h4 class="text-base font-bold text-[#0D381E] mb-1.5">{{ $key }}</h4>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ $val }}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
