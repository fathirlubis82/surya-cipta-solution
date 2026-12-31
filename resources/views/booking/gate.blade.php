@extends('layouts.app')

@section('title', 'Gerbang Booking (Wajib Login) — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1200px] mx-auto px-6 py-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- Left 7 Cols: Locked Booking Form Preview (D-21) --}}
            <section class="lg:col-span-7 bg-white border border-[#e2e8f0] rounded-[16px] p-6 sm:p-8 space-y-6 opacity-90">
                <div class="pb-4 border-b border-[#e2e8f0] flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 class="font-heading font-bold text-[#0f172a] text-[22px]">Formulir Booking Servis</h1>
                        <p class="text-[#475569] text-[13px]">Isi data perangkat, keluhan, dan jadwal penjemputan kurir.</p>
                    </div>
                    <span class="inline-flex items-center gap-1 bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] font-semibold text-[11px] px-3 py-1 rounded-full">
                        <span class="material-symbols-outlined text-[14px]">lock</span>
                        <span>Terkunci</span>
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pointer-events-none select-none opacity-60">
                    <div>
                        <label class="block text-[12px] font-semibold text-[#475569] mb-1">Nama Pelanggan</label>
                        <div class="bg-[#f1f5f9] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 text-[13px] text-[#64748b]">Otomatis dari profil akun</div>
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#475569] mb-1">Nomor WhatsApp</label>
                        <div class="bg-[#f1f5f9] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 text-[13px] text-[#64748b]">Otomatis dari profil akun</div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[12px] font-semibold text-[#475569] mb-1">Jenis Perangkat &amp; Keluhan</label>
                        <div class="bg-[#f1f5f9] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 text-[13px] text-[#64748b]">Pilih kategori (Mesin Cuci, Laptop, Printer, dll.) &amp; deskripsi keluhan</div>
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-[12px] font-semibold text-[#475569] mb-1">Alamat Penjemputan &amp; Jadwal Kurir</label>
                        <div class="bg-[#f1f5f9] border border-[#e2e8f0] rounded-[8px] px-3.5 py-2.5 text-[13px] text-[#64748b]">Pilih alamat tersimpan &amp; slot jam penjemputan</div>
                    </div>
                </div>

                <div class="bg-[#eff6ff] border border-[#bfdbfe] rounded-[12px] p-4 flex items-start gap-3 text-[13px] text-[#0f4c81]">
                    <span class="material-symbols-outlined text-[20px] shrink-0">info</span>
                    <span>
                        Formulir booking terhubung dengan akun pelanggan agar riwayat servis, foto kondisi awal, dan sertifikat garansi digital tersimpan aman.
                    </span>
                </div>
            </section>

            {{-- Right 5 Cols: Auth Required Gate Card --}}
            <aside class="lg:col-span-5 bg-white border-2 border-[#0f4c81] rounded-[16px] p-6 sm:p-8 space-y-5 shadow-sm">
                <div class="w-12 h-12 rounded-[12px] bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center">
                    <span class="material-symbols-outlined text-[26px]">verified_user</span>
                </div>

                <div class="space-y-2">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[22px] leading-[28px]">
                        Masuk Terlebih Dahulu untuk Booking
                    </h2>
                    <p class="text-[#475569] text-[13px] leading-[20px]">
                        Dengan masuk akun, data penjemputan, foto kondisi awal perangkat, dan sertifikat garansi 1 tahun akan tersimpan aman di dashboard Anda.
                    </p>
                </div>

                <ul class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-4 space-y-2 text-[12px] text-[#334155]">
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-[#16a34a]">check_circle</span>
                        <span>Auto-fill nama, WhatsApp &amp; alamat tersimpan</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-[#16a34a]">check_circle</span>
                        <span>Pantau progres &amp; foto kondisi awal real-time</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-[#16a34a]">check_circle</span>
                        <span>Simpan sertifikat garansi resmi s/d 1 tahun</span>
                    </li>
                </ul>

                <div class="space-y-2.5">
                    <a href="{{ route('login') }}"
                       class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[14px] py-3 px-4 rounded-[8px] flex items-center justify-center gap-2 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">login</span>
                        <span>Masuk / Daftar Akun</span>
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection
