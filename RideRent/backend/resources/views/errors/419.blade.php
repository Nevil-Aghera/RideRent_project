<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Expired — RideRent</title>
    <meta http-equiv="refresh" content="2;url=/admin/login">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#0B1B3A] min-h-screen flex items-center justify-center p-4 selection:bg-[#FFC21A] selection:text-[#0B1B3A]">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-gray-100 p-8 sm:p-10 text-center space-y-6">
        <div class="w-16 h-16 rounded-full bg-amber-100 border-4 border-amber-300 text-amber-600 flex items-center justify-center mx-auto text-2xl font-black">
            ⏳
        </div>

        <div class="space-y-2">
            <span class="px-3 py-1 bg-amber-100 text-amber-900 border border-amber-300 rounded-full text-xs font-black uppercase tracking-wider">
                Status 419: Page Expired
            </span>
            <h1 class="text-2xl font-black text-[#0B1B3A] tracking-tight mt-2">
                Session Expired
            </h1>
            <p class="text-xs text-gray-500 max-w-sm mx-auto leading-relaxed">
                Your session was idle or expired. Redirecting you back to the login screen with a fresh session...
            </p>
        </div>

        <div class="pt-2">
            <a href="/admin/login" 
               class="inline-flex items-center justify-center gap-2 w-full py-3 px-5 rounded-2xl bg-[#0B1B3A] hover:bg-[#142B4E] text-[#FFC21A] font-black text-xs transition shadow-md cursor-pointer">
                <span>Go to Admin Login</span>
                <span>&rarr;</span>
            </a>
        </div>

        <p class="text-[11px] text-gray-400">
            Auto-redirecting in 2 seconds...
        </p>
    </div>

    <script>
        setTimeout(function() {
            window.location.href = '/admin/login';
        }, 1500);
    </script>
</body>
</html>
