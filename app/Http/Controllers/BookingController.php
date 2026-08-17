<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Enum;
use App\Enums\BookingStatus;

class BookingController extends Controller
{
    public function index()
    {
        return response()->json(Booking::with('customer', 'barber')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_no' => 'required|string|unique:bookings,booking_no',
            'customer_id' => 'required|exists:customers,id',
            'barber_id' => 'required|exists:employees,id',
            'booking_date' => 'required|date',
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
            'status' => ['required', new Enum(BookingStatus::class)],
            'notes' => 'nullable|string',
        ]);

        $booking = Booking::create($validated);
        return response()->json($booking, 201);
    }

    public function show(Booking $booking)
    {
        return response()->json($booking->load('customer', 'barber', 'bookingServices'));
    }

    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'booking_no' => 'sometimes|required|string|unique:bookings,booking_no,' . $booking->id,
            'customer_id' => 'sometimes|required|exists:customers,id',
            'barber_id' => 'sometimes|required|exists:employees,id',
            'booking_date' => 'sometimes|required|date',
            'start_time' => 'sometimes|required|date_format:H:i:s',
            'end_time' => 'sometimes|required|date_format:H:i:s|after:start_time',
            'status' => ['sometimes', 'required', new Enum(BookingStatus::class)],
            'notes' => 'nullable|string',
        ]);

        $booking->update($validated);
        return response()->json($booking);
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return response()->json(null, 204);
    }
}
