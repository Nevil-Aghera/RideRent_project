@extends('user_admin.layouts.app')

@section('title', 'User Admin Profile')
@section('header_title', 'My Profile')

@section('content')
<div class="space-y-6 max-w-2xl">

    <!-- Header Section -->
    <div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
            Administrator Profile
        </h1>
        <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
            Manage your administrative credentials and personal details.
        </p>
    </div>

    <!-- Profile Form in White Theme -->
    <div class="bg-white rounded-2xl border border-gray-100 p-6 shadow-xs">
        <form action="{{ route('user-admin.profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Assigned City</label>
                <input type="text" name="city" value="{{ old('city', $user->city) }}"
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
            </div>

            <div class="pt-4 border-t border-gray-100">
                <span class="text-xs font-bold text-gray-700 block mb-3">Change Password (Leave blank to keep current)</span>
                <div class="space-y-3">
                    <div>
                        <label class="block text-[11px] font-semibold text-gray-400 mb-1">Current Password</label>
                        <input type="password" name="current_password"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-400 mb-1">New Password</label>
                            <input type="password" name="new_password"
                                   class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-gray-400 mb-1">Confirm New Password</label>
                            <input type="password" name="new_password_confirmation"
                                   class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:bg-white focus:border-[#FFC21A]">
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-4 flex items-center justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] font-extrabold text-xs transition shadow-xs cursor-pointer">
                    Update Profile
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
