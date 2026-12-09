@extends('admin.layouts.app')

@section('title', 'Agents, Commission and Reports')

@section('content')
<div class="space-y-6" x-data="{ addModal: false }">

    <!-- Header matching user screenshot -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
                Agents, Commission and Reports
            </h1>
        </div>

        <div class="flex items-center gap-3 self-start sm:self-auto">
            <a href="{{ route('admin.sub-agents.export') }}"
               class="px-4 py-2 bg-white hover:bg-gray-50 text-gray-700 font-bold text-xs rounded-xl border border-gray-300 shadow-2xs transition">
                Export Excel / PDF
            </a>

            <button type="button"
                    @click="addModal = true"
                    class="px-4 py-2 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 cursor-pointer">
                <span>+ Add Agent</span>
            </button>
        </div>
    </div>

    <!-- Two Cards Side-by-Side -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Left Card (8 Cols): Agent and Sub-Agent performance -->
        <div class="lg:col-span-8 bg-white rounded-2xl p-6 shadow-xs border border-gray-100/90 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#0B1B3A] mb-4">
                    Agent and Sub-Agent performance
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="text-gray-400 font-bold border-b border-gray-100 whitespace-nowrap">
                                <th class="pb-3 pr-4 font-semibold">Name</th>
                                <th class="pb-3 px-4 font-semibold">Role</th>
                                <th class="pb-3 px-4 font-semibold">Bookings</th>
                                <th class="pb-3 px-4 font-semibold">Commission</th>
                                <th class="pb-3 pl-4 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($subAgents as $sa)
                                <tr class="hover:bg-gray-50/50 transition whitespace-nowrap">
                                    <td class="py-3.5 pr-4 font-bold text-[#0B1B3A]">
                                        {{ $sa['name'] }}
                                    </td>
                                    <td class="py-3.5 px-4 font-medium text-gray-500">
                                        {{ $sa['role_label'] }}
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-[#0B1B3A]">
                                        {{ $sa['bookings_count'] }}
                                    </td>
                                    <td class="py-3.5 px-4 font-bold text-[#0B1B3A]">
                                        ₹{{ number_format($sa['commission']) }}
                                    </td>
                                    <td class="py-3.5 pl-4">
                                        <span class="font-semibold {{ $sa['status'] === 'Active' ? 'text-emerald-600' : 'text-amber-600' }}">
                                            {{ $sa['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-gray-400">No agent performance records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Card (4 Cols): Revenue by city (this month) -->
        <div class="lg:col-span-4 bg-white rounded-2xl p-6 shadow-xs border border-gray-100/90 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-[#0B1B3A] mb-5">
                    Revenue by city (this month)
                </h3>

                <div class="space-y-4">
                    @foreach($cityRevenue as $c)
                        <div class="space-y-1.5">
                            <div class="flex justify-between text-xs font-semibold text-gray-700">
                                <span>{{ $c['city'] }}</span>
                                <span class="font-bold text-[#0B1B3A]">{{ $c['label'] }}</span>
                            </div>
                            <div class="h-3 w-full bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-[#FFC21A] rounded-full" style="width: {{ $c['percent'] }}%;"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Footnote text matching image -->
            <div class="mt-8 pt-4 border-t border-gray-100 text-[11px] text-gray-400 font-normal leading-relaxed">
                Filters: Date range, City, Vehicle, Agent, Status. Sub-agent sees only own data.
            </div>
        </div>

    </div>

    <!-- Add Sub-Agent Modal -->
    <div x-cloak x-show="addModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative border border-gray-100">
            <button @click="addModal = false" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <h3 class="text-lg font-black text-[#0B1F3A] mb-1">Onboard Sub-Agent Partner</h3>
            <p class="text-xs text-gray-500 mb-4">Assign city territory and commission rate.</p>

            <form action="{{ route('admin.sub-agents.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="font-bold text-gray-700 block mb-1">Sub-Agent Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Dev Trivedi" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-gray-700 block mb-1">Commission % *</label>
                        <input type="number" step="0.5" name="commission_percent" value="5" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                    </div>
                    <div>
                        <label class="font-bold text-gray-700 block mb-1">City Hub</label>
                        <input type="text" name="city" value="Rajkot" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="font-bold text-gray-700 block mb-1">Login Email *</label>
                    <input type="email" name="email" required placeholder="dev@riderent.com" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                <div>
                    <label class="font-bold text-gray-700 block mb-1">Password *</label>
                    <input type="password" name="password" required value="Admin@123" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                @if(auth()->user()->role === 'super_admin' || auth()->user()->role === 'admin')
                <div>
                    <label class="font-bold text-gray-700 block mb-1">Parent Agent</label>
                    <select name="parent_id" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl font-medium">
                        <option value="">Select Parent Agent</option>
                        @foreach($parentAgents as $pa)
                            <option value="{{ $pa->id }}">{{ $pa->name }} ({{ $pa->city ?? 'Rajkot' }}) — {{ $pa->commission_percent }}%</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="addModal = false" class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-[#FFC21A] text-[#0B1F3A] font-black rounded-xl hover:bg-[#E5AC0F]">
                        Onboard Sub-Agent
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
