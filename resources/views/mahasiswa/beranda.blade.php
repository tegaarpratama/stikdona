@extends('layouts.app')

@section('content')

@php
    $hour = \Carbon\Carbon::now()->format('H');
    $greeting = 'Selamat Pagi';
    if ($hour >= 12 && $hour < 15) {
        $greeting = 'Selamat Siang';
    } elseif ($hour >= 15 && $hour < 18) {
        $greeting = 'Selamat Sore';
    } elseif ($hour >= 18) {
        $greeting = 'Selamat Malam';
    }
@endphp

<!-- Emerald Top Bar -->
<div class="bg-gradient-to-br from-emerald-600 to-teal-700 px-5 pt-6 pb-24 lg:pb-28 relative overflow-hidden">
        <!-- Decor element -->
        <div class="absolute top-[-50%] right-[-10%] w-[60%] h-[100%] bg-emerald-400/20 rounded-full blur-[80px] pointer-events-none"></div>
        <p class="text-emerald-100 text-sm font-semibold relative z-10">{{ $greeting }},</p>
        <h1 class="text-3xl font-black text-white tracking-tight mt-0.5 relative z-10">
            {{ ucwords(strtolower(Auth::user()->name)) }}
        </h1>
</div>

<!-- Content stacked over orange -->
<div class="-mt-20 px-5 pb-8 relative z-10">
    <div class="space-y-4">

        <!-- Greeting Card with Menu Grid -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-5 shadow-md border border-gray-100 dark:border-slate-700">
            <div class="flex justify-between items-center">
                <a href="{{ route('mahasiswa.absen') }}" class="flex flex-col items-center gap-2 group w-14">
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-r from-emerald-500 to-teal-400 flex items-center justify-center text-white shadow-md shadow-emerald-500/20 group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-slate-600 dark:text-slate-400">Absen</span>
                </a>

                <a href="{{ route('mahasiswa.izin.index') }}" class="flex flex-col items-center gap-2 group w-14">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400 flex items-center justify-center text-white shadow group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-slate-600 dark:text-slate-400">Izin</span>
                </a>

                <a href="{{ route('mahasiswa.izin.index') }}" class="flex flex-col items-center gap-2 group w-14">
                    <div class="w-12 h-12 rounded-2xl bg-purple-600 flex items-center justify-center text-white shadow group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-slate-600 dark:text-slate-400">Cuti</span>
                </a>

                <a href="{{ route('mahasiswa.riwayat') }}" class="flex flex-col items-center gap-2 group w-14">
                    <div class="w-12 h-12 rounded-2xl bg-teal-400 flex items-center justify-center text-white shadow group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-slate-600 dark:text-slate-400">History</span>
                </a>

                <a href="{{ route('mahasiswa.profil') }}" class="flex flex-col items-center gap-2 group w-14">
                    <div class="w-12 h-12 rounded-2xl bg-amber-400 flex items-center justify-center text-white shadow group-hover:scale-105 transition-transform">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <span class="text-[11px] font-bold text-slate-600 dark:text-slate-400">Profil</span>
                </a>
            </div>
        </div>

        @if(!$location || !$shift)
            <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-4 rounded-2xl">
                <h4 class="font-bold text-amber-900 dark:text-amber-300">Konfigurasi Belum Lengkap</h4>
                <p class="text-sm text-amber-700 dark:text-amber-400">Silakan hubungi admin untuk melakukan set up Lokasi & Shift.</p>
            </div>
        @else
            <!-- Check In / Check Out Cards -->
            <div class="grid grid-cols-2 gap-3">
                @if(!$attendance)
                    <button id="btnCheckin"
                        data-location-id="{{ $location->id }}" data-shift-id="{{ $shift->id }}"
                        data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}"
                        data-radius="{{ $location->radius_meters }}" data-url="{{ route('mahasiswa.absen-masuk') }}"
                        class="bg-gradient-to-r from-emerald-500 to-teal-400 rounded-2xl p-4 text-left shadow-md shadow-emerald-500/20 flex flex-col justify-between h-24 hover:from-emerald-600 hover:to-teal-500 active:scale-95 transition-all text-white">
                        <span class="text-xs font-bold opacity-80">Check In</span>
                        <span class="text-base font-black">Belum absen</span>
                    </button>
                @else
                    <div class="bg-gradient-to-r from-emerald-500 to-teal-400 rounded-2xl p-4 text-left shadow-md shadow-emerald-500/20 flex flex-col justify-between h-24 text-white">
                        <span class="text-xs font-bold opacity-80">Check In</span>
                        <span class="text-base font-black">{{ \Carbon\Carbon::parse($attendance->checkin_time)->format('H:i') }}</span>
                    </div>
                @endif

                @if($attendance && !$attendance->checkout_time)
                    <button id="btnCheckout"
                        data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}"
                        data-radius="{{ $location->radius_meters }}" data-url="{{ route('mahasiswa.absen-pulang') }}"
                        class="bg-slate-600 dark:bg-slate-700 rounded-2xl p-4 text-left shadow flex flex-col justify-between h-24 hover:bg-slate-700 active:scale-95 transition-all text-white">
                        <span class="text-xs font-bold opacity-80">Check Out</span>
                        <span class="text-base font-black">Belum Absen</span>
                    </button>
                @elseif($attendance && $attendance->checkout_time)
                    <div class="bg-slate-600 dark:bg-slate-700 rounded-2xl p-4 text-left shadow flex flex-col justify-between h-24 text-white">
                        <span class="text-xs font-bold opacity-80">Check Out</span>
                        <span class="text-base font-black">{{ \Carbon\Carbon::parse($attendance->checkout_time)->format('H:i') }}</span>
                    </div>
                @else
                    <div class="bg-slate-400 dark:bg-slate-600 rounded-2xl p-4 text-left shadow flex flex-col justify-between h-24 text-white opacity-70">
                        <span class="text-xs font-bold opacity-80">Check Out</span>
                        <span class="text-base font-black">Belum Absen</span>
                    </div>
                @endif
            </div>

            <!-- Hidden geo elements -->
            <div id="miniMap" class="hidden" data-lat="{{ $location->latitude }}" data-lng="{{ $location->longitude }}" data-radius="{{ $location->radius_meters }}"></div>
            <div id="userCoordStatus" class="hidden"></div>
            <div id="distanceBadge" class="hidden"></div>
            <div id="userAddressStatus" class="hidden"></div>
            <div id="distanceStatus" class="hidden"></div>
        @endif

        <!-- Monthly Summary Header -->
        <div class="flex items-center justify-between pt-2">
            <h2 class="text-base font-black text-slate-800 dark:text-white">
                Absensi <span class="text-purple-600 dark:text-purple-400">{{ \Carbon\Carbon::now()->translatedFormat('F') }}</span>
            </h2>
            <span class="text-xs font-bold text-slate-400">{{ \Carbon\Carbon::now()->format('Y') }}</span>
        </div>

        <!-- Summary Cards -->
        <div class="space-y-3">
            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-purple-50 dark:bg-purple-500/10 flex items-center justify-center text-purple-600 dark:text-purple-400 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white">Hadir</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">0 Hari</p>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-teal-50 dark:bg-teal-500/10 flex items-center justify-center text-teal-500 dark:text-teal-400 shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white">Izin</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">0 Hari</p>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-slate-700 flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-500 dark:text-slate-400 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-slate-800 dark:text-white">Sakit</h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">0 Hari</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <style>
        .leaflet-control-attribution { display: none !important; }
    </style>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @vite(['resources/js/pages/mahasiswa/dashboard.js'])
@endpush
