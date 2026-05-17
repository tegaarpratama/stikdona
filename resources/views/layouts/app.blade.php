<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PORTAL ABSENSI STIKES DONA') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    
    <!-- AlpineJS & Vite -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Dark Mode Script (Prevent Flash) -->
    <script>
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }

        function toggleDarkMode() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.theme = isDark ? 'dark' : 'light';
            window.dispatchEvent(new CustomEvent('dark-mode-toggled', { detail: { isDark } }));
        }
    </script>

    @stack('styles')
    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="antialiased min-h-screen bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 flex transition-colors duration-300" x-data="{ 
    sidebarOpen: false, 
    _isCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
    isMobile: window.innerWidth < 1024,
    get isCollapsed() { return this._isCollapsed && !this.isMobile; },
    toggleCollapse() {
        this._isCollapsed = !this._isCollapsed;
        localStorage.setItem('sidebarCollapsed', this._isCollapsed);
    }
}" @resize.window="isMobile = window.innerWidth < 1024">
    
    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false" x-cloak></div>

    @include('layouts.partials.sidebar-mahasiswa')

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden transition-all duration-300 w-full">
        <!-- Premium Header -->
        <header class="h-16 bg-gradient-to-r from-emerald-600 to-teal-500 shadow-sm flex items-center justify-between px-4 sm:px-6 z-10 transition-colors duration-300">
            <button @click="sidebarOpen = true" class="p-2 -ml-2 text-white hover:bg-white/10 rounded-md focus:outline-none transition-colors">
                <span class="sr-only">Buka sidebar</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            <div class="flex-1 flex justify-center items-center">
                <!-- Center Logo -->
                <div class="h-10 w-10 bg-white rounded-full p-1 flex items-center justify-center shadow-sm">
                    <img src="{{ asset('images/te4992t407-telkom-indonesia-logo-telkom-indonesia-tlk-market-capitalization.png') }}" alt="Logo" class="h-full w-auto object-contain">
                </div>
            </div>

            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Profile Info Dropdown -->
                <div class="relative" x-data="{ dropdownOpen: false }">
                    <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="flex items-center focus:outline-none">
                        <div class="h-9 w-9 rounded-full bg-slate-200 text-slate-600 flex items-center justify-center font-bold shadow-sm border border-white/20 overflow-hidden shrink-0 hover:ring-2 hover:ring-white transition-all">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </button>

                    <!-- Dropdown Menu -->
                    <div x-show="dropdownOpen" x-transition.opacity.duration.200ms
                        class="absolute right-0 mt-3 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-gray-100 dark:border-slate-700 py-1.5 z-50 select-none" x-cloak>
                        
                        @if(Auth::user()->role === 'mahasiswa')
                            <a href="{{ route('mahasiswa.profil') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                Lihat Profil
                            </a>
                            <div class="border-t border-gray-100 dark:border-slate-700 my-1"></div>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                                Keluar Sesi
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 dark:bg-slate-900 transition-colors duration-300 pb-20 lg:pb-0 relative">
            @yield('content')
        </main>

        <!-- Mobile Bottom Navigation -->
        <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-slate-800 border-t border-gray-200 dark:border-slate-700 flex justify-around items-center h-16 px-2 pb-safe lg:hidden z-40">
            <a href="{{ route('mahasiswa.beranda') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 dark:text-gray-400 hover:text-emerald-500 dark:hover:text-emerald-400 {{ request()->routeIs('mahasiswa.beranda') ? 'text-emerald-500 dark:text-emerald-400' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
                <span class="text-[10px] font-medium">Home</span>
            </a>
            <a href="{{ route('mahasiswa.absen') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 dark:text-gray-400 hover:text-emerald-500 dark:hover:text-emerald-400 {{ request()->routeIs('mahasiswa.absen') ? 'text-emerald-500 dark:text-emerald-400' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-[10px] font-medium">Absen</span>
            </a>
            <a href="{{ route('mahasiswa.izin.index') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 dark:text-gray-400 hover:text-emerald-500 dark:hover:text-emerald-400 {{ request()->routeIs('mahasiswa.izin.*') ? 'text-emerald-500 dark:text-emerald-400' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-[10px] font-medium">Cuti</span>
            </a>
            <a href="{{ route('mahasiswa.riwayat') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 dark:text-gray-400 hover:text-emerald-500 dark:hover:text-emerald-400 {{ request()->routeIs('mahasiswa.riwayat') ? 'text-emerald-500 dark:text-emerald-400' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span class="text-[10px] font-medium">History</span>
            </a>
            <a href="{{ route('mahasiswa.profil') }}" class="flex flex-col items-center justify-center w-full h-full text-gray-500 dark:text-gray-400 hover:text-emerald-500 dark:hover:text-emerald-400 {{ request()->routeIs('mahasiswa.profil') ? 'text-emerald-500 dark:text-emerald-400' : '' }}">
                <svg class="w-6 h-6 mb-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-[10px] font-medium">Profil</span>
            </a>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-[99] space-y-2 pointer-events-none w-full max-w-sm"></div>

    @stack('scripts')
</body>
</html>
