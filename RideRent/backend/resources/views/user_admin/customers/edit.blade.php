@extends('user_admin.layouts.app')

@section('title', 'Edit Customer — ' . $customer->name)

@section('content')
<div class="space-y-6 max-w-2xl">

    <div>
        <a href="{{ route('user-admin.customers.index') }}" class="text-xs font-bold text-[#0070F3] hover:underline flex items-center gap-1">
            &larr; Back to Customers
        </a>
        <h1 class="text-2xl font-black text-white mt-1">Edit Customer Profile</h1>
        <p class="text-xs text-gray-400">Update account credentials and account status</p>
    </div>

    <div class="bg-[#0B1A38] rounded-2xl border border-white/5 p-6 shadow-xl">
        <form action="{{ route('user-admin.customers.update', $customer->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1">Customer Full Name</label>
                <input type="text" name="name" value="{{ old('name', $customer->name) }}" required
                       class="w-full bg-[#050E1F] border border-white/10 rounded-xl px-3.5 py-2 text-xs font-semibold text-white focus:outline-none focus:border-[#0070F3]">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $customer->email) }}" required
                           class="w-full bg-[#050E1F] border border-white/10 rounded-xl px-3.5 py-2 text-xs font-semibold text-white focus:outline-none focus:border-[#0070F3]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-300 mb-1">Mobile Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}"
                           class="w-full bg-[#050E1F] border border-white/10 rounded-xl px-3.5 py-2 text-xs font-semibold text-white focus:outline-none focus:border-[#0070F3]">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-300 mb-1">City</label>
                <input type="text" name="city" value="{{ old('city', $customer->city) }}"
                       class="w-full bg-[#050E1F] border border-white/10 rounded-xl px-3.5 py-2 text-xs font-semibold text-white focus:outline-none focus:border-[#0070F3]">
            </div>

            <div class="pt-3 border-t border-white/5">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_blocked" value="1" {{ $customer->is_blocked ? 'checked' : '' }}
                           class="rounded border-white/20 bg-[#050E1F] text-rose-600 focus:ring-rose-500">
                    <span class="text-xs font-bold text-rose-400">Block Customer Account (Prevents login and booking)</span>
                </label>
            </div>

            <div class="pt-4 flex items-center justify-end gap-3">
                <a href="{{ route('user-admin.customers.index') }}" class="px-4 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-gray-300 font-bold text-xs transition">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#0070F3] hover:bg-blue-600 text-white font-bold text-xs transition shadow-md cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
