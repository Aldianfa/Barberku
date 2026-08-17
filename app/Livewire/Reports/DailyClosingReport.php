<?php

namespace App\Livewire\Reports;

use App\Models\Sale;
use App\Enums\PaymentStatus;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\Attributes\Reactive;

class DailyClosingReport extends Component
{
    #[Reactive]
    public $startDate;

    #[Reactive]
    public $endDate;

    public function render()
    {
        $startDateTime = Carbon::parse($this->startDate)->startOfDay();
        $endDateTime = Carbon::parse($this->endDate)->endOfDay();

        // 1. Fetch paid sales with payments in date range
        $sales = Sale::with('payments')
            ->whereBetween('paid_at', [$startDateTime, $endDateTime])
            ->where('payment_status', PaymentStatus::PAID)
            ->get();

        // 2. Group by date in PHP to avoid SQLite raw date conversion conflicts
        $grouped = $sales->groupBy(function ($sale) {
            return $sale->paid_at->format('Y-m-d');
        });

        $closings = [];
        $current = Carbon::parse($this->startDate);
        $end = Carbon::parse($this->endDate);

        $totalCash = 0;
        $totalQris = 0;
        $totalCard = 0;
        $totalEwallet = 0;
        $totalCollected = 0;
        $totalTxCount = 0;

        while ($current->lte($end)) {
            $dateStr = $current->toDateString();
            $daySales = $grouped->get($dateStr, collect());

            $cash = 0;
            $qris = 0;
            $card = 0;
            $ewallet = 0;
            $dayTotal = 0;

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

            $closings[] = [
                'date' => $dateStr,
                'cash' => $cash,
                'qris' => $qris,
                'card' => $card,
                'ewallet' => $ewallet,
                'total' => $dayTotal,
                'transactions_count' => $daySales->count(),
            ];

            $totalCash += $cash;
            $totalQris += $qris;
            $totalCard += $card;
            $totalEwallet += $ewallet;
            $totalCollected += $dayTotal;
            $totalTxCount += $daySales->count();

            $current->addDay();
        }

        // Reverse to show newest dates first in preview list
        $closings = array_reverse($closings);

        return view('livewire.reports.daily-closing-report', [
            'closings' => $closings,
            'totalCash' => $totalCash,
            'totalQris' => $totalQris,
            'totalCard' => $totalCard,
            'totalEwallet' => $totalEwallet,
            'totalCollected' => $totalCollected,
            'totalTxCount' => $totalTxCount,
        ]);
    }
}
