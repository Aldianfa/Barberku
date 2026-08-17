<?php

namespace App\Livewire\Reports;

use App\Contract\ReportContract;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class StaffReport extends Component
{
    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public function render(ReportContract $reportService)
    {
        $stats = $reportService->getDashboardStats($this->startDate, $this->endDate);
        $barberUtilization = $reportService->getBarberUtilization($this->startDate, $this->endDate);

        return view('livewire.reports.staff-report', [
            'totalBookings' => $stats['total_bookings'],
            'topBarbers' => $stats['top_barbers'],
            'activeBarbersCount' => $stats['active_barbers_count'],
            'barberUtilization' => $barberUtilization,
        ]);
    }
}
