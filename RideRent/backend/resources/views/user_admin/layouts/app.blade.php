<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'User Admin Dashboard') — RideRent</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <!-- Local High-Speed Tailwind & Alpine (0ms Instant Load, No Network Hang) -->
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>
    <script defer src="{{ asset('js/chart.min.js') }}"></script>
    <!-- Fonts (Non-blocking for Instant Page Load) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>
    <!-- Admin Unified Theme -->
    <link rel="stylesheet" href="{{ asset('css/admin-theme.css') }}">
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F6F9] text-[#0B1B3A] min-h-screen flex antialiased" x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-cloak x-show="sidebarOpen" 
          @click="sidebarOpen = false" 
          class="fixed inset-0 z-40 bg-black/60 backdrop-blur-xs lg:hidden transition-opacity">
    </div>

    <!-- RideRent Dark Navy Left Sidebar (Matching Super Admin) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed top-0 bottom-0 left-0 z-50 w-64 bg-[#0B1B3A] text-gray-300 flex flex-col transition-transform duration-300 ease-in-out border-r border-[#142646] shadow-xl">
        
        <!-- Brand Header: RideRent Logo + USER ADMIN PANEL Component -->
        <div class="h-24 flex items-center justify-center p-4 border-b border-[#142646]/80 relative">
            <x-sidebar-brand title="USER ADMIN PANEL" />
            <button @click="sidebarOpen = false" class="lg:hidden absolute right-3 text-gray-400 hover:text-white p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Menu with Yellow Active (#FFC21A) Pill -->
        <nav class="flex-1 px-3.5 py-5 space-y-1 overflow-y-auto text-sm">

            <!-- 1. Dashboard -->
            <a href="{{ route('user-admin.dashboard') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('user-admin.dashboard*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- 2. Bookings (Directly under Dashboard) -->
            <a href="{{ route('user-admin.bookings.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('user-admin.bookings*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <span>Bookings</span>
            </a>

            <!-- 3. Customers -->
            <a href="{{ route('user-admin.customers.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('user-admin.customers*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <span>Customers</span>
            </a>

            <!-- 4. Owners -->
            <a href="{{ route('user-admin.owners.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('user-admin.owners*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span>Owners</span>
            </a>

            <!-- 5. Contact Us -->
            <a href="{{ route('user-admin.contact.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('user-admin.contact*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Contact Us</span>
            </a>

            <!-- 6. Profile -->
            <a href="{{ route('user-admin.profile') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('user-admin.profile*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-sm' : 'text-gray-300 hover:text-white hover:bg-[#142646]' }}">
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span>Profile</span>
            </a>

        </nav>

        <!-- Sidebar Bottom: Customer Website Link & Logout -->
        <div class="p-4 border-t border-[#142646] space-y-1 text-xs">
            <a href="http://localhost:5173" target="_blank"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-gray-300 hover:text-white hover:bg-[#142646] transition font-semibold">
                <svg class="w-4 h-4 text-[#FFC21A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Customer Website</span>
            </a>
            <form action="{{ route('user-admin.logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-rose-400 hover:bg-rose-950/40 transition font-semibold text-left cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area: Light Grey background (#F4F6F9) -->
    <div class="flex-1 lg:pl-64 flex flex-col min-w-0">
        
        <!-- Top Navigation Bar: Matching Super Admin exactly (Sections 6 & 7) -->
        <header class="h-20 bg-white border-b border-gray-200/90 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            
            <!-- Header Left: Hamburger & USER ADMIN DASHBOARD / User Administrator -->
            <div class="flex items-center gap-3.5">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-xl text-gray-700 hover:bg-gray-100 hover:text-[#0B1B3A] transition cursor-pointer" aria-label="Toggle Navigation">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="text-base sm:text-lg font-black text-[#0B1B3A] tracking-tight uppercase leading-tight">
                        USER ADMIN DASHBOARD
                    </h1>
                    <p class="text-[12px] font-semibold text-gray-400 leading-none mt-0.5">
                        User Administrator
                    </p>
                </div>
            </div>

            <!-- Header Right: USER ADMIN badge, Avatar, Administrator, dropdown -->
            <div class="flex items-center gap-3.5 sm:gap-5">
                <!-- Yellow Role Badge matching Screenshot -->
                <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-black tracking-wider uppercase bg-[#FFC21A] text-[#0B1B3A] shadow-xs">
                    USER ADMIN
                </span>

                <!-- Vertical Divider -->
                <div class="h-7 w-px bg-gray-200 hidden sm:block"></div>

                <!-- Profile Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" 
                            class="flex items-center gap-2.5 sm:gap-3 p-1 rounded-xl hover:bg-gray-100/70 transition cursor-pointer select-none">
                        <div class="w-10 h-10 rounded-full bg-[#0B1B3A] text-[#FFC21A] flex items-center justify-center font-black text-sm shadow-xs border border-gray-200 shrink-0">
                            <!-- User Silhouette -->
                            <svg class="w-5 h-5 text-[#FFC21A]" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="text-left hidden md:block">
                            <p class="text-xs font-bold text-[#0B1B3A] leading-tight">Administrator</p>
                            <p class="text-[11px] text-gray-400 font-medium leading-tight">User Admin</p>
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
                            <p class="font-bold text-[#0B1B3A]">{{ auth()->user() ? auth()->user()->name : 'User Administrator' }}</p>
                            <p class="text-[11px] text-gray-400 truncate">{{ auth()->user() ? auth()->user()->email : 'useradmin@riderent.com' }}</p>
                        </div>
                        <a href="{{ route('user-admin.profile') }}" class="flex items-center gap-2.5 px-4 py-2.5 hover:bg-gray-50 transition font-medium">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>My Profile</span>
                        </a>
                        <form action="{{ route('user-admin.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2.5 px-4 py-2.5 text-rose-600 hover:bg-rose-50 transition font-semibold cursor-pointer">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Logout</span>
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
                <svg class="w-4 h-4 text-rose-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Main Page Content Slot -->
        <main class="flex-1 p-6 sm:p-8">
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="py-4 px-8 border-t border-gray-200 text-center text-xs text-gray-400">
            RideRent User Admin Panel &copy; {{ date('Y') }}. Verified Operations.
        </footer>

    </div>

    @stack('scripts')
</body>
</html>