@extends('user_admin.layouts.app')

@section('title', 'Payments')

@section('content')
<div class="space-y-6" x-data="{ refundModalPayment: null, refundAmount: 0, refundReason: '' }">

    <!-- Header & Export Action -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0B1437] tracking-tight">Payments &amp; Collections</h1>
            <p class="text-xs text-gray-500 mt-1">Track customer rental transactions, gateways, receipts, and refund processing.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('user-admin.payments.export', request()->all()) }}"
               class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-xs font-bold text-gray-700 hover:bg-gray-50 transition shadow-2xs flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span>Export CSV</span>
            </a>
        </div>
    </div>

    <!-- 4 Summary Stat Cards -->
    <div class="grid grid-cols-2 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Received -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Total Received</span>
            <span class="text-2xl font-black text-emerald-700 mt-1 block">₹{{ number_format($totalReceived) }}</span>
            <span class="text-[11px] text-gray-400 mt-0.5 block">Cleared rental collections</span>
        </div>

        <!-- Pending Amount -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Pending Amount</span>
            <span class="text-2xl font-black text-amber-600 mt-1 block">₹{{ number_format($pendingAmount) }}</span>
            <span class="text-[11px] text-gray-400 mt-0.5 block">Awaiting customer clearance</span>
        </div>

        <!-- Refunded Amount -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Refunded Amount</span>
            <span class="text-2xl font-black text-purple-700 mt-1 block">₹{{ number_format($refundedAmount) }}</span>
            <span class="text-[11px] text-gray-400 mt-0.5 block">Processed returns &amp; deposits</span>
        </div>

        <!-- Today's Collection -->
        <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-2xs">
            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-wider block">Today's Collection</span>
            <span class="text-2xl font-black text-[#0B1437] mt-1 block">₹{{ number_format($todayCollection) }}</span>
            <span class="text-[11px] text-emerald-600 font-semibold mt-0.5 block">Real-time daily incoming</span>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-2xs">
        <form action="{{ route('user-admin.payments.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            
            <!-- Search -->
            <div class="lg:col-span-2">
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Transaction ID, Booking ID, Customer..."
                       class="w-full text-xs font-medium rounded-lg border border-gray-200 px-3 py-2 bg-gray-50/50 focus:bg-white focus:border-[#FBBF24] focus:outline-hidden transition">
            </div>

            <!-- Method -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Payment Method</label>
                <select name="method" class="w-full text-xs font-semibold rounded-lg border border-gray-200 px-3 py-2 bg-gray-50/50 focus:bg-white focus:outline-hidden">
                    <option value="all">All Methods</option>
                    <option value="UPI" {{ request('method') === 'UPI' ? 'selected' : '' }}>UPI</option>
                    <option value="Card" {{ request('method') === 'Card' ? 'selected' : '' }}>Card</option>
                    <option value="Cash" {{ request('method') === 'Cash' ? 'selected' : '' }}>Cash</option>
                    <option value="Net Banking" {{ request('method') === 'Net Banking' ? 'selected' : '' }}>Net Banking</option>
                </select>
            </div>

            <!-- Status -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Status</label>
                <select name="status" class="w-full text-xs font-semibold rounded-lg border border-gray-200 px-3 py-2 bg-gray-50/50 focus:bg-white focus:outline-hidden">
                    <option value="all">All Statuses</option>
                    <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                    <option value="refunded" {{ request('status') === 'refunded' ? 'selected' : '' }}>Refunded</option>
                </select>
            </div>

            <!-- Date From -->
            <div>
                <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                       class="w-full text-xs font-semibold rounded-lg border border-gray-200 px-3 py-2 bg-gray-50/50 focus:bg-white focus:outline-hidden">
            </div>

            <!-- Date To / Filter Button -->
            <div class="flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">To Date</label>
                    <input type="date" name="date_to" value="{{ request('date_to') }}"
                           class="w-full text-xs font-semibold rounded-lg border border-gray-200 px-3 py-2 bg-gray-50/50 focus:bg-white focus:outline-hidden">
                </div>
                <button type="submit" 
                        class="px-4 py-2 bg-[#0B1437] text-[#FBBF24] hover:bg-[#142646] font-bold text-xs rounded-lg transition cursor-pointer">
                    Filter
                </button>
            </div>

        </form>
    </div>

    <!-- Payments Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-2xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="bg-gray-50 text-gray-400 font-extrabold uppercase tracking-wider text-[10px] border-b border-gray-200">
                        <th class="py-3 px-4">Transaction ID</th>
                        <th class="py-3 px-4">Booking ID</th>
                        <th class="py-3 px-4">Customer</th>
                        <th class="py-3 px-4">Amount</th>
                        <th class="py-3 px-4">Payment Method</th>
                        <th class="py-3 px-4">Date</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-gray-700 font-medium">
                    @forelse($payments as $p)
                        @php
                            $stLower = strtolower($p->status);
                            $pBadge = 'bg-gray-100 text-gray-600';
                            if ($stLower === 'paid' || $stLower === 'success') {
                                $pBadge = 'bg-emerald-100 text-emerald-800';
                            } elseif ($stLower === 'pending') {
                                $pBadge = 'bg-amber-100 text-amber-800';
                            } elseif ($stLower === 'failed') {
                                $pBadge = 'bg-rose-100 text-rose-800';
                            } elseif (str_contains($stLower, 'refund')) {
                                $pBadge = 'bg-purple-100 text-purple-800';
                            }

                            $dtFormatted = $p->paid_at ? \Carbon\Carbon::parse($p->paid_at)->format('d/m/Y') : ($p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') : date('d/m/Y'));
                            $txnId = $p->transaction_id ?: ('TXN-' . str_pad($p->id, 5, '0', STR_PAD_LEFT));
                            $bId = $p->booking?->booking_number ?: ('#RR-' . (1000 + ($p->booking_id ?: $p->id)));
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#0B1437]">
                                {{ $txnId }}
                            </td>
                            <td class="py-3.5 px-4 font-black text-gray-900">
                                @if($p->booking)
                                    <a href="{{ route('user-admin.bookings.show', $p->booking) }}" class="hover:text-amber-600 transition">
                                        {{ $bId }}
                                    </a>
                                @else
                                    {{ $bId }}
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="font-bold text-gray-900 block">{{ $p->customer_name ?: ($p->booking?->customer_name ?: 'Customer') }}</span>
                                <span class="text-[11px] text-gray-400 font-mono">{{ $p->customer_phone ?: ($p->booking?->customer_phone ?: '') }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-black text-gray-900 whitespace-nowrap">
                                ₹{{ number_format($p->amount) }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded font-semibold text-[11px] bg-gray-100 text-gray-700">
                                    {{ $p->method ?: 'UPI' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-gray-500 text-[11px] whitespace-nowrap">
                                {{ $dtFormatted }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $pBadge }}">
                                    {{ $p->status ?: 'Paid' }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    <!-- View Receipt -->
                                    <a href="{{ route('user-admin.payments.receipt', $p) }}" target="_blank"
                                       class="px-2 py-1 rounded bg-[#0B1437] text-[#FBBF24] hover:bg-[#142646] text-[11px] font-bold transition">
                                        Receipt
                                    </a>

                                    <!-- Mark as Paid Action -->
                                    @if($stLower === 'pending')
                                        <form action="{{ route('user-admin.payments.mark-paid', $p) }}" method="POST" class="inline" onsubmit="return confirm('Mark this transaction as Paid?');">
                                            @csrf
                                            <button type="submit" class="px-2 py-1 rounded bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold transition cursor-pointer">
                                                Mark Paid
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Issue Refund Action -->
                                    @if($stLower === 'paid')
                                        <button type="button" 
                                                @click="refundModalPayment = { id: {{ $p->id }}, amount: {{ $p->amount }}, txn: '{{ $txnId }}' }; refundAmount = {{ $p->amount }};"
                                                class="px-2 py-1 rounded bg-purple-50 hover:bg-purple-100 text-purple-700 border border-purple-200 text-[11px] font-bold transition cursor-pointer">
                                            Refund
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-gray-400">
                                <p class="text-sm font-bold">No payment transactions match the filter criteria.</p>
                                <a href="{{ route('user-admin.payments.index') }}" class="text-xs text-amber-600 hover:underline mt-1 inline-block">Reset Filters</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="p-4 border-t border-gray-100 flex items-center justify-between">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

    <!-- Refund Processing Modal -->
    <div x-cloak x-show="refundModalPayment !== null" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl space-y-4" @click.away="refundModalPayment = null">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-extrabold text-[#0B1437]">Issue Payment Refund</h3>
                <button type="button" @click="refundModalPayment = null" class="text-gray-400 hover:text-gray-600">✕</button>
            </div>
            <p class="text-xs text-gray-600">
                Issue a refund for transaction <strong x-text="refundModalPayment?.txn" class="text-gray-900"></strong>.
            </p>
            <form :action="'/user-admin/payments/' + refundModalPayment?.id + '/refund'" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Refund Amount (₹)</label>
                    <input type="number" step="0.01" name="amount" x-model="refundAmount" required
                           class="w-full text-xs rounded-lg border border-gray-200 p-2.5 focus:border-[#FBBF24] focus:outline-hidden font-bold text-gray-900">
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-gray-500 uppercase tracking-wider mb-1">Reason for Refund</label>
                    <textarea name="refund_reason" x-model="refundReason" rows="2" required placeholder="e.g. Deposit return / Customer trip cancellation"
                              class="w-full text-xs rounded-lg border border-gray-200 p-2.5 focus:border-[#FBBF24] focus:outline-hidden"></textarea>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="refundModalPayment = null" class="px-4 py-2 text-xs font-bold text-gray-600 hover:bg-gray-100 rounded-lg">Cancel</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold bg-purple-700 hover:bg-purple-800 text-white rounded-lg cursor-pointer">Process Refund</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
