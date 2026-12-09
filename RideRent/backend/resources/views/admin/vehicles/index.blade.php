        @extends('admin.layouts.app')

@section('title', 'Fleet & Vehicle Management')
@section('header_title', 'Fleet Management')

@section('content')
<div class="space-y-6" x-data="{ deleteModalOpen: false, deleteActionUrl: '', deleteVehicleName: '' }">
    
    <!-- Header with Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Vehicle / Fleet Management</h1>
            <p class="text-xs text-gray-500 mt-1">Super Admin overview of all vehicles from Owner 1, Owner 2, Owner 3 and all registered owners. Manage availability, visibility, and approval status.</p>
        </div>

        <a href="{{ route('admin.vehicles.create') }}" 
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#FFC21A] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-sm rounded-xl shadow-xs transition self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Add Vehicle</span>
        </a>
    </div>

    <!-- 5 Fleet Summary Metric Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3.5">
        <!-- Total -->
        <div class="bg-white rounded-2xl p-     4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total Fleet</p>
            <p class="text-2xl font-black text-[#0B1B3A] mt-1">{{ $metrics['total'] ?? $vehicles->total() }}</p>
            <p class="text-[10px] text-gray-400 mt-0.5">All registered units</p>
        </div>

        <!-- Available -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Available Now</p>
            <p class="text-2xl font-black text-emerald-600 mt-1">{{ $metrics['available'] ?? 0 }}</p>
            <p class="text-[10px] text-emerald-600 mt-0.5 font-medium">Ready to rent</p>
        </div>

        <!-- Booked -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Booked / On Trip</p>
            <p class="text-2xl font-black text-blue-600 mt-1">{{ $metrics['booked'] ?? 0 }}</p>
            <p class="text-[10px] text-blue-600 mt-0.5 font-medium">Active customer trips</p>
        </div>

        <!-- Hidden -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Hidden Vehicles</p>
            <p class="text-2xl font-black text-rose-600 mt-1">{{ $metrics['hidden'] ?? 0 }}</p>
            <p class="text-[10px] text-rose-500 mt-0.5 font-medium">Hidden from website</p>
        </div>

        <!-- Maintenance -->
        <div class="bg-white rounded-2xl p-4 border border-gray-200/80 shadow-xs col-span-2 sm:col-span-1">
            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Maintenance</p>
            <p class="text-2xl font-black text-amber-600 mt-1">{{ $metrics['maintenance'] ?? 0 }}</p>
            <p class="text-[10px] text-amber-500 mt-0.5 font-medium">Under service</p>
        </div>
    </div>

    <!-- Filter & Search Bar with Owner, Visibility, Availability -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-gray-200/80 shadow-xs">
        <form method="GET" action="{{ route('admin.vehicles.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Search Fleet</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Model, brand, reg. no, pickup..."
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <!-- Filter by Owner -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">User</label>
                <select name="owner_id" 
                        onchange="this.form.submit()"
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A] cursor-pointer">
                    <option value="all">All Users</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}" {{ request('owner_id') == $owner->id ? 'selected' : '' }}>
                            {{ $owner->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Type -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Type</label>
                <select name="type" 
                        onchange="this.form.submit()"
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A] cursor-pointer">
                    <option value="all">All Types</option>
                    <option value="car" {{ request('type') == 'car' ? 'selected' : '' }}>Car</option>
                    <option value="bike" {{ request('type') == 'bike' ? 'selected' : '' }}>Bike</option>
                </select>
            </div>

            <!-- Visibility Filter -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Visibility</label>
                <select name="visibility_status" 
                        onchange="this.form.submit()"
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A] cursor-pointer">
                    <option value="all">All Visibility</option>
                    <option value="visible" {{ request('visibility_status') == 'visible' ? 'selected' : '' }}>Visible on Website</option>
                    <option value="hidden" {{ request('visibility_status') == 'hidden' ? 'selected' : '' }}>Hidden from Website</option>
                </select>
            </div>

            <!-- Availability / Fleet Status Filter -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Status</label>
                <select name="status" 
                        onchange="this.form.submit()"
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A] cursor-pointer">
                    <option value="all">All Statuses</option>
                    <option value="available" {{ request('status') == 'available' || request('availability_status') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="booked" {{ request('status') == 'booked' || request('availability_status') == 'booked' ? 'selected' : '' }}>Booked</option>
                    <option value="hidden" {{ request('status') == 'hidden' || request('visibility_status') == 'hidden' ? 'selected' : '' }}>Hidden</option>
                    <option value="maintenance" {{ request('status') == 'maintenance' || request('availability_status') == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="unavailable" {{ request('status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>

            <!-- Approval Status Filter -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Approval</label>
                <select name="approval_status" 
                        onchange="this.form.submit()"
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A] cursor-pointer">
                    <option value="all">All Approvals</option>
                    <option value="approved" {{ request('approval_status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ request('approval_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('approval_status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="lg:col-span-5 flex items-end justify-end gap-2 pt-1">
                <button type="submit" 
                        class="px-6 py-2 bg-[#0B1B3A] hover:bg-[#1B2F55] text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer">
                    Apply Filters
                </button>
                <a href="{{ route('admin.vehicles.index') }}" 
                   title="Reset" 
                   class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Vehicles Table with Owner, Pickup, Visibility & Availability -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 whitespace-nowrap">
                <thead class="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5">Vehicle</th>
                        <th class="px-5 py-3.5">User</th>
                        <th class="px-5 py-3.5">Reg. No & Type</th>
                        <th class="px-5 py-3.5">City & Pickup Hub</th>
                        <th class="px-5 py-3.5">Price / Hr</th>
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
                                    <div class="w-12 h-9 rounded-lg overflow-hidden bg-white shrink-0 border border-gray-200 flex items-center justify-center p-0.5">
                                        @php
                                            $thumbFallback = $veh->type === 'bike' 
                                                ? asset('images/admin/bike-thumb.svg') 
                                                : asset('images/admin/car-thumb.svg');
                                            $imgSrc = $veh->main_image ?: ($veh->image_url ?: $thumbFallback);
                                        @endphp
                                        <img src="{{ $imgSrc }}" 
                                             alt="{{ $veh->name }}" 
                                             onerror="this.onerror=null; this.src='{{ $thumbFallback }}';"
                                             class="max-w-full max-h-full object-contain">
                                    </div>
                                    <div>
                                        <span class="font-extrabold text-[#0F1E3A] block">{{ $veh->name }}</span>
                                        <span class="text-[11px] text-gray-400 uppercase">{{ $veh->brand }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Owner Name -->
                            <td class="px-5 py-3.5">
                                @if($veh->owner)
                                    <a href="{{ route('admin.owners.show', $veh->owner_id) }}" 
                                       class="inline-flex items-center gap-1 font-bold text-[#0B1B3A] hover:text-amber-500 transition">
                                        <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                                        <span>{{ $veh->owner->name }}</span>
                                    </a>
                                @else
                                    <span class="text-gray-400 italic">RideRent Direct</span>
                                @endif
                            </td>

                            <!-- Reg No & Type -->
                            <td class="px-5 py-3.5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $veh->type === 'car' ? 'bg-blue-100 text-blue-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $veh->type }}
                                </span>
                                <p class="text-[11px] font-mono font-bold text-gray-700 mt-0.5">{{ $veh->registration_number ?: 'GJ01-XX-0000' }}</p>
                            </td>

                            <!-- City & Pickup -->
                            <td class="px-5 py-3.5">
                                <p class="font-bold text-gray-800">{{ $veh->city }}</p>
                                <p class="text-[11px] text-gray-400">{{ $veh->pickup_location ?: 'Central Depot' }}</p>
                            </td>

                            <!-- Price -->
                            <td class="px-5 py-3.5 font-black text-[#0F1E3A]">
                                ₹{{ number_format($veh->price_per_hour, 2) }}
                                <span class="text-[10px] text-gray-400 font-normal">/hr</span>
                            </td>

                            <!-- Approval -->
                            <td class="px-5 py-3.5 text-center">
                                @if($veh->approval_status === 'approved')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-800">Approved</span>
                                @elseif($veh->approval_status === 'pending')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Pending</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">Rejected</span>
                                @endif
                            </td>

                            <!-- Availability Status (with Super Admin Quick Override) -->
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
                                <form action="{{ route('admin.vehicles.status', $veh->id) }}" method="POST" class="inline-block">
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

                            <!-- Website Visibility (Visible / Hidden Override) -->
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

                                    <!-- Quick Toggle Hide/Show Button -->
                                    <form action="{{ route('admin.vehicles.toggle-visibility', $veh->id) }}" method="POST" class="inline">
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
                                    <a href="{{ route('admin.vehicles.edit', $veh) }}" 
                                       class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit Vehicle">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    <button type="button" 
                                            @click="deleteModalOpen = true; deleteActionUrl = '{{ route('admin.vehicles.destroy', $veh) }}'; deleteVehicleName = '{{ addslashes($veh->name) }}'"
                                            class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer" title="Delete Vehicle">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colSpan="9" class="px-6 py-12 text-center text-gray-400">
                                No vehicles found matching current filter parameters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($vehicles->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal -->
    <div x-show="deleteModalOpen" 
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-gray-100">
            <h3 class="text-base font-bold text-[#0F1E3A]">Confirm Deletion</h3>
            <p class="text-xs text-gray-500 mt-2">
                Are you sure you want to remove <strong x-text="deleteVehicleName" class="text-rose-600"></strong> from the fleet?
            </p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" 
                        @click="deleteModalOpen = false" 
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                    Cancel
                </button>
                <form :action="deleteActionUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                        Delete Vehicle
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
