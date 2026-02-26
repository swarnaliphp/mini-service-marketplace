<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
     public function index()
    {
        $bookings = Booking::with(['service', 'customer'])
                        ->latest()
                        ->get();

        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus($id, $status)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => $status
        ]);

        return back()->with('success', 'Booking status updated successfully.');
    }
}
