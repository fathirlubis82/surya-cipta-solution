@extends('layouts.admin')

@section('title', 'Kelola Katalog, Tarif & Garansi — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div>
            <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                Kelola Katalog, Tarif &amp; Garansi
            </h1>
            <p class="text-[#475569] text-[13px]">
                Tambah, ubah, atau hapus layanan. Semua perubahan langsung tampil di halaman pelanggan dan formulir booking.
            </p>
        </div>

        {{-- Tambah Layanan Baru --}}
        <details class="bg-white border border-[#e2e8f0] rounded-[16px] group">
            <summary class="list-none cursor-pointer px-5 py-4 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-[8px] bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">add_box</span>
                    </div>
                    <div>
                        <div class="font-heading font-bold text-[#0f172a] text-[15px]">Tambah Layanan Baru</div>
                        <div class="text-[11px] text-[#64748b]">Muncul otomatis di katalog &amp; formulir booking pelanggan.</div>
                    </div>
                </div>
                <span class="material-symbols-outlined text-[#64748b] group-open:rotate-180 transition-transform">expand_more</span>
            </summary>

            <form method="POST" action="{{ route('admin.catalog.category.store') }}" class="px-5 pb-5 grid grid-cols-1 md:grid-cols-2 gap-3 border-t border-[#e2e8f0] pt-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Nama Layanan*</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kulkas"
                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Ikon*</label>
                    <select name="icon_name" required class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                        @foreach (['home_repair_service' => 'Perkakas umum', 'kitchen' => 'Dapur', 'local_laundry_service' => 'Mesin cuci', 'water_drop' => 'Dispenser / air', 'local_fire_department' => 'Kompor / pemanas', 'print' => 'Printer', 'laptop_mac' => 'Laptop / komputer', 'videocam' => 'CCTV / kamera', 'ac_unit' => 'AC / pendingin', 'phone_iphone' => 'HP / gadget', 'microwave' => 'Microwave / oven', 'build' => 'Servis umum'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('icon_name') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Tarif Min (Rp)*</label>
                    <input type="number" name="min_price" value="{{ old('min_price') }}" min="0" required
                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 font-mono text-[13px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Tarif Maks (Rp)*</label>
                    <input type="number" name="max_price" value="{{ old('max_price') }}" min="0" required
                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 font-mono text-[13px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Label Garansi</label>
                    <input type="text" name="warranty_label" value="{{ old('warranty_label') }}" placeholder="Garansi s/d 1 Tahun"
                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px]">
                </div>
                <div>
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Deskripsi Singkat</label>
                    <input type="text" name="short_description" value="{{ old('short_description') }}" placeholder="Penanganan khusus untuk..."
                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px]">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Gejala Umum (satu per baris)</label>
                    <textarea name="symptoms_text" rows="3" placeholder="Tidak dingin&#10;Suara bising&#10;Bocor"
                              class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px]">{{ old('symptoms_text') }}</textarea>
                </div>
                <div class="md:col-span-2 flex justify-end">
                    <button type="submit" class="bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[12px] px-5 py-2.5 rounded-[8px] transition-colors">
                        Tambah ke Katalog
                    </button>
                </div>
            </form>
        </details>

        {{-- Daftar Layanan --}}
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h2 class="font-heading font-bold text-[#0f172a] text-[17px]">Daftar Layanan</h2>
                <span class="text-[11px] font-semibold text-[#64748b]">{{ $categories->count() }} layanan</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                @foreach ($categories as $cat)
                    <div class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 space-y-4 flex flex-col">
                        <form method="POST" action="{{ route('admin.catalog.category.update', $cat) }}" class="space-y-4 flex-1">
                            @csrf
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-9 h-9 rounded-[8px] bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center shrink-0">
                                        <span class="material-symbols-outlined text-[20px]">{{ $cat->icon_name }}</span>
                                    </div>
                                    <h2 class="font-heading font-bold text-[#0f172a] text-[16px] truncate">{{ $cat->name }}</h2>
                                </div>
                                <span class="font-semibold text-[11px] px-2.5 py-0.5 rounded-full shrink-0 {{ $cat->is_active ? 'bg-[#ecfdf5] text-[#065f46]' : 'bg-[#f1f5f9] text-[#64748b]' }}">
                                    {{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Tarif Min (Rp)</label>
                                    <input type="number" name="min_price" value="{{ $cat->min_price }}" min="0"
                                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 font-mono text-[13px]">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-[#475569] mb-1">Tarif Maks (Rp)</label>
                                    <input type="number" name="max_price" value="{{ $cat->max_price }}" min="0"
                                           class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 font-mono text-[13px]">
                                </div>
                            </div>

                            <div>
                                <label class="block text-[11px] font-semibold text-[#475569] mb-1">Label Garansi</label>
                                <input type="text" name="warranty_label" value="{{ $cat->warranty_label }}"
                                       class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px]">
                            </div>

                            <label class="flex items-center gap-2 text-[12px] text-[#475569] cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" {{ $cat->is_active ? 'checked' : '' }} class="accent-[#0f4c81]">
                                <span>Tampilkan di website pelanggan</span>
                            </label>

                            <button type="submit" class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[12px] py-2.5 rounded-[8px] transition-colors">
                                Simpan Tarif {{ $cat->name }}
                            </button>
                        </form>

                        <form method="POST" action="{{ route('admin.catalog.category.destroy', $cat) }}" class="pt-3 border-t border-[#e2e8f0]"
                              onsubmit="return confirm('Hapus layanan {{ $cat->name }}? {{ $cat->bookings_count > 0 ? 'Layanan ini punya riwayat booking, jadi akan dinonaktifkan saja.' : 'Tindakan ini tidak bisa dibatalkan.' }}');">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#b91c1c] hover:underline">
                                <span class="material-symbols-outlined text-[14px]">delete</span>
                                <span>Hapus Layanan</span>
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Warranty Policy Editor --}}
        <form method="POST" action="{{ route('admin.catalog.warranty.update') }}"
              class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
            @csrf
            <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Ketentuan Garansi Resmi</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Durasi Garansi Sparepart Original</label>
                    <select name="warranty_policy_duration" class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2.5 text-[13px]">
                        @foreach (['Hingga 1 Tahun (Kebijakan Resmi)', '3 – 6 Bulan (Standar Komponen)', '1 Tahun Penuh (Premium Original)'] as $opt)
                            <option value="{{ $opt }}" {{ $warrantyDuration === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Penjelasan Kebijakan Garansi</label>
                    <textarea name="warranty_policy_notes" rows="2" class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2 text-[13px]">{{ $warrantyNotes }}</textarea>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[13px] px-6 py-2.5 rounded-[8px]">
                    Simpan Kebijakan Garansi
                </button>
            </div>
        </form>
    </div>
@endsection
