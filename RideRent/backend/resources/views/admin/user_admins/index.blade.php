@extends('admin.layouts.app')

@section('title', 'User Admin Management')

@section('content')
<div class="space-y-6">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-[#0B1B3A]">User Admin Management</h1>
            <p class="text-xs text-gray-500">Create, configure granular module permissions, and manage User Administrator accounts</p>
        </div>
        <a href="{{ route('admin.user-admins.create') }}" 
           class="px-4 py-2.5 rounded-xl bg-[#0B1B3A] text-[#FFC21A] hover:bg-[#142646] font-extrabold text-xs transition shadow-sm flex items-center gap-2 shrink-0">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Add User Admin</span>
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-2xs">
            <span class="text-xs font-bold text-gray-400 uppercase block">Total User Admins</span>
            <span class="text-2xl font-black text-[#0B1B3A]">{{ $stats['total'] }}</span>
        </div>
        <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-200 shadow-2xs">
            <span class="text-xs font-bold text-emerald-700 uppercase block">Active Accounts</span>
            <span class="text-2xl font-black text-emerald-800">{{ $stats['active'] }}</span>
        </div>
        <div class="bg-rose-50 p-4 rounded-xl border border-rose-200 shadow-2xs">
            <span class="text-xs font-bold text-rose-700 uppercase block">Blocked Accounts</span>
            <span class="text-2xl font-black text-rose-800">{{ $stats['blocked'] }}</span>
        </div>
    </div>

    <!-- User Admins Table -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-gray-50 text-gray-600 font-bold border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-3">Admin Name</th>
                        <th class="px-4 py-3">Email Address</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">City Hub</th>
                        <th class="px-4 py-3">Permitted Modules</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($userAdmins as $ua)
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="px-4 py-3 font-extrabold text-[#0B1B3A]">
                                {{ $ua->name }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $ua->email }}
                            </td>
                            <td class="px-4 py-3 text-gray-600">
                                {{ $ua->phone ?: '—' }}
                            </td>
                            <td class="px-4 py-3 font-medium text-gray-700">
                                {{ $ua->city ?: 'Gujarat' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @php
                                        $perms = $ua->adminPermissions->where('can_view', true)->pluck('module');
                                    @endphp
                                    @forelse($perms as $m)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-blue-50 text-blue-700">
                                            {{ ucfirst(str_replace('_', ' ', $m)) }}
                                        </span>
                                    @empty
                                        <span class="text-[10px] text-gray-400">None assigned</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if($ua->is_blocked)
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Blocked</span>
                                @elseif($ua->status === 'disabled')
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">Inactive</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Active</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('admin.user-admins.edit', $ua->id) }}" 
                                       class="px-2.5 py-1 rounded bg-amber-50 hover:bg-amber-100 text-amber-800 text-[11px] font-bold">
                                        Edit / Permissions
                                    </a>
                                    <form action="{{ route('admin.user-admins.toggle-block', $ua->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" onclick="return confirm('Change block status?')" 
                                                class="px-2.5 py-1 rounded text-[11px] font-bold {{ $ua->is_blocked ? 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 hover:bg-rose-100' }}">
                                            {{ $ua->is_blocked ? 'Unblock' : 'Block' }}
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.user-admins.destroy', $ua->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" onclick="return confirm('Delete this User Admin account permanently?')" 
                                                class="px-2 py-1 rounded text-[11px] font-bold text-gray-400 hover:text-rose-600">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">No User Admins registered. Click 'Add User Admin' to create one.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-gray-100">
            {{ $userAdmins->links() }}
        </div>
    </div>

</div>
@endsection
