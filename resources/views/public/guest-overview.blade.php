@extends('layouts.app')

@section('title', 'Perbedaan Akses Mode Tamu & Pelanggan — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1200px] mx-auto px-6 py-12 space-y-8">
        <div class="space-y-1">
            <h1 class="font-heading font-bold text-[#0f172a] text-[32px] leading-[40px]">
                Perbedaan Akses Sebelum &amp; Sesudah Login
            </h1>
            <p class="text-[#475569] text-[14px]">
                Transparansi hak akses antara pengunjung tamu dan pelanggan terdaftar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            {{-- 1. Sebelum Login (Tamu) --}}
            <article class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">1. Sebelum Login (Tamu)</h2>
                        <span class="bg-[#f1f5f9] text-[#475569] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Aktif Saat Ini</span>
                    </div>
                    <ul class="space-y-2.5 text-[13px] text-[#334155]">
                        <li class="flex items-center gap-2">
                            <img src="{{ asset('assets/figma/53da9f3be05cf920.svg') }}" alt="" class="w-4 h-4">
                            <span>Lihat katalog &amp; kisaran tarif</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#991b1b]">
                            <img src="{{ asset('assets/figma/d42b4375d51cb0b0.svg') }}" alt="" class="w-4 h-4">
                            <span>Lacak status servis (wajib login)</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#991b1b]">
                            <img src="{{ asset('assets/figma/d42b4375d51cb0b0.svg') }}" alt="" class="w-4 h-4">
                            <span>Booking servis antar-jemput terkunci</span>
                        </li>
                        <li class="flex items-center gap-2 text-[#991b1b]">
                            <img src="{{ asset('assets/figma/d42b4375d51cb0b0.svg') }}" alt="" class="w-4 h-4">
                            <span>Riwayat servis &amp; garansi tidak tersimpan</span>
                        </li>
                    </ul>
                </div>
                <a href="{{ route('booking.index') }}"
                   class="w-full bg-white border border-[#cbd5e1] hover:border-[#0f4c81] text-[#0f172a] font-semibold text-[13px] py-2.5 px-4 rounded-[8px] text-center">
                    Lihat Gerbang Wajib Login
                </a>
            </article>

            {{-- 2. Pelanggan (Sudah Login) --}}
            <article class="bg-white border-2 border-[#0f4c81] rounded-[16px] p-6 flex flex-col justify-between gap-6">
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-heading font-bold text-[#0f4c81] text-[18px]">2. Pelanggan (Sudah Login)</h2>
                        <span class="bg-[#eff6ff] text-[#0f4c81] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Role: User</span>
                    </div>
                    <ul class="space-y-2.5 text-[13px] text-[#334155]">
                        <li class="flex items-center gap-2 font-medium">
                            <img src="{{ asset('assets/figma/53da9f3be05cf920.svg') }}" alt="" class="w-4 h-4">
                            <span>Formulir booking &amp; antar-jemput terbuka</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <img src="{{ asset('assets/figma/53da9f3be05cf920.svg') }}" alt="" class="w-4 h-4">
                            <span>Auto-fill alamat &amp; nomor WhatsApp</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <img src="{{ asset('assets/figma/53da9f3be05cf920.svg') }}" alt="" class="w-4 h-4">
                            <span>Lacak status servis via ID Booking</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <img src="{{ asset('assets/figma/53da9f3be05cf920.svg') }}" alt="" class="w-4 h-4">
                            <span>Sertifikat garansi digital s/d 1 tahun</span>
                        </li>
                    </ul>
                </div>
                <a href="{{ route('login') }}"
                   class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[13px] py-2.5 px-4 rounded-[8px] text-center">
                    Masuk sebagai Pelanggan
                </a>
            </article>
        </div>
    </div>
@endsection
