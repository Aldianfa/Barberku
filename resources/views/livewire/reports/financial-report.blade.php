<div class="space-y-6">
    <!-- Financial Stats Counters -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[105px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Revenue Today</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-red-500 font-semibold mt-1">Live checkout payments</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[105px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Revenue This Month</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($revenueMonth, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-rose-500 font-semibold mt-1">Monthly running total</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[105px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Total Transactions</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">{{ $totalTransactions }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Completed POS invoices</span>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[105px]">
            <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider">Pending Payments</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($pendingPayment, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-amber-500 font-bold mt-1">Invoices awaiting payment</span>
        </div>
    </div>

    <!-- Revenue Trend Chart & Ledger Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Daily Trend (Span 2) -->
        <div class="lg:col-span-2 bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
            <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-6 flex items-center justify-between">
                📈 Daily Revenue Trend Chart
            </h3>
            @php
                $maxRevenue = collect($revenueTrend)->max('total') ?: 100000;
            @endphp
            <div class="h-60 flex items-end justify-between gap-1 sm:gap-1.5 pt-4 px-2 relative">
                <div class="absolute inset-0 flex flex-col justify-between pointer-events-none pb-8 pt-4">
                    <div class="w-full border-t border-dashed border-neutral-100"></div>
                    <div class="w-full border-t border-dashed border-neutral-100"></div>
                    <div class="w-full border-t border-dashed border-neutral-100"></div>
                </div>
                @foreach($revenueTrend as $day)
                    @php
                        $heightPercent = min(100, max(8, ($day['total'] / $maxRevenue) * 100));
                    @endphp
                    <div class="flex-1 flex flex-col items-center h-full justify-end group relative z-10">
                        <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-neutral-900 text-white text-[10px] font-bold py-1.5 px-2.5 rounded-lg shadow-md pointer-events-none z-20 whitespace-nowrap">
                            Rp {{ number_format($day['total'], 0, ',', '.') }}
                        </div>
                        <div class="w-full bg-gradient-to-t from-red-600 via-rose-500 to-rose-400 rounded-t-lg group-hover:from-red-700 group-hover:via-rose-600 group-hover:to-rose-500 transition-all duration-300 shadow-sm"
                             style="height: {{ $heightPercent }}%;">
                        </div>
                        <span class="text-[10px] font-semibold text-neutral-450 mt-3 text-center">
                            {{ $day['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Payment Methods (Span 1) -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5 flex items-center gap-2">
                    💳 Payment Methods Breakdown
                </h3>
                @php
                    $totalPayments = array_sum($paymentMethods) ?: 1;
                    $cashPercent = round(($paymentMethods['cash'] / $totalPayments) * 100);
                    $qrisPercent = round(($paymentMethods['qris'] / $totalPayments) * 100);
                    $cardPercent = round(($paymentMethods['card'] / $totalPayments) * 100);
                    $ewalletPercent = round(($paymentMethods['ewallet'] / $totalPayments) * 100);
                @endphp
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500">💵 Cash</span>
                            <span class="text-neutral-900 font-bold">Rp {{ number_format($paymentMethods['cash'], 0, ',', '.') }} <span class="text-[10px] text-neutral-450 font-normal">({{ $cashPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $cashPercent }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500">📱 QRIS</span>
                            <span class="text-neutral-900 font-bold">Rp {{ number_format($paymentMethods['qris'], 0, ',', '.') }} <span class="text-[10px] text-neutral-450 font-normal">({{ $qrisPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-blue-500 h-full rounded-full" style="width: {{ $qrisPercent }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500">💳 Card Payment</span>
                            <span class="text-neutral-900 font-bold">Rp {{ number_format($paymentMethods['card'], 0, ',', '.') }} <span class="text-[10px] text-neutral-450 font-normal">({{ $cardPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-indigo-500 h-full rounded-full" style="width: {{ $cardPercent }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500">👛 E-Wallet</span>
                            <span class="text-neutral-900 font-bold">Rp {{ number_format($paymentMethods['ewallet'], 0, ',', '.') }} <span class="text-[10px] text-neutral-450 font-normal">({{ $ewalletPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-rose-500 h-full rounded-full" style="width: {{ $ewalletPercent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
