<div>
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900">Customers</h1>
            <p class="text-neutral-500 text-sm mt-1">Manage profiles, histories, and hair style notes</p>
        </div>
        <button wire:click="openModal" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
            Add Customer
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

    <!-- Filter/Search Panel -->
    <div class="bg-white border border-neutral-200/80 rounded-xl p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-center">
        <div class="relative w-full sm:w-80">
            <input wire:model.live="search" type="text" 
                class="w-full pl-9 pr-4 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-medium text-sm transition-all duration-150 bg-neutral-50/50"
                placeholder="Search by name, code, or phone...">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Customers List Table -->
    <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                        <th class="px-6 py-4">Customer Code</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Gender</th>
                        <th class="px-6 py-4">Birthday</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-neutral-50/30 transition-colors" wire:key="customer-{{ $customer->id }}">
                            <td class="px-6 py-4 font-mono text-xs text-neutral-500">{{ $customer->customer_code }}</td>
                            <td class="px-6 py-4 font-bold text-neutral-900">{{ $customer->name }}</td>
                            <td class="px-6 py-4">{{ $customer->phone ?? '-' }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold {{ $customer->gender === 'male' ? 'bg-blue-50 text-blue-700 border border-blue-100' : 'bg-pink-50 text-pink-700 border border-pink-100' }}">
                                    {{ ucfirst($customer->gender) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">{{ $customer->birthday ? $customer->birthday->format('d M Y') : '-' }}</td>
                            <td class="px-6 py-4 text-right space-x-2">
                                <a href="{{ route('customers.show', $customer->id) }}" class="inline-flex items-center gap-1 text-xs font-bold text-red-600 hover:text-red-700 transition-colors">
                                    View Profile
                                </a>
                                <span class="text-neutral-300">|</span>
                                <button wire:click="edit({{ $customer->id }})" class="text-xs font-semibold text-neutral-600 hover:text-neutral-900 transition-colors">
                                    Edit
                                </button>
                                <span class="text-neutral-300">|</span>
                                <button wire:click="destroy({{ $customer->id }})" wire:confirm="Are you sure you want to delete this customer? This will also remove all their membership records." class="text-xs font-semibold text-red-500 hover:text-red-700 transition-colors">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                                No customers found matching your search.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($customers->hasPages())
            <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/50">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form (Create / Edit) -->
    @if($isOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-2xl border border-neutral-200 shadow-2xl max-w-2xl w-full overflow-hidden transform transition-all duration-200">
                
                <!-- Modal Title -->
                <div class="px-6 py-5 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-neutral-950">
                        {{ $isEditMode ? 'Edit Customer Info' : 'New Customer Register' }}
                    </h3>
                    <button wire:click="closeModal" class="text-neutral-400 hover:text-neutral-600 transition-colors p-2 rounded-lg hover:bg-neutral-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Modal Body Form -->
                <form wire:submit="save" class="p-6 space-y-5">
                    @csrf

                    <div class="grid grid-cols-2 gap-5">
                        <!-- Code (optional manually, or auto) -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="customer_code" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Customer Code (Optional)</label>
                            <input wire:model="customer_code" type="text" id="customer_code" 
                                class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="Auto-generated if empty">
                            @error('customer_code') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Name -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="name" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Full Name</label>
                            <input wire:model="name" type="text" id="name" required
                                class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="Enter full name">
                            @error('name') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <!-- Phone -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="phone" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Phone Number</label>
                            <input wire:model="phone" type="text" id="phone"
                                class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="e.g. 08123456789">
                            @error('phone') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="email" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Email Address</label>
                            <input wire:model="email" type="email" id="email"
                                class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="email@example.com">
                            @error('email') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <!-- Gender -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="gender" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Gender</label>
                            <select wire:model="gender" id="gender" required
                                class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            @error('gender') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <!-- Birthday -->
                        <div class="col-span-2 sm:col-span-1">
                            <label for="birthday" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">Birthday</label>
                            <input wire:model="birthday" type="date" id="birthday"
                                class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @error('birthday') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label for="notes" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-2">General Notes</label>
                        <textarea wire:model="notes" id="notes" rows="4"
                            class="w-full px-4 py-3 rounded-xl border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                            placeholder="Add brief details about the customer..."></textarea>
                        @error('notes') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-5 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="px-5 py-3 border border-neutral-200 hover:bg-neutral-50 rounded-xl text-sm font-bold text-neutral-700 transition-colors cursor-pointer">
                            Cancel
                        </button>
                        <button type="submit" class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-bold text-sm rounded-xl shadow-sm transition-colors cursor-pointer">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
