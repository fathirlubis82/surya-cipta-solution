@extends('layouts.app')

@section('title', 'Profil Usaha — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1200px] mx-auto px-6 py-10 space-y-10">
        {{-- Hero Banner (D-02) --}}
        <section class="bg-[#0f4c81] rounded-[16px] p-8 sm:p-10 text-white grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="inline-block bg-[#1d4ed8] text-white font-semibold text-[12px] px-3 py-1 rounded-full">
                    Profil Perusahaan
                </span>
                <h1 class="font-heading font-extrabold text-[32px] sm:text-[40px] leading-[1.2]">
                    Tentang Surya Cipta Solution
                </h1>
                <p class="text-[#dbeafe] text-[15px] leading-[24px]">
                    Berawal dari layanan teknis berbasis jaringan lokal hingga kini bertransformasi menjadi pusat perbaikan elektronik modern dengan sistem booking terpusat dan pelacakan status secara transparan.
                </p>
            </div>
            <div class="lg:col-span-5 bg-white text-[#0f172a] rounded-[12px] p-6 space-y-4">
                <div class="flex items-center gap-3.5">
                    <img src="{{ asset('assets/images/owner-avatar.svg') }}" alt="Bapak Syahri Surya" class="w-16 h-16 rounded-full border border-[#e2e8f0]">
                    <div>
                        <div class="font-heading font-bold text-[16px]">Bapak Syahri Surya</div>
                        <div class="text-[12px] font-semibold text-[#0f4c81]">Pemilik &amp; Kepala Teknisi</div>
                    </div>
                </div>
                <p class="text-[#475569] text-[13px] leading-[20px] italic">
                    "Setiap perangkat pelanggan kami perlakukan dengan standar dokumentasi yang jujur. Tidak ada biaya tersembunyi dan setiap penggantian komponen selalu menggunakan suku cadang original."
                </p>
            </div>
        </section>

        {{-- Digital Transformation & Visi Misi --}}
        <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-6 space-y-4">
                <h2 class="font-heading font-bold text-[#0f172a] text-[24px] leading-[32px]">
                    Transformasi Digital dari hager.id ke Website Terpusat
                </h2>
                <p class="text-[#475569] text-[14px] leading-[22px]">
                    Sebelumnya, pencatatan pesanan dan informasi layanan Surya Cipta Solution tersebar di halaman direktori <span class="text-[#0f4c81] font-semibold">hager.id</span> dan percakapan WhatsApp manual, yang kerap menyulitkan pelanggan memantau progres unit mereka.
                </p>
                <p class="text-[#475569] text-[14px] leading-[22px]">
                    Kini, melalui portal terpusat Surya Cipta Solution, seluruh alur mulai dari pengajuan booking, foto kondisi awal perangkat, persetujuan estimasi biaya, pemesanan sparepart Pre-Order, hingga klaim garansi terdokumentasi rapi dalam satu sistem.
                </p>
            </div>
            <div class="lg:col-span-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-5 space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">visibility</span>
                    </div>
                    <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Visi Kami</h3>
                    <p class="text-[#475569] text-[13px] leading-[20px]">
                        Menjadi bengkel perbaikan elektronik rumah tangga dan kantor paling transparan dan terpercaya dengan standar layanan modern.
                    </p>
                </div>
                <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-5 space-y-2.5">
                    <div class="w-9 h-9 rounded-lg bg-[#fff7ed] text-[#f97316] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">flag</span>
                    </div>
                    <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Misi Kami</h3>
                    <p class="text-[#475569] text-[13px] leading-[20px]">
                        Memberikan diagnosa akurat, dokumentasi kondisi awal yang adil, serta jaminan suku cadang original bergaransi hingga 1 tahun.
                    </p>
                </div>
            </div>
        </section>

        {{-- Standar Operasional Workshop --}}
        <section class="space-y-5">
            <h2 class="font-heading font-bold text-[#0f172a] text-[24px]">Standar Operasional Workshop</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white border border-[#e2e8f0] rounded-[12px] p-6 space-y-3">
                    <div class="w-10 h-10 rounded-lg bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">photo_camera</span>
                    </div>
                    <h3 class="font-heading font-bold text-[#0f172a] text-[18px]">Dokumentasi Kondisi Awal Perangkat</h3>
                    <p class="text-[#475569] text-[14px] leading-[22px]">
                        Setiap unit yang masuk atau dijemput kurir wajib difoto dari berbagai sisi beserta catatan kelengkapan fisik (casing, kabel power, tombol/layar, aksesoris). Langkah ini melindungi pelanggan dan bengkel dari kesalahpahaman.
                    </p>
                </div>
                <div class="bg-white border border-[#e2e8f0] rounded-[12px] p-6 space-y-3">
                    <div class="w-10 h-10 rounded-lg bg-[#fff7ed] text-[#f97316] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">inventory_2</span>
                    </div>
                    <h3 class="font-heading font-bold text-[#0f172a] text-[18px]">Sistem Pre-Order (PO) Sparepart Transparan</h3>
                    <p class="text-[#475569] text-[14px] leading-[22px]">
                        Kami tidak menimbun suku cadang tiruan. Komponen pengganti dipesan langsung sesuai tipe perangkat Anda melalui sistem Pre-Order (PO) resmi sehingga keaslian dan kesesuaian spesifikasi terjamin 100%.
                    </p>
                </div>
            </div>
        </section>

        {{-- Bottom CTA Banner --}}
        <section class="bg-[#eff6ff] border border-[#bfdbfe] rounded-[16px] p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <h3 class="font-heading font-bold text-[#0f4c81] text-[20px]">Siap Memperbaiki Perangkat Anda?</h3>
                <p class="text-[#475569] text-[14px]">Jadwalkan penjemputan kurir atau antar langsung ke workshop kami dalam hitungan menit.</p>
            </div>
            <a href="{{ route('booking.index') }}"
               class="inline-flex items-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] px-6 py-3 rounded-[8px] shrink-0 transition-colors">
                <span>Buat Booking Sekarang</span>
                <img src="{{ asset('assets/figma/b13d9628967b0ad0.svg') }}" alt="" class="w-5 h-5 brightness-0 invert">
            </a>
        </section>
    </div>
@endsection
