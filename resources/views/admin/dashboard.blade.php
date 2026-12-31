@extends('layouts.admin')

@section('title', 'Dashboard Admin Utama — Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        {{-- Top Header (D-12) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                    Dashboard Admin Utama
                </h1>
                <p class="text-[#475569] text-[13px]">
                    Ringkasan operasional harian Surya Cipta Solution — {{ now()->translatedFormat('l, d M Y') }}
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.bookings.index') }}"
                   class="bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[13px] px-4 py-2.5 rounded-[8px] transition-colors">
                    Kelola Semua Booking
                </a>
                <a href="{{ route('admin.catalog.index') }}"
                   class="bg-white border border-[#cbd5e1] hover:border-[#0f4c81] text-[#0f172a] font-semibold text-[13px] px-4 py-2.5 rounded-[8px] transition-colors">
                    Atur Katalog &amp; Tarif
                </a>
            </div>
        </div>

        {{-- 4 KPI Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#475569]">Booking Baru</span>
                    <span class="bg-[#eff6ff] text-[#1d4ed8] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Diterima</span>
                </div>
                <div class="font-heading font-extrabold text-[30px] text-[#0f172a]">{{ $newBookingsCount }}</div>
                <div class="text-[12px] text-[#64748b]">Menunggu penjemputan / cek awal</div>
            </article>

            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#475569]">Sedang Diperiksa</span>
                    <span class="bg-[#f3e8ff] text-[#7e22ce] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Aktif</span>
                </div>
                <div class="font-heading font-extrabold text-[30px] text-[#0f172a]">{{ $inspectedCount }}</div>
                <div class="text-[12px] text-[#64748b]">Unit di meja kerja teknisi</div>
            </article>

            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#475569]">Menunggu Sparepart PO</span>
                    <span class="bg-[#fef3c7] text-[#b45309] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">PO Aktif</span>
                </div>
                <div class="font-heading font-extrabold text-[30px] text-[#0f172a]">{{ $waitingPoCount }}</div>
                <div class="text-[12px] text-[#64748b]">Dalam pengiriman supplier</div>
            </article>

            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-2">
                <div class="flex items-center justify-between">
                    <span class="text-[13px] font-medium text-[#475569]">Tagihan Tempo</span>
                    <span class="bg-[#fef2f2] text-[#b91c1c] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Tempo</span>
                </div>
                <div class="font-mono font-bold text-[22px] text-[#b91c1c]">{{ \App\Models\Payment::formatRupiah($tempoTotalAmount) }}</div>
                <div class="text-[12px] text-[#64748b]">{{ $tempoCustomerCount }} pelanggan belum lunas</div>
            </article>
        </div>

        {{-- Middle Grid: Volume Servis Bulanan (7 cols) + Booking Terbaru & Pintasan (5 cols) --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <section class="xl:col-span-7 bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-5">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Volume Servis Bulanan (6 Kategori Perangkat)</h2>
                        <p class="text-[12px] text-[#64748b]">Total unit masuk tercatat: {{ $totalUnitsCount }} unit</p>
                    </div>
                    <span class="font-mono font-semibold text-[#0f4c81] text-[12px]">{{ now()->translatedFormat('F Y') }}</span>
                </div>

                @php
                    $maxCount = max(1, (int) $categories->max('bookings_count'));
                @endphp
                <div class="space-y-4">
                    @foreach ($categories as $idx => $cat)
                        @php
                            $pct = round(($cat->bookings_count / $maxCount) * 100);
                            $barColor = $idx % 2 === 0 ? 'bg-[#0f4c81]' : 'bg-[#2563eb]';
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[13px]">
                                <span class="font-medium text-[#0f172a]">{{ $cat->name }}</span>
                                <span class="font-mono font-semibold text-[#0f4c81]">{{ $cat->bookings_count }} Unit</span>
                            </div>
                            <div class="w-full h-2.5 bg-[#f1f5f9] rounded-full overflow-hidden">
                                <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="xl:col-span-5 space-y-6">
                {{-- Booking Masuk Terbaru --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h2 class="font-heading font-bold text-[#0f172a] text-[17px]">Booking Masuk Terbaru</h2>
                        <a href="{{ route('admin.bookings.index') }}" class="text-[12px] font-semibold text-[#1d4ed8] hover:underline">Lihat Semua</a>
                    </div>
                    <div class="divide-y divide-[#f1f5f9]">
                        @foreach ($recentBookings as $b)
                            @php $m = \App\Models\ServiceBooking::STATUS_META[$b->status] ?? \App\Models\ServiceBooking::STATUS_META['received']; @endphp
                            <a href="{{ route('admin.bookings.status', $b) }}" class="py-3 flex items-center justify-between gap-2 hover:bg-slate-50 rounded-lg px-1 -mx-1">
                                <div class="min-w-0">
                                    <div class="font-mono font-bold text-[13px] text-[#0f4c81]">{{ $b->booking_code }}</div>
                                    <div class="text-[12px] text-[#475569] truncate">{{ $b->customer_name }} • {{ $b->deviceFullName() }}</div>
                                </div>
                                <span class="shrink-0 text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                                      style="background-color: {{ $m['badge_bg'] }}; color: {{ $m['badge_text'] }};">
                                    {{ $m['label'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </section>

                {{-- Pintasan Modul Operasional --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[17px]">Pintasan Modul Operasional</h2>
                    <div class="grid grid-cols-2 gap-2.5 text-[12px] font-semibold">
                        <a href="{{ route('admin.bookings.index') }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-3 py-2.5 rounded-[8px] text-center">Data Booking</a>
                        <a href="{{ route('admin.bookings.status', $firstBooking) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-3 py-2.5 rounded-[8px] text-center">Update Status</a>
                        <a href="{{ route('admin.bookings.condition', $firstBooking) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-3 py-2.5 rounded-[8px] text-center">Kondisi Awal</a>
                        <a href="{{ route('admin.bookings.payment', $firstBooking) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-3 py-2.5 rounded-[8px] text-center">Biaya &amp; Tempo</a>
                        <a href="{{ route('admin.spareparts.index') }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-3 py-2.5 rounded-[8px] text-center">Sparepart PO</a>
                        <a href="{{ route('admin.catalog.index') }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-3 py-2.5 rounded-[8px] text-center">Kelola Katalog</a>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection
