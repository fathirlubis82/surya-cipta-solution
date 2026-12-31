@extends('layouts.app')

@section('title', 'Portal Pelanggan — Surya Cipta Solution')
@section('compact_footer', true)

@section('content')
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-6 sm:py-8 space-y-6">

        {{-- Welcome Banner --}}
        <section class="bg-[#0B4A82] rounded-[16px] p-5 sm:p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-4 sm:gap-6">
            <div class="space-y-1">
                <h1 class="font-heading font-extrabold text-[22px] sm:text-[28px] leading-[30px] sm:leading-[36px]">
                    Halo, {{ $user->name }}
                </h1>
                <p class="text-[#dbeafe] text-[13px] sm:text-[14px] leading-[21px] max-w-[520px]">
                    Pantau progres perbaikan, riwayat servis, dan garansi perangkat Anda di sini.
                </p>
            </div>
            <a href="{{ route('booking.form') }}"
               class="inline-flex items-center justify-center gap-2 bg-[#F26500] hover:bg-[#d95a00] text-white font-semibold text-[13px] sm:text-[14px] px-5 py-3 rounded-[8px] shrink-0 transition-colors w-full sm:w-auto">
                <span class="material-symbols-outlined text-[18px]">add_circle</span>
                <span>Buat Booking Servis Baru</span>
            </a>
        </section>

        {{-- Summary Stats --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-4 sm:p-5 space-y-1">
                <div class="text-[11px] sm:text-[12px] font-semibold text-[#64748b]">Servis Aktif</div>
                <div class="font-heading font-extrabold text-[22px] sm:text-[26px] text-[#0f172a]">{{ $activeBookings->count() }} Unit</div>
                <div class="text-[11px] sm:text-[12px] text-[#0B4A82]">{{ $activeBooking?->statusLabel() ?? 'Tidak ada antrean' }}</div>
            </article>
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-4 sm:p-5 space-y-1">
                <div class="text-[11px] sm:text-[12px] font-semibold text-[#64748b]">Riwayat Selesai</div>
                <div class="font-heading font-extrabold text-[22px] sm:text-[26px] text-[#0f172a]">{{ $completedBookings->count() }} Unit</div>
                <div class="text-[11px] sm:text-[12px] text-[#64748b]">Tercatat di sistem</div>
            </article>
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-4 sm:p-5 space-y-1">
                <div class="text-[11px] sm:text-[12px] font-semibold text-[#64748b]">Garansi Aktif</div>
                <div class="font-heading font-extrabold text-[22px] sm:text-[26px] text-[#15803d]">{{ $activeWarrantiesCount }} Unit</div>
                <div class="text-[11px] sm:text-[12px] text-[#16a34a]">Sparepart original 1 tahun</div>
            </article>
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-4 sm:p-5 space-y-1">
                <div class="text-[11px] sm:text-[12px] font-semibold text-[#64748b]">Sisa Tagihan Aktif</div>
                <div class="font-mono font-bold text-[18px] sm:text-[22px] text-[#0f172a]">{{ \App\Models\Payment::formatRupiah($activeRemainingBill) }}</div>
                <div class="text-[11px] sm:text-[12px] text-[#64748b]">DP {{ \App\Models\Payment::formatRupiah($activeDpPaid) }} sudah dibayar</div>
            </article>
        </section>

        {{-- Tabs --}}
        <div class="border-b border-[#e2e8f0] flex items-center gap-1 sm:gap-2">
            <button type="button" id="tab-ringkasan-btn" onclick="switchPortalTab('ringkasan')"
                    class="px-4 py-2.5 text-[13px] font-semibold border-b-2 -mb-px transition-colors border-[#0B4A82] text-[#0B4A82]">
                Ringkasan &amp; Riwayat
            </button>
            <button type="button" id="tab-profil-btn" onclick="switchPortalTab('profil')"
                    class="px-4 py-2.5 text-[13px] font-semibold border-b-2 -mb-px transition-colors border-transparent text-[#64748b] hover:text-[#0B4A82]">
                Profil &amp; Keamanan
            </button>
        </div>

        {{-- TAB 1: Ringkasan & Riwayat --}}
        <div id="portal-ringkasan-panel" class="space-y-6">
            @if ($activeBooking)
                @php $step = $activeBooking->statusStep(); @endphp
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-6 space-y-5">
                    <div class="pb-4 border-b border-[#e2e8f0] flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <div class="font-mono font-bold text-[#0B4A82] text-[12px]">{{ $activeBooking->booking_code }}</div>
                            <h2 class="font-heading font-bold text-[#0f172a] text-[18px] sm:text-[20px]">{{ $activeBooking->deviceFullName() }}</h2>
                        </div>
                        <span class="bg-[#eff6ff] border border-[#bfdbfe] text-[#0B4A82] font-semibold text-[12px] px-3 py-1 rounded-full">
                            {{ $activeBooking->statusLabel() }}
                        </span>
                    </div>

                    {{-- 5-Stage Progress Stepper --}}
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                        @foreach (['received' => '1. Diterima', 'inspected' => '2. Diperiksa', 'waiting_part' => '3. Menunggu Part', 'completed' => '4. Selesai', 'delivered' => '5. Diantar'] as $k => $lbl)
                            @php $stNum = \App\Models\ServiceBooking::STATUS_META[$k]['step']; @endphp
                            <div class="px-2.5 py-2 rounded-[8px] border text-center text-[11px] font-semibold {{ $stNum === $step ? 'bg-[#0B4A82] border-[#0B4A82] text-white' : ($stNum < $step ? 'bg-[#ecfdf5] border-[#86efac] text-[#15803d]' : 'bg-[#f8fafc] border-[#e2e8f0] text-[#64748b]') }}">
                                {{ $lbl }}
                            </div>
                        @endforeach
                    </div>

                    {{-- Initial Photo + Track Link --}}
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            @php $firstPhoto = $activeBooking->photos->first(); @endphp
                            <img src="{{ $firstPhoto ? $firstPhoto->publicUrl() : asset('assets/images/photo-drain-pump.svg') }}"
                                 alt="Foto kondisi awal"
                                 class="w-16 h-16 rounded-[8px] object-cover border border-[#cbd5e1] shrink-0">
                            <div class="space-y-0.5">
                                <div class="font-semibold text-[13px] text-[#0f172a]">Foto Kondisi Awal Tersimpan</div>
                                <div class="text-[12px] text-[#475569]">
                                    DP {{ \App\Models\Payment::formatRupiah($activeDpPaid) }} • Sisa {{ \App\Models\Payment::formatRupiah($activeRemainingBill) }}
                                </div>
                            </div>
                        </div>
                        <a href="{{ route('tracking', ['code' => $activeBooking->booking_code]) }}"
                           class="inline-flex items-center justify-center gap-1.5 bg-[#0B4A82] hover:bg-[#083a66] text-white font-semibold text-[12px] px-4 py-2.5 rounded-[8px] shrink-0">
                            <span class="material-symbols-outlined text-[16px]">visibility</span>
                            <span>Detail Lacak Servis</span>
                        </a>
                    </div>
                </section>
            @endif

            {{-- Riwayat Servis & Sertifikat Garansi (full width) --}}
            <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[17px] sm:text-[18px]">Riwayat Servis &amp; Sertifikat Garansi</h2>
                    @if ($allBookings->isNotEmpty())
                        <span class="text-[11px] font-semibold text-[#64748b]">{{ $allBookings->count() }} servis</span>
                    @endif
                </div>

                @if ($allBookings->isEmpty())
                    {{-- Empty state --}}
                    <div class="border border-dashed border-[#cbd5e1] rounded-[12px] py-12 px-6 flex flex-col items-center text-center gap-3">
                        <div class="w-14 h-14 rounded-full bg-[#eff6ff] text-[#0B4A82] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[28px]">handyman</span>
                        </div>
                        <div class="space-y-1">
                            <p class="font-semibold text-[#0f172a] text-[14px]">Belum ada riwayat servis saat ini.</p>
                            <p class="text-[#64748b] text-[12px]">Punya perangkat elektronik yang bermasalah?</p>
                        </div>
                        <a href="{{ route('booking.form') }}"
                           class="inline-flex items-center gap-1.5 bg-[#0B4A82] hover:bg-[#083a66] text-white font-semibold text-[12px] px-4 py-2.5 rounded-[8px] transition-colors">
                            <span class="material-symbols-outlined text-[16px]">add</span>
                            <span>Booking Servis Pertama</span>
                        </a>
                    </div>
                @else
                    {{-- Tabel (desktop) --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left text-[13px]">
                            <thead class="border-b border-[#e2e8f0] text-[11px] font-semibold uppercase text-[#64748b]">
                                <tr>
                                    <th class="py-2.5 pr-3">ID Booking</th>
                                    <th class="py-2.5 pr-3">Perangkat</th>
                                    <th class="py-2.5 pr-3">Tanggal</th>
                                    <th class="py-2.5">Status Garansi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#f1f5f9]">
                                @foreach ($allBookings as $item)
                                    <tr>
                                        <td class="py-3 pr-3 font-mono font-bold text-[#0B4A82]">
                                            <a href="{{ route('tracking', ['code' => $item->booking_code]) }}" class="hover:underline">{{ $item->booking_code }}</a>
                                        </td>
                                        <td class="py-3 pr-3 text-[#0f172a] font-medium">{{ $item->deviceFullName() }}</td>
                                        <td class="py-3 pr-3 text-[#475569]">{{ $item->scheduled_date?->translatedFormat('d M Y') }}</td>
                                        <td class="py-3">
                                            @if ($item->warranty_expires_at && $item->warranty_expires_at->isFuture())
                                                <span class="bg-[#ecfdf5] border border-[#bbf7d0] text-[#065f46] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                                    Aktif s/d {{ $item->warranty_expires_at->translatedFormat('d M Y') }}
                                                </span>
                                            @else
                                                <span class="bg-[#f1f5f9] text-[#64748b] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                                    {{ $item->statusLabel() }}
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Daftar kartu (mobile) --}}
                    <div class="md:hidden space-y-2.5">
                        @foreach ($allBookings as $item)
                            <a href="{{ route('tracking', ['code' => $item->booking_code]) }}"
                               class="block border border-[#e2e8f0] rounded-[12px] p-3.5 space-y-1.5 hover:border-[#0B4A82] transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono font-bold text-[#0B4A82] text-[12px]">{{ $item->booking_code }}</span>
                                    @if ($item->warranty_expires_at && $item->warranty_expires_at->isFuture())
                                        <span class="bg-[#ecfdf5] border border-[#bbf7d0] text-[#065f46] font-semibold text-[10px] px-2 py-0.5 rounded-full">
                                            Garansi s/d {{ $item->warranty_expires_at->translatedFormat('d M Y') }}
                                        </span>
                                    @else
                                        <span class="bg-[#f1f5f9] text-[#64748b] font-semibold text-[10px] px-2 py-0.5 rounded-full">
                                            {{ $item->statusLabel() }}
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[13px] font-medium text-[#0f172a]">{{ $item->deviceFullName() }}</div>
                                <div class="text-[11px] text-[#475569]">{{ $item->scheduled_date?->translatedFormat('d M Y') }}</div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>

        {{-- TAB 2: Profil & Keamanan --}}
        <div id="portal-profil-panel" class="hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
                {{-- Profil & Alamat --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-6 space-y-4">
                    <div class="space-y-0.5">
                        <h2 class="font-heading font-bold text-[#0f172a] text-[16px]">Profil &amp; Alamat Tersimpan</h2>
                        <p class="text-[11px] text-[#64748b]">Dipakai otomatis saat booking servis berikutnya.</p>
                    </div>
                    <form method="POST" action="{{ route('customer.profile.update') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ $user->name }}" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0B4A82]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Nomor WhatsApp</label>
                            <input type="text" name="phone" value="{{ $user->phone }}" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0B4A82]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Alamat Utama (Auto-fill Kurir)</label>
                            <textarea name="address" rows="4" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] leading-[20px] resize-y focus:outline-none focus:border-[#0B4A82]">{{ $user->address }}</textarea>
                        </div>
                        <button type="submit" class="w-full bg-[#eff6ff] hover:bg-[#dbeafe] text-[#0B4A82] font-semibold text-[12px] py-2.5 rounded-[8px] transition-colors">
                            Simpan Perubahan Profil
                        </button>
                    </form>
                </section>

                {{-- Ganti Password --}}
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-6 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-[10px] bg-[#fef2f2] text-[#b91c1c] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">lock_reset</span>
                        </div>
                        <div>
                            <h2 class="font-heading font-bold text-[#0f172a] text-[15px]">Ganti Password</h2>
                            <p class="text-[11px] text-[#475569]">Minimal 8 karakter.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('customer.password.update') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Password Saat Ini</label>
                            <input type="password" name="current_password" autocomplete="current-password" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0B4A82]">
                            @error('current_password') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Password Baru</label>
                            <input type="password" name="password" autocomplete="new-password" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0B4A82]">
                            @error('password') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Ulangi Password Baru</label>
                            <input type="password" name="password_confirmation" autocomplete="new-password" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0B4A82]">
                        </div>
                        <button type="submit" class="w-full bg-[#0B4A82] hover:bg-[#083a66] text-white font-semibold text-[12px] py-2.5 rounded-[8px] transition-colors">
                            Simpan Password Baru
                        </button>
                    </form>
                </section>
            </div>
        </div>

        {{-- Help bar --}}
        <div class="border border-[#e2e8f0] rounded-[10px] px-4 py-3 text-[12px] text-[#475569] flex items-start sm:items-center gap-2">
            <span class="material-symbols-outlined text-[16px] text-[#0B4A82] shrink-0">support_agent</span>
            <span>
                Butuh bantuan terkait progres servis? Hubungi Admin Workshop via WhatsApp:
                <a href="https://wa.me/6285723621482" target="_blank" rel="noopener" class="font-semibold text-[#0B4A82] hover:underline">0857-2362-1482</a>.
            </span>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function switchPortalTab(tab) {
            const isRingkasan = tab === 'ringkasan';

            document.getElementById('portal-ringkasan-panel').classList.toggle('hidden', !isRingkasan);
            document.getElementById('portal-profil-panel').classList.toggle('hidden', isRingkasan);

            const active = 'px-4 py-2.5 text-[13px] font-semibold border-b-2 -mb-px transition-colors border-[#0B4A82] text-[#0B4A82]';
            const idle = 'px-4 py-2.5 text-[13px] font-semibold border-b-2 -mb-px transition-colors border-transparent text-[#64748b] hover:text-[#0B4A82]';

            document.getElementById('tab-ringkasan-btn').className = isRingkasan ? active : idle;
            document.getElementById('tab-profil-btn').className = isRingkasan ? idle : active;
        }
    </script>
@endpush
