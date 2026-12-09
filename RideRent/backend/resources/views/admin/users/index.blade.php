@extends('admin.layouts.app')

@section('title', 'Users Management')
@section('header_title', 'Registered Accounts')

@section('content')
<div class="space-y-6" x-data="{ deleteModalOpen: false, deleteActionUrl: '', deleteUserName: '' }">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Users Directory</h1>
            <p class="text-xs text-gray-500 mt-1">Manage customer profiles, administrative permissions, and account access</p>
        </div>
    </div>

    <!-- Search & Filter Bar -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs">
        <form method="GET" action="{{ route('admin.users.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            
            <div class="sm:col-span-2">
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Search Users</label>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search by name, email address, phone..."
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3.5 py-2 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-400 mb-1">Role</label>
                <select name="role" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    <option value="">All Roles</option>
                    <option value="customer" {{ request('role') == 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#0F1E3A] hover:bg-[#1B2F55] text-white font-bold text-xs rounded-xl transition">
                    Filter
                </button>
                <a href="{{ route('admin.users.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>

        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Contact</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Access Status</th>
                        <th class="px-6 py-4">Registered Date</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-gray-50/60 transition">
                            
                            <!-- Name -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full {{ $u->role === 'admin' ? 'bg-[#0F1E3A] text-[#FDBB2D]' : 'bg-[#1E6FE0] text-white' }} font-bold text-xs flex items-center justify-center shadow-xs">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-[#0F1E3A] block">{{ $u->name }}</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Contact -->
                            <td class="px-6 py-4 text-xs">
                                <div class="text-gray-800 font-medium">{{ $u->email }}</div>
                                <div class="text-gray-400 mt-0.5">{{ $u->phone ?: 'No phone provided' }}</div>
                            </td>

                            <!-- Role -->
                            <td class="px-6 py-4">
                                @if($u->role === 'admin')
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-800">Administrator</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-gray-100 text-gray-700">Customer</span>
                                @endif
                            </td>

                            <!-- Access Status (Active vs Blocked) -->
                            <td class="px-6 py-4">
                                @if($u->is_blocked)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-100 text-rose-800">Blocked</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">Active</span>
                                @endif
                            </td>

                            <!-- Joined -->
                            <td class="px-6 py-4 text-xs text-gray-500">
                                {{ $u->created_at ? $u->created_at->format('d M Y') : '—' }}
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    
                                    <!-- Toggle Block/Unblock -->
                                    @if($u->id !== auth()->id())
                                        <form action="{{ route('admin.users.toggle-block', $u) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-2.5 py-1 text-xs font-bold rounded-lg transition {{ $u->is_blocked ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                                                {{ $u->is_blocked ? 'Unblock' : 'Block' }}
                                            </button>
                                        </form>
                                    @endif

                                    <!-- Edit -->
                                    <a href="{{ route('admin.users.edit', $u) }}" 
                                       class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="Edit User">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>

                                    <!-- Delete (Admin cannot delete themselves) -->
                                    @if($u->id !== auth()->id())
                                        <button type="button" 
                                                @click="deleteModalOpen = true; deleteActionUrl = '{{ route('admin.users.destroy', $u) }}'; deleteUserName = '{{ addslashes($u->name) }}'"
                                                class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    @else
                                        <span class="text-[10px] text-gray-400 italic">Self</span>
                                    @endif

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colSpan="6" class="px-6 py-10 text-center text-gray-400">
                                No registered user accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    <!-- Delete Confirmation Modal (Alpine.js) -->
    <div x-cloak x-show="deleteModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100"
             @click.away="deleteModalOpen = false">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-[#0F1E3A]">Delete User Account</h3>
                    <p class="text-xs text-gray-500 mt-1">Permanently remove <span class="font-bold text-gray-800" x-text="deleteUserName"></span> and associated bookings?</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 mt-6 pt-4 border-t border-gray-100">
                <button type="button" @click="deleteModalOpen = false" 
                        class="px-4 py-2 text-xs font-semibold text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                    Cancel
                </button>
                <form :action="deleteActionUrl" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="px-5 py-2 text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 rounded-xl shadow-xs transition">
                        Yes, Delete User
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
