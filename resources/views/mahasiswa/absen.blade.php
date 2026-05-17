@extends('layouts.app')

@section('content')

<!-- Emerald Top Bar -->
<div class="bg-gradient-to-br from-emerald-600 to-teal-700 px-5 pt-6 pb-20 relative overflow-hidden">
    <!-- Decor element -->
    <div class="absolute top-[-50%] right-[-10%] w-[60%] h-[100%] bg-emerald-400/20 rounded-full blur-[80px] pointer-events-none"></div>
    <h1 class="text-2xl font-black text-white tracking-tight relative z-10">Absensi Hari Ini</h1>
    <p class="text-emerald-100 text-sm mt-1 relative z-10">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
</div>

<!-- Content stacked over emerald -->
<div class="-mt-12 px-5 pb-8 relative z-10">
<div class="space-y-4">

    @if(!$location)
        <div class="bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 p-4 rounded-2xl mb-6">
            <h4 class="font-bold text-amber-900 dark:text-amber-300">Lokasi Belum Dikonfigurasi</h4>
            <p class="text-sm text-amber-700 dark:text-amber-400">Silakan hubungi admin untuk melakukan set up Lokasi.</p>
        </div>
    @else

    <!-- Main Attendance Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg border border-gray-100 dark:border-slate-700 overflow-hidden">

        <!-- Shift Selector Header -->
        <div class="p-5 border-b border-gray-100 dark:border-slate-700">
            <label class="block text-xs font-black text-slate-500 dark:text-slate-400 uppercase tracking-widest mb-2">Jam Perkuliahan</label>
            @if($attendance)
                {{-- Already checked in, show the locked shift --}}
                <div class="flex items-center gap-3 bg-emerald-50 dark:bg-emerald-500/10 rounded-2xl px-4 py-3 border border-emerald-200 dark:border-emerald-500/30">
                    <div class="w-9 h-9 rounded-xl bg-emerald-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-slate-800 dark:text-white text-sm">{{ $attendance->shift->name ?? 'Shift' }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ substr($attendance->shift->checkin_start ?? '00:00:00', 0, 5) }} – {{ substr($attendance->shift->checkout_end ?? '00:00:00', 0, 5) }}
                        </p>
                    </div>
                    <span class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 bg-emerald-100 dark:bg-emerald-500/20 px-2 py-1 rounded-lg">TERKUNCI</span>
                </div>
            @else
                {{-- Not checked in yet, show dropdown --}}
                @if($shifts->isEmpty())
                    <div class="text-sm text-red-500 font-medium">Belum ada jadwal perkuliahan yang aktif.</div>
                @else
                    <div class="relative">
                        <select id="shiftSelect"
                            class="w-full appearance-none bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 rounded-2xl px-4 py-3 pr-10 text-sm font-bold text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-emerald-400 transition-all">
                            <option value="" data-start="" data-end="" data-radius="" data-location-id="" data-shift-id="">-- Pilih Jam Perkuliahan --</option>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}"
                                    data-shift-id="{{ $shift->id }}"
                                    data-location-id="{{ $location->id }}"
                                    data-lat="{{ $location->latitude }}"
                                    data-lng="{{ $location->longitude }}"
                                    data-radius="{{ $location->radius_meters }}"
                                    data-checkin-url="{{ route('mahasiswa.absen-masuk') }}">
                                    {{ $shift->name }} ({{ substr($shift->checkin_start, 0, 5) }} – {{ substr($shift->checkout_end, 0, 5) }})
                                </option>
                            @endforeach
                        </select>
                        <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <!-- GPS Status Bar -->
        <div class="px-5 py-3 bg-slate-50 dark:bg-slate-900/50 border-b border-slate-100 dark:border-slate-700 flex items-center gap-3">
            <div class="w-7 h-7 rounded-full bg-emerald-100 dark:bg-emerald-500/10 flex items-center justify-center shrink-0">
                <div class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></div>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none">GPS LOKASI ANDA</p>
                <p class="text-[11px] font-bold text-slate-700 dark:text-white mt-0.5 font-mono truncate" id="userCoordStatus">Mendeteksi lokasi...</p>
            </div>
            <div id="distanceBadge" class="text-[10px] font-black px-2.5 py-1 rounded-lg bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300 shrink-0">
                -- m
            </div>
        </div>

        <!-- Check-in / Check-out status + buttons -->
        <div class="p-5">
            <!-- Timeline Status -->
            <div class="flex items-center gap-4 mb-6">
                <!-- Check In -->
                <div class="flex-1 bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-4 border border-slate-100 dark:border-slate-700">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Check In</p>
                    @if($attendance?->checkin_time)
                        <p class="text-xl font-black text-emerald-500">{{ \Carbon\Carbon::parse($attendance->checkin_time)->format('H:i') }}</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">
                            {{ \Carbon\Carbon::parse($attendance->checkin_time)->format('d M') }}
                        </p>
                    @else
                        <p class="text-xl font-black text-slate-300 dark:text-slate-600">--:--</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">Belum absen</p>
                    @endif
                </div>

                <!-- Arrow -->
                <div class="text-slate-300 dark:text-slate-600 shrink-0">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </div>

                <!-- Check Out -->
                <div class="flex-1 bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-4 border border-slate-100 dark:border-slate-700">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Check Out</p>
                    @if($attendance?->checkout_time)
                        <p class="text-xl font-black text-slate-700 dark:text-white">{{ \Carbon\Carbon::parse($attendance->checkout_time)->format('H:i') }}</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">
                            {{ \Carbon\Carbon::parse($attendance->checkout_time)->format('d M') }}
                        </p>
                    @else
                        <p class="text-xl font-black text-slate-300 dark:text-slate-600">--:--</p>
                        <p class="text-[10px] text-slate-400 font-medium mt-0.5">Belum absen</p>
                    @endif
                </div>
            </div>

            <!-- Duration Badge (shown after checkout) -->
            @if($attendance?->work_duration_minutes)
                <div class="flex items-center justify-center gap-2 mb-5 px-4 py-2.5 bg-blue-50 dark:bg-blue-500/10 rounded-2xl border border-blue-100 dark:border-blue-500/20">
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="text-sm font-black text-blue-600 dark:text-blue-400">
                        Total: {{ intdiv($attendance->work_duration_minutes, 60) }}j {{ $attendance->work_duration_minutes % 60 }}m
                    </span>
                </div>
            @endif

            <!-- Action Buttons -->
            @if(!$attendance)
                {{-- Not yet checked in --}}
                <button id="btnCheckin"
                    data-location-id="{{ $location->id }}"
                    data-lat="{{ $location->latitude }}"
                    data-lng="{{ $location->longitude }}"
                    data-radius="{{ $location->radius_meters }}"
                    data-url="{{ route('mahasiswa.absen-masuk') }}"
                    class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-gradient-to-r from-emerald-500 to-teal-400 text-white rounded-2xl shadow-lg shadow-emerald-500/20 hover:from-emerald-600 hover:to-teal-500 active:scale-95 transition-all font-black text-sm uppercase tracking-widest">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                    </svg>
                    Absen Masuk
                </button>
            @elseif(!$attendance->checkout_time)
                {{-- Checked in, not yet checked out --}}
                <div class="flex items-center gap-2 mb-4 px-3 py-2 bg-green-50 dark:bg-green-500/10 rounded-xl border border-green-100 dark:border-green-500/20">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse shrink-0"></div>
                    <p class="text-xs font-bold text-green-700 dark:text-green-400">
                        Sedang berlangsung sejak {{ \Carbon\Carbon::parse($attendance->checkin_time)->format('H:i') }}
                    </p>
                </div>
                <button id="btnCheckout"
                    data-lat="{{ $location->latitude }}"
                    data-lng="{{ $location->longitude }}"
                    data-radius="{{ $location->radius_meters }}"
                    data-url="{{ route('mahasiswa.absen-pulang') }}"
                    class="w-full flex items-center justify-center gap-3 px-6 py-4 bg-slate-800 dark:bg-slate-700 text-white rounded-2xl shadow-lg hover:bg-slate-700 active:scale-95 transition-all font-black text-sm uppercase tracking-widest">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Absen Pulang
                </button>
            @else
                {{-- All done --}}
                <div class="flex flex-col items-center justify-center py-4">
                    <div class="w-14 h-14 bg-green-50 dark:bg-green-500/10 rounded-full flex items-center justify-center border-4 border-green-100 dark:border-green-500/20 mb-3">
                        <svg class="w-7 h-7 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <p class="font-black text-slate-800 dark:text-white">Absensi Selesai</p>
                    <p class="text-xs text-slate-400 mt-1">Sampai jumpa besok 👋</p>
                </div>
            @endif

            <!-- Status Badge -->
            @if($attendance)
                <div class="mt-4 flex justify-center">
                    @if($attendance->status == 'HADIR')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border border-green-100 dark:border-green-800 uppercase tracking-widest">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Hadir
                        </span>
                    @elseif($attendance->status == 'TELAT')
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-black bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-800 uppercase tracking-widest">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 7a1 1 0 012 0v4a1 1 0 01-1 1H7a1 1 0 010-2h2V7z" clip-rule="evenodd"/></svg>
                            Terlambat
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-slate-50 dark:bg-slate-900/40 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 uppercase tracking-widest">
                            {{ $attendance->status }}
                        </span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Mini Map (hidden, for geolocation) -->
    <div id="miniMap" class="hidden"
        data-lat="{{ $location->latitude }}"
        data-lng="{{ $location->longitude }}"
        data-radius="{{ $location->radius_meters }}">
    </div>
    <div id="userAddressStatus" class="hidden"></div>
    <div id="distanceStatus" class="hidden"></div>

    @endif

    <!-- Quick Link to History -->
    <div class="mt-5">
        <a href="{{ route('mahasiswa.riwayat') }}" class="flex items-center justify-between bg-white dark:bg-slate-800 rounded-2xl px-5 py-4 border border-gray-100 dark:border-slate-700 shadow-sm hover:shadow-md transition-all group">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-purple-50 dark:bg-purple-500/10 flex items-center justify-center text-purple-600 dark:text-purple-400">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <p class="font-bold text-slate-800 dark:text-white text-sm">Riwayat Absensi</p>
                    <p class="text-xs text-slate-400">Lihat aktivitas mingguan</p>
                </div>
            </div>
            <svg class="w-4 h-4 text-slate-400 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
        </a>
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
    @vite(['resources/js/pages/mahasiswa/absen.js'])
@endpush
