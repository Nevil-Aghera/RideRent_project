<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RideRent — Backend Gateway</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0F1E3A] text-white min-h-screen flex flex-col items-center justify-center p-6 relative overflow-hidden">
    
    <!-- Background Glows -->
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-blue-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="max-w-2xl w-full bg-[#142647] border border-gray-700/60 rounded-3xl p-8 sm:p-12 shadow-2xl text-center relative z-10 backdrop-blur-sm">
        
        <!-- Brand Logo -->
        <div class="inline-flex items-center justify-center w-20 h-20 rounded-2xl bg-gradient-to-br from-[#FDBB2D] to-amber-500 text-[#0F1E3A] mb-6 shadow-lg shadow-amber-500/20">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
            </svg>
        </div>

        <h1 class="text-3xl sm:text-4xl font-black tracking-tight text-white mb-1">
            Ride<span class="text-[#FDBB2D]">Rent</span>
        </h1>
        <p class="text-xs uppercase font-bold tracking-[0.2em] text-gray-400 mb-6">
            Drive Your Freedom
        </p>

        <!-- Status Badge -->
        <div class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm font-semibold rounded-full mb-8 shadow-xs">
            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-pulse"></span>
            <span>Backend is running</span>
            <span class="text-xs text-gray-400 font-normal">• Laravel {{ app()->version() }} • PHP {{ PHP_VERSION }}</span>
        </div>

        <p class="text-gray-300 text-sm sm:text-base leading-relaxed mb-8 max-w-lg mx-auto">
            Welcome to the RideRent central engine. The REST API and internal administrative portal are fully operational and serving active requests.
        </p>

        <!-- 3 Action Buttons -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <!-- 1. Open Admin Panel -->
            <a href="{{ url('/admin/login') }}"
               class="flex items-center justify-center gap-2 px-5 py-3.5 bg-[#FDBB2D] hover:bg-amber-400 text-[#0F1E3A] font-bold text-sm rounded-xl shadow-lg shadow-amber-500/20 hover:scale-105 transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
                <span>Open Admin Panel</span>
            </a>

            <!-- 2. Open Website -->
            <a href="http://localhost:5173" target="_blank" rel="noopener noreferrer"
               class="flex items-center justify-center gap-2 px-5 py-3.5 bg-[#1E6FE0] hover:bg-blue-600 text-white font-bold text-sm rounded-xl shadow-lg shadow-blue-500/20 hover:scale-105 transition duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                </svg>
                <span>Open Website</span>
            </a>

            <!-- 3. API Status -->
            <a href="{{ url('/api/health') }}" target="_blank"
               class="flex items-center justify-center gap-2 px-5 py-3.5 bg-gray-800 hover:bg-gray-700 text-gray-200 border border-gray-600/50 font-bold text-sm rounded-xl hover:scale-105 transition duration-200">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>API Status</span>
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-gray-700/50 flex flex-col sm:flex-row items-center justify-between text-xs text-gray-400 gap-2">
            <span>Database: MariaDB / MySQL (riderent)</span>
            <span>API Host: http://127.0.0.1:8000</span>
        </div>

    </div>

    <!-- Small Footer -->
    <p class="text-xs text-gray-500 mt-8">
        &copy; {{ date('Y') }} RideRent. All rights reserved.
    </p>

</body>
</html>
