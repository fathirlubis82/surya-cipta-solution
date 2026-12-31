@extends('layouts.app')

@section('title', 'Beranda — Surya Cipta Solution')

@section('content')
    {{-- Hero Section --}}
    <section class="bg-white border-b border-[#e2e8f0]">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 py-10 sm:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-7">
                <h1 class="font-heading font-extrabold text-[#0f172a] text-[30px] sm:text-[40px] lg:text-[44px] leading-[1.16] tracking-[-0.5px]">
                    Perbaikan Elektronik Rumah Tangga &amp; Kantor, Dikerjakan Langsung oleh Teknisi Berpengalaman
                </h1>

                <p class="mt-5 text-[#475569] text-[14px] sm:text-[16px] leading-[24px] max-w-[620px]">
                    Ditangani Bapak Syahri Surya bersama tim teknisi: kondisi awal perangkat didokumentasikan, biaya disepakati sebelum pengerjaan, dan setiap penggantian sparepart bergaransi resmi.
                </p>

                <div class="mt-7 flex flex-col sm:flex-row gap-3 sm:gap-4">
                    <a href="{{ route('booking.index') }}"
                       class="inline-flex items-center justify-center bg-[#F26500] hover:bg-[#d95a00] text-white font-semibold text-[14px] px-6 py-3.5 rounded-[8px] transition-colors">
                        Booking Servis Sekarang
                    </a>
                    <a href="{{ route('catalog') }}"
                       class="inline-flex items-center justify-center border border-[#cbd5e1] hover:border-[#0B4A82] text-[#0B4A82] font-semibold text-[14px] px-6 py-3.5 rounded-[8px] transition-colors">
                        Lihat Katalog Tarif
                    </a>
                </div>

                <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-[12px] sm:text-[13px] text-[#475569]">
                    @foreach (['Garansi s/d 1 Tahun', 'Antar-Jemput', 'Estimasi Transparan'] as $guarantee)
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#0B4A82] shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path d="M4 10.5 8 14.5 16 5.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            {{ $guarantee }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Foto workshop + CTA lacak servis --}}
            <div class="lg:col-span-5">
                <figure class="rounded-[16px] overflow-hidden border border-[#e2e8f0] bg-white shadow-[0_1px_2px_rgba(0,0,0,0.04)]">
                    <img src="{{ asset('assets/images/hero-technician.jpg') }}"
                         alt="Teknisi Surya Cipta Solution memperbaiki perangkat elektronik di workshop"
                         fetchpriority="high"
                         class="w-full h-[240px] sm:h-[300px] lg:h-[280px] object-cover">

                    <figcaption class="bg-white border-t border-[#e2e8f0] p-4 sm:p-5">
                        @auth
                            <form action="{{ route('tracking') }}" method="GET" class="space-y-2.5">
                                <label for="quick-track-code" class="block font-heading font-semibold text-[#0f172a] text-[13px]">Lacak Progres Servis</label>
                                <div class="flex gap-2">
                                    <input id="quick-track-code" type="text" name="code" placeholder="Masukkan ID Booking"
                                           class="flex-1 min-w-0 bg-white border border-[#cbd5e1] focus:border-[#0B4A82] focus:outline-none rounded-[8px] px-3.5 py-2.5 font-mono text-[12px] text-[#0f172a]">
                                    <button type="submit" class="bg-[#0B4A82] hover:bg-[#083a66] text-white font-semibold text-[12px] px-4 rounded-[8px] transition-colors">Lacak</button>
                                </div>
                            </form>
                        @else
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div>
                                    <div class="font-heading font-semibold text-[#0f172a] text-[13px]">Lacak Progres Servis</div>
                                    <div class="text-[11px] text-[#64748b]">Pantau status perbaikan unit Anda.</div>
                                </div>
                                <a href="{{ route('login') }}"
                                   class="inline-flex items-center justify-center bg-[#0B4A82] hover:bg-[#083a66] text-white font-semibold text-[12px] px-4 py-2.5 rounded-[8px] transition-colors shrink-0">
                                    Masuk untuk Lacak Servis
                                </a>
                            </div>
                        @endauth
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Section: 6 Layanan Prioritas Kami --}}
    <section class="py-8 sm:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-6 sm:space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 sm:gap-4">
                <div class="space-y-1">
                    <h2 class="font-heading font-bold text-[#0f172a] text-[24px] sm:text-[32px] leading-[32px] sm:leading-[40px] tracking-[-0.25px]">
                        6 Layanan Prioritas Kami
                    </h2>
                    <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[21px] sm:leading-[22px] max-w-[574px]">
                        Penanganan khusus untuk perangkat rumah tangga dan perlengkapan kantor dengan standar pengecekan menyeluruh.
                    </p>
                </div>
                <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1 text-[#1d4ed8] hover:underline font-semibold text-[13px] sm:text-[14px] shrink-0">
                    <span>Lihat Semua Tarif &amp; Gejala</span>
                    <img src="{{ asset('assets/figma/c299e5c37c53184a.svg') }}" alt="" class="w-4 h-4">
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach ($categories as $cat)
                    <a href="{{ route('booking.form', ['category' => $cat->slug]) }}"
                       class="group bg-white border border-[#e2e8f0] hover:border-[#0f4c81] rounded-[12px] p-6 flex flex-col gap-4 transition-all hover:shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div class="w-12 h-12 rounded-[8px] bg-[#eff6ff] flex items-center justify-center text-[#0f4c81]">
                                <span class="material-symbols-outlined text-[24px]">{{ $cat->icon_name }}</span>
                            </div>
                            <span class="font-mono font-semibold text-[#0f4c81] text-[13px]">{{ $cat->formattedShortRange() }}</span>
                        </div>
                        <div class="space-y-1">
                            <h3 class="font-heading font-semibold text-[#0f172a] group-hover:text-[#0f4c81] text-[16px] leading-[24px]">{{ $cat->name }}</h3>
                            <p class="text-[#475569] text-[12px] leading-[18px]">{{ $cat->short_description }}</p>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section: Kenapa Memilih Kami --}}
    <section class="bg-white border-t border-[#e2e8f0] py-8 sm:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-6 sm:space-y-8">
            <div class="space-y-1">
                <h2 class="font-heading font-bold text-[#0f172a] text-[24px] sm:text-[32px] leading-[32px] sm:leading-[40px] tracking-[-0.25px]">
                    Kenapa Memilih Surya Cipta Solution?
                </h2>
                <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[21px] sm:leading-[22px] max-w-[640px]">
                    Standar layanan yang jelas dari awal sampai unit kembali ke tangan Anda.
                </p>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach ([
                    ['icon' => 'verified_user', 'title' => 'Garansi Resmi', 'desc' => 'Sparepart original dengan garansi hingga 1 tahun untuk setiap pengerjaan.'],
                    ['icon' => 'photo_camera', 'title' => 'Dokumentasi Transparan', 'desc' => 'Kondisi awal perangkat difoto dan dicatat sebelum unit dikerjakan.'],
                    ['icon' => 'local_shipping', 'title' => 'Antar-Jemput Kurir', 'desc' => 'Unit dijemput dan diantar kembali tanpa Anda harus keluar rumah.'],
                    ['icon' => 'request_quote', 'title' => 'Estimasi Jelas', 'desc' => 'Biaya diinformasikan dan disepakati dulu sebelum perbaikan dimulai.'],
                ] as $feature)
                    <article class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-5 space-y-2.5">
                        <div class="w-11 h-11 rounded-[10px] bg-[#eff6ff] text-[#0f4c81] flex items-center justify-center">
                            <span class="material-symbols-outlined text-[22px]">{{ $feature['icon'] }}</span>
                        </div>
                        <h3 class="font-heading font-semibold text-[#0f172a] text-[15px]">{{ $feature['title'] }}</h3>
                        <p class="text-[#475569] text-[12px] leading-[18px]">{{ $feature['desc'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section: Alur Servis --}}
    <section class="py-8 sm:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-6 sm:space-y-8">
            <div class="space-y-1">
                <h2 class="font-heading font-bold text-[#0f172a] text-[24px] sm:text-[32px] leading-[32px] sm:leading-[40px] tracking-[-0.25px]">
                    Alur Servis Mudah
                </h2>
                <p class="text-[#475569] text-[13px] sm:text-[14px] leading-[21px] sm:leading-[22px] max-w-[640px]">
                    Empat langkah dari booking sampai unit kembali berfungsi.
                </p>
            </div>
            <ol class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                @foreach ([
                    ['step' => '1', 'title' => 'Booking Online', 'desc' => 'Isi formulir servis atau hubungi WhatsApp kami.'],
                    ['step' => '2', 'title' => 'Unit Dijemput', 'desc' => 'Kurir menjemput unit atau Anda antar langsung ke workshop.'],
                    ['step' => '3', 'title' => 'Pemeriksaan & Estimasi', 'desc' => 'Teknisi memeriksa dan mengirim estimasi biaya untuk disetujui.'],
                    ['step' => '4', 'title' => 'Pengerjaan & Garansi', 'desc' => 'Perbaikan dikerjakan, unit diantar kembali dengan garansi resmi.'],
                ] as $step)
                    <li class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-2">
                        <span class="inline-flex w-8 h-8 rounded-full bg-[#0f4c81] text-white font-bold text-[13px] items-center justify-center">{{ $step['step'] }}</span>
                        <h3 class="font-heading font-semibold text-[#0f172a] text-[15px]">{{ $step['title'] }}</h3>
                        <p class="text-[#475569] text-[12px] leading-[18px]">{{ $step['desc'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- Section: CTA --}}
    <section class="pb-8 sm:pb-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
            <div class="bg-[#0f4c81] rounded-[16px] p-6 sm:p-10 text-white flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                <div class="space-y-1.5">
                    <h2 class="font-heading font-bold text-[20px] sm:text-[26px] leading-[28px] sm:leading-[34px]">
                        Perangkat Anda bermasalah? Jadwalkan servis sekarang.
                    </h2>
                    <p class="text-[#dbeafe] text-[13px] sm:text-[14px]">
                        Booking online atau konsultasi dulu lewat WhatsApp — gratis.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-2.5 shrink-0">
                    <a href="{{ route('booking.index') }}"
                       class="inline-flex items-center justify-center gap-2 bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[13px] px-5 py-3 rounded-[8px] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">calendar_add_on</span>
                        <span>Booking Servis</span>
                    </a>
                    <a href="https://wa.me/6285723621482" target="_blank" rel="noopener"
                       class="inline-flex items-center justify-center gap-2 bg-white/10 border border-white/25 hover:bg-white/20 text-white font-semibold text-[13px] px-5 py-3 rounded-[8px] transition-colors">
                        <span class="material-symbols-outlined text-[18px]">chat</span>
                        <span>WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Section: Ulasan Pelanggan Terverifikasi (FR-13) --}}
    @if ($testimonials->isNotEmpty())
        <section class="bg-white border-t border-[#e2e8f0] py-8 sm:py-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 space-y-6 sm:space-y-8">
            <div class="space-y-1">
                <h2 class="font-heading font-bold text-[#0f172a] text-[28px] sm:text-[32px] leading-[40px] tracking-[-0.25px]">
                    Ulasan Pelanggan Terverifikasi
                </h2>
                <p class="text-[#475569] text-[14px] leading-[22px]">
                    Pengalaman nyata pelanggan rumah tangga dan kantor yang telah menggunakan layanan kami.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($testimonials as $review)
                    <article class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-6 flex flex-col justify-between gap-4">
                        <div class="space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-0.5">
                                    @for ($i = 0; $i < $review->rating; $i++)
                                        <img src="{{ asset('assets/figma/d01018e02e11d9cf.svg') }}" alt="★" class="w-4 h-4">
                                    @endfor
                                </div>
                                <span class="bg-[#ecfdf5] text-[#065f46] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                    {{ $review->device_badge }}
                                </span>
                            </div>
                            <p class="text-[#334155] text-[13px] leading-[20px]">"{{ $review->quote }}"</p>
                        </div>
                        <div class="pt-3 border-t border-[#e2e8f0] flex items-center justify-between text-[12px]">
                            <span class="font-semibold text-[#0f172a]">{{ $review->customer_name }}</span>
                            <span class="text-[#64748b]">{{ $review->customer_role }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
        </section>
    @endif
@endsection
