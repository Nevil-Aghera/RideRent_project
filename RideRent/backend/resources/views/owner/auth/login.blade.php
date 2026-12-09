<!DOCTYPE html>
<html lang="en" class="h-full bg-[#0B1B3A]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Portal Login - RideRent</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="h-full flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl p-8 shadow-2xl border border-white/20">
        
        <!-- Logo -->
        <div class="text-center mb-6">
            <div class="inline-flex w-14 h-14 rounded-2xl bg-[#0B1B3A] text-[#FFC21A] font-black text-2xl items-center justify-center mb-3 shadow-md">
                RR
            </div>
            <h1 class="text-2xl font-black text-[#0B1B3A]">Ride<span class="text-[#FFC21A]">Rent</span></h1>
            <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mt-1">User Portal Login</p>
        </div>

        @if($errors->any())
            <div class="mb-4 p-3.5 bg-rose-50 border border-rose-200 rounded-xl text-rose-700 text-xs font-bold">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('user.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">User Email</label>
                <input type="email" name="email" value="{{ old('email', 'rajesh@riderent.com') }}" required 
                       placeholder="rajesh@riderent.com"
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase text-gray-500 mb-1">Password</label>
                <input type="password" name="password" value="123456" required 
                       class="w-full bg-[#F5F7FA] border border-gray-200 rounded-xl px-4 py-2.5 text-sm text-[#0B1B3A] focus:outline-none focus:ring-2 focus:ring-[#FFC21A]">
            </div>

            <div class="flex items-center justify-between text-xs pt-1">
                <label class="flex items-center gap-2 cursor-pointer text-gray-600 font-semibold">
                    <input type="checkbox" name="remember" class="rounded text-[#FFC21A]">
                    <span>Remember me</span>
                </label>
            </div>

            <button type="submit" 
                    class="w-full py-3 bg-[#FFC21A] hover:bg-amber-400 text-[#0B1B3A] font-extrabold text-sm rounded-xl shadow-md transition cursor-pointer">
                Sign In to User Portal
            </button>
        </form>

        <div class="mt-6 pt-4 border-t border-gray-100 text-center text-xs text-gray-500 space-y-1">
            <p class="font-bold text-gray-700">Demo User Accounts:</p>
            <p>User 1: <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">rajesh@riderent.com</code> / <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">123456</code></p>
            <p>User 2: <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">kiran@riderent.com</code> / <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">123456</code></p>
            <p>User 3: <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">vikram@riderent.com</code> / <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">123456</code></p>
            <p>User 4: <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">nevil@gmail.com</code> / <code class="text-xs bg-gray-100 px-1.5 py-0.5 rounded">123456</code></p>
        </div>

    </div>

</body>
</html>
