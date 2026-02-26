<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
     public function store(Request $request, $serviceId)
    {
        $request->validate([
            'booking_date' => 'required|date|after_or_equal:today'
        ]);

        Booking::create([
            'service_id'   => $serviceId,
            'customer_id'  => auth()->id(),
            'booking_date' => $request->booking_date,
            'status'       => 'pending'
        ]);

        return back()->with('success', 'Service booked successfully! Waiting for approval.');
    }
}
