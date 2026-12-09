@extends('admin.layouts.app')

@section('title', $booking->ride_label . ' Details')
@section('header_title', 'Reservation Details')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Top Bar -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-[#0F1E3A]">{{ $booking->ride_label }}</h1>
                @if(($booking->booking_source ?? 'offline') === 'website')
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-100 text-indigo-800 border border-indigo-200">
                        🌐 Website
                    </span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-200">
                        🏢 Offline
                    </span>
                @endif
                @if($booking->status === 'confirmed')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">Confirmed</span>
                @elseif($booking->status === 'pending')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Pending Approval</span>
                @elseif($booking->status === 'completed')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Completed</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Cancelled</span>
                @endif
            </div>
            <p class="text-xs text-gray-500 mt-1">Booked on {{ $booking->created_at->format('d M Y, h:i A') }}</p>
        </div>

        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.bookings.print', $booking->id) }}" target="_blank"
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 text-xs font-bold rounded-xl transition flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print Invoice</span>
            </a>

            @if(in_array($booking->status, ['pending', 'rejected', 'cancelled']))
                <form action="{{ route('admin.bookings.approve', $booking) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" onclick="return confirm('Confirm Booking #{{ $booking->id }}? This will validate dates and mark vehicle as booked.');"
                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>Confirm Booking</span>
                    </button>
                </form>
            @endif

            @if(in_array($booking->status, ['pending', 'confirmed']))
                <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="status" value="cancelled">
                    <button type="submit" onclick="return confirm('Cancel Booking #{{ $booking->id }}?');"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>Cancel Booking</span>
                    </button>
                </form>
            @endif

            <form action="{{ route('admin.bookings.destroy', $booking) }}" 
                  method="POST" 
                  onsubmit="return confirm('Are you sure you want to permanently delete Booking #{{ $booking->id }}?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold rounded-xl transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span>Delete</span>
                </button>
            </form>

            <a href="{{ route('admin.bookings.index') }}" 
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                &larr; Back to Bookings
            </a>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        
        <!-- Left: Details Card (2 cols) -->
        <div class="md:col-span-2 space-y-6">
            
            <!-- Vehicle Reserved Card -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Reserved Fleet Vehicle</h3>
                
                <div class="flex items-start gap-4">
                    <img src="{{ $booking->vehicle->image_url ?: asset('images/admin/car-thumb.svg') }}" 
                         alt="{{ $booking->vehicle->name ?? 'Vehicle' }}" 
                         class="w-28 h-20 rounded-xl object-cover border border-gray-200">
                    
                    <div class="space-y-1">
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-gray-100 text-gray-700">
                            {{ $booking->vehicle->type ?? 'Ride' }}
                        </span>
                        <h2 class="text-lg font-bold text-[#0F1E3A]">{{ $booking->vehicle->name ?? 'Vehicle' }}</h2>
                        <p class="text-xs text-gray-500">{{ $booking->vehicle->brand ?? '' }} • Hub: {{ $booking->vehicle->city ?? '' }}</p>
                        <p class="text-xs font-semibold text-[#0F1E3A] pt-1">
                            ₹{{ number_format($booking->vehicle->price_per_hour ?? 0, 2) }} / hr 
                            <span class="text-gray-400 font-normal">({{ $booking->vehicle->km_per_hour_included ?? 0 }} km/hr included)</span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Rental Timeline Card -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-4">Schedule Timeline</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-[#F5F7FA] p-4 rounded-xl">
                    <div>
                        <span class="block text-xs font-bold text-gray-400 uppercase">Pickup Datetime</span>
                        <p class="text-sm font-bold text-[#0F1E3A] mt-1">
                            {{ \Carbon\Carbon::parse($booking->pickup_datetime)->format('l, d F Y') }}
                        </p>
                        <p class="text-xs text-gray-500 font-semibold">
                            {{ \Carbon\Carbon::parse($booking->pickup_datetime)->format('h:i A') }}
                        </p>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-gray-400 uppercase">Dropoff Datetime</span>
                        <p class="text-sm font-bold text-[#0F1E3A] mt-1">
                            {{ \Carbon\Carbon::parse($booking->dropoff_datetime)->format('l, d F Y') }}
                        </p>
                        <p class="text-xs text-gray-500 font-semibold">
                            {{ \Carbon\Carbon::parse($booking->dropoff_datetime)->format('h:i A') }}
                        </p>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-600">
                    <span>Calculated Duration:</span>
                    <span class="font-bold text-[#0F1E3A] text-sm">{{ $booking->total_hours }} Hours</span>
                </div>
            </div>

            <!-- Customer Details Card -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400">Customer Profile</h3>
                    @if($booking->customer_photo)
                        <img src="{{ $booking->customer_photo_url }}" 
                             alt="{{ $booking->customer_name }}" 
                             class="w-12 h-12 rounded-full object-cover border-2 border-teal-600 shadow-2xs">
                    @endif
                </div>
                
                <div class="space-y-2 text-xs text-gray-600">
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Customer Name:</span>
                        <span class="font-bold text-[#0F1E3A]">{{ $booking->customer_name ?: ($booking->user->name ?? 'Guest User') }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Email Address:</span>
                        <span class="font-semibold text-[#0F1E3A]">{{ $booking->customer_email ?: ($booking->user->email ?? '—') }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Phone Contact:</span>
                        <span class="font-semibold text-[#0F1E3A]">{{ $booking->customer_phone ?: ($booking->user->phone ?? '—') }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Driving Licence No:</span>
                        <span class="font-bold text-[#0F1E3A]">{{ $booking->license_number ?: 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Initial Permitted Limit:</span>
                        <span class="font-bold text-[#0F1E3A]">{{ $booking->permitted_km ?: 'Unlimited Km' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Experience Type:</span>
                        <span class="font-bold text-[#0F1E3A]">{{ $booking->booking_type === 'with_driver' ? 'Chauffeur Driven (With Driver)' : 'Self-Drive' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-gray-50">
                        <span class="text-gray-400">Account Type:</span>
                        <span class="font-semibold text-[#0F1E3A] uppercase">{{ $booking->user->role ?? 'customer' }}</span>
                    </div>
                    
                    @if($booking->license_image_front || $booking->license_image_back)
                        <div class="pt-2">
                            <span class="block text-gray-400 font-bold mb-1.5 uppercase text-[10px]">Driving License Copies</span>
                            <div class="grid grid-cols-2 gap-3">
                                @if($booking->license_image_front)
                                    <div>
                                        <a href="{{ $booking->license_image_front_url }}" target="_blank" class="block group">
                                            <img src="{{ $booking->license_image_front_url }}" alt="License Front" class="w-full h-24 rounded-lg object-cover border border-gray-200 group-hover:opacity-90">
                                            <span class="block text-[10px] text-teal-700 font-bold mt-1 text-center">Front View &UpperRightArrow;</span>
                                        </a>
                                    </div>
                                @endif
                                @if($booking->license_image_back)
                                    <div>
                                        <a href="{{ $booking->license_image_back_url }}" target="_blank" class="block group">
                                            <img src="{{ $booking->license_image_back_url }}" alt="License Back" class="w-full h-24 rounded-lg object-cover border border-gray-200 group-hover:opacity-90">
                                            <span class="block text-[10px] text-teal-700 font-bold mt-1 text-center">Back View &UpperRightArrow;</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Fleet Owner Details Card -->
            @php
                $ownerObj = $booking->owner ?: ($booking->vehicle?->owner);
            @endphp
            <div class="bg-amber-50/60 rounded-2xl p-6 border border-amber-200/80 shadow-xs">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-amber-800">Fleet Owner Portfolio</h3>
                    <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-amber-200/70 text-amber-900">Vehicle Partner</span>
                </div>
                
                <div class="space-y-2 text-xs text-gray-700">
                    <div class="flex justify-between py-1 border-b border-amber-200/40">
                        <span class="text-gray-500">Owner Name:</span>
                        <span class="font-extrabold text-[#0B1B3A]">{{ $ownerObj?->name ?? 'RideRent Central Fleet' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-amber-200/40">
                        <span class="text-gray-500">Contact Number:</span>
                        <span class="font-semibold text-[#0B1B3A]">{{ $ownerObj?->phone ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-amber-200/40">
                        <span class="text-gray-500">Email Address:</span>
                        <span class="font-semibold text-[#0B1B3A]">{{ $ownerObj?->email ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-amber-200/40">
                        <span class="text-gray-500">City Hub:</span>
                        <span class="font-bold text-[#0B1B3A]">{{ $ownerObj?->city ?? 'Gujarat' }}</span>
                    </div>
                    @if($ownerObj)
                        <div class="pt-2 flex justify-end">
                            <a href="{{ route('admin.owners.show', $ownerObj->id) }}" class="text-[11px] font-bold text-amber-800 hover:underline">
                                View Full Owner Fleet &rarr;
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        <!-- Right: Actions & Financials (1 col) -->
        <div class="space-y-6">
            
            <!-- Fare Summary -->
            <div class="bg-gradient-to-br from-[#0F1E3A] to-[#1B2F55] text-white rounded-2xl p-6 shadow-sm">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-300">Total Invoice Amount</span>
                <p class="text-3xl font-black text-[#FDBB2D] mt-2 mb-4">
                    ₹{{ number_format($booking->total_amount ?: $booking->total_price, 2) }}
                </p>
                <div class="space-y-1.5 text-xs text-gray-300 pt-3 border-t border-gray-700/60">
                    <div class="flex justify-between">
                        <span>Base Amount:</span>
                        <span>₹{{ number_format($booking->base_amount ?: $booking->base_rent, 2) }}</span>
                    </div>
                    @if($booking->driver_charges > 0)
                        <div class="flex justify-between text-teal-300">
                            <span>Driver Charges:</span>
                            <span>₹{{ number_format($booking->driver_charges, 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span>Tax &amp; GST:</span>
                        <span>₹{{ number_format($booking->tax_amount ?: $booking->gst_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Payment Method:</span>
                        <span class="font-bold text-white uppercase">{{ $booking->payment_method ?: 'UPI' }}</span>
                    </div>
                    @if($booking->payment_reference)
                        <div class="flex justify-between text-amber-200">
                            <span>Payment Ref:</span>
                            <span class="font-mono text-[11px]">{{ $booking->payment_reference }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <span>Payment Status:</span>
                        <span class="font-bold {{ strtolower($booking->payment_status) === 'paid' ? 'text-emerald-400' : 'text-amber-400' }} uppercase">
                            {{ $booking->payment_status ?: 'Pending' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Status Modification Controls -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200/80 shadow-xs">
                <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Status Management</h3>
                <p class="text-xs text-gray-500 mb-4">Update the customer booking state. Confirming validates that no conflicting booking is scheduled for this vehicle.</p>
                
                <form action="{{ route('admin.bookings.status', $booking) }}" method="POST" class="space-y-3">
                    @csrf
                    
                    <div>
                        <select name="status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                            <option value="pending" {{ $booking->status === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                            <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed (Accept Booking)</option>
                            <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled (Reject/Void)</option>
                            <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed (Ride Finished)</option>
                        </select>
                    </div>

                    <button type="submit" 
                            class="w-full py-2.5 bg-[#FDBB2D] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-xs rounded-xl shadow-xs transition">
                        Update Booking State
                    </button>
                </form>
            </div>

        </div>

    </div>

</div>
@endsection
