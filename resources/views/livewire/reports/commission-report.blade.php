<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border border-neutral-200/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-neutral-450 uppercase tracking-widest block">Total Commission</span>
                <span class="text-2xl font-black text-neutral-900 mt-1 block">
                    Rp {{ number_format(collect($commissions)->sum('total_commission'), 0, ',', '.') }}
                </span>
            </div>
            <div class="w-12 h-12 bg-red-50 border border-red-100 rounded-xl flex items-center justify-center text-xl text-red-650">
                💰
            </div>
        </div>

        <div class="bg-white border border-neutral-200/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-neutral-450 uppercase tracking-widest block">Barbers Earning</span>
                <span class="text-2xl font-black text-neutral-900 mt-1 block">
                    {{ collect($commissions)->where('total_commission', '>', 0)->count() }} / {{ count($commissions) }}
                </span>
            </div>
            <div class="w-12 h-12 bg-neutral-50 border border-neutral-100 rounded-xl flex items-center justify-center text-xl text-neutral-500">
                💈
            </div>
        </div>

        <div class="bg-white border border-neutral-200/80 rounded-xl p-5 shadow-sm flex items-center justify-between">
            <div>
                <span class="text-xs font-bold text-neutral-450 uppercase tracking-widest block">Total Services Sold</span>
                <span class="text-2xl font-black text-neutral-900 mt-1 block">
                    {{ collect($commissions)->flatMap(fn($b) => $b['transactions'])->sum('qty') }} items
                </span>
            </div>
            <div class="w-12 h-12 bg-neutral-50 border border-neutral-100 rounded-xl flex items-center justify-center text-xl text-neutral-500">
                💇‍♂️
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <!-- Barbers List -->
        <div class="lg:col-span-1 bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
            <div class="px-5 py-4 bg-neutral-50 border-b border-neutral-150/60 text-neutral-800 font-bold text-xs tracking-wider uppercase">
                Barbers Overview
            </div>
            <div class="divide-y divide-neutral-100">
                @forelse($commissions as $barber)
                    <button wire:click="$set('selectedBarberId', {{ $barber['barber_id'] }})"
                        class="w-full text-left p-4 hover:bg-neutral-55/40 transition-colors flex items-center justify-between border-none focus:outline-none {{ $selectedBarberId === $barber['barber_id'] ? 'bg-red-50 hover:bg-red-50/80 border-r-4 border-red-600' : '' }}">
                        <div>
                            <div class="font-extrabold text-neutral-900 text-sm leading-snug">{{ $barber['barber_name'] }}</div>
                            <div class="text-[10px] text-neutral-400 font-mono mt-0.5">{{ $barber['employee_code'] }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-neutral-900 text-xs">Rp {{ number_format($barber['total_commission'], 0, ',', '.') }}</div>
                            <div class="text-[9px] text-neutral-400 font-semibold mt-0.5">{{ count($barber['transactions']) }} txs</div>
                        </div>
                    </button>
                @empty
                    <div class="p-8 text-center text-neutral-400 font-semibold text-xs">No active barbers found.</div>
                @endforelse
            </div>
        </div>

        <!-- Breakdown Details -->
        <div class="lg:col-span-2 bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm min-h-[300px]">
            @if($selectedBarber)
                <div class="px-5 py-4 bg-neutral-50 border-b border-neutral-150/60 text-neutral-800 font-bold text-xs tracking-wider uppercase flex justify-between items-center">
                    <span>Breakdown: {{ $selectedBarber['barber_name'] }}</span>
                    <span class="bg-red-50 border border-red-100 text-red-650 text-[10px] font-black px-2 py-0.5 rounded-full">
                        Rp {{ number_format($selectedBarber['total_commission'], 0, ',', '.') }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-neutral-600 border-collapse table-auto">
                        <thead>
                            <tr class="border-b border-neutral-200 bg-neutral-50/50 font-bold uppercase tracking-wider text-neutral-800 text-[10px]">
                                <th class="p-4">Invoice</th>
                                <th class="p-4">Date</th>
                                <th class="p-4">Service</th>
                                <th class="p-4">Subtotal</th>
                                <th class="p-4 text-right">Commission Earned</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100 font-medium">
                            @forelse($selectedBarber['transactions'] as $tx)
                                <tr class="hover:bg-neutral-50/30 transition-colors">
                                    <td class="p-4 font-mono font-bold text-neutral-900">{{ $tx['invoice_no'] }}</td>
                                    <td class="p-4 text-neutral-400 font-normal">
                                        {{ \Carbon\Carbon::parse($tx['paid_at'])->format('d M Y H:i') }}
                                    </td>
                                    <td class="p-4">
                                        <div class="text-neutral-900 font-bold leading-snug">{{ $tx['service_name'] }}</div>
                                        <div class="text-[10px] text-neutral-400 font-normal mt-0.5">
                                            {{ $tx['qty'] }}x Rp {{ number_format($tx['price'], 0, ',', '.') }}
                                            @if($tx['discount'] > 0)
                                                (Disc: -Rp {{ number_format($tx['discount'], 0, ',', '.') }})
                                            @endif
                                        </div>
                                    </td>
                                    <td class="p-4 text-neutral-900 font-bold">
                                        Rp {{ number_format($tx['subtotal'], 0, ',', '.') }}
                                    </td>
                                    <td class="p-4 text-right font-black text-red-655">
                                        Rp {{ number_format($tx['commission_earned'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-12 text-neutral-400 font-semibold">
                                        No commission transactions found for this barber within the date range.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center p-12 text-center text-neutral-400 h-full min-h-[300px]">
                    <span class="text-3xl mb-2">👈</span>
                    <span class="font-extrabold text-sm text-neutral-850">Select a barber on the left</span>
                    <span class="text-xs text-neutral-450 mt-1 font-medium">to inspect their detailed commission transactions.</span>
                </div>
            @endif
        </div>
    </div>
</div>
