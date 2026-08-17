<div class="space-y-6">
    <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
        <h3 class="text-base font-bold text-neutral-900 border-b border-neutral-100 pb-4 mb-6">
            💇‍♂️ Service Sales Performance Audit
        </h3>
        
        @if(empty($topServices))
            <div class="py-12 text-center text-neutral-405 font-medium text-sm">
                No service sales recorded in this date range.
            </div>
        @else
            @php
                $maxServiceQty = collect($topServices)->max('qty') ?: 1;
            @endphp
            <div class="space-y-6">
                @foreach($topServices as $service)
                    @php
                        $serviceWidth = min(100, max(5, ($service['qty'] / $maxServiceQty) * 100));
                    @endphp
                    <div>
                        <div class="flex justify-between items-center text-xs mb-2 font-medium">
                            <div>
                                <span class="text-sm font-bold text-neutral-900">{{ $service['name'] }}</span>
                                <span class="text-[10px] text-neutral-450 ml-2">Total revenue: Rp {{ number_format($service['revenue'], 0, ',', '.') }}</span>
                            </div>
                            <span class="font-extrabold text-neutral-900 text-sm">{{ $service['qty'] }} sales</span>
                        </div>
                        <div class="w-full bg-neutral-50 rounded-full h-2.5 shadow-inner">
                            <div class="bg-gradient-to-r from-red-500 to-rose-600 h-full rounded-full transition-all duration-300" style="width: {{ $serviceWidth }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
