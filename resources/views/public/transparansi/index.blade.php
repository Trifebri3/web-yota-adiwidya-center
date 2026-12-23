@extends('public.layouts.app')

@section('title', 'Transparansi Program & Dampak Lapangan | SIYOTA.org')

@section('content')
    <div class="pt-20">
        @include('public.components.yota-os-transparency-sync', ['osTransparency' => $osTransparency])

        @if(!empty($osTransparency['publicSites']))
            <section class="py-12 bg-white">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Peta Kegiatan &amp; Lokasi Implementasi Publik</h2>
                        <p class="text-sm text-slate-600 mt-1">
                            Titik lokasi implementasi yang telah diverifikasi persetujuan privasinya dari YOTA OS.
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($osTransparency['publicSites'] as $site)
                            <div class="rounded-2xl border border-slate-200/80 p-5 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-mono font-semibold text-[#144D29]">{{ $site['project_code'] }}</span>
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#144D29] text-[11px] font-semibold">
                                        {{ $site['status'] }}
                                    </span>
                                </div>
                                <h3 class="font-bold text-slate-900">{{ $site['name'] }}</h3>
                                <p class="text-xs text-slate-500">{{ $site['address'] }}</p>
                                <p class="text-xs text-slate-700 pt-1">
                                    <strong>Program:</strong> {{ $site['program_name'] ?? '-' }}
                                </p>
                                <p class="text-xs font-semibold text-[#144D29]">
                                    Penerima Manfaat: {{ $site['actual_beneficiaries'] }} / {{ $site['beneficiary_target'] }} jiwa
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
