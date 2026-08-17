<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900">Memberships</h1>
            <p class="text-neutral-500 text-sm mt-1">Manage membership packages and customer subscriptions</p>
        </div>
        <button wire:click="openModal" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
            Subscribe Customer
        </button>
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

    <!-- Membership Packages Grid -->
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-base font-bold text-neutral-900 uppercase tracking-wider">Available Packages</h2>
        <button wire:click="openPackageModal" class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs rounded-lg shadow-sm transition-colors flex items-center gap-1.5">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Package
        </button>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        @forelse($packages as $package)
            <div class="bg-white border border-neutral-200/80 rounded-xl p-6 shadow-sm flex flex-col justify-between relative overflow-hidden" wire:key="package-card-{{ $package->id }}">
                <!-- Decorative top stripe based on price level -->
                <div class="absolute top-0 left-0 right-0 h-1 bg-red-600"></div>

                <div>
                    <h3 class="font-bold text-neutral-900 text-lg mb-1">{{ $package->name }}</h3>
                    <p class="text-neutral-500 text-xs line-clamp-2 mb-4">{{ $package->description ?? 'No package details available.' }}</p>
                    
                    <div class="space-y-2 mb-6">
                        <div class="flex justify-between items-center text-xs font-semibold text-neutral-600">
                            <span>Visits Limit:</span>
                            <span class="text-neutral-900 font-bold">{{ $package->visit_limit }} visits</span>
                        </div>
                        <div class="flex justify-between items-center text-xs font-semibold text-neutral-600">
                            <span>Duration:</span>
                            <span class="text-neutral-900 font-bold">{{ $package->duration_days }} days</span>
                        </div>
                    </div>
                </div>

                <div class="border-t border-neutral-100 pt-4 flex flex-col gap-3">
                    <div class="flex items-center justify-between">
                        <span class="text-lg font-black text-neutral-900">Rp {{ number_format($package->price, 0, ',', '.') }}</span>
                        <button wire:click="$set('selectedPackageId', {{ $package->id }}); openModal();" class="px-3 py-1.5 bg-neutral-50 hover:bg-red-50 hover:text-red-600 border border-neutral-200 rounded-lg text-xs font-bold text-neutral-700 transition-colors">
                            Sell Package
                        </button>
                    </div>
                    <div class="flex items-center justify-end gap-2 text-xs font-semibold text-neutral-400 border-t border-neutral-50 pt-2">
                        <button wire:click="editPackage({{ $package->id }})" class="text-neutral-500 hover:text-neutral-900 transition-colors">
                            Edit
                        </button>
                        <span>|</span>
                        <button wire:click="destroyPackage({{ $package->id }})" wire:confirm="Are you sure you want to delete this package? This will delete all customer subscriptions linked to it." class="text-red-500 hover:text-red-700 transition-colors">
                            Delete
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-3 bg-white border border-neutral-200/80 rounded-xl py-8 text-center text-neutral-400 font-semibold shadow-sm">
                No membership packages set up yet.
            </div>
        @endforelse
    </div>

    <!-- Active Subscribers List -->
    <h2 class="text-base font-bold text-neutral-900 mb-4 uppercase tracking-wider">Subscriber List</h2>
    <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Package Name</th>
                        <th class="px-6 py-4">Purchase Date</th>
                        <th class="px-6 py-4">Expiry Date</th>
                        <th class="px-6 py-4">Visits Remaining</th>
                        <th class="px-6 py-4 text-center">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                    @forelse ($memberships as $membership)
                        <tr class="hover:bg-neutral-50/30 transition-colors" wire:key="membership-{{ $membership->id }}">
                            <td class="px-6 py-4">
                                <div class="font-bold text-neutral-900">{{ $membership->customer->name }}</div>
                                <span class="text-xs font-mono text-neutral-400">{{ $membership->customer->customer_code }}</span>
                            </td>
                            <td class="px-6 py-4">{{ $membership->membershipPackage->name }}</td>
                            <td class="px-6 py-4 text-neutral-500">{{ $membership->purchase_date->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-neutral-500">{{ $membership->expired_date->format('d M Y') }}</td>
                            <td class="px-6 py-4 font-bold">
                                {{ $membership->remaining_visit }} / {{ $membership->membershipPackage->visit_limit }}
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold uppercase tracking-wider {{ $membership->status->value === 'active' ? 'bg-green-50 text-green-700 border border-green-100' : ($membership->status->value === 'expired' ? 'bg-neutral-100 text-neutral-600 border border-neutral-200' : 'bg-red-50 text-red-700 border border-red-100') }}">
                                    {{ $membership->status->value }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right space-x-2">
                                @if($membership->status->value === 'active')
                                    <button wire:click="cancelMembership({{ $membership->id }})" wire:confirm="Are you sure you want to cancel this membership?" class="text-xs font-semibold text-neutral-600 hover:text-neutral-900 transition-colors">
                                        Cancel
                                    </button>
                                    <span class="text-neutral-300">|</span>
                                @endif
                                <button wire:click="deleteMembership({{ $membership->id }})" wire:confirm="Are you sure you want to delete this membership record?" class="text-xs font-semibold text-red-500 hover:text-red-700 transition-colors">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                                No customer memberships recorded.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($memberships->hasPages())
            <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/50">
                {{ $memberships->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form (Subscribe) -->
    @if($isOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-200">
                
                <!-- Modal Title -->
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-neutral-950">Subscribe Customer</h3>
                    <button wire:click="closeModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form wire:submit.prevent="subscribe" class="p-6 space-y-4">
                    @csrf

                    <!-- Customer Dropdown -->
                    <div>
                        <label for="selectedCustomerId" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Select Customer</label>
                        <select wire:model="selectedCustomerId" id="selectedCustomerId" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            <option value="">-- Choose Customer --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->customer_code }})</option>
                            @endforeach
                        </select>
                        @error('selectedCustomerId') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Package Dropdown -->
                    <div>
                        <label for="selectedPackageId" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Select Package</label>
                        <select wire:model="selectedPackageId" id="selectedPackageId" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            <option value="">-- Choose Package --</option>
                            @foreach($packages as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} - Rp {{ number_format($p->price, 0, ',', '.') }} ({{ $p->visit_limit }} visits)</option>
                            @endforeach
                        </select>
                        @error('selectedPackageId') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Confirm Purchase
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Package Modal Form (Create / Edit Package) -->
    @if($isPackageModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-md w-full overflow-hidden transform transition-all duration-200">
                
                <!-- Modal Title -->
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-neutral-950">
                        {{ $isPackageEditMode ? 'Edit Membership Package' : 'New Membership Package' }}
                    </h3>
                    <button wire:click="closePackageModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form wire:submit.prevent="savePackage" class="p-6 space-y-4">
                    @csrf

                    <!-- Package Name -->
                    <div>
                        <label for="packageName" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Package Name</label>
                        <input wire:model="packageName" type="text" id="packageName" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="e.g. Bronze Package">
                        @error('packageName') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Price & Duration -->
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="packagePrice" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Price (Rp)</label>
                            <input wire:model="packagePrice" type="number" id="packagePrice" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="100000">
                            @error('packagePrice') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="packageDurationDays" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Duration (Days)</label>
                            <input wire:model="packageDurationDays" type="number" id="packageDurationDays" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="30">
                            @error('packageDurationDays') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Visit Limit -->
                    <div>
                        <label for="packageVisitLimit" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Visits Limit</label>
                        <input wire:model="packageVisitLimit" type="number" id="packageVisitLimit" required
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="10">
                        @error('packageVisitLimit') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="packageDescription" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Description</label>
                        <textarea wire:model="packageDescription" id="packageDescription" rows="3"
                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="Brief description of the package benefits..."></textarea>
                        @error('packageDescription') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closePackageModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Save Package
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
