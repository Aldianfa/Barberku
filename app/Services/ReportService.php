<?php

namespace App\Services;

use App\Contract\ReportContract;
use App\Models\Sale;
use App\Models\Booking;
use App\Models\Employee;
use App\Models\CustomerMembership;
use App\Models\EmployeeSchedule;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\SaleItem;
use App\Enums\EmployeeRole;
use App\Enums\MembershipStatus;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\PaymentMethod;
use Carbon\Carbon;

class ReportService implements ReportContract
{
    /**
     * Get dashboard stats summary within a custom date range.
     */
    public function getDashboardStats(string $startDate, string $endDate): array
    {
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();
        $today = Carbon::today()->toDateString();

        // 1. Total Revenue Today
        $revenueToday = (float) Sale::whereDate('paid_at', $today)
            ->where('payment_status', PaymentStatus::PAID)
            ->sum('grand_total');

        // 2. Revenue This Month
        $startOfMonth = Carbon::today()->startOfMonth()->toDateTimeString();
        $endOfMonth = Carbon::today()->endOfMonth()->toDateTimeString();
        $revenueMonth = (float) Sale::whereBetween('paid_at', [$startOfMonth, $endOfMonth])
            ->where('payment_status', PaymentStatus::PAID)
            ->sum('grand_total');

        // 3. Total Transactions (Paid Sales in range)
        $totalTransactions = Sale::whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PAID)
            ->count();

        // 4. Total Customers (All-time in database)
        $totalCustomers = Customer::count();

        // 5. New Customers (Created in date range)
        $newCustomers = Customer::whereBetween('created_at', [$startDateTime, $endDateTime])->count();

        // 6. Returning Customers
        // Customers who checked out in range, but had at least one check out before the start date
        $returningCustomers = Customer::whereHas('sales', function ($q) use ($startDateTime, $endDateTime) {
            $q->where('payment_status', PaymentStatus::PAID)
              ->whereBetween('paid_at', [$startDateTime, $endDateTime]);
        })->whereHas('sales', function ($q) use ($startDateTime) {
            $q->where('payment_status', PaymentStatus::PAID)
              ->where('paid_at', '<', $startDateTime);
        })->count();

        // 7. Total Booking in range
        $totalBookings = Booking::whereDate('booking_date', '>=', $startDate)
            ->whereDate('booking_date', '<=', $endDate)
            ->count();

        // 8. Walk-in vs Booking ratios
        $walkinCount = Sale::whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PAID)
            ->whereNull('booking_id')
            ->count();

        $bookingSalesCount = Sale::whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PAID)
            ->whereNotNull('booking_id')
            ->count();

        // 9. Membership Active in range
        $membershipActive = CustomerMembership::whereDate('purchase_date', '<=', $endDate)
            ->whereDate('expired_date', '>=', $startDate)
            ->where('status', MembershipStatus::ACTIVE)
            ->count();

        // 10. Package Remaining (visits remaining)
        $packageRemaining = (int) CustomerMembership::whereDate('purchase_date', '<=', $endDate)
            ->whereDate('expired_date', '>=', $startDate)
            ->where('status', MembershipStatus::ACTIVE)
            ->sum('remaining_visit');

        // 11. Pending Payment in range
        $pendingPayment = (float) Sale::whereBetween('created_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PENDING)
            ->sum('grand_total');

        // 12. Cash vs QRIS vs Card vs E-wallet Breakdown
        $rawPaymentMethods = Payment::whereHas('sale', function ($q) use ($startDateTime, $endDateTime) {
            $q->where('payment_status', PaymentStatus::PAID)
              ->whereBetween('paid_at', [$startDateTime, $endDateTime]);
        })
        ->selectRaw('payment_method, SUM(amount) as total')
        ->groupBy('payment_method')
        ->pluck('total', 'payment_method')
        ->toArray();

        $cashTotal = (float) ($rawPaymentMethods[PaymentMethod::CASH->value] ?? 0);
        $qrisTotal = (float) ($rawPaymentMethods[PaymentMethod::QRIS->value] ?? 0);
        $cardTotal = (float) (($rawPaymentMethods[PaymentMethod::DEBIT->value] ?? 0) + ($rawPaymentMethods[PaymentMethod::CREDIT_CARD->value] ?? 0));
        $ewalletTotal = (float) ($rawPaymentMethods[PaymentMethod::EWALLET->value] ?? 0);

        $paymentMethods = [
            'cash' => $cashTotal,
            'qris' => $qrisTotal,
            'card' => $cardTotal,
            'ewallet' => $ewalletTotal,
        ];

        // 13. Top Service list
        $topServices = SaleItem::whereHas('sale', function ($q) use ($startDateTime, $endDateTime) {
            $q->where('payment_status', PaymentStatus::PAID)
              ->whereBetween('paid_at', [$startDateTime, $endDateTime]);
        })
        ->whereNotNull('service_id')
        ->selectRaw('service_id, SUM(qty) as total_qty, SUM(subtotal) as total_revenue')
        ->groupBy('service_id')
        ->orderByDesc('total_qty')
        ->with('service')
        ->take(5)
        ->get()
        ->map(function ($item) {
            return [
                'name' => $item->service->name ?? 'Deleted Service',
                'qty' => (int) $item->total_qty,
                'revenue' => (float) $item->total_revenue,
            ];
        })
        ->toArray();

        // 14. Top Barber list
        $topBarbers = Booking::whereDate('booking_date', '>=', $startDate)
            ->whereDate('booking_date', '<=', $endDate)
            ->where('status', BookingStatus::COMPLETED)
            ->selectRaw('barber_id, COUNT(*) as total_bookings')
            ->groupBy('barber_id')
            ->orderByDesc('total_bookings')
            ->with('barber')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->barber->name ?? 'Deleted Barber',
                    'bookings_count' => (int) $item->total_bookings,
                ];
            })
            ->toArray();

        // Active Barbers count for rosters
        $activeBarbersCount = Employee::where('is_active', true)
            ->whereHas('user', function ($q) {
                $q->where('role', EmployeeRole::BARBER);
            })
            ->count();

        return [
            'revenue_today' => $revenueToday,
            'revenue_month' => $revenueMonth,
            'total_transactions' => $totalTransactions,
            'total_customers' => $totalCustomers,
            'new_customers' => $newCustomers,
            'returning_customers' => $returningCustomers,
            'total_bookings' => $totalBookings,
            'membership_active' => $membershipActive,
            'package_remaining' => $packageRemaining,
            'pending_payment' => $pendingPayment,
            'walkin_count' => $walkinCount,
            'booking_sales_count' => $bookingSalesCount,
            'payment_methods' => $paymentMethods,
            'top_services' => $topServices,
            'top_barbers' => $topBarbers,
            'active_barbers_count' => $activeBarbersCount, // Keep for backward compatibility/shifts UI
        ];
    }

    /**
     * Get revenue trend within a custom date range.
     */
    public function getRevenueTrend(string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = $start->diffInDays($end) + 1;

        if ($days > 90) {
            $days = 90;
            $start = $end->copy()->subDays(89);
        }

        $trend = [];

        for ($i = 0; $i < $days; $i++) {
            $currentDate = $start->copy()->addDays($i)->toDateString();
            
            if ($days <= 14) {
                $label = $start->copy()->addDays($i)->format('d M');
            } elseif ($days <= 31) {
                $label = $start->copy()->addDays($i)->format('d');
            } else {
                $label = $start->copy()->addDays($i)->format('d/m');
            }

            $total = (float) Sale::whereDate('paid_at', $currentDate)
                ->where('payment_status', PaymentStatus::PAID)
                ->sum('grand_total');

            $trend[] = [
                'date' => $currentDate,
                'label' => $label,
                'total' => $total,
            ];
        }

        return $trend;
    }

    /**
     * Get barber utilization metrics within a custom date range.
     */
    public function getBarberUtilization(string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $days = $start->diffInDays($end) + 1;

        if ($days > 90) {
            $days = 90;
            $start = $end->copy()->subDays(89);
        }

        $barbers = Employee::where('is_active', true)
            ->whereHas('user', function ($q) {
                $q->where('role', EmployeeRole::BARBER);
            })
            ->get();

        $utilization = [];

        foreach ($barbers as $barber) {
            $totalShiftMinutes = 0;
            $totalBookedMinutes = 0;

            for ($i = 0; $i < $days; $i++) {
                $currentDay = $start->copy()->addDays($i);
                $dayOfWeek = $currentDay->dayOfWeek;

                $schedule = EmployeeSchedule::where('employee_id', $barber->id)
                    ->where('day_of_week', $dayOfWeek)
                    ->first();

                if ($schedule && $schedule->is_working) {
                    $sTime = strtotime($schedule->start_time);
                    $eTime = strtotime($schedule->end_time);
                    $totalShiftMinutes += max(0, ($eTime - $sTime) / 60);
                } else {
                    $totalShiftMinutes += ($schedule && !$schedule->is_working) ? 0 : 480;
                }
            }

            $bookings = Booking::where('barber_id', $barber->id)
                ->whereDate('booking_date', '>=', $startDate)
                ->whereDate('booking_date', '<=', $endDate)
                ->whereNotIn('status', [BookingStatus::CANCELLED, BookingStatus::NO_SHOW])
                ->get();

            foreach ($bookings as $b) {
                $sTime = strtotime($b->start_time);
                $eTime = strtotime($b->end_time);
                $totalBookedMinutes += max(0, ($eTime - $sTime) / 60);
            }

            $rate = $totalShiftMinutes > 0 ? round(($totalBookedMinutes / $totalShiftMinutes) * 100, 1) : 0;
            $rate = min(100.0, $rate);

            $utilization[] = [
                'barber_id' => $barber->id,
                'name' => $barber->name,
                'booked_minutes' => (int) $totalBookedMinutes,
                'shift_minutes' => (int) $totalShiftMinutes,
                'utilization_rate' => (float) $rate,
                'bookings_count' => $bookings->count(),
            ];
        }

        return $utilization;
    }

    /**
     * Get unified list of recent operations (sales, bookings, memberships) within a date range.
     */
    public function getRecentOperationsFeed(string $startDate, string $endDate, int $limit = 50): array
    {
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        $bookings = Booking::with(['customer', 'barber'])
            ->whereDate('booking_date', '>=', $startDate)
            ->whereDate('booking_date', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($b) {
                return [
                    'timestamp' => $b->created_at,
                    'type' => 'booking_created',
                    'description' => "Booking #{$b->booking_no} created for customer {$b->customer->name} with Barber {$b->barber->name}",
                    'details' => "Scheduled for " . Carbon::parse($b->booking_date)->format('d M Y') . " at " . substr($b->start_time, 0, 5),
                    'icon' => 'calendar',
                ];
            });

        $sales = Sale::with(['customer', 'cashier'])
            ->where('payment_status', PaymentStatus::PAID)
            ->whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->orderBy('paid_at', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($s) {
                $clientName = $s->customer ? $s->customer->name : 'Walk-in Client';
                $time = $s->paid_at ? Carbon::parse($s->paid_at) : $s->created_at;
                return [
                    'timestamp' => $time,
                    'type' => 'sale_completed',
                    'description' => "Invoice #{$s->invoice_no} completed by {$s->cashier->name}",
                    'details' => "Total Rp " . number_format($s->grand_total, 0, ',', '.') . " paid by {$clientName}",
                    'icon' => 'currency-dollar',
                ];
            });

        $memberships = CustomerMembership::with(['customer', 'membershipPackage'])
            ->whereBetween('created_at', [$startDateTime, $endDateTime])
            ->orderBy('created_at', 'desc')
            ->take($limit)
            ->get()
            ->map(function ($cm) {
                return [
                    'timestamp' => $cm->created_at,
                    'type' => 'membership_purchased',
                    'description' => "Customer {$cm->customer->name} subscribed to {$cm->membershipPackage->name}",
                    'details' => "Valid until " . Carbon::parse($cm->expired_date)->format('d M Y') . " ({$cm->remaining_visit} visits left)",
                    'icon' => 'credit-card',
                ];
            });

        return collect()
            ->concat($bookings)
            ->concat($sales)
            ->concat($memberships)
            ->sortByDesc(function ($item) {
                return $item['timestamp']->timestamp;
            })
            ->take($limit)
            ->values()
            ->toArray();
    }

    public function getBarberCommissions(string $startDate, string $endDate): array
    {
        $startDateTime = Carbon::parse($startDate)->startOfDay();
        $endDateTime = Carbon::parse($endDate)->endOfDay();

        $barbers = Employee::where('is_active', true)
            ->whereHas('user', function ($q) {
                $q->where('role', \App\Enums\EmployeeRole::BARBER);
            })
            ->get();

        $report = [];
        foreach ($barbers as $barber) {
            $totalCommission = SaleItem::where('barber_id', $barber->id)
                ->whereHas('sale', function ($query) use ($startDateTime, $endDateTime) {
                    $query->where('payment_status', PaymentStatus::PAID)
                        ->whereBetween('paid_at', [$startDateTime, $endDateTime]);
                })
                ->sum('commission_earned');

            $transactions = SaleItem::with(['sale', 'service'])
                ->where('barber_id', $barber->id)
                ->whereHas('sale', function ($query) use ($startDateTime, $endDateTime) {
                    $query->where('payment_status', PaymentStatus::PAID)
                        ->whereBetween('paid_at', [$startDateTime, $endDateTime]);
                })
                ->get()
                ->map(function ($item) {
                    return [
                        'invoice_no' => $item->sale->invoice_no,
                        'paid_at' => $item->sale->paid_at,
                        'service_name' => $item->service->name ?? 'Unknown',
                        'qty' => $item->qty,
                        'price' => $item->price,
                        'discount' => $item->discount,
                        'subtotal' => $item->subtotal,
                        'commission_earned' => (float)$item->commission_earned,
                    ];
                });

            $report[] = [
                'barber_id' => $barber->id,
                'barber_name' => $barber->name,
                'employee_code' => $barber->employee_code,
                'total_commission' => (float)$totalCommission,
                'transactions' => $transactions,
            ];
        }

        return $report;
    }
}
