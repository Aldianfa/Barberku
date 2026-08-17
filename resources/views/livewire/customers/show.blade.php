<div>
    <!-- Back Navigation & Header -->
    <div class="mb-8">
        <a href="{{ route('customers.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-neutral-500 hover:text-neutral-900 transition-colors uppercase tracking-wider mb-3">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Back to Customers
        </a>
        <h1 class="text-2xl font-bold text-neutral-900">Customer Profile</h1>
    </div>

    <!-- Alert Message -->
    @if (session()->has('message'))
        <div class="bg-green-50 border border-green-200 text-green-700 text-sm px-4 py-3 rounded-lg mb-6 flex items-center justify-between shadow-sm">
            <span class="font-semibold">{{ session('message') }}</span>
            <button class="text-green-500 hover:text-green-700" onclick="this.parentElement.remove()">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Left Side: Profile Info Card & Membership Status -->
        <div class="space-y-6">
            <!-- Profile Info Card -->
            <div class="bg-white border border-neutral-200/80 rounded-xl p-6 shadow-sm">
                <div class="flex items-center gap-4 border-b border-neutral-100 pb-4 mb-4">
                    <div class="w-12 h-12 rounded-full bg-neutral-100 flex items-center justify-center font-bold text-lg text-neutral-600 border border-neutral-200">
                        {{ substr($customer->name, 0, 2) }}
                    </div>
                    <div>
                        <h2 class="font-bold text-neutral-900 text-base">{{ $customer->name }}</h2>
                        <span class="text-xs font-mono text-neutral-400">{{ $customer->customer_code }}</span>
                    </div>
                </div>

                <div class="space-y-3.5 text-sm text-neutral-600">
                    <div class="flex justify-between">
                        <span class="font-medium text-neutral-400">Phone:</span>
                        <span class="font-bold text-neutral-900">{{ $customer->phone ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-neutral-400">Email:</span>
                        <span class="font-bold text-neutral-900 truncate max-w-[160px]">{{ $customer->email ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-neutral-400">Gender:</span>
                        <span class="font-bold text-neutral-900 capitalize">{{ $customer->gender }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium text-neutral-400">Birthday:</span>
                        <span class="font-bold text-neutral-900">{{ $customer->birthday ? $customer->birthday->format('d M Y') : '-' }}</span>
                    </div>
                    @if($customer->notes)
                        <div class="border-t border-neutral-100 pt-3">
                            <span class="block text-xs font-bold text-neutral-400 uppercase tracking-wider mb-1">Bio/Notes:</span>
                            <p class="text-xs font-medium text-neutral-600 bg-neutral-50 p-2 rounded border border-neutral-200">{{ $customer->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Membership Status Card -->
            <div class="bg-white border border-neutral-200/80 rounded-xl p-6 shadow-sm">
                <h3 class="font-bold text-neutral-900 text-sm border-b border-neutral-100 pb-3 mb-4">Membership Status</h3>
                
                @php
                    $activeMembership = $customer->memberships->where('status', \App\Enums\MembershipStatus::ACTIVE)->first();
                @endphp

                @if($activeMembership)
                    <div class="space-y-4">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex bg-green-50 text-green-700 border border-green-200 text-xs font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                                Active
                            </span>
                            <span class="text-xs font-semibold text-neutral-400">Expiry: {{ $activeMembership->expired_date->format('d M Y') }}</span>
                        </div>
                        <div class="bg-neutral-50 rounded-lg p-3 border border-neutral-200/80">
                            <span class="text-xs font-bold text-neutral-400 block mb-1">Package Name</span>
                            <span class="font-bold text-neutral-900 text-sm">{{ $activeMembership->membershipPackage->name }}</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-neutral-50 rounded-lg p-3 border border-neutral-200/80 text-center">
                                <span class="text-[10px] font-bold text-neutral-400 block mb-0.5">Visits Remaining</span>
                                <span class="font-black text-neutral-900 text-lg">{{ $activeMembership->remaining_visit }}</span>
                            </div>
                            <div class="bg-neutral-50 rounded-lg p-3 border border-neutral-200/80 text-center">
                                <span class="text-[10px] font-bold text-neutral-400 block mb-0.5">Total Package Visits</span>
                                <span class="font-black text-neutral-400 text-lg">{{ $activeMembership->membershipPackage->visit_limit }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-6">
                        <div class="text-neutral-400 font-semibold text-sm mb-3">No active membership package.</div>
                        <a href="{{ route('memberships.index') }}" class="inline-flex items-center justify-center w-full px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-xs font-bold text-neutral-700 transition-colors shadow-sm">
                            Subscribe Membership
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Side: Hair Style Preferences & Visits History -->
        <div class="lg:col-span-2 space-y-6">
            
            <!-- Hair Style Preference Card -->
            <div class="bg-white border border-neutral-200/80 rounded-xl p-6 shadow-sm">
                <h3 class="font-bold text-neutral-900 text-sm border-b border-neutral-100 pb-3 mb-4">Hair Style & Preferences</h3>
                
                <form wire:submit.prevent="saveNotes" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="hair_style" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Preferred Hair Style</label>
                            <input wire:model="hair_style" type="text" id="hair_style"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="e.g. Pompadour, Undercut">
                            @error('hair_style') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="hair_type" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Hair Type</label>
                            <input wire:model="hair_type" type="text" id="hair_type"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="e.g. Thick/Curly, Wavy">
                            @error('hair_type') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="allergy" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Allergies / Scalp Issues</label>
                        <input wire:model="allergy" type="text" id="allergy"
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="e.g. Sensitive to hair dye, dry scalp">
                        @error('allergy') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label for="preference_notes" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Additional Styling Instructions</label>
                        <textarea wire:model="notes" id="preference_notes" rows="3"
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="Detail any specifics that the barber should remember..."></textarea>
                        @error('notes') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Update Preferences
                        </button>
                    </div>
                </form>
            </div>

            <!-- Visit History Card -->
            <div class="bg-white border border-neutral-200/80 rounded-xl p-6 shadow-sm">
                <h3 class="font-bold text-neutral-900 text-sm border-b border-neutral-100 pb-3 mb-4">Visit & Transaction History</h3>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-neutral-100 text-neutral-400 text-[10px] font-bold uppercase tracking-wider">
                                <th class="pb-3">Invoice No</th>
                                <th class="pb-3">Date</th>
                                <th class="pb-3">Cashier</th>
                                <th class="pb-3">Total Paid</th>
                                <th class="pb-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-neutral-100 text-xs font-medium text-neutral-700">
                            @forelse($customer->sales as $sale)
                                <tr class="hover:bg-neutral-50/30" wire:key="sale-{{ $sale->id }}">
                                    <td class="py-3 font-mono font-bold text-neutral-900">{{ $sale->invoice_no }}</td>
                                    <td class="py-3">{{ $sale->created_at->format('d M Y, H:i') }}</td>
                                    <td class="py-3">{{ $sale->cashier->name }}</td>
                                    <td class="py-3">Rp {{ number_format($sale->grand_total, 0, ',', '.') }}</td>
                                    <td class="py-3 text-right">
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $sale->payment_status->value === 'paid' ? 'bg-green-50 text-green-700 border border-green-100' : 'bg-yellow-50 text-yellow-700 border border-yellow-100' }}">
                                            {{ $sale->payment_status->value }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-neutral-400 font-semibold">
                                        No transaction visits recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

    </div>
</div>
