@extends('admin.layouts.app')

@section('title', 'Super Administrator Dashboard')

@section('content')
<div class="space-y-8">

    <!-- ================= ROW 1: 4 WHITE SUMMARY CARDS MATCHING SCREENSHOT ================= -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- CARD 1 – ACTIVE BOOKINGS (Blue Car Icon) -->
        <a href="{{ request()->routeIs('admin.*') ? route('admin.bookings.index') : route('super-admin.bookings.index') }}"
           class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md hover:border-blue-300 group cursor-pointer block">
            <div>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center mb-4 group-hover:bg-blue-100 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z"/>
                        <circle cx="7.5" cy="14.5" r="1.5"/>
                        <circle cx="16.5" cy="14.5" r="1.5"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider group-hover:text-blue-600 transition">Active Bookings</p>
                <h3 id="stat-active-bookings" class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">{{ $activeBookingsCount }}</h3>
            </div>
            <div class="p-2 text-gray-300 group-hover:text-blue-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

        <!-- CARD 2 – TOTAL CUSTOMERS (Green People Icon) -->
        <a href="{{ request()->routeIs('admin.*') ? route('admin.customers.index') : route('super-admin.customers.index') }}"
           class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md hover:border-emerald-300 group cursor-pointer block">
            <div>
                <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center mb-4 group-hover:bg-emerald-100 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider group-hover:text-emerald-600 transition">Total Customers</p>
                <h3 id="stat-total-customers" class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">{{ number_format($totalCustomers) }}</h3>
            </div>
            <div class="p-2 text-gray-300 group-hover:text-emerald-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

        <!-- CARD 3 – TOTAL USERS (Purple People Icon) -->
        <a href="{{ request()->routeIs('admin.*') ? route('admin.user-permissions.index') : route('super-admin.user-permissions.index') }}"
           class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md hover:border-purple-300 group cursor-pointer block">
            <div>
                <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center mb-4 group-hover:bg-purple-100 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider group-hover:text-purple-600 transition">Total Users</p>
                <h3 id="stat-total-owners" class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">{{ number_format($totalOwners) }}</h3>
            </div>
            <div class="p-2 text-gray-300 group-hover:text-purple-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                 
            </div>
        </a>
        <!-- CARD 4 – TOTAL REVENUE (Teal/Green Money Bag Icon) -->

        <a href="{{ request()->routeIs('admin.*') ? route('admin.payments.index') : route('super-admin.payments.index') }}"
           class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex items-center justify-between transition hover:shadow-md hover:border-teal-300 group cursor-pointer block">
            <div>
                <div class="w-12 h-12 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center mb-4 group-hover:bg-teal-100 transition">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1 16h-2v-1c-1.39-.17-2.5-1.14-2.5-2.5 0-1.66 1.34-2.5 3-2.5 1.1 0 1.5-.4 1.5-1 0-.55-.45-1-1-1s-1.5.3-2 .8l-1.4-1.4c.9-.9 2-1.3 3.4-1.4V8h2v1c1.3.2 2.5 1.1 2.5 2.5 0 1.6-1.3 2.5-3 2.5-1.1 0-1.5.4-1.5 1 0 .55.45 1 1 1s1.6-.3 2.1-.8l1.4 1.4c-.9.9-2 1.3-3.5 1.4v1z"/>
                    </svg>
                </div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider group-hover:text-teal-600 transition">Total Revenue</p>
                <h3 id="stat-total-revenue" class="text-3xl font-black text-[#0B1B3A] tracking-tight mt-1">₹{{ number_format($totalRevenue) }}</h3>
            </div>
            <div class="p-2 text-gray-300 group-hover:text-teal-600 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </div>
        </a>

    </div>

    <!-- ================= ROW 2: BOOKING OVERVIEW CHART & RECENT BOOKINGS MATCHING SCREENSHOT ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <!-- Left: Booking Overview Line Chart Card (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-black text-[#0B1B3A] tracking-tight">Booking Overview</h2>
                        <p class="text-xs text-gray-400 font-medium">Monthly booking performance metrics</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <select class="text-xs font-bold text-gray-600 bg-gray-50 border border-gray-200 rounded-xl px-3 py-1.5 focus:outline-none focus:border-[#FFC21A]">
                            <option>This Year</option>
                            <option>Last 6 Months</option>
                        </select>
                    </div>
                </div>

                <!-- Smooth Chart Canvas -->
                <div class="h-64 sm:h-72 w-full pt-2">
                    <canvas id="overviewChart"></canvas>
                </div>
            </div>

            <div class="pt-4 mt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                <div class="flex items-center gap-4">
                    <div class="flex items-center gap-1.5 font-semibold text-[#0B1B3A]">
                        <span class="w-3 h-3 rounded-full bg-blue-500 inline-block"></span>
                        <span>Monthly Bookings</span>
                    </div>
                    <div class="flex items-center gap-1.5 font-semibold text-emerald-600">
                        <span class="w-3 h-3 rounded-full bg-emerald-500 inline-block"></span>
                        <span>Revenue Growth</span>
                    </div>
                </div>
                <span class="text-[11px] font-bold text-gray-400">Jan – Dec</span>
            </div>
        </div>

        <!-- Right: Recent Bookings List Card (5 cols) -->
        <div class="lg:col-span-5 bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h2 class="text-base font-black text-[#0B1B3A] tracking-tight">Recent Bookings</h2>
                        <p class="text-xs text-gray-400 font-medium">Live customer booking feed</p>
                    </div>
                    <a href="{{ route('super-admin.bookings.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700 flex items-center gap-1 transition">
                        <span>View All</span>
                        <span>&rarr;</span>
                    </a>
                </div>

                <div id="recent-bookings-list" class="divide-y divide-gray-100">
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
                                    <p class="text-[11px] text-gray-400 font-medium">Customer: {{ $b->customer_name ?: ($b->user ? $b->user->name : 'Customer') }}</p>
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
                <span id="recent-bookings-footer">Showing {{ min(4, $recentBookings->count()) }} of {{ $newOrdersCount }} orders</span>
            </div>
        </div>

    </div>

    <!-- ================= ROW 3: QUICK ACTIONS & RIDERENT BANNER MATCHING SCREENSHOT ================= -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        
        <!-- Left: Quick Actions (7 cols) -->
        <div class="lg:col-span-7 bg-white rounded-2xl p-6 border border-gray-100 shadow-xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-black text-[#0B1B3A] tracking-tight mb-4">Quick Actions</h3>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <a href="{{ route('super-admin.bookings.index') }}" 
                       class="p-4 rounded-xl border border-gray-100 hover:border-[#FFC21A] hover:bg-amber-50/20 transition flex flex-col items-center justify-center text-center group">
                        <svg class="w-6 h-6 text-[#0B1B3A] group-hover:text-amber-600 mb-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span class="text-xs font-bold text-[#0B1B3A]">View Bookings</span>
                    </a>

                    <a href="{{ route('super-admin.fleet.index') }}" 
                       class="p-4 rounded-xl border border-gray-100 hover:border-[#FFC21A] hover:bg-amber-50/20 transition flex flex-col items-center justify-center text-center group">
                        <svg class="w-6 h-6 text-[#0B1B3A] group-hover:text-amber-600 mb-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span class="text-xs font-bold text-[#0B1B3A]">Add Vehicle</span>
                    </a>

                    <a href="{{ route('super-admin.reports.index') }}" 
                       class="p-4 rounded-xl border border-gray-100 hover:border-[#FFC21A] hover:bg-amber-50/20 transition flex flex-col items-center justify-center text-center group">
                        <svg class="w-6 h-6 text-[#0B1B3A] group-hover:text-amber-600 mb-2 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-xs font-bold text-[#0B1B3A]">Generate Report</span>
                    </a>
                </div>
            </div>

            <div class="pt-4 mt-2 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                <span>Fast administrator shortcuts</span>
                <span class="text-emerald-600 font-bold">System Online</span>
            </div>
        </div>

        <!-- Right: RideRent Promotional Banner (5 cols) -->
        <div class="lg:col-span-5 bg-gradient-to-br from-[#0B1B3A] via-[#0E2246] to-[#070F1E] rounded-2xl p-7 text-white flex flex-col justify-between relative overflow-hidden shadow-md">
            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-2">
                    <svg class="w-6 h-6 text-[#FFC21A]" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5h-11c-.66 0-1.21.42-1.42 1.01L3 12v8c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-1h12v1c0 .55.45 1 1 1h1c.55 0 1-.45 1-1v-8l-2.08-5.99zM6.85 7h10.29l1.04 3H5.81l1.04-3zM19 17H5v-4.66l.12-.34h13.77l.11.34V17z"/>
                    </svg>
                    <span class="text-xl font-black text-white">Ride<span class="text-[#FFC21A]">Rent</span></span>
                </div>
                <h3 class="text-xl font-black tracking-tight text-white mt-3">
                    Drive. Rent. Explore.
                </h3>
                <p class="text-xs text-gray-300 mt-2 leading-relaxed">
                    Fleet management engine for automated vehicle dispatch, revenue tracking, and owner settlement analytics.
                </p>
            </div>

            <div class="relative z-10 mt-6 pt-5 border-t border-white/10 flex items-center justify-between">
                <div>
                    <span class="text-[10px] uppercase font-extrabold tracking-widest text-[#FFC21A]">Fleet Units</span>
                    <p class="text-xs font-bold text-white mt-0.5">{{ $totalVehicles }} Active Vehicles ({{ $totalCars }} Cars, {{ $totalBikes }} Bikes)</p>
                </div>
                <a href="{{ route('super-admin.fleet.index') }}" class="px-4 py-2 bg-[#FFC21A] text-[#0B1B3A] rounded-xl text-xs font-black shadow-xs hover:bg-[#E5AC0F] transition">
                    Manage Fleet
                </a>
            </div>
        </div>

    </div>

    <!-- ================= ROW 4: CITY HUB ALLOCATION ================= -->
    <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-xs">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-sm font-black text-[#0B1B3A]">City Hub Fleet Allocation</h3>
                <p class="text-xs text-gray-400 font-medium">Real-time cars and bikes distributed across active service cities</p>
            </div>
            <a href="{{ route('super-admin.cities.index') }}" class="text-xs font-bold text-blue-600 hover:text-blue-700">Manage Cities &rarr;</a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach($cityDistribution as $hub)
                <div class="p-4 rounded-xl bg-gray-50/70 border border-gray-100 text-center hover:border-amber-400 hover:bg-white transition">
                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block mb-2"></span>
                    <h4 class="text-xs font-black text-[#0B1B3A]">{{ $hub['city'] ?? $hub['name'] ?? 'City' }}</h4>
                    <p class="text-[11px] font-semibold text-gray-500 mt-1">
                        {{ $hub['cars'] }} Cars • {{ $hub['bikes'] }} Bikes
                    </p>
                </div>
            @endforeach
        </div>
    </div>

</div>

<!-- Chart Script -->
@push('scripts')
<script>
    function renderOverviewChart() {
        if (typeof Chart === 'undefined') {
            setTimeout(renderOverviewChart, 150);
            return;
        }
        const ctx = document.getElementById('overviewChart');
        if (!ctx) return;

        const months = {!! json_encode($months) !!};
        const monthlyRevenue = {!! json_encode($monthlyRevenue) !!};
        const monthlyUtilisation = {!! json_encode($monthlyUtilisation) !!};

        // Scale booking numbers nicely for visualization
        const bookingTrends = monthlyUtilisation.map(u => Math.round(u * 1.5));

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    {
                        label: 'Bookings',
                        data: bookingTrends,
                        borderColor: '#3B82F6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#3B82F6',
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Bookings: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { font: { weight: 'bold', size: 11 } }
                    },
                    y: {
                        grid: { color: 'rgba(0,0,0,0.04)' },
                        ticks: { font: { size: 10 } }
                    }
                }
            }
        });
    }

    if (document.readyState === 'complete' || document.readyState === 'interactive') {
        renderOverviewChart();
    } else {
        window.addEventListener('DOMContentLoaded', renderOverviewChart);
    }

    (function initLiveDashboardStats() {
        const liveStatsUrl = @json(request()->routeIs('admin.*') ? route('admin.dashboard.live-stats') : route('super-admin.dashboard.live-stats'));
        const statusStyles = {
            confirmed: 'bg-emerald-50 text-emerald-700 border-emerald-200',
            pending: 'bg-amber-50 text-amber-700 border-amber-200',
            completed: 'bg-blue-50 text-blue-700 border-blue-200'
        };

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        async function refreshDashboardStats() {
            try {
                const res = await fetch(liveStatsUrl, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    cache: 'no-store'
                });
                if (!res.ok) return;
                const data = await res.json();
                if (!data || !data.success || !data.stats) return;

                const s = data.stats;
                const activeEl = document.getElementById('stat-active-bookings');
                const customersEl = document.getElementById('stat-total-customers');
                const ownersEl = document.getElementById('stat-total-owners');
                const revenueEl = document.getElementById('stat-total-revenue');
                const listEl = document.getElementById('recent-bookings-list');
                const footerEl = document.getElementById('recent-bookings-footer');

                if (activeEl && s.active_bookings !== undefined) activeEl.textContent = s.active_bookings;
                if (customersEl && s.total_customers !== undefined) customersEl.textContent = s.total_customers;
                if (ownersEl && s.total_owners !== undefined) ownersEl.textContent = s.total_owners;
                if (revenueEl && s.total_revenue !== undefined) revenueEl.textContent = s.total_revenue;

                if (listEl && Array.isArray(data.recent_bookings)) {
                    const top4 = data.recent_bookings.slice(0, 4);
                    if (top4.length === 0) {
                        listEl.innerHTML = '<div class="py-4 text-center text-xs text-gray-400">No recent bookings recorded.</div>';
                    } else {
                        listEl.innerHTML = top4.map(b => {
                            const st = (b.status_lower || b.status || 'confirmed').toLowerCase();
                            const badgeClass = statusStyles[st] || 'bg-gray-50 text-gray-700 border-gray-200';
                            const imgSrc = escapeHtml(b.vehicle_image || b.fallback_image || '');
                            const fallbackSrc = escapeHtml(b.fallback_image || '');
                            return `
                                <div class="py-3.5 flex items-center justify-between">
                                    <div class="flex items-center gap-3.5">
                                        <img src="${imgSrc}"
                                             alt="${escapeHtml(b.vehicle)}"
                                             loading="lazy"
                                             class="w-12 h-9 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0 shadow-2xs"
                                             onerror="this.onerror=null; this.src='${fallbackSrc}';">
                                        <div>
                                            <h4 class="text-xs font-bold text-[#0B1B3A]">${escapeHtml(b.vehicle)}</h4>
                                            <p class="text-[11px] text-gray-400 font-medium">Customer: ${escapeHtml(b.customer)}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <span class="px-2.5 py-1 text-[11px] font-bold rounded-lg border ${badgeClass}">
                                            ${escapeHtml(b.status)}
                                        </span>
                                    </div>
                                </div>`;
                        }).join('');
                    }
                    if (footerEl && s.new_orders !== undefined) {
                        footerEl.textContent = `Showing ${top4.length} of ${s.new_orders} orders`;
                    }
                }
            } catch (e) {
                // Silent fail on transient network error
            }
        }

        setInterval(refreshDashboardStats, 3000);
        window.addEventListener('focus', refreshDashboardStats);
    })();
</script>
@endpush
@endsection
