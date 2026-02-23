<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Skate;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fio' => 'required|string|max:255',
            'phone' => 'required|string|max:18',
            'hours' => 'required|in:1,2,3,4',
            'with_skates' => 'boolean',
            'skate_id' => 'required_if:with_skates,1|exists:skates,id'
        ]);

        $totalAmount = 300; // Входной билет
        
        if ($request->with_skates) {
            $totalAmount += 150 * $request->hours;
        }

        $booking = Booking::create([
            'fio' => $request->fio,
            'phone' => $request->phone,
            'hours' => $request->hours,
            'with_skates' => $request->with_skates ?? false,
            'skate_id' => $request->skate_id,
            'total_amount' => $totalAmount,
            'entry_paid' => false,
            'skates_paid' => false
        ]);

        return redirect()->route('payment', $booking);
    }

    public function payment(Booking $booking)
    {
        return view('payment', compact('booking'));
    }

    public function processPayment(Request $request, Booking $booking)
    {
        // Имитация оплаты через ЮKassa
        $booking->update([
            'entry_paid' => true,
            'skates_paid' => $booking->with_skates ? true : false
        ]);

        return redirect()->route('success', $booking);
    }

    public function success(Booking $booking)
    {
        return view('success', compact('booking'));
    }
}