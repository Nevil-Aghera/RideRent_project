@extends('owner.layouts.app')

@section('title', 'Dashboard')
@section('header_title', strtoupper($owner->name))

@section('content')
<div class="space-y-6">

    <!-- Welcome Card -->
    <div class="bg-gradient-to-r from-[#0B1B3A] to-[#1B2F55] rounded-3xl p-6 sm:p-8 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-6 shadow-sm">
        <div class="space-y-2">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFC21A]/20 text-[#FFC21A] text-xs font-black uppercase">
                User Overview
            </span>
            <h1 class="text-2xl sm:text-3xl font-black">{{ $owner->name }}</h1>
            <p class="text-xs sm:text-sm text-gray-300">
                Hub City: <strong class="text-white">{{ $owner->city }}</strong> • Contact: {{ $owner->phone }} • Email: {{ $owner->email }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('user.vehicles.create') }}" 
               class="px-5 py-3 bg-[#FFC21A] hover:bg-amber-400 text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Add Vehicle to Fleet</span>
            </a>
        </div>
    </div>

    <!-- 5 Fleet Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <!-- Total Vehicles -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">My Total Fleet</p>
            <p class="text-2xl font-black text-[#0B1B3A] mt-1">{{ $totalVehicles }}</p>
            <p class="text-[10px] text-gray-400 mt-0.5">Assigned vehicles</p>
        </div>

        <!-- Available -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Available Units</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">{{ $availableVehicles }}</p>
            <p class="text-[10px] text-emerald-600 mt-0.5 font-medium">Ready for rent</p>
        </div>

        <!-- Booked -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Booked / On Trip</p>
            <p class="text-2xl font-black text-blue-600 mt-1">{{ $bookedVehicles }}</p>
            <p class="text-[10px] text-blue-600 mt-0.5 font-medium">Active customer trips</p>
        </div>

        <!-- Hidden by Admin -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Hidden Units</p>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $hiddenVehicles }}</p>
            <p class="text-[10px] text-rose-500 mt-0.5 font-medium">Hidden from website</p>
        </div>

        <!-- Total Revenue -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs col-span-2 sm:col-span-1">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Fleet Earnings</p>
            <p class="text-2xl font-black text-[#0B1B3A] mt-1">₹{{ number_format($totalRevenue) }}</p>
            <p class="text-[10px] text-gray-400 mt-0.5">Confirmed bookings</p>
        </div>
    </div>

    <!-- Recent Fleet Activity & Bookings -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Recent Bookings for this Owner's Vehicles -->
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-[#0B1B3A]">Recent Bookings</h2>
                    <p class="text-[11px] text-gray-400">Trips on your fleet vehicles</p>
                </div>
                <a href="{{ route('user.bookings.index') }}" class="text-xs font-bold text-amber-600 hover:underline">
                    View All &rarr;
                </a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($recentBookings as $b)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50/70 transition">
                        <div class="space-y-0.5">
                            <div class="flex items-center gap-2">
                                <span class="font-extrabold text-[#0B1B3A] text-xs">{{ $b->booking_number ?: ('Ride #' . $b->id) }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase
                                    {{ $b->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $b->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                    {{ $b->status === 'completed' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $b->status === 'cancelled' ? 'bg-rose-100 text-rose-800' : '' }}">
                                    {{ $b->status }}
                                </span>
                            </div>
                            <p class="text-xs text-gray-600 font-semibold">{{ $b->vehicle?->name ?? 'Vehicle' }} • {{ $b->customer_name ?: ($b->user?->name ?? 'Customer') }}</p>
                            <p class="text-[11px] text-gray-400">{{ $b->pickup_city }} &rarr; {{ $b->drop_city }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-black text-[#0B1B3A]">₹{{ number_format($b->total_price) }}</p>
                            <p class="text-[10px] text-gray-400">{{ $b->created_at ? $b->created_at->format('d M') : '' }}</p>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-xs">
                        No recent bookings found for your fleet.
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Fleet Vehicles Overview -->
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-[#0B1B3A]">Fleet Snapshot</h2>
                    <p class="text-[11px] text-gray-400">Latest vehicles in your inventory</p>
                </div>
                <a href="{{ route('user.vehicles.index') }}" class="text-xs font-bold text-amber-600 hover:underline">
                    View Fleet &rarr;
                </a>
            </div>

            <div class="divide-y divide-gray-100">
                @forelse($vehicles as $v)
                    <div class="p-4 flex items-center justify-between hover:bg-gray-50/70 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-8 rounded-lg bg-gray-100 overflow-hidden flex items-center justify-center shrink-0 border border-gray-200">
                                @php
                                    $vImg = $v->primary_image ?: ($v->image_url ?: asset('images/admin/' . ($v->type === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg')));
                                    $fallbackThumb = asset('images/admin/' . ($v->type === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
                                @endphp
                                <img src="{{ $vImg }}" 
                                     alt="{{ $v->name }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.onerror=null; this.src='{{ $fallbackThumb }}';">
                            </div>
                            <div>
                                <p class="font-extrabold text-xs text-[#0B1B3A]">{{ $v->name }}</p>
                                <p class="text-[11px] text-gray-400">{{ $v->city }} • {{ $v->registration_number ?: 'GJ01-XX-0000' }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <!-- Visibility -->
                            @if(($v->visibility_status === 'visible' || is_null($v->visibility_status)) && $v->is_visible)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                    Visible
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800" title="Hidden by Super Admin">
                                    Hidden
                                </span>
                            @endif

                            <!-- Availability -->
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">
                                {{ ucfirst($v->availability_status ?? 'available') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400 text-xs">
                        No vehicles found in your fleet.
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>
@endsection
