@extends('admin.layouts.app')

@section('title', 'Edit Booking #' . $booking->id)
@section('header_title', 'Edit Reservation')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <!-- Top Bar -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-black text-[#0F1E3A]">Edit Booking #{{ $booking->id }}</h1>
                @if($booking->status === 'confirmed')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">Confirmed</span>
                @elseif($booking->status === 'pending')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Pending</span>
                @elseif($booking->status === 'completed')
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-800">Completed</span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Cancelled</span>
                @endif
            </div>
            <p class="text-xs text-gray-500 mt-1">Modify schedule, assigned vehicle, pricing, or status for this reservation.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('admin.bookings.show', $booking) }}" 
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                &larr; View Details
            </a>
            <a href="{{ route('admin.bookings.index') }}" 
               class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
                All Bookings
            </a>
        </div>
    </div>

    <!-- Edit Form Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs">
        <form action="{{ route('admin.bookings.update', $booking) }}" method="POST" id="bookingEditForm" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Customer Profile (Editable) -->
            <div class="bg-[#F5F7FA] p-5 rounded-2xl border border-gray-200/80">
                <div class="flex items-center justify-between mb-3">
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Customer Profile</span>
                    <span class="text-[11px] text-gray-400 font-medium">Edit customer contact information</span>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">
                            Name *
                        </label>
                        <input type="text" 
                               name="customer_name" 
                               id="customerNameInput" 
                               required
                               value="{{ old('customer_name', $booking->customer_name ?: ($booking->user->name ?? '')) }}"
                               placeholder="e.g. Bhavin Goswami"
                               class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        @error('customer_name')
                            <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">
                            Email *
                        </label>
                        <input type="email" 
                               name="customer_email" 
                               id="customerEmailInput" 
                               required
                               value="{{ old('customer_email', $booking->customer_email ?: ($booking->user->email ?? '')) }}"
                               placeholder="e.g. bhavin.goswami@gmail.com"
                               class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        @error('customer_email')
                            <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 mb-1">
                            Phone *
                        </label>
                        <input type="tel" 
                               name="customer_phone" 
                               id="customerPhoneInput" 
                               required
                               value="{{ old('customer_phone', $booking->customer_phone ?: ($booking->user->phone ?? '')) }}"
                               placeholder="e.g. 9712123456"
                               class="w-full bg-white border border-gray-200 rounded-xl px-3.5 py-2.5 text-sm font-semibold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        @error('customer_phone')
                            <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Vehicle Selection -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                    Assigned Vehicle *
                </label>
                <select name="vehicle_id" id="vehicleSelect" required
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    @foreach($vehicles as $veh)
                        <option value="{{ $veh->id }}" 
                                data-rate="{{ $veh->price_per_hour }}"
                                {{ old('vehicle_id', $booking->vehicle_id) == $veh->id ? 'selected' : '' }}>
                            {{ $veh->name }} ({{ $veh->brand }}) • {{ ucfirst($veh->type) }} • {{ $veh->city }} — ₹{{ number_format($veh->price_per_hour, 2) }}/hr
                        </option>
                    @endforeach
                </select>
                @error('vehicle_id')
                    <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Schedule Dates -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                        Pickup Date &amp; Time *
                    </label>
                    <input type="datetime-local" 
                           name="pickup_datetime" 
                           id="pickupInput"
                           required
                           value="{{ old('pickup_datetime', \Carbon\Carbon::parse($booking->pickup_datetime)->format('Y-m-d\TH:i')) }}"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    @error('pickup_datetime')
                        <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                        Drop-off Date &amp; Time *
                    </label>
                    <input type="datetime-local" 
                           name="dropoff_datetime" 
                           id="dropoffInput"
                           required
                           value="{{ old('dropoff_datetime', \Carbon\Carbon::parse($booking->dropoff_datetime)->format('Y-m-d\TH:i')) }}"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    @error('dropoff_datetime')
                        <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Hours & Price Calculation -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                        Duration (Hours)
                    </label>
                    <div class="relative">
                        <input type="number" 
                               id="totalHoursDisplay" 
                               readonly
                               value="{{ $booking->total_hours }}"
                               class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] font-bold cursor-not-allowed">
                        <span class="absolute right-4 top-2.5 text-xs text-gray-400 font-semibold">Hours</span>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">Calculated automatically from pickup to drop-off times.</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                        Total Price (₹) *
                    </label>
                    <div class="relative">
                        <span class="absolute left-4 top-2.5 text-sm text-gray-500 font-bold">₹</span>
                        <input type="number" 
                               step="0.01" 
                               min="0"
                               name="total_price" 
                               id="totalPriceInput"
                               required
                               value="{{ old('total_price', $booking->total_price) }}"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl pl-8 pr-4 py-2.5 text-sm font-black text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">Auto-calculated or manually override if special discount applies.</p>
                </div>
            </div>

            <!-- Status Selector -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                    Booking Status *
                </label>
                <select name="status" required
                        class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm font-bold text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    <option value="pending" {{ old('status', $booking->status) === 'pending' ? 'selected' : '' }}>Pending Approval</option>
                    <option value="confirmed" {{ old('status', $booking->status) === 'confirmed' ? 'selected' : '' }}>Confirmed (Vehicle Reserved)</option>
                    <option value="completed" {{ old('status', $booking->status) === 'completed' ? 'selected' : '' }}>Completed (Rental Finished)</option>
                    <option value="cancelled" {{ old('status', $booking->status) === 'cancelled' ? 'selected' : '' }}>Cancelled (Void)</option>
                </select>
                @error('status')
                    <p class="text-xs text-rose-500 mt-1 font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-between">
                <a href="{{ route('admin.bookings.show', $booking) }}" 
                   class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                    Cancel
                </a>

                <button type="submit" 
                        class="px-6 py-2.5 bg-[#FDBB2D] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-sm rounded-xl shadow-xs transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Save Booking Changes</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Danger Zone Card: Delete Booking -->
    <div class="bg-white rounded-2xl p-6 border border-rose-200/80 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h3 class="text-sm font-bold text-rose-700">Delete Reservation</h3>
                <p class="text-xs text-gray-500 mt-0.5">Permanently remove this reservation record from the database. This action cannot be undone.</p>
            </div>

            <form action="{{ route('admin.bookings.destroy', $booking) }}" 
                  method="POST" 
                  onsubmit="return confirm('WARNING: Are you sure you want to permanently delete Booking #{{ $booking->id }}? This action cannot be reversed.')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs rounded-xl transition flex items-center gap-1.5 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span>Delete Booking</span>
                </button>
            </form>
        </div>
    </div>

</div>

<!-- Client-side auto-calculation script -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pickupInput = document.getElementById('pickupInput');
    const dropoffInput = document.getElementById('dropoffInput');
    const vehicleSelect = document.getElementById('vehicleSelect');
    const hoursDisplay = document.getElementById('totalHoursDisplay');
    const priceInput = document.getElementById('totalPriceInput');

    function calculateTotals() {
        if (!pickupInput.value || !dropoffInput.value) return;

        const start = new Date(pickupInput.value);
        const end = new Date(dropoffInput.value);

        if (end > start) {
            const diffHours = Math.max(1, Math.ceil((end - start) / (1000 * 60 * 60)));
            hoursDisplay.value = diffHours;

            const selectedOption = vehicleSelect.options[vehicleSelect.selectedIndex];
            const hourlyRate = parseFloat(selectedOption.getAttribute('data-rate')) || 0;
            const newPrice = (diffHours * hourlyRate).toFixed(2);
            priceInput.value = newPrice;
        }
    }

    pickupInput.addEventListener('change', calculateTotals);
    dropoffInput.addEventListener('change', calculateTotals);
    vehicleSelect.addEventListener('change', calculateTotals);
});
</script>
@endsection
