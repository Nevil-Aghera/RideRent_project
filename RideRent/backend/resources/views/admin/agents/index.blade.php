@extends('admin.layouts.app')

@section('title', 'Agents Management')

@section('content')
<div class="space-y-6" x-data="{ addModal: false }">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1F3A] tracking-tight">
                Agents Management
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
                Manage regional franchise agents, configure commission rates, and track performance.
            </p>
        </div>

        <button @click="addModal = true"
                class="py-2.5 px-4 bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1F3A] font-extrabold text-xs rounded-xl shadow-xs transition flex items-center gap-1.5 self-start cursor-pointer">
            <span>+ Add New Agent</span>
        </button>
    </div>

    <!-- Agents Table -->
    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-xs font-bold text-gray-400 whitespace-nowrap">
                        <th class="py-4 px-6 font-semibold">Agent Name</th>
                        <th class="py-4 px-6 font-semibold">Email &amp; Phone</th>
                        <th class="py-4 px-6 font-semibold">City Hub</th>
                        <th class="py-4 px-6 font-semibold">Commission %</th>
                        <th class="py-4 px-6 font-semibold">Sub-Agents</th>
                        <th class="py-4 px-6 font-semibold">Status</th>
                        <th class="py-4 px-6 font-semibold text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($agents as $ag)
                        <tr class="hover:bg-gray-50/50 transition whitespace-nowrap">
                            <td class="py-4 px-6 font-bold text-[#0B1F3A] text-sm">
                                {{ $ag->name }}
                            </td>
                            <td class="py-4 px-6">
                                <div class="font-medium text-gray-700">{{ $ag->email }}</div>
                                <div class="text-gray-400 text-[11px]">{{ $ag->phone ?: 'N/A' }}</div>
                            </td>
                            <td class="py-4 px-6 font-medium text-gray-600">
                                {{ $ag->city ?: 'Rajkot' }}
                            </td>
                            <td class="py-4 px-6 font-extrabold text-amber-600">
                                {{ $ag->commission_percent }}%
                            </td>
                            <td class="py-4 px-6 font-bold text-[#0B1F3A]">
                                {{ $ag->sub_agents_count }}
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-bold {{ $ag->status === 'active' && !$ag->is_blocked ? 'text-emerald-600' : 'text-rose-600' }}">
                                    {{ $ag->status === 'active' && !$ag->is_blocked ? 'Active' : 'Disabled' }}
                                </span>
                            </td>
                            <td class="py-4 px-6 text-right">
                                <form action="{{ route('admin.agents.toggle-status', $ag->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="px-3 py-1 rounded-lg text-xs font-bold transition cursor-pointer {{ $ag->status === 'active' && !$ag->is_blocked ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }}">
                                        {{ $ag->status === 'active' && !$ag->is_blocked ? 'Disable' : 'Enable' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-gray-400">No agents registered yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($agents->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $agents->links() }}
            </div>
        @endif
    </div>

    <!-- Add Agent Modal -->
    <div x-cloak x-show="addModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative border border-gray-100">
            <button @click="addModal = false" class="absolute top-5 right-5 text-gray-400 hover:text-gray-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <h3 class="text-lg font-black text-[#0B1F3A] mb-1">Register New Agent</h3>
            <p class="text-xs text-gray-500 mb-4">Create primary regional franchise agent account.</p>

            <form action="{{ route('admin.agents.store') }}" method="POST" class="space-y-3.5 text-xs">
                @csrf
                <div>
                    <label class="font-bold text-gray-700 block mb-1">Representative Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Kisan Desai" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="font-bold text-gray-700 block mb-1">Commission % *</label>
                        <input type="number" step="0.5" name="commission_percent" value="10" required class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                    </div>
                    <div>
                        <label class="font-bold text-gray-700 block mb-1">City Hub</label>
                        <input type="text" name="city" value="Rajkot" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                    </div>
                </div>

                <div>
                    <label class="font-bold text-gray-700 block mb-1">Login Email *</label>
                    <input type="email" name="email" required placeholder="kisan@riderent.com" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                <div>
                    <label class="font-bold text-gray-700 block mb-1">Phone Number</label>
                    <input type="text" name="phone" placeholder="9825001122" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                <div>
                    <label class="font-bold text-gray-700 block mb-1">Password *</label>
                    <input type="password" name="password" required value="Admin@123" class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="addModal = false" class="px-4 py-2 bg-gray-100 text-gray-700 font-bold rounded-xl">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-[#FFC21A] text-[#0B1F3A] font-black rounded-xl hover:bg-[#E5AC0F]">
                        Save Agent
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
