<x-auth-split-layout 
    title="User Admin Login" 
    subtitle="Access your admin dashboard"
    :isUserAdmin="false"
    switchText="Are you a Super Admin? Sign In here"
    :switchUrl="route('super-admin.login')">

    <!-- User Admin Login Form -->
    <form action="{{ route('user-admin.login.submit') }}" method="POST" class="space-y-3.5">
        @csrf

        <!-- Username Field with Left Person Icon -->
        <div class="relative">
            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                </svg>
            </div>
            <input type="text" 
                   id="login" 
                   name="login" 
                   value="{{ old('login', old('username', 'useradmin')) }}" 
                   required 
                   autofocus
                   autocomplete="username"
                   placeholder="Username"
                   class="w-full h-[52px] bg-white pl-12 pr-4 text-sm font-medium rounded-xl border border-gray-200 text-[#0B1B3A] placeholder-gray-400 transition focus:outline-none focus:border-[#FF7A00] focus:ring-2 focus:ring-[#FF7A00]/20" />
        </div>

        <!-- Password Field with Left Lock Icon & Right Eye Toggle -->
        <div class="relative">
            <div class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                </svg>
            </div>
            <input type="password" 
                   id="password" 
                   name="password" 
                   value="{{ old('password', '1234') }}"
                   required 
                   autocomplete="current-password"
                   placeholder="Password"
                   class="w-full h-[52px] bg-white pl-12 pr-12 text-sm font-medium rounded-xl border border-gray-200 text-[#0B1B3A] placeholder-gray-400 transition focus:outline-none focus:border-[#FF7A00] focus:ring-2 focus:ring-[#FF7A00]/20" />
            <button type="button" 
                    onclick="togglePassword('password', this)" 
                    class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#0B1B3A] transition p-1 cursor-pointer">
                <!-- Closed Eye -->
                <svg class="w-5 h-5 eye-closed" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                </svg>
                <!-- Open Eye -->
                <svg class="w-5 h-5 eye-open hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>

        <!-- Orange Sign In Button Matching Target Design -->
        <button type="submit" 
                class="w-full h-[52px] bg-gradient-to-r from-[#FF7A00] to-[#FF5500] hover:from-[#FF6E00] hover:to-[#E64C00] text-white font-bold text-base rounded-xl shadow-md transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer select-none hover:shadow-lg active:scale-[0.99] mt-3">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" transform="rotate(180 12 12)" />
            </svg>
            <span>Sign In</span>
        </button>
    </form>

</x-auth-split-layout>
