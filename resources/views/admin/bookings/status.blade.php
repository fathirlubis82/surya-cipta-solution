@extends('layouts.admin')

@section('title', 'Pembaruan Status Servis — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="font-mono font-bold text-[#0f4c81] text-[13px]">{{ $booking?->booking_code ?? '-' }}</div>
                <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                    Pembaruan Status Servis
                </h1>
                <p class="text-[#475569] text-[13px]">
                    Pesanan Terpilih: {{ $booking?->customer_name }} — {{ $booking?->deviceFullName() }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <select onchange="if(this.value) window.location.href=this.value"
                        class="bg-white border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px] font-mono font-semibold text-[#0f4c81]">
                    @foreach ($bookingsList as $item)
                        <option value="{{ route('admin.bookings.status', $item) }}" {{ $booking?->id === $item->id ? 'selected' : '' }}>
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

        {{-- Sync Preview Notice (D-14) --}}
        <div class="bg-[#f0fdf4] border border-[#16a34a] rounded-[12px] px-4 py-3 flex items-center gap-2.5 text-[13px] text-[#15803d]">
            <img src="{{ asset('assets/figma/f0eaad741bea7bf0.svg') }}" alt="" class="w-5 h-5 shrink-0">
            <span>Pratinjau Notifikasi: Perubahan status servis langsung tersinkron ke halaman Lacak Servis pelanggan ({{ $booking?->booking_code }}).</span>
        </div>

        @if ($booking)
            {{-- Status Update Form --}}
            <form method="POST" action="{{ route('admin.bookings.status.update', $booking) }}"
                  class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-5">
                @csrf
                <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Pilih Tahapan Status Servis</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-3">
                    @foreach (\App\Models\ServiceBooking::STATUS_META as $key => $meta)
                        @php $isCurrent = $booking->status === $key; @endphp
                        <label class="cursor-pointer rounded-[12px] p-4 border transition-all block {{ $isCurrent ? 'border-2 border-[#0f4c81] bg-[#eff6ff]/40' : 'border-[#e2e8f0] bg-[#f8fafc] hover:border-[#94a3b8]' }}">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                                      style="background-color: {{ $meta['badge_bg'] }}; color: {{ $meta['badge_text'] }};">
                                    {{ $meta['step'] }}. {{ $meta['label'] }}
                                </span>
                                <input type="radio" name="status" value="{{ $key }}" {{ $isCurrent ? 'checked' : '' }} class="accent-[#0f4c81]">
                            </div>
                            <div class="text-[12px] {{ $isCurrent ? 'font-semibold text-[#0f4c81]' : 'text-[#475569]' }}">
                                {{ $isCurrent ? 'Status Aktif Saat Ini' : $meta['description'] }}
                            </div>
                        </label>
                    @endforeach
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Catatan Progres Teknisi</label>
                    <textarea name="technician_notes" rows="3"
                              class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">{{ old('technician_notes', $booking->technician_notes) }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] px-6 py-2.5 rounded-[8px] transition-colors">
                        <img src="{{ asset('assets/figma/2f790050a54dbfd6.svg') }}" alt="" class="w-4 h-4 brightness-0 invert">
                        <span>Simpan Perubahan Status</span>
                    </button>
                </div>
            </form>

            {{-- Log Audit Perubahan Status (Kronologis) --}}
            <section class="bg-white border border-[#e2e8f0] rounded-[16px] overflow-hidden">
                <div class="bg-[#f8fafc] border-b border-[#e2e8f0] px-6 py-4">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[16px]">Log Audit Perubahan Status (Kronologis)</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-[13px]">
                        <thead class="border-b border-[#e2e8f0] text-[12px] font-semibold text-[#475569]">
                            <tr>
                                <th class="px-6 py-3">Waktu</th>
                                <th class="px-6 py-3">Status</th>
                                <th class="px-6 py-3">Diperbarui Oleh</th>
                                <th class="px-6 py-3">Catatan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#f1f5f9]">
                            @forelse ($booking->statusLogs as $log)
                                @php $lm = \App\Models\ServiceBooking::STATUS_META[$log->status] ?? \App\Models\ServiceBooking::STATUS_META['received']; @endphp
                                <tr>
                                    <td class="px-6 py-3 font-mono text-[12px] text-[#475569] whitespace-nowrap">{{ $log->logged_at?->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="px-6 py-3 whitespace-nowrap">
                                        <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                                              style="background-color: {{ $lm['badge_bg'] }}; color: {{ $lm['badge_text'] }};">
                                            {{ $lm['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 font-medium text-[#0f172a]">{{ $log->changed_by }}</td>
                                    <td class="px-6 py-3 text-[#475569]">{{ $log->notes }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-6 text-center text-[#64748b]">Belum ada log audit status.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif
    </div>
@endsection
