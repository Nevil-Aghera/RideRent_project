@props([
    'title' => 'SUPER ADMIN PANEL',
    'route' => null,
])

@php
    $isUserAdmin = str_contains(strtoupper($title), 'USER');
    if (!$route) {
        $route = $isUserAdmin 
            ? route('user-admin.dashboard') 
            : route('super-admin.dashboard');
    }
@endphp

@if($isUserAdmin)
    <!-- User Admin Logo -->
    <a href="{{ $route }}" class="flex items-center justify-center w-full group select-none focus:outline-none transition-transform duration-150 hover:scale-[1.02]">
        <img src="{{ asset('images/logo-user-admin.png') }}"
             srcset="{{ asset('images/logo-user-admin@2x.png') }} 2x, {{ asset('images/logo-user-admin.png') }} 1x"
             alt="RideRent User Admin Panel"
             class="h-10 sm:h-11 w-auto max-w-[170px] object-contain transition-transform duration-200 group-hover:scale-105 drop-shadow-sm"
             loading="eager" />
    </a>
@else
    <!-- Super Admin Logo matching 1st Image Reference -->
    <a href="{{ $route }}" class="flex flex-col items-center justify-center w-full group select-none focus:outline-none transition-transform duration-150 hover:scale-[1.02]">
        <div class="text-center py-1">
            <div class="text-2xl sm:text-[26px] font-black tracking-tight leading-none text-white">
                Ride<span class="text-[#FFC21A]">Rent</span>
            </div>
            <div class="text-[10px] sm:text-[11px] font-black uppercase tracking-wider text-[#FFC21A] mt-1.5 leading-none">
                SUPER ADMIN PANEL
            </div>
        </div>
    </a>
@endif
