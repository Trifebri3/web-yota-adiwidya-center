@extends('public.layouts.app')

@section('title', 'Struktur Tim & Pengurus — Yayasan Yota Wujudkan Asa | SIYOTA.OR.ID')

@section('content')
@include('public.components.page-hero', [
    'eyebrow' => 'Tentang Kami · Tim & Pengurus',
    'title' => 'Struktur Organisasi YOTA',
    'subtitle' => 'Mengenal lebih dekat jajaran pengurus, kepala bidang, dan penggerak di balik setiap program dan inisiatif Yayasan Yota Wujudkan Asa.',
    'breadcrumb' => 'Struktur Tim',
])

<section class="py-16 lg:py-24 bg-transparent font-['Plus_Jakarta_Sans']">
    <div class="max-w-7xl mx-auto px-6 lg:px-8">

        @include('partials.birthday_alert')

        {{-- Jajaran Pimpinan --}}
        @if($leaders->isNotEmpty())
        <div class="mb-20">
            <div class="flex items-center gap-4 mb-10">
                <h2 class="text-xl sm:text-2xl font-bold text-[#0D381E]">Dewan &amp; Pimpinan</h2>
                <div class="h-px flex-1 bg-slate-200/80"></div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($leaders as $leader)
                <a href="{{ url('/' . \Illuminate\Support\Str::slug($leader->name)) }}"
                   class="group bg-white/95 backdrop-blur-sm rounded-2xl p-7 border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-lg transition-all duration-300 text-center flex flex-col items-center">
                    <div class="relative mb-5">
                        <img src="{{ $leader->avatar ? asset('storage/'.$leader->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($leader->name).'&background=0D381E&color=BEF264' }}"
                             alt="{{ $leader->name }}"
                             class="w-32 h-32 rounded-2xl object-cover border-2 border-slate-100 shadow-sm group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <span class="inline-block px-3 py-1 rounded-full bg-[#F2F5F0] text-[#144D29] text-[11px] font-semibold mb-2">
                        {{ $leader->role->value }}
                    </span>
                    <h3 class="text-lg font-bold text-[#0D381E] group-hover:text-[#144D29] transition-colors">
                        {{ $leader->name }}
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $leader->nickname ?? 'Core Team' }}</p>
                    <span class="mt-4 text-xs font-semibold text-[#144D29] opacity-0 group-hover:opacity-100 transition-opacity">
                        Lihat Profil →
                    </span>
                </a>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Divisi & Tim Operasional --}}
        @foreach($divisions as $div)
        <div class="mb-16 last:mb-0">
            <div class="flex items-center gap-4 mb-8">
                <h2 class="text-xl font-bold text-[#0D381E]">{{ $div->name }}</h2>
                <div class="h-px flex-1 bg-slate-200/80"></div>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                @if($div->kabid)
                <a href="{{ url('/' . \Illuminate\Support\Str::slug($div->kabid->name)) }}"
                   class="group bg-white/95 rounded-2xl p-4 border border-[#144D29]/25 hover:border-[#144D29] hover:shadow-md transition-all">
                    <div class="aspect-square rounded-xl overflow-hidden bg-[#F2F5F0] mb-3.5">
                        <img src="{{ $div->kabid->avatar ? asset('storage/'.$div->kabid->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($div->kabid->name).'&background=144D29&color=ffffff' }}"
                             alt="{{ $div->kabid->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h4 class="font-bold text-[#0D381E] text-sm leading-snug group-hover:text-[#144D29]">{{ $div->kabid->name }}</h4>
                    <p class="text-[11px] font-semibold text-[#144D29] mt-0.5">Kepala Bidang</p>
                </a>
                @endif

                @foreach($div->members as $member)
                <a href="{{ url('/' . \Illuminate\Support\Str::slug($member->name)) }}"
                   class="group bg-white/90 rounded-2xl p-4 border border-slate-200/80 hover:border-[#144D29]/45 hover:shadow-md transition-all">
                    <div class="aspect-square rounded-xl overflow-hidden bg-[#F2F5F0] mb-3.5">
                        <img src="{{ $member->avatar ? asset('storage/'.$member->avatar) : 'https://ui-avatars.com/api/?name='.urlencode($member->name).'&background=F2F5F0&color=144D29' }}"
                             alt="{{ $member->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                    </div>
                    <h4 class="font-semibold text-slate-900 text-sm leading-snug group-hover:text-[#144D29]">{{ $member->name }}</h4>
                    <p class="text-[11px] text-slate-500 mt-0.5">Anggota</p>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach

    </div>
</section>
@endsection
