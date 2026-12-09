@extends('agent.layouts.app')

@section('title', 'City Fleet — ' . $agentCity)
@section('page_title', 'City Fleet (' . $agentCity . ')')

@section('content')
<div class="space-y-6">

    <!-- Header & Read-Only Notice -->
    <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h2 class="text-base font-black text-[#082222]">Fleet in {{ $agentCity }}</h2>
                <span class="px-2 py-0.5 rounded-full bg-teal-100 text-teal-800 text-[10px] font-extrabold uppercase">Read-Only</span>
            </div>
            <p class="text-xs text-gray-500 mt-0.5">Fleet availability status for {{ $agentCity }}. Fleet additions and rate modifications are managed by Super Admin.</p>
        </div>

        <form action="{{ route('agent.vehicles') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <select name="type" class="px-3 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:outline-none focus:border-emerald-500">
                <option value="all">All Fleet Types</option>
                <option value="car" {{ request('type') === 'car' ? 'selected' : '' }}>Cars Only</option>
                <option value="bike" {{ request('type') === 'bike' ? 'selected' : '' }}>Bikes Only</option>
            </select>

            <select name="status" class="px-3 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-700 focus:outline-none focus:border-emerald-500">
                <option value="all">All Statuses</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="on_trip" {{ request('status') === 'on_trip' ? 'selected' : '' }}>On Trip</option>
            </select>

            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Search model, reg #..." 
                   class="px-3 py-2 border border-gray-200 rounded-xl text-xs font-semibold text-gray-800 focus:outline-none focus:border-emerald-500 w-44">
            
            <button type="submit" class="px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <!-- Vehicles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($vehicles as $vehicle)
            <div class="bg-white rounded-2xl border border-gray-200 shadow-xs overflow-hidden flex flex-col hover:border-emerald-300 transition">
                
                <!-- Vehicle Image -->
                <div class="h-44 bg-gray-50 flex items-center justify-center p-4 relative border-b border-gray-100">
                    <span class="absolute top-3 left-3 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider {{ $vehicle->type === 'car' ? 'bg-amber-100 text-amber-900' : 'bg-blue-100 text-blue-900' }}">
                        {{ strtoupper($vehicle->type) }}
                    </span>
                    <span class="absolute top-3 right-3 px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase {{ $vehicle->available ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                        {{ $vehicle->available ? 'Available' : 'On Trip' }}
                    </span>

                    @if($vehicle->main_image)
                        <img src="{{ asset($vehicle->main_image) }}" alt="{{ $vehicle->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="text-4xl text-gray-300">🚗</div>
                    @endif
                </div>

                <!-- Vehicle Info -->
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between">
                            <div>
                                <h3 class="font-black text-[#082222] text-base">{{ $vehicle->name }}</h3>
                                <p class="text-xs text-gray-400 font-medium">{{ $vehicle->brand }} • {{ $vehicle->category ?? 'Standard' }}</p>
                            </div>
                            <span class="text-[11px] font-mono font-bold text-gray-500 bg-gray-100 px-2 py-0.5 rounded">
                                {{ $vehicle->registration_number ?: 'GJ01-XX-0000' }}
                            </span>
                        </div>

                        <!-- Specs list -->
                        <div class="grid grid-cols-3 gap-2 py-3 my-3 border-y border-gray-100 text-center text-[11px]">
                            <div>
                                <p class="text-gray-400">Seats</p>
                                <p class="font-bold text-gray-800">{{ $vehicle->seats ?: '4' }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Fuel/Power</p>
                                <p class="font-bold text-gray-800">{{ ucfirst($vehicle->fuel_type ?: 'Petrol') }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Transmission</p>
                                <p class="font-bold text-gray-800">{{ ucfirst($vehicle->transmission ?: 'Manual') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Rates Section (Read-Only) -->
                    <div class="pt-2 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] uppercase font-bold text-gray-400">Website Rate</p>
                            <p class="text-base font-black text-emerald-700 font-mono">
                                ₹{{ number_format($vehicle->daily_price) }} <span class="text-xs font-normal text-gray-500">/ day</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] text-gray-400">City Hub:</span>
                            <p class="text-xs font-bold text-[#082222]">📍 {{ $vehicle->city ?: $agentCity }}</p>
                        </div>
                    </div>

                </div>

            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-12 text-center text-gray-400 border border-gray-200">
                <p class="font-bold text-gray-600">No vehicles located in {{ $agentCity }}.</p>
                <p class="text-xs mt-1">Super Admin can allocate cars and bikes to your city from the Fleet console.</p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="p-4 bg-white rounded-2xl border border-gray-200">
        {{ $vehicles->links() }}
    </div>

</div>
@endsection
