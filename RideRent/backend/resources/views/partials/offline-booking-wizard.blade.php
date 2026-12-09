<style>
    /* Light Theme Page Background #F8FAFC - remove any dark overrides */
    body {
        background-color: #F8FAFC !important;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important;
        color: #0B1F4B !important;
    }
    main {
        background-color: #F8FAFC !important;
    }

    /* Pill-style Input & Select Controls */
    .pill-input {
        height: 56px !important;
        border-radius: 20px !important;
        background-color: #FFFFFF !important;
        border: 1px solid #E3E8F0 !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
        color: #0B1F4B !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        width: 100%;
        transition: all 0.2s ease-in-out;
    }
    .pill-input::placeholder {
        color: #94A3B8 !important;
        font-weight: 500 !important;
    }
    .pill-input:focus {
        outline: none !important;
        border-color: #FFC21A !important;
        box-shadow: 0 0 0 4px rgba(255, 194, 26, 0.25) !important;
    }
    .pill-input.has-error {
        border-color: #DC2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
    }

    .pill-select {
        height: 56px !important;
        border-radius: 20px !important;
        background-color: #FFFFFF !important;
        border: 1px solid #E3E8F0 !important;
        padding-left: 20px !important;
        padding-right: 44px !important;
        color: #0B1F4B !important;
        font-size: 15px !important;
        font-weight: 600 !important;
        width: 100%;
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%236B7690' stroke-width='2.5'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 18px center;
        background-size: 16px 16px;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }
    .pill-select:focus {
        outline: none !important;
        border-color: #FFC21A !important;
        box-shadow: 0 0 0 4px rgba(255, 194, 26, 0.25) !important;
    }
    .pill-select.has-error {
        border-color: #DC2626 !important;
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.15) !important;
    }

    /* Icon prefix wrapper */
    .icon-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
        width: 100%;
    }
    .icon-input-wrapper .input-leading-icon {
        position: absolute;
        left: 20px;
        color: #94A3B8;
        pointer-events: none;
        width: 18px;
        height: 18px;
        z-index: 10;
    }
    .icon-input-wrapper .pill-input,
    .icon-input-wrapper .pill-select {
        padding-left: 48px !important;
    }

    /* Custom Radio Styling for Driver Option */
    .driver-radio-label {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        user-select: none;
        font-size: 14px;
        font-weight: 700;
        color: #0B1F4B;
    }
    .driver-radio-circle {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid #CBD5E1;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        background-color: #FFFFFF;
    }
    .driver-radio-circle.checked {
        border-color: #FFC21A;
        background-color: #FFFFFF;
    }
    .driver-radio-circle.checked::after {
        content: '';
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #FFC21A;
    }

    /* Payment card selection styling */
    .payment-option-card {
        border: 1px solid #E3E8F0;
        border-radius: 20px;
        background-color: #FFFFFF;
        padding: 16px 20px;
        cursor: pointer;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .payment-option-card:hover {
        border-color: #CBD5E1;
    }
    .payment-option-card.selected {
        border-color: #FFC21A !important;
        background-color: #FFFBEB !important;
        box-shadow: 0 2px 8px rgba(255, 194, 26, 0.15);
    }

    /* Success toast in top-right */
    .toast-success-card {
        position: fixed;
        top: 24px;
        right: 24px;
        z-index: 9999;
        background-color: #FFFFFF;
        border-left: 4px solid #10B981;
        border-radius: 16px;
        padding: 16px 24px;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.12);
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInRight 0.3s ease-out;
    }
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
</style>

@php
    $defaultPickupDate = now()->addDay()->format('Y-m-d');
    $defaultDropDate = now()->addDays(2)->format('Y-m-d');

    // Prepare Vehicle Catalog Data (Cars & Bikes)
    $allVehiclesData = $vehicles->map(function($v) {
        $dailyRate = (float) ($v->daily_price ?: ($v->price_per_day ?: ($v->price_per_hour ? ($v->price_per_hour * 24) : 1500)));
        if (stripos($v->name, 'Honda City') !== false && $dailyRate <= 0) {
            $dailyRate = 1500;
        }

        $image = $v->primary_image ?: ($v->main_image ?: ($v->image_url ?: ''));
        if (empty($image)) {
            $image = asset('images/admin/' . (strtolower($v->type ?? 'car') === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
        } elseif (!str_starts_with($image, 'http')) {
            $image = asset(ltrim($image, '/'));
        }

        return [
            'id' => (string) $v->id,
            'name' => $v->name,
            'type' => ucfirst($v->type ?? 'Car'),
            'price_per_day' => $dailyRate,
            'image' => $image,
            'seats' => $v->seats ?? (strtolower($v->type ?? '') === 'bike' ? 2 : 5),
            'fuel_type' => ucfirst($v->fuel_type ?? 'Petrol'),
            'is_honda' => (bool) (stripos($v->name, 'Honda City') !== false),
        ];
    })->values();

    // Default to Honda City or first vehicle
    $hondaVehicle = $allVehiclesData->firstWhere('is_honda', true) ?: $allVehiclesData->first();
    $defaultVehicleId = $hondaVehicle ? $hondaVehicle['id'] : '';

    // Prepare City & Location data
    $citiesData = $cities->map(function($c) use ($hubs) {
        $cityHubs = $hubs->where('city_id', $c->id)->pluck('name')->toArray();
        if (empty($cityHubs)) {
            $cityHubs = $hubs->filter(fn($h) => stripos($h->city ?? '', $c->name) !== false)->pluck('name')->toArray();
        }
        if (empty($cityHubs)) {
            $cityHubs = [
                'SG Highway',
                'Bodakdev Hub',
                'Airport Terminal',
                'Central Railway Station'
            ];
        }
        return [
            'id' => (string) $c->id,
            'name' => $c->name,
            'locations' => $cityHubs,
        ];
    })->values();

    // Ensure Ahmedabad is first / present
    if (!$citiesData->contains('name', 'Ahmedabad')) {
        $citiesData->prepend([
            'id' => 'ahmedabad',
            'name' => 'Ahmedabad',
            'locations' => ['SG Highway', 'Bodakdev Hub', 'Airport Terminal', 'Prahlad Nagar']
        ]);
    }
@endphp

<div class="min-h-screen py-4 sm:py-8 text-[#0B1F4B]"
     x-data="customerBookingWizard({
        vehicles: {{ Js::from($allVehiclesData) }},
        cities: {{ Js::from($citiesData) }},
        defaultVehicleId: '{{ $defaultVehicleId }}',
        defaultPickupDate: '{{ $defaultPickupDate }}',
        defaultDropDate: '{{ $defaultDropDate }}',
        storeUrl: '{{ $storeUrl }}',
        indexUrl: '{{ $indexUrl }}',
        csrfToken: '{{ csrf_token() }}'
     })">

    <div class="max-w-5xl mx-auto px-4 sm:px-6">

        <!-- ============================================================== -->
        <!-- TOP BREADCRUMB HEADER                                          -->
        <!-- ============================================================== -->
        <div class="flex items-center gap-3.5 mb-8">
            <div class="w-12 h-12 rounded-2xl bg-[#FFF6E9] text-[#FFC21A] flex items-center justify-center shadow-xs shrink-0 border border-[#FFE7B3]">
                <svg class="w-6 h-6 text-[#FF6A00]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <div>
                <h1 class="text-2xl sm:text-[28px] font-black text-[#0B1F4B] tracking-tight leading-tight">Booking</h1>
                <p class="text-xs font-semibold text-[#6B7690] mt-0.5">
                    <a href="{{ $indexUrl }}" class="hover:underline hover:text-[#0B1F4B]">Bookings</a>
                    <span class="mx-1">&rsaquo;</span>
                    <span class="text-[#0B1F4B] font-bold">Booking</span>
                </p>
            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEPPER (Top White Card, Radius 24px, Centered, Soft Shadow)    -->
        <!-- ============================================================== -->
        <div class="bg-white rounded-[24px] p-4 sm:p-6 shadow-xs border border-[#E3E8F0] mb-8">
            <div class="flex items-center justify-between relative max-w-3xl mx-auto">

                <!-- STEP 1 Badge & Label -->
                <div @click="goToStep(1)" class="flex items-center gap-3.5 relative z-10 cursor-pointer select-none">
                    <div class="w-[50px] h-[50px] rounded-[14px] font-black text-base flex items-center justify-center transition-all duration-200"
                         :class="{
                            'bg-[#FFC21A] text-[#0B1F4B] ring-4 ring-[#FFC21A]/20 shadow-[0_4px_14px_rgba(255,194,26,0.35)]': currentStep === 1,
                            'bg-[#10B981] text-white': currentStep > 1,
                            'bg-[#EEF0F3] text-[#8C98A9]': currentStep < 1
                         }">
                        <template x-if="currentStep > 1">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="currentStep <= 1">
                            <span>1</span>
                        </template>
                    </div>
                    <div class="hidden sm:block text-left">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#6B7690] block">STEP 1</span>
                        <span class="text-sm font-extrabold text-[#0B1F4B]">Vehicle &amp; Schedule</span>
                    </div>
                </div>

                <!-- Connector Line 1 -> 2 -->
                <div class="flex-1 max-w-[80px] sm:max-w-[100px] h-1 mx-2 sm:mx-4 rounded-full transition-all duration-300"
                     :class="currentStep > 1 ? 'bg-[#10B981]' : (currentStep === 1 ? 'bg-[#FFC21A]' : 'bg-[#E3E8F0]')"></div>

                <!-- STEP 2 Badge & Label -->
                <div @click="goToStep(2)" class="flex items-center gap-3.5 relative z-10 cursor-pointer select-none">
                    <div class="w-[50px] h-[50px] rounded-[14px] font-black text-base flex items-center justify-center transition-all duration-200"
                         :class="{
                            'bg-[#FFC21A] text-[#0B1F4B] ring-4 ring-[#FFC21A]/20 shadow-[0_4px_14px_rgba(255,194,26,0.35)]': currentStep === 2,
                            'bg-[#10B981] text-white': currentStep > 2,
                            'bg-[#EEF0F3] text-[#8C98A9]': currentStep < 2
                         }">
                        <template x-if="currentStep > 2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="currentStep <= 2">
                            <span>2</span>
                        </template>
                    </div>
                    <div class="hidden sm:block text-left">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#6B7690] block">STEP 2</span>
                        <span class="text-sm font-extrabold text-[#0B1F4B]">Customer Details</span>
                    </div>
                </div>

                <!-- Connector Line 2 -> 3 -->
                <div class="flex-1 max-w-[80px] sm:max-w-[100px] h-1 mx-2 sm:mx-4 rounded-full transition-all duration-300"
                     :class="currentStep > 2 ? 'bg-[#10B981]' : (currentStep === 2 ? 'bg-[#FFC21A]' : 'bg-[#E3E8F0]')"></div>

                <!-- STEP 3 Badge & Label -->
                <div @click="goToStep(3)" class="flex items-center gap-3.5 relative z-10 cursor-pointer select-none">
                    <div class="w-[50px] h-[50px] rounded-[14px] font-black text-base flex items-center justify-center transition-all duration-200"
                         :class="{
                            'bg-[#FFC21A] text-[#0B1F4B] ring-4 ring-[#FFC21A]/20 shadow-[0_4px_14px_rgba(255,194,26,0.35)]': currentStep === 3,
                            'bg-[#EEF0F3] text-[#8C98A9]': currentStep < 3
                         }">
                        <span>3</span>
                    </div>
                    <div class="hidden sm:block text-left">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#6B7690] block">STEP 3</span>
                        <span class="text-sm font-extrabold text-[#0B1F4B]">Review &amp; Confirm</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- ============================================================== -->
        <!-- STEP CARD CONTAINER (White Card, Radius 28px, 1px Border)       -->
        <!-- ============================================================== -->
        <div class="bg-white rounded-[28px] border border-[#E3E8F0] p-6 sm:p-10 shadow-sm relative">

            <!-- ========================================================== -->
            <!-- STEP 1: VEHICLE & SCHEDULE                                 -->
            <!-- ========================================================== -->
            <div x-show="currentStep === 1" x-cloak>
                <!-- Step Header -->
                <div class="pb-6 border-b border-[#E3E8F0]">
                    <span class="text-xs font-black uppercase tracking-wider text-[#6B7690] block">STEP 1 OF 3</span>
                    <h2 class="text-2xl sm:text-[32px] font-black text-[#0B1F4B] tracking-tight mt-1">Vehicle &amp; Schedule</h2>
                    <p class="text-xs sm:text-sm text-[#6B7690] mt-1">Select the vehicle, pickup and drop location and schedule.</p>
                </div>

                <!-- Two Columns Layout -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-8 items-start">

                    <!-- Left: Vehicle Card (5 cols) -->
                    <div class="lg:col-span-5 bg-[#F8FAFC] border border-[#E3E8F0] rounded-[24px] p-6 flex flex-col items-center text-center justify-center">

                        <!-- Select Vehicle Dropdown on top -->
                        <div class="w-full text-left mb-4">
                            <label class="block text-xs font-bold text-[#0B1F4B] mb-2">Select vehicle *</label>
                            <select x-model="selectedVehicleId"
                                    @change="onVehicleChange()"
                                    class="pill-select"
                                    :class="errors.vehicle ? 'has-error' : ''">
                                <template x-if="vehicles.length === 0">
                                    <option value="">No vehicles available in your fleet</option>
                                </template>
                                <template x-for="v in vehicles" :key="v.id">
                                    <option :value="v.id" x-text="v.name + ' (' + v.type + ', ₹' + Number(v.price_per_day).toLocaleString('en-IN') + '/day)'"></option>
                                </template>
                            </select>
                            <template x-if="errors.vehicle">
                                <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.vehicle"></p>
                            </template>
                        </div>

                        <template x-if="vehicles.length > 0">
                            <div class="w-full flex flex-col items-center">
                                <!-- Vehicle Realistic Photo -->
                                <div class="w-full h-44 flex items-center justify-center p-2 my-2 overflow-hidden">
                                    <img :src="currentVehicle.image"
                                         :alt="currentVehicle.name"
                                         class="max-h-full max-w-full object-contain drop-shadow-sm transition-transform duration-300 hover:scale-105"
                                         onerror="this.src='{{ asset('images/admin/car-thumb.svg') }}'">
                                </div>

                                <!-- Vehicle Title & Daily Price -->
                                <h3 class="text-xl font-black text-[#0B1F4B] mt-2" x-text="currentVehicle.name"></h3>
                                <p class="text-xs font-bold text-[#6B7690] capitalize" x-text="currentVehicle.type"></p>
                                <p class="text-xl font-black text-[#FF6A00] mt-3">
                                    ₹<span x-text="Number(currentVehicle.price_per_day).toLocaleString('en-IN')"></span> <span class="text-xs font-semibold text-[#6B7690]">/ day</span>
                                </p>
                            </div>
                        </template>

                        <template x-if="vehicles.length === 0">
                            <div class="py-10 text-center">
                                <p class="text-sm font-bold text-[#6B7690]">No cars or bikes found in this fleet.</p>
                                <p class="text-xs text-[#94A3B8] mt-1">Please add a vehicle first before creating an offline booking.</p>
                            </div>
                        </template>
                    </div>

                    <!-- Right: Schedule & Location Form (7 cols) -->
                    <div class="lg:col-span-7 space-y-5">

                        <!-- Driver Option Radios -->
                        <div>
                            <label class="block text-xs font-bold text-[#0B1F4B] mb-2.5">Driver Option</label>
                            <div class="flex items-center gap-8">
                                <!-- Option 1: Without Driver (Default) -->
                                <label class="driver-radio-label" @click="setDriverOption('without')">
                                    <span class="driver-radio-circle" :class="driverOption === 'without' ? 'checked' : ''"></span>
                                    <span>Without Driver</span>
                                </label>

                                <!-- Option 2: With Driver -->
                                <label class="driver-radio-label" @click="setDriverOption('with')">
                                    <span class="driver-radio-circle" :class="driverOption === 'with' ? 'checked' : ''"></span>
                                    <span>With Driver</span>
                                </label>
                            </div>
                        </div>

                        <!-- Row 1: Pickup City & Pickup Location -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Pickup City -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Pickup City *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <select x-model="pickupCity" @change="onPickupCityChange()" class="pill-select" :class="errors.pickupCity ? 'has-error' : ''">
                                        <option value="">Select city</option>
                                        <template x-for="c in cities" :key="c.id">
                                            <option :value="c.name" x-text="c.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <template x-if="errors.pickupCity">
                                    <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.pickupCity"></p>
                                </template>
                            </div>

                            <!-- Pickup Location -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Pickup Location *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <select x-model="pickupLocation" class="pill-select" :class="errors.pickupLocation ? 'has-error' : ''">
                                        <option value="">Select location</option>
                                        <template x-for="loc in pickupLocations" :key="loc">
                                            <option :value="loc" x-text="loc"></option>
                                        </template>
                                    </select>
                                </div>
                                <template x-if="errors.pickupLocation">
                                    <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.pickupLocation"></p>
                                </template>
                            </div>
                        </div>

                        <!-- Row 2: Drop City & Drop Location (ONLY when With Driver) -->
                        <div x-show="driverOption === 'with'" x-transition class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Drop City -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Drop City *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <select x-model="dropCity" @change="onDropCityChange()" class="pill-select" :class="errors.dropCity ? 'has-error' : ''">
                                        <option value="">Select drop city</option>
                                        <template x-for="c in cities" :key="c.id">
                                            <option :value="c.name" x-text="c.name"></option>
                                        </template>
                                    </select>
                                </div>
                                <template x-if="errors.dropCity">
                                    <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.dropCity"></p>
                                </template>
                            </div>

                            <!-- Drop Location -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Drop Location *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <select x-model="dropLocation" class="pill-select" :class="errors.dropLocation ? 'has-error' : ''">
                                        <option value="">Select drop location</option>
                                        <template x-for="loc in dropLocations" :key="loc">
                                            <option :value="loc" x-text="loc"></option>
                                        </template>
                                    </select>
                                </div>
                                <template x-if="errors.dropLocation">
                                    <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.dropLocation"></p>
                                </template>
                            </div>
                        </div>

                        <!-- Row 3: Pickup Date & Pickup Time -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Pickup Date -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Pickup Date *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <input type="date" x-model="pickupDate" @change="validateDates()" class="pill-input" :class="errors.pickupDate ? 'has-error' : ''">
                                </div>
                                <template x-if="errors.pickupDate">
                                    <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.pickupDate"></p>
                                </template>
                            </div>

                            <!-- Pickup Time -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Pickup Time *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <select x-model="pickupTime" class="pill-select">
                                        <option value="08:00 AM">08:00 AM</option>
                                        <option value="09:00 AM">09:00 AM</option>
                                        <option value="10:00 AM">10:00 AM</option>
                                        <option value="11:00 AM">11:00 AM</option>
                                        <option value="12:00 PM">12:00 PM</option>
                                        <option value="02:00 PM">02:00 PM</option>
                                        <option value="04:00 PM">04:00 PM</option>
                                        <option value="06:00 PM">06:00 PM</option>
                                        <option value="07:00 PM">07:00 PM</option>
                                        <option value="08:00 PM">08:00 PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Row 4: Drop Date & Drop Time -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Drop Date -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Drop Date *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    <input type="date" x-model="dropDate" @change="validateDates()" class="pill-input" :class="errors.dropDate ? 'has-error' : ''">
                                </div>
                                <template x-if="errors.dropDate">
                                    <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.dropDate"></p>
                                </template>
                            </div>

                            <!-- Drop Time -->
                            <div>
                                <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Drop Time *</label>
                                <div class="icon-input-wrapper">
                                    <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <select x-model="dropTime" class="pill-select">
                                        <option value="08:00 AM">08:00 AM</option>
                                        <option value="09:00 AM">09:00 AM</option>
                                        <option value="10:00 AM">10:00 AM</option>
                                        <option value="12:00 PM">12:00 PM</option>
                                        <option value="02:00 PM">02:00 PM</option>
                                        <option value="04:00 PM">04:00 PM</option>
                                        <option value="06:00 PM">06:00 PM</option>
                                        <option value="07:00 PM">07:00 PM</option>
                                        <option value="08:00 PM">08:00 PM</option>
                                        <option value="10:00 PM">10:00 PM</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Step 1 Footer -->
                <div class="border-t border-[#E3E8F0] pt-6 mt-8 flex items-center justify-between">
                    <a href="{{ $indexUrl }}"
                       class="px-7 h-[48px] rounded-[20px] border border-[#E3E8F0] hover:bg-gray-50 text-[#0B1F4B] font-bold text-sm transition flex items-center gap-2 cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back</span>
                    </a>

                    <button type="button"
                            @click="validateStep1AndProceed()"
                            class="px-8 h-[48px] rounded-[20px] bg-[#FFC21A] hover:bg-[#F5B400] text-[#0B1F4B] font-black text-sm shadow-sm transition flex items-center gap-2 cursor-pointer active:scale-95">
                        <span>Continue</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- STEP 2: CUSTOMER DETAILS                                   -->
            <!-- ========================================================== -->
            <div x-show="currentStep === 2" x-cloak>
                <!-- Step Header -->
                <div class="pb-6 border-b border-[#E3E8F0]">
                    <span class="text-xs font-black uppercase tracking-wider text-[#6B7690] block">STEP 2 OF 3</span>
                    <h2 class="text-2xl sm:text-[32px] font-black text-[#0B1F4B] tracking-tight mt-1">Customer Details</h2>
                    <p class="text-xs sm:text-sm text-[#6B7690] mt-1">Enter the customer details.</p>
                </div>

                <!-- Two Columns Layout: Form Left + Circle Avatar/Upload Right -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 pt-8 items-center">

                    <!-- Left Form (8 cols, max-w 725px) -->
                    <div class="lg:col-span-8 max-w-[725px] space-y-4">

                        <!-- Full Name * -->
                        <div>
                            <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Full Name *</label>
                            <div class="icon-input-wrapper">
                                <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                <input type="text" x-model="customerName" placeholder="Enter a name" class="pill-input" :class="errors.customerName ? 'has-error' : ''">
                            </div>
                            <template x-if="errors.customerName">
                                <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.customerName"></p>
                            </template>
                        </div>

                        <!-- Mobile Number * -->
                        <div>
                            <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Mobile Number *</label>
                            <div class="icon-input-wrapper">
                                <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <div class="absolute left-11 top-1/2 -translate-y-1/2 text-xs font-bold text-[#6B7690] z-10">+91</div>
                                <input type="tel" x-model="customerPhone" @input="formatPhone()" maxlength="10" placeholder="Enter 10-digit phone number" class="pill-input !pl-20" :class="errors.customerPhone ? 'has-error' : ''">
                            </div>
                            <template x-if="errors.customerPhone">
                                <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.customerPhone"></p>
                            </template>
                        </div>

                        <!-- Email Address -->
                        <div>
                            <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Email Address</label>
                            <div class="icon-input-wrapper">
                                <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                <input type="email" x-model="customerEmail" placeholder="Enter email address" class="pill-input">
                            </div>
                        </div>

                        <!-- Conditional: Aadhaar & DL for Without Driver -->
                        <template x-if="driverOption === 'without'">
                            <div class="space-y-4 pt-1">
                                <!-- Blue Info Box -->
                                <div class="p-4 bg-[#EEF7FD] border border-[#BCE1F8] rounded-[16px] flex items-center gap-3 text-xs text-[#0B6FA4] font-semibold">
                                    <svg class="w-5 h-5 text-[#0B6FA4] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <span>For Self-Drive (Without Driver), please provide Aadhaar Card and Driving Licence details.</span>
                                </div>

                                <!-- Aadhaar & DL row -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <!-- Aadhaar Number -->
                                    <div>
                                        <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Aadhaar Card Number</label>
                                        <div class="icon-input-wrapper">
                                            <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            <input type="text" x-model="aadhaarNumber" @input="formatAadhaar()" maxlength="14" placeholder="XXXX XXXX XXXX" class="pill-input font-mono">
                                        </div>
                                    </div>

                                    <!-- DL Number * -->
                                    <div>
                                        <label class="block text-xs font-bold text-[#0B1F4B] mb-1.5">Driving Licence Number *</label>
                                        <div class="icon-input-wrapper">
                                            <svg class="input-leading-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <input type="text" x-model="licenseNumber" @input="formatDl()" maxlength="12" placeholder="XXXX XX XXXX" class="pill-input font-mono uppercase" :class="errors.licenseNumber ? 'has-error' : ''">
                                        </div>
                                        <template x-if="errors.licenseNumber">
                                            <p class="text-[11px] font-bold text-[#DC2626] mt-1" x-text="errors.licenseNumber"></p>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </template>

                    </div>

                    <!-- Right: Big Light-Blue Circle (220px, #EAF2FE) with User Icon & Photo Upload -->
                    <div class="lg:col-span-4 flex flex-col items-center justify-center py-4">
                        <input type="file" x-ref="photoInput" @change="onPhotoSelected($event)" accept="image/jpeg,image/png,image/webp" class="hidden">

                        <div @click="$refs.photoInput.click()"
                             class="relative w-[220px] h-[220px] rounded-full bg-[#EAF2FE] border-2 border-dashed border-[#BCE1F8] hover:border-[#FFC21A] flex flex-col items-center justify-center shadow-inner cursor-pointer transition-all duration-200 group overflow-hidden"
                             title="Click to upload customer photo (optional)">

                            <!-- If Photo selected, show preview -->
                            <template x-if="photoPreview">
                                <img :src="photoPreview" alt="Customer Preview" class="w-full h-full object-cover rounded-full">
                            </template>

                            <!-- Default User Icon if no photo -->
                            <template x-if="!photoPreview">
                                <div class="flex flex-col items-center justify-center text-center p-4">
                                    <svg class="w-24 h-24 text-[#60A5FA] group-hover:scale-105 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    <span class="text-[11px] font-bold text-[#0B6FA4] mt-1 opacity-80 group-hover:opacity-100">Upload Photo</span>
                                </div>
                            </template>

                            <!-- Small Green Check Badge bottom right -->
                            <div class="absolute bottom-2 right-2 w-10 h-10 rounded-full bg-[#10B981] text-white flex items-center justify-center shadow-md border-2 border-white">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            </div>
                        </div>
                        <span class="text-[11px] text-[#6B7690] mt-2 font-medium">Customer photo (optional, max 2MB)</span>
                    </div>

                </div>

                <!-- Step 2 Footer -->
                <div class="border-t border-[#E3E8F0] pt-6 mt-8 flex items-center justify-between">
                    <button type="button"
                            @click="goToStep(1)"
                            class="px-7 h-[48px] rounded-[20px] border border-[#E3E8F0] hover:bg-gray-50 text-[#0B1F4B] font-bold text-sm transition flex items-center gap-2 cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back</span>
                    </button>

                    <button type="button"
                            @click="validateStep2AndProceed()"
                            class="px-8 h-[48px] rounded-[20px] bg-[#FFC21A] hover:bg-[#F5B400] text-[#0B1F4B] font-black text-sm shadow-sm transition flex items-center gap-2 cursor-pointer active:scale-95">
                        <span>Continue</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </div>

            <!-- ========================================================== -->
            <!-- STEP 3: REVIEW & CONFIRM BOOKING                           -->
            <!-- ========================================================== -->
            <div x-show="currentStep === 3" x-cloak>
                <!-- Step Header -->
                <div class="pb-6 border-b border-[#E3E8F0]">
                    <span class="text-xs font-black uppercase tracking-wider text-[#6B7690] block">STEP 3 OF 3</span>
                    <h2 class="text-2xl sm:text-[32px] font-black text-[#0B1F4B] tracking-tight mt-1">Review &amp; Confirm Booking</h2>
                    <p class="text-xs sm:text-sm text-[#6B7690] mt-1">Review the booking details before confirming.</p>
                </div>

                <!-- Two Rows of Two Cards Layout -->
                <div class="space-y-6 pt-8">

                    <!-- Row 1: RIDE DETAILS & CUSTOMER INFO -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- CARD 1: RIDE DETAILS -->
                        <div class="bg-[#F8FAFC] border border-[#E3E8F0] rounded-[24px] p-6 space-y-4">
                            <h3 class="text-[13px] font-black uppercase tracking-wider text-[#0B1F4B] flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#FF6A00]"></span>
                                <span>RIDE DETAILS</span>
                            </h3>

                            <div class="flex items-center gap-3.5 pt-1">
                                <div class="w-16 h-12 rounded-xl bg-white p-1 border border-[#E3E8F0] flex items-center justify-center shrink-0">
                                    <img :src="currentVehicle.image" :alt="currentVehicle.name" class="max-h-full max-w-full object-contain">
                                </div>
                                <div>
                                    <h4 class="text-base font-black text-[#0B1F4B]" x-text="currentVehicle.name"></h4>
                                    <p class="text-xs font-bold text-[#6B7690] capitalize" x-text="currentVehicle.type"></p>
                                </div>
                            </div>

                            <div class="space-y-2 text-xs text-[#6B7690] pt-2 border-t border-[#E3E8F0]">
                                <div class="flex items-start justify-between">
                                    <span class="font-semibold">Pickup:</span>
                                    <span class="font-bold text-[#0B1F4B] text-right" x-text="pickupCity + ' - ' + pickupLocation"></span>
                                </div>
                                <div class="flex items-start justify-between">
                                    <span class="font-semibold">Drop:</span>
                                    <span class="font-bold text-[#0B1F4B] text-right" x-text="(driverOption === 'with' ? dropCity : pickupCity) + ' - ' + (driverOption === 'with' ? dropLocation : pickupLocation)"></span>
                                </div>
                                <div class="flex items-start justify-between">
                                    <span class="font-semibold">Pickup Time:</span>
                                    <span class="font-bold text-[#0B1F4B] text-right" x-text="formatDisplayDate(pickupDate) + ', ' + pickupTime"></span>
                                </div>
                                <div class="flex items-start justify-between">
                                    <span class="font-semibold">Drop Time:</span>
                                    <span class="font-bold text-[#0B1F4B] text-right" x-text="formatDisplayDate(dropDate) + ', ' + dropTime"></span>
                                </div>
                                <div class="flex items-start justify-between">
                                    <span class="font-semibold">Driver Option:</span>
                                    <span class="font-extrabold text-[#0B1F4B] text-right" x-text="driverOption === 'with' ? 'With Driver' : 'Without Driver (Self Drive)'"></span>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 2: CUSTOMER INFO -->
                        <div class="bg-[#F8FAFC] border border-[#E3E8F0] rounded-[24px] p-6 space-y-4">
                            <h3 class="text-[13px] font-black uppercase tracking-wider text-[#0B1F4B] flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#FF6A00]"></span>
                                <span>CUSTOMER INFO</span>
                            </h3>

                            <div class="space-y-3 pt-2 text-xs text-[#6B7690]">
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    <span class="text-sm font-black text-[#0B1F4B]" x-text="customerName"></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    <span class="font-bold text-[#0B1F4B]">+91 <span x-text="customerPhone"></span></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    <span class="font-semibold text-[#0B1F4B]" x-text="customerEmail || 'No email provided'"></span>
                                </div>
                                <template x-if="driverOption === 'without'">
                                    <div class="space-y-2 pt-2 border-t border-[#E3E8F0]">
                                        <div class="flex items-center gap-3">
                                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                            <span class="font-bold text-[#0B1F4B]">Aadhaar: <span x-text="aadhaarNumber || 'Not provided'"></span></span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <svg class="w-4 h-4 text-[#94A3B8] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                            <span class="font-bold text-[#0B1F4B]">DL: <span class="uppercase" x-text="licenseNumber"></span></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>

                    <!-- Row 2: PRICE BREAKDOWN & PAYMENT -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- CARD 3: PRICE BREAKDOWN -->
                        <div class="bg-[#F8FAFC] border border-[#E3E8F0] rounded-[24px] p-6 space-y-3.5">
                            <h3 class="text-[13px] font-black uppercase tracking-wider text-[#0B1F4B] flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#FF6A00]"></span>
                                <span>PRICE BREAKDOWN</span>
                            </h3>

                            <div class="space-y-2.5 text-xs text-[#6B7690] pt-2">
                                <div class="flex items-center justify-between">
                                    <span>Vehicle Rent (<span x-text="calcDays"></span> <span x-text="calcDays > 1 ? 'Days' : 'Day'"></span>)</span>
                                    <span class="font-bold text-[#0B1F4B]">₹<span x-text="Number(calcBaseRent).toLocaleString('en-IN')"></span></span>
                                </div>
                                <template x-if="driverOption === 'with'">
                                    <div class="flex items-center justify-between">
                                        <span>Driver charges (<span x-text="calcDays"></span> Days @ ₹500)</span>
                                        <span class="font-bold text-[#0B1F4B]">₹<span x-text="Number(calcDriverCharge).toLocaleString('en-IN')"></span></span>
                                    </div>
                                </template>
                                <div class="flex items-center justify-between">
                                    <span>GST (5%)</span>
                                    <span class="font-bold text-[#0B1F4B]">₹<span x-text="Number(calcGst).toLocaleString('en-IN')"></span></span>
                                </div>
                                <div class="border-t border-[#E3E8F0] pt-3 flex items-baseline justify-between">
                                    <span class="font-black text-[#0B1F4B] text-sm">Total Amount</span>
                                    <span class="text-[28px] font-black text-[#FF6A00]">
                                        ₹<span x-text="Number(calcTotal).toLocaleString('en-IN')"></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- CARD 4: PAYMENT -->
                        <div class="bg-[#F8FAFC] border border-[#E3E8F0] rounded-[24px] p-6 space-y-4">
                            <h3 class="text-[13px] font-black uppercase tracking-wider text-[#0B1F4B] flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#FF6A00]"></span>
                                <span>PAYMENT</span>
                            </h3>

                            <!-- Payment Method Radios Cards -->
                            <div class="space-y-2 pt-1">
                                <!-- UPI Card -->
                                <div @click="paymentMethod = 'UPI'"
                                     class="payment-option-card"
                                     :class="paymentMethod === 'UPI' ? 'selected' : ''">
                                    <div class="flex items-center gap-3">
                                        <span class="driver-radio-circle" :class="paymentMethod === 'UPI' ? 'checked' : ''"></span>
                                        <span class="text-xs font-extrabold text-[#0B1F4B]">UPI</span>
                                    </div>
                                    <span class="text-[10px] font-extrabold px-2.5 py-0.5 bg-[#DCFCE7] text-[#15803D] rounded-full">Instant</span>
                                </div>

                                <!-- Net Banking Card -->
                                <div @click="paymentMethod = 'Net Banking'"
                                     class="payment-option-card"
                                     :class="paymentMethod === 'Net Banking' ? 'selected' : ''">
                                    <div class="flex items-center gap-3">
                                        <span class="driver-radio-circle" :class="paymentMethod === 'Net Banking' ? 'checked' : ''"></span>
                                        <span class="text-xs font-extrabold text-[#0B1F4B]">Net Banking</span>
                                    </div>
                                </div>

                                <!-- COD Card -->
                                <div @click="paymentMethod = 'COD'"
                                     class="payment-option-card"
                                     :class="paymentMethod === 'COD' ? 'selected' : ''">
                                    <div class="flex items-center gap-3">
                                        <span class="driver-radio-circle" :class="paymentMethod === 'COD' ? 'checked' : ''"></span>
                                        <span class="text-xs font-extrabold text-[#0B1F4B]">COD (Pay on Pickup)</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Optional UPI Ref Input -->
                            <div x-show="paymentMethod === 'UPI'" class="pt-1">
                                <label class="block text-[11px] font-bold text-[#0B1F4B] mb-1">UPI ID / Transaction Ref No.</label>
                                <input type="text" x-model="paymentReference" placeholder="e.g. UPI-REF-987412" class="pill-input !h-[46px] !text-xs">
                            </div>

                            <!-- Payment Status & Booking Status -->
                            <div class="grid grid-cols-2 gap-3 pt-2 border-t border-[#E3E8F0]">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#0B1F4B] mb-1">Payment Status</label>
                                    <select x-model="paymentStatus" class="pill-select !h-[46px] !text-xs !py-1">
                                        <option value="Paid">Paid</option>
                                        <option value="Pending">Pending</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-[#0B1F4B] mb-1">Booking Status</label>
                                    <select x-model="bookingStatus" class="pill-select !h-[46px] !text-xs !py-1">
                                        <option value="confirmed">Confirmed</option>
                                        <option value="pending">Pending</option>
                                    </select>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

                <!-- Step 3 Footer -->
                <div class="border-t border-[#E3E8F0] pt-6 mt-8 flex flex-col sm:flex-row items-center gap-4">
                    <button type="button"
                            @click="goToStep(2)"
                            :disabled="isSubmitting"
                            class="w-full sm:w-auto px-7 h-[52px] rounded-[20px] border border-[#E3E8F0] hover:bg-gray-50 text-[#0B1F4B] font-bold text-sm transition flex items-center justify-center gap-2 cursor-pointer shadow-2xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back</span>
                    </button>

                    <button type="button"
                            @click="submitBooking()"
                            :disabled="isSubmitting"
                            class="flex-1 w-full h-[52px] rounded-[20px] bg-[#FFC21A] hover:bg-[#F5B400] text-[#0B1F4B] font-black text-base shadow-md transition active:scale-[0.99] cursor-pointer flex items-center justify-center gap-2">
                        <template x-if="isSubmitting">
                            <div class="flex items-center gap-2.5">
                                <div class="w-5 h-5 border-2 border-[#0B1F4B] border-t-transparent rounded-full animate-spin"></div>
                                <span>Saving...</span>
                            </div>
                        </template>
                        <template x-if="!isSubmitting">
                            <span>Confirm &amp; Create Booking</span>
                        </template>
                    </button>
                </div>
            </div>

        </div>

    </div>

    <!-- Success Toast Notification -->
    <template x-if="showSuccessToast">
        <div class="toast-success-card">
            <div class="w-8 h-8 rounded-full bg-[#DCFCE7] text-[#15803D] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            <div>
                <p class="text-sm font-black text-[#0B1F4B]">Booking created</p>
                <p class="text-xs text-[#6B7690]">Redirecting to Bookings management...</p>
            </div>
        </div>
    </template>

</div>

<script>
function customerBookingWizard(config) {
    return {
        currentStep: 1,
        indexUrl: config.indexUrl,
        storeUrl: config.storeUrl,
        vehicles: config.vehicles || [],
        cities: config.cities || [],
        selectedVehicleId: config.defaultVehicleId,
        driverOption: 'without', // 'without' | 'with'

        pickupCity: 'Ahmedabad',
        pickupLocation: 'SG Highway',
        dropCity: 'Ahmedabad',
        dropLocation: 'SG Highway',

        pickupDate: config.defaultPickupDate,
        pickupTime: '10:00 AM',
        dropDate: config.defaultDropDate,
        dropTime: '07:00 PM',

        // Step 2 Customer fields
        customerName: '',
        customerPhone: '',
        customerEmail: '',
        aadhaarNumber: '',
        licenseNumber: '',
        photoFile: null,
        photoPreview: null,

        // Step 3 Payment & Status fields
        paymentMethod: 'UPI',
        paymentReference: '',
        paymentStatus: 'Paid',
        bookingStatus: 'confirmed',

        // State tracking
        errors: {},
        isSubmitting: false,
        showSuccessToast: false,

        init() {
            this.onPickupCityChange();
            this.validateDates();
        },

        get currentVehicle() {
            const v = this.vehicles.find(item => String(item.id) === String(this.selectedVehicleId));
            return v || (this.vehicles.length > 0 ? this.vehicles[0] : { name: 'No Vehicle', type: 'Car', price_per_day: 0, image: '' });
        },

        get pickupLocations() {
            const found = this.cities.find(c => c.name === this.pickupCity);
            return found ? found.locations : ['SG Highway', 'Bodakdev Hub', 'Airport Terminal'];
        },

        get dropLocations() {
            const found = this.cities.find(c => c.name === this.dropCity);
            return found ? found.locations : ['SG Highway', 'Bodakdev Hub', 'Airport Terminal'];
        },

        get calcDays() {
            try {
                if (!this.pickupDate || !this.dropDate) return 1;
                const p = new Date(this.pickupDate);
                const d = new Date(this.dropDate);
                const diffTime = d - p;
                const diffDays = Math.round(diffTime / (1000 * 60 * 60 * 24));
                return diffDays > 0 ? diffDays : 1;
            } catch (e) {
                return 1;
            }
        },

        get calcBaseRent() {
            const daily = Number(this.currentVehicle.price_per_day) || 0;
            return this.calcDays * daily;
        },

        get calcDriverCharge() {
            if (this.driverOption === 'with') {
                return this.calcDays * 500;
            }
            return 0;
        },

        get calcGst() {
            const sub = this.calcBaseRent + this.calcDriverCharge;
            return Math.round(sub * 0.05);
        },

        get calcTotal() {
            return this.calcBaseRent + this.calcDriverCharge + this.calcGst;
        },

        setDriverOption(opt) {
            this.driverOption = opt;
            if (opt === 'without') {
                this.dropCity = this.pickupCity;
                this.dropLocation = this.pickupLocation;
            }
        },

        onVehicleChange() {
            delete this.errors.vehicle;
        },

        onPickupCityChange() {
            const locs = this.pickupLocations;
            if (locs.length > 0 && !locs.includes(this.pickupLocation)) {
                this.pickupLocation = locs[0];
            }
            if (this.driverOption === 'without') {
                this.dropCity = this.pickupCity;
                this.dropLocation = this.pickupLocation;
            }
        },

        onDropCityChange() {
            const locs = this.dropLocations;
            if (locs.length > 0 && !locs.includes(this.dropLocation)) {
                this.dropLocation = locs[0];
            }
        },

        validateDates() {
            delete this.errors.pickupDate;
            delete this.errors.dropDate;
            if (!this.pickupDate) {
                this.errors.pickupDate = 'Pickup date is required';
            }
            if (!this.dropDate) {
                this.errors.dropDate = 'Drop date is required';
            }
            if (this.pickupDate && this.dropDate && this.dropDate < this.pickupDate) {
                this.errors.dropDate = 'Drop date must be on or after pickup date';
                return false;
            }
            return true;
        },

        formatPhone() {
            this.customerPhone = this.customerPhone.replace(/[^0-9]/g, '').slice(0, 10);
            delete this.errors.customerPhone;
        },

        formatAadhaar() {
            let digits = this.aadhaarNumber.replace(/[^0-9]/g, '').slice(0, 12);
            let formatted = '';
            for (let i = 0; i < digits.length; i += 4) {
                if (i > 0) formatted += ' ';
                formatted += digits.slice(i, i + 4);
            }
            this.aadhaarNumber = formatted;
        },

        formatDl() {
            let raw = this.licenseNumber.replace(/[^a-zA-Z0-9]/g, '').toUpperCase().slice(0, 10);
            let formatted = '';
            if (raw.length > 6) {
                formatted = raw.slice(0, 4) + ' ' + raw.slice(4, 6) + ' ' + raw.slice(6, 10);
            } else if (raw.length > 4) {
                formatted = raw.slice(0, 4) + ' ' + raw.slice(4, 6);
            } else {
                formatted = raw;
            }
            this.licenseNumber = formatted;
            delete this.errors.licenseNumber;
        },

        onPhotoSelected(e) {
            const file = e.target.files[0];
            if (!file) return;
            if (file.size > 2 * 1024 * 1024) {
                alert('Customer photo must be under 2 MB.');
                return;
            }
            this.photoFile = file;
            this.photoPreview = URL.createObjectURL(file);
        },

        formatDisplayDate(dStr) {
            if (!dStr) return '';
            const [y, m, d] = dStr.split('-');
            return d + '/' + m + '/' + y;
        },

        goToStep(step) {
            if (step < this.currentStep) {
                this.currentStep = step;
                return;
            }
            if (step === 2) {
                this.validateStep1AndProceed();
            } else if (step === 3) {
                if (this.validateStep1()) {
                    this.validateStep2AndProceed();
                }
            }
        },

        validateStep1() {
            this.errors = {};
            if (!this.selectedVehicleId || this.vehicles.length === 0) {
                this.errors.vehicle = 'Please select a vehicle.';
            }
            if (!this.pickupCity) this.errors.pickupCity = 'Pickup city is required.';
            if (!this.pickupLocation) this.errors.pickupLocation = 'Pickup location is required.';
            if (this.driverOption === 'with') {
                if (!this.dropCity) this.errors.dropCity = 'Drop city is required.';
                if (!this.dropLocation) this.errors.dropLocation = 'Drop location is required.';
            }
            if (!this.validateDates()) return false;
            return Object.keys(this.errors).length === 0;
        },

        validateStep1AndProceed() {
            if (this.validateStep1()) {
                this.currentStep = 2;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        validateStep2() {
            this.errors = {};
            if (!this.customerName.trim()) {
                this.errors.customerName = 'Please enter customer full name.';
            }
            const cleanPhone = this.customerPhone.replace(/[^0-9]/g, '');
            if (cleanPhone.length !== 10) {
                this.errors.customerPhone = 'Mobile number must be exactly 10 digits.';
            }
            if (this.driverOption === 'without') {
                const cleanDl = this.licenseNumber.replace(/\s+/g, '');
                if (cleanDl.length < 6) {
                    this.errors.licenseNumber = 'Valid Driving Licence number is required for self-drive.';
                }
            }
            return Object.keys(this.errors).length === 0;
        },

        validateStep2AndProceed() {
            if (this.validateStep2()) {
                this.currentStep = 3;
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        },

        async submitBooking() {
            if (this.isSubmitting) return;
            this.isSubmitting = true;

            const cleanPhone = this.customerPhone.replace(/[^0-9]/g, '');
            const cleanDl = this.driverOption === 'without' ? this.licenseNumber.replace(/\s+/g, '') : '';
            const cleanAadhaar = this.driverOption === 'without' ? this.aadhaarNumber.replace(/\s+/g, '') : '';

            const formData = new FormData();
            formData.append('_token', config.csrfToken);
            formData.append('vehicle_id', this.selectedVehicleId);
            formData.append('driver_option', this.driverOption);
            formData.append('with_driver', this.driverOption === 'with' ? '1' : '0');
            formData.append('pickup_city', this.pickupCity);
            formData.append('pickup_location', this.pickupLocation);
            formData.append('drop_city', this.driverOption === 'with' ? this.dropCity : this.pickupCity);
            formData.append('drop_location', this.driverOption === 'with' ? this.dropLocation : this.pickupLocation);
            formData.append('pickup_date', this.pickupDate);
            formData.append('pickup_time', this.pickupTime);
            formData.append('drop_date', this.dropDate);
            formData.append('drop_time', this.dropTime);
            formData.append('permitted_km', 'Unlimited Km');
            formData.append('customer_name', this.customerName.trim());
            formData.append('customer_phone', cleanPhone);
            formData.append('customer_email', this.customerEmail.trim());
            formData.append('license_number', cleanDl);
            formData.append('aadhar_number', cleanAadhaar);
            formData.append('aadhaar_number', cleanAadhaar);
            formData.append('payment_method', this.paymentMethod);
            formData.append('payment_reference', this.paymentReference);
            formData.append('payment_status', this.paymentStatus);
            formData.append('status', this.bookingStatus);
            formData.append('total_price', this.calcTotal);
            formData.append('booking_source', 'offline');

            if (this.photoFile) {
                formData.append('customer_photo', this.photoFile);
            }

            try {
                const response = await fetch(config.storeUrl, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    this.showSuccessToast = true;
                    setTimeout(() => {
                        window.location.href = data.redirect || config.indexUrl;
                    }, 1200);
                } else {
                    const msg = (data.errors ? Object.values(data.errors).flat().join('\n') : (data.message || 'Failed to create booking'));
                    alert(msg);
                    this.isSubmitting = false;
                }
            } catch (err) {
                console.error(err);
                alert('An unexpected error occurred. Please retry.');
                this.isSubmitting = false;
            }
        }
    };
}
</script>
