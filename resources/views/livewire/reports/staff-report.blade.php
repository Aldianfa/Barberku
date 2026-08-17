<div class="space-y-6">
    <!-- Staff KPIs Row -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider block">Total Bookings Scheduled</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $totalBookings }}</span>
                <span class="text-[10px] font-semibold text-neutral-450 mt-1 block">Roster shifts appointments</span>
            </div>
            <div class="w-12 h-12 bg-neutral-50 rounded-full flex items-center justify-center text-neutral-600">
                📅
            </div>
        </div>
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-5 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex items-center justify-between">
            <div>
                <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-wider block">Active Rostered Barbers</span>
                <span class="text-3xl font-extrabold text-neutral-900 mt-1 block">{{ $activeBarbersCount }}</span>
                <span class="text-[10px] font-semibold text-emerald-600 mt-1 block">Active service employees</span>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-full flex items-center justify-center text-emerald-600">
                💈
            </div>
        </div>
    </div>

    <!-- Utilization & Leaderboards Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Roster Utilization (Span 2) -->
        <div class="lg:col-span-2 bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
            <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-4">
                💈 Barber Shift Utilization Summary
            </h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs table-auto border-collapse">
                    <thead>
                        <tr class="border-b border-neutral-200/60 font-bold uppercase tracking-wider text-neutral-400 text-[10px]">
                            <th class="pb-3 text-neutral-400">Barber Name</th>
                            <th class="pb-3 text-center text-neutral-400">Appointments</th>
                            <th class="pb-3 text-center text-neutral-400">Active Booked (Mins)</th>
                            <th class="pb-3 text-center text-neutral-400">Scheduled Shifts (Mins)</th>
                            <th class="pb-3 text-right text-neutral-400">Utilization Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 font-medium text-neutral-600">
                        @foreach($barberUtilization as $barber)
                            <tr class="hover:bg-neutral-50/40 transition-colors">
                                <td class="py-3.5 font-bold text-neutral-900">{{ $barber['name'] }}</td>
                                <td class="py-3.5 text-center font-bold text-neutral-800">{{ $barber['bookings_count'] }}</td>
                                <td class="py-3.5 text-center text-neutral-500">{{ $barber['booked_minutes'] }} mins</td>
                                <td class="py-3.5 text-center text-neutral-500">{{ $barber['shift_minutes'] }} mins</td>
                                <td class="py-3.5 text-right font-extrabold text-red-650">{{ $barber['utilization_rate'] }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Top Performers (Span 1) -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
            <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-3 mb-5">
                🏆 Top Barbers Leaderboard
            </h3>
            @if(empty($topBarbers))
                <div class="py-12 text-center text-neutral-400 text-xs">No completed appts.</div>
            @else
                @php
                    $maxBookings = collect($topBarbers)->max('bookings_count') ?: 1;
                @endphp
                <div class="space-y-4">
                    @foreach($topBarbers as $barber)
                        @php
                            $percent = min(100, max(5, ($barber['bookings_count'] / $maxBookings) * 100));
                            $color = $loop->first ? 'from-red-500 to-rose-500' : 'from-neutral-450 to-neutral-500';
                        @endphp
                        <div>
                            <div class="flex justify-between items-center text-xs mb-1.5 font-semibold">
                                <span class="text-neutral-800">{{ $barber['name'] }}</span>
                                <span class="text-neutral-900">{{ $barber['bookings_count'] }} bookings</span>
                            </div>
                            <div class="w-full bg-neutral-100 rounded-full h-1.5">
                                <div class="bg-gradient-to-r {{ $color }} h-full rounded-full" style="width: {{ $percent }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
