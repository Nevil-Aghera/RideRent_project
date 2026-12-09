@extends('admin.layouts.app')

@section('title', 'Owner Details: ' . $owner->name)

@section('content')
<!-- White/Light-themed Owner Detail Page inside Super Admin Panel matching screenshot 1 -->
<div class="space-y-6">

    <!-- Breadcrumb: gray, with the current page in amber (#b45309) -->
    <nav class="flex items-center gap-2 text-xs text-gray-500 font-medium">
        <a href="{{ route('super-admin.dashboard') }}" class="hover:text-gray-700 transition">Dashboard</a>
        <span>/</span>
        <a href="{{ route('super-admin.owners.index') }}" class="hover:text-gray-700 transition">Owners</a>
        <span>/</span>
        <span class="text-[#b45309] font-bold">{{ $owner->name }}</span>
    </nav>

    <!-- ================= 1. HEADER CARD: OWNER INFO & ACTIONS ================= -->
    <div class="bg-white rounded-xl border border-[#e2e8f0] p-5 sm:p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-5">
        
        <!-- Left: OW Avatar + Name & Subtitle -->
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-[#fef3c7] text-[#92400e] font-black text-xl flex items-center justify-center shrink-0 shadow-2xs border border-amber-200/60">
                OW
            </div>
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h1 class="text-xl sm:text-2xl font-bold text-[#0f172a] tracking-tight">
                        {{ $owner->name }}
                    </h1>
                    @if($owner->status === 'active')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-[#dcfce7] text-[#166534]">
                            Active
                        </span>
                    @elseif($owner->status === 'blocked')
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">
                            Blocked
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">
                            {{ ucfirst($owner->status) }}
                        </span>
                    @endif
                </div>
                <p class="text-xs text-[#64748b] mt-1 font-medium flex items-center gap-1.5 flex-wrap">
                    <span>{{ $owner->city ?: 'Ahmedabad' }}</span>
                    <span>·</span>
                    <a href="mailto:{{ $owner->email }}" class="hover:underline">{{ $owner->email }}</a>
                    <span>·</span>
                    <span>{{ $owner->phone }}</span>
                </p>
            </div>
        </div>

        <!-- Right: Action Buttons (Edit owner, Block owner, Back) -->
        <div class="flex items-center gap-2.5 shrink-0 flex-wrap">
            <!-- Edit Button: Yellow (#fbbf24, dark text) -->
            <a href="{{ route('super-admin.owners.edit', $owner->id) }}" 
               class="px-4 py-2 bg-[#fbbf24] hover:bg-amber-400 text-[#0f172a] font-semibold text-xs sm:text-sm rounded-xl transition shadow-xs flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span>Edit owner</span>
            </a>

            <!-- Block / Unblock Action: Red (#dc2626, white text) -->
            @if($owner->status === 'blocked')
                <form action="{{ route('super-admin.owners.unblock', $owner->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs sm:text-sm rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer"
                            onclick="return confirm('Restore authorized dashboard access for this owner?')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Unblock owner</span>
                    </button>
                </form>
            @else
                <form action="{{ route('super-admin.owners.block', $owner->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 bg-[#dc2626] hover:bg-red-700 text-white font-semibold text-xs sm:text-sm rounded-xl transition shadow-xs flex items-center gap-1.5 cursor-pointer"
                            onclick="return confirm('Block this owner? This will suspend their dashboard access while preserving all fleet and booking history.')">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                        <span>Block owner</span>
                    </button>
                </form>
            @endif

            <!-- Back Button: Outlined -->
            <a href="{{ route('super-admin.owners.index') }}" 
               class="px-3.5 py-2 bg-white hover:bg-[#f8fafc] text-[#64748b] hover:text-[#0f172a] font-semibold text-xs sm:text-sm rounded-xl border border-[#e2e8f0] transition">
                &larr; Back
            </a>
        </div>

    </div>

    <!-- ================= 2. 4 STAT BOXES (WHITE CARDS, 1px BORDER #e2e8f0) ================= -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        
        <!-- Total Vehicles: Dark text #0f172a -->
        <div class="bg-white rounded-xl border border-[#e2e8f0] p-4 sm:p-5 shadow-xs">
            <span class="text-[11px] font-bold text-[#64748b] uppercase tracking-wider block">TOTAL VEHICLES</span>
            <span class="text-3xl font-black text-[#0f172a] mt-1.5 block">{{ $metrics['total_vehicles'] }}</span>
        </div>

        <!-- Available: Green text #15803d -->
        <div class="bg-white rounded-xl border border-[#e2e8f0] p-4 sm:p-5 shadow-xs">
            <span class="text-[11px] font-bold text-[#15803d] uppercase tracking-wider block">AVAILABLE</span>
            <span class="text-3xl font-black text-[#15803d] mt-1.5 block">{{ $metrics['available'] }}</span>
        </div>

        <!-- Not Available: Red text #dc2626 -->
        <div class="bg-white rounded-xl border border-[#e2e8f0] p-4 sm:p-5 shadow-xs">
            <span class="text-[11px] font-bold text-[#dc2626] uppercase tracking-wider block">NOT AVAILABLE</span>
            <span class="text-3xl font-black text-[#dc2626] mt-1.5 block">{{ $metrics['not_available'] }}</span>
        </div>

        <!-- On Trip: Blue text #2563eb -->
        <div class="bg-white rounded-xl border border-[#e2e8f0] p-4 sm:p-5 shadow-xs">
            <span class="text-[11px] font-bold text-[#2563eb] uppercase tracking-wider block">ON TRIP</span>
            <span class="text-3xl font-black text-[#2563eb] mt-1.5 block">{{ $metrics['on_trip'] }}</span>
        </div>

    </div>

    <!-- ================= 3. VEHICLES CARD WITH FILTERS & TABLE ================= -->
    <div class="bg-white rounded-xl border border-[#e2e8f0] shadow-xs overflow-hidden">
        
        <!-- Header & Interactive Vehicle Filters -->
        <div class="p-5 border-b border-[#e2e8f0] flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                @php
                    $ownerPrefix = preg_replace('/\s*\(.*?\)/', '', $owner->name);
                @endphp
                <h2 class="text-base font-bold text-[#0f172a]">Vehicles for {{ $ownerPrefix }}</h2>
            </div>

            <!-- Filter tabs (All / Available / Not Available / On Trip): light gray container (#f1f5f9), active tab yellow (#fbbf24) -->
            <div class="flex items-center gap-1 bg-[#f1f5f9] p-1 rounded-xl text-xs font-semibold">
                <a href="{{ route('super-admin.owners.show', ['owner' => $owner->id, 'filter' => 'all']) }}" 
                   class="px-3.5 py-1.5 rounded-lg transition {{ $vehicleFilter === 'all' ? 'bg-[#fbbf24] text-[#0f172a] font-bold shadow-2xs' : 'text-[#64748b] hover:text-[#0f172a]' }}">
                    All
                </a>
                <a href="{{ route('super-admin.owners.show', ['owner' => $owner->id, 'filter' => 'available']) }}" 
                   class="px-3.5 py-1.5 rounded-lg transition {{ $vehicleFilter === 'available' ? 'bg-[#fbbf24] text-[#0f172a] font-bold shadow-2xs' : 'text-[#64748b] hover:text-[#0f172a]' }}">
                    Available
                </a>
                <a href="{{ route('super-admin.owners.show', ['owner' => $owner->id, 'filter' => 'on_trip']) }}" 
                   class="px-3.5 py-1.5 rounded-lg transition {{ $vehicleFilter === 'on_trip' ? 'bg-[#fbbf24] text-[#0f172a] font-bold shadow-2xs' : 'text-[#64748b] hover:text-[#0f172a]' }}">
                    On trip
                </a>
                <a href="{{ route('super-admin.owners.show', ['owner' => $owner->id, 'filter' => 'not_available']) }}" 
                   class="px-3.5 py-1.5 rounded-lg transition {{ $vehicleFilter === 'not_available' ? 'bg-[#fbbf24] text-[#0f172a] font-bold shadow-2xs' : 'text-[#64748b] hover:text-[#0f172a]' }}">
                    Not Available
                </a>
            </div>
        </div>

        <!-- Vehicle Table: Header #f8fafc, 1px #e2e8f0 dividers -->
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs whitespace-nowrap">
                <thead class="bg-[#f8fafc] text-[#64748b] font-bold uppercase tracking-wider text-[11px] border-b border-[#e2e8f0]">
                    <tr>
                        <th class="px-5 py-3.5">VEHICLE</th>
                        <th class="px-5 py-3.5">REG. NO.</th>
                        <th class="px-5 py-3.5">PRICE</th>
                        <th class="px-5 py-3.5">AVAILABILITY</th>
                        <th class="px-5 py-3.5">WEBSITE</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#e2e8f0] text-[#0f172a] font-medium">
                    @forelse($vehicles as $veh)
                        @php
                            $isOnTrip = in_array($veh->id, $onTripVehicleIds) || $veh->availability_status === 'booked';
                            $isAvail = $veh->is_available && $veh->status === 'active' && !$isOnTrip;
                            $isVisible = ($veh->visibility_status !== 'hidden') && $veh->is_visible && !$veh->is_hidden;
                            $dailyPrice = $veh->price_per_day ?: ($veh->daily_price ?: ($veh->price_per_hour ? $veh->price_per_hour * 24 : 480));
                            $vThumb = $veh->primary_image ?? asset('images/admin/' . (strtolower($veh->type) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
                        @endphp
                        <tr class="hover:bg-[#f8fafc] transition">
                            <!-- Vehicle Name + Type badge -->
                            <td class="px-5 py-3.5 font-bold text-[#0f172a]">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $vThumb }}" 
                                         alt="{{ $veh->name }}" 
                                         loading="lazy"
                                         class="w-10 h-7 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0"
                                         onerror="this.onerror=null; this.src='{{ asset('images/admin/' . (strtolower($veh->type) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg')) }}';">
                                    <div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="font-bold text-[#0f172a]">{{ $veh->name }}</span>
                                            <!-- BIKE/CAR type badge stays readable on white -->
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-bold uppercase {{ strtolower($veh->type) === 'bike' ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-blue-50 text-blue-800 border border-blue-200' }}">
                                                {{ ucfirst($veh->type) }}
                                            </span>
                                        </div>
                                        <p class="text-[10px] text-[#64748b] font-normal">{{ $veh->brand }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Registration Number: dark text, font-mono -->
                            <td class="px-5 py-3.5 font-mono text-[#0f172a] font-medium">
                                {{ $veh->registration_number ?: ('GJ' . str_pad($veh->id % 100, 2, '0', STR_PAD_LEFT) . ' EV ' . (2020 + ($veh->id % 6))) }}
                            </td>

                            <!-- Price/Day -->
                            <td class="px-5 py-3.5 font-semibold text-[#0f172a]">
                                ₹{{ number_format($dailyPrice) }}
                            </td>

                            <!-- Availability: Available uses light green (#dcfce7) with dark green (#166534) -->
                            <td class="px-5 py-3.5">
                                @if($isOnTrip)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                        On trip
                                    </span>
                                @elseif($isAvail)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#dcfce7] text-[#166534]">
                                        Available
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700">
                                        Not Available
                                    </span>
                                @endif
                            </td>

                            <!-- Website: Shown uses light green (#dcfce7) with dark green (#166534) -->
                            <td class="px-5 py-3.5">
                                @if($isVisible)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#dcfce7] text-[#166534]">
                                        Shown
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                        Hidden
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-[#64748b]">
                                No vehicles found under this filter for this owner.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vehicles->hasPages())
            <div class="px-5 py-4 border-t border-[#e2e8f0] bg-[#f8fafc]">
                {{ $vehicles->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
