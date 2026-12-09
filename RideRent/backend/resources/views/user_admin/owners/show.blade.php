@extends('user_admin.layouts.app')

@section('title', 'Owner Fleet — ' . $owner->name)
@section('header_title', 'Owner Fleet Details')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('user-admin.owners.index') }}" class="text-xs font-bold text-amber-600 hover:underline flex items-center gap-1">
                &larr; Back to Owners
            </a>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight mt-1">{{ $owner->name }}</h1>
            <p class="text-xs text-gray-500">{{ $owner->city }} • Fleet Partner Portfolio</p>
        </div>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
            {{ ucfirst($owner->status) }}
        </span>
    </div>

    <!-- Vehicles List in White Theme -->
    <div class="bg-white rounded-2xl border border-gray-100 shadow-xs overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-bold text-[#0B1B3A]">Vehicles in Fleet ({{ $vehicles->total() }} units)</h3>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-5">Vehicle</th>
                        <th class="py-3.5 px-5">Type</th>
                        <th class="py-3.5 px-5">City &amp; Location</th>
                        <th class="py-3.5 px-5">Rental Price</th>
                        <th class="py-3.5 px-5 text-center">Availability</th>
                        <th class="py-3.5 px-5 text-right">Visibility</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($vehicles as $v)
                        @php
                            $vThumb = $v->primary_image ?? asset('images/admin/' . ($v->type === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg'));
                        @endphp
                        <tr class="hover:bg-gray-50/70 transition">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $vThumb }}" 
                                         alt="{{ $v->name }}" 
                                         loading="lazy"
                                         class="w-12 h-9 rounded-lg object-cover bg-gray-100 border border-gray-200 shrink-0 shadow-2xs"
                                         onerror="this.onerror=null; this.src='{{ asset('images/admin/' . ($v->type === 'bike' ? 'bike-thumb.svg' : 'car-thumb.svg')) }}';">
                                    <div>
                                        <span class="font-bold text-[#0B1B3A] block">{{ $v->name }}</span>
                                        <span class="text-[11px] text-gray-400">{{ $v->brand }} • Reg: {{ $v->registration_number ?: 'N/A' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $v->type === 'car' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ $v->type }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-gray-600">
                                {{ $v->city }} • {{ $v->pickup_location ?: 'Central Hub' }}
                            </td>
                            <td class="py-3.5 px-5 font-black text-[#0B1B3A]">
                                ₹{{ number_format($v->price_per_hour) }} / hr
                            </td>
                            <td class="py-3.5 px-5 text-center">
                                @if($v->availability_status === 'available')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Available</span>
                                @elseif($v->availability_status === 'booked')
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-blue-50 text-blue-600 border border-blue-200">Booked</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">{{ ucfirst($v->availability_status) }}</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right">
                                @if($v->visibility_status === 'hidden' || !$v->is_visible || $v->is_hidden)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">Hidden</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">Visible</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-8 text-center text-gray-400">No vehicles added under this owner yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($vehicles->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $vehicles->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
