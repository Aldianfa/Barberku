<?php

namespace App\Livewire\Reports;

use App\Contract\ReportContract;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class CommissionReport extends Component
{
    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public ?int $selectedBarberId = null;

    public function render(ReportContract $reportService)
    {
        $commissions = $reportService->getBarberCommissions($this->startDate, $this->endDate);

        $selectedBarber = null;
        if ($this->selectedBarberId) {
            $selectedBarber = collect($commissions)->firstWhere('barber_id', $this->selectedBarberId);
        }

        return view('livewire.reports.commission-report', [
            'commissions' => $commissions,
            'selectedBarber' => $selectedBarber,
        ]);
    }
}
