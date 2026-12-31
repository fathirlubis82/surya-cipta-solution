@extends('layouts.admin')

@section('title', 'Akun & Keamanan — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6 max-w-[900px]">
        <div>
            <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                Akun &amp; Keamanan
            </h1>
            <p class="text-[#475569] text-[13px]">
                Atur profil dan password akun admin Anda sendiri.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
            {{-- Profil Akun --}}
            <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-3">
                    @if ($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="Foto profil {{ $user->name }}" class="w-11 h-11 rounded-full object-cover border border-[#cbd5e1]">
                    @else
                        <div class="w-11 h-11 rounded-full bg-[#eff6ff] text-[#0f4c81] font-bold text-[15px] flex items-center justify-center">
                            {{ $user->initials() }}
                        </div>
                    @endif
                    <div>
                        <h2 class="font-heading font-bold text-[#0f172a] text-[16px]">Profil Akun</h2>
                        <p class="text-[11px] text-[#475569]">Email dipakai untuk login.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.account.profile.update') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                        @error('name') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                        @error('email') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Nomor WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                        @error('phone') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[12px] py-2.5 rounded-[8px] transition-colors">
                        Simpan Profil
                    </button>
                </form>

                {{-- Foto Profil --}}
                <div class="border-t border-[#e2e8f0] pt-4 space-y-2.5">
                    <div class="text-[11px] font-semibold text-[#64748b]">Foto Profil (JPG/PNG/WEBP, maks 2 MB)</div>
                    <form method="POST" action="{{ route('admin.account.avatar.update') }}" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <div class="flex items-center gap-2">
                            <label for="avatar-input" class="inline-flex items-center gap-1.5 bg-white border border-[#cbd5e1] hover:border-[#0f4c81] text-[#0f4c81] font-semibold text-[11px] px-3 py-2 rounded-[6px] cursor-pointer transition-colors">
                                <span class="material-symbols-outlined text-[16px]">upload</span>
                                <span>Pilih Foto</span>
                            </label>
                            <input id="avatar-input" type="file" name="avatar" accept="image/png,image/jpeg,image/webp" required class="hidden"
                                   onchange="document.getElementById('avatar-file-name').innerText = this.files.length ? this.files[0].name : 'Belum ada file dipilih'">
                            <span id="avatar-file-name" class="text-[11px] text-[#64748b] truncate">Belum ada file dipilih</span>
                        </div>
                        <button type="submit" class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[11px] px-3 py-2 rounded-[6px] transition-colors">Unggah Foto</button>
                    </form>
                    @error('avatar') <p class="text-[11px] text-[#dc2626]">{{ $message }}</p> @enderror
                    @if ($user->avatar_path)
                        <form method="POST" action="{{ route('admin.account.avatar.delete') }}">
                            @csrf
                            <button type="submit" class="text-[11px] font-semibold text-[#b91c1c] hover:underline">Hapus foto profil</button>
                        </form>
                    @endif
                </div>
            </section>

            {{-- Ganti Password --}}
            <section class="bg-white border border-[#e2e8f0] rounded-[16px] p-5 sm:p-6 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-[12px] bg-[#fef2f2] text-[#b91c1c] flex items-center justify-center">
                        <span class="material-symbols-outlined text-[22px]">lock_reset</span>
                    </div>
                    <div>
                        <h2 class="font-heading font-bold text-[#0f172a] text-[16px]">Ganti Password</h2>
                        <p class="text-[11px] text-[#475569]">Minimal 8 karakter.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.account.password.update') }}" class="space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Password Saat Ini</label>
                        <input type="password" name="current_password" autocomplete="current-password"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                        @error('current_password') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Password Baru</label>
                        <input type="password" name="password" autocomplete="new-password"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                        @error('password') <p class="text-[11px] text-[#dc2626] mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold text-[#64748b] mb-1">Ulangi Password Baru</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password"
                               class="w-full border border-[#cbd5e1] rounded-[8px] px-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                    </div>
                    <button type="submit" class="w-full bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[12px] py-2.5 rounded-[8px]">
                        Ganti Password
                    </button>
                </form>
            </section>
        </div>

        <div class="bg-[#fffbeb] border border-[#fde68a] rounded-[12px] p-4 text-[12px] text-[#92400e] flex items-start gap-2">
            <span class="material-symbols-outlined text-[18px] shrink-0">shield</span>
            <span>Jangan bagikan password admin ke siapa pun. Gunakan password yang panjang dan unik, dan ganti secara berkala.</span>
        </div>
    </div>
@endsection
