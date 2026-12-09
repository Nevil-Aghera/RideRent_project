@extends('agent.layouts.app')

@section('title', 'City Customers — ' . $agentCity)
@section('page_title', 'City Customers (' . $agentCity . ')')

@section('content')
<div class="space-y-6">

    <!-- Header & Search -->
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-black text-[#082222]">Customer Directory — {{ $agentCity }}</h2>
            <p class="text-xs text-gray-500">Only verified customers registered or booking in your assigned city</p>
        </div>

        <form action="{{ route('agent.customers') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Search name, phone, email..." 
                   class="px-4 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-emerald-500 w-full sm:w-64">
            <button type="submit" class="px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Search
            </button>
        </form>
    </div>

    <!-- Customers Grid / Table -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden">
        @if($customers->isEmpty())
            <div class="p-16 text-center text-gray-400">
                <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <p class="font-bold text-gray-600">No customers found for {{ $agentCity }}.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-gray-50 text-gray-600 font-extrabold uppercase tracking-wider text-[10px] border-b border-gray-100">
                        <tr>
                            <th class="py-4 px-5">Customer Name</th>
                            <th class="py-4 px-5">Contact Details</th>
                            <th class="py-4 px-5">Assigned City</th>
                            <th class="py-4 px-5">Joined Date</th>
                            <th class="py-4 px-5">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @foreach($customers as $customer)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-800 font-black flex items-center justify-center text-xs">
                                            {{ substr($customer->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-gray-900 text-sm">{{ $customer->name }}</p>
                                            <p class="text-gray-400 text-[11px]">ID: #USR{{ str_pad($customer->id, 3, '0', STR_PAD_LEFT) }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4 px-5">
                                    <p class="font-bold text-gray-900">{{ $customer->phone ?: '—' }}</p>
                                    <p class="text-gray-500 text-[11px]">{{ $customer->email }}</p>
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[11px]">
                                        <span>📍</span>
                                        <span>{{ $customer->city ?: $agentCity }}</span>
                                    </span>
                                </td>
                                <td class="py-4 px-5 text-gray-500 text-[11px]">
                                    {{ $customer->created_at ? $customer->created_at->format('d M Y') : '—' }}
                                </td>
                                <td class="py-4 px-5">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $customer->is_blocked ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                                        {{ $customer->is_blocked ? 'Blocked' : 'Active' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-gray-100">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
