<?php

namespace App\Contract;

use App\Models\Booking;
use App\Enums\BookingStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface BookingContract
{
    /**
     * Get paginated bookings with search and filter.
     */
    public function getPaginated(string $search = '', ?string $date = null, ?int $barberId = null, int $perPage = 10): LengthAwarePaginator;

    /**
     * Get bookings for a specific date (for the grid/timeline view).
     */
    public function getBookingsForDate(string $date): Collection;

    /**
     * Get available booking slots for a barber on a given date.
     */
    public function getAvailableSlots(int $barberId, string $date, int $durationMinutes): array;

    /**
     * Create a new booking with associated services.
     */
    public function create(array $bookingData, array $serviceIds): Booking;

    /**
     * Update an existing booking.
     */
    public function update(int $id, array $bookingData, array $serviceIds = []): Booking;

    /**
     * Update booking status.
     */
    public function updateStatus(int $id, BookingStatus $status): Booking;

    /**
     * Cancel a booking.
     */
    public function cancel(int $id): bool;
}
