@extends('layouts.admin')

@section('title', 'Laporan Stok & Penjualan — Admin Surya Cipta Solution')

@section('content')
    <div class="space-y-6">
        <div class="space-y-1">
            <span class="inline-block bg-[#eff6ff] text-[#0f4c81] font-semibold text-[11px] px-3 py-0.5 rounded-full">
                Rekapitulasi Keuangan &amp; Inventori
            </span>
            <h1 class="font-heading font-bold text-[#0f172a] text-[26px] sm:text-[28px] leading-[36px]">
                Laporan Stok &amp; Penjualan
            </h1>
            <p class="text-[#475569] text-[13px]">
                Rekapitulasi omzet servis, kontribusi per kategori perangkat, serta pemantauan stok suku cadang menipis.
            </p>
        </div>

        {{-- Summary Metrics (M-19) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-1">
                <div class="text-[12px] font-semibold text-[#64748b]">Total Nilai Transaksi</div>
                <div class="font-mono font-bold text-[22px] text-[#0f4c81]">{{ \App\Models\Payment::formatRupiah($totalRevenue) }}</div>
                <div class="text-[12px] text-[#475569]">{{ $completedUnits }} unit selesai / diantar</div>
            </article>
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-1">
                <div class="text-[12px] font-semibold text-[#64748b]">Nilai Stok Sparepart</div>
                <div class="font-mono font-bold text-[22px] text-[#0f172a]">{{ \App\Models\Payment::formatRupiah($totalStockValue) }}</div>
                <div class="text-[12px] text-[#b45309] font-semibold">{{ $lowStockItems->count() }} item stok menipis</div>
            </article>
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-1">
                <div class="text-[12px] font-semibold text-[#64748b]">Total SKU Inventori</div>
                <div class="font-heading font-extrabold text-[26px] text-[#0f172a]">{{ $stocks->count() }} Item</div>
                <div class="text-[12px] text-[#475569]">Stok gudang workshop</div>
            </article>
            <article class="bg-white border border-[#e2e8f0] rounded-[12px] p-5 space-y-1">
                <div class="text-[12px] font-semibold text-[#64748b]">Total Unit Stok</div>
                <div class="font-heading font-extrabold text-[26px] text-[#15803d]">{{ $stocks->sum('stock_qty') }} Unit</div>
                <div class="text-[12px] text-[#16a34a]">Siap pasang teknisi</div>
            </article>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            {{-- Left 6 Cols: Service Revenue Breakdown --}}
            <section class="xl:col-span-6 bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Kontribusi per Kategori</h2>
                <div class="space-y-4">
                    @foreach ($categoryRevenues as $row)
                        @php $pct = $maxCatRevenue > 0 ? round(($row['revenue'] / $maxCatRevenue) * 100) : 0; @endphp
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-[13px]">
                                <span class="font-medium text-[#0f172a]">{{ $row['name'] }} ({{ $row['count'] }} unit)</span>
                                <span class="font-mono font-semibold text-[#0f4c81]">{{ \App\Models\Payment::formatRupiah($row['revenue']) }}</span>
                            </div>
                            <div class="w-full h-2.5 bg-[#f1f5f9] rounded-full overflow-hidden">
                                <div class="h-full bg-[#0f4c81] rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- Right 6 Cols: Low Stock Alert & Stok Inventori --}}
            <section class="xl:col-span-6 bg-white border border-[#e2e8f0] rounded-[16px] p-6 space-y-4">
                <h2 class="font-heading font-bold text-[#0f172a] text-[18px]">Inventori &amp; Peringatan Stok Menipis</h2>
                <div class="divide-y divide-[#f1f5f9]">
                    @foreach ($stocks as $st)
                        <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-[13px] text-[#0f172a]">{{ $st->part_name }}</span>
                                    @if ($st->isLowStock())
                                        <span class="bg-[#fef2f2] border border-[#fecaca] text-[#b91c1c] font-semibold text-[10px] px-2 py-0.5 rounded-full">
                                            Menipis
                                        </span>
                                    @endif
                                </div>
                                <div class="text-[11px] text-[#64748b]">
                                    {{ $st->sku }} • {{ $st->category }} • Min: {{ $st->min_stock_threshold }} unit
                                </div>
                            </div>

                            <form method="POST" action="{{ route('admin.reports.restock', $st) }}" class="flex items-center gap-2 shrink-0">
                                @csrf
                                <input type="number" name="stock_qty" value="{{ $st->stock_qty }}" min="0"
                                       class="w-20 border border-[#cbd5e1] rounded-[6px] px-2.5 py-1 font-mono text-[12px] text-center">
                                <button type="submit" class="bg-[#eff6ff] hover:bg-[#0f4c81] hover:text-white text-[#0f4c81] font-semibold text-[11px] px-3 py-1.5 rounded-[6px] transition-colors">
                                    Simpan
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
@endsection
