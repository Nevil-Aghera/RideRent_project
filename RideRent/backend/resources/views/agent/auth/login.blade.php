<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sub-Agent Login — RideRent</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#061a1a] min-h-screen flex items-center justify-center p-4 selection:bg-[#10B981] selection:text-[#061a1a]">

    <!-- Floating Sub-Agent Login Card -->
    <div class="w-full max-w-[420px] bg-white rounded-3xl shadow-2xl border border-teal-900/20 p-8 sm:p-9 relative my-6">

        <!-- Header: RideRent SUB-AGENT PANEL -->
        <div class="text-center">
            <div class="flex items-baseline justify-center">
                <span class="text-3xl font-black text-[#082222] tracking-tight">Ride</span>
                <span class="text-3xl font-black text-[#10B981] tracking-tight">Rent</span>
            </div>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 mt-2">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <p class="text-[11px] font-extrabold uppercase tracking-widest text-emerald-800">Sub-Agent Portal</p>
            </div>
            <p class="text-xs text-gray-500 mt-2 font-medium">City-Wise Fleet &amp; Booking Management</p>
        </div>

        <!-- Alerts -->
        @if(session('error'))
            <div class="mt-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold rounded-xl flex items-start gap-2">
                <svg class="w-4 h-4 shrink-0 mt-0.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(session('success'))
            <div class="mt-4 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-xl flex items-start gap-2">
                <svg class="w-4 h-4 shrink-0 mt-0.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="mt-4 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Login Form -->
        <form action="{{ route('agent.login.submit') }}" method="POST" class="mt-6 space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Sub-Agent Email or Phone
                </label>
                <div class="relative">
                    <input type="text" 
                           name="login" 
                           required 
                           value="{{ old('login', 'subagent01@riderent.com') }}" 
                           placeholder="subagent01@riderent.com" 
                           class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-[#082222] focus:outline-none focus:border-[#10B981] focus:bg-white focus:ring-2 focus:ring-emerald-100 transition">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-gray-700 mb-1.5">
                    Password
                </label>
                <div class="relative">
                    <input type="password" 
                           name="password" 
                           required 
                           value="Admin@123" 
                           placeholder="••••••••" 
                           class="w-full pl-10 pr-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm font-semibold text-[#082222] focus:outline-none focus:border-[#10B981] focus:bg-white focus:ring-2 focus:ring-emerald-100 transition">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer font-semibold text-gray-600">
                    <input type="checkbox" name="remember" class="w-4 h-4 text-emerald-600 rounded border-gray-300 focus:ring-emerald-500">
                    <span>Keep me logged in</span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full py-3.5 bg-[#10B981] hover:bg-[#059669] text-white font-extrabold text-sm rounded-xl shadow-lg shadow-emerald-500/20 transition cursor-pointer flex items-center justify-center gap-2">
                <span>Sign In to Sub-Agent Panel</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </button>
        </form>

        <!-- Sub-Agent Demo Credentials Helper Card -->
        <div class="mt-6 pt-5 border-t border-gray-100 text-xs text-gray-600">
            <p class="font-extrabold text-[11px] text-gray-400 uppercase tracking-wider mb-2">Sub-Agent Credentials:</p>
            <div class="space-y-1.5 bg-emerald-50/60 p-3 rounded-xl border border-emerald-200/60 font-mono text-[11px]">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-emerald-950">City: Ahmedabad</span>
                    <span class="px-1.5 py-0.5 rounded bg-emerald-200/60 text-emerald-800 text-[10px]">Active</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>User:</span>
                    <span class="font-bold">subagent01@riderent.com</span>
                </div>
                <div class="flex justify-between text-gray-700">
                    <span>Pass:</span>
                    <span class="font-bold">Admin@123</span>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 border-t border-gray-100 flex items-center justify-between text-xs text-gray-500">
            <a href="{{ route('admin.login') }}" class="hover:text-[#0B1B3A] font-bold text-gray-600 transition flex items-center gap-1">
                <span class="w-2 h-2 rounded-full bg-amber-400 inline-block"></span>
                <span>Super Admin Login</span>
            </a>
            <a href="http://localhost:5173" class="hover:text-emerald-700 font-semibold transition">
                &larr; Customer Website
            </a>
        </div>
    </div>

</body>
</html>
