@extends('admin.layouts.app')

@section('title', 'Edit User Admin — ' . $userAdmin->name)

@section('content')
<div class="space-y-6 max-w-3xl">

    <div>
        <a href="{{ route('admin.user-admins.index') }}" class="text-xs font-bold text-gray-500 hover:text-[#0B1B3A]">
            &larr; Back to User Admins
        </a>
        <h1 class="text-xl font-extrabold text-[#0B1B3A] mt-1">Edit User Admin &amp; Permissions</h1>
        <p class="text-xs text-gray-500">Update account credentials and module authorization matrix</p>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm">
        <form action="{{ route('admin.user-admins.update', $userAdmin->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Account Info -->
            <div class="space-y-4">
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1B3A] border-b border-gray-100 pb-2">
                    1. Account Credentials &amp; Profile
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Full Name *</label>
                        <input type="text" name="name" value="{{ old('name', $userAdmin->name) }}" required
                               class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-[#FF9E0C]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Email Address *</label>
                        <input type="email" name="email" value="{{ old('email', $userAdmin->email) }}" required
                               class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-[#FF9E0C]">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Phone Number</label>
                        <input type="text" name="phone" value="{{ old('phone', $userAdmin->phone) }}"
                               class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-[#FF9E0C]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Assigned City Hub</label>
                        <input type="text" name="city" value="{{ old('city', $userAdmin->city) }}"
                               class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-[#FF9E0C]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Account Status</label>
                        <select name="status" class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-[#FF9E0C]">
                            <option value="active" {{ $userAdmin->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="disabled" {{ $userAdmin->status === 'disabled' ? 'selected' : '' }}>Disabled</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1">Reset Password (leave blank to keep)</label>
                        <input type="password" name="password"
                               class="w-full px-3.5 py-2 text-xs rounded-lg border border-gray-200 focus:outline-none focus:border-[#FF9E0C]"
                               placeholder="New password">
                    </div>
                    <div class="flex items-center pt-6">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_blocked" value="1" {{ $userAdmin->is_blocked ? 'checked' : '' }}
                                   class="rounded border-gray-300 text-rose-600 focus:ring-rose-500">
                            <span class="text-xs font-bold text-rose-700">Block Access to Portal</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Section 2: Module Permissions -->
            <div class="space-y-4">
                <div class="border-b border-gray-100 pb-2">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#0B1B3A]">
                        2. Role-Based Module Permissions
                    </h3>
                    <p class="text-[11px] text-gray-400">Manage permissions for each module</p>
                </div>

                <div class="border border-gray-200 rounded-xl overflow-hidden text-xs">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50 text-gray-700 font-bold border-b border-gray-200">
                            <tr>
                                <th class="px-4 py-2.5">Module</th>
                                <th class="px-4 py-2.5 text-center">View</th>
                                <th class="px-4 py-2.5 text-center">Add / Create</th>
                                <th class="px-4 py-2.5 text-center">Edit / Manage</th>
                                <th class="px-4 py-2.5 text-center">Delete</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($modules as $key => $label)
                                @php
                                    $p = $currentPermissions->get($key);
                                @endphp
                                <tr class="hover:bg-gray-50/50">
                                    <td class="px-4 py-3 font-bold text-gray-800">
                                        {{ $label }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $key }}][view]" value="1" {{ ($p && $p->can_view) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $key }}][add]" value="1" {{ ($p && $p->can_add) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $key }}][edit]" value="1" {{ ($p && $p->can_edit) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <input type="checkbox" name="permissions[{{ $key }}][delete]" value="1" {{ ($p && $p->can_delete) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-amber-500 focus:ring-amber-400">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.user-admins.index') }}" class="px-4 py-2 rounded-lg border border-gray-200 text-gray-600 font-bold text-xs">
                    Cancel
                </a>
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-[#0B1B3A] text-[#FFC21A] hover:bg-[#142646] font-bold text-xs transition shadow-sm">
                    Update User Admin
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
