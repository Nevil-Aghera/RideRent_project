<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Voucher #{{ $booking->booking_number ?: $booking->id }} - RideRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { font-size: 12px; }
        }
    </style>
</head>
<body class="bg-gray-100 text-[#0B1B3A] p-6 antialiased">
    
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-md border border-gray-200 overflow-hidden print:shadow-none print:border-none p-8">
        
        <!-- Action Buttons (Hidden on Print) -->
        <div class="no-print flex items-center justify-between pb-6 mb-6 border-b border-gray-100">
            <button onclick="window.history.back()" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                &larr; Back
            </button>
            <button onclick="window.print()" class="px-5 py-2.5 bg-[#FFC21A] hover:bg-amber-400 text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                <span>Print Voucher / Invoice</span>
            </button>
        </div>

        <!-- Header: RideRent Branding -->
        <div class="flex items-center justify-between pb-6 border-b-2 border-gray-100">
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-3xl font-black italic tracking-tight text-[#0B1B3A]">Ride<span class="text-[#FFC21A]">Rent</span></span>
                </div>
                <p class="text-xs text-gray-400 font-medium mt-1">Car &amp; Bike Self-Drive Rental Service</p>
                <p class="text-xs text-gray-500">Official Booking Confirmation Voucher</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold uppercase text-gray-400">VOUCHER NUMBER</p>
                <p class="text-xl font-black text-[#0B1B3A]">{{ $booking->booking_number ?: ('RR-B' . str_pad($booking->id, 5, '0', STR_PAD_LEFT)) }}</p>
                <p class="text-xs text-gray-500 mt-1">Date: {{ $booking->created_at ? $booking->created_at->format('d M Y, h:i A') : 'N/A' }}</p>
                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-extrabold uppercase
                    {{ $booking->status === 'confirmed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                    {{ $booking->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                    {{ $booking->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                    {{ $booking->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}">
                    Status: {{ strtoupper($booking->status) }}
                </span>
            </div>
        </div>

        <!-- 3-Column Entity Info: Customer, Vehicle, Fleet Owner -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 py-6 border-b border-gray-100">
            <!-- Customer -->
            <div class="bg-gray-50 p-4 rounded-xl">
                <p class="text-[11px] font-bold uppercase text-gray-400 tracking-wider">CUSTOMER DETAILS</p>
                <p class="text-sm font-black text-[#0B1B3A] mt-2">{{ $booking->customer_name ?: ($booking->user?->name ?? 'Customer') }}</p>
                <p class="text-xs text-gray-600 mt-1">Phone: {{ $booking->customer_phone ?: ($booking->user?->phone ?? 'N/A') }}</p>
                <p class="text-xs text-gray-600">Email: {{ $booking->customer_email ?: ($booking->user?->email ?? 'N/A') }}</p>
                @if($booking->city)
                    <p class="text-xs text-gray-600">City: {{ $booking->city }}</p>
                @endif
            </div>

            <!-- Vehicle -->
            <div class="bg-gray-50 p-4 rounded-xl">
                <p class="text-[11px] font-bold uppercase text-gray-400 tracking-wider">VEHICLE DETAILS</p>
                <p class="text-sm font-black text-[#0B1B3A] mt-2">{{ $booking->vehicle?->name ?? ($booking->vehicle_name ?? 'Vehicle') }}</p>
                <p class="text-xs text-gray-600 mt-1">Type: <span class="uppercase font-bold">{{ $booking->vehicle?->type ?? ($booking->vehicle_type ?? 'Car') }}</span></p>
                <p class="text-xs text-gray-600 font-mono">Reg. No: <strong>{{ $booking->vehicle?->registration_number ?: 'GJ01-XX-0000' }}</strong></p>
                <p class="text-xs text-gray-600">Fuel: {{ $booking->vehicle?->fuel_type ?? 'Petrol' }} • {{ $booking->vehicle?->transmission ?? 'Manual' }}</p>
            </div>

            <!-- Fleet Owner -->
            <div class="bg-amber-50/60 p-4 rounded-xl border border-amber-200/50">
                <p class="text-[11px] font-bold uppercase text-amber-800 tracking-wider">FLEET OWNER</p>
                @php
                    $ownerObj = $booking->owner ?: ($booking->vehicle?->owner);
                @endphp
                <p class="text-sm font-black text-[#0B1B3A] mt-2">{{ $ownerObj?->name ?? 'RideRent Fleet' }}</p>
                <p class="text-xs text-gray-600 mt-1">Contact: {{ $ownerObj?->phone ?? 'N/A' }}</p>
                <p class="text-xs text-gray-600">Email: {{ $ownerObj?->email ?? 'N/A' }}</p>
                <p class="text-xs text-gray-600">City Hub: <strong>{{ $ownerObj?->city ?? 'Gujarat' }}</strong></p>
            </div>
        </div>

        <!-- Rental Schedule Table -->
        <div class="py-6 border-b border-gray-100">
            <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-4">RENTAL SCHEDULE &amp; ROUTE</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 bg-gray-50 p-4 rounded-xl text-xs">
                <div>
                    <span class="text-gray-400 block font-semibold">Pickup Hub:</span>
                    <span class="font-bold text-[#0B1B3A] text-sm">{{ $booking->pickup_location ?: ($booking->pickup_city ?? 'Central Hub') }}</span>
                    <span class="text-gray-500 block">{{ $booking->pickup_city }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block font-semibold">Drop-off Hub:</span>
                    <span class="font-bold text-[#0B1B3A] text-sm">{{ $booking->drop_location ?: ($booking->drop_city ?? 'City Drop') }}</span>
                    <span class="text-gray-500 block">{{ $booking->drop_city }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block font-semibold">Pickup Schedule:</span>
                    <span class="font-bold text-[#0B1B3A]">
                        {{ $booking->pickup_date ?: ($booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('d M Y') : 'N/A') }}
                    </span>
                    <span class="text-gray-500 block font-mono">
                        {{ $booking->pickup_time ?: ($booking->pickup_datetime ? \Carbon\Carbon::parse($booking->pickup_datetime)->format('h:i A') : '10:00 AM') }}
                    </span>
                </div>
                <div>
                    <span class="text-gray-400 block font-semibold">Return Schedule:</span>
                    <span class="font-bold text-[#0B1B3A]">
                        {{ $booking->drop_date ?: ($booking->return_date ?: ($booking->dropoff_datetime ? \Carbon\Carbon::parse($booking->dropoff_datetime)->format('d M Y') : 'N/A')) }}
                    </span>
                    <span class="text-gray-500 block font-mono">
                        {{ $booking->drop_time ?: ($booking->dropoff_datetime ? \Carbon\Carbon::parse($booking->dropoff_datetime)->format('h:i A') : '10:00 AM') }}
                    </span>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-4 text-xs font-semibold">
                <span class="px-3 py-1 bg-gray-100 rounded-lg">Driver Mode: <strong>{{ (($booking->driver_option ?? $booking->drive_type) === 'with_driver') ? 'With Professional Driver' : 'Self-Drive (Without Driver)' }}</strong></span>
                <span class="px-3 py-1 bg-gray-100 rounded-lg">Rental Duration: <strong>{{ $booking->rental_days ?? ($booking->total_hours ? round($booking->total_hours/24, 1).' days' : '1 Day') }}</strong></span>
            </div>
        </div>

        <!-- Payment & Price Summary -->
        <div class="py-6 border-b border-gray-100 flex justify-between items-start">
            <div class="max-w-xs text-xs text-gray-500 space-y-1">
                <p class="font-bold text-gray-700">Payment Information</p>
                <p>Method: <strong class="uppercase">{{ $booking->payment_method ?: ($booking->payment_type ?? 'UPI') }}</strong></p>
                <p>Payment Status: <strong class="uppercase text-emerald-600">{{ $booking->payment_status ?: 'PAID' }}</strong></p>
                @if($booking->transaction_id)
                    <p class="font-mono text-[11px]">Txn ID: {{ $booking->transaction_id }}</p>
                @endif
            </div>

            <div class="w-64 space-y-2 text-xs">
                <div class="flex justify-between text-gray-600">
                    <span>Base Rental Rate:</span>
                    <span class="font-bold">₹{{ number_format(($booking->total_price ?: ($booking->total_amount ?: 1500)) * 0.82) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>GST &amp; Taxes (18%):</span>
                    <span class="font-bold">₹{{ number_format(($booking->total_price ?: ($booking->total_amount ?: 1500)) * 0.18) }}</span>
                </div>
                <div class="flex justify-between text-base font-black text-[#0B1B3A] pt-2 border-t border-gray-200">
                    <span>Total Amount Paid:</span>
                    <span>₹{{ number_format($booking->total_price ?: ($booking->total_amount ?: 1500)) }}</span>
                </div>
            </div>
        </div>

        <!-- Terms & Signature Footer -->
        <div class="pt-8 grid grid-cols-2 gap-8 text-xs text-gray-500">
            <div>
                <p class="font-bold text-gray-700">Rental Terms &amp; Instructions:</p>
                <ul class="list-disc list-inside space-y-1 mt-1 text-[11px]">
                    <li>Original Driving Licence and Aadhaar card must be presented at vehicle pickup.</li>
                    <li>Speed limit: Cars 100 km/h, Bikes 70 km/h.</li>
                    <li>Fuel policy: Return with the same fuel level as dispatched.</li>
                    <li>For 24x7 Roadside Assistance: call +91 98765 43210.</li>
                </ul>
            </div>
            <div class="flex flex-col justify-end items-end">
                <div class="w-48 border-b border-gray-400 pb-1 text-center font-bold text-gray-700">
                    Authorized Signatory
                </div>
                <p class="text-[11px] text-gray-400 mt-1">RideRent Fleet Operations</p>
            </div>
        </div>

    </div>

</body>
</html>
