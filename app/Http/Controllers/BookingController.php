<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Ensure only logged-in users access bookings
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show bookings RECEIVED by garage owner
     */
    public function index()
    {
        $bookings = Booking::whereHas('service.garage', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->with(['service.garage'])
        ->latest()
        ->get();

        return view('bookings.index', compact('bookings'));
    }

    /**
     * Store a new booking
     */
    public function store(Request $request)
    {
        $request->validate([
            'services' => 'required|array',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
        ]);

        foreach ($request->services as $serviceId) {
            Booking::create([
                'user_id' => auth()->id(), // customer
                'service_id' => $serviceId,
                'booking_date' => $request->booking_date,
                'booking_time' => $request->booking_time,
                'status' => 'confirmed',
            ]);
        }

        return redirect()->back()->with(
            'success',
            'Your booking is confirmed on '
            . $request->booking_date
            . ' at '
            . $request->booking_time
        );
    }

    public function destroy(Booking $booking)
{
    // Ensure only garage owner can delete
    if ($booking->service->garage->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $booking->delete();

    return redirect()->back()->with('success', 'Booking removed from history');
}

}
