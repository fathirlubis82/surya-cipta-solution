@extends('layouts.admin')

@section('title', 'Pengelolaan Data Booking — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                Pengelolaan Data Booking
            </h1>
            <p class="text-[#475569] text-[13px]">
                Kelola seluruh antrean perbaikan dan buka halaman status, kondisi awal, biaya, atau PO sparepart per pesanan.
            </p>
        </div>

        {{-- Filter Bar (D-13) --}}
        <form method="GET" action="{{ route('admin.bookings.index') }}"
              class="bg-white border border-[#e2e8f0] rounded-[12px] p-4 flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <img src="{{ asset('assets/figma/924542bd1399e4fe.svg') }}" alt="" class="w-4 h-4 absolute left-3.5 top-1/2 -translate-y-1/2">
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari ID Booking atau nama pelanggan..."
                       class="w-full bg-[#f8fafc] border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] pl-10 pr-4 py-2 text-[13px]">
            </div>
            <select name="status" onchange="this.form.submit()"
                    class="bg-[#f8fafc] border border-[#cbd5e1] rounded-[8px] px-3.5 py-2 text-[13px] font-medium">
                <option value="">Semua Status Servis</option>
                @foreach (\App\Models\ServiceBooking::STATUS_META as $key => $meta)
                    <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                @endforeach
            </select>
            <select name="method" onchange="this.form.submit()"
                    class="bg-[#f8fafc] border border-[#cbd5e1] rounded-[8px] px-3.5 py-2 text-[13px] font-medium">
                <option value="">Semua Metode Layanan</option>
                <option value="pickup" {{ $method === 'pickup' ? 'selected' : '' }}>Antar-Jemput Kurir</option>
                <option value="dropoff" {{ $method === 'dropoff' ? 'selected' : '' }}>Antar Langsung</option>
            </select>
            <button type="submit" class="bg-[#0f4c81] text-white font-semibold text-[13px] px-4 py-2 rounded-[8px]">Cari</button>
        </form>

        {{-- Bookings Table --}}
        <div class="bg-white border border-[#e2e8f0] rounded-[16px] overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-[13px]">
                    <thead class="bg-[#f8fafc] border-b border-[#e2e8f0] text-[12px] font-semibold text-[#475569]">
                        <tr>
                            <th class="px-5 py-3.5">ID Booking</th>
                            <th class="px-5 py-3.5">Pelanggan</th>
                            <th class="px-5 py-3.5">Perangkat</th>
                            <th class="px-5 py-3.5">Metode</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi Modul</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f1f5f9]">
                        @forelse ($bookings as $b)
                            @php $m = \App\Models\ServiceBooking::STATUS_META[$b->status] ?? \App\Models\ServiceBooking::STATUS_META['received']; @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3.5 font-mono font-bold text-[#0f4c81] whitespace-nowrap">{{ $b->booking_code }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#0f172a]">{{ $b->customer_name }}</td>
                                <td class="px-5 py-3.5 text-[#334155]">{{ $b->deviceFullName() }}</td>
                                <td class="px-5 py-3.5 text-[#475569] whitespace-nowrap">{{ $b->shortMethodLabel() }}</td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                                          style="background-color: {{ $m['badge_bg'] }}; color: {{ $m['badge_text'] }};">
                                        {{ $m['label'] }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5 text-[11px] font-semibold">
                                        <a href="{{ route('admin.bookings.status', $b) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-2.5 py-1 rounded-[6px]">Status</a>
                                        <a href="{{ route('admin.bookings.condition', $b) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-2.5 py-1 rounded-[6px]">Kondisi</a>
                                        <a href="{{ route('admin.bookings.payment', $b) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-2.5 py-1 rounded-[6px]">Biaya</a>
                                        <a href="{{ route('admin.spareparts.index', ['booking' => $b->booking_code]) }}" class="bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0f4c81] px-2.5 py-1 rounded-[6px]">PO</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-[#64748b]">Tidak ada data booking sesuai filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
