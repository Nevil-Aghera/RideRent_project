@extends('admin.layouts.app')

@section('title', 'Edit User #' . $user->id)
@section('header_title', 'Edit User Profile')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Edit User Profile</h1>
            <p class="text-xs text-gray-500 mt-1">Update profile details, permissions, or access control for {{ $user->name }}</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
            &larr; Back to Users
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs">
        <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Full Name *</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Email Address *</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
            </div>

            <!-- Phone -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Phone Number</label>
                <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="+91 98765 43210"
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
            </div>

            <!-- Role -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Account Role *</label>
                @if($user->id === auth()->id())
                    <input type="text" value="admin" disabled 
                           class="w-full bg-gray-100 border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-gray-500 cursor-not-allowed">
                    <input type="hidden" name="role" value="admin">
                    <p class="text-[11px] text-gray-400 mt-1">You cannot modify your own administrative role.</p>
                @else
                    <select name="role" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                        <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Customer</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                @endif
            </div>

            <!-- New Password (Optional) -->
            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">Change Password (leave blank to keep current)</label>
                <input type="password" name="password" placeholder="••••••••"
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
            </div>

            <!-- Block status -->
            @if($user->id !== auth()->id())
                <div class="pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-bold text-rose-600">
                        <input type="checkbox" name="is_blocked" value="1" {{ old('is_blocked', $user->is_blocked) ? 'checked' : '' }}
                               class="w-4 h-4 rounded text-rose-600 focus:ring-rose-500">
                        <span>Block this user from logging into the platform</span>
                    </label>
                </div>
            @endif

            <!-- Submit -->
            <div class="flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.users.index') }}" 
                   class="px-5 py-2.5 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-[#FDBB2D] hover:bg-amber-400 text-[#0F1E3A] font-extrabold text-xs rounded-xl shadow-xs transition">
                    Update User
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
