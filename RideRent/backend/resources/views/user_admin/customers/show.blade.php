@extends('user_admin.layouts.app')

@section('title', 'Customer Details — ' . $customer->name)
@section('header_title', 'Customer Profile')

@section('content')
<div class="space-y-6 max-w-5xl">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('user-admin.customers.index') }}" class="text-xs font-bold text-amber-600 hover:underline flex items-center gap-1">
                &larr; Back to Customers
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight mt-1">{{ $customer->name }}</h1>
            <span class="text-xs text-gray-500">Customer Profile &amp; Rental Records</span>
        </div>
        <div>
            @if($customer->is_blocked || $customer->status === 'blocked')
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-600 border border-rose-200">Blocked</span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Active</span>
            @endif
        </div>
    </div>

    <!-- Profile Details Card in White Theme -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs">
        <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 border-b border-gray-100 pb-3 mb-4">Account Information</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 text-xs">
            <div>
                <span class="text-gray-400 block font-semibold mb-0.5">Full Name</span>
                <span class="font-bold text-[#0B1B3A] text-sm">{{ $customer->name }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold mb-0.5">Email Address</span>
                <span class="font-bold text-gray-700">{{ $customer->email }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold mb-0.5">Mobile Number</span>
                <span class="font-bold text-gray-700 font-mono">{{ $customer->phone ?: 'Not provided' }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold mb-0.5">City</span>
                <span class="font-bold text-gray-700">{{ $customer->city ?: 'Gujarat' }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold mb-0.5">Registered On</span>
                <span class="font-bold text-gray-700 font-mono">{{ $customer->created_at ? $customer->created_at->format('d M Y, h:i A') : '—' }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold mb-0.5">Total Bookings</span>
                <span class="font-black text-amber-600 text-sm">{{ $customer->bookings->count() }} Orders</span>
            </div>
        </div>
    </div>

    <!-- Booking History in White Theme -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-sm font-bold text-[#0B1B3A]">Booking History</h3>
            <p class="text-[11px] text-gray-400">All vehicle rentals by this customer</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-5">Booking ID</th>
                        <th class="py-3.5 px-5">Vehicle</th>
                        <th class="py-3.5 px-5">Vehicle Owner</th>
                        <th class="py-3.5 px-5">Dates</th>
                        <th class="py-3.5 px-5">Amount</th>
                        <th class="py-3.5 px-5 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customer->bookings as $b)
                        @php
                            $ownerName = $b->owner ? $b->owner->name : ($b->vehicle?->owner?->name ?: 'RideRent Fleet');
                            $st = strtolower($b->status);
                            $rideLabel = 'Ride ' . $b->id;
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 px-5 font-bold text-[#0B1B3A]">
                                <a href="{{ route('user-admin.bookings.show', $b) }}" class="hover:text-amber-600 transition">
                                    {{ $rideLabel }}
                                </a>
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-gray-800">
                                {{ $b->vehicle ? $b->vehicle->name : 'Vehicle #' . $b->vehicle_id }}
                            </td>
                            <td class="py-3.5 px-5 font-semibold text-gray-600">
                                {{ $ownerName }}
                            </td>
                            <td class="py-3.5 px-5 text-gray-600 font-mono text-[11px]">
                                {{ $b->pickup_datetime ? $b->pickup_datetime->format('d M Y') : '—' }} &rarr; {{ $b->dropoff_datetime ? $b->dropoff_datetime->format('d M Y') : '—' }}
                            </td>
                            <td class="py-3.5 px-5 font-black text-[#0B1B3A]">
                                ₹{{ number_format($b->total_price ?: $b->total_fare) }}
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if($st === 'confirmed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Confirmed</span>
                                @elseif($st === 'completed')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">Completed</span>
                                @elseif($st === 'pending')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-200">Pending</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">{{ ucfirst($st) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-400">No bookings made by this customer yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
