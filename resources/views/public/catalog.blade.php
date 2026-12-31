@extends('layouts.app')

@section('title', 'Katalog Layanan & Kisaran Tarif — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1200px] mx-auto px-6 py-12 space-y-8">
        <div class="space-y-1">
            <h1 class="font-heading font-bold text-[#0f172a] text-[32px] leading-[40px] tracking-[-0.25px]">
                Katalog Layanan &amp; Kisaran Tarif
            </h1>
            <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[22px] max-w-[600px]">
                Daftar kategori perbaikan perangkat elektronik beserta gejala umum. Semua penggantian sparepart original bergaransi hingga 1 tahun.
            </p>
        </div>

        {{-- Alert Catatan Penting (D-03) --}}
        <div class="bg-[#fffbeb] border border-[#fde68a] rounded-[12px] p-4 flex items-start gap-3">
            <span class="material-symbols-outlined text-[#b45309] text-[22px] mt-0.5">info</span>
            <div class="text-[13px] leading-[20px] text-[#92400e]">
                <strong class="block font-semibold">Catatan Penting:</strong>
                Tarif yang tertera merupakan kisaran estimasi awal. Biaya final ditetapkan setelah pemeriksaan menyeluruh oleh teknisi dan dikonfirmasi kepada Anda sebelum perbaikan dimulai.
            </div>
        </div>

        {{-- 6 Category Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($categories as $cat)
                <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-6 flex flex-col justify-between gap-5">
                    <div class="space-y-4">
                        <div class="w-12 h-12 rounded-[8px] bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[24px]">{{ $cat->icon_name }}</span>
                        </div>

                        <div class="space-y-1">
                            <h2 class="font-heading font-bold text-[#0f172a] text-[20px]">{{ $cat->name }}</h2>
                            <div class="font-mono font-bold text-[#0f4c81] text-[13px]">
                                Kisaran {{ $cat->formattedFullRange() }}
                            </div>
                        </div>

                        <ul class="space-y-2 pt-1">
                            @foreach (($cat->symptoms ?? []) as $symptom)
                                <li class="flex items-start gap-2 text-[13px] text-[#475569]">
                                    <img src="{{ asset('assets/figma/d0709821b040f329.svg') }}" alt="" class="w-4 h-4 mt-0.5 shrink-0">
                                    <span>{{ $symptom }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <a href="{{ route('booking.form', ['category' => $cat->slug]) }}"
                       class="w-full bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[13px] py-2.5 px-4 rounded-[8px] text-center transition-colors">
                        Booking Layanan Ini
                    </a>
                </article>
            @endforeach
        </div>
    </div>
@endsection
