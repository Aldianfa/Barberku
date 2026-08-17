<?php

namespace App\Services;

use App\Contract\BookingContract;
use App\Models\Booking;
use App\Models\BookingService as BookingServiceRelation;
use App\Models\EmployeeSchedule;
use App\Models\Service;
use App\Enums\BookingStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BookingService implements BookingContract
{
    public function getPaginated(string $search = '', ?string $date = null, ?int $barberId = null, int $perPage = 10): LengthAwarePaginator
    {
        $query = Booking::with(['customer', 'barber', 'bookingServices.service']);

        if (!empty($date)) {
            $query->whereDate('booking_date', $date);
        }

        if (!empty($barberId)) {
            $query->where('barber_id', $barberId);
        }

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_no', 'like', "%{$search}%")
                  ->orWhereHas('customer', function ($cq) use ($search) {
                      $cq->where('name', 'like', "%{$search}%")
                         ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        return $query->latest('start_time')->paginate($perPage);
    }

    public function getBookingsForDate(string $date): Collection
    {
        return Booking::with(['customer', 'barber', 'bookingServices.service'])
            ->whereDate('booking_date', $date)
            ->where('status', '!=', BookingStatus::CANCELLED)
            ->orderBy('start_time')
            ->get();
    }

    public function getAvailableSlots(int $barberId, string $date, int $durationMinutes): array
    {
        $dayOfWeek = date('w', strtotime($date));

        // Get barber weekly schedule for this day of the week
        $schedule = EmployeeSchedule::where('employee_id', $barberId)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$schedule || !$schedule->is_working) {
            return []; // Barber is off duty
        }

        $shiftStart = strtotime($schedule->start_time);
        $shiftEnd = strtotime($schedule->end_time);

        // Get existing active bookings for this barber on this date
        $existingBookings = Booking::where('barber_id', $barberId)
            ->whereDate('booking_date', $date)
            ->whereNotIn('status', [BookingStatus::CANCELLED, BookingStatus::NO_SHOW])
            ->get();

        $availableSlots = [];
        $slotInterval = 30 * 60; // 30-minute intervals

        for ($time = $shiftStart; $time < $shiftEnd; $time += $slotInterval) {
            $slotStart = $time;
            $slotEnd = $time + ($durationMinutes * 60);

            // Check if slot exceeds shift end time
            if ($slotEnd > $shiftEnd) {
                continue;
            }

            // Check overlap with existing bookings
            $hasOverlap = false;
            foreach ($existingBookings as $booking) {
                $bookingStart = strtotime($booking->start_time);
                $bookingEnd = strtotime($booking->end_time);

                if ($slotStart < $bookingEnd && $slotEnd > $bookingStart) {
                    $hasOverlap = true;
                    break;
                }
            }

            if (!$hasOverlap) {
                $availableSlots[] = date('H:i', $slotStart);
            }
        }

        return $availableSlots;
    }

    public function create(array $bookingData, array $serviceIds): Booking
    {
        return DB::transaction(function () use ($bookingData, $serviceIds) {
            $services = Service::whereIn('id', $serviceIds)->get();
            if ($services->isEmpty()) {
                throw new \Exception("Please select at least one service.");
            }

            $totalDuration = $services->sum('duration');
            $startTime = $bookingData['start_time'];
            $endTime = date('H:i:s', strtotime($startTime . " +{$totalDuration} minutes"));

            // Perform safety validation
            $this->validateAvailability(
                $bookingData['barber_id'],
                $bookingData['booking_date'],
                $startTime,
                $endTime
            );

            // Generate Booking No
            if (empty($bookingData['booking_no'])) {
                $bookingData['booking_no'] = 'BKG-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            }

            $booking = Booking::create([
                'booking_no' => $bookingData['booking_no'],
                'customer_id' => $bookingData['customer_id'],
                'barber_id' => $bookingData['barber_id'],
                'booking_date' => $bookingData['booking_date'],
                'start_time' => $startTime,
                'end_time' => $endTime,
                'status' => $bookingData['status'] ?? BookingStatus::BOOKED,
                'notes' => $bookingData['notes'] ?? null,
            ]);

            // Save booking services details at creation time
            foreach ($services as $service) {
                BookingServiceRelation::create([
                    'booking_id' => $booking->id,
                    'service_id' => $service->id,
                    'price' => $service->price,
                    'duration' => $service->duration,
                ]);
            }

            return $booking;
        });
    }

    public function update(int $id, array $bookingData, array $serviceIds = []): Booking
    {
        return DB::transaction(function () use ($id, $bookingData, $serviceIds) {
            $booking = Booking::findOrFail($id);

            // If new service ids are provided, recalculate duration and end time
            if (!empty($serviceIds)) {
                $services = Service::whereIn('id', $serviceIds)->get();
                $totalDuration = $services->sum('duration');
                
                $startTime = $bookingData['start_time'] ?? $booking->start_time;
                $bookingDate = $bookingData['booking_date'] ?? $booking->booking_date->toDateString();
                $endTime = date('H:i:s', strtotime($startTime . " +{$totalDuration} minutes"));

                // Validate availability (excluding current booking ID to avoid self-overlap)
                $this->validateAvailability(
                    $bookingData['barber_id'] ?? $booking->barber_id,
                    $bookingDate,
                    $startTime,
                    $endTime,
                    $id
                );

                // Update basic booking details
                $booking->update([
                    'customer_id' => $bookingData['customer_id'] ?? $booking->customer_id,
                    'barber_id' => $bookingData['barber_id'] ?? $booking->barber_id,
                    'booking_date' => $bookingDate,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'status' => $bookingData['status'] ?? $booking->status,
                    'notes' => $bookingData['notes'] ?? $booking->notes,
                ]);

                // Sync booking services
                $booking->bookingServices()->delete();
                foreach ($services as $service) {
                    BookingServiceRelation::create([
                        'booking_id' => $booking->id,
                        'service_id' => $service->id,
                        'price' => $service->price,
                        'duration' => $service->duration,
                    ]);
                }
            } else {
                // Updating basic booking properties only (without service changes)
                $startTime = $bookingData['start_time'] ?? $booking->start_time;
                $endTime = $bookingData['end_time'] ?? $booking->end_time;
                $bookingDate = $bookingData['booking_date'] ?? $booking->booking_date->toDateString();

                // If schedule times are changing, validate availability
                if (isset($bookingData['start_time']) || isset($bookingData['booking_date']) || isset($bookingData['barber_id'])) {
                    $this->validateAvailability(
                        $bookingData['barber_id'] ?? $booking->barber_id,
                        $bookingDate,
                        $startTime,
                        $endTime,
                        $id
                    );
                }

                $booking->update([
                    'customer_id' => $bookingData['customer_id'] ?? $booking->customer_id,
                    'barber_id' => $bookingData['barber_id'] ?? $booking->barber_id,
                    'booking_date' => $bookingDate,
                    'start_time' => $startTime,
                    'end_time' => $endTime,
                    'status' => $bookingData['status'] ?? $booking->status,
                    'notes' => $bookingData['notes'] ?? $booking->notes,
                ]);
            }

            return $booking;
        });
    }

    public function updateStatus(int $id, BookingStatus $status): Booking
    {
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $status]);
        return $booking;
    }

    public function cancel(int $id): bool
    {
        $booking = Booking::findOrFail($id);
        return $booking->update(['status' => BookingStatus::CANCELLED]);
    }

    /**
     * Internal validator to prevent schedule collisions or booking off-duty staff.
     */
    protected function validateAvailability(int $barberId, string $date, string $startTime, string $endTime, ?int $excludeBookingId = null): void
    {
        $dayOfWeek = date('w', strtotime($date));

        // Roster check
        $schedule = EmployeeSchedule::where('employee_id', $barberId)
            ->where('day_of_week', $dayOfWeek)
            ->first();

        if (!$schedule || !$schedule->is_working) {
            throw new \Exception("The selected barber is off duty on this day of the week.");
        }

        // Shift range check
        if (strtotime($startTime) < strtotime($schedule->start_time) || strtotime($endTime) > strtotime($schedule->end_time)) {
            throw new \Exception("The booking time falls outside of the barber's active shift (" . substr($schedule->start_time, 0, 5) . " - " . substr($schedule->end_time, 0, 5) . ").");
        }

        // Overlap checking
        $query = Booking::where('barber_id', $barberId)
            ->whereDate('booking_date', $date)
            ->whereNotIn('status', [BookingStatus::CANCELLED, BookingStatus::NO_SHOW]);

        if ($excludeBookingId) {
            $query->where('id', '!=', $excludeBookingId);
        }

        $overlapBookings = $query->get();

        foreach ($overlapBookings as $booking) {
            $bookingStart = strtotime($booking->start_time);
            $bookingEnd = strtotime($booking->end_time);

            if (strtotime($startTime) < $bookingEnd && strtotime($endTime) > $bookingStart) {
                throw new \Exception("This time slot is already booked for this barber. Please select another slot.");
            }
        }
    }
}
