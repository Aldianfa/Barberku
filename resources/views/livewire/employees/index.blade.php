<div>
    <!-- Top Action Bar -->
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900">Employees & Work Schedules</h1>
            <p class="text-neutral-500 text-sm mt-1">Manage staff details, login accounts, and weekly barber shift rosters</p>
        </div>
        @if($activeTab === 'directory')
            <button wire:click="openModal" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path></svg>
                Add Employee
            </button>
        @endif
    </div>

    <!-- Tab Navigation -->
    <div class="flex border-b border-neutral-200 mb-8 bg-white p-1 rounded-xl shadow-sm max-w-md border">
        <button wire:click="setTab('directory')" 
            class="flex-1 py-2 px-4 text-center text-sm font-bold rounded-lg transition-all {{ $activeTab === 'directory' ? 'bg-red-50 text-red-600 shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
            Staff Directory
        </button>
        <button wire:click="setTab('roster')" 
            class="flex-1 py-2 px-4 text-center text-sm font-bold rounded-lg transition-all {{ $activeTab === 'roster' ? 'bg-red-50 text-red-600 shadow-sm' : 'text-neutral-500 hover:text-neutral-800' }}">
            Weekly Shift Roster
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

    <!-- Search bar (Shared for both tabs) -->
    <div class="bg-white border border-neutral-200/80 rounded-xl p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-center">
        <div class="relative w-full sm:w-80">
            <input wire:model.live="search" type="text" 
                class="w-full pl-9 pr-4 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 placeholder-neutral-400 font-medium text-sm transition-all duration-150 bg-neutral-50/50"
                placeholder="Search by name, code, specialty...">
            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>
        <div class="text-xs font-semibold text-neutral-400">
            Showing {{ $employees->count() }} active staff members
        </div>
    </div>

    <!-- Active Tab: Staff Directory -->
    @if($activeTab === 'directory')
        <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4">Employee Code</th>
                            <th class="px-6 py-4">Name</th>
                            <th class="px-6 py-4">Phone / Branch</th>
                            <th class="px-6 py-4">Specialty</th>
                            <th class="px-6 py-4">System Role</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-neutral-50/30 transition-colors" wire:key="employee-{{ $employee->id }}">
                                <td class="px-6 py-4 font-mono text-xs text-neutral-500">{{ $employee->employee_code }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-bold text-neutral-900">{{ $employee->name }}</div>
                                    <div class="text-xs text-neutral-400">{{ ucfirst($employee->gender ?? 'not specified') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-neutral-800">{{ $employee->phone ?? '-' }}</div>
                                    <div class="text-xs text-neutral-400 font-semibold">📍 {{ $employee->branch->name }}</div>
                                </td>
                                <td class="px-6 py-4 text-neutral-600">
                                    {{ $employee->specialty ?? 'General' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($employee->user)
                                        <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-100 uppercase tracking-wider">
                                            {{ $employee->user->role->value }}
                                        </span>
                                    @else
                                        <span class="text-xs text-neutral-400 font-semibold italic">No system login</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if($employee->is_active)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-100">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-neutral-100 text-neutral-500 border border-neutral-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-neutral-400"></span> Inactive
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button wire:click="edit({{ $employee->id }})" class="text-xs font-bold text-neutral-600 hover:text-neutral-900 transition-colors">
                                        Edit
                                    </button>
                                    <span class="text-neutral-300">|</span>
                                    <button wire:click="destroy({{ $employee->id }})" wire:confirm="Are you sure you want to delete this employee? This will also remove their associated user login account." class="text-xs font-bold text-red-500 hover:text-red-700 transition-colors">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                                    No employees found matching your search.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($employees->hasPages())
                <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/50">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- Active Tab: Weekly Shift Roster -->
    @if($activeTab === 'roster')
        <div class="bg-white border border-neutral-200/80 rounded-xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[800px]">
                    <thead>
                        <tr class="bg-neutral-50 border-b border-neutral-100 text-neutral-600 text-xs font-bold uppercase tracking-wider">
                            <th class="px-6 py-4 min-w-[200px]">Staff Member</th>
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'] as $dayName)
                                <th class="px-4 py-4 text-center">{{ $dayName }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-100 text-sm font-medium text-neutral-700">
                        @forelse ($employees as $employee)
                            <tr class="hover:bg-neutral-50/10 transition-colors" wire:key="roster-row-{{ $employee->id }}">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-neutral-900">{{ $employee->name }}</div>
                                    <div class="text-xs text-neutral-400 flex items-center gap-1.5 mt-0.5">
                                        @if($employee->user)
                                            <span class="inline-flex bg-neutral-100 border border-neutral-200 text-neutral-600 text-[10px] px-1.5 py-0.2 rounded-full uppercase tracking-wider font-semibold">
                                                {{ $employee->user->role->value }}
                                            </span>
                                        @endif
                                        <span>{{ $employee->specialty ?? 'General' }}</span>
                                    </div>
                                </td>
                                
                                @foreach([1, 2, 3, 4, 5, 6, 0] as $dayOfWeek)
                                    @php
                                        $schedule = $employee->schedules->where('day_of_week', $dayOfWeek)->first();
                                    @endphp
                                    <td class="p-3 text-center">
                                        @if($schedule && $schedule->is_working)
                                            <button wire:click="editRosterDay({{ $employee->id }}, {{ $dayOfWeek }})" 
                                                class="w-full py-3 px-2 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200/80 text-emerald-800 rounded-lg text-center transition-all hover:scale-[1.02] shadow-sm flex flex-col items-center justify-center">
                                                <span class="text-[9px] font-extrabold uppercase tracking-widest text-emerald-700 flex items-center gap-1">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Shift
                                                </span>
                                                <span class="text-[11px] font-bold text-emerald-950 mt-1">
                                                    {{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}
                                                </span>
                                            </button>
                                        @else
                                            <button wire:click="editRosterDay({{ $employee->id }}, {{ $dayOfWeek }})" 
                                                class="w-full py-3 px-2 bg-neutral-50 hover:bg-neutral-100 border border-neutral-200/60 text-neutral-400 rounded-lg text-center transition-all hover:scale-[1.02] flex flex-col items-center justify-center">
                                                <span class="text-[9px] font-bold uppercase tracking-wider text-neutral-400">Day Off</span>
                                                <span class="text-xs font-semibold text-neutral-300 mt-1">-</span>
                                            </button>
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-neutral-400 font-semibold">
                                    No staff roster found matching your search.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($employees->hasPages())
                <div class="px-6 py-4 border-t border-neutral-100 bg-neutral-50/50">
                    {{ $employees->links() }}
                </div>
            @endif
        </div>
    @endif

    <!-- Employee Detail Create/Edit Modal -->
    @if($isOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-lg w-full overflow-hidden transform transition-all duration-200">
                
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <h3 class="text-base font-bold text-neutral-950">
                        {{ $isEditMode ? 'Edit Employee Details' : 'Add New Employee' }}
                    </h3>
                    <button wire:click="closeModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit="save" class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
                    @csrf
                    <h4 class="text-xs font-bold text-neutral-400 uppercase tracking-widest border-b border-neutral-100 pb-1 mb-2">Personal & Roster Info</h4>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2">
                            <label for="name" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Full Name</label>
                            <input wire:model="name" type="text" id="name" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="Enter full name">
                            @error('name') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="employee_code" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Employee Code (Optional)</label>
                            <input wire:model="employee_code" type="text" id="employee_code" 
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="Auto-generated if empty">
                            @error('employee_code') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="branch_id" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Branch</label>
                            <select wire:model="branch_id" id="branch_id" required
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <option value="">Select Branch</option>
                                @foreach($branches as $b)
                                    <option value="{{ $b->id }}">{{ $b->name }}</option>
                                @endforeach
                            </select>
                            @error('branch_id') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label for="phone" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Phone Number</label>
                            <input wire:model="phone" type="text" id="phone"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="e.g. 0823456789">
                            @error('phone') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="gender" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Gender</label>
                            <select wire:model="gender" id="gender"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                            </select>
                            @error('gender') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div class="col-span-2 sm:col-span-1">
                            <label for="specialty" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Specialty</label>
                            <input wire:model="specialty" type="text" id="specialty"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50"
                                placeholder="e.g. Haircut & Beard Trim">
                            @error('specialty') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div class="col-span-2 sm:col-span-1">
                            <label for="is_active" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Status</label>
                            <select wire:model="is_active" id="is_active"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                            @error('is_active') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label for="birth_date" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Birth Date</label>
                            <input wire:model="birth_date" type="date" id="birth_date"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @error('birth_date') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label for="hire_date" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Hire Date</label>
                            <input wire:model="hire_date" type="date" id="hire_date"
                                class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-neutral-50/50">
                            @error('hire_date') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="pt-4 mt-2 border-t border-neutral-100">
                        <div class="flex items-center gap-2 mb-4 bg-neutral-50 p-3 rounded-lg border border-neutral-100">
                            <input wire:model.live="enable_login" type="checkbox" id="enable_login" 
                                class="w-4 h-4 rounded text-red-600 focus:ring-red-500 border-neutral-300">
                            <label for="enable_login" class="text-sm font-bold text-neutral-800 cursor-pointer select-none">
                                Enable User Login Account
                            </label>
                        </div>

                        @if($enable_login)
                            <div class="space-y-4 bg-neutral-50/50 p-4 rounded-xl border border-neutral-100">
                                <h4 class="text-xs font-bold text-neutral-400 uppercase tracking-widest mb-3">Login Account details</h4>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="col-span-2 sm:col-span-1">
                                        <label for="username" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Username</label>
                                        <input wire:model="username" type="text" id="username" required
                                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-white"
                                            placeholder="Enter username">
                                        @error('username') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-2 sm:col-span-1">
                                        <label for="email" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">Email</label>
                                        <input wire:model="email" type="email" id="email" required
                                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-white"
                                            placeholder="email@barberku.com">
                                        @error('email') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div class="col-span-2 sm:col-span-1">
                                        <label for="role" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">System Role</label>
                                        <select wire:model="role" id="role" required
                                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-white">
                                            @foreach($roles as $r)
                                                <option value="{{ $r->value }}">{{ ucfirst($r->name) }}</option>
                                            @endforeach
                                        </select>
                                        @error('role') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-span-2 sm:col-span-1">
                                        <label for="password" class="block text-xs font-bold text-neutral-600 uppercase tracking-wider mb-1.5">
                                            Password {{ $isEditMode ? '(leave empty to keep current)' : '' }}
                                        </label>
                                        <input wire:model="password" type="password" id="password" {{ $isEditMode ? '' : 'required' }}
                                            class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-medium bg-white"
                                            placeholder="••••••••">
                                        @error('password') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-sm font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold text-sm rounded-lg shadow-sm transition-colors">
                            Save Employee
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Roster Quick-Edit Shift Modal -->
    @if($isRosterOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-neutral-900/40 backdrop-blur-sm">
            <div class="bg-white rounded-xl border border-neutral-200 shadow-2xl max-w-sm w-full overflow-hidden transform transition-all duration-200">
                
                <div class="px-6 py-4 bg-neutral-50 border-b border-neutral-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-neutral-950">Edit Shift Schedule</h3>
                        <p class="text-xs text-neutral-400 mt-0.5">{{ $rosterEmployeeName }} &bull; {{ $rosterDayName }}</p>
                    </div>
                    <button wire:click="closeRosterModal" class="text-neutral-400 hover:text-neutral-600 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form wire:submit="saveRosterDay" class="p-6 space-y-4">
                    @csrf

                    <!-- Is Working Checkbox Toggle -->
                    <div class="flex items-center gap-3 bg-neutral-50 p-3 rounded-lg border border-neutral-100">
                        <input wire:model.live="rosterIsWorking" type="checkbox" id="rosterIsWorking" 
                            class="w-4 h-4 rounded text-red-600 focus:ring-red-500 border-neutral-300">
                        <label for="rosterIsWorking" class="text-sm font-bold text-neutral-800 cursor-pointer select-none">
                            Working Shift Day
                        </label>
                    </div>

                    @if($rosterIsWorking)
                        <div class="grid grid-cols-2 gap-4">
                            <!-- Start Time -->
                            <div>
                                <label for="rosterStartTime" class="block text-[10px] font-bold text-neutral-500 uppercase tracking-wide mb-1">Shift Start</label>
                                <input wire:model="rosterStartTime" type="time" id="rosterStartTime" required
                                    class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-semibold bg-white">
                                @error('rosterStartTime') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- End Time -->
                            <div>
                                <label for="rosterEndTime" class="block text-[10px] font-bold text-neutral-500 uppercase tracking-wide mb-1">Shift End</label>
                                <input wire:model="rosterEndTime" type="time" id="rosterEndTime" required
                                    class="w-full px-3 py-2 rounded-lg border border-neutral-200 focus:border-red-500 focus:ring-1 focus:ring-red-500 text-sm font-semibold bg-white">
                                @error('rosterEndTime') <span class="text-red-600 text-xs font-semibold mt-1">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @else
                        <div class="text-xs text-neutral-400 text-center py-4 italic">
                            Barber is off duty. No shifts will be configured for this day.
                        </div>
                    @endif

                    <div class="pt-4 border-t border-neutral-100 flex justify-end gap-2">
                        <button type="button" wire:click="closeRosterModal" class="px-3.5 py-1.5 border border-neutral-200 hover:bg-neutral-50 rounded-lg text-xs font-semibold text-neutral-700 transition-colors">
                            Cancel
                        </button>
                        <button type="submit" class="px-3.5 py-1.5 bg-red-600 hover:bg-red-700 text-white font-semibold text-xs rounded-lg shadow-sm transition-colors">
                            Save Shift
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
