@extends('admin.layouts.app')

@section('title', 'Commission Ledger - RideRent Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Commission Ledger</h1>
            <p class="text-sm text-slate-500 mt-1">Track payouts and commission earned by Agents and Sub-Agents</p>
        </div>
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 bg-emerald-50 text-emerald-700 px-3 py-1.5 rounded-full text-xs font-semibold border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Auto-calculated on Confirm
            </span>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Commission</p>
                <h3 class="text-3xl font-extrabold text-slate-800 mt-2">₹{{ number_format($totalEarned, 2) }}</h3>
                <p class="text-xs text-slate-500 mt-1">All time ledger value</p>
            </div>
            <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center font-bold text-xl">
                ₹
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-600 uppercase tracking-wider">Paid Payouts</p>
                <h3 class="text-3xl font-extrabold text-emerald-600 mt-2">₹{{ number_format($totalPaid, 2) }}</h3>
                <p class="text-xs text-slate-500 mt-1">Disbursed to partners</p>
            </div>
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-6 border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-amber-600 uppercase tracking-wider">Unpaid / Payable</p>
                <h3 class="text-3xl font-extrabold text-amber-600 mt-2">₹{{ number_format($totalUnpaid, 2) }}</h3>
                <p class="text-xs text-slate-500 mt-1">Pending admin payout</p>
            </div>
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.commissions.index', ['status' => 'all']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ !request('status') || request('status') === 'all' ? 'bg-[#0B1B3A] text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                All Records
            </a>
            <a href="{{ route('admin.commissions.index', ['status' => 'unpaid']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ request('status') === 'unpaid' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Pending (Unpaid)
            </a>
            <a href="{{ route('admin.commissions.index', ['status' => 'paid']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition {{ request('status') === 'paid' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Completed (Paid)
            </a>
        </div>
    </div>

    <!-- Commission Table Card -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-800">Commissions Breakdown</h2>
            <span class="text-xs text-slate-400 font-medium">Excludes ₹1,000 refundable security deposit</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Agent / Sub-Agent</th>
                        <th class="px-6 py-4">Booking Ref</th>
                        <th class="px-6 py-4">Vehicle</th>
                        <th class="px-6 py-4">Commission %</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Disbursed Date</th>
                        @if(Auth::user()->isSuperAdmin())
                        <th class="px-6 py-4 text-right">Action</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($commissions as $comm)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 font-mono font-semibold text-slate-800">
                            #COM-{{ str_pad($comm->id, 4, '0', STR_PAD_LEFT) }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">{{ $comm->user->name ?? 'Unknown Agent' }}</div>
                            <div class="text-xs text-slate-400 capitalize">{{ str_replace('_', ' ', $comm->user->role ?? 'Agent') }} &bull; {{ $comm->user->city ?? 'Hub' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded">
                                {{ $comm->booking->booking_number ?? ('#BK-' . $comm->booking_id) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-700">
                            {{ $comm->booking->vehicle->name ?? 'Vehicle' }}
                        </td>
                        <td class="px-6 py-4 font-medium text-slate-700">
                            {{ $comm->percent }}%
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-extrabold text-slate-900 text-base">₹{{ number_format($comm->amount, 2) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if($comm->status === 'paid')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                    PAID
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                    UNPAID
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-500">
                            {{ $comm->paid_at ? \Carbon\Carbon::parse($comm->paid_at)->format('d M Y, h:i A') : '—' }}
                        </td>
                        @if(Auth::user()->isSuperAdmin())
                        <td class="px-6 py-4 text-right">
                            @if($comm->status === 'unpaid')
                                <button type="button" 
                                    onclick="openPayModal('{{ $comm->id }}', '{{ $comm->user->name ?? 'Agent' }}', '{{ $comm->amount }}')"
                                    class="px-3 py-1.5 bg-[#FFC21A] text-slate-900 font-bold rounded-lg hover:bg-yellow-400 text-xs shadow-sm transition">
                                    Mark as Paid
                                </button>
                            @else
                                <span class="text-xs text-slate-400 italic">Settled</span>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <p class="text-base font-semibold text-slate-700">No Commission Records Found</p>
                                <p class="text-xs text-slate-400 mt-1">Commissions are automatically created when bookings are accepted & confirmed.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $commissions->links() }}
        </div>
    </div>
</div>

<!-- Modal: Mark as Paid -->
<div id="payModal" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl animate-fade-in">
        <h3 class="text-lg font-bold text-slate-800">Disburse Commission Payout</h3>
        <p class="text-xs text-slate-500 mt-1">Confirm settlement and record transaction notes</p>

        <form id="payForm" method="POST" action="" class="mt-5 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Beneficiary</label>
                <input type="text" id="payAgentName" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold text-slate-800 cursor-not-allowed" readonly>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Payout Amount</label>
                <input type="text" id="payAmount" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-lg font-extrabold text-emerald-600 cursor-not-allowed" readonly>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Payment Notes / Ref Number</label>
                <input type="text" name="notes" placeholder="e.g. Bank Transfer Ref #123456" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <div class="flex items-center justify-end gap-3 pt-3">
                <button type="button" onclick="closePayModal()" class="px-4 py-2 text-xs font-bold text-slate-500 hover:text-slate-700">Cancel</button>
                <button type="submit" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs shadow-md transition">Confirm Payout</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPayModal(id, agentName, amount) {
    document.getElementById('payForm').action = '/admin/commissions/' + id + '/mark-paid';
    document.getElementById('payAgentName').value = agentName;
    document.getElementById('payAmount').value = '₹' + Number(amount).toLocaleString('en-IN', {minimumFractionDigits: 2});
    document.getElementById('payModal').classList.remove('hidden');
}
function closePayModal() {
    document.getElementById('payModal').classList.add('hidden');
}
</script>
@endsection
