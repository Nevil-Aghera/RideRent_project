@extends('agent.layouts.app')

@section('title', 'City Bookings — ' . $agentCity)
@section('page_title', 'City Bookings (' . $agentCity . ')')

@section('content')
<div class="space-y-6">

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        
        <!-- Status Tabs -->
        <div class="flex items-center gap-2 overflow-x-auto text-xs font-bold">
            <a href="{{ route('agent.bookings', ['status' => 'all']) }}" 
               class="px-3.5 py-2 rounded-xl transition {{ !request('status') || request('status') === 'all' ? 'bg-[#082222] text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Bookings
            </a>
            <a href="{{ route('agent.bookings', ['status' => 'pending']) }}" 
               class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'pending' ? 'bg-amber-500 text-white' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                <span>Pending</span>
                <span class="px-1.5 py-0.2 rounded-full bg-white/30 text-[10px]">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('agent.bookings', ['status' => 'confirmed']) }}" 
               class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'confirmed' ? 'bg-emerald-600 text-white' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                <span>Confirmed</span>
                <span class="px-1.5 py-0.2 rounded-full bg-white/30 text-[10px]">{{ $confirmedCount }}</span>
            </a>
            <a href="{{ route('agent.bookings', ['status' => 'rejected']) }}" 
               class="px-3.5 py-2 rounded-xl transition flex items-center gap-1.5 {{ request('status') === 'rejected' ? 'bg-rose-600 text-white' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                <span>Rejected</span>
                <span class="px-1.5 py-0.2 rounded-full bg-white/30 text-[10px]">{{ $rejectedCount }}</span>
            </a>
        </div>

        <!-- Search Bar -->
        <form action="{{ route('agent.bookings') }}" method="GET" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Search ID, customer, vehicle..." 
                   class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-emerald-500 w-full sm:w-60">
            <button type="submit" class="px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Search
            </button>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        @if($bookings->isEmpty())
            <div class="p-16 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <p class="font-bold text-gray-600">No bookings match the selected criteria in {{ $agentCity }}.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-600 font-extrabold uppercase tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="py-3.5 px-4"># ID</th>
                            <th class="py-3.5 px-4">Customer</th>
                            <th class="py-3.5 px-4">Vehicle</th>
                            <th class="py-3.5 px-4">Trip Dates</th>
                            <th class="py-3.5 px-4">Amount</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4 text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($bookings as $booking)
                            @php
                                $statusUpper = strtoupper($booking->status);
                                $statusBadge = match(strtolower($booking->status)) {
                                    'confirmed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                    'pending' => 'bg-amber-100 text-amber-800 border-amber-200',
                                    'rejected', 'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
                                    'completed' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    default => 'bg-gray-100 text-gray-800 border-gray-200',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-gray-900">
                                    #BK{{ str_pad($booking->id, 3, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-gray-900">{{ $booking->customer_name ?: ($booking->user?->name ?? 'Customer') }}</p>
                                    <p class="text-gray-500 text-[11px]">{{ $booking->customer_phone ?: ($booking->user?->phone ?? '—') }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <p class="font-bold text-gray-900">{{ $booking->vehicle?->name ?? 'Vehicle' }}</p>
                                    <p class="text-gray-400 text-[11px]">{{ $booking->vehicle?->brand }}</p>
                                </td>
                                <td class="py-3.5 px-4 text-[11px]">
                                    <p class="font-semibold text-gray-800">{{ $booking->pickup_datetime ? $booking->pickup_datetime->format('d M, h:i A') : '—' }}</p>
                                    <p class="text-gray-400">📍 {{ $booking->pickup_city ?? $agentCity }}</p>
                                </td>
                                <td class="py-3.5 px-4 font-mono font-bold text-gray-900">
                                    ₹{{ number_format($booking->total_price ?: $booking->total_fare) }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-black border uppercase {{ $statusBadge }}">
                                        {{ $statusUpper }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 text-center">
                                    @if(strtolower($booking->status) === 'pending')
                                        <div class="flex items-center justify-center gap-1.5">
                                            <form action="{{ route('agent.bookings.approve', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-lg text-[11px] transition">
                                                    Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('agent.bookings.reject', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold rounded-lg text-[11px] transition">
                                                    Reject
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-400 font-bold">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
