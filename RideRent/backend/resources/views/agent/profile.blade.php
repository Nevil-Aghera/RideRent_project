@extends('agent.layouts.app')

@section('title', 'Sub-Agent Profile — ' . $agentCity)
@section('page_title', 'Sub-Agent Profile')

@section('content')
<div class="max-w-3xl space-y-6">

    <!-- Profile Overview Card -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-6">
        <div class="flex items-center gap-4 pb-6 border-b border-gray-100">
            <div class="w-16 h-16 rounded-2xl bg-[#082222] text-[#10B981] font-black text-2xl flex items-center justify-center shadow-md">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-black text-[#082222]">{{ $user->name }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase bg-emerald-100 text-emerald-800 border border-emerald-200">
                        SUB-AGENT
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-0.5">Assigned City Operations: <span class="font-bold text-gray-800">📍 {{ $agentCity }}</span></p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6 text-xs">
            <div class="p-3.5 bg-gray-50 rounded-xl">
                <p class="text-gray-400 font-bold uppercase text-[10px]">Email Address</p>
                <p class="font-semibold text-gray-900 mt-1">{{ $user->email }}</p>
            </div>

            <div class="p-3.5 bg-gray-50 rounded-xl">
                <p class="text-gray-400 font-bold uppercase text-[10px]">Phone Number</p>
                <p class="font-semibold text-gray-900 mt-1">{{ $user->phone ?: '+91 98250 12345' }}</p>
            </div>

            <div class="p-3.5 bg-gray-50 rounded-xl">
                <p class="text-gray-400 font-bold uppercase text-[10px]">Assigned City Jurisdiction</p>
                <p class="font-bold text-emerald-800 mt-1">📍 {{ $agentCity }}</p>
            </div>

            <div class="p-3.5 bg-gray-50 rounded-xl">
                <p class="text-gray-400 font-bold uppercase text-[10px]">Commission Rate</p>
                <p class="font-bold text-emerald-700 mt-1">{{ $user->commission_percent ?? '5.00' }}% per confirmed booking</p>
            </div>

            <div class="p-3.5 bg-gray-50 rounded-xl">
                <p class="text-gray-400 font-bold uppercase text-[10px]">Account Authority</p>
                <p class="font-semibold text-gray-700 mt-1">Approve &amp; Reject {{ $agentCity }} Bookings</p>
            </div>

            <div class="p-3.5 bg-gray-50 rounded-xl">
                <p class="text-gray-400 font-bold uppercase text-[10px]">Super Admin Console Access</p>
                <p class="font-semibold text-gray-500 mt-1">Restricted to Sub-Agent Scope</p>
            </div>
        </div>
    </div>

    <!-- Security Information -->
    <div class="bg-white rounded-2xl border border-gray-200 shadow-xs p-6">
        <h3 class="text-sm font-black text-[#082222] mb-1">Access &amp; Security Roles</h3>
        <p class="text-xs text-gray-500 mb-4">Role-based isolation is enforced across Super Admin and Sub-Agent portals.</p>
        
        <div class="p-4 bg-teal-50 border border-teal-200 rounded-xl text-xs text-teal-900 space-y-2">
            <p class="font-bold">Portal Access Rules:</p>
            <p>• Super Admin credentials only access <span class="font-mono bg-white px-1.5 py-0.5 rounded text-teal-950 font-bold">/admin</span></p>
            <p>• Sub-Agent credentials only access <span class="font-mono bg-white px-1.5 py-0.5 rounded text-teal-950 font-bold">/agent</span></p>
            <p>• Cross-portal attempts are automatically redirected to the respective login screen or authorized console.</p>
        </div>
    </div>

</div>
@endsection
