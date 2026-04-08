<!-- Sidebar (Responsive Drawer) -->
<aside :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', isCollapsed ? 'lg:w-20' : 'lg:w-72']"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-white dark:bg-slate-900 shadow-2xl transition-all duration-300 ease-in-out lg:translate-x-0 lg:sticky lg:top-0 lg:flex-shrink-0 border-r border-gray-200 dark:border-slate-800 flex flex-col h-screen">

    <!-- Header Sidebar -->
    <div
        class="h-24 flex items-center justify-center border-b border-gray-100 dark:border-slate-800 transition-all duration-300 relative uppercase">
        <!-- Logo Wrapper (Menggunakan Negative Space untuk Merapatkan Teks) -->
        <div x-show="!isCollapsed" x-transition:enter="transition ease-out duration-300"
            class="flex flex-col text-left shrink-0 mx-auto transition-all -space-y-3">

            <!-- Baris Atas: Telkom + Ikon -->
            <div class="flex items-start gap-1.5 relative">
                <!-- ATUR DISINI: Ganti angka 15px untuk menurunkan teks Telkom (makin besar makin turun) -->
                <span class="text-[26px] font-black italic tracking-tighter text-slate-900 dark:text-white leading-none"
                    style="position: relative !important; top: 18px !important;">Telkom</span>

                <!-- Logo Hand Icon (Fixed di Atas) -->
                <div class="shrink-0 -mt-0.5 -ml-1 transition-all duration-300">
                    <img src="{{ asset('images/te4992t407-telkom-indonesia-logo-telkom-indonesia-tlk-market-capitalization.png') }}"
                        alt="Logo Icon" class="h-11 w-auto object-contain">
                </div>
            </div>

            <!-- Baris Bawah: Indonesia -->
            <div class="flex flex-col -space-y-1.5">
                <span
                    class="text-[20px] font-bold text-slate-900 dark:text-white leading-none tracking-tighter">Indonesia</span>
                <span class="text-[8px] font-bold text-slate-500 dark:text-slate-400 mt-2.5 lowercase whitespace-nowrap tracking-wide">the world in your hand</span>
            </div>
        </div>

        <!-- Mode Collapsed -->
        <div x-show="isCollapsed" class="shrink-0 transition-all duration-300">
            <img src="{{ asset('images/te4992t407-telkom-indonesia-logo-telkom-indonesia-tlk-market-capitalization.png') }}"
                alt="Logo Icon" class="h-10 w-auto object-contain">
        </div>

        <button @click="sidebarOpen = false"
            class="lg:hidden absolute right-4 top-8 text-gray-400 hover:text-gray-900 focus:outline-none">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    <!-- Navigation Links -->
    <div class="flex-1 overflow-y-auto overflow-x-hidden py-2 px-4 space-y-1.5 custom-scrollbar">
        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.1em] mb-2 px-4 whitespace-nowrap"
            x-show="!isCollapsed">Menu Utama</div>
        <a href="{{ route('admin.beranda') }}"
            class="group flex items-center gap-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.beranda') ? 'bg-red-50 dark:bg-red-900/10 text-[#CC0000]' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}"
            :class="isCollapsed ? 'justify-center px-0' : 'px-4'">
            <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.beranda') ? 'text-[#CC0000]' : 'text-gray-400 group-hover:text-gray-600' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span x-show="!isCollapsed"
                class="whitespace-nowrap transition-opacity duration-300 block overflow-hidden">Beranda</span>
        </a>

        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.1em] mt-6 mb-2 px-4 whitespace-nowrap"
            x-show="!isCollapsed">Data Master</div>
        <a href="{{ route('admin.karyawan.index') }}"
            class="group flex items-center gap-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.karyawan.*') ? 'bg-red-50 dark:bg-red-900/10 text-[#CC0000]' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}"
            :class="isCollapsed ? 'justify-center px-0' : 'px-4'">
            <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.karyawan.*') ? 'text-[#CC0000]' : 'text-gray-400 group-hover:text-gray-600' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
            </svg>
            <span x-show="!isCollapsed"
                class="whitespace-nowrap transition-opacity duration-300 block overflow-hidden">Karyawan</span>
        </a>
        <a href="{{ route('admin.lokasi.index') }}"
            class="group flex items-center gap-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.lokasi.*') ? 'bg-red-50 dark:bg-red-900/10 text-[#CC0000]' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}"
            :class="isCollapsed ? 'justify-center px-0' : 'px-4'">
            <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.lokasi.*') ? 'text-[#CC0000]' : 'text-gray-400 group-hover:text-gray-600' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            <span x-show="!isCollapsed"
                class="whitespace-nowrap transition-opacity duration-300 block overflow-hidden">Lokasi Kantor</span>
        </a>
        <a href="{{ route('admin.shift.index') }}"
            class="group flex items-center gap-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.shift.*') ? 'bg-red-50 dark:bg-red-900/10 text-[#CC0000]' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}"
            :class="isCollapsed ? 'justify-center px-0' : 'px-4'">
            <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.shift.*') ? 'text-[#CC0000]' : 'text-gray-400 group-hover:text-gray-600' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span x-show="!isCollapsed"
                class="whitespace-nowrap transition-opacity duration-300 block overflow-hidden">Shift</span>
        </a>

        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.1em] mt-6 mb-2 px-4 whitespace-nowrap"
            x-show="!isCollapsed">Operasional</div>

        <a href="{{ route('admin.izin-cuti.index') }}"
            class="group flex items-center gap-3 py-3 rounded-xl text-sm font-semibold transition-all duration-200 {{ request()->routeIs('admin.izin-cuti.*') ? 'bg-red-50 dark:bg-red-900/10 text-[#CC0000]' : 'text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-slate-800 hover:text-gray-900 dark:hover:text-white' }}"
            :class="isCollapsed ? 'justify-center px-0' : 'px-4'">
            <svg class="h-5 w-5 shrink-0 {{ request()->routeIs('admin.izin-cuti.*') ? 'text-[#CC0000]' : 'text-gray-400 group-hover:text-gray-600' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
            <span x-show="!isCollapsed"
                class="whitespace-nowrap transition-opacity duration-300 block overflow-hidden">Persetujuan
                Izin/Cuti</span>
        </a>
    </div>

    <!-- Bottom Sidebar Section -->
    <div
        class="p-4 border-t border-gray-100 dark:border-slate-800 bg-white dark:bg-slate-900 space-y-3 transition-colors duration-300 overflow-hidden shrink-0">
        <!-- Collapse Toggle Button (Desktop Only) -->
        <button @click="toggleCollapse()"
            class="hidden lg:flex w-full items-center gap-3 p-2.5 bg-gray-50 hover:bg-gray-100 dark:bg-slate-800 dark:hover:bg-slate-700 text-gray-500 rounded-xl transition-all duration-300 border border-gray-200 dark:border-slate-700 tooltip"
            :class="isCollapsed ? 'justify-center' : 'justify-between'">
            <span class="flex items-center gap-2.5">
                <svg x-show="!isCollapsed" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                </svg>
                <svg x-show="isCollapsed" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    x-cloak>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                </svg>
                <span x-show="!isCollapsed" class="text-[11px] font-bold tracking-wide">Tutup Navigasi</span>
            </span>
        </button>

        <!-- Mode Gelap Toggle (Premium Glass Style) -->
        <div x-data="{ 
            isDark: document.documentElement.classList.contains('dark'),
            toggle() {
                this.isDark = !this.isDark;
                if (this.isDark) {
                    document.documentElement.classList.add('dark');
                    localStorage.theme = 'dark';
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.theme = 'light';
                }
                window.dispatchEvent(new CustomEvent('dark-mode-toggled', { detail: { isDark: this.isDark } }));
            }
        }" class="relative">
            <button @click="toggle()"
                class="w-full flex items-center bg-slate-50 border border-slate-200 hover:bg-slate-100 dark:bg-slate-800 dark:border-slate-700 dark:hover:bg-slate-700 text-slate-800 dark:text-white rounded-xl transition-all duration-300 shadow-sm group"
                :class="isCollapsed ? 'justify-center p-2.5' : 'justify-between p-2.5 px-4'">
                <span class="flex items-center gap-2.5">
                    <svg class="h-5 w-5 shrink-0 text-slate-400 dark:text-slate-400 group-hover:text-slate-600 dark:group-hover:text-white transition-colors"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
                    </svg>
                    <div x-show="!isCollapsed"
                        class="flex flex-col items-start leading-tight whitespace-nowrap overflow-hidden">
                        <span class="text-[11px] font-bold tracking-wide">Mode</span>
                        <span class="text-[11px] font-bold tracking-wide"
                            x-text="isDark ? 'Gelap' : 'Terang'"></span>
                    </div>
                </span>
                <div x-show="!isCollapsed"
                    class="w-10 h-5 shrink-0 bg-slate-300 dark:bg-slate-700 rounded-full relative transition-colors duration-300 border border-slate-200 dark:border-slate-600"
                    :class="isDark ? 'bg-red-600 dark:bg-red-600' : ''">
                    <div class="absolute left-1 top-1 w-3 h-3 bg-white rounded-full transition-all duration-300 transform shadow-sm"
                        :class="isDark ? 'translate-x-5' : ''"></div>
                </div>
            </button>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="w-full">
            @csrf
            <button type="submit"
                class="w-full flex items-center bg-[#CC0000] hover:bg-red-700 text-white shadow-md rounded-xl transition-all font-bold uppercase tracking-wider group"
                :class="isCollapsed ? 'justify-center p-2.5' : 'justify-center p-2.5 gap-2 px-4'">
                <svg class="h-5 w-5 shrink-0 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                <span x-show="!isCollapsed" class="text-xs whitespace-nowrap overflow-hidden">Keluar Sesi</span>
            </button>
        </form>
    </div>
</aside>