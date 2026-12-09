<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register — RideRent</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#EEF2F6] min-h-screen flex items-center justify-center p-4 selection:bg-[#256372] selection:text-white">

    <!-- Clean Floating Card (Exact SD EXIM style) -->
    <div class="w-full max-w-[390px] bg-white rounded-3xl shadow-xl shadow-slate-300/60 border border-slate-100 p-7 sm:p-9 relative my-6">

        <!-- Header -->
        <div class="text-center">
            <h1 class="text-2xl font-black tracking-wide text-[#1B5265]">RideRent</h1>
            <p class="text-xs text-slate-400 mt-1 font-medium">Vehicle Rental Admin Panel</p>
        </div>

        <!-- Pill Switcher (Login / Register) -->
        <div class="bg-[#F1F5F9] p-1 rounded-xl flex items-center justify-between mt-6 mb-6 border border-slate-200/60">
            <a href="{{ route('admin.login') }}" 
               class="flex-1 py-1.5 px-4 rounded-lg text-xs font-semibold transition-all text-slate-400 hover:text-slate-600 text-center">
                Login
            </a>
            <div class="flex-1 py-1.5 px-4 rounded-lg text-xs font-bold transition-all bg-white text-[#1B5265] shadow-sm text-center">
                Register
            </div>
        </div>

        <!-- Alerts -->
        @if(session('error'))
            <div class="p-3 mb-4 bg-rose-50 border border-rose-200 text-rose-600 text-xs font-semibold rounded-xl">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 mb-4 bg-rose-50 border border-rose-200 text-rose-600 text-xs rounded-xl space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- ================= REGISTER FORM ================= -->
        <form action="{{ route('admin.register.submit') }}" method="POST" class="space-y-4">
            @csrf

            <!-- USERNAME -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                    USERNAME
                </label>
                <input type="text" 
                       name="name" 
                       value="{{ old('name', 'admin') }}" 
                       required 
                       autocomplete="username"
                       placeholder="admin"
                       class="w-full bg-[#EBF2FA] border border-blue-100/90 rounded-xl px-4 py-2.5 text-sm text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-[#1B5265]/25 focus:border-[#1B5265] transition">
            </div>

            <!-- EMAIL ADDRESS -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                    EMAIL ADDRESS
                </label>
                <input type="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="admin@riderent.com"
                       class="w-full bg-white border border-slate-200 rounded-xl px-4 py-2.5 text-sm text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-[#1B5265]/25 focus:border-[#1B5265] transition">
            </div>

            <!-- PASSWORD with Show/Hide toggle -->
            <div>
                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1.5">
                    PASSWORD
                </label>
                <div class="relative">
                    <input type="password" 
                           id="registerPassword"
                           name="password" 
                           required 
                           placeholder="••••"
                           class="w-full bg-[#EBF2FA] border border-blue-100/90 rounded-xl pl-4 pr-10 py-2.5 text-sm text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-[#1B5265]/25 focus:border-[#1B5265] transition">
                    
                    <!-- Show / Hide Password Button -->
                    <button type="button" 
                            tabindex="-1"
                            onclick="togglePasswordVisibility('registerPassword', 'eyeIconReg')" 
                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 focus:outline-none transition"
                            title="Show / Hide Password">
                        <svg id="eyeIconReg" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Create account Button -->
            <button type="submit" 
                    class="w-full mt-6 py-2.5 bg-[#256372] hover:bg-[#1D525F] active:scale-[0.99] text-white font-bold text-sm rounded-xl shadow-md shadow-[#256372]/20 transition duration-150">
                Create account
            </button>
        </form>

        <div class="text-center mt-5">
            <a href="http://localhost:5173" class="text-[11px] font-semibold text-slate-400 hover:text-[#1B5265] transition">
                &larr; Back to Website
            </a>
        </div>

    </div>

    <script>
        function togglePasswordVisibility(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;

            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                `;
                icon.classList.add('text-[#256372]');
            } else {
                input.type = 'password';
                icon.innerHTML = `
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                `;
                icon.classList.remove('text-[#256372]');
            }
        }
    </script>
</body>
</html>
