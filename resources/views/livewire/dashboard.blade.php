@if($isBarber)
<div class="space-y-8">
    <!-- Session Messages -->
    @if (session()->has('message'))
        <div class="bg-emerald-50 border-2 border-emerald-600 rounded-xl p-4 text-emerald-800 font-semibold text-sm shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-emerald-650" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            {{ session('message') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-50 border-2 border-red-650 rounded-xl p-4 text-red-800 font-semibold text-sm shadow-sm flex items-center gap-3">
            <svg class="w-5 h-5 text-red-650" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            {{ session('error') }}
        </div>
    @endif

    <!-- Welcome Banner -->
    <div class="bg-white border-2 border-neutral-900 rounded-2xl p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)] flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-2">
                Hello, {{ Auth::user()->username }}! 💈
            </h1>
            <p class="text-neutral-550 font-medium text-sm mt-1">
                Here is your schedule and performance summary for today. Keep styling!
            </p>
        </div>
        <div class="bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-2 text-xs font-semibold text-neutral-700">
            Role: <span class="text-red-650 font-bold uppercase tracking-wider text-xs bg-red-50 px-2 py-0.5 rounded border border-red-100">{{ Auth::user()->role->value }}</span>
        </div>
    </div>

    <!-- Barber KPI Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Revenue Today -->
        <div class="bg-white border-2 border-neutral-900 rounded-2xl p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-red-650"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">My Earnings Today</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($barberRevenueToday, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-red-500 font-semibold mt-1">From completed orders</span>
        </div>

        <!-- Revenue Month -->
        <div class="bg-white border-2 border-neutral-900 rounded-2xl p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-neutral-900"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">My Earnings This Month</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($barberRevenueMonth, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Monthly total contribution</span>
        </div>

        <!-- Pending/Incoming Orders -->
        <div class="bg-white border-2 border-neutral-900 rounded-2xl p-5 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-blue-650"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">My Active & Incoming Orders</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">{{ count($incomingOrders) }}</h3>
            <span class="text-[9px] text-blue-500 font-semibold mt-1">Booked & In Service</span>
        </div>
    </div>

    <!-- Active Orders & Schedule Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left: Active & Incoming Orders (Span 2) -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border-2 border-neutral-900 rounded-2xl p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-4 flex items-center justify-between">
                    <span>Incoming & Current Orders</span>
                    <span class="bg-red-50 text-red-655 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider border border-red-100">Today & Upcoming</span>
                </h3>

                @if($incomingOrders->isEmpty())
                    <div class="py-12 text-center text-neutral-400 font-medium text-sm">
                        You have no incoming bookings scheduled.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach($incomingOrders as $order)
                            <div class="border-2 border-neutral-900 rounded-xl p-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-neutral-50/55 hover:bg-neutral-50 transition-all">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-3">
                                        <span class="text-xs font-mono font-bold bg-neutral-900 text-white px-2 py-0.5 rounded">{{ substr($order->start_time, 0, 5) }}</span>
                                        <h4 class="font-bold text-neutral-900 text-sm">{{ $order->customer->name }}</h4>
                                    </div>
                                    <p class="text-xs text-neutral-500 font-medium">
                                        Services: <strong class="text-neutral-800">{{ $order->bookingServices->pluck('service.name')->implode(', ') }}</strong>
                                    </p>
                                    @if($order->notes)
                                        <p class="text-[11px] text-neutral-500 italic">Notes: "{{ $order->notes }}"</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-2.5 w-full sm:w-auto justify-end">
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border
                                        @if($order->status->value === 'in_service') bg-red-50 text-red-700 border-red-100 animate-pulse
                                        @else bg-blue-50 text-blue-700 border-blue-100 @endif">
                                        {{ $order->status->value }}
                                    </span>

                                    @if($order->status->value !== 'in_service')
                                        <button wire:click="updateBookingStatus({{ $order->id }}, 'in_service')" class="bg-neutral-900 hover:bg-neutral-800 text-white font-extrabold text-[10px] px-3.5 py-1.5 rounded-lg border border-neutral-900 transition-all cursor-pointer">
                                            Start Service
                                        </button>
                                    @else
                                        <button wire:click="updateBookingStatus({{ $order->id }}, 'completed')" class="bg-red-650 hover:bg-red-750 text-white font-extrabold text-[10px] px-3.5 py-1.5 rounded-lg border border-red-650 transition-all cursor-pointer">
                                            Complete Service
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right: Completed Orders History (Span 1) -->
        <div class="space-y-6">
            <div class="bg-white border-2 border-neutral-900 rounded-2xl p-6 shadow-[4px_4px_0px_0px_rgba(0,0,0,0.15)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-4">
                    My Order History
                </h3>

                @if($orderHistory->isEmpty())
                    <div class="py-12 text-center text-neutral-450 font-medium text-xs">
                        No past completed visits found.
                    </div>
                @else
                    <div class="space-y-3.5 max-h-[400px] overflow-y-auto pr-1">
                        @foreach($orderHistory as $past)
                            <div class="flex items-center justify-between text-xs border-b border-neutral-50 pb-3 last:border-b-0 last:pb-0">
                                <div>
                                    <div class="font-bold text-neutral-800">{{ $past->customer->name }}</div>
                                    <div class="text-[10px] text-neutral-450 mt-0.5">
                                        {{ $past->booking_date->format('d M Y') }} &bull; {{ substr($past->start_time, 0, 5) }}
                                    </div>
                                    <div class="text-[9px] font-semibold text-neutral-500">
                                        {{ $past->bookingServices->pluck('service.name')->first() }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] font-mono font-bold text-neutral-900">
                                        Rp {{ number_format($past->sales->where('payment_status', \App\Enums\PaymentStatus::PAID)->sum('grand_total'), 0, ',', '.') }}
                                    </span>
                                    <div class="mt-1">
                                        <span class="px-1.5 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider
                                            @if($past->status->value === 'completed') bg-emerald-50 text-emerald-600 border border-emerald-100
                                            @else bg-neutral-100 text-neutral-450 border border-neutral-200 @endif">
                                            {{ $past->status->value }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@else
<div class="space-y-8">
    <!-- Welcome Banner -->
    <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-2">
                Hello, {{ Auth::user()->username }}! 💈
            </h1>
            <p class="text-neutral-550 font-medium text-sm mt-1">
                Welcome to your dashboard. You are logged in as <span class="text-red-600 font-bold uppercase tracking-wider text-xs bg-red-50 px-2 py-0.5 rounded border border-red-100">{{ Auth::user()->role->value }}</span>.
            </p>
        </div>
        <div class="bg-neutral-50 border border-neutral-200 rounded-xl px-4 py-2 text-xs font-semibold text-neutral-700">
            Last Login: <span class="text-neutral-900 font-bold">{{ Auth::user()->last_login_at ? Auth::user()->last_login_at->format('d M, H:i') : 'First session' }}</span>
        </div>
    </div>

    <!-- Filters & Reports Controls Panel -->
    <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-4 flex-1">
            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Start Date</label>
                <input type="date" wire:model.live="startDate" class="bg-neutral-50 border border-neutral-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-neutral-700 focus:outline-none focus:border-red-500 transition-colors w-40" />
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">End Date</label>
                <input type="date" wire:model.live="endDate" class="bg-neutral-50 border border-neutral-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-neutral-700 focus:outline-none focus:border-red-500 transition-colors w-40" />
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <!-- Export CSV Action Button -->
            <button wire:click="exportCSV" class="bg-neutral-900 hover:bg-neutral-800 text-white font-bold text-xs py-2.5 px-4 rounded-xl shadow-sm transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Export CSV
            </button>
            
            <!-- Print PDF Action Button -->
            <a href="{{ route('reports.print', ['start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2.5 px-4 rounded-xl shadow-sm transition-all flex items-center gap-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                Print PDF
            </a>
        </div>
    </div>

    <!-- Quick Stats KPI Grid (6 Cards) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-6">
        <!-- Revenue Today -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-red-500"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Revenue Today</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-red-500 font-semibold mt-1">Live checkouts</span>
        </div>

        <!-- Revenue Month -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-rose-500"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Revenue This Month</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($revenueMonth, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-rose-500 font-semibold mt-1">Monthly running sum</span>
        </div>

        <!-- Total Transactions -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-blue-500"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Total Transactions</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">{{ $totalTransactions }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Completed checkouts</span>
        </div>

        <!-- Total Bookings -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-indigo-500"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Total Bookings</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">{{ $totalBookings }}</h3>
            <span class="text-[9px] text-neutral-400 font-semibold mt-1">Appointments scheduled</span>
        </div>

        <!-- Pending Payments -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-amber-500"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Pending Payments</span>
            <h3 class="text-xl font-extrabold text-neutral-900 mt-1">Rp {{ number_format($pendingPayment, 0, ',', '.') }}</h3>
            <span class="text-[9px] text-amber-500 font-bold mt-1">Awaiting checkout</span>
        </div>

        <!-- Package Remaining -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between min-h-[110px] relative overflow-hidden">
            <div class="absolute top-0 left-0 right-0 h-[3px] bg-emerald-500"></div>
            <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider">Package Remaining</span>
            <h3 class="text-2xl font-extrabold text-neutral-900 mt-1">{{ $packageRemaining }} <span class="text-xs font-semibold text-neutral-450">visits</span></h3>
            <span class="text-[9px] text-emerald-600 font-semibold mt-1">Active memberships</span>
        </div>
    </div>

    <!-- Customer Demographic Analytics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <!-- Total Customers -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider block">Total Customers</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $totalCustomers }}</span>
                <span class="text-[10px] font-semibold text-neutral-450 mt-1 block">All-time registry database</span>
            </div>
            <div class="w-12 h-12 bg-neutral-50 rounded-full flex items-center justify-center text-neutral-600">
                👤
            </div>
        </div>

        <!-- New Customers -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider block">New Customers</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $newCustomers }}</span>
                <span class="text-[10px] font-bold text-emerald-600 mt-1 block">Created in date range</span>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600">
                ✨
            </div>
        </div>

        <!-- Returning Customers -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider block">Returning Customers</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $returningCustomers }}</span>
                <span class="text-[10px] font-bold text-blue-600 mt-1 block">Loyal customers in range</span>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                🔄
            </div>
        </div>
    </div>

    <!-- MAIN ANALYTICS SECTION -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Column: Revenue Trend, Top Services, Top Barbers (Span 2) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- 1. Revenue Trend Chart -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-6 flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Revenue Trend Breakdown
                    </span>
                    <span class="text-xs font-semibold text-neutral-400">Daily sales totals</span>
                </h3>
                
                @php
                    $maxRevenue = collect($revenueTrend)->max('total') ?: 100000;
                @endphp

                <div class="h-60 flex items-end justify-between gap-1 sm:gap-1.5 pt-4 px-2 relative">
                    <!-- Background Gridlines -->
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
                            <!-- Tooltip -->
                            <div class="absolute -top-10 opacity-0 group-hover:opacity-100 transition-opacity bg-neutral-900 text-white text-[10px] font-bold py-1.5 px-2.5 rounded-lg shadow-md pointer-events-none z-20 whitespace-nowrap">
                                Rp {{ number_format($day['total'], 0, ',', '.') }}
                            </div>
                            
                            <!-- Visual Bar -->
                            <div class="w-full bg-gradient-to-t from-red-600 via-rose-500 to-rose-400 rounded-t-lg group-hover:from-red-700 group-hover:via-rose-600 group-hover:to-rose-500 transition-all duration-300 shadow-sm"
                                 style="height: {{ $heightPercent }}%;">
                            </div>
                            
                            <!-- Label -->
                            <span class="text-[10px] font-semibold text-neutral-400 mt-3 text-center">
                                {{ $day['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- 2. Top Services Table / Progress List -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5 flex items-center gap-2">
                    🔥 Top Selling Services
                </h3>
                
                @if(empty($topServices))
                    <div class="py-12 text-center text-neutral-400 font-medium text-sm">
                        No service sales recorded within this date range.
                    </div>
                @else
                    @php
                        $maxServiceQty = collect($topServices)->max('qty') ?: 1;
                    @endphp
                    <div class="space-y-4">
                        @foreach($topServices as $service)
                            @php
                                $serviceWidth = min(100, max(5, ($service['qty'] / $maxServiceQty) * 100));
                            @endphp
                            <div>
                                <div class="flex justify-between items-center text-xs mb-1.5 font-medium">
                                    <span class="font-bold text-neutral-800">{{ $service['name'] }}</span>
                                    <span class="text-neutral-500">{{ $service['qty'] }} sales &bull; <strong class="text-neutral-900">Rp {{ number_format($service['revenue'], 0, ',', '.') }}</strong></span>
                                </div>
                                <div class="w-full bg-neutral-50 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-red-500 to-rose-500 h-full rounded-full transition-all duration-300" style="width: {{ $serviceWidth }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3. Top Performing Barbers -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5 flex items-center gap-2">
                    🏆 Top Performing Barbers
                </h3>
                
                @if(empty($topBarbers))
                    <div class="py-12 text-center text-neutral-400 font-medium text-sm">
                        No completed appointments recorded for active barbers.
                    </div>
                @else
                    @php
                        $maxBarberBookings = collect($topBarbers)->max('bookings_count') ?: 1;
                    @endphp
                    <div class="space-y-4">
                        @foreach($topBarbers as $barber)
                            @php
                                $barberWidth = min(100, max(5, ($barber['bookings_count'] / $maxBarberBookings) * 100));
                            @endphp
                            <div>
                                <div class="flex justify-between items-center text-xs mb-1.5 font-medium">
                                    <span class="font-bold text-neutral-800">{{ $barber['name'] }}</span>
                                    <span class="font-bold text-neutral-900">{{ $barber['bookings_count'] }} bookings completed</span>
                                </div>
                                <div class="w-full bg-neutral-50 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full rounded-full transition-all duration-300" style="width: {{ $barberWidth }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Column: Utilization, Walk-in vs Booking, Payment Breakdown, Activities (Span 1) -->
        <div class="space-y-8">
            <!-- 1. Barber Utilization -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-neutral-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Barber Shift Utilization
                </h3>

                @if(empty($barberUtilization))
                    <div class="py-12 text-center text-neutral-400 font-medium text-sm">
                        No active rosters found.
                    </div>
                @else
                    <div class="space-y-4.5">
                        @foreach($barberUtilization as $barber)
                            <div>
                                <div class="flex justify-between items-center text-xs mb-1">
                                    <span class="font-bold text-neutral-800 text-[11px]">{{ $barber['name'] }}</span>
                                    <span class="font-bold text-red-650 bg-red-50 px-2 py-0.5 rounded-full border border-red-100 text-[10px]">{{ $barber['utilization_rate'] }}%</span>
                                </div>
                                <div class="w-full bg-neutral-100 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-red-500 to-rose-600 h-full rounded-full" style="width: {{ $barber['utilization_rate'] }}%"></div>
                                </div>
                                <div class="flex justify-between text-[9px] text-neutral-450 mt-0.5 font-medium">
                                    <span>{{ $barber['bookings_count'] }} appts</span>
                                    <span>{{ $barber['booked_minutes'] }}m / {{ $barber['shift_minutes'] }}m</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 2. Walk-in vs Booking Ratio -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5 flex items-center gap-2">
                    📊 Walk-in vs Booking Checkouts
                </h3>
                
                @php
                    $totalSalesCount = ($walkinCount + $bookingSalesCount) ?: 1;
                    $walkinPercent = round(($walkinCount / $totalSalesCount) * 100);
                    $bookingPercent = round(($bookingSalesCount / $totalSalesCount) * 100);
                @endphp

                <div class="space-y-4">
                    <!-- Visual Split Progress Bar -->
                    <div class="w-full bg-neutral-100 rounded-full h-3 overflow-hidden flex shadow-inner">
                        @if($walkinCount > 0)
                            <div class="bg-gradient-to-r from-red-500 to-rose-500 h-full" style="width: {{ $walkinPercent }}%"></div>
                        @endif
                        @if($bookingSalesCount > 0)
                            <div class="bg-gradient-to-r from-blue-500 to-indigo-500 h-full" style="width: {{ $bookingPercent }}%"></div>
                        @endif
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 text-xs font-semibold mt-2">
                        <div class="flex flex-col">
                            <span class="flex items-center gap-1.5 text-neutral-500">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
                                Walk-in POS
                            </span>
                            <span class="text-lg font-extrabold text-neutral-800 mt-1">{{ $walkinCount }} <span class="text-[10px] text-neutral-400 font-semibold">({{ $walkinPercent }}%)</span></span>
                        </div>
                        <div class="flex flex-col text-right items-end">
                            <span class="flex items-center gap-1.5 text-neutral-500">
                                Booking Client
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span>
                            </span>
                            <span class="text-lg font-extrabold text-neutral-800 mt-1">{{ $bookingSalesCount }} <span class="text-[10px] text-neutral-400 font-semibold">({{ $bookingPercent }}%)</span></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. Payment Methods Distribution -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5 flex items-center gap-2">
                    💳 Payment Methods breakdown
                </h3>
                
                @php
                    $totalPayments = array_sum($paymentMethods) ?: 1;
                    $cashPercent = round(($paymentMethods['cash'] / $totalPayments) * 100);
                    $qrisPercent = round(($paymentMethods['qris'] / $totalPayments) * 100);
                    $cardPercent = round(($paymentMethods['card'] / $totalPayments) * 100);
                    $ewalletPercent = round(($paymentMethods['ewallet'] / $totalPayments) * 100);
                @endphp

                <div class="space-y-4">
                    <!-- Cash -->
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500 flex items-center gap-1">💵 Cash</span>
                            <span class="text-neutral-900">Rp {{ number_format($paymentMethods['cash'], 0, ',', '.') }} <span class="text-[10px] text-neutral-400 font-normal">({{ $cashPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-emerald-500 h-full rounded-full" style="width: {{ $cashPercent }}%"></div>
                        </div>
                    </div>

                    <!-- QRIS -->
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500 flex items-center gap-1">📱 QRIS</span>
                            <span class="text-neutral-900">Rp {{ number_format($paymentMethods['qris'], 0, ',', '.') }} <span class="text-[10px] text-neutral-400 font-normal">({{ $qrisPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-blue-500 h-full rounded-full" style="width: {{ $qrisPercent }}%"></div>
                        </div>
                    </div>

                    <!-- Cards -->
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500 flex items-center gap-1">💳 Debit / Credit Card</span>
                            <span class="text-neutral-900">Rp {{ number_format($paymentMethods['card'], 0, ',', '.') }} <span class="text-[10px] text-neutral-400 font-normal">({{ $cardPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-indigo-500 h-full rounded-full" style="width: {{ $cardPercent }}%"></div>
                        </div>
                    </div>

                    <!-- Ewallet -->
                    <div>
                        <div class="flex justify-between items-center text-xs mb-1 font-semibold">
                            <span class="text-neutral-500 flex items-center gap-1">👛 E-Wallet</span>
                            <span class="text-neutral-900">Rp {{ number_format($paymentMethods['ewallet'], 0, ',', '.') }} <span class="text-[10px] text-neutral-400 font-normal">({{ $ewalletPercent }}%)</span></span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-1.5">
                            <div class="bg-rose-500 h-full rounded-full" style="width: {{ $ewalletPercent }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. Activities Feed -->
            <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-5 flex items-center gap-2">
                    <svg class="w-5 h-5 text-neutral-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"></path></svg>
                    Recent Activities
                </h3>
                
                @if(empty($activityFeed))
                    <div class="py-12 text-center text-neutral-455 font-medium text-xs">
                        No operations registered in range.
                    </div>
                @else
                    <div class="space-y-4 max-h-[300px] overflow-y-auto pr-1">
                        @foreach($activityFeed as $activity)
                            <div class="flex gap-3.5 text-xs border-b border-neutral-50 pb-3.5 last:border-b-0 last:pb-0">
                                <div class="flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center
                                    @if($activity['type'] === 'booking_created') bg-red-50
                                    @elseif($activity['type'] === 'sale_completed') bg-emerald-50
                                    @else bg-blue-50 @endif">
                                    
                                    @if($activity['type'] === 'booking_created')
                                        <svg class="w-4 h-4 text-red-650" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    @elseif($activity['type'] === 'sale_completed')
                                        <svg class="w-4 h-4 text-emerald-650" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879-.659c1.546-1.16 2.87-1.286 3.121-2.203.251-.917-.743-1.419-1.99-1.579M18.364 5.636a9 9 0 010 12.728m-12.728 0a9 9 0 010-12.728"></path></svg>
                                    @else
                                        <svg class="w-4 h-4 text-blue-650" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"></path></svg>
                                    @endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="font-semibold text-neutral-800 truncate">{{ $activity['description'] }}</div>
                                    <div class="text-[9px] text-neutral-455 mt-0.5 font-medium flex justify-between items-center">
                                        <span class="truncate">{{ $activity['details'] }}</span>
                                        <span class="text-neutral-400 flex-shrink-0 ml-2">{{ $activity['timestamp']->diffForHumans() }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- TODAY'S OPERATIONAL SCHEDULE GRID -->
    <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
        <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-4 flex items-center justify-between">
            <span class="flex items-center gap-2">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                Today's Bookings Operational Schedule Grid
            </span>
            <span class="bg-red-50 text-red-650 text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider border border-red-100">Live</span>
        </h3>
        
        @if($todayBookings->isEmpty())
            <div class="py-12 text-center text-neutral-400 font-medium text-sm">
                No bookings scheduled for today yet.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs table-auto border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200/60 font-bold uppercase tracking-wider text-neutral-400 text-[10px]">
                            <th class="pb-3 text-neutral-400">Time</th>
                            <th class="pb-3 text-neutral-400">Customer</th>
                            <th class="pb-3 text-neutral-400">Barber</th>
                            <th class="pb-3 text-neutral-400">Primary Service</th>
                            <th class="pb-3 text-right text-neutral-400">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 font-medium text-neutral-600">
                        @foreach($todayBookings as $tb)
                            <tr class="hover:bg-neutral-50/40 transition-colors">
                                <td class="py-3.5 font-mono font-bold text-neutral-900">{{ substr($tb->start_time, 0, 5) }}</td>
                                <td class="py-3.5 font-bold text-neutral-900">
                                    <a href="{{ route('customers.show', $tb->customer_id) }}" class="text-neutral-900 hover:text-red-650 hover:underline">
                                        {{ $tb->customer->name }}
                                    </a>
                                </td>
                                <td class="py-3.5 text-neutral-500">{{ $tb->barber->name }}</td>
                                <td class="py-3.5 text-neutral-500">{{ $tb->bookingServices->first()->service->name ?? 'Haircut' }}</td>
                                <td class="py-3.5 text-right">
                                    <span class="px-2.5 py-0.5 rounded-full text-[9px] font-bold uppercase tracking-wider border
                                        @if($tb->status->value === 'completed') bg-emerald-50 text-emerald-700 border-emerald-100
                                        @elseif($tb->status->value === 'cancelled') bg-neutral-100 text-neutral-400 border-neutral-200 line-through
                                        @elseif($tb->status->value === 'in_service') bg-red-50 text-red-700 border-red-100 animate-pulse
                                        @else bg-blue-50 text-blue-700 border-blue-100 @endif">
                                        {{ $tb->status->value }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endif
