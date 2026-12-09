@extends('admin.layouts.app')

@section('title', 'Booking Management')
@section('header_title', 'Booking Management')

@section('content')
<div class="space-y-6" x-data="{ 
    offlineModal: false, 
    rejectModal: false, 
    rejectBookingId: '', 
    rejectNumber: '',
    viewModal: false,
    editModal: false,
    editBooking: {},
    selectedBooking: null
}">

    <!-- Header matching reference design -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
                Booking Management
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
                Approve or reject customer bookings. Customer gets Email and SMS/WhatsApp on every decision.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('admin.bookings.create') }}"
               class="py-2.5 px-4 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 self-start cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Create Offline Booking</span>
            </a>
        </div>
    </div>

    <!-- Search and Filter Bar matching screenshot 1 -->
    <div class="bg-white rounded-2xl p-2.5 sm:p-3 shadow-xs border border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex-1 flex items-center gap-2 w-full">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search by Booking ID, Customer Name..." 
                       class="w-full pl-10 pr-4 py-2 bg-transparent text-xs font-semibold text-[#0B1B3A] placeholder-gray-400 focus:outline-none">
            </div>

            <div class="shrink-0">
                <select name="status" onchange="this.form.submit()" class="px-4 py-2 bg-transparent border border-gray-200 rounded-xl text-xs font-semibold text-[#0B1B3A] focus:outline-none cursor-pointer">
                    <option value="all">All Dates / Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>
        </form>
    </div>

    <!-- 4 Summary Stat Cards matching screenshot 1 -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500">Pending approval</p>
            <p class="text-3xl font-black text-[#0B1B3A] mt-1">{{ $pendingCount }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500">Confirmed</p>
            <p class="text-3xl font-black text-[#0B1B3A] mt-1">{{ $confirmedCount }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500">Rejected</p>
            <p class="text-3xl font-black text-[#0B1B3A] mt-1">{{ $rejectedCount }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500">Revenue (this month)</p>
            <p class="text-3xl font-black text-[#0B1B3A] mt-1">₹{{ number_format($totalRevenue) }}</p>
        </div>
    </div>

    <!-- Complete Booking Management Table (Matches Screenshot 1) -->
    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-3 text-center w-10">#</th>
                        <th class="py-3.5 px-4 font-bold">Booking ID</th>
                        <th class="py-3.5 px-4 font-bold">Customer</th>
                        <th class="py-3.5 px-3 font-bold">Mobile</th>
                        <th class="py-3.5 px-4 font-bold">Email</th>
                        <th class="py-3.5 px-4 font-bold">Vehicle</th>
                        <th class="py-3.5 px-3 font-bold">Type</th>
                        <th class="py-3.5 px-3 font-bold">Pickup</th>
                        <th class="py-3.5 px-3 font-bold">Drop</th>
                        <th class="py-3.5 px-3 font-bold">Pickup Date</th>
                        <th class="py-3.5 px-3 font-bold">Drop Date</th>
                        <th class="py-3.5 px-3 font-bold">Driver</th>
                        <th class="py-3.5 px-4 font-bold">Amount</th>
                        <th class="py-3.5 px-3 font-bold">Payment</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                        <th class="py-3.5 px-4 font-bold text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $b)
                        @php
                            $rowNum = $bookings->firstItem() ? ($bookings->firstItem() + $loop->index) : $loop->iteration;
                            $bookingIdDisplay = 'Ride ' . $rowNum;
                            $cName = $b->customer_name ?: ($b->user?->name ?? 'Customer');
                            $cPhone = $b->customer_phone ?: ($b->user?->phone ?? '9876543210');
                            $cEmail = $b->customer_email ?: ($b->user?->email ?? 'customer@riderent.com');
                            $vName = $b->vehicle?->name ?? ($b->vehicle_name ?? 'Baleno');
                            $vType = ucfirst($b->vehicle?->type ?? ($b->vehicle_type ?? 'Car'));
                            $vRegNo = $b->vehicle?->registration_number ?: 'GJ01-XX-0000';
                            $vImage = $b->vehicle?->primary_image ?? asset('images/admin/' . (strtolower($vType) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
                            
                            $ownerObj = $b->owner ?: ($b->vehicle?->owner);
                            $ownerName = $ownerObj ? $ownerObj->name : 'RideRent Direct';

                            $pCity = $b->pickup_location ?: ($b->pickup_city ?? 'Rajkot');
                            $dCity = $b->drop_location ?: ($b->drop_city ?? 'Delhi');
                            $pDate = $b->pickup_date ?: ($b->pickup_datetime ? \Carbon\Carbon::parse($b->pickup_datetime)->format('d-m-Y') : '20-11-2026');
                            $dDate = $b->drop_date ?: ($b->return_date ?: ($b->dropoff_datetime ? \Carbon\Carbon::parse($b->dropoff_datetime)->format('d-m-Y') : '20-11-2026'));
                            $pTime = $b->pickup_time ?: ($b->pickup_datetime ? \Carbon\Carbon::parse($b->pickup_datetime)->format('h:i A') : '10:00 AM');
                            $dTime = $b->drop_time ?: ($b->dropoff_datetime ? \Carbon\Carbon::parse($b->dropoff_datetime)->format('h:i A') : '10:00 AM');
                            
                            $driverModeSimple = (strtolower($b->driver_option ?? '') === 'with' || $b->with_driver) ? 'With' : 'Without';
                            $duration = $b->rental_days ? ($b->rental_days . ' days') : ($b->total_hours ? round($b->total_hours/24, 1).' days' : '1 day');
                            $amt = number_format($b->total_price ?: ($b->total_amount ?: 41160));
                            $payMethod = $b->payment_method ?: ($b->payment_type ? strtoupper($b->payment_type) : 'UPI');
                            $payStatus = strtolower($b->payment_status ?: 'paid');
                            $status = strtolower($b->status);

                            $bookingJson = json_encode([
                                'id' => $b->id,
                                'booking_number' => $bookingIdDisplay,
                                'customer_name' => $cName,
                                'customer_phone' => $cPhone,
                                'customer_email' => $cEmail,
                                'vehicle_name' => $vName,
                                'vehicle_type' => $vType,
                                'vehicle_reg' => $vRegNo,
                                'vehicle_image' => $vImage,
                                'owner_name' => $ownerName,
                                'pickup_city' => $b->pickup_city ?? 'Rajkot',
                                'pickup_location' => $pCity,
                                'drop_city' => $b->drop_city ?? 'Delhi',
                                'drop_location' => $dCity,
                                'pickup_date' => $pDate,
                                'pickup_date_iso' => $b->pickup_date ?: ($b->pickup_datetime ? \Carbon\Carbon::parse($b->pickup_datetime)->format('Y-m-d') : date('Y-m-d')),
                                'pickup_time' => $pTime,
                                'drop_date' => $dDate,
                                'drop_date_iso' => $b->drop_date ?: ($b->return_date ?: ($b->dropoff_datetime ? \Carbon\Carbon::parse($b->dropoff_datetime)->format('Y-m-d') : date('Y-m-d'))),
                                'drop_time' => $dTime,
                                'driver_mode' => $driverModeSimple,
                                'driver_option' => strtolower($driverModeSimple) === 'with' ? 'with' : 'without',
                                'duration' => $duration,
                                'amount' => $amt,
                                'amount_raw' => (float)($b->total_price ?: ($b->total_amount ?: 0)),
                                'payment' => $payMethod,
                                'payment_status' => $payStatus,
                                'status' => $status,
                                'aadhar' => $b->aadhar_number ?: '1234 5678 9012',
                                'driving_licence' => $b->driving_licence_number ?: 'GJ01 202600123456',
                            ]);
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <!-- 1. # -->
                            <td class="py-3.5 px-3 text-center text-gray-500">
                                {{ $rowNum }}
                            </td>

                            <!-- 2. Booking ID -->
                            <td class="py-3.5 px-4 font-extrabold text-[#0B1B3A]">
                                <a href="{{ route('admin.bookings.show', $b->id) }}" class="hover:text-amber-600 transition">
                                    {{ $bookingIdDisplay }}
                                </a>
                            </td>

                            <!-- 3. Customer -->
                            <td class="py-3.5 px-4 font-bold text-[#0B1B3A]">
                                {{ $cName }}
                            </td>

                            <!-- 4. Mobile -->
                            <td class="py-3.5 px-3 text-gray-700 font-mono text-[11px]">
                                {{ $cPhone }}
                            </td>

                            <!-- 5. Email -->
                            <td class="py-3.5 px-4 text-gray-500 text-[11px]">
                                {{ $cEmail }}
                            </td>

                            <!-- 6. Vehicle with Thumbnail -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2.5">
                                    <img src="{{ $vImage }}" 
                                         alt="{{ $vName }}" 
                                         loading="lazy"
                                         class="w-12 h-9 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0 shadow-2xs"
                                         onerror="this.onerror=null; this.src='{{ asset('images/admin/' . (strtolower($vType) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg')) }}';">
                                    <div>
                                        <div class="font-bold text-[#0B1B3A] text-xs leading-tight">{{ $vName }}</div>
                                        <div class="flex items-center gap-1.5 mt-0.5">
                                            <span class="px-1.5 py-0.2 text-[9px] font-black uppercase rounded {{ strtolower($vType) === 'bike' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                                                {{ $vType }}
                                            </span>
                                            <span class="text-[10px] text-gray-400 font-mono">{{ $vRegNo }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- 7. Type -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $vType }}
                            </td>

                            <!-- 8. Pickup -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $pCity }}
                            </td>

                            <!-- 9. Drop -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $dCity }}
                            </td>

                            <!-- 10. Pickup Date -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $pDate }}
                            </td>

                            <!-- 11. Drop Date -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $dDate }}
                            </td>

                            <!-- 12. Driver -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $driverModeSimple }}
                            </td>

                            <!-- 13. Amount -->
                            <td class="py-3.5 px-4 font-extrabold text-[#0B1B3A]">
                                ₹{{ $amt }}
                            </td>

                            <!-- 14. Payment -->
                            <td class="py-3.5 px-3 text-gray-700 font-medium">
                                {{ $payMethod }}
                            </td>

                            <!-- 15. Status matching Image 4 & 5 -->
                            <td class="py-3.5 px-4">
                                @if($status === 'confirmed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Confirmed
                                    </span>
                                @elseif($status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                                    </span>
                                @elseif($status === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Rejected
                                    </span>
                                @elseif($status === 'completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Completed
                                    </span>
                                @elseif($status === 'cancelled')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Cancelled
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-50 text-gray-600 border border-gray-100">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- 16. Actions matching Image 4 -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-2">
                                    <!-- Eye Icon (Quick View modal) -->
                                    <button type="button" 
                                            @click="selectedBooking = {{ $bookingJson }}; viewModal = true;" 
                                            class="p-1 text-gray-400 hover:text-gray-600 transition cursor-pointer" 
                                            title="Quick View Details">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>

                                    <!-- View Button matching Image 3 Reference -->
                                    <a href="{{ route('admin.bookings.show', $b->id) }}" 
                                       class="px-3.5 py-1.5 rounded-xl bg-[#0B1B3A] hover:bg-[#142646] text-white font-black text-xs transition inline-flex items-center justify-center shadow-2xs">
                                        View
                                    </a>

                                    <!-- Edit Button (Blue Circular Icon) -->
                                    <button type="button"
                                            @click="editBooking = Object.assign({}, {{ $bookingJson }}); editModal = true;"
                                            class="w-8 h-8 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition border border-blue-200 cursor-pointer shadow-2xs shrink-0"
                                            title="Edit Booking">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    <!-- PDF Invoice Icon matching Image 2 & Image 3 Reference (for Confirmed and Completed Bookings) -->
                                    @if(in_array($status, ['confirmed', 'completed']))
                                        <a href="{{ route('my-bookings.invoice', $b->id) }}" 
                                           target="_blank"
                                           class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-100 flex items-center justify-center transition shadow-2xs shrink-0" 
                                           title="Download / View Tax Invoice PDF">
                                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    <!-- When Status is PENDING: Show Confirm Button & Cancel -->
                                    @if($status === 'pending')
                                        <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="confirmed">
                                            <button type="submit" 
                                                    class="px-3.5 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition shadow-2xs cursor-pointer">
                                                Confirm
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel booking {{ $bookingIdDisplay }}?')">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" 
                                                    class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs transition cursor-pointer">
                                                Cancel
                                            </button>
                                        </form>

                                    <!-- When Status is CONFIRMED: Show Complete Button & Cancel (Matching Image 1) -->
                                    @elseif($status === 'confirmed')
                                        <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" 
                                                    class="px-3.5 py-1.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs transition shadow-2xs cursor-pointer">
                                                Complete
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.bookings.status', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to cancel booking {{ $bookingIdDisplay }}?')">
                                            @csrf
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" 
                                                    class="px-3.5 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs transition cursor-pointer">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Trash Icon (Delete) matching Image 3 Reference -->
                                    <form action="{{ route('admin.bookings.destroy', $b->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this booking?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded-xl bg-gray-50 text-gray-400 hover:text-rose-600 border border-gray-200 flex items-center justify-center transition cursor-pointer shadow-2xs shrink-0" title="Delete Booking">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="16" class="py-12 text-center text-gray-400">
                                No bookings found matching your search and filter criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    <!-- View Booking Details Modal -->
    <div x-show="viewModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-gray-100 space-y-5" @click.away="viewModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h3 class="text-lg font-black text-[#0B1B3A]" x-text="selectedBooking ? ('Booking Details - ' + selectedBooking.booking_number) : ''"></h3>
                    <p class="text-xs text-gray-400">Customer reservation and vehicle owner verification</p>
                </div>
                <button @click="viewModal = false" class="p-1 rounded-lg hover:bg-gray-100 text-gray-400 text-lg">&times;</button>
            </div>

            <template x-if="selectedBooking">
                <div class="space-y-4 text-xs">
                    <!-- 3 Cards: Customer, Vehicle, Owner -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <!-- Customer -->
                        <div class="p-3 bg-gray-50 rounded-xl space-y-1">
                            <p class="font-bold uppercase text-[10px] text-gray-400">Customer</p>
                            <p class="font-black text-[#0B1B3A] text-sm" x-text="selectedBooking.customer_name"></p>
                            <p class="text-gray-600" x-text="selectedBooking.customer_phone"></p>
                            <p class="text-gray-500 text-[11px]" x-text="selectedBooking.customer_email"></p>
                            <p class="text-gray-600 font-mono text-[10px]">Aadhaar: <span x-text="selectedBooking.aadhar"></span></p>
                        </div>

                        <!-- Vehicle -->
                        <div class="p-3 bg-gray-50 rounded-xl flex items-start gap-3">
                            <img :src="selectedBooking.vehicle_image" 
                                 class="w-14 h-11 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0 shadow-2xs" 
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='/images/admin/car-thumb.svg';">
                            <div class="space-y-0.5 min-w-0">
                                <p class="font-bold uppercase text-[10px] text-gray-400">Vehicle</p>
                                <p class="font-black text-[#0B1B3A] text-sm truncate" x-text="selectedBooking.vehicle_name"></p>
                                <p class="text-gray-600">Type: <span class="font-bold" x-text="selectedBooking.vehicle_type"></span></p>
                                <p class="text-gray-600 font-mono text-[10px]">Reg: <strong x-text="selectedBooking.vehicle_reg"></strong></p>
                            </div>
                        </div>

                        <!-- Fleet Owner -->
                        <div class="p-3 bg-amber-50/70 border border-amber-200 rounded-xl space-y-1">
                            <p class="font-bold uppercase text-[10px] text-amber-800">Fleet Owner</p>
                            <p class="font-black text-amber-900 text-sm" x-text="selectedBooking.owner_name"></p>
                            <p class="text-amber-800 text-[11px]">Responsible owner for vehicle dispatch</p>
                        </div>
                    </div>

                    <!-- Trip Specs -->
                    <div class="p-3 bg-gray-50 rounded-xl grid grid-cols-2 gap-3">
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold">Pickup Hub &amp; Schedule</span>
                            <p class="font-bold text-[#0B1B3A] mt-0.5" x-text="selectedBooking.pickup_location"></p>
                            <p class="text-gray-600" x-text="selectedBooking.pickup_date + ' at ' + selectedBooking.pickup_time"></p>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold">Drop Hub &amp; Schedule</span>
                            <p class="font-bold text-[#0B1B3A] mt-0.5" x-text="selectedBooking.drop_location"></p>
                            <p class="text-gray-600" x-text="selectedBooking.drop_date + ' at ' + selectedBooking.drop_time"></p>
                        </div>
                    </div>

                    <!-- Payment & Price -->
                    <div class="flex items-center justify-between p-3 bg-emerald-50/60 rounded-xl border border-emerald-200/60">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-emerald-800">Total Rental Price</p>
                            <p class="text-xl font-black text-[#0B1B3A]" x-text="'₹' + selectedBooking.amount"></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] uppercase font-bold text-gray-500" x-text="'Payment: ' + selectedBooking.payment + ' (' + selectedBooking.payment_status + ')'"></p>
                            <p class="text-xs font-bold text-gray-700" x-text="'Mode: ' + selectedBooking.driver_mode"></p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <a :href="'/admin/bookings/' + selectedBooking.id + '/print'" target="_blank"
                           class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 font-bold text-xs rounded-xl transition">
                            Print Invoice
                        </a>
                        <button @click="viewModal = false" class="px-5 py-2 bg-[#0B1B3A] hover:bg-[#1B2F55] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                            Close
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Reject Confirmation Modal -->
    <div x-show="rejectModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100 space-y-4" @click.away="rejectModal = false">
            <h3 class="text-base font-bold text-[#0B1B3A]">Reject Booking</h3>
            <p class="text-xs text-gray-500">
                Are you sure you want to reject booking <strong x-text="rejectNumber" class="text-rose-600"></strong>? A rejection notice will be registered and vehicle availability will remain free.
            </p>

            <form :action="'/admin/bookings/' + rejectBookingId + '/status'" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="status" value="rejected">
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Reason for Rejection</label>
                    <textarea name="reason" rows="2" placeholder="e.g. Vehicle undergoing unscheduled maintenance..." required
                              class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl p-2.5 text-xs text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                        Confirm Rejection
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Booking Modal -->
    <div x-show="editModal"
         x-cloak
         class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-gray-100 space-y-4" @click.away="editModal = false">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-[#0B1B3A]">
                        Edit Booking <span class="text-blue-600" x-text="editBooking.booking_number"></span>
                    </h3>
                    <p class="text-[11px] text-gray-500" x-text="editBooking.vehicle_name"></p>
                </div>
                <button type="button" @click="editModal = false" class="p-1.5 text-gray-400 hover:text-gray-600 rounded-lg transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form :action="'{{ request()->routeIs('admin.*') ? url('/admin/bookings') : url('/super-admin/bookings') }}/' + editBooking.id" method="POST" class="space-y-3.5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Customer Name</label>
                        <input type="text" name="customer_name" x-model="editBooking.customer_name" required
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Mobile</label>
                        <input type="text" name="customer_phone" x-model="editBooking.customer_phone"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Email</label>
                        <input type="email" name="customer_email" x-model="editBooking.customer_email"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Status</label>
                        <select name="status" x-model="editBooking.status"
                                class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="pending">Pending</option>
                            <option value="confirmed">Confirmed</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Pickup Location</label>
                        <input type="text" name="pickup_location" x-model="editBooking.pickup_location"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Drop Location</label>
                        <input type="text" name="drop_location" x-model="editBooking.drop_location"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Pickup Date</label>
                        <input type="date" name="pickup_date" x-model="editBooking.pickup_date_iso"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Drop Date</label>
                        <input type="date" name="drop_date" x-model="editBooking.drop_date_iso"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Driver</label>
                        <select name="driver_option" x-model="editBooking.driver_option"
                                class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="without">Without Driver</option>
                            <option value="with">With Driver</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Amount (₹)</label>
                        <input type="number" step="0.01" min="0" name="total_price" x-model="editBooking.amount_raw"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-gray-500 uppercase mb-1">Payment</label>
                        <select name="payment_method" x-model="editBooking.payment"
                                class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="UPI">UPI</option>
                            <option value="CASH">CASH</option>
                            <option value="COD">COD</option>
                            <option value="CARD">CARD</option>
                            <option value="NET BANKING">NET BANKING</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-gray-100">
                    <button type="button" @click="editModal = false" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold rounded-xl transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
