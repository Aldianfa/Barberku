<?php

namespace App\Http\Controllers;

use App\Models\BookingService;
use Illuminate\Http\Request;

class BookingServiceController extends Controller
{
    public function index()
    {
        return response()->json(BookingService::with('booking', 'service')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'service_id' => 'required|exists:services,id',
            'price' => 'required|numeric|min:0',
            'duration' => 'required|integer|min:1',
        ]);

        $bookingService = BookingService::create($validated);
        return response()->json($bookingService, 201);
    }

    public function show(BookingService $bookingService)
    {
        return response()->json($bookingService->load('booking', 'service'));
    }

    public function update(Request $request, BookingService $bookingService)
    {
        $validated = $request->validate([
            'booking_id' => 'sometimes|required|exists:bookings,id',
            'service_id' => 'sometimes|required|exists:services,id',
            'price' => 'sometimes|required|numeric|min:0',
            'duration' => 'sometimes|required|integer|min:1',
        ]);

        $bookingService->update($validated);
        return response()->json($bookingService);
    }

    public function destroy(BookingService $bookingService)
    {
        $bookingService->delete();
        return response()->json(null, 204);
    }
}
