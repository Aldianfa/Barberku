<?php

namespace App\Livewire\Reports;

use App\Contract\ReportContract;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class CustomerReport extends Component
{
    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public function render(ReportContract $reportService)
    {
        $stats = $reportService->getDashboardStats($this->startDate, $this->endDate);

        return view('livewire.reports.customer-report', [
            'totalCustomers' => $stats['total_customers'],
            'newCustomers' => $stats['new_customers'],
            'returningCustomers' => $stats['returning_customers'],
            'membershipActive' => $stats['membership_active'],
            'packageRemaining' => $stats['package_remaining'],
            'walkinCount' => $stats['walkin_count'],
            'bookingSalesCount' => $stats['booking_sales_count'],
        ]);
    }
}
