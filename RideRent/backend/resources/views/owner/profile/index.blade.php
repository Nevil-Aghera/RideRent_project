@extends('owner.layouts.app')

@section('title', 'User Profile')
@section('header_title', 'My Profile')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">User Profile &amp; Settings</h1>
            <p class="text-xs text-gray-500 mt-1">Manage contact details, primary hub city, and password</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs">
        <form action="{{ route('user.profile.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">USER NAME *</label>
                    <input type="text" name="name" value="{{ old('name', $owner->name ?? $user->name) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">EMAIL ADDRESS (LOGIN ID)</label>
                    <input type="email" value="{{ $user->email }}" disabled
                           class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-500 cursor-not-allowed">
                    <p class="text-[10px] text-gray-400 mt-1">Contact Super Admin to modify email address</p>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">PHONE NUMBER *</label>
                    <input type="text" name="phone" value="{{ old('phone', $owner->phone ?? $user->phone) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">PRIMARY HUB CITY *</label>
                    <input type="text" name="city" value="{{ old('city', $owner->city ?? $user->city) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">GARAGE / OFFICE ADDRESS</label>
                    <textarea name="address" rows="2" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">{{ old('address', $owner->address ?? '') }}</textarea>
                </div>

                <!-- Password change -->
                <div class="sm:col-span-2 pt-4 border-t border-gray-100">
                    <h3 class="text-xs font-bold uppercase text-gray-400 tracking-wider mb-3">Change Password (Optional)</h3>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">CURRENT PASSWORD</label>
                    <input type="password" name="current_password" placeholder="Required only if changing password"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    @error('current_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">NEW PASSWORD</label>
                    <input type="password" name="new_password" placeholder="Minimum 6 characters"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    @error('new_password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">CONFIRM NEW PASSWORD</label>
                    <input type="password" name="new_password_confirmation" placeholder="Repeat new password"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                </div>

            </div>

            <div class="pt-4 border-t border-gray-100 flex items-center justify-end">
                <button type="submit" class="px-6 py-2.5 bg-[#FFC21A] hover:bg-amber-400 text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition cursor-pointer">
                    Save Profile Changes
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
