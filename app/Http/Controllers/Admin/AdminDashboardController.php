<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ServiceBooking;
use App\Models\ServiceCategory;
use App\Models\SparepartOrder;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $newBookingsCount = ServiceBooking::where('status', 'received')->count();
        $inspectedCount = ServiceBooking::where('status', 'inspected')->count();
        $waitingPoCount = SparepartOrder::whereIn('status', ['ordered', 'in_transit'])->count();

        $tempoPayments = Payment::where('payment_status', 'tempo')->get();
        $tempoTotalAmount = $tempoPayments->sum('remaining_amount');
        $tempoCustomerCount = $tempoPayments->count();

        $categories = ServiceCategory::withCount('bookings')->orderBy('sort_order')->get();
        $totalUnitsCount = max(1, ServiceBooking::count());

        $recentBookings = ServiceBooking::with('category')
            ->latest('id')
            ->take(3)
            ->get();

        $firstBooking = ServiceBooking::orderBy('id')->first();

        return view('admin.dashboard', compact(
            'newBookingsCount',
            'inspectedCount',
            'waitingPoCount',
            'tempoTotalAmount',
            'tempoCustomerCount',
            'categories',
            'totalUnitsCount',
            'recentBookings',
            'firstBooking'
        ));
    }
}
