<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TSEL Absensi') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans text-gray-900 antialiased bg-gray-50 flex min-h-screen items-center justify-center">
    <div class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white shadow-md overflow-hidden sm:rounded-lg">
        @yield('content')
    </div>
    @stack('scripts')
</body>
</html>
