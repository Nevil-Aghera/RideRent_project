@extends('agent.layouts.app')

@section('title', 'Pending Approvals — ' . $agentCity)
@section('page_title', 'Pending Approvals (' . $agentCity . ')')

@section('content')
<div class="space-y-6">

    <!-- Header Actions & Search -->
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-black text-[#082222]">Pending Customer Bookings</h2>
            <p class="text-xs text-gray-500">Review, Approve or Reject incoming website reservations for {{ $agentCity }}</p>
        </div>

        <form action="{{ route('agent.pending') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Search booking #, customer, car..." 
                   class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-emerald-500 w-full sm:w-64">
            <button type="submit" class="px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Search
            </button>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        @if($pendingBookings->isEmpty())
            <div class="p-16 text-center text-gray-400">
                <div class="w-16 h-16 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-base font-black text-gray-800">No Pending Approvals!</h3>
                <p class="text-xs text-gray-500 mt-1">There are no outstanding customer bookings waiting for your approval in {{ $agentCity }}.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-600 font-extrabold uppercase tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-5">Booking ID</th>
                            <th class="py-4 px-5">Customer</th>
                            <th class="py-4 px-5">Vehicle</th>
                            <th class="py-4 px-5">Pickup & Drop Date</th>
                            <th class="py-4 px-5">Total Amount</th>
                            <th class="py-4 px-5 text-center">Decisions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($pendingBookings as $booking)
                            <tr class="hover:bg-emerald-50/40 transition">
                                <td class="py-4 px-5 font-mono font-bold text-gray-900">
                                    #BK{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="py-4 px-5">
                                    <p class="font-bold text-gray-900 text-sm">{{ $booking->customer_name ?: ($booking->user?->name ?? 'Customer') }}</p>
                                    <p class="text-gray-500 text-[11px] font-mono mt-0.5">{{ $booking->customer_phone ?: ($booking->user?->phone ?? '—') }}</p>
                                    <p class="text-gray-400 text-[11px]">{{ $booking->customer_email ?: ($booking->user?->email ?? '') }}</p>
                                </td>
                                <td class="py-4 px-5">
                                    <p class="font-bold text-gray-900 text-sm">{{ $booking->vehicle?->name ?? 'Vehicle' }}</p>
                                    <p class="text-gray-500 text-[11px]">{{ $booking->vehicle?->brand }} • {{ strtoupper($booking->vehicle?->type ?? 'CAR') }}</p>
                                    <p class="text-emerald-700 font-semibold text-[11px] mt-0.5">
                                        {{ $booking->with_driver ? 'With Driver' : 'Self-Drive' }}
                                    </p>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="space-y-1">
                                        <p class="font-semibold text-gray-900">
                                            From: {{ $booking->pickup_datetime ? $booking->pickup_datetime->format('d M Y, h:i A') : '—' }}
                                        </p>
                                        <p class="font-semibold text-gray-600 text-[11px]">
                                            To: {{ $booking->dropoff_datetime ? $booking->dropoff_datetime->format('d M Y, h:i A') : '—' }}
                                        </p>
                                        <p class="text-[11px] text-gray-400">
                                            📍 {{ $booking->pickup_city ?? $agentCity }} &rarr; {{ $booking->drop_city ?? $agentCity }}
                                        </p>
                                    </div>
                                </td>
                                <td class="py-4 px-5">
                                    <p class="font-mono font-black text-emerald-700 text-base">
                                        ₹{{ number_format($booking->total_price ?: $booking->total_fare) }}
                                    </p>
                                    <span class="inline-block px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $booking->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $booking->payment_status ?? 'Paid' }}
                                    </span>
                                </td>
                                <td class="py-4 px-5">
                                    <div class="flex items-center justify-center gap-2">
                                        <!-- Approve (Green) -->
                                        <form action="{{ route('agent.bookings.approve', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Approve booking #{{ $booking->id }}? Customer will receive confirmation.');"
                                                    class="px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white font-extrabold rounded-xl text-xs shadow-md shadow-emerald-500/20 transition cursor-pointer flex items-center gap-1.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                <span>Approve</span>
                                            </button>
                                        </form>

                                        <!-- Reject (Red) -->
                                        <form action="{{ route('agent.bookings.reject', $booking->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" 
                                                    onclick="return confirm('Reject booking #{{ $booking->id }}?');"
                                                    class="px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-extrabold rounded-xl text-xs transition cursor-pointer flex items-center gap-1.5">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                <span>Reject</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100">
                {{ $pendingBookings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
