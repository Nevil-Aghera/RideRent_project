@extends('user_admin.layouts.app')

@section('title', 'Customers Management')
@section('header_title', 'Customer Directory')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
                Customer Management
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
                Monitor registered customer accounts, view booking history, and manage access.
            </p>
        </div>
    </div>

    <!-- 3 Summary Stat Cards in White Theme -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Customers</p>
                <p class="text-3xl font-black text-[#0B1B3A] mt-1">{{ $stats['total'] }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">All registered users</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Active Accounts</p>
                <p class="text-3xl font-black text-emerald-600 mt-1">{{ $stats['active'] }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Permitted to rent rides</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Blocked Accounts</p>
                <p class="text-3xl font-black text-rose-600 mt-1">{{ $stats['blocked'] }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Suspended by administration</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filters & Search in White Card -->
    <div class="bg-white rounded-2xl p-4 shadow-xs border border-gray-100">
        <form method="GET" action="{{ route('user-admin.customers.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-6">
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Search Customers</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Search by customer name, email, phone or city..."
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0B1B3A] placeholder-gray-400 focus:outline-none focus:bg-white focus:border-[#FFC21A]">
            </div>
            <div class="sm:col-span-3">
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Account Status</label>
                <select name="status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="blocked" {{ request('status') === 'blocked' ? 'selected' : '' }}>Blocked Only</option>
                </select>
            </div>
            <div class="sm:col-span-3 flex items-end gap-2 pt-5">
                <button type="submit" class="flex-1 py-2 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] text-xs font-extrabold rounded-xl transition shadow-xs cursor-pointer">
                    Filter
                </button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('user-admin.customers.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition" title="Reset">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Customers Table in White Theme -->
    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4 text-center w-10">#</th>
                        <th class="py-3.5 px-4">Customer Name</th>
                        <th class="py-3.5 px-4">Email Address</th>
                        <th class="py-3.5 px-4">Phone</th>
                        <th class="py-3.5 px-4">City</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-center">Registered</th>
                        <th class="py-3.5 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($customers as $c)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 px-4 text-center text-gray-500 font-semibold">
                                {{ $loop->iteration + ($customers->currentPage() - 1) * $customers->perPage() }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-[#0B1B3A]">
                                {{ $c->name }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">
                                {{ $c->email }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600 font-mono text-[11px]">
                                {{ $c->phone ?: '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">
                                {{ $c->city ?: 'Gujarat' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($c->is_blocked || $c->status === 'blocked')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                        Blocked
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                        Active
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-center text-gray-500 text-[11px] font-mono">
                                {{ $c->created_at ? $c->created_at->format('d M Y') : '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('user-admin.customers.show', $c->id) }}" 
                                       class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-[#0B1B3A] text-xs font-bold transition">
                                        View
                                    </a>
                                    @if(auth()->user()->hasModulePermission('customers', 'edit'))
                                        <form action="{{ route('user-admin.customers.toggle-block', $c->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-2.5 py-1 rounded-lg {{ $c->is_blocked ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200' : 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200' }} text-xs font-bold transition cursor-pointer">
                                                {{ $c->is_blocked ? 'Unblock' : 'Block' }}
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-gray-400">
                                No customer accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
