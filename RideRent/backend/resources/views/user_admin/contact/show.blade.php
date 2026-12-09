@extends('user_admin.layouts.app')

@section('title', 'Message Details')

@section('content')
<div class="space-y-6 max-w-3xl">

    <div>
        <a href="{{ route('user-admin.contact.index') }}" class="text-xs font-bold text-[#0070F3] hover:underline flex items-center gap-1">
            &larr; Back to Messages
        </a>
        <h1 class="text-2xl font-black text-white mt-1">{{ $message->subject ?: 'Customer Inquiry' }}</h1>
        <p class="text-xs text-gray-400">From {{ $message->name }} ({{ $message->email }})</p>
    </div>

    <div class="bg-[#0B1A38] rounded-2xl border border-white/5 p-6 shadow-xl space-y-4 text-xs">
        <div class="grid grid-cols-2 gap-4 pb-4 border-b border-white/5">
            <div>
                <span class="text-gray-400 block font-semibold">Sender</span>
                <span class="font-bold text-white text-sm">{{ $message->name }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold">Phone</span>
                <span class="font-bold text-gray-200 font-mono">{{ $message->phone ?: 'Not provided' }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold">Email</span>
                <span class="font-bold text-gray-200">{{ $message->email }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold">Date Received</span>
                <span class="font-bold text-gray-200 font-mono">{{ $message->created_at ? $message->created_at->format('d M Y, h:i A') : '—' }}</span>
            </div>
        </div>

        <div>
            <span class="text-gray-400 block font-semibold mb-2">Message Content</span>
            <div class="p-4 bg-[#050E1F] rounded-xl text-gray-200 leading-relaxed text-sm whitespace-pre-wrap border border-white/5">
                {{ $message->message }}
            </div>
        </div>
    </div>

</div>
@endsection
