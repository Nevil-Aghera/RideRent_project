@extends('agent.layouts.app')

@section('title', 'Performance Reports — ' . $agentCity)
@section('page_title', 'Performance & Reports (' . $agentCity . ')')

@section('content')
<div class="space-y-6">

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Total Bookings</p>
            <h3 class="text-3xl font-black text-gray-900 mt-1">{{ $totalOrders }}</h3>
            <p class="text-xs text-gray-500 mt-1">Incoming for {{ $agentCity }}</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Approved Rides</p>
            <h3 class="text-3xl font-black text-emerald-600 mt-1">{{ $approvedOrders }}</h3>
            <p class="text-xs text-emerald-700 font-semibold mt-1">{{ $approvalRate }}% Acceptance rate</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">City Volume</p>
            <h3 class="text-3xl font-black text-[#082222] mt-1">₹{{ number_format($totalRevenue) }}</h3>
            <p class="text-xs text-gray-500 mt-1">Gross ride value</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-100 shadow-xs">
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400">Commission Earned</p>
            <h3 class="text-3xl font-black text-emerald-700 mt-1">₹{{ number_format($myCommissions) }}</h3>
            <p class="text-xs text-emerald-800 font-semibold mt-1">Rate: {{ $user->commission_percent ?? '5.00' }}%</p>
        </div>
    </div>

    <!-- Report Breakdown Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-6">
        <h3 class="text-base font-black text-[#082222] mb-1">Sub-Agent Operational Summary</h3>
        <p class="text-xs text-gray-500 mb-6">Overview of fleet management and customer fulfillment for {{ $agentCity }}</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="p-4 rounded-xl bg-gray-50 border border-gray-100 space-y-3 text-xs">
                <div class="flex justify-between py-1 border-b border-gray-200">
                    <span class="text-gray-500">Assigned Hub City:</span>
                    <span class="font-bold text-gray-900">{{ $agentCity }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-gray-200">
                    <span class="text-gray-500">Sub-Agent In-Charge:</span>
                    <span class="font-bold text-gray-900">{{ $user->name }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-gray-200">
                    <span class="text-gray-500">Contact Email:</span>
                    <span class="font-bold text-gray-900">{{ $user->email }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-gray-500">Account Status:</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800">
                        {{ $user->status ?? 'ACTIVE' }}
                    </span>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-emerald-50/50 border border-emerald-100 space-y-3 text-xs">
                <div class="flex justify-between py-1 border-b border-emerald-200/60">
                    <span class="text-emerald-900">Total Confirmed Bookings:</span>
                    <span class="font-mono font-bold text-emerald-950">{{ $approvedOrders }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-emerald-200/60">
                    <span class="text-emerald-900">Total Rejected / Cancelled:</span>
                    <span class="font-mono font-bold text-rose-700">{{ $rejectedOrders }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-emerald-200/60">
                    <span class="text-emerald-900">Sub-Agent Commission Rate:</span>
                    <span class="font-mono font-bold text-emerald-950">{{ $user->commission_percent ?? '5.00' }}%</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-emerald-900 font-bold">Total Commission Due/Paid:</span>
                    <span class="font-mono font-black text-emerald-700 text-sm">₹{{ number_format($myCommissions) }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
