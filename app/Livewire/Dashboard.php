<?php

namespace App\Livewire;

use App\Contract\ReportContract;
use App\Contract\BookingContract;
use App\Models\Booking;
use App\Models\Sale;
use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public $startDate;
    public $endDate;

    public function mount()
    {
        // Default range: last 30 days
        $this->startDate = date('Y-m-d', strtotime('-30 days'));
        $this->endDate = date('Y-m-d');
    }

    public function render(ReportContract $reportService)
    {
        $today = date('Y-m-d');
        $user = Auth::user();

        if ($user->isBarber()) {
            $employeeId = $user->employee_id;

            // Personal revenue today
            $barberRevenueToday = (float) Sale::whereHas('booking', function ($q) use ($employeeId) {
                $q->where('barber_id', $employeeId);
            })->whereDate('paid_at', $today)
              ->where('payment_status', PaymentStatus::PAID)
              ->sum('grand_total');

            // Personal revenue this month
            $startOfMonth = \Carbon\Carbon::today()->startOfMonth()->toDateTimeString();
            $endOfMonth = \Carbon\Carbon::today()->endOfMonth()->toDateTimeString();
            $barberRevenueMonth = (float) Sale::whereHas('booking', function ($q) use ($employeeId) {
                $q->where('barber_id', $employeeId);
            })->whereBetween('paid_at', [$startOfMonth, $endOfMonth])
              ->where('payment_status', PaymentStatus::PAID)
              ->sum('grand_total');

            // Incoming / active bookings for today & future
            $incomingOrders = Booking::with(['customer', 'bookingServices.service'])
                ->where('barber_id', $employeeId)
                ->where('booking_date', '>=', $today)
                ->whereIn('status', [
                    BookingStatus::BOOKED,
                    BookingStatus::CONFIRMED,
                    BookingStatus::WAITING,
                    BookingStatus::IN_SERVICE,
                ])
                ->orderBy('booking_date')
                ->orderBy('start_time')
                ->get();

            // Order History (Completed bookings)
            $orderHistory = Booking::with(['customer', 'bookingServices.service', 'sales'])
                ->where('barber_id', $employeeId)
                ->whereIn('status', [
                    BookingStatus::COMPLETED,
                    BookingStatus::CANCELLED,
                    BookingStatus::NO_SHOW,
                ])
                ->orderByDesc('booking_date')
                ->orderByDesc('start_time')
                ->take(15)
                ->get();

            return view('livewire.dashboard', [
                'isBarber' => true,
                'barberRevenueToday' => $barberRevenueToday,
                'barberRevenueMonth' => $barberRevenueMonth,
                'incomingOrders' => $incomingOrders,
                'orderHistory' => $orderHistory,
            ])
            ->layout('components.layouts.app')
            ->title('BarberKu - Dashboard');
        }

        // Fetch filtered metrics
        $stats = $reportService->getDashboardStats($this->startDate, $this->endDate);
        
        // Fetch chart revenue trends in the range
        $revenueTrend = $reportService->getRevenueTrend($this->startDate, $this->endDate);

        // Fetch barber utilization in the range
        $barberUtilization = $reportService->getBarberUtilization($this->startDate, $this->endDate);

        // Fetch activity logs in the range
        $activityFeed = $reportService->getRecentOperationsFeed($this->startDate, $this->endDate, 10);

        // Keep today's bookings operational schedule grid focused on "today" (operational view)
        $todayBookings = Booking::with(['customer', 'barber', 'bookingServices.service'])
            ->where('booking_date', $today)
            ->orderBy('start_time')
            ->get();

        return view('livewire.dashboard', [
            'isBarber' => false,
            'revenueToday' => $stats['revenue_today'],
            'revenueMonth' => $stats['revenue_month'],
            'totalTransactions' => $stats['total_transactions'],
            'totalCustomers' => $stats['total_customers'],
            'newCustomers' => $stats['new_customers'],
            'returningCustomers' => $stats['returning_customers'],
            'totalBookings' => $stats['total_bookings'],
            'membershipActive' => $stats['membership_active'],
            'packageRemaining' => $stats['package_remaining'],
            'pendingPayment' => $stats['pending_payment'],
            'walkinCount' => $stats['walkin_count'],
            'bookingSalesCount' => $stats['booking_sales_count'],
            'paymentMethods' => $stats['payment_methods'],
            'topServices' => $stats['top_services'],
            'topBarbers' => $stats['top_barbers'],
            'activeBarbersCount' => $stats['active_barbers_count'],
            'todayBookings' => $todayBookings,
            'revenueTrend' => $revenueTrend,
            'barberUtilization' => $barberUtilization,
            'activityFeed' => $activityFeed,
        ])
        ->layout('components.layouts.app')
        ->title('BarberKu - Dashboard');
    }

    public function updateBookingStatus(int $bookingId, string $newStatus, BookingContract $bookingService)
    {
        try {
            $statusEnum = BookingStatus::from($newStatus);
            $bookingService->updateStatus($bookingId, $statusEnum);
            session()->flash('message', 'Booking status updated successfully.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to update status: ' . $e->getMessage());
        }
    }

    public function exportCSV(ReportContract $reportService)
    {
        $startDate = $this->startDate;
        $endDate = $this->endDate;

        $stats = $reportService->getDashboardStats($startDate, $endDate);
        $revenueTrend = $reportService->getRevenueTrend($startDate, $endDate);
        $barberUtilization = $reportService->getBarberUtilization($startDate, $endDate);

        $fileName = "BarberKu-Report-{$startDate}-to-{$endDate}.csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($startDate, $endDate, $stats, $revenueTrend, $barberUtilization) {
            $file = fopen('php://output', 'w');

            // 1. Report Header
            fputcsv($file, ['BARBERKU BUSINESS REPORT']);
            fputcsv($file, ["Report Range: {$startDate} to {$endDate}"]);
            fputcsv($file, []);

            // 2. Section: Summary Statistics
            fputcsv($file, ['SUMMARY STATISTICS']);
            fputcsv($file, ['Metric', 'Value']);
            fputcsv($file, ['Revenue Today (IDR)', number_format($stats['revenue_today'], 2, '.', '')]);
            fputcsv($file, ['Revenue This Month (IDR)', number_format($stats['revenue_month'], 2, '.', '')]);
            fputcsv($file, ['Total Transactions', $stats['total_transactions']]);
            fputcsv($file, ['Total Bookings Count', $stats['total_bookings']]);
            fputcsv($file, ['Total Customers', $stats['total_customers']]);
            fputcsv($file, ['New Customers (in range)', $stats['new_customers']]);
            fputcsv($file, ['Returning Customers (in range)', $stats['returning_customers']]);
            fputcsv($file, ['Active Memberships Count', $stats['membership_active']]);
            fputcsv($file, ['Visits Remaining in Packages', $stats['package_remaining']]);
            fputcsv($file, ['Pending Payments (IDR)', number_format($stats['pending_payment'], 2, '.', '')]);
            fputcsv($file, ['Walk-in Transactions count', $stats['walkin_count']]);
            fputcsv($file, ['Booking Transactions count', $stats['booking_sales_count']]);
            fputcsv($file, []);

            // 3. Section: Payment Methods Breakdown
            fputcsv($file, ['PAYMENT METHODS DISTRIBUTION']);
            fputcsv($file, ['Payment Method', 'Amount (IDR)']);
            fputcsv($file, ['Cash', number_format($stats['payment_methods']['cash'], 2, '.', '')]);
            fputcsv($file, ['QRIS', number_format($stats['payment_methods']['qris'], 2, '.', '')]);
            fputcsv($file, ['Card (Debit/Credit)', number_format($stats['payment_methods']['card'], 2, '.', '')]);
            fputcsv($file, ['E-Wallet', number_format($stats['payment_methods']['ewallet'], 2, '.', '')]);
            fputcsv($file, []);

            // 4. Section: Daily Revenue Trend
            fputcsv($file, ['DAILY REVENUE TREND']);
            fputcsv($file, ['Date', 'Revenue (IDR)']);
            foreach ($revenueTrend as $day) {
                fputcsv($file, [$day['date'], number_format($day['total'], 2, '.', '')]);
            }
            fputcsv($file, []);

            // 5. Section: Barber Utilization
            fputcsv($file, ['BARBER UTILIZATION']);
            fputcsv($file, ['Barber Name', 'Appointments', 'Active Booked (Mins)', 'Shift Duration (Mins)', 'Utilization Rate (%)']);
            foreach ($barberUtilization as $barber) {
                fputcsv($file, [
                    $barber['name'],
                    $barber['bookings_count'],
                    $barber['booked_minutes'],
                    $barber['shift_minutes'],
                    $barber['utilization_rate']
                ]);
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fileName, $headers);
    }
}
