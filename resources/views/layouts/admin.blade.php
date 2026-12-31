<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel — Surya Cipta Solution')</title>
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
<body class="min-h-screen flex flex-col lg:flex-row bg-[#f8fafc] text-[#0f172a] pb-16 lg:pb-0">
    {{-- Mobile Admin Top Bar 56px (M-12 .. M-19) --}}
    <header class="lg:hidden sticky top-0 z-40 h-14 bg-white border-b border-[#e2e8f0] px-4 flex items-center justify-between">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
            <img src="{{ asset('assets/figma/2e013d2a42b73ae3.svg') }}" alt="Logo" class="w-9 h-9">
            <div class="leading-tight">
                <div class="font-heading font-semibold text-[#0f4c81] text-[14px]">Surya Cipta Solution</div>
                <div class="text-[11px] text-[#475569]">Admin Workshop</div>
            </div>
        </a>
        <button type="button" onclick="document.getElementById('mobile-admin-drawer').classList.toggle('hidden')"
                class="w-10 h-10 flex items-center justify-center rounded-lg border border-[#e2e8f0] text-[#0f172a]"
                aria-label="Buka menu admin">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </header>

    {{-- Fixed Left Sidebar 260px (D-12 .. D-16) --}}
    <aside id="mobile-admin-drawer"
           class="hidden lg:flex fixed lg:sticky top-14 lg:top-0 left-0 z-50 w-full lg:w-[260px] lg:h-screen shrink-0 bg-white border-r border-[#e2e8f0] flex-col justify-between p-4 overflow-y-auto">
        <div class="space-y-4">
            <a href="{{ route('admin.dashboard') }}" class="hidden lg:flex items-center gap-2 p-1">
                <img src="{{ asset('assets/figma/2e013d2a42b73ae3.svg') }}" alt="Logo" class="w-9 h-9">
                <div class="flex flex-col">
                    <span class="font-heading font-semibold text-[#0f4c81] text-[15px] leading-[18px]">Surya Cipta Solution</span>
                    <span class="font-semibold text-[#475569] text-[11px] leading-[15px]">Elektronik &amp; Repair</span>
                </div>
            </a>

            {{-- Owner Profile Chip --}}
            <div class="bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-3 flex items-center gap-2.5">
                @if (auth()->user()?->avatarUrl())
                    <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="w-9 h-9 rounded-full object-cover shrink-0 border border-[#cbd5e1]">
                @else
                    <div class="w-9 h-9 rounded-full bg-[#eff6ff] text-[#0f4c81] font-bold text-[12px] flex items-center justify-center shrink-0 border border-[#cbd5e1]">
                        {{ auth()->user()->initials() }}
                    </div>
                @endif
                <div class="min-w-0">
                    <div class="font-semibold text-[12px] text-[#0f172a] truncate">{{ auth()->user()->name ?? 'Bapak Syahri Surya' }}</div>
                    <div class="text-[11px] text-[#475569]">Pemilik &amp; Admin</div>
                </div>
            </div>

            {{-- Sidebar Menu (dikelompokkan) --}}
            @php
                $adminGroups = [
                    'Operasional' => [
                        ['route' => 'admin.dashboard', 'pattern' => 'admin.dashboard', 'label' => 'Dashboard', 'icon_active' => 'dca5e40344d94144.svg', 'icon_idle' => '3fa3820429fa628b.svg'],
                        ['route' => 'admin.bookings.index', 'pattern' => 'admin.bookings.*', 'label' => 'Data Booking', 'icon_active' => 'b44830531c50d9f1.svg', 'icon_idle' => '3022a18105c4cd8e.svg'],
                        ['route' => 'admin.spareparts.index', 'pattern' => 'admin.spareparts.*', 'label' => 'Sparepart (PO)', 'icon_active' => 'c32b6c8dc84be22f.svg', 'icon_idle' => 'c32b6c8dc84be22f.svg'],
                    ],
                    'Katalog & Laporan' => [
                        ['route' => 'admin.catalog.index', 'pattern' => 'admin.catalog.*', 'label' => 'Katalog & Tarif', 'icon_active' => '2b7212f3847c75e7.svg', 'icon_idle' => '2b7212f3847c75e7.svg'],
                        ['route' => 'admin.reports.index', 'pattern' => 'admin.reports.*', 'label' => 'Laporan Stok & Penjualan', 'icon_active' => '5e2be090c283600e.svg', 'icon_idle' => '5e2be090c283600e.svg'],
                    ],
                    'Pengaturan' => [
                        ['route' => 'admin.customers.index', 'pattern' => 'admin.customers.*', 'label' => 'Kelola Pelanggan', 'material' => 'group'],
                        ['route' => 'admin.account.index', 'pattern' => 'admin.account.*', 'label' => 'Akun & Keamanan', 'material' => 'manage_accounts'],
                    ],
                ];
            @endphp
            <nav class="space-y-4">
                @foreach ($adminGroups as $groupLabel => $menus)
                    <div class="space-y-1">
                        <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-[0.14em] text-[#94a3b8]">{{ $groupLabel }}</div>
                        @foreach ($menus as $menu)
                            @php $isActive = request()->routeIs($menu['pattern']); @endphp
                            <a href="{{ route($menu['route']) }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-[8px] text-[12px] font-semibold tracking-[0.15px] transition-colors {{ $isActive ? 'bg-[#0f4c81] text-white' : 'text-[#475569] hover:bg-slate-100 hover:text-[#0f172a]' }}">
                                @if (! empty($menu['material']))
                                    <span class="material-symbols-outlined text-[18px] shrink-0">{{ $menu['material'] }}</span>
                                @else
                                    <img src="{{ asset('assets/figma/' . ($isActive ? $menu['icon_active'] : $menu['icon_idle'])) }}" alt="" class="w-[18px] h-[18px] shrink-0">
                                @endif
                                <span class="truncate">{{ $menu['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </div>

        <div class="pt-4 mt-6 border-t border-[#e2e8f0] space-y-1">
            <a href="{{ route('home') }}"
               class="flex items-center gap-2 px-3 py-2 rounded-[8px] text-[12px] font-semibold text-[#1d4ed8] hover:bg-blue-50 transition-colors">
                <img src="{{ asset('assets/figma/0f23eb12cc613a7d.svg') }}" alt="" class="w-[18px] h-[18px]">
                <span>Website Pelanggan</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-2 px-3 py-2 rounded-[8px] text-[12px] font-semibold text-[#b91c1c] hover:bg-red-50 transition-colors text-left">
                    <img src="{{ asset('assets/figma/64e1ad891f2c1204.svg') }}" alt="" class="w-[18px] h-[18px]">
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Area --}}
    <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8">
        @if (session('success'))
            <div class="mb-6 bg-[#f0fdf4] border border-[#16a34a] text-[#15803d] rounded-[12px] px-4 py-3 text-[13px] font-medium flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 bg-[#fef2f2] border border-[#ef4444] text-[#b91c1c] rounded-[12px] px-4 py-3 text-[13px] font-medium">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Mobile Admin Bottom Navigation --}}
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-[#e2e8f0] grid grid-cols-5 h-16 shadow-[0_-1px_3px_rgba(0,0,0,0.04)]">
        <a href="{{ route('admin.dashboard') }}" class="flex flex-col items-center justify-center gap-0.5 text-[10px] {{ request()->routeIs('admin.dashboard') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.bookings.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[10px] {{ request()->routeIs('admin.bookings.index') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
            <span class="material-symbols-outlined text-[20px]">receipt_long</span>
            <span>Booking</span>
        </a>
        <a href="{{ route('admin.bookings.status') }}" class="flex flex-col items-center justify-center gap-0.5 text-[10px] {{ request()->routeIs('admin.bookings.status*') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
            <span class="material-symbols-outlined text-[20px]">published_with_changes</span>
            <span>Status</span>
        </a>
        <a href="{{ route('admin.reports.index') }}" class="flex flex-col items-center justify-center gap-0.5 text-[10px] {{ request()->routeIs('admin.reports.*') ? 'text-[#0f4c81] font-semibold' : 'text-[#475569] font-medium' }}">
            <span class="material-symbols-outlined text-[20px]">bar_chart</span>
            <span>Laporan</span>
        </a>
        <button type="button" onclick="document.getElementById('mobile-admin-drawer').classList.toggle('hidden')" class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-medium text-[#475569]">
            <span class="material-symbols-outlined text-[20px]">more_horiz</span>
            <span>Lainnya</span>
        </button>
    </nav>

    @stack('scripts')
</body>
</html>
