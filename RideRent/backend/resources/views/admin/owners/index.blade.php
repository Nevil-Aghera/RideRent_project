@extends('admin.layouts.app')

@section('title', 'Owner Management')
@section('header_title', 'Owner Fleet Management')

@section('content')
<div class="space-y-6">

    <!-- Top Header & Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Owner Management</h1>
            <p class="text-xs text-gray-500 mt-1">Manage all registered Fleet Owners (Owner 1, Owner 2, Owner 3), accounts, fleet sizes, and revenues</p>
        </div>

        <a href="{{ route('admin.owners.create') }}" 
           class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#FFC21A] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-sm rounded-xl shadow-xs transition self-start sm:self-auto cursor-pointer">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Add New Owner</span>
        </a>
    </div>

    <!-- Summary Metrics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Owners</p>
                <p class="text-2xl font-black text-[#0B1B3A] mt-1">{{ $stats['total_owners'] ?? 0 }}</p>
                <p class="text-[11px] text-gray-500 mt-0.5 font-medium">Registered fleet partners</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Active Owners</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['active_owners'] ?? 0 }}</p>
                <p class="text-[11px] text-gray-500 mt-0.5 font-medium">Currently operational</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Owner Fleet Units</p>
                <p class="text-2xl font-black text-amber-600 mt-1">{{ $stats['total_vehicles'] ?? 0 }}</p>
                <p class="text-[11px] text-gray-500 mt-0.5 font-medium">Vehicles under owner fleet</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                </svg>
            </div>
        </div>

        <!-- Card 4 -->
        <div class="bg-white rounded-2xl p-5 border border-gray-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Total Fleet Revenue</p>
                <p class="text-2xl font-black text-[#0B1B3A] mt-1">₹{{ number_format($stats['total_revenue'] ?? 0) }}</p>
                <p class="text-[11px] text-gray-500 mt-0.5 font-medium">Gross confirmed earnings</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Filters & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-xs">
        <form method="GET" action="{{ route('admin.owners.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Search -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Search Owner</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Name, email, phone, city..." 
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <!-- City Filter -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">City Hub</label>
                <select name="city" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="">All Cities</option>
                    @foreach($cities as $c)
                        <option value="{{ $c }}" {{ request('city') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-[11px] font-bold uppercase text-gray-400 mb-1">Status</label>
                <select name="status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="">All Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#0B1B3A] hover:bg-[#1B2F55] text-white font-bold text-xs rounded-xl transition shadow-xs cursor-pointer">
                    Filter
                </button>
                <a href="{{ route('admin.owners.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition" title="Reset Filters">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Owners Table -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600 whitespace-nowrap">
                <thead class="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5 text-center w-12">#</th>
                        <th class="px-5 py-3.5">Owner Name</th>
                        <th class="px-5 py-3.5">Contact Details</th>
                        <th class="px-5 py-3.5">City & Address</th>
                        <th class="px-5 py-3.5 text-center">Total Vehicles</th>
                        <th class="px-5 py-3.5 text-center">Available</th>
                        <th class="px-5 py-3.5 text-center">Booked</th>
                        <th class="px-5 py-3.5 text-center">Hidden</th>
                        <th class="px-5 py-3.5 text-right">Revenue</th>
                        <th class="px-5 py-3.5 text-center">Status</th>
                        <th class="px-5 py-3.5 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($owners as $owner)
                        @php
                            $totalVehicles = $owner->vehicles_count ?? $owner->vehicles->count();
                            $availableVehicles = $owner->available_vehicles_count;
                            $bookedVehicles = $owner->booked_vehicles_count;
                            $hiddenVehicles = $owner->hidden_vehicles_count;
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <!-- ID -->
                            <td class="px-5 py-4 text-center font-bold text-gray-400">
                                #{{ $owner->id }}
                            </td>

                            <!-- Name with Avatar -->
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#0B1B3A] text-[#FFC21A] font-extrabold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($owner->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <a href="{{ route('admin.owners.show', $owner) }}" class="font-bold text-[#0B1B3A] hover:text-amber-500 transition">
                                            {{ $owner->name }}
                                        </a>
                                        <p class="text-[11px] text-gray-400">Reg: {{ $owner->created_at ? $owner->created_at->format('d M Y') : 'N/A' }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact -->
                            <td class="px-5 py-4">
                                <div class="space-y-0.5">
                                    <p class="font-semibold text-gray-800">{{ $owner->email }}</p>
                                    <p class="text-[11px] text-gray-500 font-mono">{{ $owner->phone }}</p>
                                </div>
                            </td>

                            <!-- City & Address -->
                            <td class="px-5 py-4">
                                <div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-gray-100 text-[#0B1B3A]">
                                        {{ $owner->city ?? 'Gujarat' }}
                                    </span>
                                    @if($owner->address)
                                        <p class="text-[11px] text-gray-400 truncate max-w-[180px] mt-0.5">{{ $owner->address }}</p>
                                    @endif
                                </div>
                            </td>

                            <!-- Total Vehicles -->
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 bg-gray-100 text-[#0B1B3A] rounded-lg font-black text-xs">
                                    {{ $totalVehicles }}
                                </span>
                            </td>

                            <!-- Available -->
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 border border-emerald-200/60 rounded-lg font-black text-xs">
                                    {{ $availableVehicles }}
                                </span>
                            </td>

                            <!-- Booked -->
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 bg-blue-50 text-blue-700 border border-blue-200/60 rounded-lg font-black text-xs">
                                    {{ $bookedVehicles }}
                                </span>
                            </td>

                            <!-- Hidden -->
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 bg-rose-50 text-rose-700 border border-rose-200/60 rounded-lg font-black text-xs">
                                    {{ $hiddenVehicles }}
                                </span>
                            </td>

                            <!-- Revenue -->
                            <td class="px-5 py-4 text-right">
                                <span class="font-black text-[#0B1B3A] text-xs">
                                    ₹{{ number_format($owner->total_revenue) }}
                                </span>
                            </td>

                            <!-- Status -->
                            <td class="px-5 py-4 text-center">
                                @if($owner->status === 'active')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </span>
                                @elseif($owner->status === 'blocked')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-800">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Blocked
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Inactive
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- View Owner Fleet -->
                                    <a href="{{ route('admin.owners.show', $owner) }}" 
                                       title="View Owner Fleet & Details"
                                       class="p-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- Edit -->
                                    <a href="{{ route('admin.owners.edit', $owner) }}" 
                                       title="Edit Owner"
                                       class="p-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 rounded-lg transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    <!-- Toggle Block/Unblock -->
                                    <form action="{{ route('admin.owners.toggle-status', $owner) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                title="{{ $owner->status === 'blocked' ? 'Unblock Owner' : 'Block Owner' }}"
                                                onclick="return confirm('Change status for {{ $owner->name }}?')"
                                                class="p-1.5 {{ $owner->status === 'blocked' ? 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700' : 'bg-rose-50 hover:bg-rose-100 text-rose-700' }} rounded-lg transition cursor-pointer">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                                            </svg>
                                        </button>
                                    </form>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.owners.destroy', $owner) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete Owner {{ $owner->name }}? Their vehicles will remain in system.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                title="Delete Owner"
                                                class="p-1.5 bg-gray-50 hover:bg-gray-100 text-gray-500 hover:text-red-600 rounded-lg transition cursor-pointer">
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
                            <td colspan="11" class="text-center py-12 text-gray-400">
                                <p class="text-sm font-semibold">No Owners found matching your search</p>
                                <a href="{{ route('admin.owners.create') }}" class="inline-block mt-3 text-xs font-bold text-amber-500 hover:underline">
                                    + Add New Owner Account
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($owners->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $owners->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
