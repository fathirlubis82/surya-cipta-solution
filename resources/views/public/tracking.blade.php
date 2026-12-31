@extends('layouts.app')

@section('title', 'Lacak Status Servis — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1040px] mx-auto px-6 py-10 space-y-6">
        {{-- Search Card (D-08) --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 sm:p-8 space-y-4">
            <div class="space-y-1">
                <h1 class="font-heading font-bold text-[#0f172a] text-[28px] leading-[36px]">Lacak Status Servis</h1>
                <p class="text-[#475569] text-[14px]">
                    Masukkan ID Booking Anda untuk melihat tahapan perbaikan terkini, dokumentasi kondisi awal, estimasi biaya, dan status sparepart PO.
                </p>
            </div>

            <form method="GET" action="{{ route('tracking') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <img src="{{ asset('assets/figma/924542bd1399e4fe.svg') }}" alt="" class="w-5 h-5 absolute left-3.5 top-1/2 -translate-y-1/2">
                    <input type="text" name="code" value="{{ $code }}" placeholder="Masukkan ID Booking Anda"
                           class="w-full bg-[#f8fafc] border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] pl-11 pr-4 py-2.5 font-mono font-semibold text-[14px] text-[#0f172a]">
                </div>
                <button type="submit"
                        class="bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[14px] px-7 py-2.5 rounded-[8px] transition-colors shrink-0">
                    Cari Tiket
                </button>
            </form>
        </section>

        @if ($notFound)
            <div class="bg-[#fef2f2] border border-[#fecaca] rounded-[16px] p-6 text-center space-y-2">
                <span class="material-symbols-outlined text-[36px] text-[#ef4444]">search_off</span>
                <h2 class="font-heading font-bold text-[#991b1b] text-[18px]">Tiket "{{ $code }}" Tidak Ditemukan</h2>
                <p class="text-[#7f1d1d] text-[13px]">Periksa kembali ID Booking Anda atau hubungi WhatsApp 0857-2362-1482.</p>
            </div>
        @elseif ($booking)
            @php
                $currentStep = $booking->statusStep();
                $meta = \App\Models\ServiceBooking::STATUS_META[$booking->status] ?? \App\Models\ServiceBooking::STATUS_META['received'];
                $steps = [
                    ['key' => 'received', 'num' => 1, 'label' => 'Diterima', 'icon' => '924542bd1399e4fe.svg', 'fallback' => 'inventory_2'],
                    ['key' => 'inspected', 'num' => 2, 'label' => 'Diperiksa', 'icon' => 'dea9d8d61663cb6c.svg', 'fallback' => 'biotech'],
                    ['key' => 'waiting_part', 'num' => 3, 'label' => 'Menunggu Sparepart', 'icon' => '483cc3e7def79862.svg', 'fallback' => 'hourglass_empty'],
                    ['key' => 'completed', 'num' => 4, 'label' => 'Selesai', 'icon' => '2fc291d6d5a59734.svg', 'fallback' => 'check_circle'],
                    ['key' => 'delivered', 'num' => 5, 'label' => 'Diantar', 'icon' => 'd878e529b5ef592d.svg', 'fallback' => 'local_shipping'],
                ];
            @endphp

            {{-- Status Stepper Card --}}
            <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 sm:p-8 space-y-6">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div class="space-y-1">
                        <div class="font-mono font-bold text-[#0f4c81] text-[13px]">{{ $booking->booking_code }}</div>
                        <h2 class="font-heading font-bold text-[#0f172a] text-[22px]">
                            {{ $booking->customer_name }} — {{ $booking->deviceFullName() }}
                        </h2>
                    </div>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[12px] px-3 py-1 rounded-full"
                          style="background-color: {{ $meta['badge_bg'] }}; color: {{ $meta['badge_text'] }};">
                        <span>● {{ $meta['label'] }} (Aktif)</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    @foreach ($steps as $st)
                        @php
                            $isDone = $st['num'] < $currentStep;
                            $isActive = $st['num'] === $currentStep;
                        @endphp
                        <div class="rounded-[12px] p-4 border transition-all {{ $isActive ? 'bg-[#faf5ff] border-2 border-[#9333ea]' : ($isDone ? 'bg-[#ecfdf5] border-[#86efac]' : 'bg-[#f8fafc] border-[#e2e8f0]') }}">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="font-semibold text-[13px] {{ $isActive ? 'text-[#7e22ce]' : ($isDone ? 'text-[#15803d]' : 'text-[#475569]') }}">
                                    {{ $st['num'] }}. {{ $st['label'] }}
                                </span>
                                <span class="material-symbols-outlined text-[20px] {{ $isActive ? 'text-[#7e22ce]' : ($isDone ? 'text-[#16a34a]' : 'text-[#94a3b8]') }}">
                                    {{ $isDone ? 'check_circle' : $st['fallback'] }}
                                </span>
                            </div>
                            <div class="text-[12px] {{ $isActive ? 'text-[#7e22ce] font-semibold' : ($isDone ? 'text-[#15803d]' : 'text-[#64748b]') }}">
                                @if ($isActive)
                                    Aktif Saat Ini
                                @elseif ($isDone)
                                    Selesai • {{ $booking->scheduled_date?->translatedFormat('d M Y') }}
                                @else
                                    Menunggu tahap sebelumnya
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 3 Info Cards: Kondisi Awal, Estimasi & Pembayaran, Status Sparepart PO --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Card 1: Kondisi Awal Perangkat --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Kondisi Awal Perangkat</h3>
                        <img src="{{ asset('assets/figma/8f3cd5b1d24dcafe.svg') }}" alt="" class="w-5 h-5">
                    </div>
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[10px] p-3.5 text-[12px] leading-[18px] text-[#334155]">
                        <strong>Catatan kondisi awal:</strong>
                        {{ $booking->condition?->initial_notes ?? 'Belum ada catatan fisik tambahan.' }}
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        @forelse ($booking->photos->take(4) as $photo)
                            <div class="border border-[#e2e8f0] rounded-[8px] overflow-hidden bg-[#f8fafc]">
                                <img src="{{ $photo->publicUrl() }}" alt="{{ $photo->caption }}" class="w-full h-24 object-cover">
                                <div class="px-2 py-1 text-[10px] text-[#475569] truncate">{{ $photo->caption }}</div>
                            </div>
                        @empty
                            <div class="col-span-2 text-center py-6 text-[12px] text-[#94a3b8] bg-[#f8fafc] rounded-[8px] border border-dashed border-[#cbd5e1]">
                                Belum ada foto kondisi awal terunggah.
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Card 2: Rincian Estimasi & Pembayaran --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Rincian Estimasi &amp; Pembayaran</h3>
                        <img src="{{ asset('assets/figma/9eb5c15daddac6ca.svg') }}" alt="" class="w-5 h-5">
                    </div>
                    @php $pay = $booking->payment; @endphp
                    <dl class="divide-y divide-[#f1f5f9] text-[13px]">
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#475569]">Estimasi Biaya Final</dt>
                            <dd class="font-mono font-bold text-[#0f172a]">{{ \App\Models\Payment::formatRupiah($pay?->estimated_cost ?? 0) }}</dd>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#475569]">Uang Muka (DP)</dt>
                            <dd class="font-mono font-bold text-[#0f4c81]">{{ \App\Models\Payment::formatRupiah($pay?->down_payment ?? 0) }}</dd>
                        </div>
                        <div class="py-2.5 flex items-center justify-between">
                            <dt class="text-[#475569]">Sisa Pembayaran</dt>
                            <dd class="font-mono font-bold text-[#0f172a]">{{ \App\Models\Payment::formatRupiah($pay?->remaining_amount ?? 0) }}</dd>
                        </div>
                        <div class="pt-3 flex items-center justify-between">
                            <dt class="text-[#475569]">Status Pembayaran</dt>
                            <dd>
                                <span class="bg-[#ecfdf5] text-[#065f46] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                    {{ $pay ? $pay->statusLabel() : 'Menunggu' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </section>

                {{-- Card 3: Status Sparepart PO --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 flex flex-col justify-between gap-4">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Status Sparepart PO</h3>
                            <img src="{{ asset('assets/figma/2440884709c73075.svg') }}" alt="" class="w-5 h-5">
                        </div>

                        @forelse ($booking->sparepartOrders as $po)
                            <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[10px] p-4 space-y-2.5 text-[13px]">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#475569]">Nama Sparepart</span>
                                    <span class="font-semibold text-[#0f172a] text-right">{{ $po->part_name }}</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#475569]">Jumlah</span>
                                    <span class="font-semibold text-[#0f172a]">{{ $po->quantity }} Unit</span>
                                </div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[#475569]">Status Pemesanan</span>
                                    <span class="bg-[#fef3c7] text-[#b45309] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                        {{ $po->statusLabel() }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[10px] p-4 text-[12px] text-[#64748b] text-center">
                                Tidak ada pemesanan sparepart PO untuk tiket ini.
                            </div>
                        @endforelse
                    </div>

                    <a href="https://wa.me/6285723621482?text={{ urlencode('Halo Surya Cipta Solution, saya ingin menanyakan progres tiket ' . $booking->booking_code) }}"
                       target="_blank" rel="noopener"
                       class="w-full bg-[#16a34a] hover:bg-[#15803d] text-white font-semibold text-[13px] py-2.5 px-4 rounded-[8px] inline-flex items-center justify-center gap-2 transition-colors">
                        <img src="{{ asset('assets/figma/7bbb81dde8592740.svg') }}" alt="" class="w-4 h-4 brightness-0 invert">
                        <span>Tanya Teknisi via WhatsApp</span>
                    </a>
                </section>
            </div>
        @endif
    </div>
@endsection
