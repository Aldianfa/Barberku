<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarberKu Business Analytics Report</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fff;
            color: #1a1a1a;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background-color: #fff;
                color: #000;
                margin: 0;
                padding: 0;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            .page-break {
                page-break-before: always;
            }
            .print-footer-spacer {
                height: 50px;
            }
            .print-footer {
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                font-size: 8px;
                color: #737373;
                text-align: center;
                border-top: 1px solid #e5e5e5;
                padding-top: 6px;
            }
            thead {
                display: table-header-group;
            }
            tfoot {
                display: table-footer-group;
            }
            table.print-container {
                width: 100%;
            }
        }

        @page {
            size: A4 portrait;
            margin: 15mm 15mm 20mm 15mm;
        }
    </style>
</head>
<body class="p-4 sm:p-8 max-w-4xl mx-auto pb-16">

    <!-- Top Action Banner (Hidden in Print) -->
    <div class="no-print mb-8 p-4 bg-neutral-100 rounded-xl border border-neutral-200 flex items-center justify-between shadow-sm">
        <div class="flex items-center gap-2">
            <svg class="w-5 h-5 text-neutral-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
            <span class="text-xs text-neutral-600 font-semibold">
                Print preview generated. Ready to print or export as PDF.
            </span>
        </div>
        <div class="flex items-center gap-3">
            <button onclick="window.print()" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2 px-4 rounded-xl shadow transition-all cursor-pointer">
                Print / Save to PDF
            </button>
            <button onclick="window.close()" class="bg-neutral-800 hover:bg-neutral-700 text-white font-bold text-xs py-2 px-4 rounded-xl shadow transition-all cursor-pointer">
                Close
            </button>
        </div>
    </div>

    <!-- Wrapping Table to enforce repeating header across printed pages -->
    <table class="w-full border-0 print-container">
        <thead>
            <tr>
                <td class="border-0 pb-6">
                    <!-- Letterhead Section -->
                    <div class="flex flex-col sm:flex-row justify-between items-start gap-4">
                        <!-- Letterhead Left: Brand & Address Details -->
                        <div>
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-10 h-10 rounded-xl bg-red-600 flex items-center justify-center text-white font-black text-2xl shadow-sm">
                                    B
                                </div>
                                <div>
                                    <h1 class="text-2xl font-black tracking-tight text-neutral-900 leading-none">
                                        {{ $setting->business_name ?? 'BarberKu Main Branch' }}
                                    </h1>
                                    <p class="text-[9px] font-extrabold text-neutral-400 uppercase tracking-widest mt-1">Professional Grooming Services</p>
                                </div>
                            </div>
                            <div class="text-xs text-neutral-500 font-medium space-y-0.5 mt-2">
                                <div>📍 {{ $setting->address ?? 'Jl. Jenderal Sudirman No. 28, Jakarta, Indonesia' }}</div>
                                <div>📞 Phone: {{ $setting->phone ?? '+62 21-555-0199' }} | ✉️ Support: info@barberku.com</div>
                            </div>
                        </div>
                        
                        <!-- Letterhead Right: Document Title & Metadata -->
                        <div class="text-left sm:text-right text-xs font-semibold text-neutral-500 flex flex-col justify-between sm:h-24">
                            <div class="bg-neutral-100 border border-neutral-300 text-neutral-850 px-3.5 py-1.5 rounded-lg text-center font-bold tracking-wider uppercase text-[10px] sm:w-64">
                                @if($type === 'financial')
                                    Financial Summary Report
                                @elseif($type === 'staff')
                                    Staff Performance Report
                                @elseif($type === 'service')
                                    Service Audit Report
                                @elseif($type === 'customer')
                                    Customer Registry Report
                                @elseif($type === 'sales')
                                    Sales Registry Report
                                @elseif($type === 'closing')
                                    Daily Closing Z-Report
                                @else
                                    Comprehensive Analytics Report
                                @endif
                            </div>
                            <div class="mt-2 space-y-0.5">
                                <div>Document ID: <span class="text-neutral-800 font-bold">BK-RP-{{ date('Ymd') }}-{{ rand(1000,9999) }}</span></div>
                                <div>Range: <strong class="text-neutral-800">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }}</strong> to <strong class="text-neutral-800">{{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</strong></div>
                                <div>Generated: {{ date('d M Y H:i') }} by {{ Auth::user()->username }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Letterhead Decorative Divider Line -->
                    <div class="border-b-4 border-double border-neutral-800 my-4"></div>
                </td>
            </tr>
        </thead>
        
        <tbody>
            <tr>
                <td class="border-0 pt-2">
                    <!-- Executive Summary -->
                    <div class="mb-8 p-5 bg-neutral-50 border border-neutral-200 rounded-2xl">
                        <h4 class="text-xs font-bold text-neutral-450 uppercase tracking-wider mb-2">Executive Summary</h4>
                        <p class="text-xs text-neutral-600 leading-relaxed font-medium">
                            This business audit presents performance metrics, transaction flows, client cohorts, payment distributions, and barber utilization rates. Calculations are pulled dynamically from transactions ledger, rosters, active registries, and customer memberships.
                        </p>
                    </div>

                    @php
                        $totalRevenue = $stats['revenue_today'];
                        $bookingsCount = $stats['total_bookings'];
                        $daysCount = count($revenueTrend) ?: 1;
                        $avgDailyRevenue = $stats['revenue_today'] / $daysCount;
                        
                        // Find Peak Revenue Day
                        $peakDay = collect($revenueTrend)->sortByDesc('total')->first();
                        $peakDayDate = $peakDay ? \Carbon\Carbon::parse($peakDay['date'])->format('d M Y') : 'N/A';
                        $peakDayAmount = $peakDay ? $peakDay['total'] : 0;
                    @endphp

                    <!-- 1. Stats Summary Cards Grid (Rendered Conditionally based on Type) -->
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">
                        @if($type === 'all' || $type === 'financial')
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider block">Today's Revenue</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Live checking</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Revenue This Month</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($stats['revenue_month'], 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Monthly running sum</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Total Transactions</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ $stats['total_transactions'] }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Completed POS sales</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Pending Payments</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($stats['pending_payment'], 0, ',', '.') }}</span>
                                <span class="text-[9px] text-amber-500 font-bold block mt-0.5">Awaiting checkout</span>
                            </div>
                        @endif

                        @if($type === 'all' || $type === 'staff')
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Total Bookings</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ $stats['total_bookings'] }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Appointments scheduled</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Active Barbers</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ $stats['active_barbers_count'] }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Rostered staff count</span>
                            </div>
                        @endif

                        @if($type === 'all' || $type === 'customer')
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Total Customers</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ $stats['total_customers'] }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">All-time database size</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Active Members</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ $stats['membership_active'] }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Currently active packages</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Package Remaining</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ $stats['package_remaining'] }} visits</span>
                                <span class="text-[9px] text-emerald-600 font-semibold block mt-0.5">Active member package balance</span>
                            </div>
                        @endif

                        @if($type === 'sales')
                            @php
                                $totalDiscount = collect($sales)->sum('discount') + collect($sales)->sum('membership_discount');
                                $totalTax = collect($sales)->sum('tax');
                                $totalNet = collect($sales)->sum('subtotal') - $totalDiscount;
                                $totalGross = collect($sales)->sum('grand_total');
                            @endphp
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider block">Gross Sales</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($totalGross, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Before deductions</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Discounts Sum</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">- Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-rose-500 font-semibold block mt-0.5">Member & POS coupons</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Tax Sum</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($totalTax, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">VAT tax collected</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Net Sales</span>
                                <span class="text-lg font-extrabold text-neutral-950 mt-1 block">Rp {{ number_format($totalNet, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-emerald-650 font-bold block mt-0.5">Net reconciliation</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Total Invoices</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">{{ count($sales) }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Paid transactions tickets</span>
                            </div>
                        @endif

                        @if($type === 'closing')
                            @php
                                $totalCash = collect($closings)->sum('cash');
                                $totalQris = collect($closings)->sum('qris');
                                $totalCard = collect($closings)->sum('card');
                                $totalEwallet = collect($closings)->sum('ewallet');
                                $totalCollected = collect($closings)->sum('total');
                            @endphp
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider block">Expected Cash</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($totalCash, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-emerald-650 font-bold block mt-0.5">Cash drawer balance</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Expected QRIS</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($totalQris, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Digital bank settles</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Expected Cards</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($totalCard, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">Debit/credit tickets</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Expected E-Wallet</span>
                                <span class="text-lg font-extrabold text-neutral-900 mt-1 block">Rp {{ number_format($totalEwallet, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-neutral-400 font-semibold block mt-0.5">E-wallet collected</span>
                            </div>
                            <div class="border border-neutral-200 rounded-2xl p-4 bg-white shadow-sm flex flex-col justify-between min-h-[90px]">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Total Reconciled</span>
                                <span class="text-lg font-extrabold text-neutral-950 mt-1 block">Rp {{ number_format($totalCollected, 0, ',', '.') }}</span>
                                <span class="text-[9px] text-red-650 font-bold block mt-0.5">Net drawer balance</span>
                            </div>
                        @endif
                    </div>

                    <!-- 2. Customer Cohort Analytics (Only for All & Customer tabs) -->
                    @if($type === 'all' || $type === 'customer')
                        <div class="border border-neutral-200 rounded-2xl p-5 mb-8 bg-neutral-50/20 grid grid-cols-3 gap-6">
                            <div>
                                <span class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider block">Total Customer Base</span>
                                <span class="text-2xl font-extrabold text-neutral-800 mt-1 block">{{ $stats['total_customers'] }}</span>
                                <span class="text-[9px] text-neutral-450 block mt-0.5">Registered all-time</span>
                            </div>
                            <div class="border-l border-neutral-200 pl-6">
                                <span class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider block">New Customers</span>
                                <span class="text-2xl font-extrabold text-neutral-800 mt-1 block">{{ $stats['new_customers'] }}</span>
                                <span class="text-[9px] text-emerald-600 font-bold block mt-0.5">Created in range</span>
                            </div>
                            <div class="border-l border-neutral-200 pl-6">
                                <span class="text-[9px] font-bold text-neutral-450 uppercase tracking-wider block">Returning Customers</span>
                                <span class="text-2xl font-extrabold text-neutral-800 mt-1 block">{{ $stats['returning_customers'] }}</span>
                                <span class="text-[9px] text-blue-600 font-bold block mt-0.5">Loyal client visits</span>
                            </div>
                        </div>

                        <!-- Walk-in vs Booking Distribution -->
                        @php
                            $totalSalesCount = ($stats['walkin_count'] + $stats['booking_sales_count']) ?: 1;
                            $walkinPercent = round(($stats['walkin_count'] / $totalSalesCount) * 100);
                            $bookingPercent = round(($stats['booking_sales_count'] / $totalSalesCount) * 100);
                        @endphp
                        <div class="border border-neutral-200 rounded-2xl p-5 mb-8 bg-white">
                            <h4 class="text-xs font-bold text-neutral-450 uppercase tracking-wider mb-3">POS Traffic: Walk-in vs Booking Checkouts</h4>
                            <div class="w-full bg-neutral-100 rounded-full h-3 overflow-hidden flex mb-3">
                                <div class="bg-red-500 h-full" style="width: {{ $walkinPercent }}%"></div>
                                <div class="bg-blue-500 h-full" style="width: {{ $bookingPercent }}%"></div>
                            </div>
                            <div class="grid grid-cols-2 text-xs font-bold text-neutral-600">
                                <div>🔴 Walk-ins: {{ $stats['walkin_count'] }} ({{ $walkinPercent }}%)</div>
                                <div class="text-right">🔵 Bookings: {{ $stats['booking_sales_count'] }} ({{ $bookingPercent }}%)</div>
                            </div>
                        </div>
                    @endif

                    <!-- 3. Payment Methods Breakdown (Only for All & Financial tabs) -->
                    @if($type === 'all' || $type === 'financial')
                        <div class="border border-neutral-200 rounded-2xl p-5 mb-8 bg-neutral-50/20">
                            <h4 class="text-xs font-bold text-neutral-450 uppercase tracking-wider mb-4">Payment Methods Distribution</h4>
                            <table class="w-full text-left text-xs table-auto border-collapse">
                                <thead>
                                    <tr class="border-b border-neutral-350 font-bold uppercase tracking-wider text-neutral-500 text-[10px]">
                                        <th class="pb-2">Payment Method</th>
                                        <th class="pb-2 text-right">Total Amount Collected</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-neutral-200 font-semibold text-neutral-700">
                                    <tr>
                                        <td class="py-2">💵 Cash Transactions</td>
                                        <td class="py-2 text-right text-neutral-900 font-bold">Rp {{ number_format($stats['payment_methods']['cash'], 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2">📱 QRIS Digital Payments</td>
                                        <td class="py-2 text-right text-neutral-900 font-bold">Rp {{ number_format($stats['payment_methods']['qris'], 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2">💳 Card Payments (Debit / Credit)</td>
                                        <td class="py-2 text-right text-neutral-900 font-bold">Rp {{ number_format($stats['payment_methods']['card'], 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="py-2">👛 Mobile E-Wallet Payments</td>
                                        <td class="py-2 text-right text-neutral-900 font-bold">Rp {{ number_format($stats['payment_methods']['ewallet'], 0, ',', '.') }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    @endif

                    <!-- 4. Operational Rankings (Top Services & Barbers) -->
                    @if($type === 'all' || $type === 'service' || $type === 'staff')
                        <div class="page-break pt-4">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Operational Rankings
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Top Services -->
                                @if($type === 'all' || $type === 'service')
                                    <div class="border border-neutral-200 rounded-2xl p-5 bg-white shadow-sm">
                                        <h4 class="text-xs font-bold text-neutral-450 uppercase tracking-wider mb-3">Service Rankings</h4>
                                        @if(empty($stats['top_services']))
                                            <div class="py-6 text-center text-neutral-400 text-xs">No service records.</div>
                                        @else
                                            <table class="w-full text-xs text-left">
                                                <thead>
                                                    <tr class="border-b border-neutral-100 text-[10px] text-neutral-400 font-bold">
                                                        <th class="pb-2">Service</th>
                                                        <th class="pb-2 text-center">Qty</th>
                                                        <th class="pb-2 text-right">Revenue</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($stats['top_services'] as $service)
                                                        <tr class="border-b border-neutral-100 last:border-0 font-medium">
                                                            <td class="py-2 font-bold text-neutral-800">{{ $service['name'] }}</td>
                                                            <td class="py-2 text-center text-neutral-500">{{ $service['qty'] }}</td>
                                                            <td class="py-2 text-right font-bold">Rp {{ number_format($service['revenue'], 0, ',', '.') }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                @endif

                                <!-- Top Barbers -->
                                @if($type === 'all' || $type === 'staff')
                                    <div class="border border-neutral-200 rounded-2xl p-5 bg-white shadow-sm">
                                        <h4 class="text-xs font-bold text-neutral-450 uppercase tracking-wider mb-3">Barber Rankings</h4>
                                        @if(empty($stats['top_barbers']))
                                            <div class="py-6 text-center text-neutral-400 text-xs">No completed bookings.</div>
                                        @else
                                            <table class="w-full text-xs text-left">
                                                <thead>
                                                    <tr class="border-b border-neutral-100 text-[10px] text-neutral-400 font-bold">
                                                        <th class="pb-2">Barber Name</th>
                                                        <th class="pb-2 text-right">Bookings Completed</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($stats['top_barbers'] as $barber)
                                                        <tr class="border-b border-neutral-100 last:border-0 font-medium">
                                                            <td class="py-2 font-bold text-neutral-800">{{ $barber['name'] }}</td>
                                                            <td class="py-2 text-right font-bold">{{ $barber['bookings_count'] }} completed</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <!-- 5. Section: Daily Sales Breakdown (Only for Financial & All) -->
                    @if($type === 'all' || $type === 'financial')
                        <div class="mt-10">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Daily Revenue Trend Ledger
                            </h3>
                            <div class="border border-neutral-200 rounded-2xl overflow-hidden shadow-sm">
                                <table class="w-full text-left text-xs table-auto border-collapse">
                                    <thead>
                                        <tr class="bg-neutral-50 border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-500 text-[10px]">
                                            <th class="py-3 px-4">Date</th>
                                            <th class="py-3 px-4 text-right">Daily Revenue (IDR)</th>
                                            <th class="py-3 px-4 text-right">Cumulative Total (IDR)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-200 font-medium text-neutral-700">
                                        @php $runningTotal = 0; @endphp
                                        @foreach($revenueTrend as $day)
                                            @php $runningTotal += $day['total']; @endphp
                                            <tr class="hover:bg-neutral-50/20">
                                                <td class="py-2.5 px-4 font-semibold">{{ \Carbon\Carbon::parse($day['date'])->format('d M Y') }}</td>
                                                <td class="py-2.5 px-4 text-right font-bold text-neutral-900">Rp {{ number_format($day['total'], 0, ',', '.') }}</td>
                                                <td class="py-2.5 px-4 text-right text-neutral-500">Rp {{ number_format($runningTotal, 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- 6. Section: Barber Productivity & Utilization (Only for Staff & All) -->
                    @if($type === 'all' || $type === 'staff')
                        <div class="page-break pt-4 animate-none">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Barber Performance & Shift Utilization
                            </h3>
                            <div class="border border-neutral-200 rounded-2xl overflow-hidden shadow-sm">
                                <table class="w-full text-left text-xs table-auto border-collapse">
                                    <thead>
                                        <tr class="bg-neutral-50 border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-500 text-[10px]">
                                            <th class="py-3 px-4">Barber Name</th>
                                            <th class="py-3 px-4 text-center">Completed Bookings</th>
                                            <th class="py-3 px-4 text-center">Active Booked (Mins)</th>
                                            <th class="py-3 px-4 text-center">Scheduled Shifts (Mins)</th>
                                            <th class="py-3 px-4 text-right">Utilization Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-200 font-medium text-neutral-700">
                                        @foreach($barberUtilization as $barber)
                                            <tr class="hover:bg-neutral-50/20">
                                                <td class="py-3.5 px-4 font-bold text-neutral-900">{{ $barber['name'] }}</td>
                                                <td class="py-3.5 px-4 text-center font-semibold">{{ $barber['bookings_count'] }}</td>
                                                <td class="py-3.5 px-4 text-center text-neutral-500">{{ $barber['booked_minutes'] }} mins</td>
                                                <td class="py-3.5 px-4 text-center text-neutral-500">{{ $barber['shift_minutes'] }} mins</td>
                                                <td class="py-3.5 px-4 text-right">
                                                    <div class="inline-flex items-center gap-2">
                                                        <svg class="w-16 h-2 border border-neutral-300 rounded overflow-hidden hidden sm:inline-block">
                                                            <rect x="0" y="0" width="{{ $barber['utilization_rate'] }}%" height="100%" fill="#dc2626" />
                                                        </svg>
                                                        <span class="font-extrabold text-neutral-950 text-xs">{{ $barber['utilization_rate'] }}%</span>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- 7. Section: Sales Register Report Print Layout -->
                    @if($type === 'sales')
                        <div class="page-break pt-4 animate-none">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Individual Sales Registry
                            </h3>
                            <div class="border border-neutral-200 rounded-2xl overflow-hidden shadow-sm">
                                <table class="w-full text-left text-[11px] table-auto border-collapse">
                                    <thead>
                                        <tr class="bg-neutral-50 border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-500 text-[9px]">
                                            <th class="py-2.5 px-3">Date & Time</th>
                                            <th class="py-2.5 px-3">Invoice No</th>
                                            <th class="py-2.5 px-3">Customer</th>
                                            <th class="py-2.5 px-3">Cashier</th>
                                            <th class="py-2.5 px-3 text-center">Payment</th>
                                            <th class="py-2.5 px-3 text-right">Grand Total</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-200 font-medium text-neutral-700">
                                        @foreach($sales as $sale)
                                            <tr class="hover:bg-neutral-50/20">
                                                <td class="py-2 px-3">{{ $sale->paid_at ? $sale->paid_at->format('d M Y H:i') : '-' }}</td>
                                                <td class="py-2 px-3 font-bold text-neutral-900">{{ $sale->invoice_no }}</td>
                                                <td class="py-2 px-3">{{ $sale->customer ? $sale->customer->name : 'Walk-in Customer' }}</td>
                                                <td class="py-2 px-3 text-neutral-500">{{ $sale->cashier ? $sale->cashier->name : 'System' }}</td>
                                                <td class="py-2 px-3 text-center font-bold text-[9px]">
                                                    {{ $sale->payments->map(fn($p) => strtoupper($p->payment_method->value))->unique()->implode(', ') ?: 'CASH' }}
                                                </td>
                                                <td class="py-2 px-3 text-right font-bold text-neutral-950">
                                                    Rp {{ number_format($sale->grand_total, 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- 8. Section: Daily Closing reconciliation (Z-Report) Print Layout -->
                    @if($type === 'closing')
                        <div class="page-break pt-4 animate-none">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Daily Shift Closing Z-Report
                            </h3>
                            <div class="border border-neutral-200 rounded-2xl overflow-hidden shadow-sm">
                                <table class="w-full text-left text-[11px] table-auto border-collapse">
                                    <thead>
                                        <tr class="bg-neutral-50 border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-500 text-[9px]">
                                            <th class="py-2.5 px-3">Date</th>
                                            <th class="py-2.5 px-3 text-right">Cash Drawer</th>
                                            <th class="py-2.5 px-3 text-right">QRIS Settlements</th>
                                            <th class="py-2.5 px-3 text-right">Card Collected</th>
                                            <th class="py-2.5 px-3 text-right">E-Wallet Log</th>
                                            <th class="py-2.5 px-3 text-center">Tickets</th>
                                            <th class="py-2.5 px-3 text-right">Net Reconciled</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-200 font-medium text-neutral-700">
                                        @foreach($closings as $closing)
                                            <tr class="hover:bg-neutral-50/20">
                                                <td class="py-2 px-3 font-bold text-neutral-900">{{ \Carbon\Carbon::parse($closing['date'])->format('d M Y') }}</td>
                                                <td class="py-2 px-3 text-right">Rp {{ number_format($closing['cash'], 0, ',', '.') }}</td>
                                                <td class="py-2 px-3 text-right text-neutral-500">Rp {{ number_format($closing['qris'], 0, ',', '.') }}</td>
                                                <td class="py-2 px-3 text-right text-neutral-500">Rp {{ number_format($closing['card'], 0, ',', '.') }}</td>
                                                <td class="py-2 px-3 text-right text-neutral-500">Rp {{ number_format($closing['ewallet'], 0, ',', '.') }}</td>
                                                <td class="py-2 px-3 text-center text-neutral-500">{{ $closing['transactions_count'] }} sales</td>
                                                <td class="py-2 px-3 text-right font-bold text-neutral-950">
                                                    Rp {{ number_format($closing['total'], 0, ',', '.') }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Section: Barber Commissions (Only for commission) -->
                    @if($type === 'commission')
                        <div class="mt-10">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Barber Commissions Overview
                            </h3>
                            <div class="border border-neutral-200 rounded-2xl overflow-hidden shadow-sm">
                                <table class="w-full text-left text-xs table-auto border-collapse">
                                    <thead>
                                        <tr class="bg-neutral-50 border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-500 text-[10px]">
                                            <th class="py-3 px-4">Barber Code</th>
                                            <th class="py-3 px-4">Barber Name</th>
                                            <th class="py-3 px-4 text-center">Transactions Count</th>
                                            <th class="py-3 px-4 text-right">Total Commission Earned (IDR)</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-200 font-medium text-neutral-700">
                                        @foreach($commissions as $barber)
                                            <tr class="hover:bg-neutral-50/20">
                                                <td class="py-2.5 px-4 font-mono font-bold">{{ $barber['employee_code'] }}</td>
                                                <td class="py-2.5 px-4 font-bold text-neutral-900">{{ $barber['barber_name'] }}</td>
                                                <td class="py-2.5 px-4 text-center text-neutral-550">{{ count($barber['transactions']) }} txs</td>
                                                <td class="py-2.5 px-4 text-right font-extrabold text-neutral-905">Rp {{ number_format($barber['total_commission'], 0, ',', '.') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="page-break pt-4 animate-none">
                            <h3 class="text-sm font-bold text-neutral-900 uppercase tracking-wider border-b border-neutral-200 pb-2 mb-4">
                                Detailed Commission Ledger
                            </h3>
                            <div class="border border-neutral-200 rounded-2xl overflow-hidden shadow-sm">
                                <table class="w-full text-left text-[11px] table-auto border-collapse">
                                    <thead>
                                        <tr class="bg-neutral-50 border-b border-neutral-200 font-bold uppercase tracking-wider text-neutral-500 text-[9px]">
                                            <th class="py-2.5 px-3">Barber Name</th>
                                            <th class="py-2.5 px-3">Invoice</th>
                                            <th class="py-2.5 px-3">Date</th>
                                            <th class="py-2.5 px-3">Service Name</th>
                                            <th class="py-2.5 px-3 text-right">Subtotal</th>
                                            <th class="py-2.5 px-3 text-right">Commission</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-neutral-200 font-medium text-neutral-700">
                                        @foreach($commissions as $barber)
                                            @foreach($barber['transactions'] as $tx)
                                                <tr class="hover:bg-neutral-50/20">
                                                    <td class="py-2 px-3 font-bold text-neutral-900">{{ $barber['barber_name'] }}</td>
                                                    <td class="py-2 px-3 font-mono font-bold text-neutral-850">{{ $tx['invoice_no'] }}</td>
                                                    <td class="py-2 px-3 text-neutral-500">{{ \Carbon\Carbon::parse($tx['paid_at'])->format('d M Y H:i') }}</td>
                                                    <td class="py-2 px-3">
                                                        <span>{{ $tx['service_name'] }}</span>
                                                        <span class="text-[9px] text-neutral-400 font-normal">({{ $tx['qty'] }}x @ Rp{{ number_format($tx['price'], 0, ',', '.') }})</span>
                                                    </td>
                                                    <td class="py-2 px-3 text-right">Rp {{ number_format($tx['subtotal'], 0, ',', '.') }}</td>
                                                    <td class="py-2 px-3 text-right font-bold text-red-600">Rp {{ number_format($tx['commission_earned'], 0, ',', '.') }}</td>
                                                </tr>
                                            @endforeach
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    @endif

                    <!-- Signatures & Authorization Blocks -->
                    <div class="mt-16 border-t border-neutral-200 pt-8 grid grid-cols-2 gap-10 text-xs text-neutral-500 font-semibold">
                        <div>
                            <div class="mb-1 uppercase tracking-wider text-[10px] text-neutral-400">Prepared By:</div>
                            <div class="text-neutral-800 font-bold mt-2">{{ Auth::user()->username }} ({{ Auth::user()->role->value }})</div>
                            <div class="border-b border-neutral-300 w-48 h-10 mt-1"></div>
                            <div class="text-[9px] text-neutral-400 mt-1">Employee Signature & Date</div>
                        </div>
                        <div class="text-right flex flex-col items-end">
                            <div class="w-48 text-left">
                                <div class="mb-1 uppercase tracking-wider text-[10px] text-neutral-400">Approved By:</div>
                                <div class="text-neutral-800 font-bold mt-2">Store Manager / Owner</div>
                                <div class="border-b border-neutral-300 w-48 h-10 mt-1"></div>
                                <div class="text-[9px] text-neutral-400 mt-1">Authorized Authorization Stamp</div>
                            </div>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <!-- Print Only Fixed Page Footer -->
    <div class="print-footer hidden">
        Confidential Report - Generated automatically by BarberKu POS Services. Unauthorized duplication is strictly prohibited.
    </div>

    <!-- Print Spacer -->
    <div class="print-footer-spacer hidden"></div>

    <!-- Auto Print Script -->
    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 800);
        };
    </script>
</body>
</html>
