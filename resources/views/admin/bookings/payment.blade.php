@extends('layouts.admin')

@section('title', 'Pencatatan Biaya, DP & Tempo Pembayaran — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="font-mono font-bold text-[#0f4c81] text-[13px]">{{ $booking?->booking_code ?? '-' }}</div>
                <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                    Pencatatan Biaya, DP &amp; Tempo Pembayaran
                </h1>
                <p class="text-[#475569] text-[13px]">
                    Kelola estimasi biaya final, uang muka (DP), dan jatuh tempo pembayaran pelanggan.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <select onchange="if(this.value) window.location.href=this.value"
                        class="bg-white border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px] font-mono font-semibold text-[#0f4c81]">
                    @foreach ($bookingsList as $item)
                        <option value="{{ route('admin.bookings.payment', $item) }}" {{ $booking?->id === $item->id ? 'selected' : '' }}>
                            {{ $item->booking_code }} — {{ $item->customer_name }}
                        </option>
                    @endforeach
                </select>
                <a href="{{ route('admin.bookings.index') }}"
                   class="bg-white border border-[#cbd5e1] hover:border-[#0f4c81] text-[#0f172a] font-semibold text-[12px] px-4 py-2 rounded-[8px]">
                    Kembali ke Data Booking
                </a>
            </div>
        </div>

        @if ($booking && $booking->payment)
            @php $pay = $booking->payment; @endphp
            <form method="POST" action="{{ route('admin.bookings.payment.update', $booking) }}"
                  class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-start">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">ID Pembayaran</label>
                            <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 font-mono font-bold text-[#0f4c81] text-[13px]">
                                {{ $pay->payment_code }}
                            </div>
                        </div>

                        <div class="bg-[#eff6ff] border border-[#bfdbfe] rounded-[12px] p-4 space-y-1">
                            <div class="text-[11px] font-semibold text-[#0f4c81]">Sisa Pembayaran (Otomatis)</div>
                            <div id="live-remaining" class="font-mono font-bold text-[24px] text-[#0f4c81]">
                                {{ \App\Models\Payment::formatRupiah($pay->remaining_amount) }}
                            </div>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Estimasi Biaya Final</label>
                            <input id="input-estimated" type="number" min="0" name="estimated_cost"
                                   value="{{ old('estimated_cost', $pay->estimated_cost) }}"
                                   class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 font-mono text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Status Pembayaran</label>
                            <select name="payment_status" class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                                @foreach (\App\Models\Payment::STATUS_LABELS as $k => $lbl)
                                    <option value="{{ $k }}" {{ old('payment_status', $pay->payment_status) === $k ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Uang Muka (DP)</label>
                            <input id="input-dp" type="number" min="0" name="down_payment"
                                   value="{{ old('down_payment', $pay->down_payment) }}"
                                   class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 font-mono text-[13px]">
                        </div>
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-[12px] font-semibold text-[#0f172a]">Tanggal Jatuh Tempo</label>
                                <span class="bg-[#fef2f2] text-[#b91c1c] font-semibold text-[10px] px-2 py-0.5 rounded-full">Khusus Tempo</span>
                            </div>
                            <input type="date" name="due_date"
                                   value="{{ old('due_date', $pay->due_date?->toDateString()) }}"
                                   class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] px-6 py-2.5 rounded-[8px]">
                        <img src="{{ asset('assets/figma/2f790050a54dbfd6.svg') }}" alt="" class="w-4 h-4 brightness-0 invert">
                        <span>Simpan Catatan Pembayaran</span>
                    </button>
                </div>
            </form>
        @endif

        {{-- Daftar Saldo DP & Tagihan Tempo Pelanggan --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#e2e8f0] flex flex-wrap items-center justify-between gap-2">
                <h2 class="font-heading font-bold text-[#0f172a] text-[17px]">Daftar Saldo DP &amp; Tagihan Tempo Pelanggan</h2>
                <span class="bg-[#fef2f2] text-[#b91c1c] font-mono font-bold text-[12px] px-3 py-1 rounded-full">
                    Total Tempo: {{ \App\Models\Payment::formatRupiah($totalTempoAmount) }}
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[12px] font-semibold text-[#475569]">
                        <tr>
                            <th class="px-5 py-3">ID Bayar / Booking</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Estimasi</th>
                            <th class="px-5 py-3">DP Dibayar</th>
                            <th class="px-5 py-3">Sisa Tagihan</th>
                            <th class="px-5 py-3">Jatuh Tempo</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]">
                        @forelse ($ledgerPayments as $lp)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-mono font-semibold text-[#0f4c81] whitespace-nowrap">
                                    <a href="{{ route('admin.bookings.payment', $lp->booking) }}" class="hover:underline">
                                        {{ $lp->payment_code }} / {{ $lp->booking?->booking_code }}
                                    </a>
                                </td>
                                <td class="px-5 py-3 font-medium text-[#0f172a]">{{ $lp->booking?->customer_name }}</td>
                                <td class="px-5 py-3 font-mono">{{ \App\Models\Payment::formatRupiah($lp->estimated_cost) }}</td>
                                <td class="px-5 py-3 font-mono">{{ \App\Models\Payment::formatRupiah($lp->down_payment) }}</td>
                                <td class="px-5 py-3 font-mono font-semibold {{ $lp->payment_status === 'tempo' ? 'text-[#b91c1c]' : 'text-[#0f172a]' }}">
                                    {{ \App\Models\Payment::formatRupiah($lp->remaining_amount) }}
                                </td>
                                <td class="px-5 py-3 text-[12px] {{ $lp->payment_status === 'tempo' ? 'text-[#b91c1c] font-semibold' : 'text-[#475569]' }}">
                                    {{ $lp->due_date?->translatedFormat('d M Y') ?? '-' }}
                                </td>
                                <td class="px-5 py-3">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full {{ $lp->payment_status === 'tempo' ? 'bg-[#fef2f2] text-[#b91c1c]' : 'bg-[#ecfdf5] text-[#065f46]' }}">
                                        {{ $lp->statusLabel() }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-6 text-center text-[#64748b]">Tidak ada tagihan DP atau Tempo aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            const estEl = document.getElementById('input-estimated');
            const dpEl = document.getElementById('input-dp');
            const remEl = document.getElementById('live-remaining');
            function recalc() {
                if (!estEl || !dpEl || !remEl) return;
                const est = parseInt(estEl.value || 0, 10);
                const dp = parseInt(dpEl.value || 0, 10);
                const rem = Math.max(0, est - dp);
                remEl.innerText = 'Rp ' + rem.toLocaleString('id-ID');
            }
            if (estEl && dpEl) {
                estEl.addEventListener('input', recalc);
                dpEl.addEventListener('input', recalc);
            }
        </script>
    @endpush
@endsection
