@extends('admin.layouts.app')

@section('title', 'Cities & Areas')
@section('header_title', 'Regional Network & Hubs')

@section('content')
<div class="space-y-8" x-data="{ 
    addCityModal: false, 
    editCityModal: false, 
    editCityData: { id: '', name: '', state: '', status: 'active', action: '' },
    addAreaModal: false, 
    targetCityId: '', 
    targetCityName: '',
    editAreaModal: false,
    editAreaData: { id: '', name: '', pincode: '', pickup_point: '', action: '' }
}">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Cities &amp; Pickup Areas</h1>
            <p class="text-xs text-gray-500 mt-1">Configure service cities, rental branch locations, airport counters, and pickup hubs</p>
        </div>

        <button @click="addCityModal = true" 
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#FDBB2D] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-sm rounded-xl shadow-xs transition self-start sm:self-auto">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Add City</span>
        </button>
    </div>

    <!-- Cities Grid / Accordion -->
    <div class="grid grid-cols-1 gap-6">
        @forelse($cities as $city)
            <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
                
                <!-- City Bar -->
                <div class="p-6 bg-gray-50/60 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#0F1E3A] text-[#FDBB2D] flex items-center justify-center font-bold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2">
                                <h3 class="text-lg font-bold text-[#0F1E3A]">{{ $city->name }}</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $city->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $city->status }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-400 font-medium">{{ $city->state }} • {{ $city->areas->count() }} Pickup Hubs</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" 
                                @click="addAreaModal = true; targetCityId = '{{ $city->id }}'; targetCityName = '{{ addslashes($city->name) }}'"
                                class="px-3.5 py-1.5 bg-[#1E6FE0] hover:bg-blue-600 text-white text-xs font-bold rounded-lg shadow-xs transition flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>Add Area</span>
                        </button>

                        <button type="button" 
                                @click="editCityModal = true; editCityData = { id: '{{ $city->id }}', name: '{{ addslashes($city->name) }}', state: '{{ addslashes($city->state) }}', status: '{{ $city->status }}', action: '{{ route('admin.cities.update', $city) }}' }"
                                class="p-1.5 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-lg transition" title="Edit City">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </button>

                        <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" onsubmit="return confirm('Delete this city and all associated areas?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 rounded-lg transition" title="Delete City">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Areas List -->
                <div class="p-6">
                    @if($city->areas->count() > 0)
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            @foreach($city->areas as $area)
                                <div class="p-3.5 bg-[#F5F7FA] rounded-xl border border-gray-200 flex flex-col justify-between group">
                                    <div>
                                        <div class="flex items-center justify-between mb-1">
                                            <span class="font-bold text-xs text-[#0F1E3A] line-clamp-1">{{ $area->name }}</span>
                                            @if($area->pincode)
                                                <span class="text-[10px] text-gray-400 font-mono">{{ $area->pincode }}</span>
                                            @endif
                                        </div>
                                        <p class="text-[11px] text-gray-500 line-clamp-2">{{ $area->pickup_point ?: 'General City Hub' }}</p>
                                    </div>

                                    <div class="flex items-center justify-end gap-1 mt-3 pt-2 border-t border-gray-200/60 opacity-80 group-hover:opacity-100 transition">
                                        <button type="button" 
                                                @click="editAreaModal = true; editAreaData = { id: '{{ $area->id }}', name: '{{ addslashes($area->name) }}', pincode: '{{ addslashes($area->pincode ?? '') }}', pickup_point: '{{ addslashes($area->pickup_point ?? '') }}', action: '{{ route('admin.areas.update', $area) }}' }"
                                                class="text-blue-600 hover:text-blue-800 text-[10px] font-semibold px-2 py-0.5 rounded hover:bg-blue-50">
                                            Edit
                                        </button>
                                        <form action="{{ route('admin.areas.destroy', $area) }}" method="POST" onsubmit="return confirm('Delete this area?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-rose-600 hover:text-rose-800 text-[10px] font-semibold px-2 py-0.5 rounded hover:bg-rose-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-gray-400 italic">No pickup areas or hubs registered for {{ $city->name }} yet.</p>
                    @endif
                </div>

            </div>
        @empty
            <div class="bg-white rounded-2xl p-10 text-center border border-gray-200 text-gray-400">
                No service cities configured. Click "Add City" above.
            </div>
        @endforelse
    </div>

    <!-- MODAL 1: Add City -->
    <div x-cloak x-show="addCityModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100" @click.away="addCityModal = false">
            <h3 class="text-lg font-bold text-[#0F1E3A] mb-4">Add New City</h3>
            <form action="{{ route('admin.cities.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">City Name *</label>
                    <input type="text" name="name" required placeholder="e.g. Ahmedabad" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">State *</label>
                    <input type="text" name="state" required placeholder="e.g. Gujarat" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Status *</label>
                    <select name="status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-sm text-[#0F1E3A]">
                        <option value="active">Active Service City</option>
                        <option value="inactive">Inactive / Coming Soon</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" @click="addCityModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-[#FDBB2D] text-[#0F1E3A] rounded-xl shadow-xs">Save City</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: Edit City -->
    <div x-cloak x-show="editCityModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100" @click.away="editCityModal = false">
            <h3 class="text-lg font-bold text-[#0F1E3A] mb-4">Edit City</h3>
            <form :action="editCityData.action" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">City Name *</label>
                    <input type="text" name="name" x-model="editCityData.name" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">State *</label>
                    <input type="text" name="state" x-model="editCityData.state" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Status *</label>
                    <select name="status" x-model="editCityData.status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-sm text-[#0F1E3A]">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" @click="editCityModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-[#FDBB2D] text-[#0F1E3A] rounded-xl shadow-xs">Update City</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: Add Area -->
    <div x-cloak x-show="addAreaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100" @click.away="addAreaModal = false">
            <h3 class="text-lg font-bold text-[#0F1E3A] mb-1">Add Pickup Area</h3>
            <p class="text-xs text-gray-500 mb-4">Adding hub for <span class="font-bold text-gray-800" x-text="targetCityName"></span></p>
            <form action="{{ route('admin.areas.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="city_id" :value="targetCityId">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Area / Branch Name *</label>
                    <input type="text" name="name" required placeholder="e.g. SG Highway Hub" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Postal Pincode</label>
                    <input type="text" name="pincode" placeholder="e.g. 380054" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Exact Pickup Point / Landmark</label>
                    <input type="text" name="pickup_point" placeholder="e.g. Near Iscon Cross Road" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" @click="addAreaModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-[#1E6FE0] text-white rounded-xl shadow-xs">Save Area</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 4: Edit Area -->
    <div x-cloak x-show="editAreaModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100" @click.away="editAreaModal = false">
            <h3 class="text-lg font-bold text-[#0F1E3A] mb-4">Edit Pickup Area</h3>
            <form :action="editAreaData.action" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Area Name *</label>
                    <input type="text" name="name" x-model="editAreaData.name" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Pincode</label>
                    <input type="text" name="pincode" x-model="editAreaData.pincode" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Pickup Point</label>
                    <input type="text" name="pickup_point" x-model="editAreaData.pickup_point" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A]">
                </div>
                <div class="flex justify-end gap-2 pt-4 border-t border-gray-100">
                    <button type="button" @click="editAreaModal = false" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 text-xs font-bold bg-[#1E6FE0] text-white rounded-xl shadow-xs">Update Area</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
