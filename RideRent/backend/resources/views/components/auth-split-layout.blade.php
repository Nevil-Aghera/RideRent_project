@props([
    'title' => null,
    'pageTitle' => null,
    'subtitle' => null,
    'showHeading' => true,
    'isUserAdmin' => false,
    'badge' => null,
    'switchText' => null,
    'switchLink' => null,
    'switchUrl' => null,
    'showFooter' => true,
    'action' => '',
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?: ($title ?: 'Super Admin Login') }} — RideRent</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <!-- Preload Vehicle Banner -->
    <link rel="preload" as="image" href="{{ asset('images/auth-banner.webp') }}" type="image/webp">

    <!-- Tailwind & Fonts -->
    <script src="{{ asset('js/tailwindcss.js') }}"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#F0F4F8] flex items-center justify-center p-4 sm:p-6 md:p-8 relative overflow-x-hidden selection:bg-[#FF7A00] selection:text-white">

    <!-- Decorative Background Shapes Matching Mockup -->
    <!-- Top-Right Swoosh -->
    <div class="fixed -top-16 -right-16 w-80 h-80 sm:w-96 sm:h-96 pointer-events-none z-0">
        <svg viewBox="0 0 400 400" fill="none" class="w-full h-full">
            <path d="M400,0 C220,40 140,180 140,400" stroke="#FF7A00" stroke-width="28" stroke-linecap="round" opacity="0.85"/>
            <path d="M400,70 C250,110 180,220 180,400" stroke="#FF9933" stroke-width="12" stroke-linecap="round" opacity="0.4"/>
        </svg>
    </div>

    <!-- Bottom-Left Swoosh -->
    <div class="fixed -bottom-16 -left-16 w-80 h-80 sm:w-96 sm:h-96 pointer-events-none z-0">
        <svg viewBox="0 0 400 400" fill="none" class="w-full h-full">
            <path d="M0,400 C180,360 260,220 260,0" stroke="#FF7A00" stroke-width="32" stroke-linecap="round" opacity="0.85"/>
            <path d="M0,330 C150,290 220,180 220,0" stroke="#0B1B3A" stroke-width="16" stroke-linecap="round" opacity="0.25"/>
        </svg>
    </div>

    <!-- Main Auth Card: Matching Exact Target Mockup -->
    <div class="max-w-[960px] w-full bg-white rounded-3xl sm:rounded-[32px] shadow-2xl border border-gray-100 p-5 sm:p-7 md:p-8 flex flex-col md:flex-row items-stretch gap-6 sm:gap-8 relative z-10 my-auto">
        
        <!-- LEFT COLUMN: Vehicle Banner with Tagline -->
        <div class="hidden md:block md:w-[48%] w-full rounded-2xl sm:rounded-[24px] overflow-hidden relative shadow-md bg-slate-900 shrink-0 min-h-[480px]">
            <img src="{{ asset('images/auth-banner.jpg') }}?v=8" 
                 alt="Drive Your Journey With RideRent" 
                 loading="eager"
                 fetchpriority="high"
                 decoding="sync"
                 class="absolute inset-0 w-full h-full object-cover object-[15%_center]" />
        </div>

        <!-- RIGHT COLUMN: Login Form Content -->
        <div class="md:w-[52%] w-full flex flex-col justify-center px-1 sm:px-4 py-1">
            
            <!-- Logo at Top -->
            <div class="text-center mb-3">
                <a href="{{ url('/') }}" class="inline-block focus:outline-none transition-transform duration-150 hover:scale-105">
                    <img src="{{ asset('images/logo-login.png') }}?v=3" 
                         alt="RideRent" 
                         class="h-14 sm:h-16 w-auto object-contain mx-auto" />
                </a>
            </div>

            <!-- Title: Rendered only when title is present and showHeading is true -->
            @if($showHeading && !empty($title))
            <div class="text-center mb-5">
                <h1 class="text-2xl sm:text-[26px] font-black text-[#0B1B3A] tracking-tight">
                    {{ $title }}
                </h1>
                @if(!empty($subtitle))
                <p class="text-xs text-gray-400 font-medium mt-1">
                    {{ $subtitle }}
                </p>
                @endif
            </div>
            @endif

            <!-- Session Info / Expired Alert Matching Reference Image -->
            @if(session('info') || session('status') || session('expired'))
                <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl mb-3 flex items-start gap-2 text-xs text-rose-700 font-medium">
                    <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01" />
                    </svg>
                    <span>{{ session('info') ?: (session('status') ?: session('expired')) }}</span>
                </div>
            @endif

            <!-- Global Error Alerts -->
            @if(session('error') || (isset($errors) && $errors->any()))
                <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl mb-3 flex items-start gap-2 text-xs text-rose-700 font-medium">
                    <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01" />
                    </svg>
                    <span>{{ session('error') ?: ($errors->first() ?? 'Authentication error') }}</span>
                </div>
            @endif

            <!-- Global Success Alerts -->
            @if(session('success'))
                <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-xl mb-3 flex items-start gap-2 text-xs text-emerald-700 font-medium">
                    <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Form Slot -->
            {{ $slot }}

            <!-- OR Divider -->
            <div class="relative flex py-3.5 items-center">
                <div class="flex-grow border-t border-gray-200"></div>
                <span class="flex-shrink mx-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">or</span>
                <div class="flex-grow border-t border-gray-200"></div>
            </div>

            <!-- Back to Website Link Matching Mockup -->
            <div class="text-center mb-3">
                <a href="http://localhost:5173" class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold text-[#0B1B3A] hover:text-[#FF7A00] transition">
                    <span class="w-5 h-5 rounded-full border border-gray-300 flex items-center justify-center text-xs text-gray-500">←</span>
                    <span>Back to Website</span>
                </a>
            </div>

            <!-- Switch Portal / Register Link -->
            @if($switchUrl && $switchText)
                <div class="text-center text-xs text-gray-500 mb-2">
                    <a href="{{ $switchUrl }}" class="font-bold text-[#0B1B3A] hover:text-[#FF7A00] transition underline underline-offset-2">
                        {{ $switchText }}
                    </a>
                </div>
            @endif

            <!-- Footer Copyright -->
            <p class="text-[11px] text-gray-400 text-center mt-3 font-normal">
                © 2025 <strong class="font-semibold text-gray-600">RideRent</strong>. All rights reserved.
            </p>

        </div>

    </div>

    <!-- Zero-Latency Vanilla JS Password Toggle -->
    <script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        const eyeOpen = btn.querySelector('.eye-open');
        const eyeClosed = btn.querySelector('.eye-closed');
        if (eyeOpen && eyeClosed) {
            eyeOpen.classList.toggle('hidden', !isPassword);
            eyeClosed.classList.toggle('hidden', isPassword);
        }
    }
    </script>
</body>
</html>
