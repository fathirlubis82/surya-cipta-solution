<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ServiceBooking;
use App\Models\ServiceCategory;
use App\Models\SparepartStock;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Payment::sum('estimated_cost');
        $completedUnits = ServiceBooking::whereIn('status', ['completed', 'delivered'])->count();

        $stocks = SparepartStock::orderBy('stock_qty')->get();
        $totalStockValue = $stocks->sum(fn ($s) => $s->stock_qty * $s->unit_cost);
        $lowStockItems = $stocks->filter->isLowStock()->values();

        $categories = ServiceCategory::with(['bookings.payment'])->orderBy('sort_order')->get();
        $categoryRevenues = $categories->map(function ($cat) {
            $rev = $cat->bookings->sum(fn ($b) => $b->payment?->estimated_cost ?? 0);
            return [
                'name' => $cat->name,
                'count' => $cat->bookings->count(),
                'revenue' => $rev,
            ];
        })->sortByDesc('revenue')->values();

        $maxCatRevenue = max(1, (int) $categoryRevenues->max('revenue'));

        return view('admin.reports.index', compact(
            'totalRevenue',
            'completedUnits',
            'stocks',
            'totalStockValue',
            'lowStockItems',
            'categoryRevenues',
            'maxCatRevenue'
        ));
    }

    public function restock(Request $request, SparepartStock $stock)
    {
        $validated = $request->validate([
            'stock_qty' => ['required', 'integer', 'min:0'],
        ]);

        $stock->update(['stock_qty' => $validated['stock_qty']]);

        return redirect()->route('admin.reports.index')->with('success', "Stok {$stock->part_name} berhasil diperbarui menjadi {$stock->stock_qty} unit.");
    }
}
