@extends('owner.layouts.app')

@section('title', 'My Fleet Vehicles')
@section('header_title', 'Fleet Management')

@section('content')
<div class="space-y-6">

    @php
        $canAdd = $owner->hasPermission('vehicles', 'add');
        $canEdit = $owner->hasPermission('vehicles', 'edit');
        $canDelete = $owner->hasPermission('vehicles', 'delete');
        $canToggleAvail = $owner->hasPermission('vehicles', 'toggle_availability');
        $canToggleVis = $owner->hasPermission('vehicles', 'toggle_visibility');
    @endphp

    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">My Fleet Vehicles</h1>
            <p class="text-xs text-gray-500 mt-1">Manage specifications, rates, and view availability/visibility for your vehicles</p>
        </div>

        @if($canAdd)
            <a href="{{ route('user.vehicles.create') }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#FFC21A] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-sm rounded-xl shadow-xs transition self-start sm:self-auto cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Add Vehicle</span>
            </a>
        @endif
    </div>

    <!-- 4 Stats Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total Fleet</p>
            <p class="text-2xl font-black text-[#0B1B3A] mt-1">{{ $metrics['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Available Units</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">{{ $metrics['available'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Booked Units</p>
            <p class="text-2xl font-black text-blue-600 mt-1">{{ $metrics['booked'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Hidden Units</p>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $metrics['hidden'] }}</p>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-xs">
        <form method="GET" action="{{ route('user.vehicles.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Search -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Search My Fleet</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Model, brand, reg. no..." 
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <!-- Type -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Vehicle Type</label>
                <select name="type" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="all">All Types</option>
                    <option value="car" {{ request('type') == 'car' ? 'selected' : '' }}>Cars</option>
                    <option value="bike" {{ request('type') == 'bike' ? 'selected' : '' }}>Bikes</option>
                </select>
            </div>

            <!-- Availability -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Availability</label>
                <select name="availability_status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="all">All Availability</option>
                    <option value="available" {{ request('availability_status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="booked" {{ request('availability_status') == 'booked' ? 'selected' : '' }}>Booked</option>
                    <option value="maintenance" {{ request('availability_status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="unavailable" {{ request('availability_status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#0B1B3A] hover:bg-[#1B2F55] text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('user.vehicles.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition" title="Reset">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Vehicles Table -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 whitespace-nowrap">
                <thead class="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5">Vehicle</th>
                        <th class="px-5 py-3.5">Type &amp; Reg. No</th>
                        <th class="px-5 py-3.5">City &amp; Pickup Hub</th>
                        <th class="px-5 py-3.5">Rate / Hr</th>
                        <th class="px-5 py-3.5 text-center">Approval</th>
                        <th class="px-5 py-3.5 text-center">Availability Status</th>
                        <th class="px-5 py-3.5 text-center">Website Visibility</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($vehicles as $veh)
                        <tr class="hover:bg-gray-50/70 transition">
                            <!-- Vehicle Details -->
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-9 rounded-lg bg-gray-100 overflow-hidden flex items-center justify-center shrink-0 border border-gray-200">
                                        @php
                                            $vehImg = $veh->primary_image ?: ($veh->image_url ?: asset('images/admin/' . ($veh->type === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg')));
                                            $vehFallback = asset('images/admin/' . ($veh->type === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
                                        @endphp
                                        <img src="{{ $vehImg }}" 
                                             alt="{{ $veh->name }}" 
                                             class="w-full h-full object-cover"
                                             onerror="this.onerror=null; this.src='{{ $vehFallback }}';">
                                    </div>
                                    <div>
                                        <p class="font-extrabold text-[#0B1B3A]">{{ $veh->name }}</p>
                                        <p class="text-[11px] text-gray-400">{{ $veh->brand }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Type & Reg -->
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $veh->type === 'car' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $veh->type }}
                                </span>
                                <p class="text-[11px] font-mono font-bold text-gray-700 mt-0.5">{{ $veh->registration_number ?: 'GJ01-XX-0000' }}</p>
                            </td>

                            <!-- City & Hub -->
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-gray-800">{{ $veh->city }}</p>
                                <p class="text-[11px] text-gray-400">{{ $veh->pickup_location ?: 'Central Depot' }}</p>
                            </td>

                            <!-- Hourly Price -->
                            <td class="px-5 py-3.5 font-black text-[#0B1B3A]">
                                ₹{{ number_format($veh->price_per_hour) }} / hr
                            </td>

                            <!-- Approval Status -->
                            <td class="px-5 py-3.5 text-center">
                                @php $appStatus = $veh->approval_status ?? 'approved'; @endphp
                                @if($appStatus === 'approved')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">Approved</span>
                                @elseif($appStatus === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Rejected</span>
                                @endif
                            </td>

                            <!-- Availability Status (5 Options) -->
                            <td class="px-5 py-3.5 text-center">
                                @php
                                    $isHidden = ($veh->visibility_status === 'hidden' || !$veh->is_visible || $veh->is_hidden);
                                    $rawAvail = strtolower((string) ($veh->availability_status ?? ($veh->available ? 'available' : 'unavailable')));
                                    $hasActiveBooking = $veh->bookings && $veh->bookings->isNotEmpty();
                                    if ($isHidden) {
                                        $avail = 'hidden';
                                    } elseif (($rawAvail === 'available' || $rawAvail === '') && $hasActiveBooking) {
                                        $avail = 'booked';
                                    } else {
                                        $avail = $rawAvail ?: 'available';
                                    }
                                @endphp
                                <form action="{{ route('user.vehicles.status', $veh->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()"
                                            class="text-[11px] font-bold rounded-lg px-2.5 py-1 border transition cursor-pointer
                                                {{ $avail === 'available' ? 'bg-emerald-50 text-emerald-800 border-emerald-300' : '' }}
                                                {{ $avail === 'booked' ? 'bg-blue-50 text-blue-800 border-blue-300' : '' }}
                                                {{ $avail === 'hidden' ? 'bg-purple-50 text-purple-800 border-purple-300' : '' }}
                                                {{ $avail === 'maintenance' ? 'bg-amber-50 text-amber-800 border-amber-300' : '' }}
                                                {{ $avail === 'unavailable' ? 'bg-gray-100 text-gray-700 border-gray-300' : '' }}">
                                        <option value="available" {{ $avail === 'available' ? 'selected' : '' }}>Available</option>
                                        <option value="booked" {{ $avail === 'booked' ? 'selected' : '' }}>Booked</option>
                                        <option value="hidden" {{ $avail === 'hidden' ? 'selected' : '' }}>Hidden</option>
                                        <option value="maintenance" {{ $avail === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                        <option value="unavailable" {{ $avail === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                                    </select>
                                </form>
                            </td>

                            <!-- Website Visibility (Visible / Hidden + Hide/Show Toggle) -->
                            <td class="px-5 py-3.5 text-center">
                                @php
                                    $isVisible = !$isHidden;
                                @endphp
                                <div class="inline-flex items-center gap-1.5">
                                    @if($isVisible)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Visible
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-100 text-purple-800 border border-purple-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span> Hidden
                                        </span>
                                    @endif

                                    <form action="{{ route('user.vehicles.toggle-visibility', $veh->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                title="{{ $isVisible ? 'Hide vehicle from Customer Website' : 'Show vehicle on Customer Website' }}"
                                                class="px-2 py-0.5 text-[10px] font-bold rounded {{ $isVisible ? 'bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200' : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200' }} transition cursor-pointer">
                                            {{ $isVisible ? 'Hide' : 'Show' }}
                                        </button>
                                    </form>
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-3.5 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($canEdit)
                                        <a href="{{ route('user.vehicles.edit', $veh) }}" 
                                           class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Vehicle Details">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    @if($canDelete)
                                        <form action="{{ route('user.vehicles.destroy', $veh) }}" method="POST" 
                                              onsubmit="return confirm('Are you sure you want to delete vehicle {{ addslashes($veh->name) }} from your fleet?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Delete Vehicle">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-gray-400 font-semibold">
                                No vehicles found in your fleet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($vehicles->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
