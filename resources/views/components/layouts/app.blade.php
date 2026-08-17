<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'BarberKu - Barber Management System' }}</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-neutral-50 text-neutral-800 antialiased min-h-screen md:h-screen md:overflow-hidden flex flex-col md:flex-row" x-data="{ mobileMenuOpen: false, desktopSidebarClosed: false }">

    @auth
    <!-- Backdrop for mobile menu -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="mobileMenuOpen = false" 
         class="fixed inset-0 bg-neutral-900/40 z-40 md:hidden"
         style="display: none;"></div>

    <!-- Sidebar Navigation -->
    <aside class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-neutral-200/80 flex flex-col justify-between p-6 transition-all duration-300 ease-in-out md:static md:inset-auto md:z-auto md:h-full md:overflow-y-auto"
           :class="{
               'translate-x-0': mobileMenuOpen,
               '-translate-x-full md:translate-x-0': !mobileMenuOpen && !desktopSidebarClosed,
               '-translate-x-full md:-ml-64': desktopSidebarClosed && !mobileMenuOpen
           }">
        <div>
            <!-- Logo Section -->
            <div class="flex items-center justify-between pb-6 border-b border-neutral-100 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-red-600 flex items-center justify-center text-white font-black text-lg shadow-sm">
                        B
                    </div>
                    <div>
                        <h1 class="text-lg font-bold tracking-tight text-neutral-900">Barber<span class="text-red-600">Ku</span></h1>
                        <p class="text-[9px] font-semibold text-neutral-400 uppercase tracking-wider">Management System</p>
                    </div>
                </div>
                <!-- Collapse/Close Button (Mobile & Desktop) -->
                <button @click="mobileMenuOpen = false; desktopSidebarClosed = true" class="p-1 rounded-lg hover:bg-neutral-100 text-neutral-500 focus:outline-none" title="Collapse Sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="space-y-1">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                    Dashboard
                </a>

                @if(Auth::user()->isDeveloper() || Auth::user()->isOwner())
                <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    Reports Center
                </a>
                @endif

                <a href="{{ route('bookings.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('bookings.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Bookings
                </a>

                <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('customers.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Customers
                </a>

                @if(Auth::user()->isDeveloper() || Auth::user()->isOwner() || Auth::user()->isCashier())
                <a href="{{ route('pos.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('pos.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    Point of Sale (POS)
                </a>

                <a href="{{ route('memberships.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('memberships.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M12 16v1m3.11-13c1.042 1.042 1.042 2.73 0 3.772a2.668 2.668 0 01-3.772 0m.002-3.772a2.668 2.668 0 00-3.772 0a2.668 2.668 0 000 3.772m3.772-3.772v3.772"></path></svg>
                    Memberships
                </a>
                @endif

                @if(Auth::user()->isDeveloper() || Auth::user()->isOwner())
                <a href="{{ route('services.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('services.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"></path></svg>
                    Services
                </a>

                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('products.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m-8-10l8 4m-8-4v10l8 4m0-10v10"></path></svg>
                    Products
                </a>

                <a href="{{ route('employees.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg {{ request()->routeIs('employees.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-neutral-600 hover:bg-neutral-50 hover:text-neutral-900 font-medium' }} text-sm transition-all duration-150">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Employees
                </a>
                @endif
            </nav>
        </div>

        <!-- User Role Profile & Logout -->
        <div class="pt-6 border-t border-neutral-100 mt-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-9 h-9 rounded-full bg-neutral-100 flex items-center justify-center font-bold text-sm text-neutral-600 uppercase border border-neutral-200">
                    {{ substr(Auth::user()->username, 0, 2) }}
                </div>
                <div class="min-w-0 flex-1">
                    <h4 class="font-bold text-sm text-neutral-900 truncate">{{ Auth::user()->username }}</h4>
                    <span class="inline-flex bg-neutral-100 text-neutral-600 border border-neutral-200 text-[10px] font-semibold px-2 py-0.5 rounded-full uppercase tracking-wider scale-95 origin-left">
                        {{ Auth::user()->role->value }}
                    </span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 py-2 rounded-lg border border-neutral-200 bg-white text-neutral-700 hover:bg-red-50 hover:text-red-600 font-semibold text-sm transition-all duration-150 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Log Out
                </button>
            </form>
        </div>
    </aside>
    @endauth

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col md:h-screen min-w-0">
        @auth
        <!-- Mobile Top Bar Header -->
        <header class="bg-white px-4 py-3 border-b border-neutral-200/80 flex items-center justify-between shadow-sm md:hidden">
            <div class="flex items-center gap-3">
                <button @click="mobileMenuOpen = true" class="p-1 rounded-lg hover:bg-neutral-100 text-neutral-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div class="flex items-center gap-2">
                    <div class="w-6 h-6 rounded bg-red-600 flex items-center justify-center text-white font-black text-sm shadow-sm">B</div>
                    <span class="text-md font-bold tracking-tight text-neutral-900">Barber<span class="text-red-600">Ku</span></span>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <div class="bg-neutral-50 border border-neutral-200 px-2 py-1 rounded text-[10px] font-bold text-neutral-700">
                    📍 {{ Auth::user()->employee->branch->name ?? 'Main Branch' }}
                </div>
            </div>
        </header>

        <!-- Desktop Header -->
        <header class="hidden md:flex bg-white px-6 py-4 border-b border-neutral-200/80 items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <!-- Toggle Button on Desktop (when sidebar is closed) -->
                <button @click="desktopSidebarClosed = !desktopSidebarClosed" class="p-1 rounded-lg hover:bg-neutral-100 text-neutral-600 focus:outline-none" x-show="desktopSidebarClosed" style="display: none;" title="Expand Sidebar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h2 class="text-sm font-bold uppercase tracking-wider text-neutral-800">{{ $header ?? 'Dashboard' }}</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="bg-neutral-50 border border-neutral-200 px-3 py-1.5 rounded-lg text-xs font-semibold text-neutral-700">
                    📍 {{ Auth::user()->employee->branch->name ?? 'Main Branch' }}
                </div>
                <div class="bg-neutral-50 border border-neutral-200 px-3 py-1.5 rounded-lg text-xs font-semibold text-neutral-500">
                    🕒 {{ date('D, d M Y') }}
                </div>
            </div>
        </header>
        @endauth

        <!-- Dynamic Content Slot -->
        <div class="flex-1 p-4 md:p-8 bg-neutral-50/50 overflow-y-auto min-w-0">
            {{ $slot }}
        </div>
    </main>

    @livewireScripts
</body>
</html>
