@extends('layouts.app')

@section('title', 'Lokasi Workshop & Kontak Usaha — Surya Cipta Solution')

@section('content')
    <div class="max-w-[1100px] mx-auto px-6 py-12 space-y-8">
        <div class="space-y-1">
            <h1 class="font-heading font-bold text-[#0f172a] text-[32px] leading-[40px] tracking-[-0.25px]">
                Lokasi Workshop &amp; Kontak Usaha
            </h1>
            <p class="text-[#475569] text-[14px]">
                Kunjungi workshop kami atau hubungi Bapak Syahri Surya secara langsung untuk konsultasi kerusakan perangkat Anda.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left 7 cols: Map + Workshop Address + Operational Hours --}}
            <div class="lg:col-span-7 bg-white border border-[#e2e8f0] rounded-[16px] overflow-hidden">
                <div class="h-[240px] sm:h-[280px] bg-[#eef2f6] border-b border-[#e2e8f0]">
                    <iframe
                        src="https://maps.google.com/maps?q={{ urlencode($address) }}&amp;z=15&amp;output=embed"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Peta lokasi workshop Surya Cipta Solution"></iframe>
                </div>
                <div class="p-6 space-y-6">
                    <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-5 space-y-3">
                        <div class="space-y-1">
                            <h2 class="font-heading font-bold text-[#0f4c81] text-[16px]">Workshop Surya Cipta Solution</h2>
                            <p class="text-[#475569] text-[13px]">{{ $address }}</p>
                        </div>
                        <a href="https://maps.google.com/?q={{ urlencode($address) }}" target="_blank" rel="noopener"
                           class="inline-flex items-center gap-2 bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[13px] px-4 py-2.5 rounded-[8px] transition-colors">
                            <img src="{{ asset('assets/figma/a9d388aae17f627a.svg') }}" alt="" class="w-4 h-4 brightness-0 invert">
                            <span>Buka Petunjuk Arah (Google Maps)</span>
                        </a>
                    </div>

                    <div class="space-y-3">
                        <h3 class="font-heading font-bold text-[#0f172a] text-[16px]">Jam Operasional Workshop</h3>
                        <div class="divide-y divide-[#e2e8f0] text-[13px]">
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <span class="font-semibold text-[#0f172a]">Senin – Jumat</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-[#475569]">08.30 – 17.30 WIB</span>
                                    <span class="bg-[#ecfdf5] text-[#065f46] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Buka</span>
                                </div>
                            </div>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <span class="font-semibold text-[#0f172a]">Sabtu</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-[#475569]">09.00 – 15.00 WIB</span>
                                    <span class="bg-[#ecfdf5] text-[#065f46] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Buka</span>
                                </div>
                            </div>
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <span class="font-semibold text-[#0f172a]">Minggu &amp; Hari Libur Nasional</span>
                                <div class="flex items-center gap-3">
                                    <span class="text-[#475569]">Tutup (Terima Booking Online)</span>
                                    <span class="bg-[#f1f5f9] text-[#475569] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">Libur</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right 5 cols: WhatsApp Card + Email Card --}}
            <div class="lg:col-span-5 space-y-6">
                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <div class="flex items-center gap-2 text-[#0f172a] font-heading font-bold text-[16px]">
                        <span class="material-symbols-outlined text-[#16a34a] text-[22px]">chat</span>
                        <span>WhatsApp</span>
                    </div>
                    <div class="font-mono font-bold text-[#0f172a] text-[24px] tracking-tight">{{ $whatsapp }}</div>
                    <p class="text-[#475569] text-[13px] leading-[20px]">
                        Konsultasi cepat gejala kerusakan, konfirmasi estimasi biaya, dan koordinasi kurir antar-jemput.
                    </p>
                    <a href="https://wa.me/6285723621482" target="_blank" rel="noopener"
                       class="w-full bg-[#16a34a] hover:bg-[#15803d] text-white font-semibold text-[14px] py-3 px-6 rounded-[8px] inline-flex items-center justify-center gap-2 transition-colors">
                        <img src="{{ asset('assets/figma/d2e3fe764839e1dc.svg') }}" alt="" class="w-5 h-5 brightness-0 invert">
                        <span>Chat WhatsApp</span>
                    </a>
                </section>

                <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                    <div class="flex items-center gap-2 text-[#0f172a] font-heading font-bold text-[16px]">
                        <span class="material-symbols-outlined text-[#0f4c81] text-[22px]">mail</span>
                        <span>Email</span>
                    </div>
                    <div class="font-mono font-semibold text-[#0f4c81] text-[14px] break-all">{{ $email }}</div>
                    <p class="text-[#475569] text-[13px] leading-[20px]">
                        Untuk pertanyaan, kerja sama perawatan perangkat kantor, atau pengiriman invoice.
                    </p>
                    <a href="{{ route('booking.index') }}"
                       class="w-full bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] py-3 px-6 rounded-[8px] inline-flex items-center justify-center transition-colors">
                        Buat Booking Servis Online
                    </a>
                </section>
            </div>
        </div>
    </div>
@endsection
