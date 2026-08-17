<?php

namespace App\Livewire\Reports;

use App\Contract\ReportContract;
use Livewire\Component;

class Index extends Component
{
    public $activeTab = 'menu'; // menu, financial, staff, service, customer
    public $startDate;
    public $endDate;

    public function mount()
    {
        // Default range: last 30 days
        $this->startDate = date('Y-m-d', strtotime('-30 days'));
        $this->endDate = date('Y-m-d');
    }

    public function setTab($tab)
    {
        if (in_array($tab, ['menu', 'financial', 'staff', 'service', 'customer', 'sales', 'closing', 'commission'])) {
            $this->activeTab = $tab;
        }
    }

    public function render(ReportContract $reportService)
    {
        // Fetch base overview stats for cards previews
        $stats = $reportService->getDashboardStats($this->startDate, $this->endDate);

        return view('livewire.reports.index', [
            'stats' => $stats,
        ])
        ->layout('components.layouts.app')
        ->title('BarberKu - Reports Center');
    }

    public function exportCSV(ReportContract $reportService)
    {
        $startDate = $this->startDate;
        $endDate = $this->endDate;
        $tab = $this->activeTab;

        if ($tab === 'menu') {
            return; // Can only export active specific reports
        }

        $stats = $reportService->getDashboardStats($startDate, $endDate);
        $fileName = "BarberKu-Report-" . ucfirst($tab) . "-{$startDate}-to-{$endDate}.csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($startDate, $endDate, $tab, $stats, $reportService) {
            $file = fopen('php://output', 'w');

            fputcsv($file, ['BARBERKU REPORTS CENTER - ' . strtoupper($tab) . ' ANALYSIS']);
            fputcsv($file, ["Report Range: {$startDate} to {$endDate}"]);
            fputcsv($file, []);

            if ($tab === 'financial') {
                fputcsv($file, ['FINANCIAL METRICS SUMMARY']);
                fputcsv($file, ['Metric', 'Value']);
                fputcsv($file, ['Revenue Today (IDR)', number_format($stats['revenue_today'], 2, '.', '')]);
                fputcsv($file, ['Revenue This Month (IDR)', number_format($stats['revenue_month'], 2, '.', '')]);
                fputcsv($file, ['Total Transactions', $stats['total_transactions']]);
                fputcsv($file, ['Pending Payments (IDR)', number_format($stats['pending_payment'], 2, '.', '')]);
                fputcsv($file, []);

                fputcsv($file, ['PAYMENT METHOD BREAKDOWN']);
                fputcsv($file, ['Payment Method', 'Amount Collected (IDR)']);
                fputcsv($file, ['Cash', number_format($stats['payment_methods']['cash'], 2, '.', '')]);
                fputcsv($file, ['QRIS', number_format($stats['payment_methods']['qris'], 2, '.', '')]);
                fputcsv($file, ['Card (Debit/Credit)', number_format($stats['payment_methods']['card'], 2, '.', '')]);
                fputcsv($file, ['E-Wallet', number_format($stats['payment_methods']['ewallet'], 2, '.', '')]);
                fputcsv($file, []);

                fputcsv($file, ['DAILY REVENUE LEDGER']);
                fputcsv($file, ['Date', 'Revenue (IDR)']);
                $revenueTrend = $reportService->getRevenueTrend($startDate, $endDate);
                foreach ($revenueTrend as $day) {
                    fputcsv($file, [$day['date'], number_format($day['total'], 2, '.', '')]);
                }
            } elseif ($tab === 'staff') {
                fputcsv($file, ['STAFF PERFORMANCE SUMMARY']);
                fputcsv($file, ['Metric', 'Value']);
                fputcsv($file, ['Total Bookings scheduled', $stats['total_bookings']]);
                fputcsv($file, ['Active rostered barbers', $stats['active_barbers_count']]);
                fputcsv($file, []);

                fputcsv($file, ['TOP PERFORMING BARBERS']);
                fputcsv($file, ['Barber Name', 'Completed Bookings']);
                foreach ($stats['top_barbers'] as $barber) {
                    fputcsv($file, [$barber['name'], $barber['bookings_count']]);
                }
                fputcsv($file, []);

                fputcsv($file, ['BARBER SHIFT UTILIZATION RATES']);
                fputcsv($file, ['Barber Name', 'Completed Appointments', 'Booked Time (Mins)', 'Shift Duration (Mins)', 'Utilization (%)']);
                $barberUtilization = $reportService->getBarberUtilization($startDate, $endDate);
                foreach ($barberUtilization as $barber) {
                    fputcsv($file, [
                        $barber['name'],
                        $barber['bookings_count'],
                        $barber['booked_minutes'],
                        $barber['shift_minutes'],
                        $barber['utilization_rate']
                    ]);
                }
            } elseif ($tab === 'service') {
                fputcsv($file, ['TOP SERVICE PERFORMANCE']);
                fputcsv($file, ['Service Name', 'Quantity Sold', 'Total Revenue Generated (IDR)']);
                foreach ($stats['top_services'] as $service) {
                    fputcsv($file, [
                        $service['name'],
                        $service['qty'],
                        number_format($service['revenue'], 2, '.', '')
                    ]);
                }
            } elseif ($tab === 'customer') {
                fputcsv($file, ['CUSTOMER COHORTS & MEMBERSHIPS']);
                fputcsv($file, ['Metric', 'Value']);
                fputcsv($file, ['Total Registered Customers', $stats['total_customers']]);
                fputcsv($file, ['New Registrations (in range)', $stats['new_customers']]);
                fputcsv($file, ['Returning Customers (in range)', $stats['returning_customers']]);
                fputcsv($file, ['Active Packages Subscribed', $stats['membership_active']]);
                fputcsv($file, ['Package Visits Remaining', $stats['package_remaining']]);
            } elseif ($tab === 'sales') {
                fputcsv($file, ['SALES TRANSACTIONS REGISTRY']);
                fputcsv($file, ['Invoice No', 'Paid At', 'Customer', 'Cashier', 'Subtotal', 'Discount', 'Tax', 'Grand Total']);
                $sales = \App\Models\Sale::with(['customer', 'cashier'])
                    ->whereBetween('paid_at', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()])
                    ->where('payment_status', \App\Enums\PaymentStatus::PAID)
                    ->orderBy('paid_at', 'desc')
                    ->get();
                foreach ($sales as $sale) {
                    fputcsv($file, [
                        $sale->invoice_no,
                        $sale->paid_at ? $sale->paid_at->toDateTimeString() : '-',
                        $sale->customer ? $sale->customer->name : 'Walk-in Customer',
                        $sale->cashier ? $sale->cashier->name : 'System',
                        number_format($sale->subtotal, 2, '.', ''),
                        number_format($sale->discount + $sale->membership_discount, 2, '.', ''),
                        number_format($sale->tax, 2, '.', ''),
                        number_format($sale->grand_total, 2, '.', '')
                    ]);
                }
            } elseif ($tab === 'closing') {
                fputcsv($file, ['DAILY SHIFT CLOSING RECONCILIATION']);
                fputcsv($file, ['Date', 'Expected Cash', 'Expected QRIS', 'Expected Card', 'Expected E-Wallet', 'Total Collected', 'Transactions Count']);
                $sales = \App\Models\Sale::with('payments')
                    ->whereBetween('paid_at', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()])
                    ->where('payment_status', \App\Enums\PaymentStatus::PAID)
                    ->get();
                $grouped = $sales->groupBy(fn($s) => $s->paid_at->format('Y-m-d'));
                $current = \Carbon\Carbon::parse($startDate);
                $end = \Carbon\Carbon::parse($endDate);
                $closingRows = [];
                while ($current->lte($end)) {
                    $dateStr = $current->toDateString();
                    $daySales = $grouped->get($dateStr, collect());
                    $cash = $qris = $card = $ewallet = $dayTotal = 0;
                    foreach ($daySales as $sale) {
                        $dayTotal += (float) $sale->grand_total;
                        foreach ($sale->payments as $payment) {
                            $amount = (float) $payment->amount;
                            if ($payment->payment_method->value === 'cash') $cash += $amount;
                            elseif ($payment->payment_method->value === 'change') $cash -= $amount;
                            elseif ($payment->payment_method->value === 'qris') $qris += $amount;
                            elseif ($payment->payment_method->value === 'card') $card += $amount;
                            elseif ($payment->payment_method->value === 'ewallet') $ewallet += $amount;
                        }
                    }
                    $closingRows[] = [
                        $dateStr,
                        number_format($cash, 2, '.', ''),
                        number_format($qris, 2, '.', ''),
                        number_format($card, 2, '.', ''),
                        number_format($ewallet, 2, '.', ''),
                        number_format($dayTotal, 2, '.', ''),
                        $daySales->count()
                    ];
                    $current->addDay();
                }
                // Reverse to newest first
                foreach (array_reverse($closingRows) as $row) {
                    fputcsv($file, $row);
                }
            }

            fclose($file);
        };

        return response()->streamDownload($callback, $fileName, $headers);
    }
}
