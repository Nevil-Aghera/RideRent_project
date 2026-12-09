@extends('owner.layouts.app')

@section('title', 'Booking #' . $booking->id)
@section('header_title', 'Booking Details')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    @php
        $canApprove = $owner->hasPermission('bookings', 'approve');
        $canReject = $owner->hasPermission('bookings', 'reject');
        $canCancel = $owner->hasPermission('bookings', 'cancel');
        $canViewCustomer = $owner->hasPermission('bookings', 'view_customer');
        $canViewPickup = $owner->hasPermission('bookings', 'view_pickup');
        $canViewReturn = $owner->hasPermission('bookings', 'view_return');
    @endphp

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">{{ $booking->booking_number ?: ('Booking #' . $booking->id) }}</h1>
            <p class="text-xs text-gray-500 mt-1">Booked on {{ $booking->created_at ? $booking->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
        </div>
        <a href="{{ route('user.bookings.index') }}" 
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 transition">
            &larr; Back to Bookings
        </a>
    </div>

    <!-- Booking Details Grid -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs space-y-6">
        
        <!-- Status Banner -->
        <div class="flex items-center justify-between p-4 rounded-xl
            {{ $booking->status === 'confirmed' ? 'bg-emerald-50 text-emerald-900 border border-emerald-200' : '' }}
            {{ $booking->status === 'pending' ? 'bg-amber-50 text-amber-900 border border-amber-200' : '' }}
            {{ $booking->status === 'completed' ? 'bg-blue-50 text-blue-900 border border-blue-200' : '' }}
            {{ $booking->status === 'cancelled' ? 'bg-rose-50 text-rose-900 border border-rose-200' : '' }}
            {{ $booking->status === 'rejected' ? 'bg-rose-50 text-rose-900 border border-rose-200' : '' }}">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-wider">Current Booking State</p>
                <p class="text-base font-black uppercase mt-0.5">{{ $booking->status }}</p>
            </div>
            <div class="text-right">
                <p class="text-[10px] font-bold uppercase tracking-wider">Total Revenue</p>
                <p class="text-xl font-black">₹{{ number_format($booking->total_price) }}</p>
            </div>
        </div>

        <!-- Action Bar in Show View -->
        @if($booking->status === 'pending' && ($canApprove || $canReject))
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-200 flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-[#0B1B3A]">Pending Confirmation</p>
                    <p class="text-[11px] text-gray-400">Review request and approve or reject this booking</p>
                </div>
                <div class="flex items-center gap-2">
                    @if($canApprove)
                        <form action="{{ route('user.bookings.approve', $booking) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                                Approve Booking
                            </button>
                        </form>
                    @endif
                    @if($canReject)
                        <form action="{{ route('user.bookings.reject', $booking) }}" method="POST" class="inline" onsubmit="return confirm('Reject this booking?');">
                            @csrf
                            <button type="submit" class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                                Reject Booking
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif

        <!-- 2 Columns: Customer & Vehicle -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 text-xs text-gray-600">
            <!-- Customer -->
            <div class="bg-gray-50 p-4 rounded-xl space-y-1.5">
                <p class="text-[11px] font-bold uppercase text-gray-400">Customer Details</p>
                @if($canViewCustomer)
                    <p class="text-sm font-black text-[#0B1B3A]">{{ $booking->customer_name ?: ($booking->user?->name ?? 'Customer') }}</p>
                    <p>Phone: <span class="font-mono text-gray-800">{{ $booking->customer_phone ?: ($booking->user?->phone ?? '—') }}</span></p>
                    <p>Email: <span class="text-gray-800">{{ $booking->customer_email ?: ($booking->user?->email ?? '—') }}</span></p>
                @else
                    <p class="text-xs text-gray-400 italic">Customer details hidden by administrator policy.</p>
                @endif
            </div>

            <!-- Vehicle -->
            <div class="bg-gray-50 p-4 rounded-xl space-y-1.5">
                <p class="text-[11px] font-bold uppercase text-gray-400">Vehicle Booked</p>
                <p class="text-sm font-black text-[#0B1B3A]">{{ $booking->vehicle?->name ?? 'Vehicle' }}</p>
                <p>Type: <span class="font-bold uppercase text-gray-800">{{ $booking->vehicle?->type ?? 'Car' }}</span></p>
                <p>Reg. No: <span class="font-mono font-bold text-gray-800">{{ $booking->vehicle?->registration_number ?: 'GJ01-XX-0000' }}</span></p>
            </div>
        </div>

        <!-- Trip Details -->
        <div class="bg-gray-50 p-4 rounded-xl space-y-2 text-xs text-gray-600">
            <p class="text-[11px] font-bold uppercase text-gray-400">Route &amp; Schedule</p>
            <div class="grid grid-cols-2 gap-4 pt-1">
                <div>
                    <span class="text-gray-400 block font-semibold">Pickup:</span>
                    @if($canViewPickup)
                        <span class="font-bold text-[#0B1B3A]">{{ $booking->pickup_location ?: $booking->pickup_city }}</span>
                        <p class="text-[11px] text-gray-500">{{ $booking->pickup_date ?: ($booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('d M Y, h:i A') : 'N/A') }}</p>
                    @else
                        <span class="text-gray-400 italic">Pickup details restricted.</span>
                    @endif
                </div>
                <div>
                    <span class="text-gray-400 block font-semibold">Drop-off / Return:</span>
                    @if($canViewReturn)
                        <span class="font-bold text-[#0B1B3A]">{{ $booking->drop_location ?: $booking->drop_city }}</span>
                        <p class="text-[11px] text-gray-500">{{ $booking->drop_date ?: ($booking->dropoff_datetime ? \Carbon\Carbon::parse($booking->dropoff_datetime)->format('d M Y, h:i A') : 'N/A') }}</p>
                    @else
                        <span class="text-gray-400 italic">Return details restricted.</span>
                    @endif
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
