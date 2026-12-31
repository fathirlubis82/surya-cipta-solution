@extends('layouts.app')

@section('title', ($errors->any() ? 'Formulir Booking Servis (Validasi Error)' : 'Formulir Booking Servis') . ' — Surya Cipta Solution')

@section('content')
    @php
        $hasErrors = $errors->any();
        $errorList = $errors->all();
    @endphp

    <div class="max-w-[1100px] mx-auto px-6 py-10 space-y-6">
        <div class="space-y-1">
            <h1 class="font-heading font-bold text-[#0f172a] text-[28px] sm:text-[32px] leading-[40px] tracking-[-0.25px]">
                {{ $hasErrors ? 'Formulir Booking Servis (Validasi Error)' : 'Formulir Booking Servis' }}
            </h1>
            <p class="text-[#475569] text-[14px]">
                {{ $hasErrors
                    ? 'Periksa kembali kolom yang ditandai merah sebelum mengirimkan permintaan servis Anda.'
                    : 'Lengkapi data perangkat dan jadwal Anda untuk mendapatkan ID Booking resmi.' }}
            </p>
        </div>

        {{-- Alert Validation Error Banner (D-06) --}}
        @if ($hasErrors)
            <div class="bg-[#fef2f2] border border-[#ef4444] rounded-[12px] p-5 flex items-start gap-3">
                <span class="material-symbols-outlined text-[#dc2626] text-[22px] mt-0.5">error</span>
                <div class="space-y-1.5 text-[13px] text-[#991b1b]">
                    <div class="font-heading font-bold text-[15px]">
                        Mohon perbaiki {{ count($errorList) }} kesalahan pengisian berikut sebelum mengirim booking
                    </div>
                    <ul class="space-y-0.5 list-disc list-inside">
                        @foreach ($errorList as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left 8 cols: Form --}}
            <form method="POST" action="{{ route('booking.store') }}" enctype="multipart/form-data"
                  class="lg:col-span-8 bg-white border border-[#e2e8f0] rounded-[16px] p-6 sm:p-8 space-y-5">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-[12px] mb-1.5 {{ $errors->has('customer_name') ? 'text-[#b91c1c]' : 'text-[#0f172a]' }}">
                            Nama Lengkap*
                        </label>
                        <input type="text" name="customer_name"
                               value="{{ old('customer_name', $user?->name) }}"
                               placeholder="Masukkan nama lengkap Anda"
                               class="w-full bg-white border rounded-[8px] px-3.5 py-2.5 text-[13px] focus:outline-none {{ $errors->has('customer_name') ? 'border-[#ef4444] bg-[#fef2f2]/40' : 'border-[#cbd5e1] focus:border-[#0f4c81]' }}">
                        @if ($errors->has('customer_name'))
                            <p class="text-[11px] text-[#dc2626] mt-1">{{ $errors->first('customer_name') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block font-semibold text-[12px] mb-1.5 {{ $errors->has('whatsapp') || $errors->has('whatsapp_digits') ? 'text-[#b91c1c]' : 'text-[#0f172a]' }}">
                            Nomor Telepon / WhatsApp*
                        </label>
                        <input type="text" name="whatsapp"
                               value="{{ old('whatsapp', $user?->phone) }}"
                               placeholder="08xxxxxxxxxx"
                               class="w-full bg-white border rounded-[8px] px-3.5 py-2.5 text-[13px] focus:outline-none {{ $errors->has('whatsapp') || $errors->has('whatsapp_digits') ? 'border-[#ef4444] bg-[#fef2f2]/40' : 'border-[#cbd5e1] focus:border-[#0f4c81]' }}">
                        @if ($errors->has('whatsapp') || $errors->has('whatsapp_digits'))
                            <p class="text-[11px] text-[#dc2626] mt-1">{{ $errors->first('whatsapp') ?: $errors->first('whatsapp_digits') }}</p>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-[12px] text-[#0f172a] mb-1.5">Jenis Perangkat*</label>
                        <select id="service_category_id" name="service_category_id"
                                class="w-full bg-white border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                        data-name="{{ $cat->name }}"
                                        data-range="{{ $cat->formattedFullRange() }}"
                                        data-warranty="{{ $cat->warranty_label }}"
                                        {{ (int) old('service_category_id', $selectedCategory?->id) === $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block font-semibold text-[12px] text-[#0f172a] mb-1.5">Merek &amp; Model Perangkat</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="text" name="device_brand" value="{{ old('device_brand') }}" placeholder="Merek (LG/Asus)"
                                   class="w-full bg-white border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3 py-2.5 text-[13px]">
                            <input type="text" name="device_model" value="{{ old('device_model') }}" placeholder="Model/Tipe"
                                   class="w-full bg-white border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3 py-2.5 text-[13px]">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-[12px] mb-1.5 {{ $errors->has('complaint') ? 'text-[#b91c1c]' : 'text-[#0f172a]' }}">
                        Deskripsi Keluhan*
                    </label>
                    <textarea name="complaint" rows="3" placeholder="Jelaskan kendala perangkat secara rinci..."
                              class="w-full bg-white border rounded-[8px] px-3.5 py-2.5 text-[13px] focus:outline-none {{ $errors->has('complaint') ? 'border-[#ef4444] bg-[#fef2f2]/40' : 'border-[#cbd5e1] focus:border-[#0f4c81]' }}">{{ old('complaint') }}</textarea>
                    @if ($errors->has('complaint'))
                        <p class="text-[11px] text-[#dc2626] mt-1">{{ $errors->first('complaint') }}</p>
                    @endif
                </div>

                {{-- Upload Foto Kondisi Awal --}}
                <div>
                    <label class="block font-semibold text-[12px] text-[#0f172a] mb-1.5">Unggah Foto Kondisi Perangkat (Opsional)</label>
                    <label class="block bg-[#f8fafc] border-2 border-dashed border-[#cbd5e1] hover:border-[#0f4c81] rounded-[12px] p-5 text-center cursor-pointer transition-colors">
                        <input type="file" name="photos[]" multiple accept="image/png,image/jpeg,image/webp" class="hidden" onchange="document.getElementById('photo-count-label').innerText = this.files.length + ' foto dipilih';">
                        <span class="material-symbols-outlined text-[#0f4c81] text-[28px] block mb-1">cloud_upload</span>
                        <div class="font-semibold text-[13px] text-[#0f172a]" id="photo-count-label">Tarik &amp; lepas foto perangkat di sini, atau klik untuk memilih file</div>
                        <div class="text-[11px] text-[#64748b] mt-0.5">Format JPG/PNG maksimal 5 MB per foto</div>
                    </label>
                </div>

                {{-- Pilihan Metode Layanan --}}
                <div>
                    <label class="block font-semibold text-[12px] text-[#0f172a] mb-2">Pilihan Metode Layanan*</label>
                    @php $method = old('service_method', 'pickup'); @endphp
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="border-2 rounded-[12px] p-4 cursor-pointer flex items-start gap-2.5 {{ $method === 'pickup' ? 'border-[#0f4c81] bg-[#eff6ff]/40' : 'border-[#e2e8f0]' }}">
                            <input type="radio" name="service_method" value="pickup" {{ $method === 'pickup' ? 'checked' : '' }} class="mt-1 accent-[#0f4c81]" onchange="togglePickupAddress(true)">
                            <div>
                                <div class="font-semibold text-[13px] text-[#0f4c81]">Antar-Jemput Kurir</div>
                                <div class="text-[11px] text-[#475569]">Teknisi menjemput unit ke alamat Anda dan mendokumentasikan kondisi awal.</div>
                            </div>
                        </label>
                        <label class="border-2 rounded-[12px] p-4 cursor-pointer flex items-start gap-2.5 {{ $method === 'dropoff' ? 'border-[#0f4c81] bg-[#eff6ff]/40' : 'border-[#e2e8f0]' }}">
                            <input type="radio" name="service_method" value="dropoff" {{ $method === 'dropoff' ? 'checked' : '' }} class="mt-1 accent-[#0f4c81]" onchange="togglePickupAddress(false)">
                            <div>
                                <div class="font-semibold text-[13px] text-[#0f172a]">Antar Langsung ke Workshop</div>
                                <div class="text-[11px] text-[#475569]">Bawa unit langsung ke Jl. Raya Teknologi No. 88 sesuai jam operasional.</div>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="pickup-address-wrap">
                    <label class="block font-semibold text-[12px] text-[#0f172a] mb-1.5">Alamat Lengkap Penjemputan*</label>
                    <input type="text" name="pickup_address"
                           value="{{ old('pickup_address', $user?->address) }}"
                           class="w-full bg-white border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                    @error('pickup_address')
                        <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block font-semibold text-[12px] text-[#0f172a] mb-1.5">Tanggal Jadwal*</label>
                        <input type="date" name="scheduled_date" value="{{ old('scheduled_date', now()->addDay()->toDateString()) }}"
                               class="w-full bg-white border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                    </div>
                    <div>
                        <label class="block font-semibold text-[12px] text-[#0f172a] mb-1.5">Slot Waktu Jadwal*</label>
                        <select name="scheduled_slot" class="w-full bg-white border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                            @foreach (['Pagi (09.00 – 12.00 WIB)', 'Siang (13.00 – 16.00 WIB)', 'Sore (16.00 – 17.30 WIB)'] as $slot)
                                <option value="{{ $slot }}" {{ old('scheduled_slot') === $slot ? 'selected' : '' }}>{{ $slot }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-4 border-t border-[#e2e8f0] flex flex-wrap items-center justify-between gap-3">
                    @if ($hasErrors)
                        <a href="{{ route('booking.form') }}"
                           class="inline-flex items-center gap-1.5 bg-white border border-[#cbd5e1] hover:border-[#0f4c81] text-[#0f172a] font-semibold text-[13px] px-4 py-2.5 rounded-[8px]">
                            <span>← Kembali ke Form Normal</span>
                        </a>
                    @endif

                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] px-7 py-3 rounded-[8px] transition-colors">
                        <img src="{{ asset('assets/figma/14ff712fabaa5d52.svg') }}" alt="" class="w-5 h-5 brightness-0 invert">
                        <span>{{ $hasErrors ? 'Perbaiki & Kirim Ulang' : 'Kirim Permintaan Booking' }}</span>
                    </button>
                </div>
            </form>

            {{-- Right 4 cols: Summary + Rules --}}
            <aside class="lg:col-span-4 space-y-5">
                <div class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[16px]">Ringkasan Estimasi Awal</h2>
                    <dl class="space-y-2.5 text-[13px]">
                        <div class="flex items-center justify-between">
                            <dt class="text-[#475569]">Kategori</dt>
                            <dd id="summary-cat" class="font-semibold text-[#0f172a]">{{ $selectedCategory?->name ?? 'Mesin Cuci' }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#475569]">Kisaran Tarif</dt>
                            <dd id="summary-range" class="font-mono font-bold text-[#0f4c81]">{{ $selectedCategory?->formattedFullRange() ?? 'Rp 120.000 – Rp 450.000' }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#475569]">Garansi Sparepart</dt>
                            <dd id="summary-warranty" class="font-semibold text-[#15803d]">{{ $selectedCategory?->warranty_label ?? 's/d 1 Tahun' }}</dd>
                        </div>
                    </dl>
                    <p class="pt-3 border-t border-[#e2e8f0] text-[11px] leading-[17px] text-[#64748b]">
                        Biaya final ditetapkan setelah pemeriksaan teknisi. Anda berhak menyetujui atau membatalkan sebelum pengerjaan dilakukan.
                    </p>
                </div>

                @if ($hasErrors)
                    <div class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-3">
                        <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Panduan Pengisian Valid</h3>
                        <ul class="space-y-2 text-[12px] text-[#475569]">
                            <li>• Pastikan nomor WhatsApp aktif hanya menggunakan angka (contoh: 08xxxxxxxxxx).</li>
                            <li>• Jelaskan gejala utama seperti lampu berkedip, mati total, atau bocor agar teknisi menyiapkan alat cek yang tepat.</li>
                        </ul>
                    </div>
                @else
                    <div class="bg-[#eff6ff] border border-[#bfdbfe] rounded-[16px] p-6 space-y-3">
                        <div class="flex items-center gap-2 font-heading font-bold text-[#0f4c81] text-[15px]">
                            <img src="{{ asset('assets/figma/67dd86b210c15344.svg') }}" alt="" class="w-5 h-5">
                            <span>Aturan Penjemputan Kurir</span>
                        </div>
                        <ul class="space-y-2 text-[12px] leading-[18px] text-[#334155]">
                            <li>• Kurir resmi mengenakan seragam Surya Cipta Solution.</li>
                            <li>• Kondisi fisik unit difoto bersama pelanggan saat serah terima.</li>
                            <li>• Notifikasi ID Booking dikirim otomatis setelah formulir terkirim.</li>
                        </ul>
                    </div>
                @endif
            </aside>
        </div>
    </div>

    @push('scripts')
        <script>
            const catSelect = document.getElementById('service_category_id');
            if (catSelect) {
                catSelect.addEventListener('change', function () {
                    const opt = this.options[this.selectedIndex];
                    document.getElementById('summary-cat').innerText = opt.dataset.name || '';
                    document.getElementById('summary-range').innerText = opt.dataset.range || '';
                    document.getElementById('summary-warranty').innerText = opt.dataset.warranty || '';
                });
            }
            function togglePickupAddress(show) {
                const wrap = document.getElementById('pickup-address-wrap');
                if (wrap) wrap.style.display = show ? 'block' : 'none';
            }
        </script>
    @endpush
@endsection
