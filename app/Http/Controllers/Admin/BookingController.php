<?php

namespace App\Http\Controllers\Admin;

use App\Models\Booking;
use App\Models\Console;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Notifications\BookingConfirmed;
use App\Notifications\BookingCancelled;

class BookingController extends Controller
{
    /**
     * Menampilkan daftar semua booking dengan filter, search, dan pagination
     */
    public function index(Request $request)
    {
        $query = Booking::with(['user', 'console']);

        // Filter berdasarkan status
        if ($request->filled('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // Search berdasarkan nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('console', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        // Pagination
        $bookings = $query->latest()->paginate(10);

        // Get status untuk filter dropdown
        $statuses = ['unpaid', 'confirmed', 'completed', 'cancelled'];

        return view('admin.bookings.index', compact('bookings', 'statuses'));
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