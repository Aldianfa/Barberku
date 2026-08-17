<?php

namespace App\Livewire\Reports;

use App\Contract\ReportContract;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class ServiceReport extends Component
{
    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public function render(ReportContract $reportService)
    {
        $stats = $reportService->getDashboardStats($this->startDate, $this->endDate);

        return view('livewire.reports.service-report', [
            'topServices' => $stats['top_services'],
        ]);
    }
}
