@extends('layouts.app')

@section('title', 'Konfirmasi Booking Berhasil — Surya Cipta Solution')

@section('content')
    <div class="max-w-[780px] mx-auto px-6 py-12 space-y-6">
        {{-- Success Banner (D-07) --}}
        <section class="bg-[#ecfdf5] border border-[#10b981] rounded-[16px] p-6 sm:p-8 flex items-start gap-4">
            <div class="w-12 h-12 rounded-full bg-[#16a34a] text-white flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-[28px]">check_circle</span>
            </div>
            <div class="space-y-1">
                <h1 class="font-heading font-extrabold text-[#065f46] text-[24px] sm:text-[28px] leading-[34px]">
                    Permintaan Booking Servis Berhasil Diterima!
                </h1>
                <p class="text-[#047857] text-[14px] leading-[22px]">
                    Simpan ID Booking di bawah ini untuk memantau progres pemeriksaan, estimasi biaya, dan status sparepart Anda.
                </p>
            </div>
        </section>

        {{-- Official Booking Code Card --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="text-[11px] font-semibold uppercase tracking-wider text-[#64748b]">ID Booking Resmi Anda</div>
                <div class="font-mono font-bold text-[#0f4c81] text-[30px] tracking-wider">{{ $booking->booking_code }}</div>
            </div>
            <span class="bg-[#eff6ff] text-[#1d4ed8] font-semibold text-[12px] px-3.5 py-1.5 rounded-full">
                ● Status Awal: {{ $booking->statusLabel() }}
            </span>
        </section>

        {{-- Summary Table --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] overflow-hidden">
            <div class="bg-[#f8fafc] border-b border-[#e2e8f0] px-6 py-4">
                <h2 class="font-heading font-bold text-[#0f172a] text-[16px]">Ringkasan Data Booking Pelanggan</h2>
            </div>
            <dl class="divide-y divide-[#f1f5f9] text-[13px]">
                <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-[#64748b]">Nama Pelanggan</dt>
                    <dd class="sm:col-span-2 font-semibold text-[#0f172a]">{{ $booking->customer_name }}</dd>
                </div>
                <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-[#64748b]">Nomor WhatsApp</dt>
                    <dd class="sm:col-span-2 font-mono font-semibold text-[#0f172a]">{{ $booking->whatsapp }}</dd>
                </div>
                <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-[#64748b]">Perangkat &amp; Merek</dt>
                    <dd class="sm:col-span-2 font-medium text-[#0f172a]">{{ $booking->deviceFullName() }}</dd>
                </div>
                <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-[#64748b]">Keluhan</dt>
                    <dd class="sm:col-span-2 text-[#334155]">{{ $booking->complaint }}</dd>
                </div>
                <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-[#64748b]">Metode Layanan</dt>
                    <dd class="sm:col-span-2 font-semibold text-[#0f4c81]">{{ $booking->methodLabel() }}</dd>
                </div>
                @if ($booking->pickup_address)
                    <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                        <dt class="text-[#64748b]">Alamat Penjemputan</dt>
                        <dd class="sm:col-span-2 text-[#334155]">{{ $booking->pickup_address }}</dd>
                    </div>
                @endif
                <div class="px-6 py-3.5 grid grid-cols-1 sm:grid-cols-3 gap-1">
                    <dt class="text-[#64748b]">Jadwal Penjemputan</dt>
                    <dd class="sm:col-span-2 font-medium text-[#0f172a]">
                        {{ $booking->scheduled_date?->translatedFormat('d M Y') }} • {{ $booking->scheduled_slot }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- Action Buttons --}}
        <div class="flex flex-wrap items-center justify-center gap-4">
            <a href="{{ route('tracking', ['code' => $booking->booking_code]) }}"
               class="inline-flex items-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] px-7 py-3.5 rounded-[8px] transition-colors">
                <img src="{{ asset('assets/figma/a9bd1ae215d17308.svg') }}" alt="" class="w-5 h-5 brightness-0 invert">
                <span>Lacak Status Servis Sekarang</span>
            </a>
            <a href="{{ route('home') }}"
               class="inline-flex items-center gap-2 bg-white border border-[#cbd5e1] hover:border-[#0f4c81] text-[#0f4c81] font-semibold text-[14px] px-7 py-3.5 rounded-[8px] transition-colors">
                <img src="{{ asset('assets/figma/1de72db6519a889c.svg') }}" alt="" class="w-5 h-5">
                <span>Kembali ke Beranda</span>
            </a>
        </div>
    </div>
@endsection
