<?php

namespace App\Http\Controllers;

use App\Models\ServiceBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerPortalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $allBookings = ServiceBooking::with(['category', 'payment', 'photos', 'sparepartOrders', 'statusLogs'])
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->orWhere('whatsapp', $user->phone);
            })
            ->latest('id')
            ->get();

        $activeBookings = $allBookings->whereNotIn('status', ['completed', 'delivered'])->values();
        $activeBooking = $activeBookings->first() ?? $allBookings->first();

        $completedBookings = $allBookings->whereIn('status', ['completed', 'delivered'])->values();
        $activeWarrantiesCount = $allBookings->filter(function ($b) {
            return $b->warranty_expires_at && $b->warranty_expires_at->isFuture();
        })->count();

        $activeRemainingBill = $activeBooking?->payment?->remaining_amount ?? 0;
        $activeDpPaid = $activeBooking?->payment?->down_payment ?? 0;

        return view('customer.portal', compact(
            'user',
            'allBookings',
            'activeBookings',
            'activeBooking',
            'completedBookings',
            'activeWarrantiesCount',
            'activeRemainingBill',
            'activeDpPaid'
        ));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:25'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil & alamat utama berhasil diperbarui untuk auto-fill booking berikutnya.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        if (! Hash::check($data['current_password'], Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
        }

        Auth::user()->update(['password' => $data['password']]);

        return back()->with('success', 'Password berhasil diganti.');
    }
}
