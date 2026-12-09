@extends('admin.layouts.app')

@section('title', 'Register New Vehicle')
@section('header_title', 'Register New Vehicle')

@section('content')
<style>
    .select-chevron {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.85rem center;
        background-size: 1rem 1rem;
        padding-right: 2.5rem;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }
</style>

<div class="max-w-4xl mx-auto space-y-6">
    
    <!-- Top Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Register New Vehicle</h1>
            <p class="text-xs text-gray-500 mt-1">Add a new car or bike to the fleet with pricing and specifications</p>
        </div>
        <a href="{{ route('admin.vehicles.index') }}" 
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 transition shadow-2xs">
            <span>&larr;</span>
            <span>Back to Fleet</span>
        </a>
    </div>

    <!-- White Form Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs"
         x-data="{
             files: {
                 main_image: null,
                 front_image: null,
                 side_image: null,
                 rear_image: null,
                 interior_image: null
             },
             previews: {
                 main_image: null,
                 front_image: null,
                 side_image: null,
                 rear_image: null,
                 interior_image: null
             },
             onFileChange(slot, event) {
                 const file = event.target.files[0];
                 if (!file) return;
                 if (file.size > 5 * 1024 * 1024) {
                     alert('File exceeds 5 MB limit. Please select a smaller image.');
                     event.target.value = '';
                     return;
                 }
                 const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
                 if (!validTypes.includes(file.type)) {
                     alert('Invalid format. Only JPG, JPEG, PNG, and WEBP files are allowed.');
                     event.target.value = '';
                     return;
                 }
                 this.files[slot] = file;
                 const reader = new FileReader();
                 reader.onload = (e) => {
                     this.previews[slot] = e.target.result;
                 };
                 reader.readAsDataURL(file);
             },
             clear(slot) {
                 this.files[slot] = null;
                 this.previews[slot] = null;
                 const input = document.getElementById(slot + '_input');
                 if (input) input.value = '';
             }
         }">

        <form action="{{ route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Form Fields Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Vehicle Model Name -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">VEHICLE MODEL NAME *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Toyota Innova Crysta"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                    @error('name') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Brand / Manufacturer -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">BRAND / MANUFACTURER *</label>
                    <input type="text" name="brand" value="{{ old('brand') }}" required placeholder="e.g. Toyota"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                    @error('brand') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- User (User Wise City Assignment) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">USER *</label>
                    <select id="admin_user_select" name="owner_id" required
                            class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="">Select User</option>
                        @foreach($owners as $own)
                            @php $ownCityId = $cityIdMap[strtolower(trim((string) $own->city))] ?? ''; @endphp
                            <option value="{{ $own->id }}"
                                    data-city="{{ $own->city }}"
                                    data-city-id="{{ $ownCityId }}"
                                    {{ (old('owner_id', request('owner_id')) == $own->id) ? 'selected' : '' }}>
                                {{ $own->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('owner_id') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Registration Number -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">REGISTRATION NUMBER (NUMBER PLATE) *</label>
                    <input type="text" name="registration_number" value="{{ old('registration_number') }}" required placeholder="e.g. GJ01-AB-1234"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] uppercase font-mono placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                    @error('registration_number') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Vehicle Category -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">VEHICLE CATEGORY *</label>
                    <select name="type" required class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="car" {{ old('type') == 'car' ? 'selected' : '' }}>Car (Sedan/SUV/Hatchback)</option>
                        <option value="bike" {{ old('type') == 'bike' ? 'selected' : '' }}>Bike (Motorcycle)</option>
                        <option value="activa" {{ old('type') == 'activa' ? 'selected' : '' }}>Activa (Scooter)</option>
                    </select>
                    @error('type') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- City Hub (User Wise City - Auto-Selected & Read-Only) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">CITY HUB *</label>
                    <input type="hidden" id="admin_vehicle_city_hidden" name="city" value="{{ old('city') }}">
                    <input type="hidden" id="admin_vehicle_city_id" name="city_id" value="{{ old('city_id') }}">
                    <input type="text" id="admin_vehicle_city_display" value="{{ old('city') }}" readonly
                           placeholder="Select User to auto-assign city"
                           class="w-full bg-[#EEF2F6] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] font-semibold cursor-not-allowed focus:outline-none">
                    @error('city') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Pickup Location (Filtered by User's Assigned City) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">PICKUP LOCATION / DEPOT HUB *</label>
                    <select id="admin_pickup_location" name="pickup_location" required
                            class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="">Select User first...</option>
                    </select>
                    <input type="hidden" id="admin_pickup_hub_id" name="pickup_hub_id" value="{{ old('pickup_hub_id') }}">
                    @error('pickup_location') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Visibility Status (Customer Website) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">CUSTOMER WEBSITE VISIBILITY *</label>
                    <select name="visibility_status" required class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="visible" {{ old('visibility_status', 'visible') == 'visible' ? 'selected' : '' }}>Visible (Appears on Customer Website)</option>
                        <option value="hidden" {{ old('visibility_status') == 'hidden' ? 'selected' : '' }}>Hidden (Not Visible &amp; Cannot Be Booked)</option>
                    </select>
                    @error('visibility_status') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Availability Status -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">AVAILABILITY STATUS *</label>
                    <select name="availability_status" required class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="available" {{ old('availability_status', 'available') == 'available' ? 'selected' : '' }}>Available for Rent</option>
                        <option value="booked" {{ old('availability_status') == 'booked' ? 'selected' : '' }}>Booked / On Trip</option>
                        <option value="maintenance" {{ old('availability_status') == 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                        <option value="unavailable" {{ old('availability_status') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                        <option value="pending_approval" {{ old('availability_status') == 'pending_approval' ? 'selected' : '' }}>Pending Approval</option>
                    </select>
                    @error('availability_status') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Hourly Rental Rate -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">HOURLY RENTAL RATE (₹/HR) *</label>
                    <input type="number" step="0.01" name="price_per_hour" value="{{ old('price_per_hour', '1200') }}" required placeholder="1200"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                    @error('price_per_hour') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Included KM Allowance -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">INCLUDED KM ALLOWANCE (KM/HR) *</label>
                    <input type="number" name="km_per_hour_included" value="{{ old('km_per_hour_included', '10') }}" required placeholder="10"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                    @error('km_per_hour_included') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Seating Capacity -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">SEATING CAPACITY *</label>
                    <input type="number" name="seats" value="{{ old('seats', '5') }}" required placeholder="5"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                    @error('seats') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Fuel Propulsion -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">FUEL PROPULSION *</label>
                    <select name="fuel_type" required class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="Petrol" {{ old('fuel_type') == 'Petrol' ? 'selected' : '' }}>Petrol</option>
                        <option value="Diesel" {{ old('fuel_type') == 'Diesel' ? 'selected' : '' }}>Diesel</option>
                        <option value="Electric" {{ old('fuel_type') == 'Electric' ? 'selected' : '' }}>Electric</option>
                    </select>
                    @error('fuel_type') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Transmission -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">TRANSMISSION *</label>
                    <select name="transmission" required class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="Auto" {{ old('transmission') == 'Auto' ? 'selected' : '' }}>Automatic</option>
                        <option value="Manual" {{ old('transmission') == 'Manual' ? 'selected' : '' }}>Manual</option>
                    </select>
                    @error('transmission') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Approval Status -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">INITIAL APPROVAL STATUS *</label>
                    <select name="approval_status" required class="select-chevron w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#0F172A]">
                        <option value="approved" {{ old('approval_status') == 'approved' ? 'selected' : '' }}>Approved (Ready for Booking)</option>
                        <option value="pending" {{ old('approval_status') == 'pending' ? 'selected' : '' }}>Pending Inspection</option>
                        <option value="rejected" {{ old('approval_status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                    @error('approval_status') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

            </div>

            <!-- Divider -->
            <hr class="border-t border-gray-200/80 my-2">

            <!-- ========================================================
                 VEHICLE IMAGES SECTION (MATCHING SCREENSHOT)
                 ======================================================== -->
            <div class="space-y-5">
                <h3 class="text-base font-bold text-[#0F172A]">Vehicle images</h3>

                <!-- MAIN VEHICLE PHOTO * (Full-width dashed box) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">
                        MAIN VEHICLE PHOTO *
                    </label>

                    <div class="border-2 border-dashed border-gray-300 hover:border-gray-400 rounded-2xl bg-[#FAFBFC] p-4 sm:p-6 transition">
                        
                        <!-- Large Preview Area -->
                        <div class="relative h-44 sm:h-52 w-full rounded-xl bg-white border border-gray-200/80 flex items-center justify-center overflow-hidden mb-4 shadow-2xs">
                            
                            <!-- Placeholder Icon when empty -->
                            <template x-if="!previews.main_image">
                                <div class="flex flex-col items-center justify-center text-gray-400">
                                    <!-- Car Outline SVG -->
                                    <svg class="w-14 h-14 text-gray-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.5 2.7c-.7.2-1.1.8-1.1 1.4V16c0 .6.4 1 1 1h2"/>
                                        <circle cx="7" cy="17" r="2"/>
                                        <path d="M9 17h6"/>
                                        <circle cx="17" cy="17" r="2"/>
                                    </svg>
                                </div>
                            </template>

                            <!-- Live Image Preview -->
                            <template x-if="previews.main_image">
                                <div class="w-full h-full relative flex items-center justify-center p-2">
                                    <img :src="previews.main_image" alt="Main vehicle preview" class="max-h-full max-w-full object-contain">
                                    <!-- Remove Button 'x' -->
                                    <button type="button" @click="clear('main_image')" title="Remove image"
                                            class="absolute top-2.5 right-2.5 w-7 h-7 bg-red-500 hover:bg-red-600 text-white rounded-full flex items-center justify-center shadow transition cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <!-- Button & File Name Row -->
                        <div class="flex flex-wrap items-center gap-3">
                            <input type="file" name="main_image" id="main_image_input" 
                                   accept="image/jpeg,image/png,image/jpg,image/webp"
                                   @change="onFileChange('main_image', $event)"
                                   class="hidden">

                            <label for="main_image_input" 
                                   class="inline-flex items-center gap-2 px-4 py-2 bg-[#0F172A] hover:bg-[#1E293B] text-white text-xs font-bold rounded-[8px] cursor-pointer shadow-sm transition">
                                <!-- Upload SVG Icon -->
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                </svg>
                                <span>Choose File</span>
                            </label>

                            <span class="text-xs text-gray-500 truncate max-w-md" 
                                  x-text="files.main_image ? files.main_image.name : 'No file chosen'">
                                No file chosen
                            </span>
                        </div>
                    </div>

                    @error('main_image')
                        <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>



            <!-- Checkboxes (Featured & Available) -->
            <div class="flex flex-wrap items-center gap-6 pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#0F1E3A]">
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-[#0F172A] focus:ring-[#0F172A]">
                    <span>Mark as Featured (Display on Homepage)</span>
                </label>

                <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-[#0F1E3A]">
                    <input type="checkbox" name="available" value="1" {{ old('available', '1') ? 'checked' : '' }}
                           class="w-4 h-4 rounded text-green-600 focus:ring-green-500">
                    <span>Immediately Available for Customer Booking</span>
                </label>
            </div>

            <!-- Action Buttons: Cancel & Register Vehicle -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.vehicles.index') }}" 
                   class="px-5 py-2.5 text-xs font-bold text-gray-600 bg-white border border-gray-300 hover:bg-gray-50 rounded-xl transition shadow-2xs">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-[#0F172A] hover:bg-[#1E293B] text-white font-bold text-xs rounded-xl shadow-sm transition cursor-pointer">
                    Register Vehicle
                </button>
            </div>

        </form>
    </div>

</div>

@push('scripts')
<script>
    (function () {
        const cityHubsMap = @json($cityHubsMap ?? []);
        const oldPickupLocation = @json(old('pickup_location', ''));
        const userSelect = document.getElementById('admin_user_select');
        const cityDisplay = document.getElementById('admin_vehicle_city_display');
        const cityHidden = document.getElementById('admin_vehicle_city_hidden');
        const cityIdHidden = document.getElementById('admin_vehicle_city_id');
        const pickupSelect = document.getElementById('admin_pickup_location');
        const pickupHubIdInput = document.getElementById('admin_pickup_hub_id');

        function syncUserCityAndHubs(preserveOldPickup) {
            if (!userSelect || !cityDisplay || !cityHidden || !pickupSelect) return;
            const selectedOption = userSelect.options[userSelect.selectedIndex];
            const assignedCity = selectedOption ? (selectedOption.getAttribute('data-city') || '').trim() : '';
            const assignedCityId = selectedOption ? (selectedOption.getAttribute('data-city-id') || '').trim() : '';

            cityDisplay.value = assignedCity;
            cityHidden.value = assignedCity;
            if (cityIdHidden) cityIdHidden.value = assignedCityId;

            pickupSelect.innerHTML = '';
            if (!assignedCity) {
                const placeholderOpt = document.createElement('option');
                placeholderOpt.value = '';
                placeholderOpt.textContent = 'Select User first...';
                pickupSelect.appendChild(placeholderOpt);
                if (pickupHubIdInput) pickupHubIdInput.value = '';
                return;
            }

            const hubs = cityHubsMap[assignedCity.toLowerCase()] || [];
            if (hubs.length === 0) {
                const fallbackName = assignedCity + ' Central Hub';
                const opt = document.createElement('option');
                opt.value = fallbackName;
                opt.textContent = fallbackName;
                opt.setAttribute('data-hub-id', '');
                pickupSelect.appendChild(opt);
            } else {
                const defaultOpt = document.createElement('option');
                defaultOpt.value = '';
                defaultOpt.textContent = 'Select Pickup Location in ' + assignedCity;
                pickupSelect.appendChild(defaultOpt);

                hubs.forEach(function (hub) {
                    const opt = document.createElement('option');
                    opt.value = hub.name;
                    opt.textContent = hub.name;
                    opt.setAttribute('data-hub-id', hub.id || '');
                    if (preserveOldPickup && oldPickupLocation && hub.name === oldPickupLocation) {
                        opt.selected = true;
                    }
                    pickupSelect.appendChild(opt);
                });
            }

            syncSelectedHubId();
        }

        function syncSelectedHubId() {
            if (!pickupSelect || !pickupHubIdInput) return;
            const opt = pickupSelect.options[pickupSelect.selectedIndex];
            pickupHubIdInput.value = opt ? (opt.getAttribute('data-hub-id') || '') : '';
        }

        if (userSelect) {
            userSelect.addEventListener('change', function () {
                syncUserCityAndHubs(false);
            });
            syncUserCityAndHubs(true);
        }

        if (pickupSelect) {
            pickupSelect.addEventListener('change', syncSelectedHubId);
        }
    })();
</script>
@endpush
@endsection
