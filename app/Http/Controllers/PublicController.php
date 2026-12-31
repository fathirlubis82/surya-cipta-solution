<?php

namespace App\Http\Controllers;

use App\Models\ServiceBooking;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Models\WorkshopSetting;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();
        $testimonials = Testimonial::where('is_featured', true)->take(3)->get();

        return view('public.home', compact('categories', 'testimonials'));
    }

    public function guestOverview()
    {
        return view('public.guest-overview');
    }

    public function about()
    {
        return view('public.about');
    }

    public function catalog()
    {
        $categories = ServiceCategory::where('is_active', true)->orderBy('sort_order')->get();

        return view('public.catalog', compact('categories'));
    }

    public function warranty()
    {
        $warrantyDuration = WorkshopSetting::getValue('warranty_policy_duration', 'Hingga 1 Tahun (Kebijakan Resmi)');
        $warrantyNotes = WorkshopSetting::getValue(
            'warranty_policy_notes',
            'Setiap penggantian suku cadang baru dan original melalui Surya Cipta Solution dilindungi garansi resmi mulai dari 3 bulan hingga 1 tahun penuh sesuai jenis komponen.'
        );
        $serviceArea = WorkshopSetting::getValue('service_area', 'Jabodetabek & Sekitarnya');

        return view('public.warranty', compact('warrantyDuration', 'warrantyNotes', 'serviceArea'));
    }

    public function tracking(Request $request)
    {
        $code = trim((string) $request->query('code', ''));
        $booking = null;
        $notFound = false;

        if ($code !== '') {
            $booking = ServiceBooking::with([
                'category',
                'condition',
                'photos',
                'payment',
                'sparepartOrders',
                'statusLogs',
            ])->where('booking_code', strtoupper($code))->first();

            if (! $booking) {
                $notFound = true;
            }
        }

        return view('public.tracking', compact('code', 'booking', 'notFound'));
    }

    public function contact()
    {
        $address = WorkshopSetting::getValue('workshop_address', 'Jl. Raya Teknologi No. 88, Mampang Prapatan, Jakarta Selatan 12790');
        $whatsapp = WorkshopSetting::getValue('workshop_whatsapp', '0857-2362-1482');
        $email = WorkshopSetting::getValue('workshop_email', 'suryaciptasolution80@gmail.com');

        return view('public.contact', compact('address', 'whatsapp', 'email'));
    }
}
