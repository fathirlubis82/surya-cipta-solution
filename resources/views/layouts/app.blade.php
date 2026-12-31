<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Surya Cipta Solution — Elektronik & Repair')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@400..700,0..1" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        heading: ['"Plus Jakarta Sans"', 'Inter', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    colors: {
                        brand: {
                            navy: '#0f4c81',
                            orange: '#f97316',
                            green: '#16a34a',
                            slate: '#0f172a',
                            muted: '#475569',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #f8fafc; color: #0f172a; }
        h1, h2, h3, .font-heading { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 500, 'GRAD' 0, 'opsz' 24; vertical-align: middle; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-[#f8fafc] text-[#0f172a] pb-16 md:pb-0">
    {{-- Sticky Top Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-[#e2e8f0]">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 h-[64px] lg:h-[76px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <img src="{{ asset('assets/figma/59f712bd6493f657.svg') }}" alt="Surya Cipta Solution" class="w-9 h-9 lg:w-10 lg:h-10">
                <div class="flex flex-col">
                    <span class="font-heading font-semibold text-[#0B4A82] text-[15px] lg:text-[16px] leading-[20px]">Surya Cipta Solution</span>
                    <span class="font-medium text-[#64748b] text-[11px] lg:text-[12px] leading-[15px]">Elektronik &amp; Repair</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-1">
                @php
                    $navItems = [
                        ['route' => 'home', 'label' => 'Beranda'],
                        ['route' => 'catalog', 'label' => 'Layanan & Tarif'],
                        ['route' => 'warranty', 'label' => 'Garansi'],
                        ['route' => 'contact', 'label' => 'Lokasi'],
                    ];
                @endphp
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']); @endphp
                    <a href="{{ route($item['route']) }}"
                       class="px-3 py-2 rounded-[8px] text-[13px] transition-colors {{ $active ? 'text-[#0B4A82] font-semibold' : 'text-[#475569] font-medium hover:text-[#0B4A82]' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="https://wa.me/6285723621482" target="_blank" rel="noopener" aria-label="Chat WhatsApp 0857-2362-1482"
                   class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-full border border-[#e2e8f0] text-[#0B4A82] hover:border-[#0B4A82] hover:bg-[#f8fafc] transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/>
                    </svg>
                </a>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="inline-flex items-center bg-[#0B4A82] text-white font-semibold text-[12px] px-4 py-2 rounded-[8px] hover:bg-[#083a66] transition-colors">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('customer.portal') }}"
                           class="hidden sm:inline-flex items-center border border-[#e2e8f0] text-[#0B4A82] font-semibold text-[12px] px-4 py-2 rounded-[8px] hover:border-[#0B4A82] transition-colors">
                            Portal Saya
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-[#64748b] hover:text-[#b91c1c] font-semibold text-[12px] px-1 transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="border border-[#cbd5e1] hover:border-[#0B4A82] text-[#0B4A82] font-semibold text-[12px] px-4 py-2 rounded-[8px] transition-colors">
                        Masuk
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-[1200px] mx-auto px-6 pt-6">
                <div class="bg-[#f0fdf4] border border-[#bbf7d0] text-[#166534] rounded-[12px] px-4 py-3 text-sm font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif
        @if (session('error'))
            <div class="max-w-[1200px] mx-auto px-6 pt-6">
                <div class="bg-[#fef2f2] border border-[#fecaca] text-[#991b1b] rounded-[12px] px-4 py-3 text-sm font-medium flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">error</span>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer (Full Footer on Home/About/Catalog/Warranty, Compact Footer on Booking/Tracking/Contact) --}}
    @hasSection('compact_footer')
        <footer class="hidden md:block bg-[#0f4c81] text-white mt-auto">
            <div class="max-w-[1200px] mx-auto px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-[13px] text-[#dbeafe]">
                <span>Surya Cipta Solution — Elektronik &amp; Repair • WhatsApp: 0857-2362-1482</span>
                <span>suryaciptasolution80@gmail.com</span>
            </div>
        </footer>
    @else
        <footer class="hidden md:block bg-[#0f4c81] text-white mt-auto">
            <div class="max-w-[1200px] mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-12 gap-8">
                <div class="md:col-span-5 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('assets/figma/ec25aaadd46d89ec.svg') }}" alt="Surya Cipta Solution" class="w-9 h-9">
                        <div>
                            <div class="font-heading font-semibold text-[16px] leading-tight">Surya Cipta Solution</div>
                            <div class="text-[12px] text-[#bfdbfe]">Elektronik &amp; Repair</div>
                        </div>
                    </div>
                    <p class="text-[13px] leading-[20px] text-[#dbeafe] max-w-[360px]">
                        Workshop layanan perbaikan perangkat elektronik rumah tangga dan kantor oleh Bapak Syahri Surya dengan dokumentasi transparan dan garansi sparepart resmi.
                    </p>
                </div>
                <div class="md:col-span-3 space-y-2.5">
                    <h4 class="font-heading font-semibold text-[14px]">Tautan Cepat</h4>
                    <ul class="space-y-1.5 text-[13px] text-[#dbeafe]">
                        <li><a href="{{ route('about') }}" class="hover:text-white">Profil Usaha</a></li>
                        <li><a href="{{ route('catalog') }}" class="hover:text-white">Katalog &amp; Kisaran Tarif</a></li>
                        <li><a href="{{ route('warranty') }}" class="hover:text-white">Ketentuan Garansi &amp; Antar-Jemput</a></li>
                        <li><a href="{{ route('booking.index') }}" class="hover:text-white">Formulir Booking Servis</a></li>
                        @auth
                            <li><a href="{{ route('tracking') }}" class="hover:text-white">Lacak Status Servis</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="md:col-span-4 space-y-2 text-[13px] text-[#dbeafe]">
                    <h4 class="font-heading font-semibold text-[14px] text-white mb-2.5">Kontak &amp; Workshop</h4>
                    <p>Jl. Raya Teknologi No. 88, Jakarta Selatan</p>
                    <p>WhatsApp: 0857-2362-1482</p>
                    <p>Email: suryaciptasolution80@gmail.com</p>
                    <p class="text-[12px] text-[#bfdbfe] pt-1">Senin – Sabtu: 08.30 – 17.30 WIB</p>
                </div>
            </div>
        </footer>
    @endif

    {{-- Mobile Bottom Navigation (khusus HP) --}}
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-50 bg-white border-t border-[#e2e8f0] grid grid-cols-5 h-16 shadow-[0_-1px_3px_rgba(0,0,0,0.04)]">
        {{-- Beranda --}}
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] {{ request()->routeIs('home') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
            <span class="material-symbols-outlined text-[20px]">home</span>
            <span>Beranda</span>
        </a>

        {{-- Katalog --}}
        <a href="{{ route('catalog') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] {{ request()->routeIs('catalog') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
            <span class="material-symbols-outlined text-[20px]">grid_view</span>
            <span>Katalog</span>
        </a>

        {{-- Booking+ (aksen oranye seperti desain) --}}
        <a href="{{ route('booking.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-semibold {{ request()->routeIs('booking.*') ? 'text-[#f97316]' : 'text-[#0f4c81]' }}">
            <span class="w-7 h-7 rounded-full bg-[#f97316] text-white flex items-center justify-center shadow-[0_2px_6px_rgba(249,115,22,0.45)]">
                <span class="material-symbols-outlined text-[18px]">add</span>
            </span>
            <span>Booking+</span>
        </a>

        {{-- Lacak (hanya setelah login) / Masuk (tamu) --}}
        @auth
            <a href="{{ route('tracking') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] {{ request()->routeIs('tracking') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
                <span class="material-symbols-outlined text-[20px]">search</span>
                <span>Lacak</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="flex flex-col items-center justify-center gap-0.5 text-[11px] {{ request()->routeIs('login') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
                <span class="material-symbols-outlined text-[20px]">person</span>
                <span>Masuk</span>
            </a>
        @endauth

        {{-- Lainnya --}}
        <button type="button" onclick="toggleMoreSheet(true)" class="flex flex-col items-center justify-center gap-0.5 text-[11px] font-medium text-[#475569]">
            <span class="material-symbols-outlined text-[20px]">more_horiz</span>
            <span>Lainnya</span>
        </button>
    </nav>

    {{-- Bottom Sheet "Lainnya" (khusus HP) --}}
    <div id="more-sheet" class="md:hidden fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-[#0f172a]/50" onclick="toggleMoreSheet(false)"></div>
        <div class="absolute bottom-0 inset-x-0 bg-white rounded-t-[20px] px-5 pt-3 pb-24 shadow-2xl">
            <div class="w-10 h-1 rounded-full bg-[#cbd5e1] mx-auto mb-4"></div>
            <div class="flex items-center justify-between mb-3">
                <span class="font-heading font-bold text-[#0f172a] text-[15px]">Menu Lainnya</span>
                <button type="button" onclick="toggleMoreSheet(false)" class="w-8 h-8 rounded-full bg-[#f1f5f9] text-[#475569] flex items-center justify-center" aria-label="Tutup menu">
                    <span class="material-symbols-outlined text-[18px]">close</span>
                </button>
            </div>
            <div class="grid grid-cols-2 gap-2.5 text-[13px]">
                <a href="{{ route('about') }}" class="flex items-center gap-2.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-[10px] px-3.5 py-3 font-medium text-[#0f172a]">
                    <span class="material-symbols-outlined text-[20px] text-[#0f4c81]">storefront</span>
                    <span>Profil Usaha</span>
                </a>
                <a href="{{ route('warranty') }}" class="flex items-center gap-2.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-[10px] px-3.5 py-3 font-medium text-[#0f172a]">
                    <span class="material-symbols-outlined text-[20px] text-[#0f4c81]">verified_user</span>
                    <span>Garansi & Antar-Jemput</span>
                </a>
                <a href="{{ route('contact') }}" class="flex items-center gap-2.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-[10px] px-3.5 py-3 font-medium text-[#0f172a]">
                    <span class="material-symbols-outlined text-[20px] text-[#0f4c81]">location_on</span>
                    <span>Lokasi & Kontak</span>
                </a>
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('customer.portal') }}" class="flex items-center gap-2.5 bg-[#eff6ff] border border-[#bfdbfe] rounded-[10px] px-3.5 py-3 font-medium text-[#0f4c81]">
                        <span class="material-symbols-outlined text-[20px]">dashboard</span>
                        <span>{{ auth()->user()->isAdmin() ? 'Dashboard Admin' : 'Portal Saya' }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="col-span-2">
                        @csrf
                        <button type="submit" class="w-full flex items-center justify-center gap-2 bg-white border border-[#fecaca] text-[#b91c1c] rounded-[10px] px-3.5 py-3 font-semibold">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                            <span>Keluar Akun</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center gap-2.5 bg-[#eff6ff] border border-[#bfdbfe] rounded-[10px] px-3.5 py-3 font-medium text-[#0f4c81]">
                        <span class="material-symbols-outlined text-[20px]">login</span>
                        <span>Masuk / Daftar</span>
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <script>
        function toggleMoreSheet(open) {
            const sheet = document.getElementById('more-sheet');
            if (!sheet) return;
            sheet.classList.toggle('hidden', !open);
            document.body.style.overflow = open ? 'hidden' : '';
        }
    </script>

    @stack('scripts')
</body>
</html>
