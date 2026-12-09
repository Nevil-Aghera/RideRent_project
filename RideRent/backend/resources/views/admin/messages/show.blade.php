@extends('admin.layouts.app')

@section('title', 'Message #' . $message->id)
@section('header_title', 'View Message')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-black text-[#0F1E3A]">Inquiry #{{ $message->id }}</h1>
            <p class="text-xs text-gray-500 mt-1">Submitted on {{ $message->created_at->format('d M Y, h:i A') }}</p>
        </div>
        <a href="{{ route('admin.messages.index') }}" 
           class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition">
            &larr; Back to Messages
        </a>
    </div>

    <div class="bg-white rounded-2xl p-6 sm:p-8 border border-gray-200/80 shadow-xs space-y-6">
        
        <!-- Sender Meta -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-[#F5F7FA] rounded-xl text-xs text-gray-600">
            <div>
                <span class="block font-bold text-gray-400 uppercase">Sender Name</span>
                <p class="text-sm font-bold text-[#0F1E3A] mt-0.5">{{ $message->name }}</p>
            </div>
            <div>
                <span class="block font-bold text-gray-400 uppercase">Email</span>
                <p class="text-sm font-semibold text-[#0F1E3A] mt-0.5">{{ $message->email }}</p>
            </div>
            <div>
                <span class="block font-bold text-gray-400 uppercase">Phone</span>
                <p class="text-sm font-semibold text-[#0F1E3A] mt-0.5">{{ $message->phone ?: 'Not specified' }}</p>
            </div>
        </div>

        <!-- Body -->
        <div>
            <h3 class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-2">Message Content</h3>
            <div class="p-5 bg-white border border-gray-200 rounded-xl text-sm text-[#0F1E3A] leading-relaxed whitespace-pre-line">
                {{ $message->message }}
            </div>
        </div>

        <!-- Actions -->
        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
            <a href="mailto:{{ $message->email }}" 
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#1E6FE0] hover:bg-blue-600 text-white font-bold text-xs rounded-xl shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                <span>Reply via Email</span>
            </a>

            <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="px-4 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs rounded-xl transition">
                    Delete Inquiry
                </button>
            </form>
        </div>

    </div>

</div>
@endsection
