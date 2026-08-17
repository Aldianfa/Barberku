<?php

namespace App\Livewire\Reports;

use App\Models\Sale;
use App\Enums\PaymentStatus;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use Livewire\WithPagination;

class SalesReport extends Component
{
    use WithPagination;

    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public function updatedStartDate()
    {
        $this->resetPage();
    }

    public function updatedEndDate()
    {
        $this->resetPage();
    }

    public function render()
    {
        $startDateTime = Carbon::parse($this->startDate)->startOfDay();
        $endDateTime = Carbon::parse($this->endDate)->endOfDay();

        // 1. Calculations
        $salesQuery = Sale::whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PAID);

        $totalDiscount = (float) ($salesQuery->sum('discount') + $salesQuery->sum('membership_discount'));
        $totalTax = (float) $salesQuery->sum('tax');
        $totalNet = (float) $salesQuery->sum('subtotal') - $totalDiscount;
        $totalGross = (float) $salesQuery->sum('grand_total');
        $totalTransactions = $salesQuery->count();

        // 2. Paginated Data
        $sales = Sale::with(['customer', 'cashier', 'payments'])
            ->whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PAID)
            ->orderBy('paid_at', 'desc')
            ->paginate(15);

        return view('livewire.reports.sales-report', [
            'sales' => $sales,
            'totalGross' => $totalGross,
            'totalDiscount' => $totalDiscount,
            'totalTax' => $totalTax,
            'totalNet' => $totalNet,
            'totalTransactions' => $totalTransactions,
        ]);
    }
}
