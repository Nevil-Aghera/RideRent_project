@extends('admin.layouts.app')

@section('title', 'Activity Audit Log - RideRent Admin')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">System Activity Logs</h1>
            <p class="text-sm text-slate-500 mt-1">Immutable security and operations audit trail</p>
        </div>
        <div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-slate-100 text-slate-700 text-xs font-semibold rounded-full border border-slate-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Real-time Audit Active
            </span>
        </div>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white rounded-2xl p-4 border border-slate-100 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.activity_logs.index') }}" class="flex flex-wrap items-center gap-3 w-full">
            <div class="flex items-center gap-2">
                <label class="text-xs font-semibold text-slate-500">Module:</label>
                <select name="module" onchange="this.form.submit()" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
                    <option value="all" {{ request('module') == 'all' ? 'selected' : '' }}>All Modules</option>
                    <option value="auth" {{ request('module') == 'auth' ? 'selected' : '' }}>Auth</option>
                    <option value="booking" {{ request('module') == 'booking' ? 'selected' : '' }}>Bookings</option>
                    <option value="agent" {{ request('module') == 'agent' ? 'selected' : '' }}>Agents</option>
                    <option value="sub_agent" {{ request('module') == 'sub_agent' ? 'selected' : '' }}>Sub-Agents</option>
                    <option value="commission" {{ request('module') == 'commission' ? 'selected' : '' }}>Commissions</option>
                </select>
            </div>

            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action, description, or IP..." class="w-full px-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-700 focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <button type="submit" class="px-4 py-2 bg-[#0B1B3A] text-white font-bold rounded-xl text-xs hover:bg-slate-800 transition">Search</button>
            @if(request('search') || request('module'))
            <a href="{{ route('admin.activity_logs.index') }}" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-800">Clear</a>
            @endif
        </form>
    </div>

    <!-- Logs Table -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Timestamp</th>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Module</th>
                        <th class="px-6 py-4">Action</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4">IP Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 text-xs font-mono text-slate-500 whitespace-nowrap">
                            {{ $log->created_at ? $log->created_at->format('d M Y, h:i:s A') : '—' }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-slate-800">{{ $log->user->name ?? 'System' }}</div>
                            <div class="text-xs text-slate-400 capitalize">{{ str_replace('_', ' ', $log->user->role ?? 'Console') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-bold font-mono uppercase bg-slate-100 text-slate-700">
                                {{ $log->module ?? 'general' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="font-bold text-xs {{ in_array($log->action, ['accept', 'confirm', 'paid', 'login']) ? 'text-emerald-600' : (in_array($log->action, ['reject', 'block', 'delete']) ? 'text-rose-600' : 'text-slate-800') }}">
                                {{ strtoupper($log->action ?? 'EVENT') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-xs text-slate-700 max-w-md truncate">
                            {{ $log->description }}
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-400">
                            {{ $log->ip ?? '127.0.0.1' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                            No activity records found.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-slate-100">
            {{ $logs->appends(request()->query())->links() }}
        </div>
    </div>
</div>
@endsection
