@extends('owner.layouts.app')

@section('title', 'My Fleet Customers')
@section('header_title', 'Customers')

@section('content')
<div class="space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-black text-[#0B1B3A]">Fleet Customers</h1>
            <p class="text-xs text-gray-500">Customers who have rented vehicles from your fleet</p>
        </div>
        <div class="bg-white px-4 py-2 rounded-xl border border-gray-200 shadow-2xs text-xs font-bold text-gray-600">
            Total Customers: <span class="text-[#0B1B3A] font-black">{{ $stats['total'] }}</span>
        </div>
    </div>

    <!-- Customers Table -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-gray-600">
                <thead class="bg-[#F5F7FA] text-[11px] font-black text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-3.5">Customer Name</th>
                        <th class="px-5 py-3.5">Email Address</th>
                        <th class="px-5 py-3.5">Phone</th>
                        <th class="px-5 py-3.5">City</th>
                        <th class="px-5 py-3.5 text-center">Your Fleet Bookings</th>
                        <th class="px-5 py-3.5 text-right">Member Since</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium">
                    @forelse($customers as $c)
                        @php
                            $ownerBookingCount = \App\Models\Booking::where(function ($q) use ($owner) {
                                    $q->where('owner_id', $owner->id)
                                      ->orWhereHas('vehicle', fn ($vq) => $vq->where('owner_id', $owner->id));
                                })
                                ->where(function ($q) use ($c) {
                                    $has = false;
                                    if (!empty($c->email)) {
                                        $q->whereRaw('LOWER(customer_email) = ?', [strtolower(trim($c->email))]);
                                        $has = true;
                                    }
                                    if (!empty($c->phone)) {
                                        $has ? $q->orWhere('customer_phone', trim($c->phone)) : $q->where('customer_phone', trim($c->phone));
                                        $has = true;
                                    }
                                    $q->orWhere(function ($sub) use ($c) {
                                        $sub->where('user_id', $c->id)
                                            ->where(function ($em) {
                                                $em->whereNull('customer_email')->orWhere('customer_email', '');
                                            });
                                    });
                                })
                                ->count();
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-blue-50 text-blue-700 font-black text-xs flex items-center justify-center">
                                        {{ strtoupper(substr($c->name, 0, 2)) }}
                                    </div>
                                    <span class="font-extrabold text-[#0B1B3A]">{{ $c->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-semibold text-gray-700">{{ $c->email }}</td>
                            <td class="px-5 py-4 font-mono text-gray-600">{{ $c->phone ?: '—' }}</td>
                            <td class="px-5 py-4 font-medium text-gray-700">{{ $c->city ?: 'Gujarat' }}</td>
                            <td class="px-5 py-4 text-center">
                                <span class="px-2.5 py-1 bg-gray-100 rounded-lg text-xs font-black text-[#0B1B3A]">{{ $ownerBookingCount }}</span>
                            </td>
                            <td class="px-5 py-4 text-right text-gray-400 font-mono text-[11px]">
                                {{ $c->created_at ? $c->created_at->format('d M Y') : '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-gray-400 font-semibold">
                                No customer records found for your fleet vehicles yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($customers->hasPages())
            <div class="px-5 py-3 border-t border-gray-100 bg-[#F5F7FA]">
                {{ $customers->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
