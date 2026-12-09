@extends('admin.layouts.app')

@section('title', 'Analytics & Reports - RideRent Admin')

@section('content')
<div class="space-y-6">
    <!-- Header & Action Controls -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Business Reports & Analytics</h1>
            <p class="text-sm text-slate-500 mt-1">Multi-dimensional operational reports with role-based scoping</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reports.export', ['range' => $dateRange, 'type' => $reportType]) }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-slate-200 text-slate-700 font-bold rounded-xl text-xs hover:bg-slate-50 shadow-sm transition">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Export CSV / Excel
            </a>
        </div>
    </div>

    <!-- Date Range Filter Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.reports.index', ['range' => 'today', 'type' => $reportType]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $dateRange === 'today' ? 'bg-[#0B1B3A] text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Today
            </a>
            <a href="{{ route('admin.reports.index', ['range' => '7days', 'type' => $reportType]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $dateRange === '7days' ? 'bg-[#0B1B3A] text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Last 7 Days
            </a>
            <a href="{{ route('admin.reports.index', ['range' => 'this_month', 'type' => $reportType]) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ $dateRange === 'this_month' ? 'bg-[#0B1B3A] text-white shadow' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                This Month
            </a>
        </div>

        <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-center gap-2">
            <input type="hidden" name="range" value="custom">
            <input type="hidden" name="type" value="{{ $reportType }}">
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700">
            <span class="text-xs text-slate-400">to</span>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700">
            <button type="submit" class="px-3 py-1.5 bg-[#FFC21A] text-slate-900 font-bold rounded-xl text-xs hover:bg-yellow-400 transition">Filter</button>
        </form>
    </div>

    <!-- Summary KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Bookings</p>
            <h3 class="text-3xl font-extrabold text-slate-800 mt-2">{{ number_format($totalBookings) }}</h3>
            <p class="text-xs text-slate-500 mt-1">In selected range</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Total Revenue</p>
            <h3 class="text-3xl font-extrabold text-emerald-600 mt-2">₹{{ number_format($totalRevenue, 2) }}</h3>
            <p class="text-xs text-slate-500 mt-1">Confirmed + Completed</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider">Confirmed</p>
            <h3 class="text-3xl font-extrabold text-indigo-600 mt-2">{{ number_format($confirmedCount) }}</h3>
            <p class="text-xs text-slate-500 mt-1">Approved reservations</p>
        </div>
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm">
            <p class="text-xs font-semibold text-rose-500 uppercase tracking-wider">Pending / Rejected</p>
            <h3 class="text-3xl font-extrabold text-rose-500 mt-2">{{ number_format($pendingCount + $rejectedCount) }}</h3>
            <p class="text-xs text-slate-500 mt-1">{{ $pendingCount }} Pending &bull; {{ $rejectedCount }} Rejected</p>
        </div>
    </div>

    <!-- City Performance Breakdown -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm lg:col-span-1">
            <h3 class="text-base font-bold text-slate-800 mb-4">City Hub Distribution</h3>
            <div class="space-y-4">
                @foreach($cityReports as $city)
                <div>
                    <div class="flex justify-between text-xs font-semibold text-slate-700 mb-1">
                        <span>{{ $city['city'] }}</span>
                        <span>{{ $city['revenue'] }} ({{ $city['pickups'] }} trips)</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2">
                        <div class="bg-[#FFC21A] h-2 rounded-full" style="width: {{ min(100, $city['pickups'] * 5) }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden lg:col-span-2">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-base font-bold text-slate-800">Booking Records in Range</h3>
                <span class="text-xs text-slate-400">Page {{ $bookings->currentPage() }} of {{ $bookings->lastPage() }}</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Booking Ref</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Vehicle</th>
                            <th class="px-6 py-4">City</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($bookings as $b)
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-4 font-mono font-semibold text-slate-800">
                                {{ $b->booking_number ?? ('#BK-' . $b->id) }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-bold text-slate-800">{{ $b->customer_name ?: ($b->user->name ?? 'Guest') }}</div>
                                <div class="text-xs text-slate-400">{{ $b->customer_phone ?: ($b->user->phone ?? '—') }}</div>
                            </td>
                            <td class="px-6 py-4 text-slate-700">
                                {{ $b->vehicle->name ?? 'Vehicle' }}
                            </td>
                            <td class="px-6 py-4 text-xs font-semibold text-slate-600">
                                {{ $b->pickup_city ?? 'Rajkot' }}
                            </td>
                            <td class="px-6 py-4 font-extrabold text-slate-900">
                                ₹{{ number_format($b->total_price, 2) }}
                            </td>
                            <td class="px-6 py-4">
                                @if($b->status === 'confirmed' || $b->approval_status === 'confirmed')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">CONFIRMED</span>
                                @elseif($b->status === 'rejected' || $b->approval_status === 'rejected')
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">REJECTED</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">PENDING</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                No records found for the selected date range.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $bookings->appends(['range' => $dateRange, 'type' => $reportType])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
