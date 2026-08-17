<div class="space-y-6">
    <!-- Quick Sales Stats Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Gross Sales</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">Rp {{ number_format($totalGross, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Before deductions</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Discounts Sum</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-rose-500 font-semibold mt-1">Member & POS coupons</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Tax Sum</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">Rp {{ number_format($totalTax, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Collected VAT tax</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Net Sales</span>
            <h3 class="text-lg font-extrabold text-neutral-950 mt-1">Rp {{ number_format($totalNet, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-emerald-650 font-bold mt-1">Total checkout value</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Invoices Count</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">{{ $totalTransactions }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Paid POS tickets</span>
        </div>
    </div>

    <!-- Sales Registry Table Card -->
    <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
        <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-4">
            💸 Individual Sales Register Transactions
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs table-auto border-collapse">
                <thead>
                    <tr class="border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-400 text-[10px]">
                        <th class="pb-3">Date & Time</th>
                        <th class="pb-3">Invoice No</th>
                        <th class="pb-3">Customer</th>
                        <th class="pb-3">Cashier</th>
                        <th class="pb-3 text-center">Payment Methods</th>
                        <th class="pb-3 text-right">Grand Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 font-medium text-neutral-600">
                    @forelse($sales as $sale)
                        <tr class="hover:bg-neutral-50/40 transition-colors">
                            <td class="py-3">{{ $sale->paid_at ? $sale->paid_at->format('d M Y H:i') : '-' }}</td>
                            <td class="py-3 font-bold text-neutral-900">{{ $sale->invoice_no }}</td>
                            <td class="py-3 font-semibold text-neutral-850">
                                {{ $sale->customer ? $sale->customer->name : 'Walk-in Customer' }}
                            </td>
                            <td class="py-3 text-neutral-500">{{ $sale->cashier ? $sale->cashier->name : 'System' }}</td>
                            <td class="py-3 text-center font-bold text-neutral-800">
                                @php
                                    $methods = $sale->payments->map(fn($p) => strtoupper($p->payment_method->value))->unique()->implode(', ');
                                @endphp
                                <span class="bg-neutral-100 border border-neutral-200 rounded px-2 py-0.5 text-[9px] uppercase">
                                    {{ $methods ?: 'CASH' }}
                                </span>
                            </td>
                            <td class="py-3 text-right font-extrabold text-neutral-950">
                                Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-neutral-450 font-medium">
                                No sales transactions found in this date range.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Links -->
        <div class="mt-6 border-t border-neutral-100 pt-4">
            {{ $sales->links() }}
        </div>
    </div>
</div>
