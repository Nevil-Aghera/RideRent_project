@extends('admin.layouts.app')

@section('title', 'User Permission Management')

@section('content')
<div class="space-y-6" 
     x-data="{
        // Add Owner Modal State
        addModalOpen: false,

        // Edit Owner Modal State
        editModalOpen: false,
        editOwnerData: { id: null, name: '', email: '', phone: '', city: '', address: '', status: 'active' },

        // Delete Modal State
        deleteModalOpen: false,
        deleteTarget: { id: null, name: '' },

        openEditModal(owner) {
            this.editOwnerData = {
                id: owner.id,
                name: owner.name,
                email: owner.email,
                phone: owner.phone || '',
                city: owner.city || '',
                address: owner.address || '',
                status: owner.status || 'active',
            };
            this.editModalOpen = true;
        },

        closeEditModal() {
            this.editModalOpen = false;
        },

        openDeleteModal(owner) {
            this.deleteTarget = { id: owner.id, name: owner.name };
            this.deleteModalOpen = true;
        },

        closeDeleteModal() {
            this.deleteModalOpen = false;
        }
     }">

    <!-- Top Breadcrumbs & Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs font-semibold text-gray-400 mb-1">
                <span>Super Admin</span>
                <span>/</span>
                <span class="text-[#0B1B3A] font-bold">User Permission Management</span>
            </div>
            <h1 class="text-2xl font-black text-[#0B1B3A] tracking-tight">User Permission Management</h1>
            <p class="text-xs text-gray-500 mt-0.5">Manage registered users, account credentials, and granular module permissions.</p>
        </div>

        <!-- Add User Top Action Button -->
        <div class="flex items-center gap-3">
            <button type="button" 
                    @click="addModalOpen = true"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#FFC21A] hover:bg-[#e5ad14] text-[#0B1B3A] font-black text-xs transition shadow-sm cursor-pointer hover:shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Add User</span>
            </button>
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
            <button type="button" @click="$el.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="p-4 bg-rose-50 border border-rose-200 rounded-2xl text-rose-800 text-xs font-semibold shadow-xs">
            <div class="font-bold flex items-center gap-2 mb-1">
                <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Please correct the errors below:</span>
            </div>
            <ul class="list-disc list-inside text-rose-700 space-y-0.5 ml-1">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Dashboard Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- 1. Total Users -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Total Users</p>
                <p class="text-2xl font-black text-[#0B1B3A] mt-1">{{ $stats['total_owners'] }}</p>
                <p class="text-[11px] text-gray-400 font-semibold mt-0.5">Registered user accounts in DB</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <!-- 2. Login Enabled -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Login Enabled</p>
                <p class="text-2xl font-black text-emerald-600 mt-1">{{ $stats['login_enabled'] }}</p>
                <p class="text-[11px] text-emerald-500 font-semibold mt-0.5">Authorized to sign in</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>

        <!-- 3. Login Disabled -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Login Disabled</p>
                <p class="text-2xl font-black text-rose-600 mt-1">{{ $stats['login_disabled'] }}</p>
                <p class="text-[11px] text-rose-400 font-semibold mt-0.5">Access revoked / suspended</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                </svg>
            </div>
        </div>

        <!-- 4. Active Accounts -->
        <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-gray-400">Active Accounts</p>
                <p class="text-2xl font-black text-[#0B1B3A] mt-1">{{ $stats['active_accounts'] }}</p>
                <p class="text-[11px] text-gray-400 font-semibold mt-0.5">Active user accounts</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Search & Filter Card -->
    <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs">
        <form method="GET" action="{{ route('super-admin.user-permissions.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Search Input -->
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Search User</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="User name, email, phone, city..." 
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <!-- City Filter -->
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">City Hub</label>
                <select name="city" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="">All Cities</option>
                    @foreach($cities as $c)
                        <option value="{{ $c }}" {{ request('city') == $c ? 'selected' : '' }}>{{ $c }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Login Access Status -->
            <div>
                <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Login Access Status</label>
                <select name="status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="">All Login Access Statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active Only</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive Only</option>
                    <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked Only</option>
                </select>
            </div>

            <!-- Filter Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#0B1B3A] hover:bg-[#142646] text-[#FFC21A] font-extrabold text-xs rounded-xl transition shadow-xs cursor-pointer">
                    Apply Filter
                </button>
                <a href="{{ route('super-admin.user-permissions.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition" title="Reset Filters">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>
        </form>
    </div>

    <!-- Owner Management Table -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50/75 text-[11px] font-extrabold uppercase tracking-wider text-gray-400">
                        <th class="py-4 px-6">User ID</th>
                        <th class="py-4 px-6">User Name</th>
                        <th class="py-4 px-6">Email Address</th>
                        <th class="py-4 px-6">Phone Number</th>
                        <th class="py-4 px-6">City</th>
                        <th class="py-4 px-6 text-center">Permission</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-xs font-semibold text-gray-700">
                    @forelse($owners as $owner)
                        <tr class="hover:bg-blue-50/30 transition-colors duration-150">
                            <!-- 1. User ID -->
                            <td class="py-4 px-6 font-black text-[#0B1B3A]">
                                #{{ $owners->firstItem() + $loop->index }}
                            </td>

                            <!-- 2. User Name -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-[#0B1B3A] text-white flex items-center justify-center font-black text-xs shrink-0 shadow-xs">
                                        {{ strtoupper(substr($owner->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-black text-[#0B1B3A] text-xs">{{ $owner->name }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- 3. Email Address -->
                            <td class="py-4 px-6 font-medium text-gray-600">
                                {{ $owner->email }}
                            </td>

                            <!-- 4. Phone Number -->
                            <td class="py-4 px-6 text-gray-600">
                                {{ $owner->phone ?: 'N/A' }}
                            </td>

                            <!-- 5. City -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-lg bg-gray-100 text-gray-700 font-bold text-[11px]">
                                    {{ $owner->city ?: 'N/A' }}
                                </span>
                            </td>

                            <!-- 6. Permission (Manage Permission Pill Button matching Screenshot) -->
                            <td class="py-4 px-6 text-center">
                                <a href="{{ route('super-admin.user-permissions.edit', $owner->id) }}"
                                   class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full border border-blue-300 bg-white hover:bg-blue-50 text-blue-600 font-bold text-xs transition shadow-2xs cursor-pointer group">
                                    <svg class="w-3.5 h-3.5 text-blue-500 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span>Manage Permission</span>
                                </a>
                            </td>

                            <!-- 7. Actions (Edit / Delete Icons matching Screenshot) -->
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <!-- Edit Button -->
                                    <button type="button"
                                            @click="openEditModal({ id: {{ $owner->id }}, name: '{{ addslashes($owner->name) }}', email: '{{ addslashes($owner->email) }}', phone: '{{ addslashes($owner->phone ?? '') }}', city: '{{ addslashes($owner->city ?? '') }}', address: '{{ addslashes($owner->address ?? '') }}', status: '{{ $owner->status ?? 'active' }}' })"
                                            class="w-8 h-8 rounded-full bg-blue-50 hover:bg-blue-100 text-blue-600 flex items-center justify-center transition border border-blue-200 cursor-pointer shadow-2xs"
                                            title="Edit User Details">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </button>

                                    <!-- Delete Button -->
                                    <button type="button"
                                            @click="openDeleteModal({ id: {{ $owner->id }}, name: '{{ addslashes($owner->name) }}' })"
                                            class="w-8 h-8 rounded-full bg-rose-50 hover:bg-rose-100 text-rose-600 flex items-center justify-center transition border border-rose-200 cursor-pointer shadow-2xs"
                                            title="Delete User">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <p class="text-sm font-bold text-gray-600">No user accounts found matching the criteria.</p>
                                    <p class="text-xs text-gray-400 mt-1">Try modifying your search or click 'Reset Filters'.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($owners->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $owners->links() }}
            </div>
        @endif
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 1: ADD OWNER POPUP (Requirement 6)                       -->
    <!-- ============================================================== -->
    <div x-cloak x-show="addModalOpen" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
        <div @click.away="addModalOpen = false" 
             x-show="addModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-gray-100 text-left">
            
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-[#0B1B3A] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-[#0B1B3A]">Add New User</h3>
                        <p class="text-xs text-gray-500">Create a registered user account with credentials.</p>
                    </div>
                </div>
                <button type="button" @click="addModalOpen = false" class="text-gray-400 hover:text-gray-600 p-1 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('super-admin.user-permissions.store') }}" method="POST" class="mt-4 space-y-4" autocomplete="off">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- User Name -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">User Name *</label>
                        <input type="text" name="name" required placeholder="Enter a name" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Email Address *</label>
                        <input type="email" name="email" required placeholder="Enter email" autocomplete="off"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Phone Number *</label>
                        <input type="tel" name="phone" required placeholder="Enter 10-digit phone number" 
                               maxlength="10" minlength="10" pattern="[0-9]{10}" inputmode="numeric"
                               oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">City Hub *</label>
                        <input type="text" name="city" required placeholder="Enter a city" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Password *</label>
                        <input type="password" name="password" required minlength="4" placeholder="Enter password (min 4 digits)" autocomplete="new-password"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Confirm Password *</label>
                        <input type="password" name="password_confirmation" required minlength="4" placeholder="Repeat password" autocomplete="new-password"
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Account Status -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Account Status *</label>
                        <select name="status" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                            <option value="active">Active (Login Enabled)</option>
                            <option value="inactive">Inactive</option>
                            <option value="blocked">Blocked</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Terminal / Office Address</label>
                        <input type="text" name="address" placeholder="e.g. SG Highway Terminal, Bodakdev" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2.5 pt-4 border-t border-gray-100">
                    <button type="button" @click="addModalOpen = false" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0B1B3A] hover:bg-[#142646] text-[#FFC21A] text-xs font-black shadow-xs transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        <span>Create User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: EDIT OWNER POPUP (Requirement 7)                      -->
    <!-- ============================================================== -->
    <div x-cloak x-show="editModalOpen" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
        <div @click.away="closeEditModal()" 
             x-show="editModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl border border-gray-100 text-left">
            
            <div class="flex items-center justify-between pb-4 border-b border-gray-100">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-black text-[#0B1B3A]">Edit User Details</h3>
                        <p class="text-xs text-gray-500">
                            Updating profile for <span class="font-black text-[#0B1B3A]" x-text="editOwnerData.name"></span>
                            (#<span x-text="editOwnerData.id"></span>)
                        </p>
                    </div>
                </div>
                <button type="button" @click="closeEditModal()" class="text-gray-400 hover:text-gray-600 p-1 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="'{{ url('/super-admin/user-permissions') }}/' + editOwnerData.id" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <!-- User ID (Read-only) -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">User ID</label>
                        <input type="text" :value="'#' + editOwnerData.id" disabled 
                               class="w-full bg-gray-100 border border-gray-200 rounded-xl px-3 py-2 text-xs font-bold text-gray-500 cursor-not-allowed">
                    </div>

                    <!-- User Name -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">User Name *</label>
                        <input type="text" name="name" x-model="editOwnerData.name" required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Email Address -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Email Address *</label>
                        <input type="email" name="email" x-model="editOwnerData.email" required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Phone Number *</label>
                        <input type="text" name="phone" x-model="editOwnerData.phone" required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- City -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">City Hub *</label>
                        <input type="text" name="city" x-model="editOwnerData.city" required 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Account Status -->
                    <div>
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Account Status *</label>
                        <select name="status" x-model="editOwnerData.status" required class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                            <option value="active">Active (Login Enabled)</option>
                            <option value="inactive">Inactive</option>
                            <option value="blocked">Blocked</option>
                        </select>
                    </div>

                    <!-- Address -->
                    <div class="sm:col-span-2">
                        <label class="block text-[11px] font-extrabold uppercase text-gray-400 mb-1">Terminal / Office Address</label>
                        <input type="text" name="address" x-model="editOwnerData.address" 
                               class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    </div>

                    <!-- Password Reset (Optional) -->
                    <div class="sm:col-span-2 bg-amber-50/60 p-3.5 rounded-2xl border border-amber-100">
                        <label class="block text-[11px] font-extrabold uppercase text-[#0B1B3A] mb-1">Reset Password (Optional)</label>
                        <input type="password" name="password" minlength="4" placeholder="Enter new 4+ digit password/PIN" 
                               class="w-full bg-white border border-gray-200 rounded-xl px-3 py-2 text-xs font-semibold text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                        <p class="text-[10px] text-gray-400 mt-1">If filled, the user's authentication password will be securely re-hashed and updated (4 or more digits).</p>
                    </div>
                </div>

                <div class="mt-6 flex items-center justify-end gap-2.5 pt-4 border-t border-gray-100">
                    <button type="button" @click="closeEditModal()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#0B1B3A] hover:bg-[#142646] text-[#FFC21A] text-xs font-black shadow-xs transition cursor-pointer flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span>Update User</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 3: DELETE CONFIRMATION POPUP (Requirement 8)             -->
    <!-- ============================================================== -->
    <div x-cloak x-show="deleteModalOpen" 
         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-black/60 backdrop-blur-xs">
        <div @click.away="closeDeleteModal()" 
             x-show="deleteModalOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-gray-100 text-left">
            
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            
            <h3 class="text-lg font-black text-[#0B1B3A]">Delete User Confirmation</h3>
            <p class="text-xs text-gray-500 mt-2 leading-relaxed">
                Are you sure you want to delete <span class="font-black text-[#0B1B3A]" x-text="deleteTarget.name"></span> (#<span x-text="deleteTarget.id"></span>)?
            </p>
            <p class="text-[11px] text-gray-500 mt-2 bg-gray-50 p-2.5 rounded-xl border border-gray-100 font-medium">
                Related vehicle, booking, and transaction history will be safely preserved in accordance with database integrity rules.
            </p>

            <form :action="'{{ url('/super-admin/user-permissions') }}/' + deleteTarget.id" method="POST" class="mt-6 flex items-center justify-end gap-2.5">
                @csrf
                @method('DELETE')
                <button type="button" @click="closeDeleteModal()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-bold transition cursor-pointer">
                    Cancel
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-black shadow-xs transition cursor-pointer">
                    Confirm Delete
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
