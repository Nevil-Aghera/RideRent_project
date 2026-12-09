@extends('user_admin.layouts.app')

@section('title', 'Booking Management')
@section('header_title', 'Booking Management')

@section('content')
<div class="space-y-6" x-data="{ 
    cancelModalBooking: null, 
    cancelReason: '',
    viewModal: false,
    selectedBooking: null
}">

    <!-- Header Section matching Super Admin design -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
                Booking Management
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
                Review, confirm, complete, cancel, and track customer car &amp; bike reservations.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('user-admin.bookings.export', request()->all()) }}"
               class="py-2.5 px-4 bg-white border border-gray-200 hover:bg-gray-50 text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 self-start cursor-pointer">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 5 Top Summary Stat Cards in White Theme -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Bookings</p>
            <p class="text-3xl font-black text-[#0B1B3A] mt-1">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pending</p>
            <p class="text-3xl font-black text-amber-600 mt-1">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Confirmed</p>
            <p class="text-3xl font-black text-emerald-600 mt-1">{{ $stats['confirmed'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Completed</p>
            <p class="text-3xl font-black text-blue-600 mt-1">{{ $stats['completed'] }}</p>
        </div>
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100">
            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cancelled</p>
            <p class="text-3xl font-black text-rose-600 mt-1">{{ $stats['cancelled'] }}</p>
        </div>
    </div>

    <!-- Search & Filter Controls in White Theme -->
    <div class="bg-white rounded-2xl p-4 shadow-xs border border-gray-100">
        <form action="{{ route('user-admin.bookings.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Search Bookings</label>
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Booking ID, Customer, Phone, Vehicle..."
                           class="w-full text-xs font-semibold rounded-xl border border-gray-200 px-3.5 py-2.5 bg-[#F5F7FA] text-[#0B1B3A] placeholder-gray-400 focus:bg-white focus:border-[#FFC21A] focus:outline-none transition">
                </div>
            </div>

            <!-- Vehicle Type -->
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Vehicle Type</label>
                <select name="vehicle_type" class="w-full text-xs font-semibold rounded-xl border border-gray-200 px-3 py-2.5 bg-[#F5F7FA] text-[#0B1B3A] focus:bg-white focus:outline-none">
                    <option value="all">All Vehicles</option>
                    <option value="car" {{ request('vehicle_type') === 'car' ? 'selected' : '' }}>Cars</option>
                    <option value="bike" {{ request('vehicle_type') === 'bike' ? 'selected' : '' }}>Bikes &amp; Scooters</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full text-xs font-semibold rounded-xl border border-gray-200 px-3 py-2.5 bg-[#F5F7FA] text-[#0B1B3A] focus:bg-white focus:outline-none">
                    <option value="all">All Statuses</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="ongoing" {{ request('status') === 'ongoing' ? 'selected' : '' }}>Ongoing / Active</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <!-- Date From -->
            <div>
                <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">From Date</label>
                <input type="date" name="from_date" value="{{ request('from_date') }}"
                       class="w-full text-xs font-semibold rounded-xl border border-gray-200 px-3 py-2 bg-[#F5F7FA] text-[#0B1B3A] focus:bg-white focus:outline-none">
            </div>

            <!-- Date To / Submit -->
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}"
                           class="w-full text-xs font-semibold rounded-xl border border-gray-200 px-3 py-2 bg-[#F5F7FA] text-[#0B1B3A] focus:bg-white focus:outline-none">
                </div>
                <button type="submit" 
                        class="px-5 py-2.5 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition cursor-pointer">
                    Filter
                </button>
            </div>

        </form>
    </div>

    <!-- Complete Booking Management Table in White Theme -->
    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-3 text-center w-10">#</th>
                        <th class="py-3.5 px-4 font-bold">Booking ID</th>
                        <th class="py-3.5 px-4 font-bold">Customer</th>
                        <th class="py-3.5 px-3 font-bold">Mobile</th>
                        <th class="py-3.5 px-4 font-bold">Vehicle</th>
                        <th class="py-3.5 px-3 font-bold">Pickup</th>
                        <th class="py-3.5 px-3 font-bold">Drop</th>
                        <th class="py-3.5 px-3 font-bold">Schedule</th>
                        <th class="py-3.5 px-4 font-bold">Amount</th>
                        <th class="py-3.5 px-3 font-bold">Payment</th>
                        <th class="py-3.5 px-4 font-bold">Status</th>
                        <th class="py-3.5 px-4 font-bold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($bookings as $b)
                        @php
                            $rowNum = $bookings->firstItem() ? ($bookings->firstItem() + $loop->index) : $loop->iteration;
                            $bookingIdDisplay = 'Ride ' . $rowNum;
                            $cName = $b->customer_name ?: ($b->user?->name ?? 'Customer');
                            $cPhone = $b->customer_phone ?: ($b->user?->phone ?? '—');
                            $cEmail = $b->customer_email ?: ($b->user?->email ?? '—');
                            $vName = $b->vehicle?->name ?? ($b->vehicle_name ?? 'Baleno');
                            $vType = ucfirst($b->vehicle?->type ?? ($b->vehicle_type ?? 'Car'));
                            $vRegNo = $b->vehicle?->registration_number ?: 'GJ01-XX-0000';
                            $vImage = $b->vehicle?->primary_image ?? asset('images/admin/' . (strtolower($vType) === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));

                            $pCity = $b->pickup_location ?: ($b->pickup_city ?? 'Rajkot');
                            $dCity = $b->drop_location ?: ($b->drop_city ?? 'Ahmedabad');
                            $pDate = $b->pickup_date ?: ($b->pickup_datetime ? \Carbon\Carbon::parse($b->pickup_datetime)->format('d M Y') : '—');
                            $dDate = $b->drop_date ?: ($b->return_date ?: ($b->dropoff_datetime ? \Carbon\Carbon::parse($b->dropoff_datetime)->format('d M Y') : '—'));
                            
                            $amt = number_format($b->total_price ?: ($b->total_fare ?: 0));
                            $payMethod = $b->payment_method ?: ($b->payment_type ? strtoupper($b->payment_type) : 'COD');
                            $payStatus = strtolower($b->payment_status ?: 'pending');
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
                                'pickup_location' => $pCity,
                                'drop_location' => $dCity,
                                'pickup_date' => $pDate,
                                'drop_date' => $dDate,
                                'amount' => $amt,
                                'payment' => $payMethod,
                                'payment_status' => $payStatus,
                                'status' => $status,
                                'aadhar' => $b->aadhar_number ?: '—',
                                'driving_licence' => $b->driving_licence_number ?: '—',
                            ]);
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <!-- 1. # -->
                            <td class="py-3.5 px-3 text-center text-gray-500">
                                {{ $rowNum }}
                            </td>

                            <!-- 2. Booking ID -->
                            <td class="py-3.5 px-4 font-extrabold text-[#0B1B3A]">
                                <a href="{{ route('user-admin.bookings.show', $b) }}" class="hover:text-amber-600 transition">
                                    {{ $bookingIdDisplay }}
                                </a>
                            </td>

                            <!-- 3. Customer -->
                            <td class="py-3.5 px-4">
                                <div class="font-bold text-[#0B1B3A]">{{ $cName }}</div>
                                <div class="text-[11px] text-gray-400">{{ $cEmail }}</div>
                            </td>

                            <!-- 4. Mobile -->
                            <td class="py-3.5 px-3 text-gray-700 font-mono text-[11px]">
                                {{ $cPhone }}
                            </td>

                            <!-- 5. Vehicle with Thumbnail -->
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

                            <!-- 6. Pickup -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $pCity }}
                            </td>

                            <!-- 7. Drop -->
                            <td class="py-3.5 px-3 text-gray-700">
                                {{ $dCity }}
                            </td>

                            <!-- 8. Schedule -->
                            <td class="py-3.5 px-3 text-gray-700 text-[11px]">
                                <div>{{ $pDate }}</div>
                                <div class="text-gray-400 text-[10px]">to {{ $dDate }}</div>
                            </td>

                            <!-- 9. Amount -->
                            <td class="py-3.5 px-4 font-extrabold text-[#0B1B3A]">
                                ₹{{ $amt }}
                            </td>

                            <!-- 10. Payment -->
                            <td class="py-3.5 px-3">
                                @if($payStatus === 'paid')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">
                                        Paid
                                    </span>
                                @elseif($payStatus === 'refunded')
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200 uppercase">
                                        Refunded
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 uppercase">
                                        {{ $payStatus }}
                                    </span>
                                @endif
                            </td>

                            <!-- 11. Status -->
                            <td class="py-3.5 px-4">
                                @if($status === 'confirmed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Confirmed
                                    </span>
                                @elseif($status === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-600 border border-amber-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                                    </span>
                                @elseif(in_array($status, ['cancelled', 'rejected']))
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> {{ ucfirst($status) }}
                                    </span>
                                @elseif($status === 'completed')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-600 border border-blue-100">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Completed
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-50 text-gray-600 border border-gray-100">
                                        {{ ucfirst($status) }}
                                    </span>
                                @endif
                            </td>

                            <!-- 12. Actions (User Admin Specific) -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- Quick View Modal Trigger -->
                                    <button type="button" @click="selectedBooking = {{ $bookingJson }}; viewModal = true;"
                                            class="p-1 rounded-lg hover:bg-gray-100 text-gray-400 hover:text-gray-600 transition" title="Quick View">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </button>

                                    <!-- View Details link -->
                                    <a href="{{ route('user-admin.bookings.show', $b) }}"
                                       class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-[#0B1B3A] text-xs font-bold transition">
                                        View
                                    </a>

                                    <!-- PDF Invoice Icon (for Confirmed and Completed Bookings) -->
                                    @if(in_array($status, ['confirmed', 'completed']))
                                        <a href="{{ route('my-bookings.invoice', $b->id) }}" 
                                           target="_blank"
                                           class="p-1 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-200 hover:bg-emerald-100 transition shadow-2xs" 
                                           title="Download / View Tax Invoice PDF">
                                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    <!-- Confirm Action -->
                                    @if(in_array($status, ['pending', 'pending_approval']))
                                        <form action="{{ route('user-admin.bookings.approve', $b) }}" method="POST" class="inline" onsubmit="return confirm('Confirm and approve this booking?');">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition cursor-pointer">
                                                Confirm
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Mark as Completed -->
                                    @if($status === 'confirmed')
                                        <form action="{{ route('user-admin.bookings.complete', $b) }}" method="POST" class="inline" onsubmit="return confirm('Mark this booking as Completed?');">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition cursor-pointer">
                                                Complete
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Cancel Action -->
                                    @if(in_array($status, ['pending', 'confirmed']))
                                        <button type="button" 
                                                @click="cancelModalBooking = { id: {{ $b->id }}, number: '{{ $bookingIdDisplay }}' }"
                                                class="px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition cursor-pointer">
                                            Cancel
                                        </button>
                                    @endif

                                    <!-- Delete Action -->
                                    <form action="{{ route('user-admin.bookings.destroy', $b) }}" method="POST" class="inline" onsubmit="return confirm('Permanently delete this booking record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1 rounded-lg hover:bg-rose-50 text-gray-400 hover:text-rose-600 transition cursor-pointer" title="Delete Booking">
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
                            <td colspan="12" class="py-12 text-center text-gray-400">
                                <p class="text-sm font-bold">No bookings match the specified filters.</p>
                                <a href="{{ route('user-admin.bookings.index') }}" class="text-xs text-amber-600 hover:underline mt-1 inline-block">Reset Filters</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bookings->hasPages())
            <div class="p-4 border-t border-gray-100 flex items-center justify-between">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

    <!-- Quick View Details Modal in White Theme -->
    <div x-show="viewModal" 
         x-cloak 
         class="fixed inset-0 z-50 overflow-y-auto bg-black/50 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-2xl w-full p-6 shadow-2xl border border-gray-100 space-y-5" @click.away="viewModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-gray-100">
                <div>
                    <h3 class="text-lg font-black text-[#0B1B3A]" x-text="selectedBooking ? ('Booking Details - ' + selectedBooking.booking_number) : ''"></h3>
                    <p class="text-xs text-gray-400">Customer reservation and vehicle verification</p>
                </div>
                <button @click="viewModal = false" class="p-1 rounded-lg hover:bg-gray-100 text-gray-400 text-lg">&times;</button>
            </div>

            <template x-if="selectedBooking">
                <div class="space-y-4 text-xs">
                    <!-- 2 Cards: Customer & Vehicle -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <!-- Customer -->
                        <div class="p-3 bg-gray-50 rounded-xl space-y-1">
                            <p class="font-bold uppercase text-[10px] text-gray-400">Customer</p>
                            <p class="font-black text-[#0B1B3A] text-sm" x-text="selectedBooking.customer_name"></p>
                            <p class="text-gray-600" x-text="selectedBooking.customer_phone"></p>
                            <p class="text-gray-500 text-[11px]" x-text="selectedBooking.customer_email"></p>
                            <p class="text-gray-600 font-mono text-[10px]">Aadhaar: <span x-text="selectedBooking.aadhar"></span></p>
                        </div>

                        <!-- Vehicle with thumbnail -->
                        <div class="p-3 bg-gray-50 rounded-xl flex items-start gap-3">
                            <img :src="selectedBooking.vehicle_image" 
                                 class="w-16 h-12 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0 shadow-2xs" 
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='/images/admin/car-thumb.svg';">
                            <div class="space-y-0.5 min-w-0">
                                <p class="font-bold uppercase text-[10px] text-gray-400">Vehicle</p>
                                <p class="font-black text-[#0B1B3A] text-sm truncate" x-text="selectedBooking.vehicle_name"></p>
                                <p class="text-gray-600">Type: <span class="font-bold" x-text="selectedBooking.vehicle_type"></span></p>
                                <p class="text-gray-600 font-mono text-[10px]">Reg: <strong x-text="selectedBooking.vehicle_reg"></strong></p>
                            </div>
                        </div>
                    </div>

                    <!-- Trip Specs -->
                    <div class="p-3 bg-gray-50 rounded-xl grid grid-cols-2 gap-3">
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold">Pickup Hub &amp; Schedule</span>
                            <p class="font-bold text-[#0B1B3A] mt-0.5" x-text="selectedBooking.pickup_location"></p>
                            <p class="text-gray-600" x-text="selectedBooking.pickup_date"></p>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-[10px] uppercase font-bold">Drop Hub &amp; Schedule</span>
                            <p class="font-bold text-[#0B1B3A] mt-0.5" x-text="selectedBooking.drop_location"></p>
                            <p class="text-gray-600" x-text="selectedBooking.drop_date"></p>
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
                            <p class="text-xs font-bold text-gray-700 uppercase" x-text="'Status: ' + selectedBooking.status"></p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-end gap-2 pt-2">
                        <a :href="'/user-admin/bookings/' + selectedBooking.id + '/print'" target="_blank"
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

    <!-- Cancel Booking Confirmation Modal -->
    <div x-cloak x-show="cancelModalBooking !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100 space-y-4" @click.away="cancelModalBooking = null">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold text-[#0B1B3A]">Cancel Booking</h3>
                <button type="button" @click="cancelModalBooking = null" class="text-gray-400 hover:text-gray-600">&times;</button>
            </div>
            <p class="text-xs text-gray-600">
                Are you sure you want to cancel booking <strong x-text="cancelModalBooking?.number" class="text-rose-600 font-bold"></strong>? This will release the assigned vehicle.
            </p>
            <form :action="'/user-admin/bookings/' + cancelModalBooking?.id + '/cancel'" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Reason for cancellation</label>
                    <textarea name="cancellation_reason" x-model="cancelReason" rows="2" required placeholder="e.g. Cancelled on customer request"
                              class="w-full text-xs rounded-xl border border-gray-200 p-2.5 focus:border-[#FFC21A] focus:outline-none"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="cancelModalBooking = null" class="px-4 py-2 text-xs font-bold text-gray-600 hover:bg-gray-100 rounded-xl">Keep Booking</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-xl shadow-xs cursor-pointer">Confirm Cancellation</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
