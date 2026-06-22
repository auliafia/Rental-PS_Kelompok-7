<?php

namespace App\Http\Controllers\Customer;

use App\Models\Booking;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function form(Booking $booking)
    {
        return view('customer.payment', compact('booking'));
    }

    public function upload(Request $request, Booking $booking)
    {
        $request->validate([
            'payment_proof' => 'required|image|max:2048'
        ]);

        $filename = time() . '.' . $request
            ->payment_proof
            ->extension();

        $request->payment_proof->storeAs(
            'payment_proofs',
            $filename,
            'public'
        );

        $booking->update([
            'payment_proof' => 'payment_proofs/' . $filename,
            'status' => 'waiting_verification'
        ]);

        return redirect()
            ->route('customer.history')
            ->with('success', 'Bukti transfer berhasil dikirim');
    }
}
