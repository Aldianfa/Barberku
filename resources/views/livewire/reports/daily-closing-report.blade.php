<div class="space-y-6">
    <!-- Reconciliation Summary Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Expected Cash</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">Rp {{ number_format($totalCash, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-emerald-650 font-bold mt-1">Cash drawer reconciles</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Expected QRIS</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">Rp {{ number_format($totalQris, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Bank settlements check</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Expected Cards</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">Rp {{ number_format($totalCard, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Debit & credit receipts</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Expected E-Wallet</span>
            <h3 class="text-lg font-extrabold text-neutral-900 mt-1">Rp {{ number_format($totalEwallet, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">E-wallet transaction logs</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-4 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[95px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Total Collected</span>
            <h3 class="text-lg font-extrabold text-neutral-950 mt-1">Rp {{ number_format($totalCollected, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-red-650 font-bold mt-1">Grand reconciliation total</span>
        </div>
    </div>

    <!-- Daily Closings Register Card -->
    <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
        <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-4 flex items-center justify-between">
            <span>🔒 Daily Cash & Shift Closing Ledger (Z-Report)</span>
            <span class="text-xs text-neutral-400 font-semibold">Total tickets reconciled: {{ $totalTxCount }}</span>
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs table-auto border-collapse">
                <thead>
                    <tr class="border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-400 text-[10px]">
                        <th class="pb-3">Date</th>
                        <th class="pb-3 text-right">Expected Cash (Drawer)</th>
                        <th class="pb-3 text-right">Expected QRIS</th>
                        <th class="pb-3 text-right">Expected Card</th>
                        <th class="pb-3 text-right">Expected E-Wallet</th>
                        <th class="pb-3 text-center">Reconciled Sales</th>
                        <th class="pb-3 text-right">Total Net Collected</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 font-medium text-neutral-600">
                    @forelse($closings as $closing)
                        <tr class="hover:bg-neutral-50/40 transition-colors">
                            <td class="py-3.5 font-bold text-neutral-900">{{ \Carbon\Carbon::parse($closing['date'])->format('d M Y') }}</td>
                            <td class="py-3.5 text-right font-semibold text-neutral-800">Rp {{ number_format($closing['cash'], 0, ',', '.') }}</td>
                            <td class="py-3.5 text-right text-neutral-500">Rp {{ number_format($closing['qris'], 0, ',', '.') }}</td>
                            <td class="py-3.5 text-right text-neutral-500">Rp {{ number_format($closing['card'], 0, ',', '.') }}</td>
                            <td class="py-3.5 text-right text-neutral-500">Rp {{ number_format($closing['ewallet'], 0, ',', '.') }}</td>
                            <td class="py-3.5 text-center font-bold text-neutral-800">{{ $closing['transactions_count'] }} invoices</td>
                            <td class="py-3.5 text-right font-extrabold text-neutral-950">
                                Rp {{ number_format($closing['total'], 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-neutral-450 font-medium">
                                No sales logs found in this date range to compile closing reports.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
