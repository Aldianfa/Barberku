<div class="w-full max-w-full overflow-x-hidden">
    @php
    $statusColors = [
        'booked' => 'bg-neutral-50 hover:bg-neutral-100 text-neutral-700 border-neutral-200 shadow-sm',
        'confirmed' => 'bg-blue-50/70 hover:bg-blue-50 text-blue-700 border-blue-200/60 shadow-sm',
        'waiting' => 'bg-amber-50/70 hover:bg-amber-50 text-amber-800 border-amber-200/60 shadow-sm',
        'in_service' => 'bg-red-50/80 hover:bg-red-50 text-red-700 border-red-200/60 animate-pulse shadow-sm',
        'completed' => 'bg-emerald-50/70 hover:bg-emerald-50 text-emerald-800 border-emerald-250/60 shadow-sm',
        'cancelled' => 'bg-neutral-100 hover:bg-neutral-150 text-neutral-450 border-neutral-205/50 line-through opacity-80 shadow-none',
        'no_show' => 'bg-purple-50/70 hover:bg-purple-50 text-purple-700 border-purple-200/60 shadow-sm',
    ];
    @endphp
    <!-- Top Action Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900">Appointments Book</h1>
            <p class="text-neutral-500 text-sm mt-1">Schedule, monitor check-ins, and manage daily or weekly barber timelines</p>
        </div>
        <button wire:click="openModal" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2 self-start md:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
            </svg>
            Book Appointment
        </button>
    </div>

    <!-- Alert Messages -->
    @if (session()->has('message'))
    <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg mb-6 flex items-center justify-between shadow-sm">
        <span class="font-semibold">{{ session('message') }}</span>
        <button class="text-green-500 hover:text-green-700" onclick="this.parentElement.remove()">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </div>
    @endif
    @if (session()->has('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg mb-6 flex items-center justify-between shadow-sm">
        <span class="font-semibold">{{ session('error') }}</span>
        <button class="text-red-500 hover:text-red-700" onclick="this.parentElement.remove()">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
            </svg>
        </button>
    </div>
    @endif

    <!-- Toggle Layout Tabs -->
    <div class="flex border-b border-neutral-200 mb-8 bg-white p-1 rounded-xl shadow-sm max-w-xl border">
        <button wire:click="setBookingTab('daily')"
            class="flex-1 py-2 px-4 text-center text-sm font-bold rounded-lg transition-all {{ $bookingTab === 'daily' ? 'bg-red-50 text-red-600 shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
            Daily Timeline Board
        </button>
        <button wire:click="setBookingTab('weekly')"
            class="flex-1 py-2 px-4 text-center text-sm font-bold rounded-lg transition-all {{ $bookingTab === 'weekly' ? 'bg-red-50 text-red-600 shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
            Weekly Roster Grid
        </button>
        <button wire:click="setBookingTab('hourly')"
            class="flex-1 py-2 px-4 text-center text-sm font-bold rounded-lg transition-all {{ $bookingTab === 'hourly' ? 'bg-red-50 text-red-600 shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
            Daily Hourly Grid
        </button>
    </div>

    <!-- Layout 1: Daily Timeline Board -->
    @if($bookingTab === 'daily')
    <!-- Calendar Controls & Barber Filter -->
    <div class="bg-white border border-neutral-200/80 rounded-xl p-4 mb-8 shadow-sm flex flex-col md:flex-row justify-between gap-4 items-center">
        <!-- Date Navigator -->
        <div class="flex items-center gap-2">
            <button wire:click="changeDate('prev')" class="p-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path>
                </svg>
            </button>
            <div class="px-4 py-2 bg-neutral-50 border border-neutral-200 rounded-lg text-sm font-bold text-neutral-800 flex items-center gap-2">
                <span>📅</span>
                <span>{{ date('D, d M Y', strtotime($filterDate)) }}</span>
            </div>
            <button wire:click="changeDate('next')" class="p-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path>
                </svg>
            </button>
            <button wire:click="changeDate('today')" class="text-xs font-bold text-neutral-500 hover:text-red-600 transition-colors px-2">
                Today
            </button>
        </div>

        <!-- Barber Filter Dropdown -->
        <div class="w-full md:w-64">
            <select wire:model.live="filterBarber"
                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                <option value="">All Barbers</option>
                @foreach($barbers as $barber)
                <option value="{{ $barber->id }}">{{ $barber->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <!-- Columns Timeline Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8 items-start">
        @forelse ($barbers as $barber)
        @php
        $dayOfWeek = date('w', strtotime($filterDate));
        $schedule = $barber->schedules->where('day_of_week', $dayOfWeek)->first();
        $barberBookings = $bookings->where('barber_id', $barber->id);
        @endphp
        <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm flex flex-col min-h-[350px]">

            <!-- Header -->
            <div class="p-4 bg-neutral-50 border-b border-neutral-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-red-50 border border-red-200 flex items-center justify-center font-bold text-sm text-red-600 uppercase">
                        {{ substr($barber->name, 0, 2) }}
                    </div>
                    <div>
                        <h3 class="font-bold text-neutral-900 leading-tight">{{ $barber->name }}</h3>
                        <span class="text-[10px] font-semibold text-neutral-400 block uppercase tracking-wide mt-0.5">{{ $barber->specialty ?? 'Stylist' }}</span>
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-between text-[11px] font-bold">
                    <span class="text-neutral-400 uppercase tracking-wider">Shift Hours</span>
                    @if($schedule && $schedule->is_working)
                    <span class="text-emerald-700 bg-emerald-50 px-2 py-0.5 border border-emerald-100 rounded-full">
                        🕒 {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                    </span>
                    @else
                    <span class="text-neutral-400 bg-neutral-100 px-2 py-0.5 border border-neutral-200 rounded-full">
                        Day Off
                    </span>
                    @endif
                </div>
            </div>

            <!-- Bookings -->
            <div class="p-4 flex-1 space-y-4 bg-neutral-50/10">
                @if(!$schedule || !$schedule->is_working)
                <div class="h-full flex flex-col items-center justify-center py-12 text-center">
                    <span class="text-2xl">💤</span>
                    <p class="text-xs font-bold text-neutral-400 mt-2 uppercase tracking-wide">Barber Off Duty</p>
                </div>
                @elseif($barberBookings->isEmpty())
                <div class="h-full flex flex-col items-center justify-center py-12 text-center border-2 border-dashed border-neutral-200 rounded-xl">
                    <span class="text-lg">📅</span>
                    <p class="text-xs font-bold text-neutral-400 mt-1">No bookings today</p>
                    <button wire:click="openQuickBook({{ $barber->id }}, '{{ $filterDate }}')" class="text-[10px] font-bold text-red-600 hover:text-red-700 transition-colors mt-2 uppercase tracking-wider">
                        + Quick Book
                    </button>
                </div>
                @else
                @foreach($barberBookings as $booking)
                <div class="bg-white border-2 border-neutral-200 rounded-xl p-3 shadow-sm hover:shadow-md transition-shadow relative" wire:key="card-{{ $booking->id }}">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-black text-neutral-900 bg-neutral-100 px-2 py-0.5 rounded border border-neutral-200">
                            🕒 {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}
                        </span>

                        @php
                        $statusColors = [
                        'booked' => 'bg-neutral-100 text-neutral-600 border-neutral-200',
                        'confirmed' => 'bg-blue-50 text-blue-700 border-blue-100',
                        'waiting' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'in_service' => 'bg-red-50 text-red-700 border-red-100 animate-pulse',
                        'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'cancelled' => 'bg-neutral-200 text-neutral-400 border-neutral-300 line-through',
                        'no_show' => 'bg-purple-50 text-purple-700 border-purple-100',
                        ];
                        $badgeColor = $statusColors[$booking->status->value] ?? $statusColors['booked'];
                        @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $badgeColor }} uppercase tracking-wider scale-90">
                            {{ $booking->status->value }}
                        </span>
                    </div>

                    <div class="font-bold text-neutral-900 text-sm">{{ $booking->customer->name }}</div>
                    <div class="text-[11px] text-neutral-500 font-semibold mt-0.5">📞 {{ $booking->customer->phone ?? 'no phone' }}</div>

                    <div class="mt-2 flex flex-wrap gap-1">
                        @foreach($booking->bookingServices as $bs)
                        <span class="bg-neutral-50 border border-neutral-200 text-neutral-600 text-[9px] font-bold px-1.5 py-0.2 rounded-md">
                            {{ $bs->service->name }} ({{ $bs->duration }}m)
                        </span>
                        @endforeach
                    </div>

                    @if($booking->notes)
                    <p class="text-[10px] italic text-neutral-400 mt-2 bg-neutral-50 border border-neutral-100 p-1.5 rounded">
                        Note: {{ $booking->notes }}
                    </p>
                    @endif

                    <div class="mt-3 pt-2 border-t border-neutral-100 space-y-2">
                        <!-- Status Select -->
                        <div>
                            <select wire:change="updateBookingStatus({{ $booking->id }}, $event.target.value)"
                                {{ in_array($booking->status->value, ['completed', 'cancelled']) ? 'disabled' : '' }}
                                class="w-full text-[10px] font-bold bg-neutral-50 border border-neutral-200 rounded px-1.5 py-1 text-neutral-600 focus:outline-none disabled:opacity-60 disabled:cursor-not-allowed">
                                <option value="">Change Status</option>
                                @foreach(App\Enums\BookingStatus::cases() as $st)
                                <option value="{{ $st->value }}" {{ $booking->status === $st ? 'selected' : '' }}>
                                    {{ ucfirst($st->value) }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Actions Row -->
                        <div class="flex items-center justify-between text-xs pt-0.5">
                            @if(in_array($booking->status->value, ['booked', 'confirmed', 'waiting', 'in_service']))
                            <a href="{{ route('pos.index', ['booking_id' => $booking->id]) }}" class="text-[10px] font-bold text-emerald-600 hover:text-emerald-700 transition-colors uppercase tracking-wider flex items-center gap-0.5">
                                💳 Pay
                            </a>
                            @else
                            <div></div> <!-- Empty spacer to maintain alignment -->
                            @endif

                            <div class="flex items-center gap-2">
                                @if(!in_array($booking->status->value, ['completed', 'cancelled']))
                                <button wire:click="edit({{ $booking->id }})" class="text-[10px] font-bold text-neutral-500 hover:text-neutral-950 transition-colors">
                                    Edit
                                </button>
                                <span class="text-neutral-300">|</span>
                                <button wire:click="destroy({{ $booking->id }})" wire:confirm="Are you sure you want to cancel this booking?" class="text-[10px] font-bold text-red-500 hover:text-red-700 transition-colors">
                                    Cancel
                                </button>
                                @else
                                <button wire:click="edit({{ $booking->id }})" class="text-[10px] font-bold text-neutral-500 hover:text-neutral-950 transition-colors">
                                    View Details
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white border border-neutral-200 rounded-xl p-12 text-center text-neutral-400 font-bold">
            No active barbers registered in system.
        </div>
        @endforelse
    </div>
    @endif

    <!-- Layout 2: Weekly Roster Grid -->
    @if($bookingTab === 'weekly')
    <!-- Weekly Navigator -->
    <div class="bg-white border border-neutral-200/80 rounded-xl p-4 mb-8 shadow-sm flex flex-col md:flex-row justify-between gap-4 items-center">
        <div class="flex items-center gap-2">
            <button wire:click="changeWeek('prev')" class="p-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path>
                </svg>
            </button>
            <div class="px-4 py-2 bg-neutral-50 border border-neutral-200 rounded-lg text-sm font-bold text-neutral-800 flex items-center gap-2 relative overflow-hidden">
                <span>📅 Week of:</span>
                <div class="relative flex items-center">
                    <input type="date" wire:model.live="filterWeekStart"
                        class="absolute inset-0 opacity-0 cursor-pointer w-full h-full">
                    <span class="text-red-600 hover:underline cursor-pointer flex items-center gap-1">
                        {{ date('d M Y', strtotime($weekDates[0])) }}
                        <svg class="w-3.5 h-3.5 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"></path>
                        </svg>
                    </span>
                </div>
                <span>to</span>
                <span class="text-red-600">{{ date('d M Y', strtotime($weekDates[6])) }}</span>
            </div>
            <button wire:click="changeWeek('next')" class="p-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path>
                </svg>
            </button>
            <button wire:click="changeWeek('today')" class="text-xs font-bold text-neutral-500 hover:text-red-600 transition-colors px-2">
                From Today
            </button>
        </div>
    </div>

    <!-- Grid Matrix: Barbers as rows, dates as columns -->
    <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4 min-w-[200px]">Staff Member</th>
                        @foreach($weekDates as $date)
                        @php $isToday = ($date === date('Y-m-d')); @endphp
                        <th class="px-4 py-4 text-center min-w-[120px] {{ $isToday ? 'bg-red-50/70 border-x border-red-100/70' : '' }}">
                            <div class="text-[10px] uppercase {{ $isToday ? 'text-red-600 font-black' : 'text-neutral-400' }} tracking-wider flex items-center justify-center gap-1">
                                {{ date('D', strtotime($date)) }}
                                @if($isToday)
                                <span class="bg-red-600 text-white text-[8px] font-black px-1.5 py-0.2 rounded scale-90 inline-block uppercase tracking-wide">TODAY</span>
                                @endif
                            </div>
                            <div class="text-xs font-black {{ $isToday ? 'text-red-700' : 'text-neutral-900' }} mt-0.5">{{ date('d M', strtotime($date)) }}</div>
                        </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                    @forelse ($barbers as $barber)
                    <tr class="hover:bg-neutral-50/10 transition-colors" wire:key="weekly-barber-{{ $barber->id }}">
                        <!-- Barber info -->
                        <td class="px-6 py-4">
                            <div class="font-bold text-neutral-900 leading-snug">{{ $barber->name }}</div>
                            <div class="text-xs text-neutral-400 font-semibold mt-0.5">📍 {{ $barber->branch->name }}</div>
                        </td>

                        <!-- Weekly cells -->
                        @foreach($weekDates as $date)
                        @php
                        $isToday = ($date === date('Y-m-d'));
                        $dayOfWeek = date('w', strtotime($date));
                        $schedule = $barber->schedules->where('day_of_week', $dayOfWeek)->first();
                        $dayBookings = $weeklyBookings->where('barber_id', $barber->id)->where('booking_date', $date);
                        @endphp
                        <td class="p-3 align-top min-h-[120px] {{ !$schedule || !$schedule->is_working ? 'bg-neutral-50/50' : '' }} {{ $isToday ? 'bg-red-50/20 border-x border-red-100/30' : '' }} border-l border-neutral-100">

                            <!-- Roster Check -->
                            @if(!$schedule || !$schedule->is_working)
                            <div class="text-center py-4 text-[10px] text-neutral-300 font-semibold uppercase tracking-wider select-none">
                                Off Duty
                            </div>
                            @else
                            <div class="space-y-2">
                                <!-- List of existing bookings -->
                                @foreach($dayBookings as $booking)
                                @php
                                $badgeColor = $statusColors[$booking->status->value] ?? $statusColors['booked'];
                                @endphp
                                <div class="relative group">
                                    <button wire:click="edit({{ $booking->id }})"
                                        class="w-full text-left p-2.5 rounded-xl border text-xs hover:shadow-sm transition-all hover:scale-[1.02] {{ $badgeColor }}">
                                        <div class="font-extrabold text-[9px] uppercase tracking-wide opacity-80">
                                            🕒 {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }}
                                        </div>
                                        <div class="font-bold truncate text-[11px] text-neutral-900 mt-0.5">
                                            {{ $booking->customer->name }}
                                        </div>
                                    </button>
                                    @if(in_array($booking->status->value, ['booked', 'confirmed', 'waiting', 'in_service']))
                                    <a href="{{ route('pos.index', ['booking_id' => $booking->id]) }}"
                                        class="absolute -top-1 -right-1 w-5 h-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full flex items-center justify-center text-[10px] shadow-sm border border-emerald-700 transition-transform active:scale-95 group-hover:scale-110"
                                        title="Quick Checkout / Pay">
                                        💳
                                    </a>
                                    @endif
                                </div>
                                @endforeach

                                <!-- Quick Add booking trigger -->
                                <button wire:click="openQuickBook({{ $barber->id }}, '{{ $date }}')"
                                    class="w-full py-1.5 border-2 border-dashed border-neutral-200 hover:border-red-600 text-neutral-400 hover:text-red-600 text-[10px] font-black uppercase tracking-wider rounded-lg transition-all flex items-center justify-center gap-1">
                                    <span>+</span> Book
                                </button>
                            </div>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                            No active barbers registered.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Layout 3: Daily Hourly Grid -->
    @if($bookingTab === 'hourly')
    <!-- Date Navigator -->
    <div class="bg-white border border-neutral-200/80 rounded-xl p-4 mb-8 shadow-sm flex flex-col md:flex-row justify-between gap-4 items-center">
        <!-- Date Navigator (uses filterDate, same as Daily Timeline) -->
        <div class="flex items-center gap-2">
            <button wire:click="changeDate('prev')" class="p-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"></path>
                </svg>
            </button>
            <div class="px-4 py-2 bg-neutral-50 border border-neutral-200 rounded-lg text-sm font-bold text-neutral-800 flex items-center gap-2">
                <span>📅</span>
                <span>{{ date('D, d M Y', strtotime($filterDate)) }}</span>
            </div>
            <button wire:click="changeDate('next')" class="p-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-neutral-600 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"></path>
                </svg>
            </button>
            <button wire:click="changeDate('today')" class="text-xs font-bold text-neutral-500 hover:text-red-600 transition-colors px-2">
                Today
            </button>
        </div>
    </div>

    @php
    // Generate 30-minute intervals from 08:00 to 21:00
    $timeSlots = [];
    $startTime = strtotime('08:00');
    $endTime = strtotime('21:00');
    for ($time = $startTime; $time < $endTime; $time +=30 * 60) {
        $timeSlots[]=[ 'start'=> date('H:i', $time),
        'end' => date('H:i', $time + 30 * 60),
        ];
        }
        $dayOfWeek = date('w', strtotime($filterDate));
        @endphp

        <!-- Hourly Scheduler Table (Barbers as rows, Time slots as columns) -->
        <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm w-full max-w-full">
            <div class="overflow-x-auto w-full max-w-full">
                <table class="text-left border-collapse w-[3800px] table-fixed">
                    <thead>
                        <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                            <th class="sticky left-0 z-20 bg-neutral-50 px-6 py-4 w-[160px] border-r border-neutral-200 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)]">Barbers</th>
                            @foreach($timeSlots as $slot)
                            <th class="px-3 py-4 text-center w-[140px] border-r border-neutral-100 font-mono text-neutral-800">
                                <div class="text-[10px] uppercase text-neutral-400 tracking-wider">🕒 Time</div>
                                <div class="text-xs font-black text-neutral-900 mt-0.5">{{ $slot['start'] }} - {{ $slot['end'] }}</div>
                            </th>
                            @endforeach
            </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100 text-xs">
                @foreach($barbers as $barber)
                @php
                $barberBookings = $bookings->where('barber_id', $barber->id);
                @endphp
                <tr class="hover:bg-neutral-50/10 transition-colors">
                    <!-- Barber Sticky Label -->
                    <td class="sticky left-0 z-10 bg-white border-r border-neutral-200 px-6 py-4 shadow-[2px_0_5px_-2px_rgba(0,0,0,0.05)] w-[160px]">
                        <div class="font-bold text-neutral-900 leading-snug truncate">{{ $barber->name }}</div>
                        <div class="text-xs text-neutral-400 font-semibold mt-0.5 truncate">📍 {{ $barber->branch->name }}</div>
                    </td>

                    <!-- Time Slot Cells -->
                    @foreach($timeSlots as $slot)
                    @php
                    // 1. Get schedule for this day
                    $schedule = $barber->schedules->where('day_of_week', $dayOfWeek)->first();
                    $isWorking = $schedule && $schedule->is_working;

                    // Check if this time slot is within shift hours
                    $inShift = false;
                    if ($isWorking) {
                    $slotStartStr = $slot['start'] . ':00';
                    $shiftStart = $schedule->start_time;
                    $shiftEnd = $schedule->end_time;
                    $inShift = ($slotStartStr >= $shiftStart && $slotStartStr < $shiftEnd);
                        }

                        // 2. Find booking starting at this slot
                        $startBooking=$barberBookings->first(fn($b) => substr($b->start_time, 0, 5) === $slot['start']);

                        // 3. Find booking in progress
                        $activeBooking = null;
                        if (!$startBooking) {
                        $activeBooking = $barberBookings->first(function($b) use ($slot) {
                        $bStart = substr($b->start_time, 0, 5);
                        $bEnd = substr($b->end_time, 0, 5);
                        return $slot['start'] >= $bStart && $slot['start'] < $bEnd;
                            });
                            }
                            @endphp

                            <td class="p-3 align-middle border-r border-neutral-100 w-[140px] {{ !$isWorking || !$inShift ? 'bg-neutral-50/50' : '' }}">
                            @if(!$isWorking || !$inShift)
                            <!-- Off Duty -->
                            <div class="text-center py-4 text-[10px] text-neutral-300 font-semibold uppercase tracking-wider select-none">
                                Off Duty
                            </div>
                            @elseif($startBooking)
                            <!-- Booking Card -->
                            @php
                            $badgeColor = $statusColors[$startBooking->status->value] ?? $statusColors['booked'];
                            @endphp
                            <div class="w-full relative group">
                                <button wire:click="edit({{ $startBooking->id }})"
                                    class="w-full text-left p-2.5 rounded-xl border text-xs hover:shadow-sm transition-all hover:scale-[1.02] {{ $badgeColor }}">
                                    <div class="font-extrabold text-[9px] uppercase tracking-wide opacity-80">
                                        🕒 {{ substr($startBooking->start_time, 0, 5) }} - {{ substr($startBooking->end_time, 0, 5) }}
                                    </div>
                                    <div class="font-bold truncate text-[11px] text-neutral-900 mt-0.5">
                                        {{ $startBooking->customer->name }}
                                    </div>
                                    <div class="text-[9px] text-neutral-600 truncate mt-0.5">
                                        ✂️ {{ $startBooking->bookingServices->first()->service->name ?? 'Haircut' }}
                                    </div>
                                </button>
                                @if(in_array($startBooking->status->value, ['booked', 'confirmed', 'waiting', 'in_service']))
                                <a href="{{ route('pos.index', ['booking_id' => $startBooking->id]) }}"
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full flex items-center justify-center text-[10px] shadow-sm border border-emerald-700 transition-transform active:scale-95 group-hover:scale-110"
                                    title="Quick Checkout">
                                    💳
                                </a>
                                @endif
                            </div>
                            @elseif($activeBooking)
                            <!-- In Progress Placeholder -->
                            <div class="w-full bg-neutral-50 border-2 border-dashed border-neutral-200 rounded-lg p-2 flex flex-col justify-center text-neutral-400 select-none">
                                <span class="text-[8px] uppercase font-bold tracking-wider opacity-60">In Progress</span>
                                <span class="font-bold text-neutral-600 text-[10px] truncate mt-0.5">{{ $activeBooking->customer->name }}</span>
                            </div>
                            @else
                            <!-- Empty slot: Quick Book button -->
                            <button wire:click="openQuickBookSlot({{ $barber->id }}, '{{ $filterDate }}', '{{ $slot['start'] }}')"
                                class="w-full py-1.5 border-2 border-dashed border-neutral-200 hover:border-red-600 text-neutral-400 hover:text-red-600 text-[10px] font-black uppercase tracking-wider rounded-lg transition-all flex items-center justify-center gap-1">
                                <span>+</span> Book
                            </button>
                            @endif
                            </td>
                            @endforeach
                </tr>
                @endforeach
            </tbody>
            </table>
        </div>
</div>
@endif

<div class="mt-8"></div>

<!-- Search & Paginated Bookings List (Bottom Summary Panel) -->
<div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
    <div class="px-6 py-4 border-b border-neutral-100 flex items-center justify-between flex-wrap gap-4">
        <h2 class="text-base font-bold text-neutral-950">Daily Booking Directory</h2>
        <div class="relative w-full sm:w-64">
            <input wire:model.live="search" type="text"
                class="w-full pl-9 pr-4 py-1.5 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-medium text-xs transition-all duration-150 bg-neutral-50/50"
                placeholder="Search by customer name, code...">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                    <th class="px-6 py-4">Booking No</th>
                    <th class="px-6 py-4">Customer</th>
                    <th class="px-6 py-4">Barber</th>
                    <th class="px-6 py-4">Time Slot</th>
                    <th class="px-6 py-4">Duration & Price</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                @forelse ($paginatedBookings as $b)
                <tr class="hover:bg-neutral-50/30 transition-colors" wire:key="table-row-{{ $b->id }}">
                    <td class="px-6 py-4 font-mono text-xs text-neutral-500">{{ $b->booking_no }}</td>
                    <td class="px-6 py-4 font-bold text-neutral-900">{{ $b->customer->name }}</td>
                    <td class="px-6 py-4">{{ $b->barber->name }}</td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-neutral-800">
                            {{ substr($b->start_time, 0, 5) }} - {{ substr($b->end_time, 0, 5) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-neutral-800 font-bold">Rp {{ number_format($b->bookingServices->sum('price'), 0, ',', '.') }}</div>
                        <div class="text-xs text-neutral-400">{{ $b->bookingServices->sum('duration') }} minutes</div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                        $badgeColor = $statusColors[$b->status->value] ?? 'bg-neutral-100 text-neutral-600 border-neutral-200';
                        @endphp
                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold border uppercase tracking-wider {{ $badgeColor }}">
                            {{ $b->status->value }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right space-x-2">
                        @if(in_array($b->status->value, ['booked', 'confirmed', 'waiting', 'in_service']))
                        <a href="{{ route('pos.index', ['booking_id' => $b->id]) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 transition-colors">
                            Checkout
                        </a>
                        <span class="text-neutral-300">|</span>
                        <button wire:click="edit({{ $b->id }})" class="text-xs font-bold text-neutral-600 hover:text-neutral-900 transition-colors">
                            Edit
                        </button>
                        <span class="text-neutral-300">|</span>
                        <button wire:click="destroy({{ $b->id }})" wire:confirm="Are you sure you want to cancel this booking?" class="text-xs font-bold text-red-500 hover:text-red-700 transition-colors">
                            Cancel
                        </button>
                        @else
                        <button wire:click="edit({{ $b->id }})" class="text-xs font-bold text-neutral-500 hover:text-neutral-700 transition-colors">
                            View Details
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                        No appointments registered for this filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($paginatedBookings->hasPages())
    <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/50">
        {{ $paginatedBookings->links() }}
    </div>
    @endif
</div>

<!-- Booking Form Modal (Create / Edit) -->
@if($isOpen)
<div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
    <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-4xl w-full overflow-hidden transform transition-all duration-200">

        <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-neutral-950">
                {{ $isEditMode ? 'Modify Appointment Details' : 'Book New Appointment' }}
            </h3>
            <button wire:click="closeModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form wire:submit="save" class="p-6 space-y-6 max-h-[80vh] overflow-y-auto">
            @csrf

            @if($isEditMode && in_array($status, ['completed', 'cancelled']))
            <div class="bg-amber-50 border border-amber-200 text-amber-800 text-xs p-3 rounded-lg flex items-start gap-2 shadow-sm">
                <span class="text-sm">🔒</span>
                <div>
                    <span class="font-bold text-neutral-900">This appointment is locked ({{ strtoupper($status) }}).</span>
                    <p class="text-neutral-600 mt-0.5 font-medium">Details cannot be modified as payment has already been processed or the booking is cancelled.</p>
                </div>
            </div>
            @endif

            <!-- Alert messages inside modal -->
            @if (session()->has('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 rounded-lg flex items-center justify-between shadow-sm">
                <span class="font-semibold text-xs">{{ session('error') }}</span>
                <button type="button" class="text-red-500 hover:text-red-700" onclick="this.parentElement.remove()">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
            @endif

            @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 text-xs p-3 rounded-lg flex items-start gap-2">
                <span class="text-sm">⚠️</span>
                <div>
                    <span class="font-bold text-neutral-905">Please correct the following errors:</span>
                    <ul class="list-disc list-inside mt-1 space-y-0.5 text-neutral-600">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left Column: Details -->
                <div class="space-y-4">
                    <!-- Select Client Searchable Dropdown / Quick Add Client -->
                    <div>
                        <div class="flex justify-between items-center mb-1.5">
                            <label class="block text-xs font-bold text-neutral-600 uppercase tracking-wider">Select Client</label>
                            @if(!$isEditMode)
                            <button type="button" wire:click="toggleQuickCustomerForm" class="text-[10px] text-red-600 hover:text-red-700 font-bold uppercase tracking-wider">
                                {{ $showQuickCustomerForm ? '← Back to Search' : '+ Quick Add Client' }}
                            </button>
                            @endif
                        </div>

                        @if($showQuickCustomerForm && !$isEditMode)
                        <!-- Inline Quick Customer Form -->
                        <div class="bg-neutral-50/50 border border-neutral-200/60 rounded-xl p-3.5 space-y-3">
                            <div class="text-[10px] font-bold text-neutral-500 uppercase tracking-wider">Quick Register Client</div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label for="new_customer_name" class="block text-[10px] font-bold text-neutral-600 uppercase tracking-wider mb-1">Name *</label>
                                    <input type="text" id="new_customer_name" wire:model="newCustomerName" required
                                        class="w-full px-2.5 py-1.5 rounded-lg border border-neutral-200 text-xs font-medium focus:border-red-500 focus:ring-1 focus:ring-red-500 bg-white">
                                    @error('newCustomerName') <span class="text-red-600 text-[10px] font-semibold mt-0.5 block">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label for="new_customer_phone" class="block text-[10px] font-bold text-neutral-600 uppercase tracking-wider mb-1">Phone</label>
                                    <input type="text" id="new_customer_phone" wire:model="newCustomerPhone"
                                        class="w-full px-2.5 py-1.5 rounded-lg border border-neutral-200 text-xs font-medium focus:border-red-500 focus:ring-1 focus:ring-red-500 bg-white">
                                    @error('newCustomerPhone') <span class="text-red-600 text-[10px] font-semibold mt-0.5 block">{{ $message }}</span> @enderror
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 pt-2 border-t border-neutral-100">
                                <button type="button" wire:click="toggleQuickCustomerForm" class="px-2.5 py-1 border border-neutral-200 hover:bg-neutral-50 rounded-md text-[10px] font-bold text-neutral-600 transition-colors">
                                    Cancel
                                </button>
                                <button type="button" wire:click="saveQuickCustomer" class="px-2.5 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-[10px] font-bold transition-colors">
                                    Save & Select
                                </button>
                            </div>
                        </div>
                        @else
                        <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                            <div class="relative">
                                <input
                                    type="text"
                                    id="customer_search"
                                    wire:model.live.debounce.250ms="customerSearch"
                                    @focus="open = true"
                                    placeholder="Search client by name or phone..."
                                    class="w-full pl-9 pr-10 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                                @if($customer_id || $customerSearch)
                                <button type="button" wire:click="$set('customer_id', null); $set('customerSearch', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                                @endif
                            </div>

                            @if($customer_id)
                            @php $selectedCust = $customers->firstWhere('id', $customer_id); @endphp
                            @if($selectedCust)
                            <div class="mt-2 p-2 bg-emerald-50 border border-emerald-200 rounded-lg flex items-center justify-between text-xs font-semibold text-emerald-800">
                                <span>Selected Client: <strong>{{ $selectedCust->name }}</strong> ({{ $selectedCust->phone ?? 'No phone' }})</span>
                            </div>
                            @endif
                            @endif

                            <div x-show="open" class="absolute z-10 w-full mt-1 bg-white border border-neutral-200 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                                @forelse($customers as $c)
                                <button type="button"
                                    wire:click="$set('customer_id', {{ $c->id }}); $set('customerSearch', '{{ addslashes($c->name) }}');"
                                    @click="open = false"
                                    class="w-full text-left px-4 py-2.5 hover:bg-neutral-50 text-xs border-b border-neutral-100 last:border-0 flex justify-between items-center transition-colors">
                                    <span class="font-bold text-neutral-800">{{ $c->name }}</span>
                                    <span class="text-[10px] text-neutral-400 font-semibold">{{ $c->phone ?? 'No phone' }}</span>
                                </button>
                                @empty
                                <div class="px-4 py-3 text-xs text-neutral-500 text-center font-semibold">No clients found</div>
                                @endforelse
                            </div>
                            @error('customer_id') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        @endif
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="booking_date" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Appointment Date</label>
                            <input wire:model.live="booking_date" type="date" id="booking_date" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @error('booking_date') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="barber_id" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Select Barber</label>
                            <select wire:model.live="barber_id" id="barber_id" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <option value="">Choose Barber</option>
                                @foreach($barbers as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                            @error('barber_id') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    @if($isEditMode)
                    <div>
                        <label for="status" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Booking Status</label>
                        <select wire:model="status" id="status" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @foreach(App\Enums\BookingStatus::cases() as $st)
                            <option value="{{ $st->value }}">{{ ucfirst($st->value) }}</option>
                            @endforeach
                        </select>
                        @error('status') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    @endif

                    <div>
                        <label for="notes" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Staff Notes (Optional)</label>
                        <textarea wire:model="notes" id="notes" rows="3"
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="Add styling notes or specific instructions..."></textarea>
                        @error('notes') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Right Column: Services & Slots -->
                <div class="space-y-4">
                    <!-- Select Services -->
                    <div>
                        <label class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Select Services</label>
                        <div class="relative mb-2">
                            <input
                                type="text"
                                wire:model.live.debounce.250ms="serviceSearch"
                                placeholder="Filter services by name..."
                                class="w-full pl-9 pr-10 py-1.5 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-xs font-medium bg-neutral-50/50">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            @if($serviceSearch)
                            <button type="button" wire:click="$set('serviceSearch', '')" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-neutral-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            @endif
                        </div>
                        <div class="grid grid-cols-1 gap-2 bg-neutral-50/60 p-3 rounded-lg border border-neutral-100 max-h-[160px] overflow-y-auto">
                            @forelse($services as $service)
                            <div class="flex items-start gap-2.5">
                                <input wire:model.live="selectedServices" type="checkbox" value="{{ $service->id }}" id="service-{{ $service->id }}"
                                    class="w-4 h-4 rounded text-red-600 focus:ring-red-500 border-neutral-300 mt-0.5">
                                <label for="service-{{ $service->id }}" class="text-xs font-bold text-neutral-800 cursor-pointer select-none">
                                    {{ $service->name }}
                                    <span class="text-[10px] text-neutral-400 block font-semibold mt-0.5">
                                        Rp {{ number_format($service->price, 0, ',', '.') }} &bull; {{ $service->duration }}m
                                    </span>
                                </label>
                            </div>
                            @empty
                            <div class="text-center py-4 text-neutral-400 text-xs font-semibold">No services match search query</div>
                            @endforelse
                        </div>
                        @error('selectedServices') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    @if($totalDuration > 0)
                    <div class="grid grid-cols-2 gap-4 bg-red-50/40 p-3 rounded-lg border border-red-100 text-neutral-800 text-xs font-bold">
                        <div>
                            <span class="text-neutral-400 block uppercase tracking-wide text-[9px] mb-0.5">Total Duration</span>
                            <span class="text-sm font-black text-red-700">{{ $totalDuration }} minutes</span>
                        </div>
                        <div>
                            <span class="text-neutral-400 block uppercase tracking-wide text-[9px] mb-0.5">Est. Total Price</span>
                            <span class="text-sm font-black text-red-700">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    @endif

                    <div>
                        <label class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Choose Available Time Slot</label>
                        @if(empty($barber_id) || empty($booking_date) || $totalDuration == 0)
                        <div class="text-center py-4 bg-neutral-50 border border-neutral-200/80 text-neutral-400 text-xs font-semibold rounded-lg">
                            Select Date, Barber, and Services first to load open slots
                        </div>
                        @elseif(empty($availableSlots))
                        <div class="text-center py-4 bg-red-50 border border-red-200/80 text-red-600 text-xs font-semibold rounded-lg">
                            ⚠️ No slots available for this barber on this day
                        </div>
                        @else
                        <div class="grid grid-cols-3 gap-2 max-h-[160px] overflow-y-auto bg-neutral-50/50 p-2.5 rounded-lg border border-neutral-100">
                            @foreach($availableSlots as $slot)
                            <button type="button" wire:click="$set('start_time', '{{ $slot }}')"
                                class="py-2 text-center text-xs font-bold rounded-lg border transition-all hover:scale-[1.02] {{ $start_time === $slot ? 'bg-red-600 border-red-700 text-white shadow-sm' : 'bg-white hover:bg-neutral-50 border-neutral-200 text-neutral-700' }}">
                                {{ $slot }}
                            </button>
                            @endforeach
                        </div>
                        @error('start_time') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                        @endif
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                <button type="button" wire:click="closeModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                    Cancel
                </button>
                @if(!($isEditMode && in_array($status, ['completed', 'cancelled'])))
                <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors"
                    {{ empty($start_time) ? 'disabled' : '' }}>
                    Confirm Booking
                </button>
                @endif
            </div>
        </form>
    </div>
</div>
@endif

<!-- Quick Checkout Modal -->
@if($isCheckoutOpen)
<div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
    <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-200">
        <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
            <h3 class="text-base font-bold text-neutral-950 flex items-center gap-1.5">
                <span>💳 Quick Checkout</span>
            </h3>
            <button wire:click="resetCheckout" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form wire:submit.prevent="submitCheckout" class="p-6 space-y-4">
            <!-- Client & Barber info summary -->
            <div class="bg-neutral-50 border border-neutral-100 rounded-xl p-3.5 space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-neutral-400 font-bold uppercase tracking-wider">Client</span>
                    <span class="font-extrabold text-neutral-800">{{ $checkoutClientName }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-neutral-400 font-bold uppercase tracking-wider">Barber</span>
                    <span class="font-extrabold text-neutral-800">{{ $checkoutBarberName }}</span>
                </div>
            </div>

            <!-- Services & Summary -->
            <div class="space-y-1.5">
                <label class="block text-xs font-bold text-neutral-600 uppercase tracking-wider">Services Booked</label>
                <div class="bg-neutral-50/50 border border-neutral-100 rounded-xl p-3 space-y-2 max-h-32 overflow-y-auto">
                    @foreach($checkoutServices as $serv)
                    <div class="flex justify-between items-center text-xs">
                        <span class="font-bold text-neutral-800">{{ $serv['name'] }}</span>
                        <span class="text-neutral-500 font-semibold">Rp {{ number_format($serv['price'], 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Grand Total -->
            <div class="flex justify-between items-center bg-red-50/60 p-3.5 rounded-xl border border-red-100/50 font-black">
                <span class="text-red-800 text-xs uppercase tracking-wider">Amount Due</span>
                <span class="text-red-700 text-lg">Rp {{ number_format($checkoutGrandTotal, 0, ',', '.') }}</span>
            </div>

            <!-- Payment Method Selection -->
            <div>
                <label for="checkout_payment_method" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Payment Method</label>
                <select wire:model.live="checkoutPaymentMethod" id="checkout_payment_method" required
                    class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                    @foreach(App\Enums\PaymentMethod::cases() as $pm)
                    <option value="{{ $pm->value }}">{{ strtoupper($pm->value) }}</option>
                    @endforeach
                </select>
                @error('checkoutPaymentMethod') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
            </div>

            <!-- Cash Paid (Only if cash payment) -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="checkout_amount_paid" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Amount Paid (Rp)</label>
                    <input type="number" id="checkout_amount_paid" wire:model.live="checkoutAmountPaid" required
                        class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                    @error('checkoutAmountPaid') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Change Due</label>
                    <div class="px-3 py-2 bg-neutral-100 border border-neutral-200 rounded-lg text-sm font-extrabold text-neutral-700 min-h-[38px] flex items-center">
                        Rp {{ number_format($checkoutChange, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            <!-- Reference Number (Optional for card/e-wallet/qris) -->
            @if($checkoutPaymentMethod !== 'cash')
            <div>
                <label for="checkout_reference_no" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Reference No / Tx ID (Optional)</label>
                <input type="text" id="checkout_reference_no" wire:model="checkoutReferenceNo"
                    placeholder="e.g. Card Auth Code, QRIS Ref No"
                    class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                @error('checkoutReferenceNo') <span class="text-red-600 text-xs font-semibold mt-1 block">{{ $message }}</span> @enderror
            </div>
            @endif

            <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                <button type="button" wire:click="resetCheckout" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                    Cancel
                </button>
                <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                    Confirm Payment
                </button>
            </div>
        </form>
    </div>
</div>
@endif
</div>