<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Surya Cipta Solution</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@400..700,0..1" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #f8fafc; color: #0f172a; }
        h1, h2, h3, .font-heading { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-[#f8fafc]">
    @php
        $hasLoginError = session('login_error') || $errors->has('identity') || $errors->has('password');
        $loginErrorMessage = session('login_error') ?? 'Login Gagal: Email, nomor WhatsApp, atau kata sandi tidak cocok. Silakan periksa kembali.';
        $activeTab = old('form_tab', $mode === 'register' ? 'register' : 'login');
    @endphp

    <div class="w-full max-w-[900px] bg-white border border-[#e2e8f0] rounded-[20px] shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12">
        {{-- Left Brand Panel (D-10 & D-11) — hanya tampil di desktop --}}
        <div class="hidden md:flex md:col-span-5 bg-[#0f4c81] text-white p-7 sm:p-8 flex-col justify-between gap-8">
            <div class="space-y-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('assets/figma/9c4890d62f132a27.svg') }}" alt="Surya Cipta Solution" class="w-11 h-11">
                    <div>
                        <div class="font-heading font-bold text-[16px] leading-tight">Surya Cipta Solution</div>
                        <div class="text-[12px] text-[#bfdbfe]">Elektronik &amp; Repair</div>
                    </div>
                </a>

                <div class="space-y-3">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold bg-white text-[#0f4c81]">
                        Portal Pelanggan
                    </span>

                    <h1 class="font-heading font-extrabold text-[28px] leading-[34px]">
                        Kelola Servis Perangkat Anda
                    </h1>

                    <p class="text-[#dbeafe] text-[13px] leading-[20px]">
                        Masuk untuk memantau status perbaikan, riwayat booking, dan sertifikat garansi digital dalam satu tempat.
                    </p>
                </div>

                <div class="bg-white/10 border border-white/15 rounded-[12px] p-4 space-y-1">
                    <div class="font-semibold text-[12px] text-white">Aman &amp; Terpusat</div>
                    <p class="text-[#dbeafe] text-[12px] leading-[18px]">
                        Data perangkat, jadwal antar-jemput, dan garansi tersimpan rapi di akun Anda.
                    </p>
                </div>
            </div>

            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-white hover:text-[#bfdbfe]">
                <img src="{{ asset('assets/figma/57bf113cbafe6991.svg') }}" alt="" class="w-4 h-4">
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        {{-- Right Auth Panel --}}
        <div class="md:col-span-7 p-5 sm:p-7 md:p-9 space-y-4 sm:space-y-5">
            {{-- Header ringkas khusus HP --}}
            <div class="md:hidden flex items-center justify-between gap-3 pb-1">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <img src="{{ asset('assets/figma/9c4890d62f132a27.svg') }}" alt="Surya Cipta Solution" class="w-9 h-9">
                    <div class="leading-tight">
                        <div class="font-heading font-bold text-[#0f4c81] text-[14px]">Surya Cipta Solution</div>
                        <div class="text-[11px] text-[#475569]">Elektronik &amp; Repair</div>
                    </div>
                </a>
                <a href="{{ route('home') }}" class="text-[11px] font-semibold text-[#0f4c81] shrink-0">Beranda</a>
            </div>

            @if (session('auth_notice'))
                <div class="bg-[#fffbeb] border border-[#fde68a] text-[#92400e] rounded-[10px] p-3 text-[12px] font-medium">
                    {{ session('auth_notice') }}
                </div>
            @endif

            {{-- Tab Switcher Login / Daftar --}}
            <div class="flex items-center gap-2 border-b border-[#e2e8f0] pb-3">
                <button type="button" onclick="switchAuthTab('login')" id="tab-login-btn"
                        class="px-4 py-1.5 rounded-[8px] text-[13px] font-semibold {{ $activeTab === 'login' ? 'bg-[#eff6ff] text-[#0f4c81]' : 'text-[#64748b]' }}">
                    Login
                </button>
                <button type="button" onclick="switchAuthTab('register')" id="tab-register-btn"
                        class="px-4 py-1.5 rounded-[8px] text-[13px] font-semibold {{ $activeTab === 'register' ? 'bg-[#eff6ff] text-[#0f4c81]' : 'text-[#64748b]' }}">
                    Regist
                </button>
            </div>

            {{-- LOGIN FORM --}}
            <div id="auth-login-panel" class="{{ $activeTab === 'login' ? 'block' : 'hidden' }} space-y-4">
                <div>
                    <h2 class="font-heading font-bold text-[#0f172a] text-[22px]">Masuk ke Akun Anda</h2>
                    <p class="text-[#475569] text-[13px]">Gunakan email atau nomor WhatsApp yang terdaftar.</p>
                </div>

                @if ($hasLoginError)
                    <div class="bg-[#fef2f2] border-2 border-[#ef4444] rounded-[12px] p-3.5 flex items-start gap-2.5 text-[#b91c1c] text-[13px]">
                        <img src="{{ asset('assets/figma/962c1b9e2f31a490.svg') }}" alt="" class="w-5 h-5 shrink-0 mt-0.5">
                        <span class="font-medium">{{ $loginErrorMessage }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.submit') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="form_tab" value="login">

                    <div>
                        <label class="block text-[12px] font-semibold mb-1 {{ $hasLoginError ? 'text-[#b91c1c]' : 'text-[#0f172a]' }}">
                            Email atau Nomor WhatsApp
                        </label>
                        <input type="text" name="identity"
                               value="{{ old('identity') }}"
                               class="w-full border rounded-[8px] px-3.5 py-2.5 text-[13px] focus:outline-none {{ $hasLoginError ? 'border-[#ef4444] bg-[#fef2f2]/40' : 'border-[#cbd5e1] focus:border-[#0f4c81]' }}">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-[12px] font-semibold {{ $hasLoginError ? 'text-[#b91c1c]' : 'text-[#0f172a]' }}">Kata Sandi</label>
                        </div>
                        <input type="password" name="password"
                               class="w-full border rounded-[8px] px-3.5 py-2.5 text-[13px] focus:outline-none {{ $hasLoginError ? 'border-[#ef4444] bg-[#fef2f2]/40' : 'border-[#cbd5e1] focus:border-[#0f4c81]' }}">
                    </div>

                    <button type="submit"
                            class="w-full min-h-[44px] bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[14px] px-6 py-2.5 rounded-[8px] flex items-center justify-center gap-2 transition-colors">
                        <img src="{{ asset('assets/figma/' . ($hasLoginError ? '18fc28815788f380.svg' : 'bab6592d18ec8468.svg')) }}" alt="" class="w-4 h-4">
                        <span>{{ $hasLoginError ? 'Coba Login Ulang' : 'Masuk' }}</span>
                    </button>
                </form>

                <div class="relative flex py-1 items-center">
                    <div class="flex-grow border-t border-[#e2e8f0]"></div>
                    <span class="flex-shrink mx-3 text-[12px] text-[#64748b]">atau</span>
                    <div class="flex-grow border-t border-[#e2e8f0]"></div>
                </div>

                <a href="{{ route('auth.google.redirect') }}"
                   class="w-full min-h-[44px] bg-white border border-[#cbd5e1] hover:border-[#0f4c81] hover:bg-[#f8fafc] text-[#0f172a] font-semibold text-[13px] px-6 py-2.5 rounded-[8px] flex items-center justify-center gap-2.5 transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 48 48" aria-hidden="true">
                        <path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.6-.4-3.9z"/>
                        <path fill="#FF3D00" d="m6.3 14.7 6.6 4.8C14.6 15.1 18.9 12 24 12c3.1 0 5.9 1.2 8 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/>
                        <path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-7.9l-6.5 5C9.5 39.6 16.2 44 24 44z"/>
                        <path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C36.9 39.2 44 34 44 24c0-1.3-.1-2.6-.4-3.9z"/>
                    </svg>
                    <span>Login Cepat dengan Google</span>
                </a>
            </div>

            {{-- REGISTER FORM --}}
            <div id="auth-register-panel" class="{{ $activeTab === 'register' ? 'block' : 'hidden' }} space-y-4">
                <div>
                    <h2 class="font-heading font-bold text-[#0f172a] text-[22px]">Daftar Akun Pelanggan</h2>
                    <p class="text-[#475569] text-[13px]">Simpan alamat penjemputan dan pantau sertifikat garansi digital Anda.</p>
                </div>

                @if ($errors->any() && $activeTab === 'register')
                    <div class="bg-[#fef2f2] border border-[#ef4444] rounded-[10px] p-3 text-[12px] text-[#b91c1c]">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.submit') }}" class="space-y-3">
                    @csrf
                    <input type="hidden" name="form_tab" value="register">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name') }}" required class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Nomor WhatsApp</label>
                            <input type="text" name="phone" value="{{ old('phone') }}" placeholder="0857..." required class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Alamat Utama (untuk Penjemputan)</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Kata Sandi</label>
                            <input type="password" name="password" required class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                        </div>
                        <div>
                            <label class="block text-[12px] font-semibold text-[#0f172a] mb-1">Ulangi Kata Sandi</label>
                            <input type="password" name="password_confirmation" required class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px]">
                        </div>
                    </div>
                    <button type="submit" class="w-full min-h-[44px] bg-[#f97316] hover:bg-[#ea580c] text-white font-semibold text-[14px] rounded-[8px]">
                        Daftar &amp; Masuk Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function switchAuthTab(tab) {
            document.getElementById('auth-login-panel').classList.toggle('hidden', tab !== 'login');
            document.getElementById('auth-register-panel').classList.toggle('hidden', tab !== 'register');
            document.getElementById('tab-login-btn').className = 'px-4 py-1.5 rounded-[8px] text-[13px] font-semibold ' + (tab === 'login' ? 'bg-[#eff6ff] text-[#0f4c81]' : 'text-[#64748b]');
            document.getElementById('tab-register-btn').className = 'px-4 py-1.5 rounded-[8px] text-[13px] font-semibold ' + (tab === 'register' ? 'bg-[#eff6ff] text-[#0f4c81]' : 'text-[#64748b]');
        }
    </script>
</body>
</html>
