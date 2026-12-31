@extends('layouts.admin')

@section('title', 'Sparepart & Pre-Order (PO) — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                Sparepart &amp; PO (Pre-Order)
            </h1>
            <p class="text-[#475569] text-[13px]">
                Kelola pemesanan suku cadang original (Pre-Order) untuk tiket servis pelanggan dan status kedatangannya.
            </p>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            {{-- Left 5 Cols: Buat Pre-Order Baru (M-17) --}}
            <form method="POST" action="{{ route('admin.spareparts.store') }}"
                  class="xl:col-span-5 bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                @csrf
                <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Buat Pre-Order Baru</h2>

                <div>
                    <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">ID Booking Terkait</label>
                    <select name="booking_code" class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 font-mono text-[13px]">
                        @foreach ($bookings as $b)
                            <option value="{{ $b->booking_code }}" {{ $selectedBookingCode === $b->booking_code ? 'selected' : '' }}>
                                {{ $b->booking_code }} — {{ $b->customer_name }} ({{ $b->deviceFullName() }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Nama Suku Cadang</label>
                    <input type="text" name="part_name" value="{{ old('part_name') }}" placeholder="Contoh: Drain Pump Original LG Front Load" required
                           class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Supplier</label>
                        <input type="text" name="supplier" value="{{ old('supplier') }}" placeholder="LG Parts Center" required
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2.5 text-[13px]">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Harga Beli (Rp)</label>
                        <input type="number" name="purchase_price" value="{{ old('purchase_price', 135000) }}" min="0" required
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2.5 font-mono text-[13px]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Jumlah Unit</label>
                        <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2.5 font-mono text-[13px]">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Estimasi Tiba</label>
                        <input type="date" name="estimated_arrival" value="{{ old('estimated_arrival', now()->addDays(3)->toDateString()) }}"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2.5 text-[13px]">
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[14px] py-3 rounded-[8px] transition-colors">
                    + Simpan Pre-Order Baru
                </button>
            </form>

            {{-- Right 7 Cols: Daftar PO Aktif --}}
            <section class="xl:col-span-7 space-y-4">
                <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Daftar PO Aktif</h2>

                <div class="space-y-3">
                    @forelse ($orders as $order)
                        <article class="bg-white border border-[#e2e8f0] rounded-[14px] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="font-mono font-bold text-[12px] text-[#0f4c81]">{{ $order->po_code }}</span>
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $order->status === 'arrived' || $order->status === 'installed' ? 'bg-[#ecfdf5] text-[#065f46]' : 'bg-[#fef3c7] text-[#b45309]' }}">
                                        {{ $order->statusLabel() }}
                                    </span>
                                </div>
                                <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">{{ $order->part_name }}</h3>
                                <div class="text-[12px] text-[#475569]">
                                    Untuk <span class="font-mono font-semibold text-[#0f4c81]">{{ $order->booking?->booking_code }}</span>
                                    • Supplier: {{ $order->supplier }}
                                    • Beli: {{ \App\Models\Payment::formatRupiah($order->purchase_price) }}
                                    @if ($order->estimated_arrival)
                                        • Estimasi tiba {{ $order->estimated_arrival->translatedFormat('d M Y') }}
                                    @endif
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.spareparts.status', $order) }}" class="flex items-center gap-2 shrink-0">
                                @csrf
                                <select name="status" class="border border-[#cbd5e1] rounded-[8px] px-3 py-1.5 text-[12px] font-medium">
                                    @foreach (\App\Models\SparepartOrder::STATUS_LABELS as $k => $lbl)
                                        <option value="{{ $k }}" {{ $order->status === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] font-semibold text-[12px] px-3 py-1.5 rounded-[8px]">
                                    Update
                                </button>
                            </form>
                        </article>
                    @empty
                        <div class="bg-white border border-[#e2e8f0] rounded-[14px] p-8 text-center text-[#64748b]">
                            Belum ada data Pre-Order sparepart.
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
