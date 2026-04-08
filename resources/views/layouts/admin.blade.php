<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'TSEL Absensi') }} - Admin Panel</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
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
            // Dispatch event for other components (like Alpine.js sidebar toggle)
            window.dispatchEvent(new CustomEvent('dark-mode-toggled', { detail: { isDark } }));
        }
    </script>
    
    <!-- AlpineJS for Alpine components in UI -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
        [x-cloak] { display: none !important; }
        @media (min-width: 1024px) {
            .desktop-ml-72 { margin-left: 18rem; }
            .desktop-ml-20 { margin-left: 5rem; }
        }
        /* Premium Blur Transition */
        .page-blur {
            filter: blur(8px) saturate(120%);
            pointer-events: none;
            user-select: none;
            transition: filter 0.4s ease-in-out;
        }
        .content-transition {
            transition: filter 0.4s ease-in-out;
        }
    </style>
    @stack('styles')
</head>
<body class="antialiased min-h-screen bg-slate-50 dark:bg-slate-900 text-slate-800 dark:text-slate-200 transition-colors duration-300" x-data="{ 
    sidebarOpen: false, 
    _isCollapsed: localStorage.getItem('sidebarCollapsed') === 'true',
    isMobile: window.innerWidth < 1024,
    get isCollapsed() { return this._isCollapsed && !this.isMobile; },
    toggleCollapse() {
        this._isCollapsed = !this._isCollapsed;
        localStorage.setItem('sidebarCollapsed', this._isCollapsed);
    },
    // Global Modals State with Auto-Open Logic
    modalAdd: {{ ($errors->any() && !session('edit_id') || request()->has('add')) ? 'true' : 'false' }},
    modalEdit: {{ (session('edit_id') || ($errors->any() && session('edit_id'))) ? 'true' : 'false' }},
    modalDelete: false,
    modalToggle: false,
    selectedEmp: {
        id: '{{ old('edit_id', '') }}',
        name: '{{ old('name', '') }}',
        email: '{{ old('email', '') }}',
        department: '{{ old('department', '') }}',
        position: '{{ old('position', '') }}',
        shift_id: '{{ old('shift_id', '') }}',
        is_active: '{{ old('is_active', '1') }}'
    },
    selectedLoc: { id: null, name: '', action: '' }
}" @resize.window="isMobile = window.innerWidth < 1024">

    <!-- App Shell Wrapper (Included in blur) -->
    <div class="min-h-screen flex content-transition overflow-x-hidden" :class="(modalAdd || modalEdit || modalDelete || modalToggle) ? 'page-blur' : ''">
        <!-- Sidebar Backdrop for Mobile -->
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-gray-900/50 backdrop-blur-sm lg:hidden" @click="sidebarOpen = false" x-cloak></div>

        @include('layouts.partials.sidebar-admin')

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300 desktop-ml-72"
             :class="isMobile ? '!ml-0' : (isCollapsed ? 'desktop-ml-20' : 'desktop-ml-72')">
            
            <!-- Header -->
            <header class="h-16 bg-white dark:bg-slate-800 shadow-sm border-b border-gray-200 dark:border-slate-700 flex items-center justify-between px-4 sm:px-6 z-10 transition-colors duration-300 sticky top-0">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 -ml-2 text-gray-500 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-inset focus:ring-[#CC0000]">
                    <span class="sr-only">Open sidebar</span>
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                
                <div class="flex-1 flex justify-between lg:justify-end items-center">
                    <div class="lg:hidden text-lg font-bold text-gray-800 dark:text-white">Admin Panel</div>
                    <div class="flex items-center gap-2 sm:gap-4">
                        <!-- Notifications -->
                        <button class="p-2 text-gray-400 hover:text-gray-600 relative transition-colors">
                            <span class="sr-only">View notifications</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span id="notif-badge-dot" class="absolute top-2 right-2 h-2.5 w-2.5 rounded-full bg-[#CC0000] border-2 border-white dark:border-slate-800" style="display: none;"></span>
                        </button>

                        <!-- Divider -->
                        <div class="h-8 w-px bg-gray-200 dark:bg-slate-700 hidden sm:block"></div>

                        <!-- Profile Dropdown -->
                        <div x-data="{ open: false }" class="relative ml-2">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-3 p-1 rounded-full hover:bg-gray-50 dark:hover:bg-slate-700 transition-all focus:outline-none focus:ring-2 focus:ring-[#CC0000]/20" id="user-menu-button">
                                <div class="overflow-hidden hidden sm:block text-right mr-1">
                                    <p class="text-sm font-bold text-gray-900 dark:text-white leading-none">{{ Auth::guard('admin')->user()->username }}</p>
                                    <p class="text-[10px] font-medium text-gray-400 uppercase mt-0.5 tracking-wider">Administrator</p>
                                </div>
                                <div class="h-9 w-9 rounded-full bg-red-600 text-white flex items-center justify-center font-bold shadow-md border-2 border-white overflow-hidden shrink-0">
                                    @if(Auth::guard('admin')->user()->image)
                                        <img src="{{ asset('storage/' . Auth::guard('admin')->user()->image) }}" alt="Profile" class="h-full w-full object-cover">
                                    @else
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    @endif
                                </div>
                                <svg class="h-4 w-4 text-gray-400 hidden sm:block transition-transform duration-200" :class="open ? 'rotate-180' : ''" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" x-cloak
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 class="absolute right-0 mt-2 w-56 rounded-xl bg-white dark:bg-slate-800 shadow-2xl border border-gray-100 dark:border-slate-700 focus:outline-none z-50 overflow-hidden divide-y divide-gray-100 dark:divide-slate-700">
                                
                                <div class="px-4 py-3">
                                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">SIGNED IN AS</p>
                                    <p class="text-sm font-bold text-gray-900 dark:text-white truncate leading-tight">{{ Auth::guard('admin')->user()->username }}</p>
                                    <p class="text-xs text-gray-400 truncate mt-0.5">{{ Auth::guard('admin')->user()->email }}</p>
                                </div>

                                <div class="py-1">
                                    <a href="{{ route('admin.profile') }}" class="group flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                                        <svg class="mr-3 h-5 w-5 text-gray-400 group-hover:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                        Profile
                                    </a>
                                </div>

                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="group flex w-full items-center px-4 py-3 text-sm text-red-600 font-bold hover:bg-red-50 dark:hover:bg-red-900/10 transition-colors">
                                            <svg class="mr-3 h-6 w-6 text-red-500 group-hover:text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            Log Out Panel
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Scrollable Area -->
            <main class="flex-1 overflow-y-auto bg-slate-50 dark:bg-slate-900 relative p-4 sm:p-6 lg:p-8 transition-colors duration-300">
                <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2 pointer-events-none w-full max-sm"></div>
                @yield('content')
            </main>
            
        </div>
    </div>

    @stack('modals')
    @stack('scripts')
</body>
</html>
