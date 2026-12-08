<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start w-full max-w-full">
    <!-- Left Column: Catalog Selector & search (2/3 width) -->
    <div class="lg:col-span-2 space-y-6 lg:max-h-[calc(100vh-140px)] lg:overflow-y-auto lg:pr-3">
        <!-- Tab Control & Search Catalog Bar -->
        <div class="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-sm space-y-4">
            <!-- Catalog Tab toggles -->
            <div class="flex border border-neutral-200 p-1 rounded-xl bg-neutral-50/50 w-full">
                <button wire:click="$set('catalogTab', 'services')"
                    class="flex-1 py-1.5 px-3 text-center text-xs font-bold rounded-lg transition-all {{ $catalogTab === 'services' ? 'bg-red-600 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
                    ✂️ Services
                </button>
                <button wire:click="$set('catalogTab', 'products')"
                    class="flex-1 py-1.5 px-3 text-center text-xs font-bold rounded-lg transition-all {{ $catalogTab === 'products' ? 'bg-red-600 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
                    📦 Retail Products
                </button>
                <button wire:click="$set('catalogTab', 'history')"
                    class="flex-1 py-1.5 px-3 text-center text-xs font-bold rounded-lg transition-all {{ $catalogTab === 'history' ? 'bg-red-600 text-white shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
                    📄 Sales History
                </button>
            </div>

            <!-- Catalog Search Input (Full Width & Aligned Below) -->
            @if($catalogTab === 'services' || $catalogTab === 'products')
                <div class="relative w-full">
                    <input 
                        @if($catalogTab === 'services')
                            wire:model.live="searchService"
                            placeholder="Search service by name..."
                        @elseif($catalogTab === 'products')
                            wire:model.live="searchProduct"
                            placeholder="Search product by name, SKU..."
                        @endif
                        type="text"
                        class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-semibold text-xs bg-neutral-50/30"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-neutral-450" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>
            @endif

            <!-- Error banner for cart errors -->
            @if (session()->has('cart_error'))
            <div class="bg-amber-50 border border-amber-200 text-amber-700 text-xs px-4 py-2.5 rounded-lg flex items-center justify-between font-bold shadow-sm">
                <span>⚠️ {{ session('cart_error') }}</span>
                <button type="button" class="text-amber-500 hover:text-amber-700" onclick="this.parentElement.remove()">
                    &times;
                </button>
            </div>
            @endif
        </div>

        <!-- Catalog Lists -->
        @if($catalogTab === 'services')
            <!-- Services list -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($services as $serv)
                    <div wire:click="addToCart('service', {{ $serv->id }})"
                        class="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-sm hover:shadow transition-all hover:scale-[1.01] flex flex-col justify-between cursor-pointer active:scale-[0.99] select-none">
                        <div>
                            <div class="flex justify-between items-start gap-2">
                                <h4 class="font-extrabold text-neutral-900 text-sm leading-snug">{{ $serv->name }}</h4>
                                <span class="bg-red-50 text-red-650 border border-red-100 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full whitespace-nowrap">
                                    {{ $serv->category->name ?? 'General' }}
                                </span>
                            </div>
                            <p class="text-neutral-400 text-xs mt-1 leading-snug truncate">{{ $serv->description ?? 'No description.' }}</p>
                            <div class="text-[10px] text-neutral-400 font-semibold mt-1">🕒 Duration: {{ $serv->duration }} minutes</div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-neutral-100 flex items-center justify-between">
                            <span class="font-black text-neutral-900 text-sm">Rp {{ number_format($serv->price, 0, ',', '.') }}</span>
                            <button type="button"
                                class="px-3 py-1.5 bg-neutral-900 hover:bg-neutral-800 text-white font-bold text-xs rounded-lg transition-all flex items-center gap-1">
                                Add +
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-neutral-200 rounded-xl p-12 text-center text-neutral-400 font-semibold">
                        No services registered matching your search criteria.
                    </div>
                @endforelse
            </div>
        @elseif($catalogTab === 'products')
            <!-- Products list -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @forelse($products as $prod)
                    <div @if($prod->stock > 0) wire:click="addToCart('product', {{ $prod->id }})" @endif
                        class="bg-white border border-neutral-200/80 rounded-xl p-4 shadow-sm hover:shadow transition-all hover:scale-[1.01] flex flex-col justify-between {{ $prod->stock > 0 ? 'cursor-pointer active:scale-[0.99] select-none' : 'opacity-60 cursor-not-allowed' }}">
                        <div>
                            <div class="flex justify-between items-start gap-2">
                                <div>
                                    <h4 class="font-extrabold text-neutral-900 text-sm leading-snug">{{ $prod->name }}</h4>
                                    <span class="text-[9px] font-mono font-semibold text-neutral-400 uppercase tracking-wider block mt-0.5">SKU: {{ $prod->sku }}</span>
                                </div>
                                <span class="bg-neutral-150/70 border border-neutral-200 text-neutral-600 text-[10px] font-bold uppercase px-2 py-0.5 rounded-full whitespace-nowrap">
                                    {{ $prod->category->name ?? 'General' }}
                                </span>
                            </div>

                            <div class="mt-3 flex gap-2">
                                @if($prod->stock <= 0)
                                    <span class="bg-red-100 text-red-700 text-[9px] font-bold px-2 py-0.5 rounded-md border border-red-200">OUT OF STOCK</span>
                                @elseif($prod->stock <= $prod->minimum_stock)
                                    <span class="bg-amber-100 text-amber-700 text-[9px] font-bold px-2 py-0.5 rounded-md border border-amber-200">LOW STOCK ({{ $prod->stock }})</span>
                                @else
                                    <span class="bg-emerald-150/70 text-emerald-800 text-[9px] font-bold px-2 py-0.5 rounded-md border border-emerald-250/50">IN STOCK ({{ $prod->stock }} units)</span>
                                @endif
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-t border-neutral-100 flex items-center justify-between">
                            <span class="font-black text-neutral-900 text-sm">Rp {{ number_format($prod->selling_price, 0, ',', '.') }}</span>
                            <button type="button"
                                {{ $prod->stock <= 0 ? 'disabled' : '' }}
                                class="px-3 py-1.5 bg-neutral-900 hover:bg-neutral-800 disabled:bg-neutral-150 disabled:text-neutral-400 text-white font-bold text-xs rounded-lg transition-all flex items-center gap-1 disabled:cursor-not-allowed">
                                Add +
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white border border-neutral-200 rounded-xl p-12 text-center text-neutral-400 font-semibold">
                        No retail products registered matching your search criteria.
                    </div>
                @endforelse
            </div>
        @else
            <!-- Sales History List -->
            <div class="bg-white border border-neutral-200/80 rounded-xl p-5 shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-neutral-600 border-collapse table-auto">
                        <thead>
                            <tr class="border-b border-neutral-100 font-bold uppercase tracking-wider text-neutral-450 text-[10px]">
                                <th class="pb-3">Invoice No</th>
                                <th class="pb-3">Client</th>
                                <th class="pb-3">Cashier</th>
                                <th class="pb-3">Paid Date</th>
                                <th class="pb-3">Total Amount</th>
                                <th class="pb-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-50 font-medium">
                            @forelse($historySales as $sale)
                                <tr class="hover:bg-neutral-50/50 transition-colors">
                                    <td class="py-3 font-mono font-bold text-neutral-900">{{ $sale->invoice_no }}</td>
                                    <td class="py-3 text-neutral-800">{{ $sale->customer->name ?? 'Walk-in' }}</td>
                                    <td class="py-3 text-neutral-500">{{ $sale->cashier->name }}</td>
                                    <td class="py-3 text-neutral-400">{{ $sale->paid_at->format('d M Y H:i') }}</td>
                                    <td class="py-3 font-bold text-neutral-900">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right space-x-2">
                                        <button type="button" wire:click="editInvoice({{ $sale->id }})"
                                            class="px-2.5 py-1 bg-white border border-neutral-250 hover:bg-neutral-50 font-bold text-[10px] text-neutral-700 rounded-md transition-colors">
                                            Edit
                                        </button>
                                        <a href="{{ route('sales.receipt', ['id' => $sale->id]) }}" target="_blank"
                                            class="inline-block px-2.5 py-1 bg-red-600 hover:bg-red-750 font-bold text-[10px] text-white rounded-md transition-colors">
                                            Reprint
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-8 text-neutral-400 font-semibold">
                                        No invoice records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>

    <!-- Right Column: Checkout Billing cart (1/3 width) -->
    <div class="space-y-6 lg:sticky lg:top-0 lg:max-h-[calc(100vh-140px)] lg:overflow-y-auto lg:pr-1">
        <form wire:submit="submitCheckout" class="bg-white border border-neutral-200/80 rounded-xl p-5 shadow-sm space-y-6">
            @csrf

            <!-- Associated Booking Warning Banner -->
            @if($associatedBookingId && !$isEditMode)
                <div class="bg-blue-50/80 border border-blue-200 rounded-xl p-3.5 flex flex-col gap-1.5 shadow-sm">
                    <div class="flex items-center justify-between text-xs font-black text-blue-850 uppercase tracking-wide">
                        <span>📅 Linked Booking Checkout</span>
                        <span class="font-mono text-[9px] text-blue-600 font-bold bg-white px-2 py-0.5 rounded border border-blue-150">{{ $associatedBookingNo }}</span>
                    </div>
                    <p class="text-[9px] text-blue-600 font-semibold leading-normal">Loaded from appointment schedule. You can add extra retail products or additional services to this checkout cart.</p>
                    <button type="button" wire:click="cancelEdit" class="text-left text-[9px] text-red-600 hover:text-red-750 hover:underline font-bold uppercase tracking-wider mt-1">
                        Unlink Booking &times;
                    </button>
                </div>
            @endif

            <!-- Edit Mode Warning Banner -->
            @if($isEditMode)
                <div class="bg-amber-50/80 border border-amber-200 rounded-xl p-3.5 flex flex-col gap-1.5 shadow-sm">
                    <div class="flex items-center justify-between text-xs font-black text-amber-850 uppercase tracking-wide">
                        <span>⚠️ Editing Invoice</span>
                        <span class="font-mono text-[9px] text-amber-600 font-bold bg-white px-2 py-0.5 rounded border border-amber-150">{{ $editingInvoiceNo }}</span>
                    </div>
                    <p class="text-[9px] text-amber-600 font-semibold leading-normal">You are modifying an existing transaction. Saving will recalculate payments and adjust product stock levels automatically.</p>
                    <button type="button" wire:click="cancelEdit" class="text-left text-[9px] text-red-650 hover:text-red-755 hover:underline font-bold uppercase tracking-wider mt-1">
                        Cancel Editing &times;
                    </button>
                </div>
            @endif

            <!-- Client & Barber Selectors -->
            <div class="space-y-4">
                <h3 class="text-base font-extrabold text-neutral-950 pb-2 border-b border-neutral-100">Checkout Details</h3>
                
                <!-- Barber Assignment -->
                <div>
                    <label for="pos_barber_id" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Assigned Barber *</label>
                    <select id="pos_barber_id" wire:model.live="selectedBarberId" required
                        class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-xs font-medium bg-neutral-50/50">
                        <option value="">-- Choose Barber --</option>
                        @foreach($barbers as $barber)
                            <option value="{{ $barber->id }}">{{ $barber->name }} ({{ $barber->branch->name }})</option>
                        @endforeach
                    </select>
                    @error('selectedBarberId') <span class="text-red-600 text-[10px] font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Customer Search input -->
                <div class="relative">
                    <div class="flex justify-between items-center mb-1.5">
                        <label class="block text-xs font-bold text-neutral-600 uppercase tracking-wider">Select Client</label>
                        @if($selectedCustomerId)
                            <button type="button" wire:click="deselectCustomer" class="text-[10px] text-red-600 hover:text-red-700 font-bold uppercase tracking-wider">
                                &times; Deselect
                            </button>
                        @endif
                    </div>
                    
                    <input type="text" wire:model.live="searchCustomer"
                        {{ $selectedCustomerId ? 'readonly' : '' }}
                        placeholder="Search name/phone or leave for Walk-in..."
                        class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-xs font-medium bg-neutral-50/50 readonly:bg-neutral-100 readonly:font-bold">
                    
                    <!-- Search suggestion lists -->
                    @if(!empty($customers))
                        <div class="absolute z-10 w-full bg-white border border-neutral-200 rounded-lg shadow-lg mt-1 overflow-hidden divide-y divide-neutral-100">
                            @foreach($customers as $cust)
                                <button type="button" wire:click="selectCustomer({{ $cust->id }})"
                                    class="w-full text-left px-4 py-2 hover:bg-neutral-50 text-xs flex justify-between items-center transition-colors">
                                    <span class="font-bold text-neutral-800">{{ $cust->name }}</span>
                                    <span class="text-neutral-400 font-mono text-[10px]">{{ $cust->phone ?? 'No Phone' }}</span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                    @error('selectedCustomerId') <span class="text-red-600 text-[10px] font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Membership Banner Info -->
                @if($selectedCustomerId && $activeMembership)
                    <div class="bg-emerald-50 border-2 border-emerald-400 rounded-xl p-3.5 space-y-2">
                        <div class="flex items-center gap-1 text-[10px] font-black text-emerald-800 uppercase tracking-wider">
                            <span>⭐</span> Active Membership Benefit
                        </div>
                        <div class="text-xs">
                            <span class="font-bold text-emerald-950">{{ $activeMembership->membershipPackage->name }}</span>
                            <span class="text-emerald-700 text-[10px] font-semibold block mt-0.5">Visits left: {{ $activeMembership->remaining_visit }} sessions</span>
                            <span class="text-[10px] text-emerald-500 block">Expiry: {{ $activeMembership->expired_date->format('d M Y') }}</span>
                        </div>

                        <!-- Checkbox to pay using membership visit -->
                        @php
                            $hasService = collect($cart)->contains('type', 'service');
                        @endphp
                        @if($hasService)
                            <label class="flex items-center gap-2 mt-2 pt-2 border-t border-emerald-250 cursor-pointer">
                                <input type="checkbox" wire:model.live="useMembership"
                                    class="rounded text-emerald-600 focus:ring-emerald-500 w-3.5 h-3.5">
                                <span class="text-[10px] text-emerald-800 font-extrabold uppercase tracking-wide">Redeem 1 visit for Haircut</span>
                            </label>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Cart Section -->
            <div class="space-y-3">
                <h4 class="text-xs font-bold text-neutral-600 uppercase tracking-wider pb-1 border-b border-neutral-100 flex justify-between items-center">
                    <span>Selected Items ({{ count($cart) }})</span>
                    @if(!empty($cart))
                        <button type="button" wire:click="$set('cart', [])" class="text-[10px] text-neutral-400 hover:text-red-500 transition-colors uppercase font-bold">Clear All</button>
                    @endif
                </h4>

                @if(empty($cart))
                    <div class="text-center py-8 text-neutral-350 text-xs font-bold uppercase tracking-wider border-2 border-dashed border-neutral-200 rounded-xl bg-neutral-50/20 select-none">
                        Cart is empty
                    </div>
                @else
                    <div class="space-y-3 max-h-[220px] overflow-y-auto pr-1">
                        @foreach($cart as $index => $item)
                            <div class="flex items-start justify-between bg-neutral-50/70 border border-neutral-200 rounded-lg p-2.5 gap-2 relative">
                                <div class="min-w-0 flex-1">
                                    <div class="font-bold text-xs text-neutral-900 truncate leading-snug">
                                        {{ $item['name'] }}
                                    </div>
                                    <div class="text-[10px] text-neutral-400 font-semibold mt-0.5">
                                        @if($item['type'] === 'service')
                                            ✂️ Service &bull; Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        @else
                                            📦 Product &bull; Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        @endif
                                    </div>
                                </div>

                                <div class="flex items-center gap-3">
                                    <!-- Qty increment/decrement controls -->
                                    @if($item['type'] === 'product')
                                        <div class="flex items-center border border-neutral-300 rounded-md bg-white">
                                            <button type="button" wire:click="updateQty({{ $index }}, {{ $item['qty'] - 1 }})" class="px-2 py-0.5 text-xs text-neutral-500 hover:bg-neutral-100 transition-colors font-bold">&minus;</button>
                                            <span class="px-1 text-xs font-mono font-bold text-neutral-800">{{ $item['qty'] }}</span>
                                            <button type="button" wire:click="updateQty({{ $index }}, {{ $item['qty'] + 1 }})" class="px-2 py-0.5 text-xs text-neutral-500 hover:bg-neutral-100 transition-colors font-bold">+</button>
                                        </div>
                                    @else
                                        <span class="text-xs font-bold text-neutral-400">1x</span>
                                    @endif

                                    <!-- Remove Button -->
                                    <button type="button" wire:click="removeFromCart({{ $index }})" class="text-neutral-400 hover:text-red-600 transition-colors text-base" title="Remove">
                                        &times;
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Billing Pricing breakdown -->
            <div class="space-y-2.5 pt-3 border-t border-neutral-100">
                <div class="flex justify-between text-xs font-bold text-neutral-600">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <!-- Custom Manual Discount Input -->
                <div class="flex items-center justify-between gap-4 text-xs font-bold text-neutral-600">
                    <span>Manual Discount (Rp)</span>
                    <input type="number" wire:model.live="discount" placeholder="0" min="0" max="{{ $subtotal }}"
                        class="w-24 text-right px-2 py-0.5 rounded border border-neutral-200 text-xs font-bold bg-neutral-50/50">
                </div>

                <!-- Membership Discount (automatically calculated if benefit checked) -->
                @if($membershipDiscount > 0)
                    <div class="flex justify-between text-xs font-bold text-emerald-700">
                        <span class="flex items-center gap-0.5">⭐ Membership Disc</span>
                        <span>- Rp {{ number_format($membershipDiscount, 0, ',', '.') }}</span>
                    </div>
                @endif

                <!-- Tax (11%) -->
                <div class="flex justify-between text-xs font-bold text-neutral-650">
                    <span>Tax (11%)</span>
                    <span>Rp {{ number_format($taxAmount, 0, ',', '.') }}</span>
                </div>

                <!-- Grand Total -->
                <div class="flex justify-between text-base font-black text-neutral-950 pt-2 border-t border-dashed border-neutral-200">
                    <span>Total Due</span>
                    <span class="text-red-650">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Payment checkout forms -->
            <div class="space-y-4 pt-3 border-t border-neutral-100">
                <h4 class="text-xs font-bold text-neutral-600 uppercase tracking-wider">Payment Details</h4>
                
                <!-- Payment Method select buttons -->
                <div class="grid grid-cols-3 gap-2">
                    @foreach(['cash', 'qris', 'debit', 'ewallet'] as $method)
                        <button type="button" wire:click="$set('paymentMethod', '{{ $method }}')"
                            class="py-2.5 text-center text-[10px] font-bold rounded-lg border transition-all uppercase tracking-wider {{ $paymentMethod === $method ? 'bg-red-600 text-white border-red-700 shadow-sm' : 'bg-white text-neutral-600 border-neutral-200 hover:bg-neutral-50 shadow-sm active:scale-98' }}">
                            {{ $method === 'qris' ? 'QRIS' : ($method === 'ewallet' ? 'E-Wallet' : $method) }}
                        </button>
                    @endforeach
                </div>

                <!-- Payment inputs row -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Cash Paid -->
                    <div>
                        <label for="pos_paid" class="block text-[10px] font-bold text-neutral-600 uppercase tracking-wider mb-1">Cash Paid (Rp)</label>
                        <input type="number" id="pos_paid" wire:model.live="amountPaid" required
                            class="w-full px-2.5 py-1.5 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-xs font-extrabold bg-neutral-50/50">
                        @error('amountPaid') <span class="text-red-600 text-[10px] font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <!-- Change Due -->
                    <div>
                        <span class="block text-[10px] font-bold text-neutral-600 uppercase tracking-wider mb-1">Change Due</span>
                        <div class="px-2.5 py-1.5 bg-neutral-100 border border-neutral-200 rounded-lg text-xs font-black text-neutral-700 min-h-[34px] flex items-center">
                            Rp {{ number_format($changeDue, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <!-- Reference Number (Non-cash reference info) -->
                @if($paymentMethod !== 'cash')
                    <div>
                        <label for="pos_ref" class="block text-[10px] font-bold text-neutral-600 uppercase tracking-wider mb-1">Reference No / Tx ID</label>
                        <input type="text" id="pos_ref" wire:model="referenceNo" placeholder="e.g. Card Ref, E-Wallet Auth No"
                            class="w-full px-2.5 py-1.5 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-xs font-semibold bg-neutral-50/50">
                        @error('referenceNo') <span class="text-red-600 text-[10px] font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                @endif
            </div>

            <!-- Submit transaction -->
            <button type="submit"
                {{ empty($cart) ? 'disabled' : '' }}
                wire:loading.attr="disabled"
                wire:target="submitCheckout"
                class="w-full py-3.5 bg-red-600 hover:bg-red-700 disabled:bg-neutral-150 disabled:text-neutral-455 disabled:cursor-not-allowed text-white font-extrabold rounded-xl shadow-sm transition-all text-xs uppercase tracking-wider flex items-center justify-center gap-2">
                <svg wire:loading wire:target="submitCheckout" class="animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span wire:loading.remove wire:target="submitCheckout">
                    {{ $isEditMode ? 'Update Invoice' : 'Complete Checkout' }}
                </span>
                <span wire:loading wire:target="submitCheckout">
                    Processing...
                </span>
            </button>
        </form>
    </div>

    <!-- Receipt Thermal View Modal -->
    @if($isReceiptOpen && $completedSale)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/60 backdrop-blur-sm print-modal-overlay">
            <div class="bg-white border border-neutral-200/80 rounded-xl max-w-sm w-full overflow-hidden shadow-2xl transform transition-all p-6 relative print-modal-card">
                <!-- Close Button -->
                <button type="button" wire:click="closeReceipt" class="absolute top-4 right-4 text-neutral-400 hover:text-neutral-600 no-print">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>

                <!-- Thermal Receipt Content Container -->
                <div class="receipt-print font-mono text-xs text-neutral-800 space-y-4">
                    <!-- Receipt Header -->
                    <div class="text-center space-y-1 pb-4 border-b border-dashed border-neutral-300">
                        <h2 class="text-base font-black uppercase tracking-tight text-neutral-950">BARBERKU SHOP</h2>
                        <p class="text-[10px] font-medium text-neutral-500">Branch: {{ $completedSale->branch->name ?? 'Main Branch' }}</p>
                        <p class="text-[9px] text-neutral-400 leading-snug">Address: Sleman Regency, DI Yogyakarta</p>
                        <p class="text-[9px] text-neutral-400">Tel: (0274) 8899-2211</p>
                    </div>

                    <!-- Receipt Metadata -->
                    <div class="space-y-0.5 text-[10px] py-1 border-b border-dashed border-neutral-300">
                        <div class="flex justify-between">
                            <span>Invoice:</span>
                            <span class="font-bold text-neutral-950">{{ $completedSale->invoice_no }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Date:</span>
                            <span>{{ $completedSale->paid_at->format('d M Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Served by:</span>
                            <span class="font-bold">{{ $completedSale->cashier->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Customer:</span>
                            <span>{{ $completedSale->customer->name ?? 'Walk-in Client' }}</span>
                        </div>
                    </div>

                    <!-- Receipt items list -->
                    <div class="space-y-2 py-2 border-b border-dashed border-neutral-300">
                        @foreach($completedSale->items as $item)
                            <div class="space-y-0.5">
                                <div class="flex justify-between">
                                    <span class="font-bold text-neutral-900 leading-snug">{{ $item->service->name ?? $item->product->name }}</span>
                                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                                </div>
                                <div class="text-[9px] text-neutral-400 font-semibold">
                                    {{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Totals breakdown -->
                    <div class="space-y-1 text-[11px] pb-3 border-b border-dashed border-neutral-300 font-bold">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($completedSale->subtotal, 0, ',', '.') }}</span>
                        </div>
                        
                        @if($completedSale->discount > 0)
                            <div class="flex justify-between text-neutral-600">
                                <span>Discount</span>
                                <span>- Rp {{ number_format($completedSale->discount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        @if($completedSale->membership_discount > 0)
                            <div class="flex justify-between text-emerald-800">
                                <span>Membership Disc</span>
                                <span>- Rp {{ number_format($completedSale->membership_discount, 0, ',', '.') }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between">
                            <span>Tax (11%)</span>
                            <span>Rp {{ number_format($completedSale->tax, 0, ',', '.') }}</span>
                        </div>

                        <div class="flex justify-between text-neutral-950 font-black text-xs pt-1.5 border-t border-dotted border-neutral-200">
                            <span>TOTAL DUE</span>
                            <span>Rp {{ number_format($completedSale->grand_total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Payment breakdown -->
                    <div class="space-y-0.5 text-[10px] pb-4 font-semibold text-neutral-650">
                        @foreach($completedSale->payments as $pay)
                            <div class="flex justify-between">
                                <span>Paid via {{ strtoupper($pay->payment_method->value) }}</span>
                                <span>Rp {{ number_format($pay->amount, 0, ',', '.') }}</span>
                            </div>
                            @if($pay->reference_no)
                                <div class="text-[8px] text-neutral-400 font-mono flex justify-between">
                                    <span>Ref No:</span>
                                    <span>{{ $pay->reference_no }}</span>
                                </div>
                            @endif
                        @endforeach
                        
                        <div class="flex justify-between text-[11px] font-black text-neutral-800 mt-1">
                            <span>Change Return</span>
                            <span>Rp {{ number_format(max(0, $completedSale->payments->sum('amount') - $completedSale->grand_total), 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <!-- Footer message -->
                    <div class="text-center text-[9px] text-neutral-450 leading-snug space-y-1">
                        <p class="font-extrabold uppercase">Thank You for Your Visit!</p>
                        <p>Get a fresh haircut, be confident.</p>
                        <p>&copy; BarberKu Management</p>
                    </div>
                </div>

                <!-- Printable Styles configuration & thermal printing action -->
                <div class="mt-6 pt-4 border-t border-neutral-100 flex gap-3 no-print">
                    <button type="button" wire:click="closeReceipt"
                        class="flex-1 py-2 text-center text-xs font-bold rounded-lg border border-neutral-200 bg-white text-neutral-700 hover:bg-neutral-50 transition-colors">
                        Close
                    </button>
                    <a href="{{ route('sales.receipt', ['id' => $completedSale->id]) }}" target="_blank"
                        class="flex-1 py-2 text-center text-xs font-bold rounded-lg bg-red-600 hover:bg-red-700 text-white shadow-sm transition-all flex items-center justify-center gap-1">
                        🖨️ Print Receipt
                    </a>
                </div>
            </div>
        </div>

        <!-- Print-specific Overrides & Custom Scrollbar Styling -->
        <style>
            /* Custom thin scrollbar for POS columns to keep it premium and clean */
            .lg\:overflow-y-auto {
                scrollbar-width: thin;
                scrollbar-color: rgba(0, 0, 0, 0.15) transparent;
            }
            .lg\:overflow-y-auto::-webkit-scrollbar {
                width: 6px;
            }
            .lg\:overflow-y-auto::-webkit-scrollbar-track {
                background: transparent;
            }
            .lg\:overflow-y-auto::-webkit-scrollbar-thumb {
                background-color: rgba(0, 0, 0, 0.15);
                border-radius: 10px;
            }
            .lg\:overflow-y-auto::-webkit-scrollbar-thumb:hover {
                background-color: rgba(0, 0, 0, 0.3);
            }

            @media print {
                body * {
                    visibility: hidden;
                }
                .no-print {
                    display: none !important;
                }
                .print-modal-overlay {
                    background: transparent !important;
                    backdrop-filter: none !important;
                    position: static !important;
                }
                .print-modal-card {
                    border: none !important;
                    box-shadow: none !important;
                    padding: 0 !important;
                    margin: 0 !important;
                    background: transparent !important;
                }
                .receipt-print, .receipt-print * {
                    visibility: visible;
                }
                .receipt-print {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 76mm; /* Standard thermal printing width */
                    margin: 0;
                    padding: 8px;
                    background: white !important;
                }
            }
        </style>
    @endif
</div>
