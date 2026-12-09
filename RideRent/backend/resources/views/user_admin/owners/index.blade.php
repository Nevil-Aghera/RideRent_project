@extends('user_admin.layouts.app')

@section('title', 'Fleet Owners')
@section('header_title', 'Owner Directory')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
                Fleet Owners
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
                View partner vehicle owners, their locations, and fleet allocations.
            </p>
        </div>
    </div>

    <!-- 3 Summary Stat Cards in White Theme -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Owners</p>
                <p class="text-3xl font-black text-[#0B1B3A] mt-1">{{ $stats['total_owners'] }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Registered fleet partners</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Active Partners</p>
                <p class="text-3xl font-black text-emerald-600 mt-1">{{ $stats['active_owners'] }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Active contract status</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-xs border border-gray-100 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Fleet Vehicles</p>
                <p class="text-3xl font-black text-blue-600 mt-1">{{ $stats['total_vehicles'] }}</p>
                <p class="text-[11px] text-gray-400 mt-0.5">Cars and bikes across Gujarat</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Owners Table in White Theme -->
    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Owner ID</th>
                        <th class="py-3.5 px-4">Owner Name</th>
                        <th class="py-3.5 px-4">Email Address</th>
                        <th class="py-3.5 px-4">Phone</th>
                        <th class="py-3.5 px-4">City Hub</th>
                        <th class="py-3.5 px-4 text-center">Vehicles</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($owners as $o)
                        @php
                            $rowNum = $owners->firstItem() ? ($owners->firstItem() + $loop->index) : $loop->iteration;
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 px-4 font-mono font-bold text-gray-500">
                                #OWN-{{ str_pad($rowNum, 3, '0', STR_PAD_LEFT) }}
                            </td>
                            <td class="py-3.5 px-4 font-bold text-[#0B1B3A]">
                                {{ $o->name }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">
                                {{ $o->email }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600 font-mono text-[11px]">
                                {{ $o->phone }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">
                                {{ $o->city }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                    {{ $o->vehicles_count }} Units
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                    Active
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('user-admin.owners.show', $o->id) }}" 
                                   class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-[#0B1B3A] text-xs font-bold transition">
                                    View Fleet
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-12 text-gray-400">
                                No fleet owners found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
