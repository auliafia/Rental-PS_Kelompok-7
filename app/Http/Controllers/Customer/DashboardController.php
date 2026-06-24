<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard customer.
     */
    public function index()
    {
        return view('customer.dashboard');
    }

    /**
     * Menampilkan halaman riwayat transaksi customer.
     */
    public function history(Request $request)
    {
        // 2. Tambahkan blok kode ini untuk mengecek notifikasi
        if ($request->has('read')) {
            $notification = Auth::user()->notifications()->where('id', $request->read)->first();
            if ($notification) {
                $notification->markAsRead();
            }
        }

        // Filter berdasarkan rentang tanggal start_time milik user yg login
        $query = Booking::where('user_id', Auth::id());

        if ($request->filled('start_date')) {
            try {
                $start = \Carbon\Carbon::parse($request->start_date)->startOfDay();
                $query->where('start_time', '>=', $start);
            } catch (\Exception $e) {
                // ignore
            }
        }

        if ($request->filled('end_date')) {
            try {
                $end = \Carbon\Carbon::parse($request->end_date)->endOfDay();
                $query->where('start_time', '<=', $end);
            } catch (\Exception $e) {
                // ignore
            }
        }

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('customer.history', compact('bookings'));
    }
    // ===== AKHIR DARI EDIT =====
}