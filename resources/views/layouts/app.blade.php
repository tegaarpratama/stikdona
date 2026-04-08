<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TSEL Absensi') }}</title>
    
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
        @media (min-width: 1024px) {
            .desktop-ml-72 { margin-left: 18rem; }
            .desktop-ml-20 { margin-left: 5rem; }
        }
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

    @include('layouts.partials.sidebar-karyawan')

    <!-- Main Workspace -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden transition-all duration-300 desktop-ml-72"
         :class="isMobile ? '!ml-0' : (isCollapsed ? 'desktop-ml-20' : 'desktop-ml-72')">
        
        <!-- Premium Header -->
        <header class="h-16 bg-white dark:bg-slate-800 shadow-sm border-b border-gray-200 dark:border-slate-700 flex items-center justify-between px-4 sm:px-6 z-10 transition-colors duration-300">
            <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 text-gray-500 hover:text-gray-900 dark:text-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#CC0000]">
                <span class="sr-only">Buka sidebar</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
            
            <div class="flex-1 flex justify-between lg:justify-end items-center">
                <div class="lg:hidden text-lg font-bold text-[#CC0000]">TSEL Absensi</div>
                
                <div class="flex items-center gap-3 sm:gap-4">
                    <!-- Live Clock (Header) -->
                    <div class="hidden sm:flex items-center gap-2 group px-3 py-1.5 bg-gray-50 dark:bg-slate-900/50 rounded-full border border-gray-100 dark:border-slate-700">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-[#CC0000] transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span class="text-xs font-bold text-gray-600 dark:text-gray-300" id="liveClockHeader">--:-- WIB</span>
                    </div>

                    <!-- Divider -->
                    <div class="h-8 w-px bg-gray-200 dark:bg-slate-700 hidden sm:block"></div>

                    <!-- Profile Info Dropdown -->
                    <div class="relative pl-2" x-data="{ dropdownOpen: false }">
                        <button @click="dropdownOpen = !dropdownOpen" @click.away="dropdownOpen = false" class="flex items-center gap-3 focus:outline-none text-left">
                            <div class="overflow-hidden hidden sm:block text-right">
                                <p class="text-sm font-bold text-gray-900 dark:text-white leading-none capitalize">{{ Auth::user()->name }}</p>
                                <p class="text-[10px] font-medium text-gray-400 uppercase mt-0.5 tracking-wider">{{ Auth::user()->employee_id }}</p>
                            </div>
                            <div class="h-9 w-9 rounded-full bg-red-600 text-white flex items-center justify-center font-bold shadow-md border-2 border-white dark:border-slate-700 overflow-hidden shrink-0 hover:ring-2 hover:ring-red-300 transition-all">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="dropdownOpen" x-transition.opacity.duration.200ms
                            class="absolute right-0 mt-3 w-48 bg-white dark:bg-slate-800 rounded-xl shadow-xl border border-gray-100 dark:border-slate-700 py-1.5 z-50 select-none" x-cloak>
                            
                            @if(Auth::user()->role === 'karyawan')
                                <a href="{{ route('karyawan.profil') }}" class="block px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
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
            </div>
        </header>

        <!-- Page Content Area -->
        <main class="flex-1 overflow-y-auto bg-slate-50 dark:bg-slate-900 p-4 sm:p-6 lg:p-8 transition-colors duration-300">
            <div class="max-w-6xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-[99] space-y-2 pointer-events-none w-full max-w-sm"></div>

    @stack('scripts')
</body>
</html>
