@extends('owner.layouts.app')

@section('title', 'Fleet Reports & Analytics')
@section('header_title', 'Reports & Analytics')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0B1B3A]">Fleet Reports &amp; Performance</h1>
            <p class="text-xs text-gray-500">Utilization, earnings breakdown, and booking performance for your fleet only</p>
        </div>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs">
            <span class="text-[11px] font-extrabold uppercase text-gray-400 block">Total Fleet Units</span>
            <span class="text-2xl font-black text-[#0B1B3A] mt-1 block">{{ $stats['total_vehicles'] }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-xs">
            <span class="text-[11px] font-extrabold uppercase text-blue-700 block">Total Bookings</span>
            <span class="text-2xl font-black text-blue-600 mt-1 block">{{ $stats['total_bookings'] }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-xs">
            <span class="text-[11px] font-extrabold uppercase text-emerald-700 block">Completed Trips</span>
            <span class="text-2xl font-black text-emerald-600 mt-1 block">{{ $stats['completed_bookings'] }}</span>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-xs">
            <span class="text-[11px] font-extrabold uppercase text-amber-700 block">Confirmed Earnings</span>
            <span class="text-2xl font-black text-[#0B1B3A] mt-1 block">₹{{ number_format($stats['total_revenue']) }}</span>
        </div>
    </div>

    <!-- Top Performing Fleet Vehicles -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6">
        <h2 class="text-base font-black text-[#0B1B3A] mb-4">Top Performing Vehicles in Your Fleet</h2>
        <div class="divide-y divide-gray-100">
            @forelse($topVehicles as $v)
                <div class="py-3.5 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-gray-100 flex items-center justify-center font-black text-xs text-[#0B1B3A]">
                            {{ strtoupper(substr($v->brand, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-extrabold text-[#0B1B3A] text-sm">{{ $v->name }}</p>
                            <p class="text-[11px] text-gray-400 font-semibold">{{ $v->registration_number ?: 'Registration on file' }} &bull; ₹{{ number_format($v->price_per_hour) }}/hr</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-blue-50 text-blue-700">
                            {{ $v->bookings_count }} Trips
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-xs text-gray-400 py-4 text-center">No vehicle performance data available yet.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
