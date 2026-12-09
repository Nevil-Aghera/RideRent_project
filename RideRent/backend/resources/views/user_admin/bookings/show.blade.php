@extends('user_admin.layouts.app')

@section('title', 'Booking Details #' . ($booking->booking_number ?: $booking->id))

@section('content')
<div class="space-y-6">

    <!-- Top Navigation & Action Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('user-admin.bookings.index') }}" class="text-xs font-bold text-gray-400 hover:text-gray-700">&larr; Back to Bookings</a>
                <span class="text-gray-300">/</span>
                <span class="text-xs font-bold text-[#0B1437]">{{ $booking->booking_number ?: ('#RR-' . (1000 + $booking->id)) }}</span>
            </div>
            <h1 class="text-2xl font-black text-[#0B1437] tracking-tight mt-1">Booking Details</h1>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center gap-2">
            @php $statusLower = strtolower($booking->status); @endphp

            @if(in_array($statusLower, ['pending', 'pending_approval']))
                <form action="{{ route('user-admin.bookings.approve', $booking) }}" method="POST" onsubmit="return confirm('Confirm and approve this booking?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-2xs cursor-pointer">
                        Confirm Booking
                    </button>
                </form>
            @endif

            @if($statusLower === 'confirmed')
                <form action="{{ route('user-admin.bookings.complete', $booking) }}" method="POST" onsubmit="return confirm('Mark this booking as Completed?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition shadow-2xs cursor-pointer">
                        Mark as Completed
                    </button>
                </form>
            @endif

            @if(in_array($statusLower, ['pending', 'confirmed']))
                <form action="{{ route('user-admin.bookings.cancel', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs rounded-xl transition cursor-pointer">
                        Cancel Booking
                    </button>
                </form>
            @endif

            <a href="{{ route('user-admin.bookings.print', $booking) }}" target="_blank"
               class="px-4 py-2 bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-bold text-xs rounded-xl transition shadow-2xs flex items-center gap-1.5">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                <span>Print Invoice</span>
            </a>
        </div>
    </div>

    <!-- Status Timeline Bar -->
    <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs">
        <h2 class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4">Status Timeline</h2>
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 text-center">
            
            <!-- Step 1: Initiated -->
            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200">
                <span class="text-xs font-black text-emerald-800 block">1. Reservation Initiated</span>
                <span class="text-[10px] text-emerald-600 block mt-0.5">{{ $booking->created_at ? $booking->created_at->format('d/m/Y h:i A') : 'Completed' }}</span>
            </div>

            <!-- Step 2: Verification / Confirmation -->
            <div class="p-3 rounded-xl {{ in_array($statusLower, ['confirmed', 'completed']) ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : ($statusLower === 'pending' ? 'bg-amber-50 border border-amber-200 text-amber-800' : 'bg-gray-50 border border-gray-200 text-gray-400') }}">
                <span class="text-xs font-black block">2. Admin Confirmation</span>
                <span class="text-[10px] block mt-0.5">
                    @if($booking->confirmed_at)
                        {{ $booking->confirmed_at->format('d/m/Y h:i A') }}
                    @elseif($statusLower === 'pending')
                        Awaiting Admin Approval
                    @else
                        Pending
                    @endif
                </span>
            </div>

            <!-- Step 3: Trip In Progress / Active -->
            <div class="p-3 rounded-xl {{ $statusLower === 'completed' ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : ($statusLower === 'confirmed' ? 'bg-blue-50 border border-blue-200 text-blue-800' : 'bg-gray-50 border border-gray-200 text-gray-400') }}">
                <span class="text-xs font-black block">3. Trip In Progress</span>
                <span class="text-[10px] block mt-0.5">
                    {{ $booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('d/m/Y h:i A') : 'Scheduled' }}
                </span>
            </div>

            <!-- Step 4: Completed or Cancelled -->
            <div class="p-3 rounded-xl {{ $statusLower === 'completed' ? 'bg-emerald-50 border border-emerald-200 text-emerald-800' : ($statusLower === 'cancelled' ? 'bg-rose-50 border border-rose-200 text-rose-800' : 'bg-gray-50 border border-gray-200 text-gray-400') }}">
                <span class="text-xs font-black block">
                    {{ $statusLower === 'cancelled' ? '4. Cancelled' : '4. Completed' }}
                </span>
                <span class="text-[10px] block mt-0.5">
                    @if($statusLower === 'completed')
                        Trip successfully completed
                    @elseif($statusLower === 'cancelled')
                        {{ $booking->cancellation_reason ?: 'Cancelled by User Admin' }}
                    @else
                        Scheduled for return
                    @endif
                </span>
            </div>

        </div>
    </div>

    <!-- 3 Core Detail Cards -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Card 1: Customer Information -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-extrabold text-[#0B1437]">Customer Info</h3>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-gray-100 text-gray-600">ID #{{ $booking->user_id ?: 'Guest' }}</span>
            </div>
            
            <div class="space-y-2.5 text-xs">
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Full Name</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $booking->customer_name ?: ($booking->user?->name ?: 'Customer') }}</span>
                </div>
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Contact Number</span>
                    <span class="font-mono text-gray-800">{{ $booking->customer_phone ?: ($booking->user?->phone ?: '—') }}</span>
                </div>
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Email Address</span>
                    <span class="text-gray-800">{{ $booking->customer_email ?: ($booking->user?->email ?: '—') }}</span>
                </div>
                @if($booking->aadhar_number)
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Aadhaar Card No.</span>
                    <span class="font-mono text-gray-800">{{ $booking->aadhar_number }}</span>
                </div>
                @endif
                @if($booking->license_number)
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Driving Licence No.</span>
                    <span class="font-mono text-gray-800">{{ $booking->license_number }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Card 2: Vehicle & Trip Information -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-extrabold text-[#0B1437]">Vehicle &amp; Trip Info</h3>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ ($booking->vehicle?->type ?: 'car') === 'car' ? 'bg-amber-100 text-amber-800' : 'bg-blue-100 text-blue-800' }}">
                    {{ ucfirst($booking->vehicle?->type ?: 'Car') }}
                </span>
            </div>

            <div class="space-y-2.5 text-xs">
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Vehicle Name</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $booking->vehicle?->name ?: 'N/A' }}</span>
                </div>
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Registration / Plate</span>
                    <span class="font-mono text-gray-800 uppercase">{{ $booking->vehicle?->license_plate ?: ($booking->vehicle?->registration_number ?: 'GJ-01-XX-0000') }}</span>
                </div>
                <div>
                    <span class="text-gray-400 font-semibold block text-[11px]">Fleet Owner</span>
                    <span class="text-gray-800 font-bold">{{ $booking->owner?->name ?: ($booking->vehicle?->owner?->name ?: 'Fleet Owner') }}</span>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-1 border-t border-gray-100">
                    <div>
                        <span class="text-gray-400 font-semibold block text-[10px]">Pickup Date &amp; Time</span>
                        <span class="font-bold text-gray-800 text-[11px]">
                            {{ $booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('d/m/Y h:i A') : $booking->pickup_date }}
                        </span>
                        <span class="text-gray-500 text-[10px] block">{{ $booking->pickup_city }}</span>
                    </div>
                    <div>
                        <span class="text-gray-400 font-semibold block text-[10px]">Return Date &amp; Time</span>
                        <span class="font-bold text-gray-800 text-[11px]">
                            {{ $booking->dropoff_datetime ? \Carbon\Carbon::parse($booking->dropoff_datetime)->format('d/m/Y h:i A') : $booking->drop_date }}
                        </span>
                        <span class="text-gray-500 text-[10px] block">{{ $booking->drop_city }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Price Breakdown & Payment Info -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs space-y-4">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-sm font-extrabold text-[#0B1437]">Financial Breakdown</h3>
                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ strtolower($booking->payment_status ?: '') === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                    {{ $booking->payment_status ?: 'PENDING' }}
                </span>
            </div>

            <div class="space-y-2 text-xs">
                <div class="flex justify-between text-gray-600">
                    <span>Base Rental Fare</span>
                    <span class="font-semibold text-gray-900">₹{{ number_format($booking->base_rent ?: round(($booking->total_price ?: 2000) * 0.8, 2)) }}</span>
                </div>
                @if($booking->driver_charges > 0)
                <div class="flex justify-between text-gray-600">
                    <span>Driver Charges</span>
                    <span class="font-semibold text-gray-900">₹{{ number_format($booking->driver_charges) }}</span>
                </div>
                @endif
                <div class="flex justify-between text-gray-600">
                    <span>Security Deposit (Refundable)</span>
                    <span class="font-semibold text-gray-900">₹{{ number_format($booking->security_deposit ?: 1000) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>GST (Taxes)</span>
                    <span class="font-semibold text-gray-900">₹{{ number_format($booking->gst_amount ?: round(($booking->total_price ?: 2000) * 0.05, 2)) }}</span>
                </div>
                <div class="pt-2 border-t border-gray-200 flex justify-between items-baseline">
                    <span class="font-black text-[#0B1437] text-sm">Total Amount</span>
                    <span class="font-black text-emerald-700 text-base">₹{{ number_format($booking->total_price ?: $booking->total_fare) }}</span>
                </div>

                <div class="pt-2 text-[11px] text-gray-400 space-y-0.5 border-t border-gray-100">
                    <div>Payment Method: <strong class="text-gray-700">{{ $booking->payment_method ?: 'UPI / Card' }}</strong></div>
                    @if($booking->transaction_id)
                    <div>Txn ID: <strong class="font-mono text-gray-700">{{ $booking->transaction_id }}</strong></div>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
