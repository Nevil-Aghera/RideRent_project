<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sub-Agent Panel') — RideRent</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F0FDF4]/40 text-[#082222] min-h-screen flex antialiased" x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-cloak x-show="sidebarOpen" 
          @click="sidebarOpen = false" 
          class="fixed inset-0 z-40 bg-black/60 backdrop-blur-xs lg:hidden transition-opacity">
    </div>

    <!-- RideRent Dark Teal / Emerald Sidebar (#082222) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed top-0 bottom-0 left-0 z-50 w-64 bg-[#082222] text-teal-100 flex flex-col transition-transform duration-300 ease-in-out border-r border-[#0e3b3b] shadow-xl">
        
        <!-- Brand Header: RideRent SUB-AGENT PANEL -->
        <div class="h-20 flex items-center justify-between px-6 border-b border-[#0e3b3b]">
            <a href="{{ route('agent.dashboard') }}" class="flex flex-col group">
                <div class="flex items-baseline">
                    <span class="text-2xl font-black text-white tracking-tight">Ride</span>
                    <span class="text-2xl font-black text-[#10B981] tracking-tight">Rent</span>
                </div>
                <div class="flex items-center gap-1.5 mt-0.5">
                    <span class="w-1.5 h-1.5 rounded-full bg-[#10B981]"></span>
                    <span class="text-[10px] tracking-widest font-extrabold text-teal-300 uppercase">
                        SUB-AGENT PANEL
                    </span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-teal-400 hover:text-white p-1 cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Sidebar Navigation Menu with #10B981 Emerald Active Pill -->
        <nav class="flex-1 px-3.5 py-6 space-y-1.5 overflow-y-auto text-sm">

            @php
                $user = auth()->user();
                $agentCity = $user->cityRelation?->name ?? $user->city ?? 'Ahmedabad';
                $pendingCount = \App\Models\Booking::where(function ($q) use ($agentCity, $user) {
                    $q->where('pickup_city', $agentCity)
                      ->orWhere('sub_agent_id', $user->id)
                      ->orWhereHas('vehicle', fn($vq) => $vq->where('city', $agentCity));
                })->where('status', 'pending')->count();
            @endphp

            <!-- 1. Dashboard -->
            <a href="{{ route('agent.dashboard') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.dashboard') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </div>
            </a>

            <!-- 2. Pending Approvals -->
            <a href="{{ route('agent.pending') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.pending') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Pending Approvals</span>
                </div>
                @if($pendingCount > 0)
                    <span class="px-2 py-0.5 text-xs font-black rounded-full bg-amber-400 text-stone-900 animate-pulse">
                        {{ $pendingCount }}
                    </span>
                @endif
            </a>

            <!-- 3. My Bookings -->
            <a href="{{ route('agent.bookings') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.bookings') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <span>My Bookings</span>
                </div>
            </a>

            <!-- 4. City Customers -->
            <a href="{{ route('agent.customers') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.customers') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>City Customers</span>
                </div>
            </a>

            <!-- 5. City Vehicles -->
            <a href="{{ route('agent.vehicles') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.vehicles') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <span>City Vehicles</span>
                </div>
            </a>

            <!-- 6. Reports -->
            <a href="{{ route('agent.reports') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.reports') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    <span>Reports</span>
                </div>
            </a>

            <!-- 7. Profile -->
            <a href="{{ route('agent.profile') }}"
               class="flex items-center justify-between px-4 py-2.5 rounded-xl font-bold transition-all duration-150 {{ request()->routeIs('agent.profile') ? 'bg-[#10B981] text-white shadow-md shadow-emerald-900/30' : 'text-teal-200 hover:text-white hover:bg-[#0e3b3b]' }}">
                <div class="flex items-center gap-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Profile</span>
                </div>
            </a>

            <!-- Customer Website & Logout -->
            <div class="pt-4 mt-4 border-t border-[#0e3b3b] space-y-1">
                <a href="http://localhost:5173" target="_blank"
                   class="flex items-center gap-3 px-4 py-2 rounded-xl text-teal-300 hover:text-white hover:bg-[#0e3b3b] transition font-semibold text-xs">
                    <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    <span>Customer Website</span>
                </a>

                <form action="{{ route('agent.logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full flex items-center gap-3 px-4 py-2 rounded-xl text-rose-300 hover:text-white hover:bg-rose-950/40 transition font-bold text-xs cursor-pointer">
                        <svg class="w-4 h-4 text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Log Out</span>
                    </button>
                </form>
            </div>
        </nav>

        <!-- Sub-Agent City Footer Card -->
        <div class="p-4 border-t border-[#0e3b3b] bg-[#061a1a]">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-[#10B981] font-black flex items-center justify-center border border-emerald-500/30 text-base">
                    {{ substr($user->name ?? 'A', 0, 1) }}
                </div>
                <div class="truncate text-xs">
                    <p class="font-extrabold text-white truncate">{{ $user->name ?? 'Sub-Agent' }}</p>
                    <p class="text-teal-400 text-[11px] font-medium flex items-center gap-1">
                        <span>📍</span> <span class="truncate">{{ $agentCity }}</span>
                    </p>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0 lg:pl-64">

        <!-- Top Header Bar with Assigned City & Sub-Agent Name Badge -->
        <header class="h-20 bg-white border-b border-gray-200 px-6 sm:px-8 flex items-center justify-between sticky top-0 z-30 shadow-xs">
            
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-gray-500 hover:text-gray-800 p-1 cursor-pointer">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="text-lg font-black text-[#082222] tracking-tight">@yield('page_title', 'Sub-Agent Dashboard')</h1>
                    <p class="text-xs text-gray-400 hidden sm:block">Manage bookings, fleet, and customers for {{ $agentCity }}</p>
                </div>
            </div>

            <!-- Header Right: City Badge & User Status -->
            <div class="flex items-center gap-3 sm:gap-4">
                
                <!-- Assigned City Badge -->
                <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-emerald-100 text-emerald-900 border border-emerald-300 font-extrabold text-xs shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>City: {{ $agentCity }}</span>
                </div>

                <!-- Sub-Agent Identity Badge -->
                <div class="hidden md:flex items-center gap-2 pl-3 border-l border-gray-200 text-xs">
                    <div class="w-8 h-8 rounded-full bg-[#082222] text-[#10B981] font-black flex items-center justify-center text-xs">
                        {{ substr($user->name ?? 'A', 0, 1) }}
                    </div>
                    <div>
                        <p class="font-extrabold text-gray-900 leading-none">{{ $user->name ?? 'Sub-Agent' }}</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mt-0.5">SUB-AGENT</p>
                    </div>
                </div>

                <!-- Quick Logout -->
                <form action="{{ route('agent.logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            title="Log Out"
                            class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 sm:px-8 pt-5">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold rounded-2xl flex items-center justify-between shadow-xs mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold rounded-2xl flex items-center justify-between shadow-xs mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @if(session('info'))
                <div class="p-4 bg-blue-50 border border-blue-200 text-blue-800 text-sm font-bold rounded-2xl flex items-center justify-between shadow-xs mb-4">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ session('info') }}</span>
                    </div>
                </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="flex-1 px-6 sm:px-8 pb-10">
            @yield('content')
        </main>
    </div>

</body>
</html>
