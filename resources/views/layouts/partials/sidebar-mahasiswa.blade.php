<!-- Sidebar (Responsive Drawer) -->
<aside :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', isCollapsed ? 'lg:w-20' : 'lg:w-72']"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-800 shadow-2xl transition-all duration-300 ease-in-out lg:translate-x-0 lg:sticky lg:top-0 lg:flex-shrink-0 border-r border-gray-100 dark:border-slate-700 flex flex-col h-screen">

    <!-- Header Sidebar (Profile Info) -->
    <div class="pt-6 pb-4 px-6 flex items-start justify-between relative">
        <div class="flex items-center gap-3">
            <div class="h-12 w-12 rounded-full bg-slate-200 dark:bg-slate-700 text-slate-500 dark:text-slate-400 flex items-center justify-center font-bold overflow-hidden shrink-0">
                <svg class="w-8 h-8 text-slate-400 dark:text-slate-500 mt-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                </svg>
            </div>
            <div class="flex flex-col" x-show="!isCollapsed">
                <h3 class="text-[15px] font-bold text-slate-800 dark:text-white leading-tight">{{ Auth::user()->name }}</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">{{ Auth::user()->employee_id }}</p>
            </div>
        </div>
        
        <button @click="sidebarOpen = false"
            class="lg:hidden text-purple-600 dark:text-purple-400 hover:text-purple-800 dark:hover:text-purple-300 focus:outline-none p-1">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto py-4 px-4 space-y-2 custom-scrollbar">
        <div class="text-[13px] font-medium text-slate-500 dark:text-slate-400 mb-3 px-2" x-show="!isCollapsed">Absen</div>

        <a href="{{ route('mahasiswa.beranda') }}"
            class="group flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-500 dark:hover:text-emerald-400">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 shadow-md shadow-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                </svg>
            </div>
            <span x-show="!isCollapsed">Home</span>
        </a>

        <a href="{{ route('mahasiswa.absen') }}"
            class="group flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 {{ request()->routeIs('mahasiswa.absen') ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400' : 'text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-500 dark:hover:text-emerald-400' }}">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 shadow-md shadow-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <span x-show="!isCollapsed">Absen</span>
        </a>

        <a href="{{ route('mahasiswa.izin.index') }}"
            class="group flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-500 dark:hover:text-emerald-400">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 shadow-md shadow-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <span x-show="!isCollapsed">Izin</span>
        </a>

        <a href="{{ route('mahasiswa.izin.index') }}"
            class="group flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-500 dark:hover:text-emerald-400">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 shadow-md shadow-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <span x-show="!isCollapsed">Cuti</span>
        </a>

        <a href="{{ route('mahasiswa.riwayat') }}"
            class="group flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-500 dark:hover:text-emerald-400">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 shadow-md shadow-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
            </div>
            <span x-show="!isCollapsed">History</span>
        </a>

        <a href="{{ route('mahasiswa.profil') }}"
            class="group flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 text-slate-700 dark:text-slate-300 hover:bg-emerald-50 dark:hover:bg-emerald-500/10 hover:text-emerald-500 dark:hover:text-emerald-400">
            <div class="w-10 h-10 rounded-full bg-gradient-to-r from-emerald-600 to-teal-500 shadow-md shadow-emerald-500/20 flex items-center justify-center shrink-0">
                <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
            </div>
            <span x-show="!isCollapsed">Profil</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="w-full mt-2">
            @csrf
            <button type="submit" class="w-full flex items-center gap-4 py-2.5 px-2 rounded-xl text-[15px] font-medium transition-all duration-200 text-slate-700 dark:text-slate-300 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-500 group">
                <div class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center shrink-0">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
                <span x-show="!isCollapsed">Keluar</span>
            </button>
        </form>
    </div>
</aside>
