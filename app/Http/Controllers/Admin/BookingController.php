<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\Console;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notifications\BookingConfirmed;
use App\Notifications\BookingCancelled;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar semua booking dengan filter, search, dan pagination
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'console']);

        // Filter berdasarkan rentang tanggal start_time
        if ($request->filled('start_date')) {
            try {
                $start = Carbon::parse($request->start_date)->startOfDay();
                $query->where('start_time', '>=', $start);
            } catch (\Exception $e) {
                // ignore invalid date
            }
        }

        if ($request->filled('end_date')) {
            try {
                $end = Carbon::parse($request->end_date)->endOfDay();
                $query->where('start_time', '<=', $end);
            } catch (\Exception $e) {
                // ignore invalid date
            }
        }

        // Pagination
        $bookings = $query->latest()->paginate(10)->withQueryString();

        // Get status untuk compatibility (not used in view currently)
        $statuses = ['unpaid', 'waiting_payment', 'waiting_verification', 'pending', 'confirmed', 'completed', 'cancelled'];

        return view('admin.bookings.index', compact('bookings', 'statuses'));
    }

    /**
     * Generate PDF report berdasarkan rentang tanggal
     */
    public function report(Request $request)
    {
        $start = null;
        $end = null;

        if ($request->filled('start_date')) {
            try {
                $start = Carbon::parse($request->start_date)->startOfDay();
            } catch (\Exception $e) {
                $start = null;
            }
        }

        if ($request->filled('end_date')) {
            try {
                $end = Carbon::parse($request->end_date)->endOfDay();
            } catch (\Exception $e) {
                $end = null;
            }
        }

        $query = Booking::with(['user', 'console']);
        if ($start) $query->where('start_time', '>=', $start);
        if ($end) $query->where('start_time', '<=', $end);

        $bookings = $query->orderBy('start_time', 'asc')->get();

        $totalBookings = $bookings->count();
        $totalRevenue = $bookings->whereIn('status', ['confirmed', 'completed'])->sum('total_price');

        $pdf = Pdf::loadView('admin.bookings.report', [
            'bookings' => $bookings,
            'totalBookings' => $totalBookings,
            'totalRevenue' => $totalRevenue,
            'startDate' => $start ? $start->toDateString() : null,
            'endDate' => $end ? $end->toDateString() : null,
            'printedAt' => Carbon::now()->format('d-m-Y'),
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-booking-' . Carbon::now()->format('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Mengonfirmasi booking
     * - Ubah status booking menjadi 'confirmed'
     * - Ubah status console menjadi 'booked'
     */
    public function confirm(Booking $booking)
    {
        $booking->status = 'confirmed';
        $booking->save();

        // Update status console menjadi 'booked'
        $booking->console->status = 'booked';
        $booking->console->save();

        // Kirim notifikasi ke user
        $booking->user->notify(new BookingConfirmed($booking));

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dikonfirmasi dan console diperbarui.');
    }

    /**
     * Membatalkan booking
     * - Ubah status booking menjadi 'cancelled'
     * - Ubah status console menjadi 'available'
     */
    public function cancel(Booking $booking)
    {
        $booking->status = 'cancelled';
        $booking->save();

        // Update status console menjadi 'available'
        $booking->console->status = 'available';
        $booking->console->save();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dibatalkan dan console dikembalikan.');
    }

    /**
     * Menyelesaikan booking
     * - Ubah status booking menjadi 'completed'
     * - Ubah status console menjadi 'available'
     */
    public function complete(Booking $booking)
    {
        $booking->status = 'completed';
        $booking->save();

        // Update status console menjadi 'available'
        $booking->console->status = 'available';
        $booking->console->save();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking ditandai sebagai selesai dan console tersedia kembali.');
    }
}