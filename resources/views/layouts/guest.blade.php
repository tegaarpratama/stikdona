<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'PORTAL ABSENSI STIKES DONA') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans text-gray-900 antialiased bg-slate-50 flex min-h-screen items-center justify-center relative overflow-hidden">
    <!-- Decorative background elements -->
    <div class="absolute top-[-20%] left-[-10%] w-[50%] h-[50%] bg-emerald-400/20 rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-[-20%] right-[-10%] w-[60%] h-[60%] bg-blue-500/10 rounded-full blur-[140px] pointer-events-none"></div>

    <div class="w-full sm:max-w-md z-10 mx-4 px-8 py-10 bg-white/70 backdrop-blur-2xl border border-white/50 shadow-[0_8px_30px_rgb(0,0,0,0.08)] overflow-hidden rounded-3xl">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
