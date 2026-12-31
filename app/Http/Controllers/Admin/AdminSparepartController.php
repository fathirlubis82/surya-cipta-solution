<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceBooking;
use App\Models\SparepartOrder;
use Illuminate\Http\Request;

class AdminSparepartController extends Controller
{
    public function index(Request $request)
    {
        $selectedBookingCode = $request->query('booking');
        $bookings = ServiceBooking::with('category')->orderBy('id')->get();
        $orders = SparepartOrder::with('booking')->latest('id')->get();

        return view('admin.spareparts.index', compact('bookings', 'orders', 'selectedBookingCode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_code' => ['required', 'exists:service_bookings,booking_code'],
            'part_name' => ['required', 'string', 'max:200'],
            'supplier' => ['required', 'string', 'max:150'],
            'quantity' => ['nullable', 'integer', 'min:1'],
            'purchase_price' => ['required', 'integer', 'min:0'],
            'selling_price' => ['nullable', 'integer', 'min:0'],
            'estimated_arrival' => ['nullable', 'date'],
        ], [
            'booking_code.exists' => 'ID Booking tidak ditemukan di database.',
            'part_name.required' => 'Nama suku cadang wajib diisi.',
            'supplier.required' => 'Nama supplier wajib diisi.',
            'purchase_price.required' => 'Harga beli wajib diisi.',
        ]);

        $booking = ServiceBooking::where('booking_code', $validated['booking_code'])->firstOrFail();

        $nextNumber = (SparepartOrder::max('id') ?? 0) + 1;
        $poCode = 'PO-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        while (SparepartOrder::where('po_code', $poCode)->exists()) {
            $nextNumber++;
            $poCode = 'PO-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
        }

        $purchasePrice = (int) $validated['purchase_price'];
        $sellingPrice = (int) ($validated['selling_price'] ?? round($purchasePrice * 1.45));

        SparepartOrder::create([
            'po_code' => $poCode,
            'booking_id' => $booking->id,
            'part_name' => $validated['part_name'],
            'supplier' => $validated['supplier'],
            'quantity' => (int) ($validated['quantity'] ?? 1),
            'purchase_price' => $purchasePrice,
            'selling_price' => $sellingPrice,
            'status' => 'ordered',
            'estimated_arrival' => $validated['estimated_arrival'] ?? now()->addDays(3)->toDateString(),
        ]);

        return redirect()->route('admin.spareparts.index')->with('success', "Pre-Order {$poCode} untuk {$booking->booking_code} berhasil dibuat.");
    }

    public function updateStatus(Request $request, SparepartOrder $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:ordered,in_transit,arrived,installed'],
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->route('admin.spareparts.index')->with('success', "Status {$order->po_code} diperbarui menjadi " . $order->statusLabel() . '.');
    }
}
