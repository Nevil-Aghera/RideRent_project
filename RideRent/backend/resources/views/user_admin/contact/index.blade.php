@extends('user_admin.layouts.app')

@section('title', 'Contact Messages')
@section('header_title', 'Inquiries & Messages')

@section('content')
<div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0B1B3A] tracking-tight">
                Customer Inquiries &amp; Messages
            </h1>
            <p class="text-xs sm:text-sm text-gray-500 font-normal mt-0.5">
                Contact form submissions from the customer website.
            </p>
        </div>
    </div>

    <!-- Contact Messages Table in White Theme -->
    <div class="bg-white rounded-2xl shadow-xs border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs whitespace-nowrap">
                <thead>
                    <tr class="bg-white border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="py-3.5 px-4">Sender Name</th>
                        <th class="py-3.5 px-4">Email &amp; Phone</th>
                        <th class="py-3.5 px-4">Subject</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4 text-right">Received</th>
                        <th class="py-3.5 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($messages as $m)
                        <tr class="hover:bg-gray-50/70 transition {{ !$m->is_read ? 'bg-amber-50/40' : '' }}">
                            <td class="py-3.5 px-4 font-bold text-[#0B1B3A]">
                                {{ $m->name }}
                            </td>
                            <td class="py-3.5 px-4 text-gray-600">
                                <div>{{ $m->email }}</div>
                                <div class="text-[11px] text-gray-400 font-mono">{{ $m->phone ?: 'No phone' }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-gray-700 font-medium">
                                {{ $m->subject ?: 'General Inquiry' }}
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                @if($m->is_read)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600 border border-gray-200">Read</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">New</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right text-gray-500 text-[11px]">
                                {{ $m->created_at ? $m->created_at->diffForHumans() : 'Recently' }}
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('user-admin.contact.show', $m->id) }}" 
                                   class="px-2.5 py-1 rounded-lg bg-gray-100 hover:bg-gray-200 text-[#0B1B3A] text-xs font-bold transition">
                                    Read
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-gray-400">
                                No contact messages found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($messages->hasPages())
            <div class="p-4 border-t border-gray-100">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
