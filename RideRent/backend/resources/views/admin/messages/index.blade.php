@extends('admin.layouts.app')

@section('title', 'Messages Management')
@section('header_title', 'Customer Inquiries')

@section('content')
<div class="space-y-6" x-data="{ deleteModalOpen: false, deleteActionUrl: '', deleteSender: '' }">
    
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Contact Messages</h1>
            <p class="text-xs text-gray-500 mt-1">Review feedback and customer inquiries submitted through the contact form</p>
        </div>

        @if($unreadCount > 0)
            <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-bold rounded-full self-start sm:self-auto flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span>{{ $unreadCount }} Unread {{ $unreadCount === 1 ? 'Message' : 'Messages' }}</span>
            </span>
        @endif
    </div>

    <!-- Search & Filter -->
    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-xs">
        <form method="GET" action="{{ route('admin.messages.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4">
            
            <div class="sm:col-span-2">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Search by sender, email, keyword..."
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
            </div>

            <div>
                <select name="status" class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-3 py-2 text-sm text-[#0F1E3A] focus:outline-none focus:ring-2 focus:ring-[#FDBB2D]">
                    <option value="">All Messages</option>
                    <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread Only</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read Only</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#0F1E3A] hover:bg-[#1B2F55] text-white font-bold text-xs rounded-xl transition">
                    Filter
                </button>
                <a href="{{ route('admin.messages.index') }}" class="p-2 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </a>
            </div>

        </form>
    </div>

    <!-- Messages Table -->
    <div class="bg-white rounded-2xl border border-gray-200/80 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600">
                <thead class="bg-[#F5F7FA] text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                    <tr>
                        <th class="px-6 py-4">Sender</th>
                        <th class="px-6 py-4">Contact</th>
                        <th class="px-6 py-4">Message Snippet</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($messages as $msg)
                        <tr class="hover:bg-gray-50/60 transition {{ !$msg->is_read ? 'bg-amber-50/20 font-medium' : '' }}">
                            
                            <!-- Sender -->
                            <td class="px-6 py-4">
                                <span class="font-bold text-[#0F1E3A] block">{{ $msg->name }}</span>
                                <span class="text-xs text-gray-400">#{{ ($messages->firstItem() ? ($messages->firstItem() + $loop->index) : $loop->iteration) }}</span>
                            </td>

                            <!-- Contact -->
                            <td class="px-6 py-4 text-xs">
                                <div>{{ $msg->email }}</div>
                                <div class="text-gray-400 mt-0.5">{{ $msg->phone ?: 'No phone' }}</div>
                            </td>

                            <!-- Message -->
                            <td class="px-6 py-4 max-w-sm">
                                <p class="text-xs text-gray-700 truncate">{{ $msg->message }}</p>
                            </td>

                            <!-- Date -->
                            <td class="px-6 py-4 text-xs text-gray-500 whitespace-nowrap">
                                {{ $msg->created_at ? $msg->created_at->format('d M, h:i A') : '—' }}
                            </td>

                            <!-- Read / Unread Status -->
                            <td class="px-6 py-4">
                                @if(!$msg->is_read)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">Unread</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-gray-100 text-gray-600">Read</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    
                                    @if(!$msg->is_read)
                                        <form action="{{ route('admin.messages.mark-read', $msg) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg transition" title="Mark as Read">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.messages.show', $msg) }}" 
                                       class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg transition" title="View Full Message">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <button type="button" 
                                            @click="deleteModalOpen = true; deleteActionUrl = '{{ route('admin.messages.destroy', $msg) }}'; deleteSender = '{{ addslashes($msg->name) }}'"
                                            class="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Message">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colSpan="6" class="px-6 py-10 text-center text-gray-400">
                                No contact messages recorded.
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

    <!-- Delete Confirmation Modal (Alpine.js) -->
    <div x-cloak x-show="deleteModalOpen" 
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-gray-100"
             @click.away="deleteModalOpen = false">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-[#0F1E3A]">Delete Inquiry Message</h3>
                    <p class="text-xs text-gray-500 mt-1">Permanently remove message from <span class="font-bold text-gray-800" x-text="deleteSender"></span>?</p>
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
                        Yes, Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
