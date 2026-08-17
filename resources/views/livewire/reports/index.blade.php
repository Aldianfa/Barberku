<div class="space-y-8">

    @if($activeTab === 'menu')
        <!-- ========================================== -->
        <!-- SUB-MENU DIRECTORY HUB -->
        <!-- ========================================== -->
        
        <!-- Header -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)]">
            <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-2">
                Reports & Analytics Center 📊
            </h1>
            <p class="text-neutral-550 font-medium text-sm mt-1">
                Select a specialized report below to audit sales ledger, barber rosters, services performance, or customer demographics.
            </p>
        </div>

        <!-- Directory Grid of Sub-menu Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Card 1: Financial Summary -->
            <div wire:click="setTab('financial')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            📈
                        </div>
                        <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Financial Ledger</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Financial Summary Report</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Track today's checkouts, monthly sales revenue, pending payments, payment methods breakdown, and cumulative ledger trends.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Revenue Today: <strong class="text-neutral-800">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>

            <!-- Card 2: Staff Performance -->
            <div wire:click="setTab('staff')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            💈
                        </div>
                        <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Employee Rosters</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Barber Productivity & Shift Utilization</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Audit completed client appointments, active booked minutes, scheduled roster shift durations, and staff utilization rates.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Total Bookings: <strong class="text-neutral-800">{{ $stats['total_bookings'] }} appts</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>

            <!-- Card 3: Services Performance -->
            <div wire:click="setTab('service')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            💇‍♂️
                        </div>
                        <span class="text-[10px] font-bold text-neutral-400 uppercase tracking-widest">Inventory & Services</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Services & Product Sales Audit</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Analyze best-selling haircut services and retail product volumes, revenue share, and quantity sales statistics.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Top Service: <strong class="text-neutral-800">{{ $stats['top_services'][0]['name'] ?? 'None recorded' }}</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>

            <!-- Card 4: Customer Registry -->
            <div wire:click="setTab('customer')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            👥
                        </div>
                        <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-widest">Client Cohorts</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Customer Registry & Memberships</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Audit new vs returning client cohorts, active membership packages count, and remaining pre-paid package visits balance.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Active Members: <strong class="text-neutral-800">{{ $stats['membership_active'] }}</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>

            <!-- Card 5: Sales Registry -->
            <div wire:click="setTab('sales')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            💸
                        </div>
                        <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-widest">Sales Register</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Individual Sales Registry</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Audit all checkouts, cashier processed counts, discounts, VAT taxes, payment methods, and net invoice totals.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Invoices Count: <strong class="text-neutral-800">{{ $stats['total_transactions'] }} tickets</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>

            <!-- Card 6: Daily Closings (Z-Report) -->
            <div wire:click="setTab('closing')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            🔒
                        </div>
                        <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-widest">Shift Closing</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Daily Shift Closing Z-Report</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Reconcile cash drawer registers expected balance, bank QRIS payments, credit cards settlements, and E-Wallet collections.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Expected Cash: <strong class="text-neutral-800">Rp {{ number_format($stats['payment_methods']['cash'], 0, ',', '.') }}</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>

            <!-- Card 7: Barber Commissions -->
            <div wire:click="setTab('commission')" class="bg-white border border-neutral-200/70 hover:border-red-500/40 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] hover:shadow-md transition-all duration-200 cursor-pointer flex flex-col justify-between group min-h-[220px]">
                <div>
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-red-50 rounded-2xl flex items-center justify-center text-xl text-red-650 group-hover:bg-red-600 group-hover:text-white transition-colors duration-200">
                            💰
                        </div>
                        <span class="text-[10px] font-bold text-neutral-450 uppercase tracking-widest">Barber Pay</span>
                    </div>
                    <h3 class="text-lg font-bold text-neutral-900 group-hover:text-red-650 transition-colors">Barber Commissions</h3>
                    <p class="text-xs text-neutral-500 font-medium mt-2 leading-relaxed">
                        Track, audit, and calculate monthly commissions and revenue shares earned by individual barbers.
                    </p>
                </div>
                <div class="border-t border-neutral-50 pt-4 mt-4 flex items-center justify-between text-xs text-neutral-450 font-semibold">
                    <span>Total Txs: <strong class="text-neutral-800">{{ $stats['total_transactions'] }} tickets</strong></span>
                    <span class="text-red-650 group-hover:translate-x-1 transition-transform">Open Report &rarr;</span>
                </div>
            </div>
        </div>

    @else
        <!-- ========================================== -->
        <!-- ACTIVE REPORT VIEW LAYER -->
        <!-- ========================================== -->
        
        <!-- Header with Back navigation & controls -->
        <div class="bg-white border border-neutral-200/70 rounded-2xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.02)] flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
            <div>
                <button wire:click="setTab('menu')" class="flex items-center gap-1 text-xs font-bold text-neutral-450 hover:text-red-650 transition-colors mb-2 cursor-pointer">
                    &larr; Back to Directory Hub
                </button>
                <h1 class="text-2xl font-bold text-neutral-900 flex items-center gap-2">
                    @if($activeTab === 'financial') 📈 Financial Summary Report
                    @elseif($activeTab === 'staff') 💈 Barber Productivity Audit
                    @elseif($activeTab === 'service') 💇‍♂️ Service Performance Audit
                    @elseif($activeTab === 'customer') 👥 Customer Registry & Packages
                    @elseif($activeTab === 'sales') 💸 Individual Sales Register
                    @elseif($activeTab === 'closing') 🔒 Daily Shift Closing Z-Report
                    @elseif($activeTab === 'commission') 💰 Barber Commissions Report
                    @endif
                </h1>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center gap-4">
                <div class="flex flex-col gap-1">
                    <label class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider">Start Date</label>
                    <input type="date" wire:model.live="startDate" class="bg-neutral-50 border border-neutral-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-neutral-700 focus:outline-none focus:border-red-500 transition-colors w-40" />
                </div>
                <div class="flex flex-col gap-1">
                    <label class="text-[9px] font-bold text-neutral-400 uppercase tracking-wider">End Date</label>
                    <input type="date" wire:model.live="endDate" class="bg-neutral-50 border border-neutral-200 rounded-xl px-3 py-1.5 text-xs font-semibold text-neutral-700 focus:outline-none focus:border-red-500 transition-colors w-40" />
                </div>
                
                <div class="flex items-center gap-2 mt-4 md:mt-0">
                    <button wire:click="exportCSV" class="bg-neutral-900 hover:bg-neutral-800 text-white font-bold text-xs py-2 px-3.5 rounded-xl shadow-sm transition-all flex items-center gap-2 cursor-pointer">
                        Export CSV
                    </button>
                    <a href="{{ route('reports.print', ['type' => $activeTab, 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="bg-red-600 hover:bg-red-700 text-white font-bold text-xs py-2 px-3.5 rounded-xl shadow-sm transition-all flex items-center gap-2 cursor-pointer">
                        Print PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- Render Isolated Child Components Dynamically -->
        <div>
            @if($activeTab === 'financial')
                <livewire:reports.financial-report :startDate="$startDate" :endDate="$endDate" />
            @elseif($activeTab === 'staff')
                <livewire:reports.staff-report :startDate="$startDate" :endDate="$endDate" />
            @elseif($activeTab === 'service')
                <livewire:reports.service-report :startDate="$startDate" :endDate="$endDate" />
            @elseif($activeTab === 'customer')
                <livewire:reports.customer-report :startDate="$startDate" :endDate="$endDate" />
            @elseif($activeTab === 'sales')
                <livewire:reports.sales-report :startDate="$startDate" :endDate="$endDate" />
             @elseif($activeTab === 'closing')
                <livewire:reports.daily-closing-report :startDate="$startDate" :endDate="$endDate" />
            @elseif($activeTab === 'commission')
                <livewire:reports.commission-report :startDate="$startDate" :endDate="$endDate" />
            @endif
        </div>
    @endif

</div>
