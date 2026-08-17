<?php

namespace App\Livewire\Reports;

use App\Contract\ReportContract;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class FinancialReport extends Component
{
    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public function render(ReportContract $reportService)
    {
        $stats = $reportService->getDashboardStats($this->startDate, $this->endDate);
        $revenueTrend = $reportService->getRevenueTrend($this->startDate, $this->endDate);

        return view('livewire.reports.financial-report', [
            'revenueToday' => $stats['revenue_today'],
            'revenueMonth' => $stats['revenue_month'],
            'totalTransactions' => $stats['total_transactions'],
            'pendingPayment' => $stats['pending_payment'],
            'paymentMethods' => $stats['payment_methods'],
            'revenueTrend' => $revenueTrend,
        ]);
    }
}
