@extends('layouts.admin')

@section('title', 'Pencatatan Kondisi Awal Perangkat — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="space-y-1">
                <div class="font-mono font-bold text-[#0f4c81] text-[13px]">{{ $booking?->booking_code ?? '-' }}</div>
                <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                    Pencatatan Kondisi Awal Perangkat
                </h1>
                <p class="text-[#475569] text-[13px]">
                    Dokumentasi fisik unit saat diterima untuk mencegah sengketa kondisi dengan pelanggan.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <select onchange="if(this.value) window.location.href=this.value"
                        class="bg-white border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[12px] font-mono font-semibold text-[#0f4c81]">
                    @foreach ($bookingsList as $item)
                        <option value="{{ route('admin.bookings.condition', $item) }}" {{ $booking?->id === $item->id ? 'selected' : '' }}>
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

        @if ($booking)
            @php $cond = $booking->condition; @endphp
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
                {{-- Left 7 Cols: Form Kondisi Awal (D-15) --}}
                <form method="POST" action="{{ route('admin.bookings.condition.update', $booking) }}" enctype="multipart/form-data"
                      class="xl:col-span-7 bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-5">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Merek</label>
                            <input type="text" name="brand" value="{{ old('brand', $cond?->brand ?? $booking->device_brand) }}"
                                   class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Model</label>
                            <input type="text" name="model" value="{{ old('model', $cond?->model ?? $booking->device_model) }}"
                                   class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-2">Checklist Kondisi Fisik</label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-[13px]">
                            <label class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="checklist_casing" value="1" {{ old('checklist_casing', $cond?->checklist_casing ?? true) ? 'checked' : '' }} class="accent-[#0f4c81]">
                                <span>Casing / Bodi (Goresan Halus)</span>
                            </label>
                            <label class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="checklist_power_cable" value="1" {{ old('checklist_power_cable', $cond?->checklist_power_cable ?? true) ? 'checked' : '' }} class="accent-[#0f4c81]">
                                <span>Kabel Power (Utuh)</span>
                            </label>
                            <label class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="checklist_buttons_panel" value="1" {{ old('checklist_buttons_panel', $cond?->checklist_buttons_panel ?? true) ? 'checked' : '' }} class="accent-[#0f4c81]">
                                <span>Tombol / Layar Panel (Normal)</span>
                            </label>
                            <label class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" name="checklist_accessories" value="1" {{ old('checklist_accessories', $cond?->checklist_accessories ?? true) ? 'checked' : '' }} class="accent-[#0f4c81]">
                                <span>Kelengkapan Aksesoris (Selang)</span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1.5">Catatan Kondisi Awal</label>
                        <textarea name="initial_notes" rows="3"
                                  class="w-full border border-[#cbd5e1] focus:border-[#0f4c81] focus:outline-none rounded-[8px] px-3.5 py-2.5 text-[13px]">{{ old('initial_notes', $cond?->initial_notes) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-[12px] font-semibold text-[#0f172a]">Unggah Foto Kondisi Fisik</label>
                        <input type="text" name="photo_caption" placeholder="Keterangan foto (misal: Sisi Belakang & Segel)"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3.5 py-2 text-[12px]">
                        <label class="block bg-[#f8fafc] border-2 border-dashed border-[#cbd5e1] hover:border-[#0f4c81] rounded-[12px] p-5 text-center cursor-pointer">
                            <input type="file" name="photos[]" multiple accept="image/png,image/jpeg,image/webp" class="hidden" onchange="document.getElementById('admin-photo-lbl').innerText = this.files.length + ' foto siap diunggah'">
                            <span class="material-symbols-outlined text-[#0f4c81] text-[26px] block mb-1">add_a_photo</span>
                            <span id="admin-photo-lbl" class="text-[12px] font-medium text-[#475569]">Klik atau seret beberapa foto kondisi fisik unit ke sini</span>
                        </label>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] px-6 py-2.5 rounded-[8px]">
                            <img src="{{ asset('assets/figma/2f790050a54dbfd6.svg') }}" alt="" class="w-4 h-4 brightness-0 invert">
                            <span>Simpan Dokumentasi Kondisi Awal</span>
                        </button>
                    </div>
                </form>

                {{-- Right 5 Cols: Galeri Foto Kondisi Awal Tersimpan --}}
                <aside class="xl:col-span-5 bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[17px]">Galeri Foto Kondisi Awal Tersimpan</h2>
                    <div class="space-y-4">
                        @forelse ($booking->photos as $photo)
                            <div class="border border-[#e2e8f0] rounded-[12px] overflow-hidden bg-[#f8fafc]">
                                <img src="{{ $photo->publicUrl() }}" alt="{{ $photo->caption }}" loading="lazy" decoding="async" class="w-full h-44 object-cover">
                                <div class="px-4 py-2.5 bg-white border-t border-[#e2e8f0] flex items-center justify-between text-[12px]">
                                    <span class="font-semibold text-[#0f172a]">{{ $photo->caption }}</span>
                                    <span class="font-mono text-[#64748b] text-[11px]">{{ $photo->captured_at?->translatedFormat('d M Y, H:i') }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center text-[13px] text-[#64748b] bg-[#f8fafc] rounded-[12px] border border-dashed border-[#cbd5e1]">
                                Belum ada foto dokumentasi untuk unit ini.
                            </div>
                        @endforelse
                    </div>
                </aside>
            </div>
        @endif
    </div>
@endsection
