<?php

namespace App\Http\Controllers;

use App\Models\BookingStatusLog;
use App\Models\DeviceCondition;
use App\Models\DevicePhoto;
use App\Models\Payment;
use App\Models\ServiceBooking;
use App\Models\ServiceCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        if (! Auth::check()) {
            return view('booking.gate');
        }

        return $this->showForm($request);
    }

    public function showForm(Request $request)
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();
        $selectedSlug = $request->query('category', 'mesin-cuci');
        $selectedCategory = $categories->firstWhere('slug', $selectedSlug) ?? $categories->first();
        $user = Auth::user();

        return view('booking.create', compact('categories', 'selectedCategory', 'user'));
    }

    public function store(Request $request)
    {
        $cleanedPhone = preg_replace('/[^0-9]/', '', (string) $request->input('whatsapp', ''));
        $request->merge(['whatsapp_digits' => $cleanedPhone]);

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:25'],
            'whatsapp_digits' => ['required', 'digits_between:10,13'],
            'service_category_id' => ['required', 'exists:service_categories,id'],
            'device_brand' => ['nullable', 'string', 'max:100'],
            'device_model' => ['nullable', 'string', 'max:120'],
            'complaint' => ['required', 'string', 'min:5', 'max:2000'],
            'service_method' => ['required', 'in:pickup,dropoff'],
            'pickup_address' => ['required_if:service_method,pickup', 'nullable', 'string', 'max:500'],
            'scheduled_date' => ['required', 'date'],
            'scheduled_slot' => ['required', 'string', 'max:60'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'customer_name.required' => 'Nama lengkap wajib diisi.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_digits.digits_between' => 'Format nomor WhatsApp tidak valid. Gunakan angka 10-13 digit.',
            'service_category_id.required' => 'Jenis perangkat wajib dipilih.',
            'complaint.required' => 'Deskripsi keluhan perangkat wajib diisi.',
            'complaint.min' => 'Deskripsi keluhan minimal 5 karakter agar teknisi memahami kendala.',
            'pickup_address.required_if' => 'Alamat lengkap penjemputan wajib diisi untuk metode Antar-Jemput Kurir.',
            'scheduled_date.required' => 'Tanggal jadwal wajib dipilih.',
            'scheduled_slot.required' => 'Slot waktu jadwal wajib dipilih.',
            'photos.*.image' => 'File unggahan harus berupa gambar (JPG/PNG).',
            'photos.*.max' => 'Ukuran foto maksimal 5 MB per foto.',
        ]);

        $booking = DB::transaction(function () use ($request, $validated) {
            $nextNumber = (ServiceBooking::max('id') ?? 0) + 1;
            $bookingCode = 'SCS-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

            while (ServiceBooking::where('booking_code', $bookingCode)->exists()) {
                $nextNumber++;
                $bookingCode = 'SCS-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            }

            $booking = ServiceBooking::create([
                'booking_code' => $bookingCode,
                'user_id' => Auth::id(),
                'service_category_id' => $validated['service_category_id'],
                'customer_name' => $validated['customer_name'],
                'whatsapp' => $validated['whatsapp'],
                'device_brand' => $validated['device_brand'] ?? null,
                'device_model' => $validated['device_model'] ?? null,
                'complaint' => $validated['complaint'],
                'service_method' => $validated['service_method'],
                'pickup_address' => $validated['service_method'] === 'pickup' ? $validated['pickup_address'] : null,
                'scheduled_date' => $validated['scheduled_date'],
                'scheduled_slot' => $validated['scheduled_slot'],
                'status' => 'received',
            ]);

            DeviceCondition::create([
                'booking_id' => $booking->id,
                'brand' => $validated['device_brand'] ?? null,
                'model' => $validated['device_model'] ?? null,
                'initial_notes' => 'Menunggu dokumentasi pemeriksaan fisik oleh kurir / teknisi workshop.',
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $idx => $file) {
                    if ($file && $file->isValid()) {
                        $path = $file->store('device-photos', 'public');
                        DevicePhoto::create([
                            'booking_id' => $booking->id,
                            'photo_path' => $path,
                            'caption' => 'Foto Unggahan Pelanggan #' . ($idx + 1),
                            'captured_at' => now(),
                        ]);
                    }
                }
            }

            BookingStatusLog::create([
                'booking_id' => $booking->id,
                'status' => 'received',
                'changed_by' => Auth::check() ? Auth::user()->name : 'Pelanggan (Online)',
                'notes' => 'Permintaan booking diterima sistem dengan metode ' . ($booking->service_method === 'pickup' ? 'Antar-Jemput Kurir' : 'Antar Langsung ke Workshop') . '.',
                'logged_at' => now(),
            ]);

            $category = ServiceCategory::find($validated['service_category_id']);
            $payCode = 'PAY-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            while (Payment::where('payment_code', $payCode)->exists()) {
                $nextNumber++;
                $payCode = 'PAY-' . date('Y') . '-' . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
            }

            Payment::create([
                'payment_code' => $payCode,
                'booking_id' => $booking->id,
                'estimated_cost' => $category ? $category->min_price : 0,
                'down_payment' => 0,
                'remaining_amount' => $category ? $category->min_price : 0,
                'payment_status' => 'unpaid',
            ]);

            return $booking;
        });

        return redirect()->route('booking.success', $booking->booking_code);
    }

    public function success(string $bookingCode)
    {
        $booking = ServiceBooking::with(['category', 'payment'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        abort_unless(auth()->check() && (auth()->user()->isAdmin() || $booking->user_id === auth()->id()), 403);

        return view('booking.success', compact('booking'));
    }
}
