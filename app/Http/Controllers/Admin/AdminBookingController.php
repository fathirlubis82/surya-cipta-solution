<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingStatusLog;
use App\Models\DeviceCondition;
use App\Models\DevicePhoto;
use App\Models\Payment;
use App\Models\ServiceBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminBookingController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $method = trim((string) $request->query('method', ''));

        $bookings = ServiceBooking::with(['category', 'payment'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('device_brand', 'like', "%{$search}%")
                        ->orWhere('device_model', 'like', "%{$search}%");
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($method !== '', fn ($q) => $q->where('service_method', $method))
            ->orderBy('id')
            ->get();

        return view('admin.bookings.index', compact('bookings', 'search', 'status', 'method'));
    }

    public function editStatus(?ServiceBooking $booking = null)
    {
        $bookingsList = ServiceBooking::with('category')->orderBy('id')->get();
        $booking = $booking ?? $bookingsList->first();

        if ($booking) {
            $booking->load(['category', 'statusLogs']);
        }

        return view('admin.bookings.status', compact('booking', 'bookingsList'));
    }

    public function updateStatus(Request $request, ServiceBooking $booking)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:received,inspected,waiting_part,completed,delivered'],
            'technician_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $booking->update([
            'status' => $validated['status'],
            'technician_notes' => $validated['technician_notes'] ?? $booking->technician_notes,
            'warranty_expires_at' => in_array($validated['status'], ['completed', 'delivered'], true) && ! $booking->warranty_expires_at
                ? now()->addYear()->toDateString()
                : $booking->warranty_expires_at,
        ]);

        BookingStatusLog::create([
            'booking_id' => $booking->id,
            'status' => $validated['status'],
            'changed_by' => Auth::user()?->name ?? 'Bapak Syahri Surya',
            'notes' => $validated['technician_notes'] ?: ('Status diperbarui ke ' . (ServiceBooking::STATUS_META[$validated['status']]['label'] ?? $validated['status']) . '.'),
            'logged_at' => now(),
        ]);

        return redirect()
            ->route('admin.bookings.status', $booking)
            ->with('success', 'Status servis ' . $booking->booking_code . ' berhasil diperbarui dan langsung tersinkron ke halaman Lacak Servis pelanggan.');
    }

    public function editCondition(?ServiceBooking $booking = null)
    {
        $bookingsList = ServiceBooking::with('category')->orderBy('id')->get();
        $booking = $booking ?? $bookingsList->first();

        if ($booking) {
            $booking->load(['category', 'condition', 'photos']);
        }

        return view('admin.bookings.condition', compact('booking', 'bookingsList'));
    }

    public function updateCondition(Request $request, ServiceBooking $booking)
    {
        $validated = $request->validate([
            'brand' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:120'],
            'initial_notes' => ['nullable', 'string', 'max:2000'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_caption' => ['nullable', 'string', 'max:120'],
        ]);

        DeviceCondition::updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'brand' => $validated['brand'] ?? $booking->device_brand,
                'model' => $validated['model'] ?? $booking->device_model,
                'checklist_casing' => $request->boolean('checklist_casing'),
                'checklist_power_cable' => $request->boolean('checklist_power_cable'),
                'checklist_buttons_panel' => $request->boolean('checklist_buttons_panel'),
                'checklist_accessories' => $request->boolean('checklist_accessories'),
                'initial_notes' => $validated['initial_notes'] ?? '',
            ]
        );

        $booking->update([
            'device_brand' => $validated['brand'] ?? $booking->device_brand,
            'device_model' => $validated['model'] ?? $booking->device_model,
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $idx => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('device-photos', 'public');
                    DevicePhoto::create([
                        'booking_id' => $booking->id,
                        'photo_path' => $path,
                        'caption' => ($validated['photo_caption'] ?: 'Dokumentasi Kondisi Awal') . ' #' . ($idx + 1),
                        'captured_at' => now(),
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.bookings.condition', $booking)
            ->with('success', 'Dokumentasi kondisi awal perangkat ' . $booking->booking_code . ' berhasil disimpan.');
    }

    public function editPayment(?ServiceBooking $booking = null)
    {
        $bookingsList = ServiceBooking::with('category')->orderBy('id')->get();
        $booking = $booking ?? $bookingsList->first();

        if ($booking) {
            $booking->load(['category', 'payment']);
            if (! $booking->payment) {
                $nextNum = (Payment::max('id') ?? 0) + 1;
                $booking->payment()->create([
                    'payment_code' => 'PAY-' . date('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
                    'estimated_cost' => $booking->category?->min_price ?? 0,
                    'down_payment' => 0,
                    'remaining_amount' => $booking->category?->min_price ?? 0,
                    'payment_status' => 'unpaid',
                ]);
                $booking->load('payment');
            }
        }

        $ledgerPayments = Payment::with('booking')
            ->whereIn('payment_status', ['dp', 'tempo'])
            ->orderBy('id')
            ->get();

        $totalTempoAmount = Payment::where('payment_status', 'tempo')->sum('remaining_amount');

        return view('admin.bookings.payment', compact('booking', 'bookingsList', 'ledgerPayments', 'totalTempoAmount'));
    }

    public function updatePayment(Request $request, ServiceBooking $booking)
    {
        $validated = $request->validate([
            'estimated_cost' => ['required', 'integer', 'min:0'],
            'down_payment' => ['required', 'integer', 'min:0'],
            'payment_status' => ['required', 'in:unpaid,dp,tempo,paid'],
            'due_date' => ['nullable', 'date'],
        ]);

        $estimated = (int) $validated['estimated_cost'];
        $dp = $validated['payment_status'] === 'paid' ? $estimated : min((int) $validated['down_payment'], $estimated);
        $remaining = max(0, $estimated - $dp);

        $payment = $booking->payment;
        if (! $payment) {
            $nextNum = (Payment::max('id') ?? 0) + 1;
            $payment = new Payment([
                'payment_code' => 'PAY-' . date('Y') . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT),
                'booking_id' => $booking->id,
            ]);
        }

        $payment->fill([
            'estimated_cost' => $estimated,
            'down_payment' => $dp,
            'remaining_amount' => $remaining,
            'payment_status' => $validated['payment_status'],
            'due_date' => $validated['due_date'] ?? null,
            'paid_at' => $validated['payment_status'] === 'paid' ? now() : null,
        ]);
        $payment->save();

        return redirect()
            ->route('admin.bookings.payment', $booking)
            ->with('success', 'Catatan pembayaran ' . $payment->payment_code . ' (' . $booking->booking_code . ') berhasil diperbarui.');
    }
}
