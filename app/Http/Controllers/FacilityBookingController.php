<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Facility;
use App\Models\FacilityBooking;

class FacilityBookingController extends Controller
{
    /**
     * Store a new booking request from a member.
     */
    public function store(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'booking_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
        ]);

        $startDateTime = \Carbon\Carbon::parse($validated['booking_date'] . ' ' . $validated['start_time']);
        $endDateTime = \Carbon\Carbon::parse($validated['booking_date'] . ' ' . $validated['end_time']);

        // Check for conflicts
        $conflict = FacilityBooking::where('facility_id', $facility->id)
            ->where('status', 'approved')
            ->where(function ($query) use ($startDateTime, $endDateTime) {
                $query->whereBetween('start_time', [$startDateTime, $endDateTime])
                      ->orWhereBetween('end_time', [$startDateTime, $endDateTime]);
            })->exists();

        if ($conflict) {
            return back()->with('error', 'The facility is already booked for the selected time slot.');
        }

        FacilityBooking::create([
            'facility_id' => $facility->id,
            'user_id' => $request->user()->id,
            'start_time' => $startDateTime,
            'end_time' => $endDateTime,
            'status' => 'pending',
            'payment_status' => $facility->is_paid ? 'pending' : 'not_applicable',
            'amount_paid' => 0,
        ]);

        return back()->with('success', 'Your booking request has been submitted and is pending approval.');
    }

    /**
     * View member's past and upcoming bookings
     */
    public function memberBookings(Request $request)
    {
        $bookings = FacilityBooking::where('user_id', $request->user()->id)
            ->with('facility')
            ->latest('start_time')
            ->get();

        return view('member.facilities.bookings', compact('bookings'));
    }
}
