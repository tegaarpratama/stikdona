@extends('layouts.app')

@section('content')


    @if(!$location || !$shift)
        <div
            class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-4 rounded-2xl flex items-center gap-4">
            <div class="p-2 bg-amber-100 dark:bg-amber-900/40 rounded-lg">
                <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <div>
                <h4 class="font-bold text-amber-900 dark:text-amber-300">Konfigurasi Belum Lengkap</h4>
                <p class="text-sm text-amber-700 dark:text-amber-400">Silakan hubungi admin untuk melakukan set up Lokasi Kantor
                    dan Shift kerja.</p>
            </div>
        </div>
    @else
        <div id="action-section"
            class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-all duration-500">
            <div class="grid grid-cols-1 lg:grid-cols-12">

                <!-- Left Side: Maps -->
                <div class="lg:col-span-7 xl:col-span-8 relative border-b lg:border-b-0 lg:border-r border-gray-100 dark:border-slate-700 min-w-0">
                    <div class="p-6 border-b border-gray-50 dark:border-slate-700/50 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2.5 bg-red-50 dark:bg-red-900/20 rounded-2xl text-[#CC0000]">
                                <svg class="w-5 h-5 font-bold" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-black text-sm text-gray-900 dark:text-white uppercase tracking-tight">
                                    {{ $location->name }}</h3>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Area Pendeteksian
                                    Geofence (Radius: {{ $location->radius_meters }}m)</p>
                            </div>
                        </div>

                        <!-- Distance Badge Moved Here -->
                        <div id="distanceBadge"
                            class="px-3 py-1.5 bg-slate-100/80 dark:bg-slate-800 text-[10px] font-black text-slate-800 dark:text-slate-200 rounded-lg shadow-sm border border-slate-200 dark:border-slate-700">
                            -- M
                        </div>
                    </div>

                    <div class="relative group">
                        <div id="miniMap" class="h-[350px] md:h-[400px] w-full bg-slate-100 dark:bg-slate-900 z-10"
                            data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}"
                            data-radius="{{ $location->radius_meters }}">
                        </div>
                    </div>
                </div>

                <!-- Right Side: Action Button & Info -->
                <div class="lg:col-span-5 xl:col-span-4 flex flex-col bg-white dark:bg-slate-800">
                    <!-- GPS & Distance Summary (Compact) -->
                    <div class="px-6 py-4 border-b border-gray-100 dark:border-slate-700/50 bg-slate-50 dark:bg-slate-900/50">
                        <div class="flex items-center">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-red-50 dark:bg-red-900/20 flex items-center justify-center border border-red-100 dark:border-red-800">
                                    <div class="w-2 h-2 bg-[#CC0000] rounded-full animate-pulse"></div>
                                </div>
                                <div>
                                    <p class="text-[8px] font-black text-gray-400 uppercase tracking-widest leading-none">
                                        GEOLOCATION</p>
                                    <p class="text-[10px] font-bold text-gray-800 dark:text-white mt-1 font-mono leading-none"
                                        id="userCoordStatus">Locating...</p>
                                    <p class="text-[9px] text-gray-500 dark:text-gray-400 mt-1 max-w-[250px] truncate" id="userAddressStatus">Mengambil alamat...</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 flex flex-col flex-1 h-full">
                        <div class="flex flex-col my-auto w-full">
                        @if(!$attendance)
                            <div class="mb-5">
                                <div class="inline-flex items-center gap-2 px-3 py-1 bg-red-100 dark:bg-red-900/30 rounded-lg text-[#CC0000] font-black text-[9px] uppercase tracking-widest mb-3">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-red-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-red-500"></span>
                                    </span>
                                    {{ $shift->name }} ({{ substr($shift->checkin_start, 0, 5) }} - {{ substr($shift->checkin_end, 0, 5) }})
                                </div>
                                <h3 class="text-xl font-black text-gray-900 dark:text-white tracking-tight leading-tight">Mulai Presensi</h3>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium mt-0.5">Pastikan Anda berada di area kantor.</p>
                            </div>

                            <div class="flex flex-col gap-2.5 w-full">
                                <button id="btnCheckin" data-location-id="{{ $location->id }}" data-shift-id="{{ $shift->id }}"
                                    data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}"
                                    data-radius="{{ $location->radius_meters }}" data-url="{{ route('karyawan.absen-masuk') }}"
                                    class="flex items-center justify-center gap-3 px-6 py-4 bg-[#CC0000] text-white rounded-2xl shadow-lg shadow-red-500/20 active:scale-95 transition-all border border-[#CC0000] w-full">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                                    </svg>
                                    <span class="text-xs font-black tracking-widest uppercase text-center">ABSEN MASUK</span>
                                </button>

                                <a href="{{ route('karyawan.izin.index') }}"
                                    class="flex items-center justify-center gap-3 px-6 py-4 bg-white dark:bg-slate-700 text-slate-700 dark:text-white rounded-2xl shadow-sm border border-gray-200 dark:border-slate-600 hover:bg-gray-50 active:scale-95 transition-all w-full">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-xs font-black tracking-widest uppercase text-center">AJUKAN IZIN</span>
                                </a>
                            </div>

                        @elseif(!$attendance->checkout_time)
                            <div class="mb-6">
                                <div
                                    class="inline-flex items-center gap-2 px-3 py-1 bg-blue-100 dark:bg-blue-900/30 rounded-lg text-blue-600 font-black text-[9px] uppercase tracking-widest mb-4">
                                    Bekerja Sejak {{ \Carbon\Carbon::parse($attendance->checkin_time)->format('H:i') }} WIB
                                </div>
                                <h3 class="text-xl font-black text-gray-900 dark:text-white tracking-tight leading-tight">Presensi
                                    Pulang</h3>
                            </div>

                            <div class="flex flex-col gap-3 w-full">
                                <button id="btnCheckout" data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}"
                                    data-radius="{{ $location->radius_meters }}" data-url="{{ route('karyawan.absen-pulang') }}"
                                    class="flex items-center justify-center gap-3 px-6 py-4 bg-slate-900 dark:bg-blue-700 text-white rounded-2xl shadow-xl active:scale-95 transition-all border border-slate-900 w-full">
                                    <svg class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                            d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    <span class="text-xs font-black tracking-widest uppercase text-center">ABSEN PULANG</span>
                                </button>

                                <a href="{{ route('karyawan.izin.index') }}"
                                    class="flex items-center justify-center gap-3 px-6 py-4 bg-white dark:bg-slate-700 text-slate-700 dark:text-white rounded-2xl shadow-sm border border-gray-200 dark:border-slate-600 hover:bg-gray-50 active:scale-95 transition-all w-full">
                                    <span class="text-xs font-black tracking-widest uppercase text-center">AJUKAN IZIN</span>
                                </a>
                            </div>
                        @else
                            <!-- Attendance Completed -->
                            <div class="flex flex-col items-center justify-center h-full py-6">
                                <div
                                    class="w-16 h-16 bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 rounded-full flex items-center justify-center border-4 border-white dark:border-slate-800 mb-4 shadow-sm">
                                    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <h3 class="text-lg font-black text-gray-900 dark:text-white tracking-tight uppercase">Selesai</h3>
                                <p class="text-[10px] font-medium text-slate-500 mt-1 italic">Kerja bagus hari ini!</p>
                            </div>
                        @endif
                        </div>

                        <div class="mt-auto pt-6 border-t border-gray-50 dark:border-slate-700/50">
                            <div
                                class="bg-gray-50 dark:bg-slate-900/30 p-4 rounded-xl border border-dashed border-gray-200 dark:border-slate-700">
                                <p
                                    class="text-[8px] font-black text-slate-400 uppercase tracking-widest mb-2 leading-none text-center">
                                    KEAMANAN PRESENSI</p>
                                <p class="text-[9px] font-bold text-slate-500 dark:text-slate-400 leading-tight text-center">
                                    Terverifikasi otomatis melalui Geolocation</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    </div>
@endsection

@push('styles')
    <style>
        .leaflet-control-attribution {
            display: none !important;
        }
    </style>
@endpush

@push('scripts')
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @vite(['resources/js/pages/karyawan/dashboard.js'])
@endpush