@extends('user_admin.layouts.app')

@section('title', 'User Admin Dashboard')

@section('content')
<div class="space-y-8">

    <!-- ================= ROW 1: 3 SUMMARY CARDS MATCHING SCREENSHOT ================= -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- 1. Total Customers (Blue Card) -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md">
            <div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Customers</p>
                <h3 class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">{{ number_format($totalCustomers) }}</h3>
            </div>
            <a href="{{ route('user-admin.customers.index') }}" class="p-2 text-gray-300 hover:text-blue-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <!-- 2. Total Bookings (Green Card) -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md">
            <div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z"/>
                        <circle cx="7.5" cy="14.5" r="1.5"/>
                        <circle cx="16.5" cy="14.5" r="1.5"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Bookings</p>
                <h3 class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">{{ number_format($totalBookings) }}</h3>
            </div>
            <a href="{{ route('user-admin.bookings.index') }}" class="p-2 text-gray-300 hover:text-emerald-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <!-- 3. Total Users (Purple Card) -->
        <a href="{{ route('super-admin.user-permissions.index') }}" 
           class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md hover:border-purple-300 group cursor-pointer block">
            <div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4 group-hover:bg-purple-100 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider group-hover:text-purple-600 transition">Total Users</p>
                <h3 class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">{{ number_format($totalOwners) }}</h3>
            </div>
            <div class="p-2 text-gray-300 group-hover:text-purple-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

    </div>

    <!-- ================= ROW 2: RECENT BOOKINGS & RIDERENT BANNER MATCHING SCREENSHOT ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <!-- Left: Recent Bookings List Card (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-base font-black text-[#0B1B3A] tracking-tight">Recent Bookings</h2>
                        <p class="text-xs text-gray-400 font-medium">Latest vehicle booking reservations</p>
                    </div>
                    <a href="{{ route('user-admin.bookings.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                        <span>View All</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div class="divide-y divide-gray-100">
                    @forelse($recentBookings->take(4) as $b)
                        @php
                            $vName = $b->vehicle ? $b->vehicle->name : 'RideRent Vehicle #' . $b->id;
                            $vType = ucfirst($b->vehicle?->type ?? 'Car');
                            $vImage = $b->vehicle?->primary_image ?? asset('images/admin/' . (strtolower($vType) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
                            $st = strtolower($b->status ?? 'confirmed');
                            $badgeClass = match($st) {
                                'confirmed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'completed' => 'bg-blue-50 text-blue-700 border-blue-200',
                                default => 'bg-gray-50 text-gray-700 border-gray-200',
                            };
                        @endphp
                        <div class="py-3.5 flex items-center justify-between">
                            <div class="flex items-center gap-3.5">
                                <img src="{{ $vImage }}" 
                                     alt="{{ $vName }}" 
                                     loading="lazy"
                                     class="w-12 h-9 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0 shadow-2xs"
                                     onerror="this.onerror=null; this.src='{{ asset('images/admin/' . (strtolower($vType) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg')) }}';">
                                <div>
                                    <h4 class="text-xs font-bold text-[#0B1B3A]">{{ $vName }}</h4>
                                    <p class="text-[11px] text-gray-400 font-medium">Customer: {{ $b->customer_name ?: ($b->user ? $b->user->name : 'Registered Customer') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-3">
                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg border {{ $badgeClass }}">
                                    {{ ucfirst($st) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="py-4 text-center text-xs text-gray-400">No recent bookings recorded.</div>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 mt-2 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                <span>Showing live booking records</span>
                <a href="{{ route('user-admin.bookings.index') }}" class="font-bold text-[#0B1B3A] hover:underline">
                    View All &rarr;
                </a>
            </div>
        </div>

        <!-- Right: RideRent Promo Banner Card (5 cols) matching Screenshot -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#0B1B3A] via-[#0E2246] to-[#070F1E] rounded-2xl p-7 text-white flex flex-col justify-between relative overflow-hidden shadow-md">
            <!-- Background Skyline -->
            <div class="absolute inset-x-0 bottom-0 h-32 opacity-15 pointer-events-none">
                <svg viewBox="0 0 400 150" fill="currentColor" class="w-full h-full">
                    <rect x="20" y="50" width="30" height="100" />
                    <rect x="60" y="20" width="40" height="130" />
                    <rect x="110" y="60" width="25" height="90" />
                    <rect x="145" y="40" width="35" height="110" />
                    <rect x="190" y="10" width="45" height="140" />
                    <rect x="245" y="50" width="30" height="100" />
                    <rect x="285" y="30" width="40" height="120" />
                    <rect x="335" y="55" width="35" height="95" />
                </svg>
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-6 h-6 text-[#FFC21A]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z"/>
                    </svg>
                    <span class="text-xl font-black text-white">Ride<span class="text-[#FFC21A]">Rent</span></span>
                </div>
                <h3 class="text-xl font-black tracking-tight text-white mt-3">
                    Your Trusted Rental Partner
                </h3>
                <p class="text-xs text-gray-300 mt-2 leading-relaxed">
                    Premium car and bike rental platform empowering flexible mobility across major Gujarat and national hubs.
                </p>
            </div>

            <div class="relative z-10 mt-6 pt-5 border-t border-white/10 flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase font-extrabold tracking-widest text-[#FFC21A]">Live Hubs</span>
                    <p class="text-xs font-bold text-white mt-0.5">Ahmedabad, Surat, Vadodara + 3 more</p>
                </div>
                <a href="{{ route('user-admin.customers.index') }}" class="px-4 py-2 bg-[#FFC21A] text-[#0B1B3A] rounded-xl text-xs font-black shadow-xs hover:bg-[#E5AC0F] transition">
                    Explore
                </a>
            </div>
        </div>

    </div>

    <!-- ================= ROW 3: DETAILED TABLES & FLEET OVERVIEW ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Latest Customers Table -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-black text-[#0B1B3A]">Latest Registered Users</h3>
                <a href="{{ route('user-admin.customers.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">View All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="border-b border-gray-100 text-gray-400 uppercase text-[10px] font-bold">
                            <th class="pb-2.5">User</th>
                            <th class="pb-2.5">Role</th>
                            <th class="pb-2.5">Joined</th>
                            <th class="pb-2.5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach(($latestUsers ?? collect())->take(5) as $u)
                            <tr>
                                <td class="py-3 font-bold text-[#0B1B3A]">
                                    <div class="truncate max-w-[140px]">{{ $u->name }}</div>
                                    <div class="text-[10px] text-gray-400 font-normal truncate max-w-[140px]">{{ $u->email }}</div>
                                </td>
                                <td class="py-3 font-semibold text-gray-600 capitalize">{{ $u->role }}</td>
                                <td class="py-3 text-gray-400">{{ $u->created_at ? $u->created_at->format('M d, Y') : 'Recent' }}</td>
                                <td class="py-3 text-right">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $u->is_blocked ? 'bg-rose-50 text-rose-600' : 'bg-emerald-50 text-emerald-600' }}">
                                        {{ $u->is_blocked ? 'Blocked' : 'Active' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Vehicle Fleet Status -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-black text-[#0B1B3A]">Fleet Availability Overview</h3>
                    <span class="text-xs font-bold text-gray-400">Total: {{ $totalVehicles }}</span>
                </div>
                
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-xs font-bold mb-1">
                            <span class="text-[#0B1B3A]">Available Vehicles</span>
                            <span class="text-emerald-600">{{ $availableVehicles }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                            <div class="bg-emerald-500 h-2.5 rounded-full" style="width: {{ $totalVehicles > 0 ? ($availableVehicles / $totalVehicles) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-bold mb-1">
                            <span class="text-[#0B1B3A]">Booked / On Trip</span>
                            <span class="text-blue-600">{{ $bookedVehicles }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                            <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $totalVehicles > 0 ? ($bookedVehicles / $totalVehicles) * 100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex justify-between text-xs font-bold mb-1">
                            <span class="text-[#0B1B3A]">Hidden / Maintenance</span>
                            <span class="text-rose-600">{{ $hiddenVehicles }}</span>
                        </div>
                        <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                            <div class="bg-rose-500 h-2.5 rounded-full" style="width: {{ $totalVehicles > 0 ? ($hiddenVehicles / $totalVehicles) * 100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 mt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                <span>Database vehicles count: {{ $totalVehicles }} units</span>
                <span class="font-bold text-emerald-600">Active Fleet</span>
            </div>
        </div>

    </div>

</div>
@endsection
