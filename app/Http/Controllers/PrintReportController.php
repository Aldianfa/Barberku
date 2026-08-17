<?php

namespace App\Http\Controllers;

use App\Contract\ReportContract;
use Illuminate\Http\Request;

class PrintReportController extends Controller
{
    protected ReportContract $reportService;

    public function __construct(ReportContract $reportService)
    {
        $this->reportService = $reportService;
    }

    public function print(Request $request)
    {
        $startDate = $request->query('start_date', date('Y-m-d', strtotime('-30 days')));
        $endDate = $request->query('end_date', date('Y-m-d'));
        $type = $request->query('type', 'all'); // all, financial, staff, service, customer

        $stats = $this->reportService->getDashboardStats($startDate, $endDate);
        $revenueTrend = $this->reportService->getRevenueTrend($startDate, $endDate);
        $barberUtilization = $this->reportService->getBarberUtilization($startDate, $endDate);
        $setting = \App\Models\Setting::first();

        // 1. Sales query
        $sales = [];
        if ($type === 'sales') {
            $sales = \App\Models\Sale::with(['customer', 'cashier', 'payments'])
                ->whereBetween('paid_at', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()])
                ->where('payment_status', \App\Enums\PaymentStatus::PAID)
                ->orderBy('paid_at', 'desc')
                ->get();
        }

        // 2. Closing query
        $closings = [];
        if ($type === 'closing') {
            $allSales = \App\Models\Sale::with('payments')
                ->whereBetween('paid_at', [\Carbon\Carbon::parse($startDate)->startOfDay(), \Carbon\Carbon::parse($endDate)->endOfDay()])
                ->where('payment_status', \App\Enums\PaymentStatus::PAID)
                ->get();
            $grouped = $allSales->groupBy(fn($s) => $s->paid_at->format('Y-m-d'));
            $current = \Carbon\Carbon::parse($startDate);
            $end = \Carbon\Carbon::parse($endDate);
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
                $closings[] = [
                    'date' => $dateStr,
                    'cash' => $cash,
                    'qris' => $qris,
                    'card' => $card,
                    'ewallet' => $ewallet,
                    'total' => $dayTotal,
                    'transactions_count' => $daySales->count(),
                ];
                $current->addDay();
            }
            $closings = array_reverse($closings);
        }

        // 3. Commission query
        $commissions = [];
        if ($type === 'commission') {
            $commissions = $this->reportService->getBarberCommissions($startDate, $endDate);
        }

        return view('reports.print', [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'type' => $type,
            'stats' => $stats,
            'revenueTrend' => $revenueTrend,
            'barberUtilization' => $barberUtilization,
            'setting' => $setting,
            'sales' => $sales,
            'closings' => $closings,
            'commissions' => $commissions,
        ]);
    }
}
