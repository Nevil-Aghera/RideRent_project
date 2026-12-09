@extends('admin.layouts.app')

@section('title', 'System Settings')
@section('header_title', 'Rental Policies & Configuration')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-black text-[#0F1E3A]">System Rental Parameters</h1>
        <p class="text-xs text-gray-500 mt-1">Configure minimum booking durations, security deposit criteria, late-return multipliers, and support channels</p>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf

            <!-- Section 1: Rental Pricing Rules -->
            <div>
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#0F1E3A] mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#FDBB2D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Rental Calculation Policies</span>
                </h3>

                <div class="space-y-4">
                    
                    <!-- Minimum Hours -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Minimum Booking Duration (Hours) *</label>
                        <input type="number" 
                               name="min_booking_hours" 
                               value="{{ old('min_booking_hours', $settings['min_booking_hours']) }}" 
                               required 
                               min="1" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        <p class="text-[11px] text-gray-400 mt-1">Minimum hours required for a reservation to be confirmed by the booking engine.</p>
                    </div>

                    <!-- Security Deposit -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Standard Refundable Security Deposit (₹) *</label>
                        <input type="number" 
                               step="0.01" 
                               name="security_deposit" 
                               value="{{ old('security_deposit', $settings['security_deposit']) }}" 
                               required 
                               min="0" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        <p class="text-[11px] text-gray-400 mt-1">Held during the rental duration and refunded upon inspection of vehicle condition.</p>
                    </div>

                    <!-- Late Fee Multiplier -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Late Return Penalty Multiplier (e.g. 1.5x) *</label>
                        <input type="number" 
                               step="0.1" 
                               name="late_fee_multiplier" 
                               value="{{ old('late_fee_multiplier', $settings['late_fee_multiplier']) }}" 
                               required 
                               min="1" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        <p class="text-[11px] text-gray-400 mt-1">Applied to standard hourly vehicle rate for each extra hour beyond dropoff time.</p>
                    </div>

                    <!-- Currency Symbol -->
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Currency Display Symbol *</label>
                        <input type="text" 
                               name="currency_symbol" 
                               value="{{ old('currency_symbol', $settings['currency_symbol']) }}" 
                               required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    </div>

                </div>
            </div>

            <!-- Section 2: Support Channels -->
            <div class="pt-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-[#0F1E3A] mb-4 pb-2 border-b border-gray-100 flex items-center gap-2">
                    <svg class="w-4 h-4 text-[#FDBB2D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <span>Emergency &amp; Customer Support</span>
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Helpline Phone *</label>
                        <input type="text" 
                               name="support_phone" 
                               value="{{ old('support_phone', $settings['support_phone']) }}" 
                               required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Support Email *</label>
                        <input type="email" 
                               name="support_email" 
                               value="{{ old('support_email', $settings['support_email']) }}" 
                               required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-end pt-6 border-t border-gray-100">
                <button type="submit" 
                        class="px-6 py-2.5 bg-[#FDBB2D] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-xs rounded-xl shadow-xs transition">
                    Save System Settings
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
