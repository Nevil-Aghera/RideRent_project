@extends('owner.layouts.app')

@section('title', 'Fleet Settings')
@section('header_title', 'Settings')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0B1B3A]">Fleet &amp; Operational Settings</h1>
            <p class="text-xs text-gray-500">Configure pickup location preferences and notifications for your fleet</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs p-6 space-y-6">
        <div>
            <h2 class="text-sm font-black text-[#0B1B3A] uppercase tracking-wider mb-1">Fleet Terminal Information</h2>
            <p class="text-xs text-gray-400">User Terminal: {{ $owner->address ?: $owner->city . ' Terminal' }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
            <div class="p-4 rounded-xl bg-[#F5F7FA] border border-gray-200/60">
                <span class="font-bold text-[#0B1B3A] block mb-1">User ID</span>
                <span class="font-mono text-gray-600">#{{ $owner->id }}</span>
            </div>
            <div class="p-4 rounded-xl bg-[#F5F7FA] border border-gray-200/60">
                <span class="font-bold text-[#0B1B3A] block mb-1">Primary Operating City</span>
                <span class="text-gray-600">{{ $owner->city ?: 'Gujarat' }}</span>
            </div>
            <div class="p-4 rounded-xl bg-[#F5F7FA] border border-gray-200/60">
                <span class="font-bold text-[#0B1B3A] block mb-1">Authentication Email</span>
                <span class="text-gray-600">{{ $owner->email }}</span>
            </div>
            <div class="p-4 rounded-xl bg-[#F5F7FA] border border-gray-200/60">
                <span class="font-bold text-[#0B1B3A] block mb-1">Account Permissions</span>
                <span class="text-emerald-700 font-extrabold">Managed by Super Administrator</span>
            </div>
        </div>
    </div>

</div>
@endsection
