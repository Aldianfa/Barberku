<?php

namespace App\Contract;

interface ReportContract
{
    /**
     * Get dashboard stats summary within a custom date range.
     * Returns: [
     *   'today_revenue' => float,
     *   'today_bookings_count' => int,
     *   'active_barbers_count' => int,
     *   'active_members_count' => int
     * ]
     *
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return array
     */
    public function getDashboardStats(string $startDate, string $endDate): array;

    /**
     * Get daily revenue trend within a custom date range.
     * Returns array of daily revenue: [
     *   ['date' => '2026-08-01', 'label' => '01 Aug', 'total' => 150000],
     *   ...
     * ]
     *
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return array
     */
    public function getRevenueTrend(string $startDate, string $endDate): array;

    /**
     * Get barber utilization metrics within a custom date range.
     * Returns array of: [
     *   [
     *     'barber_id' => int,
     *     'name' => string,
     *     'booked_minutes' => int,
     *     'shift_minutes' => int,
     *     'utilization_rate' => float (percentage 0-100),
     *     'bookings_count' => int
     *   ],
     *   ...
     * ]
     *
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return array
     */
    public function getBarberUtilization(string $startDate, string $endDate): array;

    /**
     * Get unified list of recent operations (sales, bookings, memberships) within a date range.
     * Returns array of: [
     *   [
     *     'timestamp' => \Carbon\Carbon,
     *     'type' => string, // 'booking_created', 'sale_completed', 'membership_purchased'
     *     'description' => string,
     *     'details' => string|null,
     *     'icon' => string
     *   ],
     *   ...
     * ]
     *
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @param int $limit
     * @return array
     */
    public function getRecentOperationsFeed(string $startDate, string $endDate, int $limit = 50): array;

    /**
     * Get barber commission statistics and transaction breakdowns within a custom date range.
     *
     * @param string $startDate (Y-m-d)
     * @param string $endDate (Y-m-d)
     * @return array
     */
    public function getBarberCommissions(string $startDate, string $endDate): array;
}
