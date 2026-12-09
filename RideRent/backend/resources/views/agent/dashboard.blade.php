@extends('agent.layouts.app')

@section('title', 'Sub-Agent Dashboard (' . $agentCity . ')')
@section('page_title', 'Sub-Agent Console')

@section('content')
<div class="space-y-6">

    <!-- 4 Dashboard Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        
        <!-- Card 1: Today's Orders / Pending -->
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Pending Approvals</p>
                <h3 class="text-3xl font-black text-amber-500 mt-1">{{ $pendingApprovalsCount }}</h3>
                <p class="text-[11px] font-semibold text-gray-500 mt-1">Requires your approval</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Card 2: City Revenue -->
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">{{ $agentCity }} Revenue</p>
                <h3 class="text-3xl font-black text-emerald-600 mt-1">₹{{ number_format($cityRevenue) }}</h3>
                <p class="text-[11px] font-semibold text-gray-500 mt-1">From city bookings</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Card 3: City Customers -->
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">City Customers</p>
                <h3 class="text-3xl font-black text-[#082222] mt-1">{{ count($cityCustomers) }}</h3>
                <p class="text-[11px] font-semibold text-gray-500 mt-1">Registered in {{ $agentCity }}</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-teal-50 text-[#10B981] flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Card 4: Fleet Units -->
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-gray-400">{{ $agentCity }} Fleet</p>
                <div class="flex items-baseline gap-2 mt-1">
                    <h3 class="text-3xl font-black text-[#082222]">{{ $availableUnits }}</h3>
                    <span class="text-xs font-bold text-gray-400">/ {{ $fleetUnits }} total</span>
                </div>
                <p class="text-[11px] font-semibold text-emerald-600 mt-1">
                    {{ $availableUnits }} Available, {{ $onTripUnits }} On Trip
                </p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>

    </div>

    <!-- Pending Approvals Section (Top Priority for Sub-Agent) -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-3 h-3 rounded-full bg-amber-400 animate-ping"></div>
                <div>
                    <h2 class="text-base font-black text-[#082222]">Pending Approvals ({{ $agentCity }})</h2>
                    <p class="text-xs text-gray-500">Website bookings requiring Sub-Agent acceptance</p>
                </div>
            </div>
            <a href="{{ route('agent.pending') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900 transition flex items-center gap-1">
                <span>View all pending</span>
                <span>&rarr;</span>
            </a>
        </div>

        @if($pendingApprovals->isEmpty())
            <div class="p-12 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <p class="font-bold text-gray-600">No pending approvals for {{ $agentCity }}</p>
                <p class="text-xs mt-1">All customer bookings in your city have been processed.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-600 font-extrabold uppercase tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-4">Booking #</th>
                            <th class="py-3.5 px-4">Customer Details</th>
                            <th class="py-3.5 px-4">Vehicle</th>
                            <th class="py-3.5 px-4">Schedule</th>
                            <th class="py-3.5 px-4">Amount</th>
                            <th class="py-3.5 px-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($pendingApprovals as $booking)
                            <tr class="hover:bg-emerald-50/30 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-gray-900">
                                    #BK{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-gray-900">{{ $booking->customer_name ?: ($booking->user?->name ?? 'Customer') }}</p>
                                    <p class="text-gray-500 text-[11px]">{{ $booking->customer_phone ?: ($booking->user?->phone ?? '—') }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-gray-900">{{ $booking->vehicle?->name ?? 'Vehicle' }}</p>
                                    <span class="inline-block px-1.5 py-0.5 rounded text-[10px] font-bold {{ ($booking->vehicle?->type ?? 'car') === 'car' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                        {{ strtoupper($booking->vehicle?->type ?? 'CAR') }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-gray-900">
                                        {{ $booking->pickup_datetime ? $booking->pickup_datetime->format('d M, h:i A') : '—' }}
                                    </p>
                                    <p class="text-gray-500 text-[11px] flex items-center gap-1">
                                        <span>📍 {{ $booking->pickup_city ?? $agentCity }}</span>
                                    </p>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-emerald-700 text-sm">
                                    ₹{{ number_format($booking->total_price ?: $booking->total_fare) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Approve Button (Green) -->
                                        <form action="{{ route('agent.bookings.approve', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Approve booking #{{ $booking->id }} for {{ $booking->customer_name }}?');"
                                                    class="px-3.5 py-1.5 bg-[#10B981] hover:bg-[#059669] text-white font-extrabold rounded-lg text-xs shadow-xs transition cursor-pointer flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <span>Approve</span>
                                            </button>
                                        </form>

                                        <!-- Reject Button (Red) -->
                                        <form action="{{ route('agent.bookings.reject', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Are you sure you want to Reject this booking?');"
                                                    class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-extrabold rounded-lg text-xs transition cursor-pointer flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                <span>Reject</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- City Customers & Fleet Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- City Fleet -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-5">
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div>
                    <h2 class="text-sm font-black text-[#082222]">{{ $agentCity }} Fleet Units</h2>
                    <p class="text-xs text-gray-500">Live availability status in your city</p>
                </div>
                <a href="{{ route('agent.vehicles') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">View all &rarr;</a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($cityVehicles as $vehicle)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-white border border-gray-200 overflow-hidden flex items-center justify-center p-1">
                                @if($vehicle->main_image)
                                    <img src="{{ asset($vehicle->main_image) }}" alt="{{ $vehicle->name }}" class="w-full h-full object-contain">
                                @else
                                    <span class="text-base">🚗</span>
                                @endif
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-xs">{{ $vehicle->name }}</p>
                                <p class="text-[11px] text-gray-500">{{ $vehicle->brand }} • {{ $vehicle->category ?? $vehicle->type }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $vehicle->available ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                {{ $vehicle->available ? 'Available' : 'On Trip' }}
                            </span>
                            <p class="font-mono text-xs font-bold text-gray-700 mt-1">₹{{ number_format($vehicle->daily_price) }}/day</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 py-4 text-center">No vehicles assigned to {{ $agentCity }}.</p>
                @endforelse
            </div>
        </div>

        <!-- City Customers -->
        <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-5">
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div>
                    <h2 class="text-sm font-black text-[#082222]">{{ $agentCity }} Customers</h2>
                    <p class="text-xs text-gray-500">Clients booking rides in {{ $agentCity }}</p>
                </div>
                <a href="{{ route('agent.customers') }}" class="text-xs font-bold text-emerald-700 hover:text-emerald-900">View all &rarr;</a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse($cityCustomers as $cust)
                    <div class="flex items-center justify-between p-3 rounded-xl bg-gray-50 border border-gray-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-800 font-extrabold flex items-center justify-center text-xs">
                                {{ substr($cust->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-bold text-gray-900 text-xs">{{ $cust->name }}</p>
                                <p class="text-[11px] text-gray-500">{{ $cust->phone ?: $cust->email }}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold px-2 py-0.5 rounded-full bg-gray-200/70 text-gray-700">
                            {{ $cust->city ?: $agentCity }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 py-4 text-center">No customer records in {{ $agentCity }} yet.</p>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
