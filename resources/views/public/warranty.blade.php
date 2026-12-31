@extends('layouts.app')

@section('title', 'Ketentuan Garansi & Alur Antar-Jemput — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-12 space-y-10">
        <div class="space-y-2">
            <h1 class="font-heading font-bold text-[#0f172a] text-[28px] sm:text-[32px] leading-[36px] sm:leading-[40px] tracking-[-0.25px]">
                Ketentuan Garansi &amp; Alur Antar-Jemput
            </h1>
            <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[22px] max-w-[600px]">
                Perlindungan untuk setiap komponen original yang diganti, serta mekanisme penjemputan unit yang aman dari pintu rumah Anda.
            </p>
        </div>

        {{-- Section 1: Ketentuan Garansi --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-7 space-y-4">
                <h2 class="font-heading font-bold text-[#0f172a] text-[20px] sm:text-[24px] leading-[30px] sm:leading-[32px] tracking-[-0.15px]">
                    1. Ketentuan Garansi Resmi Hingga 1 Tahun
                </h2>

                <p class="text-[#475569] text-[14px] leading-[22px]">
                    {{ $warrantyNotes }}
                </p>

                <div class="divide-y divide-[#e2e8f0] border-t border-[#e2e8f0]">
                    <div class="py-3.5 space-y-1">
                        <h3 class="font-heading font-semibold text-[#0f172a] text-[15px]">Cakupan Garansi</h3>
                        <p class="text-[#475569] text-[12px] leading-[18px]">
                            Berlaku untuk kerusakan komponen yang sama dan malfungsi pemasangan teknis tanpa biaya jasa tambahan.
                        </p>
                    </div>
                    <div class="py-3.5 space-y-1">
                        <h3 class="font-heading font-semibold text-[#0f172a] text-[15px]">Syarat Klaim</h3>
                        <p class="text-[#475569] text-[12px] leading-[18px]">
                            Cukup tunjukkan ID Booking pada nota servis Anda dan pastikan segel garansi unit tidak rusak.
                        </p>
                    </div>
                </div>

                <p class="text-[12px] text-[#64748b] inline-flex items-center gap-1.5 pt-1">
                    <span class="material-symbols-outlined text-[16px] text-[#0B4A82]">verified</span>
                    Disetujui pemilik: Bapak Syahri Surya
                </p>
            </div>

            <div class="lg:col-span-5 bg-[#f8fafc] rounded-[12px] p-5 sm:p-6 space-y-4">
                <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Langkah Klaim Garansi</h3>
                <ol class="space-y-4">
                    @foreach ([
                        'Hubungi WhatsApp 0857-2362-1482 dengan menyertakan ID Booking.',
                        'Tim kami memverifikasi riwayat sparepart dan masa berlaku garansi.',
                        'Unit dijadwalkan untuk pengecekan ulang prioritas tanpa biaya jasa.',
                    ] as $i => $step)
                        <li class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-[#0B4A82] text-white font-semibold text-[11px] flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                            <span class="text-[#334155] text-[13px] leading-[20px]">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- Section 2: Antar-Jemput --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-8 space-y-8">
            <div class="space-y-1">
                <h2 class="font-heading font-bold text-[#0f172a] text-[20px] sm:text-[24px] leading-[30px] sm:leading-[32px] tracking-[-0.15px]">
                    2. Mekanisme Layanan Antar-Jemput
                </h2>
                <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[22px]">
                    Lima tahapan dari penjemputan unit sampai kembali berfungsi di lokasi Anda.
                </p>
                <p class="text-[12px] text-[#64748b] inline-flex items-center gap-1.5 pt-1">
                    <span class="material-symbols-outlined text-[16px]">location_on</span>
                    Area layanan: {{ $serviceArea }}
                </p>
            </div>

            {{-- Connected timeline --}}
            <ol class="relative space-y-6 lg:grid lg:grid-cols-5 lg:gap-4 lg:space-y-0">
                <span class="absolute left-[17px] top-3 bottom-3 w-px bg-[#e2e8f0] lg:hidden" aria-hidden="true"></span>
                <span class="hidden lg:block absolute left-[10%] right-[10%] top-[17px] h-px bg-[#e2e8f0]" aria-hidden="true"></span>
                @foreach ([
                    ['Booking Online', 'Isi formulir, pilih Antar-Jemput Kurir, dan tentukan jadwal.'],
                    ['Penjemputan & Foto Kondisi Awal', 'Kurir mendokumentasikan fisik unit dan kelengkapan di tempat Anda.'],
                    ['Pemeriksaan & Konfirmasi Estimasi', 'Teknisi mengecek kerusakan dan mengirim rincian biaya final.'],
                    ['Perbaikan / PO Sparepart', 'Pemesanan suku cadang original bila perlu, lalu proses perbaikan.'],
                    ['Pengantaran & Pembayaran', 'Unit diantar kembali, diuji bersama, dan pelunasan sisa biaya.'],
                ] as $i => [$title, $desc])
                    <li class="relative flex gap-3 lg:block lg:space-y-2">
                        <span class="relative z-10 w-9 h-9 shrink-0 rounded-full bg-white border-2 {{ $i === 4 ? 'border-[#16a34a] text-[#16a34a]' : 'border-[#0B4A82] text-[#0B4A82]' }} font-semibold text-[12px] flex items-center justify-center">{{ $i + 1 }}</span>
                        <div class="space-y-1">
                            <h3 class="font-heading font-semibold text-[#0f172a] text-[14px] leading-[20px]">{{ $title }}</h3>
                            <p class="text-[#475569] text-[12px] leading-[18px]">{{ $desc }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            {{-- Courier visual + CTA --}}
            <div class="border-t border-[#e2e8f0] pt-6 sm:pt-8 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5">
                    <img src="{{ asset('assets/images/hero-technician.jpg') }}"
                         alt="Teknisi Surya Cipta Solution menangani perangkat elektronik di workshop"
                         loading="lazy" decoding="async"
                         class="w-full h-[180px] sm:h-[200px] object-cover rounded-[12px] border border-[#e2e8f0]">
                </div>
                <div class="lg:col-span-7 space-y-3">
                    <h3 class="font-heading font-bold text-[#0f172a] text-[17px] sm:text-[18px] leading-[26px]">
                        Jangkauan Penjemputan &amp; Keamanan Unit
                    </h3>
                    <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[22px]">
                        Antar-jemput tersedia untuk Jakarta Selatan, Depok, Tangerang Selatan, dan sekitarnya. Setiap unit dibungkus pelindung khusus selama perjalanan ke dan dari workshop.
                    </p>
                    <a href="{{ route('booking.index') }}"
                       class="inline-flex items-center gap-2 bg-[#F26500] hover:bg-[#d95a00] text-white font-semibold text-[13px] sm:text-[14px] px-5 py-2.5 rounded-[8px] transition-colors">
                        Pesan Layanan Antar-Jemput
                    </a>
                </div>
            </div>
        </section>
    </div>
@endsection
