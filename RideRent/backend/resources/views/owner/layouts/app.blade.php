<!DOCTYPE html>
<html lang="en" class="h-full bg-[#F5F7FA]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'User Portal') - RideRent</title>
    
    <!-- Local High-Speed Tailwind & Alpine (0ms Instant Load) -->
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <script defer src="{{ asset('js/alpine.min.js') }}"></script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Cabinet+Grotesk:wght@700;800;900&display=swap" rel="stylesheet">

    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-cabinet { font-family: 'Cabinet Grotesk', sans-serif; }
    </style>
</head>
<body class="h-full flex text-gray-800" x-data="{ sidebarOpen: false }">

    @php
        $curUser = auth()->user();
        $curOwner = $curUser ? ($curUser->ownerProfile ?: \App\Models\Owner::where('email', $curUser->email)->first()) : null;
        $isSuper = $curUser && $curUser->isSuperAdmin();

        $canDashboard = $isSuper || ($curOwner && $curOwner->hasPermission('dashboard', 'view'));
        $canVehicles = $isSuper || ($curOwner && $curOwner->hasPermission('vehicles', 'view'));
        $canBookings = $isSuper || ($curOwner && $curOwner->hasPermission('bookings', 'view'));
        $canPayments = $isSuper || ($curOwner && $curOwner->hasPermission('payments', 'view'));
        $canCustomers = $isSuper || ($curOwner && $curOwner->hasPermission('customers', 'view'));
        $canProfile = $isSuper || ($curOwner && $curOwner->hasPermission('profile', 'view'));
        $canReports = $isSuper || ($curOwner && $curOwner->hasPermission('reports', 'view'));
        $canSettings = $isSuper || ($curOwner && $curOwner->hasPermission('settings', 'view'));
    @endphp

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" 
         x-cloak
         @click="sidebarOpen = false" 
         class="fixed inset-0 z-40 bg-black/50 lg:hidden backdrop-blur-xs transition-opacity"></div>

    <!-- Sidebar (#0B1B3A Dark Navy) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-[#0B1B3A] text-white flex flex-col justify-between transition-transform duration-200 ease-in-out shrink-0">
        
        <div>
            <!-- RideRent Logo with Dynamic Logged-in User Name (Centered for Every User) -->
            <div class="h-20 flex items-center justify-center px-4 py-3 border-b border-white/10 relative shrink-0">
                <a href="{{ route('user.dashboard') }}" class="flex flex-col items-center justify-center w-full group select-none focus:outline-none transition-transform duration-150 hover:scale-[1.02]">
                    <div class="text-center py-1">
                        <div class="text-2xl sm:text-[26px] font-black italic tracking-tight leading-none text-white">
                            Ride<span class="text-[#FFC21A]">Rent</span>
                        </div>
                        <div class="text-[10px] sm:text-[11px] font-extrabold uppercase tracking-wider text-[#FFC21A] mt-1.5 leading-none truncate max-w-[210px]">
                            {{ strtoupper($curOwner ? $curOwner->name : ($curUser ? $curUser->name : 'USER')) }}
                        </div>
                    </div>
                </a>
                <button @click="sidebarOpen = false" class="lg:hidden absolute right-3 text-gray-400 hover:text-white p-1 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links (Exact 8 Modules: Dashboard, Manage Vehicles, Bookings, Payments, Customers, User Profile, Reports, Settings) -->
            <nav class="p-3 space-y-1 text-xs font-bold">
                <!-- 1. Dashboard -->
                @if($canDashboard)
                    <a href="{{ route('user.dashboard') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*dashboard*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Dashboard</span>
                    </a>
                @endif

                <!-- 2. Bookings -->
                @if($canBookings)
                    <a href="{{ route('user.bookings.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*bookings*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <span>Bookings</span>
                    </a>
                @endif

                <!-- 3. Manage Vehicles -->
                @if($canVehicles)
                    <a href="{{ route('user.vehicles.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*vehicles*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span>Manage Vehicles</span>
                    </a>
                @endif

                <!-- 4. Payments -->
                @if($canPayments)
                    <a href="{{ route('user.payments.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*payments*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Payments</span>
                    </a>
                @endif

                <!-- 5. Customers -->
                @if($canCustomers)
                    <a href="{{ route('user.customers.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*customers*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span>Customers</span>
                    </a>
                @endif

                <!-- 6. User Profile -->
                @if($canProfile)
                    <a href="{{ route('user.profile') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*profile*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        <span>User Profile</span>
                    </a>
                @endif

                <!-- 7. Reports -->
                @if($canReports)
                    <a href="{{ route('user.reports.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*reports*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Reports</span>
                    </a>
                @endif

                <!-- 8. Settings -->
                @if($canSettings)
                    <a href="{{ route('user.settings.index') }}" 
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl transition-all duration-150 {{ request()->routeIs('*settings*') ? 'bg-[#FFC21A] text-[#0B1B3A] shadow-xs font-extrabold' : 'text-gray-300 hover:bg-[#142646] hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>Settings</span>
                    </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer -->
        <div class="p-3 border-t border-[#142646] space-y-1.5 shrink-0">
            <!-- User Info Pill -->
            <div class="flex items-center gap-2.5 p-2 rounded-xl bg-white/5">
                <div class="w-8 h-8 rounded-lg bg-[#FFC21A] text-[#0B1B3A] font-black text-xs flex items-center justify-center shrink-0">
                    {{ strtoupper(substr($curOwner ? $curOwner->name : ($curUser ? $curUser->name : 'U'), 0, 2)) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-black text-white truncate">{{ $curOwner ? $curOwner->name : ($curUser ? $curUser->name : 'User') }}</p>
                    <p class="text-[10px] text-gray-400 truncate">{{ $curUser ? $curUser->email : 'user@riderent.com' }}</p>
                </div>
            </div>

            <!-- Customer Website Link -->
            <a href="http://localhost:5173" target="_blank"
               class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-gray-300 hover:text-white hover:bg-[#142646] transition font-semibold text-xs">
                <svg class="w-4 h-4 text-[#FFC21A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Customer Website</span>
            </a>

            <!-- Logout -->
            <form action="{{ route('user.logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-rose-400 hover:bg-rose-950/40 transition font-semibold text-xs text-left cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <!-- Top Navbar with Logged-in User Details -->
        <header class="h-20 bg-white border-b border-gray-200/80 px-6 sm:px-8 flex items-center justify-between shrink-0 sticky top-0 z-30 shadow-2xs">
            <div class="flex items-center gap-3.5">
                <button @click="sidebarOpen = true" class="p-2 rounded-xl text-gray-600 hover:bg-gray-100 lg:hidden cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h2 class="text-base sm:text-lg font-black text-[#0B1B3A] tracking-tight uppercase leading-tight">@yield('header_title', 'USER DASHBOARD')</h2>
                    <p class="text-[12px] font-semibold text-gray-400 leading-none mt-0.5">RideRent User Console</p>
                </div>
            </div>

            <div class="flex items-center gap-3.5 sm:gap-5">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 text-xs font-black border border-emerald-200 shadow-2xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Fleet Active</span>
                </span>

                <div class="h-7 w-px bg-gray-200 hidden sm:block"></div>

                <!-- Logged-in Owner Name, Profile Photo, Email in Header (Requirement 6) -->
                <div class="flex items-center gap-3">
                    @if($curOwner && $curOwner->profile_image)
                        <img src="{{ asset($curOwner->profile_image) }}" alt="{{ $curOwner->name }}" class="w-10 h-10 rounded-full object-cover border border-gray-200 shadow-2xs">
                    @else
                        <div class="w-10 h-10 rounded-full bg-[#0B1B3A] text-[#FFC21A] flex items-center justify-center font-black text-sm shadow-2xs border border-gray-200 shrink-0">
                            {{ strtoupper(substr($curOwner ? $curOwner->name : ($curUser ? $curUser->name : 'U'), 0, 2)) }}
                        </div>
                    @endif
                    <div class="text-left hidden md:block">
                        <p class="text-xs font-black text-[#0B1B3A] leading-tight">{{ $curOwner ? $curOwner->name : ($curUser ? $curUser->name : 'User') }}</p>
                        <p class="text-[11px] text-gray-400 font-semibold leading-tight truncate max-w-[170px]">{{ $curUser ? $curUser->email : 'user@riderent.com' }}</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mx-6 sm:mx-8 mt-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center justify-between shadow-2xs">
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="mx-6 sm:mx-8 mt-5 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold flex items-center justify-between shadow-2xs">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Body Content -->
        <main class="flex-1 p-6 sm:p-8">
            @yield('content')
        </main>
    </div>

</body>
</html>
