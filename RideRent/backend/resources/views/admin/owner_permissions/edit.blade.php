@extends('admin.layouts.app')

@section('title', 'Manage Permissions: ' . $owner->name)
@section('header_title', 'User Permissions')

@section('content')
<div class="space-y-6" x-data="{
    selectAll() {
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = true);
        document.querySelectorAll('.row-show-all').forEach(cb => cb.checked = true);
        const master = document.getElementById('master-show-all');
        if (master) master.checked = true;
    },
    clearAll() {
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = false);
        document.querySelectorAll('.row-show-all').forEach(cb => cb.checked = false);
        const master = document.getElementById('master-show-all');
        if (master) master.checked = false;
    },
    toggleRow(modKey, isChecked) {
        document.querySelectorAll('.row-perm-' + modKey).forEach(cb => cb.checked = isChecked);
        this.updateMasterState();
    },
    toggleMaster(isChecked) {
        document.querySelectorAll('.permission-checkbox').forEach(cb => cb.checked = isChecked);
        document.querySelectorAll('.row-show-all').forEach(cb => cb.checked = isChecked);
    },
    checkRowState(modKey) {
        const rowCbs = document.querySelectorAll('.row-perm-' + modKey);
        const allChecked = rowCbs.length > 0 && Array.from(rowCbs).every(cb => cb.checked);
        const rowToggle = document.querySelector('.show-all-' + modKey);
        if (rowToggle) rowToggle.checked = allChecked;
        this.updateMasterState();
    },
    updateMasterState() {
        const allPerms = document.querySelectorAll('.permission-checkbox');
        const master = document.getElementById('master-show-all');
        if (master && allPerms.length > 0) {
            master.checked = Array.from(allPerms).every(cb => cb.checked);
        }
    },
    init() {
        ['dashboard','vehicles','bookings','payments','customers','reports','profile','settings'].forEach(k => {
            const rowCbs = document.querySelectorAll('.row-perm-' + k);
            const allChecked = rowCbs.length > 0 && Array.from(rowCbs).every(cb => cb.checked);
            const rowToggle = document.querySelector('.show-all-' + k);
            if (rowToggle) rowToggle.checked = allChecked;
        });
        this.updateMasterState();
    }
}">

    <!-- Breadcrumb & Top Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-1">
                <a href="{{ route('super-admin.user-permissions.index') }}" class="hover:text-[#0B1B3A] transition">Users</a>
                <span>&rsaquo;</span>
                <span class="text-[#0B1B3A] font-extrabold">{{ $owner->name }} (#{{ $owner->id }})</span>
            </div>
            <h1 class="text-2xl font-black text-[#0B1B3A] tracking-tight">Manage User Permissions</h1>
            <p class="text-xs text-gray-500">Configure login credentials, account authorization, and granular module permissions for {{ $owner->name }}.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('super-admin.user-permissions.index') }}" 
               class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-extrabold text-xs rounded-xl shadow-2xs transition">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                <span>Back to Users List</span>
            </a>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-2xl flex items-center justify-between text-emerald-800 text-xs font-bold shadow-xs">
            <div class="flex items-center gap-2.5">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <form action="{{ route('super-admin.user-permissions.update', $owner->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- SECTION 1: USER ACCOUNT INFORMATION -->
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 sm:p-7">
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shadow-xs">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-base font-black text-[#0B1B3A]">User Account Information</h2>
                        <p class="text-xs text-gray-400 font-medium">Real database record details for this user</p>
                    </div>
                </div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-[#0B1B3A] text-[#FFC21A]">
                    User ID: #{{ $owner->id }}
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Profile Avatar & Name -->
                <div class="flex items-center gap-4 md:col-span-1">
                    @php
                        $nameParts = explode(' ', trim($owner->name));
                        $firstLetter = substr($nameParts[0] ?? 'U', 0, 1);
                        $lastLetter = count($nameParts) > 1 ? substr($nameParts[count($nameParts) - 1], 0, 1) : '';
                        $initials = strtoupper($firstLetter . $lastLetter);
                    @endphp
                    @if($owner->profile_image)
                        <img src="{{ asset($owner->profile_image) }}" alt="{{ $owner->name }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-gray-200 shadow-xs">
                    @else
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1B3A] text-[#FFC21A] font-black text-xl flex items-center justify-center shadow-xs border border-gray-200 shrink-0">
                            {{ $initials }}
                        </div>
                    @endif
                    <div>
                        <p class="text-base font-black text-[#0B1B3A]">{{ $owner->name }}</p>
                        <p class="text-xs text-gray-500 font-semibold">{{ $owner->city ?? 'Gujarat' }}</p>
                        <span class="inline-block mt-1 text-[11px] font-bold text-gray-400">
                            Joined: {{ $owner->created_at ? $owner->created_at->format('M Y') : 'N/A' }}
                        </span>
                    </div>
                </div>

                <!-- Contact & Location Info -->
                <div class="grid grid-cols-2 gap-4 md:col-span-2 text-xs">
                    <div class="bg-[#F5F7FA] p-3.5 rounded-xl border border-gray-200/60">
                        <span class="text-[10px] font-extrabold uppercase text-gray-400 block mb-0.5">Email Address</span>
                        <span class="font-extrabold text-[#0B1B3A] block truncate">{{ $owner->email }}</span>
                    </div>
                    <div class="bg-[#F5F7FA] p-3.5 rounded-xl border border-gray-200/60">
                        <span class="text-[10px] font-extrabold uppercase text-gray-400 block mb-0.5">Phone Number</span>
                        <span class="font-extrabold text-[#0B1B3A] block font-mono">{{ $owner->phone ?: 'Not provided' }}</span>
                    </div>
                    <div class="bg-[#F5F7FA] p-3.5 rounded-xl border border-gray-200/60">
                        <span class="text-[10px] font-extrabold uppercase text-gray-400 block mb-0.5">City Hub</span>
                        <span class="font-extrabold text-[#0B1B3A] block">{{ $owner->city ?: 'Gujarat' }}</span>
                    </div>
                    <div class="bg-[#F5F7FA] p-3.5 rounded-xl border border-gray-200/60">
                        <span class="text-[10px] font-extrabold uppercase text-gray-400 block mb-0.5">Address</span>
                        <span class="font-bold text-gray-600 block truncate">{{ $owner->address ?: 'Address on Record' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: USER MODULE PERMISSIONS (Full Width Table Layout) -->
        <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 sm:p-7">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-5 mb-6">
                <div class="flex items-center gap-3.5">
                    <div class="w-11 h-11 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-xs">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-[#0B1B3A]">User Module Permissions</h2>
                        <p class="text-xs text-gray-400 font-medium">Grant or revoke granular module access and operational privileges for this specific user</p>
                    </div>
                </div>

                <!-- Bulk Selection Buttons -->
                <div class="flex items-center gap-2.5">
                    <button type="button" @click="selectAll()" class="px-4 py-2 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-black transition cursor-pointer shadow-2xs">
                        Select All Permissions
                    </button>
                    <button type="button" @click="clearAll()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-black transition cursor-pointer">
                        Clear All Permissions
                    </button>
                </div>
            </div>

            <!-- Full-Width Professional Permission Table with Show All Option -->
            <div class="border border-gray-200/90 rounded-2xl overflow-hidden shadow-2xs">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-xs font-extrabold uppercase tracking-wider text-gray-500">
                            <th class="py-4 px-6">Module Name</th>
                            <th class="py-4 px-6 text-center">View</th>
                            <th class="py-4 px-6 text-center">Add</th>
                            <th class="py-4 px-6 text-center">Edit</th>
                            <th class="py-4 px-6 text-center">Delete</th>
                            <th class="py-4 px-6 text-center bg-blue-50/70 text-blue-900 border-l border-blue-100">
                                <div class="inline-flex items-center justify-center gap-2 select-none">
                                    <span class="font-black text-xs tracking-wider">Show All</span>
                                    <input type="checkbox" 
                                           id="master-show-all" 
                                           @change="toggleMaster($event.target.checked)" 
                                           class="w-4 h-4 rounded text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer"
                                           title="Toggle All Permissions">
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @foreach($modules as $modKey => $modDef)
                            @php
                                $perm = $owner->permissions->firstWhere('module', $modKey);
                                $canView = $perm ? (bool) $perm->can_view : false;
                                $canAdd = $perm ? (bool) $perm->can_add : false;
                                $canEdit = $perm ? (bool) $perm->can_edit : false;
                                $canDelete = $perm ? (bool) $perm->can_delete : false;
                            @endphp
                            <tr class="hover:bg-blue-50/25 transition-colors">
                                <td class="py-4 px-6">
                                    <p class="font-extrabold text-[#0B1B3A] text-sm">{{ $modDef['name'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $modDef['description'] }}</p>
                                </td>
                                <!-- View Checkbox -->
                                <td class="py-4 px-6 text-center">
                                    <label class="inline-flex items-center justify-center p-2 rounded-xl hover:bg-gray-100 cursor-pointer transition">
                                        <input type="checkbox" 
                                               name="permissions[{{ $modKey }}][view]" 
                                               value="1" 
                                               {{ $canView ? 'checked' : '' }} 
                                               @change="checkRowState('{{ $modKey }}')"
                                               class="permission-checkbox row-perm-{{ $modKey }} w-5 h-5 rounded-lg text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer">
                                    </label>
                                </td>
                                <!-- Add Checkbox -->
                                <td class="py-4 px-6 text-center">
                                    @if($modDef['has_add'])
                                        <label class="inline-flex items-center justify-center p-2 rounded-xl hover:bg-gray-100 cursor-pointer transition">
                                            <input type="checkbox" 
                                                   name="permissions[{{ $modKey }}][add]" 
                                                   value="1" 
                                                   {{ $canAdd ? 'checked' : '' }} 
                                                   @change="checkRowState('{{ $modKey }}')"
                                                   class="permission-checkbox row-perm-{{ $modKey }} w-5 h-5 rounded-lg text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer">
                                        </label>
                                    @else
                                        <span class="text-gray-300 font-bold text-base">-</span>
                                    @endif
                                </td>
                                <!-- Edit Checkbox -->
                                <td class="py-4 px-6 text-center">
                                    @if($modDef['has_edit'])
                                        <label class="inline-flex items-center justify-center p-2 rounded-xl hover:bg-gray-100 cursor-pointer transition">
                                            <input type="checkbox" 
                                                   name="permissions[{{ $modKey }}][edit]" 
                                                   value="1" 
                                                   {{ $canEdit ? 'checked' : '' }} 
                                                   @change="checkRowState('{{ $modKey }}')"
                                                   class="permission-checkbox row-perm-{{ $modKey }} w-5 h-5 rounded-lg text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer">
                                        </label>
                                    @else
                                        <span class="text-gray-300 font-bold text-base">-</span>
                                    @endif
                                </td>
                                <!-- Delete Checkbox -->
                                <td class="py-4 px-6 text-center">
                                    @if($modDef['has_delete'])
                                        <label class="inline-flex items-center justify-center p-2 rounded-xl hover:bg-gray-100 cursor-pointer transition">
                                            <input type="checkbox" 
                                                   name="permissions[{{ $modKey }}][delete]" 
                                                   value="1" 
                                                   {{ $canDelete ? 'checked' : '' }} 
                                                   @change="checkRowState('{{ $modKey }}')"
                                                   class="permission-checkbox row-perm-{{ $modKey }} w-5 h-5 rounded-lg text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer">
                                        </label>
                                    @else
                                        <span class="text-gray-300 font-bold text-base">-</span>
                                    @endif
                                </td>
                                <!-- Show All Checkbox Column matching Image 1 -->
                                <td class="py-4 px-6 text-center bg-blue-50/20 border-l border-blue-100/60">
                                    <label class="inline-flex items-center justify-center p-2 rounded-xl hover:bg-blue-100/60 cursor-pointer transition">
                                        <input type="checkbox" 
                                               @change="toggleRow('{{ $modKey }}', $event.target.checked)"
                                               class="row-show-all show-all-{{ $modKey }} w-5 h-5 rounded-lg text-blue-600 border-gray-300 focus:ring-blue-500 cursor-pointer"
                                               title="Toggle all permissions for {{ $modDef['name'] }}">
                                    </label>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- STICKY ACTION BUTTON BAR -->
        <div class="sticky bottom-4 z-20 bg-white/95 backdrop-blur-md rounded-2xl border border-gray-200/90 p-4 shadow-xl flex items-center justify-between gap-4">
            <div class="text-xs text-gray-500 hidden sm:block">
                Saving permissions will immediately update access restrictions for <span class="font-extrabold text-[#0B1B3A]">{{ $owner->name }}</span>.
            </div>

            <div class="flex items-center gap-3 ml-auto">
                <a href="{{ route('super-admin.user-permissions.index') }}" 
                   class="px-5 py-2.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 font-extrabold text-xs transition">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 rounded-xl bg-[#0B1B3A] hover:bg-[#142646] text-[#FFC21A] font-black text-xs shadow-md transition flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4 text-[#FFC21A]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>Save Permissions</span>
                </button>
            </div>
        </div>
    </form>

</div>
@endsection
