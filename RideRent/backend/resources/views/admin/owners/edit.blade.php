@extends('admin.layouts.app')

@section('title', 'Edit Owner - ' . $owner->name)
@section('header_title', 'Edit Owner Account')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Top Header -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Edit Owner: {{ $owner->name }}</h1>
            <p class="text-xs text-gray-500 mt-1">Update profile information, primary hub city, or reset login password</p>
        </div>
        <a href="{{ route('super-admin.owners.show', $owner) }}" 
           class="inline-flex items-center gap-1.5 px-4 py-2 bg-white hover:bg-gray-100 text-gray-700 text-xs font-bold rounded-xl border border-gray-200 transition shadow-2xs">
            <span>&larr;</span>
            <span>Back to Owner Details</span>
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs">
        <form action="{{ route('super-admin.owners.update', $owner) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                
                <!-- Owner Name -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">OWNER / COMPANY NAME *</label>
                    <input type="text" name="name" value="{{ old('name', $owner->name) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    @error('name') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">EMAIL ADDRESS (LOGIN ID) *</label>
                    <input type="email" name="email" value="{{ old('email', $owner->email) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    @error('email') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">MOBILE NUMBER *</label>
                    <input type="text" name="phone" value="{{ old('phone', $owner->phone) }}" required
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    @error('phone') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- City -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">PRIMARY CITY *</label>
                    <select name="city" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                        @foreach($cities as $c)
                            <option value="{{ $c }}" {{ old('city', $owner->city) == $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                    @error('city') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Password (Optional) -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">NEW PASSWORD (LEAVE BLANK TO KEEP)</label>
                    <input type="password" name="password" placeholder="Leave empty to keep unchanged"
                           class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] placeholder:text-gray-400 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    @error('password') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">ACCOUNT STATUS *</label>
                    <select name="status" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                        <option value="active" {{ old('status', $owner->status) == 'active' ? 'selected' : '' }}>Active (Operational)</option>
                        <option value="inactive" {{ old('status', $owner->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="blocked" {{ old('status', $owner->status) == 'blocked' ? 'selected' : '' }}>Blocked</option>
                    </select>
                    @error('status') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>

                <!-- Address -->
                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold uppercase text-gray-500 mb-1.5">OFFICE / GARAGE ADDRESS</label>
                    <textarea name="address" rows="3" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">{{ old('address', $owner->address) }}</textarea>
                    @error('address') <p class="text-xs text-red-500 mt-1 font-medium">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Submit -->
            <div class="pt-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('super-admin.owners.show', $owner) }}" 
                   class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-[#FFC21A] hover:bg-amber-400 text-[#0B1B3A] font-extrabold text-xs rounded-xl shadow-xs transition cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
