@extends('layouts.admin')

@section('title', 'Kelola Pelanggan — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3">
            <div>
                <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                    Kelola Pelanggan
                </h1>
                <p class="text-[#475569] text-[13px]">
                    Cari akun pelanggan, perbaiki data kontak, atau reset password jika pelanggan lupa.
                </p>
            </div>
            <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-2">
                <div class="relative">
                    <span class="material-symbols-outlined text-[18px] text-[#64748b] absolute left-3 top-1/2 -translate-y-1/2">search</span>
                    <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, No. WA..."
                           class="w-full sm:w-[260px] border border-[#cbd5e1] rounded-[8px] pl-9 pr-3 py-2 text-[13px] focus:outline-none focus:border-[#0f4c81]">
                </div>
                <button type="submit" class="bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[12px] px-4 rounded-[8px]">Cari</button>
            </form>
        </div>

        {{-- Password sementara hanya tampil sekali setelah reset --}}
        @if (session('temp_password'))
            <div class="bg-[#fffbeb] border-2 border-[#f59e0b] rounded-[12px] p-4 space-y-1.5">
                <div class="flex items-center gap-2 font-semibold text-[#92400e] text-[13px]">
                    <span class="material-symbols-outlined text-[18px]">key</span>
                    <span>Password sementara untuk {{ session('temp_email') }}</span>
                </div>
                <div class="font-mono font-bold text-[18px] text-[#0f172a] tracking-wide">{{ session('temp_password') }}</div>
                <p class="text-[11px] text-[#92400e]">
                    Catat dan berikan ke pelanggan sekarang — password ini tidak ditampilkan lagi. Minta pelanggan menggantinya setelah login.
                </p>
            </div>
        @endif

        <div class="space-y-3">
            @forelse ($customers as $customer)
                <article class="bg-white border border-[#e2e8f0] rounded-[16px] p-4 sm:p-5 space-y-3">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                        <div class="flex items-start gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-full bg-[#eff6ff] text-[#0f4c81] font-bold text-[13px] flex items-center justify-center shrink-0">
                                {{ $customer->initials() }}
                            </div>
                            <div class="min-w-0">
                                <div class="font-semibold text-[14px] text-[#0f172a] truncate">{{ $customer->name }}</div>
                                <div class="text-[12px] text-[#475569] truncate">{{ $customer->email }} · {{ $customer->phone ?: 'No. WA belum diisi' }}</div>
                                <div class="text-[11px] text-[#64748b] truncate">{{ $customer->address ?: 'Alamat belum diisi' }}</div>
                            </div>
                        </div>
                        <div class="flex sm:flex-col items-center sm:items-end gap-2 shrink-0">
                            <span class="bg-[#eff6ff] text-[#0f4c81] font-semibold text-[11px] px-2.5 py-0.5 rounded-full">
                                {{ $customer->bookings_count }} booking
                            </span>
                            <span class="text-[10px] text-[#94a3b8]">Terdaftar {{ $customer->created_at?->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-2">
                        <details class="group flex-1">
                            <summary class="list-none cursor-pointer inline-flex items-center justify-center gap-1.5 w-full sm:w-auto bg-[#f8fafc] border border-[#e2e8f0] hover:border-[#0f4c81] text-[#0f172a] font-semibold text-[12px] px-4 py-2 rounded-[8px]">
                                <span class="material-symbols-outlined text-[16px]">edit</span>
                                <span>Edit Data</span>
                            </summary>
                            <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-2.5 bg-[#f8fafc] border border-[#e2e8f0] rounded-[12px] p-3.5">
                                @csrf
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#64748b] mb-1">Nama</label>
                                    <input type="text" name="name" value="{{ $customer->name }}" required class="w-full border border-[#cbd5e1] rounded-[6px] px-2.5 py-1.5 text-[12px]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#64748b] mb-1">Email</label>
                                    <input type="email" name="email" value="{{ $customer->email }}" required class="w-full border border-[#cbd5e1] rounded-[6px] px-2.5 py-1.5 text-[12px]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#64748b] mb-1">No. WhatsApp</label>
                                    <input type="text" name="phone" value="{{ $customer->phone }}" class="w-full border border-[#cbd5e1] rounded-[6px] px-2.5 py-1.5 text-[12px]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-semibold text-[#64748b] mb-1">Alamat</label>
                                    <input type="text" name="address" value="{{ $customer->address }}" class="w-full border border-[#cbd5e1] rounded-[6px] px-2.5 py-1.5 text-[12px]">
                                </div>
                                <div class="sm:col-span-2">
                                    <button type="submit" class="bg-[#0f4c81] hover:bg-[#0c3c66] text-white font-semibold text-[12px] px-4 py-2 rounded-[8px]">
                                        Simpan Perubahan
                                    </button>
                                </div>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('admin.customers.reset-password', $customer) }}"
                              onsubmit="return confirm('Reset password akun {{ $customer->email }}? Password lama tidak akan berlaku lagi.');">
                            @csrf
                            <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-1.5 bg-white border border-[#fecaca] text-[#b91c1c] hover:bg-[#fef2f2] font-semibold text-[12px] px-4 py-2 rounded-[8px]">
                                <span class="material-symbols-outlined text-[16px]">key</span>
                                <span>Reset Password</span>
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="bg-white border border-[#e2e8f0] rounded-[16px] p-10 text-center space-y-2">
                    <span class="material-symbols-outlined text-[36px] text-[#94a3b8]">group_off</span>
                    <p class="text-[#475569] text-[13px]">
                        {{ $search !== '' ? 'Tidak ada pelanggan yang cocok dengan pencarian "' . $search . '".' : 'Belum ada pelanggan terdaftar.' }}
                    </p>
                </div>
            @endforelse
        </div>

        @if ($customers->hasPages())
            <div class="pt-1">{{ $customers->links() }}</div>
        @endif
    </div>
@endsection
