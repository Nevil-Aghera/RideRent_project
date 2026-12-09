<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Super Administrator Console') — RideRent</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <!-- Local High-Speed Tailwind & Alpine (0ms Instant Load, No Network Hang) -->
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <script defer src="{{ asset('js/chart.min.js') }}"></script>
    <!-- Fonts (Non-blocking for Instant Page Load) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>
    <!-- Admin Unified Theme -->
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F6F9] text-[#0B1B3A] min-h-screen flex antialiased" x-data="{ sidebarOpen: false }">

    @php
        $navOwners = isset($sidebarOwners) ? $sidebarOwners : cache()->remember('sidebar_nav_owners', 60, fn() => \App\Models\Owner::orderBy('id')->get());
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div x-cloak x-show="sidebarOpen" 
          @click="sidebarOpen = false" 
          class="fixed inset-0 z-40 bg-black/60 backdrop-blur-xs lg:hidden transition-opacity">
    </div>

    <!-- RideRent Dark Navy Left Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed top-0 bottom-0 left-0 z-50 w-64 bg-[#0B1B3A] text-gray-300 flex flex-col transition-transform duration-300 ease-in-out border-r border-[#142646] shadow-xl">
        
        <!-- Brand Header: RideRent Logo + SUPER ADMIN PANEL Component -->
        <div class="h-20 flex items-center justify-center px-4 py-3 border-b border-[#142646]/80 relative shrink-0">
            <x-sidebar-brand title="SUPER ADMIN PANEL" />
            <button @click="sidebarOpen = false" class="lg:hidden absolute right-3 text-gray-400 hover:text-white p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Menu with Yellow Active (#FFC21A) Pill -->
        <nav class="flex-1 px-3 py-3 space-y-0.5 overflow-y-auto text-xs" x-data="{ ownersDropdown: {{ request()->routeIs('*owners*') ? 'true' : 'false' }} }">

            <!-- Section 1: MAIN MENU -->
            <div class="px-3 pt-1 pb-1 text-[10px] font-extrabold uppercase tracking-widest text-gray-400">
                MAIN MENU
            </div>

            <!-- 1. Dashboard -->
            <a href="{{ route('super-admin.dashboard') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.dashboard*') || request()->routeIs('admin.dashboard*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- 2. Bookings -->
            <a href="{{ route('super-admin.bookings.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.bookings*') || request()->routeIs('admin.bookings*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Bookings</span>
            </a>

            <!-- 3. Payments -->
            <a href="{{ route('super-admin.payments.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.payments*') || request()->routeIs('admin.payments*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span>Payments</span>
            </a>

            <!-- 4. Reports -->
            <a href="{{ route('super-admin.reports.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.reports*') || request()->routeIs('admin.reports*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <span>Reports</span>
            </a>

            <!-- Section 2: SYSTEM MASTER -->
            <div class="pt-2.5 pb-1 px-3 text-[10px] font-extrabold uppercase tracking-widest text-gray-400">
                SYSTEM MASTER
            </div>

            <!-- 5. Manage Fleet (Cars/Bikes) -->
            <a href="{{ route('super-admin.fleet.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.fleet*') || request()->routeIs('super-admin.vehicles*') || request()->routeIs('admin.vehicles*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
                <span>Manage Fleet (Cars/Bikes)</span>
            </a>

            <!-- 6. City & Areas -->
            <a href="{{ route('super-admin.cities.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.cities*') || request()->routeIs('admin.cities*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>City &amp; Areas</span>
            </a>

            <!-- 7. Customers -->
            <a href="{{ route('super-admin.customers.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.customers*') || request()->routeIs('admin.users*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span>Customers</span>
            </a>

            <!-- 8. User (User Permission Management) -->
            <a href="{{ route('super-admin.user-permissions.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('*owner-permission*') || request()->routeIs('*user-permission*') || request()->routeIs('*owner-access*') || request()->routeIs('*user-admin*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
                <span>User</span>
            </a>

            <!-- 10. Contact Us -->
            <a href="{{ route('super-admin.contact.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.contact*') || request()->routeIs('admin.messages*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Contact Us</span>
            </a>

            <!-- 11. Settings -->
            <a href="{{ route('super-admin.settings.index') }}"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('super-admin.settings*') || request()->routeIs('admin.settings*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
                <span>Settings</span>
            </a>

        </nav>

        <!-- Sidebar Bottom: Customer Website Link & Logout -->
        <div class="p-3 border-t border-[#142646] space-y-0.5 text-xs shrink-0">
            <a href="http://localhost:5173" target="_blank"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-gray-300 hover:text-white hover:bg-[#142646] transition font-semibold">
                <svg class="w-4 h-4 text-[#FFC21A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Customer Website</span>
            </a>
            <form action="{{ route('super-admin.logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-400 hover:bg-rose-950/40 transition font-semibold text-left cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area: White / Light Grey background (#F4F6F9) -->
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        
        <!-- Top Navigation Bar matching Screenshot Reference & Task Five -->
        <header class="h-20 bg-white border-b border-gray-200/90 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            
            <!-- Header Left: Hamburger & SUPER ADMIN DASHBOARD / Super Administrator -->
            <div class="flex items-center gap-3.5">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-gray-700 hover:bg-gray-100 hover:text-[#0B1B3A] transition cursor-pointer" aria-label="Toggle Navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="text-base sm:text-lg font-black text-[#0B1B3A] tracking-tight uppercase leading-tight">
                        SUPER ADMIN DASHBOARD
                    </h1>
                    <p class="text-[12px] font-semibold text-gray-400 leading-none mt-0.5">
                        Super Administrator
                    </p>
                </div>
            </div>

            <!-- Header Right: SUPER ADMIN badge, S Avatar, Administrator, dropdown -->
            <div class="flex items-center gap-3.5 sm:gap-5">
                <!-- Yellow Role Badge matching Screenshot -->
                <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-[#FFC21A] text-[#0B1B3A] shadow-xs">
                    SUPER ADMIN
                </span>

                <!-- Vertical Divider -->
                <div class="h-7 w-px bg-gray-200 hidden sm:block"></div>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" 
                            class="flex items-center gap-2.5 sm:gap-3 p-1 rounded-xl hover:bg-gray-100/70 transition cursor-pointer select-none">
                        <div class="w-10 h-10 rounded-full bg-[#0B1B3A] text-[#FFC21A] flex items-center justify-center font-black text-sm shadow-xs border border-gray-200 shrink-0">
                            S
                        </div>
                        <div class="text-left hidden md:block">
                            <p class="text-xs font-bold text-[#0B1B3A] leading-tight">Administrator</p>
                            <p class="text-[11px] text-gray-400 font-medium leading-tight">Super Admin</p>
                        </div>
                        <svg class="w-4 h-4 text-gray-400 transition-transform duration-200 shrink-0" 
                             :class="open ? 'rotate-180 text-[#0B1B3A]' : ''" 
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Profile Dropdown Menu -->
                    <div x-cloak x-show="open" 
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-52 bg-white border border-gray-200 rounded-2xl shadow-xl py-2 z-50 text-xs text-gray-700">
                        <div class="px-4 py-2 border-b border-gray-100">
                            <p class="font-bold text-[#0B1B3A]">{{ auth()->user() ? auth()->user()->name : 'Administrator' }}</p>
                            <p class="text-[11px] text-gray-400 truncate">{{ auth()->user() ? auth()->user()->email : 'admin@riderent.com' }}</p>
                        </div>
                        <a href="{{ route('super-admin.settings.index') }}" class="flex items-center gap-2.5 px-4 py-2.5 hover:bg-gray-50 transition font-medium">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>System Settings</span>
                        </a>
                        <form action="{{ route('super-admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-rose-600 hover:bg-rose-50 transition font-semibold cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Log Out</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mx-6 sm:mx-8 mt-5 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-xl flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mx-6 sm:mx-8 mt-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-xl flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Main Body Content -->
        <main class="flex-1 p-6 sm:p-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="py-4 px-8 border-t border-gray-200 text-center text-xs text-gray-400">
            RideRent Super Administrator Console &copy; {{ date('Y') }}. Real-time fleet management.
        </footer>

    </div>

    @stack('scripts')
</body>
</html>
