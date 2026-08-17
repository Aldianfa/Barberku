<div class="space-y-6">
    <!-- Customer Demographic Row -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider block">Total Customer Base</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $totalCustomers }}</span>
                <span class="text-[10px] font-semibold text-neutral-450 mt-1 block">Registered in POS registry</span>
            </div>
            <div class="w-12 h-12 bg-neutral-50 rounded-full flex items-center justify-center text-neutral-600">
                👤
            </div>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider block">New Customer Subscriptions</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $newCustomers }}</span>
                <span class="text-[10px] font-bold text-emerald-600 mt-1 block">Created in date range</span>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600">
                ✨
            </div>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider block">Returning Customer Visits</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $returningCustomers }}</span>
                <span class="text-[10px] font-bold text-blue-600 mt-1 block">Active repeat transactions</span>
            </div>
            <div class="w-12 h-12 bg-blue-50 rounded-full flex items-center justify-center text-blue-600">
                🔄
            </div>
        </div>
    </div>

    <!-- Memberships detail cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Package Metrics -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col justify-between">
            <div>
                <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5">
                    👥 Active Membership Packages & Visits
                </h3>
                <div class="space-y-4 font-semibold text-neutral-600 text-xs">
                    <div class="flex justify-between border-b border-neutral-50 pb-2">
                        <span>Active Packages Count:</span>
                        <span class="text-neutral-900 font-extrabold text-sm">{{ $membershipActive }}</span>
                    </div>
                    <div class="flex justify-between border-b border-neutral-50 pb-2">
                        <span>Visits Left in Packages:</span>
                        <span class="text-neutral-900 font-extrabold text-sm">{{ $packageRemaining }} visits</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Roster Validity:</span>
                        <span class="text-emerald-600 uppercase tracking-wider text-[10px] font-bold">Synchronized</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- POS split checkouts ratio -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
            <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5">
                📊 Client Traffic Split: Walk-in vs Booking
            </h3>
            @php
                $totalSalesCount = ($walkinCount + $bookingSalesCount) ?: 1;
                $walkinPercent = round(($walkinCount / $totalSalesCount) * 100);
                $bookingPercent = round(($bookingSalesCount / $totalSalesCount) * 100);
            @endphp
            <div class="space-y-4">
                <div class="w-full bg-neutral-100 rounded-full h-3 overflow-hidden flex shadow-inner">
                    <div class="bg-red-500 h-full" style="width: {{ $walkinPercent }}%"></div>
                    <div class="bg-blue-500 h-full" style="width: {{ $bookingPercent }}%"></div>
                </div>
                <div class="grid grid-cols-2 text-xs font-bold text-neutral-700">
                    <div>🔴 Walk-ins: {{ $walkinCount }} ({{ $walkinPercent }}%)</div>
                    <div class="text-right">🔵 Bookings: {{ $bookingSalesCount }} ({{ $bookingPercent }}%)</div>
                </div>
            </div>
        </div>
    </div>
</div>
