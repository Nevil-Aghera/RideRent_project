<x-auth-split-layout 
    title="User Admin Register" 
    subtitle="Create your user admin account"
    :showFooter="true"
    switchText="Are you a Super Admin? Register here"
    :switchUrl="route('super-admin.register')">

    <x-slot:icon>
        <div class="w-6 h-6 rounded-lg bg-amber-50 text-[#FFC21A] flex items-center justify-center shrink-0 shadow-2xs">
            <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/>
            </svg>
        </div>
    </x-slot:icon>

    <!-- User Admin Register Form -->
    <form action="{{ route('user-admin.register.submit') }}" method="POST" class="space-y-3">
        @csrf

        <!-- Username Field -->
        <div>
            <label for="name" class="block text-xs font-bold text-gray-600 mb-1">
                Username
            </label>
            <div class="relative">
                <input type="text" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}" 
                       required 
                       autofocus
                       placeholder="Enter username"
                       class="w-full h-[46px] bg-[#F4F7FA] pl-4 pr-11 text-xs sm:text-sm rounded-[14px] border border-[#E2E8F0] font-semibold text-[#0B1B3A] transition focus:outline-none focus:bg-white focus:border-[#FFC21A] focus:ring-2 focus:ring-[#FFC21A]/20" />
                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-xs font-bold text-gray-600 mb-1">
                Email Address
            </label>
            <div class="relative">
                <input type="email" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       placeholder="Enter email address"
                       class="w-full h-[46px] bg-[#F4F7FA] pl-4 pr-11 text-xs sm:text-sm rounded-[14px] border border-[#E2E8F0] font-semibold text-[#0B1B3A] transition focus:outline-none focus:bg-white focus:border-[#FFC21A] focus:ring-2 focus:ring-[#FFC21A]/20" />
                <div class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 pointer-events-none">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Password Field -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <label for="password" class="block text-xs font-bold text-gray-600">
                    Password
                </label>
            </div>
            <div class="relative">
                <input type="password" 
                       id="password" 
                       name="password" 
                       required 
                       placeholder="Enter password"
                       class="w-full h-[46px] bg-[#F4F7FA] pl-4 pr-11 text-xs sm:text-sm rounded-[14px] border border-[#E2E8F0] font-semibold text-[#0B1B3A] transition focus:outline-none focus:bg-white focus:border-[#FFC21A] focus:ring-2 focus:ring-[#FFC21A]/20" />
                <button type="button" 
                        onclick="togglePassword('password', this)" 
                        class="absolute right-3.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-[#0B1B3A] transition p-1 cursor-pointer">
                    <!-- Closed Eye -->
                    <svg class="w-4 h-4 eye-closed" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                    </svg>
                    <!-- Open Eye -->
                    <svg class="w-4 h-4 eye-open hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Yellow Submit Button -->
        <button type="submit" 
                class="w-full h-[48px] bg-[#FFC21A] hover:bg-amber-400 text-[#0B1B3A] font-extrabold text-sm rounded-[14px] shadow-md transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer select-none hover:shadow-lg active:scale-[0.99] mt-2">
            <span>Create User Admin Account</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </button>

        <!-- Back to Login Link -->
        <div class="text-center text-xs text-gray-500 pt-1">
            Already have an account? 
            <a href="{{ route('user-admin.login') }}" class="font-bold text-[#0B1B3A] hover:text-[#FFC21A] transition underline underline-offset-2">
                Sign In here
            </a>
        </div>
    </form>

</x-auth-split-layout>
