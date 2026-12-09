@extends('admin.layouts.app')

@section('title', 'Payments')

@section('content')
<div class="space-y-6" x-data="paymentsManager()">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-[#0B1B3A] tracking-tight">Payments</h1>
            <p class="text-xs sm:text-sm text-gray-500 font-medium mt-1">
                All car and bike booking payments in one place.
            </p>
        </div>

        <!-- Filter & Search toolbar -->
        <div class="flex items-center gap-3">
            <a href="{{ request()->routeIs('super-admin.*') ? route('super-admin.payments.export', request()->query()) : route('admin.payments.export', request()->query()) }}"
               download
               class="inline-flex items-center gap-2 bg-[#0B1B3A] hover:bg-[#142646] text-white px-5 py-2.5 rounded-xl text-xs font-black transition cursor-pointer shadow-sm">
                <svg class="w-4 h-4 text-[#FFC21A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 4 Summary Stat Cards in White Theme -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <!-- 1. Total Collected -->
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Collected</p>
                <p class="text-2xl sm:text-3xl font-black text-[#0B1B3A] mt-1">₹{{ number_format($totalCollected) }}</p>
                <p class="text-[11px] text-emerald-600 font-semibold mt-0.5">Cleared bookings</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- 2. Pending Payments -->
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pending ({{ $pendingCount }})</p>
                <p class="text-2xl sm:text-3xl font-black text-amber-600 mt-1">₹{{ number_format($pendingPayments) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Awaiting clearance</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- 3. Failed -->
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Failed ({{ $failedCount }})</p>
                <p class="text-2xl sm:text-3xl font-black text-rose-600 mt-1">₹{{ number_format($failedPayments) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Declined attempts</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- 4. Refunded -->
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Refunded</p>
                <p class="text-2xl sm:text-3xl font-black text-blue-600 mt-1">₹{{ number_format($refundedPayments) }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Cancelled returns</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Main Payment Transactions Table Card -->
    <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 space-y-6">

        <!-- Table Toolbar: Title, Tabs & Search -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-4 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-black text-[#0B1B3A]">Payment Transactions</h2>
                <span class="text-xs text-gray-400 font-bold block mt-0.5">
                    {{ $payments->total() }} records
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Vehicle Type Tabs: All | Cars | Bikes (Matches screenshot) -->
                <div class="inline-flex items-center bg-[#F8FAFC] border border-gray-200 rounded-2xl p-1">
                    <a href="{{ request()->fullUrlWithQuery(['type' => 'all', 'page' => 1]) }}"
                       class="px-4 py-1.5 rounded-xl text-xs font-black transition cursor-pointer {{ $vehicleType === 'all' ? 'bg-[#FF5E00] text-white shadow-xs' : 'text-gray-600 hover:text-[#0B1B3A]' }}">
                        All
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['type' => 'cars', 'page' => 1]) }}"
                       class="px-4 py-1.5 rounded-xl text-xs font-black transition cursor-pointer {{ $vehicleType === 'cars' || $vehicleType === 'car' ? 'bg-[#FF5E00] text-white shadow-xs' : 'text-gray-600 hover:text-[#0B1F3A]' }}">
                        Cars
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['type' => 'bikes', 'page' => 1]) }}"
                       class="px-4 py-1.5 rounded-xl text-xs font-black transition cursor-pointer {{ $vehicleType === 'bikes' || $vehicleType === 'bike' ? 'bg-[#FF5E00] text-white shadow-xs' : 'text-gray-600 hover:text-[#0B1F3A]' }}">
                        Bikes
                    </a>
                </div>

                <!-- Status Filter Dropdown -->
                <select onchange="window.location.href=this.value"
                        class="bg-[#F8FAFC] border border-gray-200 rounded-2xl px-3 py-2 text-xs font-bold text-[#0B1F3A] focus:outline-none cursor-pointer">
                    <option value="{{ request()->fullUrlWithQuery(['status' => 'all', 'page' => 1]) }}">All Status</option>
                    <option value="{{ request()->fullUrlWithQuery(['status' => 'paid', 'page' => 1]) }}" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="{{ request()->fullUrlWithQuery(['status' => 'pending', 'page' => 1]) }}" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="{{ request()->fullUrlWithQuery(['status' => 'failed', 'page' => 1]) }}" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="{{ request()->fullUrlWithQuery(['status' => 'refunded', 'page' => 1]) }}" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>

                <!-- Search Input -->
                <form action="{{ route('admin.payments.index') }}" method="GET" class="relative">
                    @if(request('type')) <input type="hidden" name="type" value="{{ request('type') }}"> @endif
                    @if(request('status')) <input type="hidden" name="status" value="{{ request('status') }}"> @endif
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search Booking ID, name, mobile..."
                           class="w-56 sm:w-64 pl-9 pr-3 py-2 bg-[#F8FAFC] border border-gray-200 rounded-2xl text-xs font-semibold text-[#0B1F3A] placeholder-gray-400 focus:outline-none focus:border-[#FFC21A] transition">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </form>
            </div>
        </div>

        <!-- Table Listing -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-[#FAFBFD] border-b border-gray-100 text-[11px] font-black text-gray-400 uppercase tracking-wider">
                        <th class="py-4 px-4 text-center w-12">#</th>
                        <th class="py-4 px-4">Booking ID</th>
                        <th class="py-4 px-4">Customer</th>
                        <th class="py-4 px-4">Vehicle</th>
                        <th class="py-4 px-4">Route</th>
                        <th class="py-4 px-4">Amount</th>
                        <th class="py-4 px-4">Method</th>
                        <th class="py-4 px-4">Payment</th>
                        <th class="py-4 px-4">Booking</th>
                        <th class="py-4 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-semibold">
                    @forelse($payments as $p)
                        @php
                            $rowNum = method_exists($payments, 'firstItem') && $payments->firstItem() ? ($payments->firstItem() + $loop->index) : (method_exists($payments, 'currentPage') ? (($payments->currentPage() - 1) * $payments->perPage() + $loop->iteration) : $loop->iteration);
                            $b = $p->booking;
                            $v = $b ? $b->vehicle : null;
                            $rideLabel = $b ? $b->ride_label : ('Ride ' . $rowNum);
                            $bNum = $rideLabel;
                            $vName = $v ? $v->name : ($p->vehicle_type === 'bike' ? 'Bike' : 'Car');
                            $isBike = $p->vehicle_type === 'bike' || ($v && in_array(strtolower($v->type), ['bike', 'activa', 'scooter']));
                            $route = ($b ? $b->pickup_city : 'Ahmedabad') . ' → ' . ($b ? ($b->drop_city ?: $b->pickup_city) : 'Surat');
                            $method = ($b && !empty($b->payment_method)) ? $b->payment_method : ($p->method ?: ($p->status === 'pending' ? 'COD' : 'UPI'));

                            // Payment status badge
                            $payBadgeClass = match(strtolower($p->status)) {
                                'paid' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                'failed' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                'refunded', 'partially_refunded' => 'bg-gray-100 text-gray-600 border border-gray-200',
                                default => 'bg-gray-50 text-gray-700 border border-gray-200',
                            };

                            // Booking status badge
                            $bookingStatus = $b ? strtolower($b->status) : ($p->status === 'paid' ? 'confirmed' : 'pending');
                            $bookBadgeClass = match($bookingStatus) {
                                'confirmed', 'completed' => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
                                'pending' => 'bg-amber-50 text-amber-700 border border-amber-200',
                                'cancelled', 'rejected' => 'bg-rose-50 text-rose-700 border border-rose-200',
                                default => 'bg-gray-50 text-gray-700 border border-gray-200',
                            };
                        @endphp
                        <tr class="hover:bg-[#F8FAFC] transition-colors">
                            <!-- 0. Row Serial Number (1, 2, 3...) -->
                            <td class="py-4 px-4 text-center font-bold text-gray-400 text-xs">
                                {{ $rowNum }}
                            </td>

                            <!-- Booking ID -->
                            <td class="py-4 px-4 font-black text-[#0B1B3A]">
                                <button type="button" @click="openDrawer({{ $p->id }})" class="hover:text-[#FF5E00] cursor-pointer">
                                    {{ $rideLabel }}
                                </button>
                            </td>

                            <!-- Customer -->
                            <td class="py-4 px-4">
                                <span class="font-bold text-[#0B1B3A] block">{{ ($b && !empty($b->customer_name)) ? $b->customer_name : ($p->customer_name ?: ($b && $b->user ? $b->user->name : 'Customer')) }}</span>
                                <span class="text-[11px] text-gray-400 block font-normal">{{ $p->customer_phone ?: ($b ? $b->customer_phone : '') }}</span>
                            </td>

                            <!-- Vehicle with CAR/BIKE badge -->
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold text-[#0B1B3A]">{{ $vName }}</span>
                                    <span class="text-[9px] font-black px-1.5 py-0.5 rounded-full {{ $isBike ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $isBike ? 'BIKE' : 'CAR' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Route -->
                            <td class="py-4 px-4 text-gray-600 font-medium whitespace-nowrap">
                                {{ $route }}
                            </td>

                            <!-- Amount -->
                            <td class="py-4 px-4 font-black text-[#0B1B3A]">
                                ₹{{ number_format($p->amount) }}
                            </td>

                            <!-- Method -->
                            <td class="py-4 px-4 text-gray-600 font-semibold">
                                {{ $method }}
                            </td>

                            <!-- Payment Status Badge -->
                            <td class="py-4 px-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $payBadgeClass }}">
                                    {{ ucfirst($p->status) }}
                                </span>
                            </td>

                            <!-- Booking Status Badge -->
                            <td class="py-4 px-4">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black {{ $bookBadgeClass }}">
                                    {{ ucfirst($bookingStatus) }}
                                </span>
                            </td>

                            <!-- Actions -->
                            <td class="py-4 px-4 text-right">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- View Details Button -->
                                    <button type="button"
                                            @click="openDrawer({{ $p->id }})"
                                            title="View"
                                            class="p-1.5 text-gray-500 hover:text-[#0B1B3A] hover:bg-gray-100 rounded-lg transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>

                                    <!-- Print/Invoice Button: ONLY for Paid AND Confirmed -->
                                    @if(strtolower($p->status) === 'paid' && in_array(strtolower($bookingStatus), ['confirmed', 'completed']))
                                    <a href="{{ route('admin.payments.invoice', $p->id) }}"
                                       target="_blank"
                                       title="Invoice PDF"
                                       class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </a>
                                    @endif

                                    <!-- Mark as Paid (if pending/failed and not cancelled) -->
                                    @if($p->status !== 'paid' && $p->status !== 'refunded' && $bookingStatus !== 'cancelled')
                                    <button type="button"
                                            @click="openMarkPaidModal({{ $p->id }}, '{{ $bNum }}', {{ $p->amount }})"
                                            title="Mark as Paid"
                                            class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </button>
                                    @endif

                                    <!-- Delete Payment & Cascade to Booking -->
                                    <form action="{{ route('admin.payments.destroy', $p->id) }}" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete payment #{{ $p->id }} ({{ $bNum }})? This will permanently remove both the payment and booking from all pages.');"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Delete Payment & Booking"
                                                class="p-1.5 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-gray-400">
                                <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                </div>
                                <span class="font-bold block text-sm">No payment records found</span>
                                <span class="text-xs">Try adjusting your filters or search keywords</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($payments->hasPages())
        <div class="pt-4 border-t border-gray-100">
            {{ $payments->links() }}
        </div>
        @endif
    </div>

    <!-- ========================================================
         SLIDE-OVER DRAWER: DETAILED PAYMENT BREAKDOWN
         ======================================================== -->
    <div x-cloak x-show="drawerOpen" class="fixed inset-0 z-50 overflow-hidden">
        <div @click="drawerOpen = false" class="absolute inset-0 bg-black/50 backdrop-blur-xs transition-opacity"></div>
        <div class="fixed inset-y-0 right-0 pl-10 max-w-full flex">
            <div class="w-screen max-w-md bg-white shadow-2xl p-6 sm:p-7 overflow-y-auto space-y-6 text-xs text-[#0B1F3A]">

                <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                    <div>
                        <span class="text-[10px] font-black uppercase text-[#FF5E00] tracking-wider block">Payment Details</span>
                        <h3 class="text-lg font-black text-[#0B1F3A]" x-text="activeData.booking ? activeData.booking.booking_number : 'Booking'"></h3>
                    </div>
                    <button @click="drawerOpen = false" class="p-1.5 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Price Breakdown Box -->
                <div class="bg-[#F8FAFC] rounded-2xl p-5 border border-gray-200/80 space-y-3">
                    <span class="text-[11px] font-black uppercase tracking-wider text-gray-400 block mb-1">Financial Breakdown</span>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-semibold">Base Vehicle Rent:</span>
                        <span class="font-bold text-[#0B1F3A]" x-text="'₹' + Number((activeData.payment ? activeData.payment.amount : 0) - (activeData.payment ? activeData.payment.deposit_amount : 0) - (activeData.payment ? activeData.payment.gst_amount : 0)).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-semibold">Refundable Security Deposit:</span>
                        <span class="font-bold text-[#0B1F3A]" x-text="'₹' + Number(activeData.payment ? activeData.payment.deposit_amount : 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500 font-semibold">GST (5% on Rent &amp; Driver):</span>
                        <span class="font-bold text-[#0B1F3A]" x-text="'₹' + Number(activeData.payment ? activeData.payment.gst_amount : 0).toLocaleString('en-IN')"></span>
                    </div>
                    <div class="pt-2 border-t border-gray-200 flex justify-between text-sm">
                        <span class="font-black text-[#0B1F3A]">Total Amount:</span>
                        <span class="font-black text-[#FF5E00]" x-text="'₹' + Number(activeData.payment ? activeData.payment.amount : 0).toLocaleString('en-IN')"></span>
                    </div>
                </div>

                <!-- Transaction Info -->
                <div class="space-y-2.5">
                    <span class="text-[11px] font-black uppercase tracking-wider text-gray-400 block">Gateway &amp; Audit</span>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500 font-medium">Payment Status:</span>
                        <span class="font-black uppercase" x-text="activeData.payment ? activeData.payment.status : '-'"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500 font-medium">Payment Method:</span>
                        <span class="font-bold" x-text="activeData.payment ? activeData.payment.method : '-'"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500 font-medium">Transaction ID:</span>
                        <span class="font-mono text-gray-600" x-text="activeData.payment ? (activeData.payment.transaction_id || activeData.payment.gateway_payment_id || '-') : '-'"></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-gray-100">
                        <span class="text-gray-500 font-medium">Payment Gateway:</span>
                        <span class="font-bold uppercase" x-text="activeData.payment ? activeData.payment.gateway : 'Razorpay'"></span>
                    </div>
                </div>

                <!-- Resend Confirmation Buttons -->
                <div class="space-y-2 pt-2">
                    <span class="text-[11px] font-black uppercase tracking-wider text-gray-400 block">Customer Notifications</span>
                    <div class="grid grid-cols-2 gap-2">
                        <button type="button"
                                @click="resendNotification('email')"
                                class="w-full py-2.5 px-3 bg-[#F8FAFC] hover:bg-gray-100 border border-gray-200 rounded-xl font-bold text-center transition cursor-pointer">
                            📧 Resend Email
                        </button>
                        <button type="button"
                                @click="resendNotification('whatsapp')"
                                class="w-full py-2.5 px-3 bg-[#F8FAFC] hover:bg-gray-100 border border-gray-200 rounded-xl font-bold text-center transition cursor-pointer">
                            💬 Resend WhatsApp
                        </button>
                    </div>
                </div>

                <!-- Invoice Download Link -->
                <div class="pt-2">
                    <a :href="'/admin/payments/' + (activeData.payment ? activeData.payment.id : '') + '/invoice'"
                       target="_blank"
                       class="w-full block py-3 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-black rounded-xl text-center shadow-xs transition">
                        📄 View &amp; Print Tax Invoice
                    </a>
                </div>

            </div>
        </div>
    </div>

    <!-- ========================================================
         MODAL: REFUND DEPOSIT / TRIP
         ======================================================== -->
    <div x-cloak x-show="refundModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="refundModalOpen = false" class="absolute inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full shadow-2xl space-y-4 text-xs text-[#0B1F3A]">
            <h3 class="text-base font-black text-[#0B1F3A]">Process Refund</h3>
            <p class="text-gray-500">Refund security deposit or booking balance for <strong x-text="refundBookingNumber"></strong>.</p>

            <form :action="'/admin/payments/' + refundPaymentId + '/refund'" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Refund Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" x-model="refundAmount" required
                           class="w-full px-3 py-2 border border-gray-200 rounded-xl font-bold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]">
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Reason / Description</label>
                    <textarea name="reason" rows="2" required placeholder="Security deposit refunded after vehicle physical check"
                              class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]">Security deposit refund after vehicle return</textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="refundModalOpen = false" class="px-4 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-xl cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-[#06B6D4] hover:bg-cyan-600 text-white font-black rounded-xl transition cursor-pointer">
                        Confirm Refund
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================
         MODAL: MANUAL MARK AS PAID
         ======================================================== -->
    <div x-cloak x-show="markPaidModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4">
        <div @click="markPaidModalOpen = false" class="absolute inset-0 bg-black/50 backdrop-blur-xs"></div>
        <div class="relative bg-white rounded-3xl p-6 sm:p-7 max-w-sm w-full shadow-2xl space-y-4 text-xs text-[#0B1F3A]">
            <h3 class="text-base font-black text-[#0B1F3A]">Mark Payment as PAID</h3>
            <p class="text-gray-500">Record cash or manual payment for <strong x-text="markPaidBookingNumber"></strong>.</p>

            <form :action="'/admin/payments/' + markPaidId + '/mark-paid'" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 mb-1">Payment Method</label>
                    <select name="method" class="w-full px-3 py-2 border border-gray-200 rounded-xl font-bold text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]">
                        <option value="Cash">Cash at Counter</option>
                        <option value="UPI">Counter UPI QR</option>
                        <option value="Card">POS Card Swipe</option>
                        <option value="Net Banking">Direct Bank Transfer</option>
                    </select>
                </div>

                <div>
                    <label class="block font-bold text-gray-700 mb-1">Audit Reason / Note *</label>
                    <input type="text" name="reason" required placeholder="Collected ₹ cash at depot on vehicle handover"
                           class="w-full px-3 py-2 border border-gray-200 rounded-xl text-xs text-[#0B1F3A] focus:outline-none focus:border-[#FFC21A]" value="Collected offline payment at pickup depot">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="markPaidModalOpen = false" class="px-4 py-2 text-gray-500 font-bold hover:bg-gray-100 rounded-xl cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 bg-[#10B981] hover:bg-emerald-600 text-white font-black rounded-xl transition cursor-pointer">
                        Confirm &amp; Activate
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>

<script>
function paymentsManager() {
    return {
        drawerOpen: false,
        activeData: {},
        refundModalOpen: false,
        refundPaymentId: null,
        refundBookingNumber: '',
        refundAmount: 1000,
        markPaidModalOpen: false,
        markPaidId: null,
        markPaidBookingNumber: '',

        openDrawer(paymentId) {
            fetch('/admin/payments/' + paymentId)
                .then(res => res.json())
                .then(data => {
                    this.activeData = data;
                    this.drawerOpen = true;
                });
        },

        openRefundModal(paymentId, bookingNumber, defaultDeposit) {
            this.refundPaymentId = paymentId;
            this.refundBookingNumber = bookingNumber;
            this.refundAmount = defaultDeposit || 1000;
            this.refundModalOpen = true;
        },

        openMarkPaidModal(paymentId, bookingNumber) {
            this.markPaidId = paymentId;
            this.markPaidBookingNumber = bookingNumber;
            this.markPaidModalOpen = true;
        },

        resendNotification(channel) {
            if (!this.activeData.booking) return;
            fetch('/admin/bookings/' + this.activeData.booking.id + '/resend-notification?channel=' + channel, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                alert(data.message || 'Confirmation notification sent!');
            });
        }
    }
}
</script>
@endsection
