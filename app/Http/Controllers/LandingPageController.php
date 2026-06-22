<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Console;
use App\Models\Testimonial;
use Carbon\Carbon;

class LandingPageController extends Controller
{
    public function index()
    {
        // Ambil SEMUA konsol (tidak peduli status), supaya bisa ditampilkan di section status unit real-time
        $allConsoles = Console::all();
        
        // Konsol yang tersedia untuk booking (status available dan stock > 0)
        $consoles = $allConsoles->where('status', 'available')->where('stock', '>', 0);
        
        $testimonials = Testimonial::where('is_approved', true)->latest()->take(5)->get();

        // --- LOGIKA UNTUK STATUS REAL-TIME ---
        $activeBookings = Booking::where('status', 'confirmed')
            ->where('start_time', '<=', now())
            ->where('end_time', '>', now())
            ->get();

        // Membuat peta unit yang sedang dibooking
        $bookedUnitsMap = [];
        foreach ($activeBookings as $booking) {
            if ($booking->unit_number) {
                $bookedUnitsMap[$booking->console_id][$booking->unit_number] = $booking->end_time;
            }
        }

        return view('landing', compact('allConsoles', 'consoles', 'testimonials', 'bookedUnitsMap'));
    }
}
