@extends('layouts.app')

@section('content')

<!-- Emerald Top Bar -->
<div class="bg-gradient-to-br from-emerald-600 to-teal-700 px-5 pt-6 pb-20 relative overflow-hidden">
    <!-- Decor element -->
    <div class="absolute top-[-50%] right-[-10%] w-[60%] h-[100%] bg-emerald-400/20 rounded-full blur-[80px] pointer-events-none"></div>
    <h1 class="text-2xl font-black text-white tracking-tight relative z-10">Riwayat Absensi</h1>
    <p class="text-emerald-100 text-sm mt-1 relative z-10">Aktivitas kehadiran perkuliahan Anda</p>
</div>

<!-- Content stacked over emerald -->
<div class="-mt-12 px-5 pb-8 relative z-10">
<div class="space-y-4">

    <!-- Weekly Activity Card -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-lg border border-gray-100 dark:border-slate-700 p-5 mb-4">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-black text-slate-800 dark:text-white text-sm">Minggu Ini</h2>
            <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">
                {{ \Carbon\Carbon::now()->startOfWeek()->format('d M') }} – {{ \Carbon\Carbon::now()->endOfWeek()->format('d M Y') }}
            </span>
        </div>

        <!-- 7-Day Strip -->
        <div class="grid grid-cols-7 gap-1.5 mb-4">
            @foreach($weekDays as $day)
                @php
                    $att = $day['attendance'];
                    $hasCheckin  = $att && $att->checkin_time;
                    $hasCheckout = $att && $att->checkout_time;
                    $status      = $att?->status ?? null;

                    if ($day['is_future']) {
                        $ringClass  = 'bg-slate-100 dark:bg-slate-700';
                        $dotClass   = 'bg-slate-200 dark:bg-slate-600';
                        $textClass  = 'text-slate-400 dark:text-slate-500';
                        $numClass   = 'text-slate-400 dark:text-slate-500';
                    } elseif ($status === 'HADIR' || $status === 'PULANG_AWAL') {
                        $ringClass  = $day['is_today'] ? 'bg-green-500 ring-4 ring-green-200 dark:ring-green-500/30' : 'bg-green-50 dark:bg-green-500/10';
                        $dotClass   = 'bg-green-500';
                        $textClass  = $day['is_today'] ? 'text-white' : 'text-green-600 dark:text-green-400';
                        $numClass   = $day['is_today'] ? 'text-white' : 'text-green-700 dark:text-green-300';
                    } elseif ($status === 'TELAT') {
                        $ringClass  = $day['is_today'] ? 'bg-amber-500 ring-4 ring-amber-200 dark:ring-amber-500/30' : 'bg-amber-50 dark:bg-amber-500/10';
                        $dotClass   = 'bg-amber-500';
                        $textClass  = $day['is_today'] ? 'text-white' : 'text-amber-600 dark:text-amber-400';
                        $numClass   = $day['is_today'] ? 'text-white' : 'text-amber-700 dark:text-amber-300';
                    } elseif ($day['is_past'] && !$att) {
                        $ringClass  = 'bg-red-50 dark:bg-red-500/10';
                        $dotClass   = 'bg-slate-300 dark:bg-slate-600';
                        $textClass  = 'text-red-400 dark:text-red-500';
                        $numClass   = 'text-red-500 dark:text-red-400';
                    } else {
                        // today, no attendance yet
                        $ringClass  = 'bg-emerald-50 dark:bg-emerald-500/10 ring-4 ring-emerald-200 dark:ring-emerald-500/30';
                        $dotClass   = 'bg-emerald-400';
                        $textClass  = 'text-emerald-600 dark:text-emerald-400';
                        $numClass   = 'text-emerald-700 dark:text-emerald-300';
                    }
                @endphp
                <div class="flex flex-col items-center gap-1">
                    <span class="text-[9px] font-black {{ $textClass }} uppercase">{{ substr($day['label'], 0, 3) }}</span>
                    <div class="w-9 h-9 rounded-xl {{ $ringClass }} flex items-center justify-center transition-all">
                        <span class="text-sm font-black {{ $numClass }}">{{ $day['day_num'] }}</span>
                    </div>
                    @if($hasCheckin)
                        <div class="w-1.5 h-1.5 rounded-full {{ $dotClass }}"></div>
                    @else
                        <div class="w-1.5 h-1.5 rounded-full opacity-0"></div>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Today's detail row -->
        @php
            $todayData = collect($weekDays)->firstWhere('is_today', true);
            $todayAtt  = $todayData['attendance'] ?? null;
        @endphp
        <div class="flex items-center justify-between bg-slate-50 dark:bg-slate-900/50 rounded-2xl px-4 py-3">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-xl bg-emerald-100 dark:bg-emerald-500/10 flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Hari Ini</p>
                    <p class="text-sm font-bold text-slate-800 dark:text-white">
                        @if($todayAtt)
                            {{ \Carbon\Carbon::parse($todayAtt->checkin_time)->format('H:i') }}
                            @if($todayAtt->checkout_time)
                                → {{ \Carbon\Carbon::parse($todayAtt->checkout_time)->format('H:i') }}
                            @else
                                → <span class="text-slate-400">--:--</span>
                            @endif
                        @else
                            Belum absen
                        @endif
                    </p>
                </div>
            </div>
            @if($todayAtt)
                @if($todayAtt->status === 'HADIR')
                    <span class="text-[10px] font-black text-green-600 dark:text-green-400 bg-green-50 dark:bg-green-500/10 px-2.5 py-1 rounded-xl border border-green-100 dark:border-green-500/20 uppercase">Hadir</span>
                @elseif($todayAtt->status === 'TELAT')
                    <span class="text-[10px] font-black text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-500/10 px-2.5 py-1 rounded-xl border border-amber-100 dark:border-amber-500/20 uppercase">Terlambat</span>
                @else
                    <span class="text-[10px] font-black text-slate-500 bg-slate-100 dark:bg-slate-700 px-2.5 py-1 rounded-xl uppercase">{{ $todayAtt->status }}</span>
                @endif
            @else
                <a href="{{ route('mahasiswa.absen') }}" class="text-[10px] font-black text-emerald-600 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 px-2.5 py-1 rounded-xl border border-emerald-200 dark:border-emerald-500/20 uppercase hover:bg-emerald-100 transition-colors">Absen Sekarang →</a>
            @endif
        </div>
    </div>

    <!-- Monthly Summary Row -->
    <div class="grid grid-cols-3 gap-3 mb-5">
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 text-center border border-gray-100 dark:border-slate-700 shadow-sm">
            <p class="text-2xl font-black text-green-500">{{ $summary['hadir'] }}</p>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Hadir</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 text-center border border-gray-100 dark:border-slate-700 shadow-sm">
            <p class="text-2xl font-black text-amber-500">{{ $summary['telat'] }}</p>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Terlambat</p>
        </div>
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-4 text-center border border-gray-100 dark:border-slate-700 shadow-sm">
            <p class="text-2xl font-black text-purple-500">{{ $summary['izin'] }}</p>
            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-1">Izin/Sakit</p>
        </div>
    </div>

    <!-- Monthly Filter + Table -->
    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">

        <!-- Filter Header -->
        <div class="px-5 py-4 border-b border-gray-100 dark:border-slate-700 flex items-center justify-between">
            <h3 class="font-black text-slate-800 dark:text-white text-sm">Riwayat Bulanan</h3>
            <form method="GET" action="{{ route('mahasiswa.riwayat') }}" id="filterForm" class="flex items-center gap-2">
                <div class="relative">
                    <select name="month"
                        class="appearance-none bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-xs font-bold text-slate-700 dark:text-white rounded-xl pl-3 pr-7 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 cursor-pointer"
                        onchange="document.getElementById('filterForm').submit()">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ sprintf('%02d', $i) }}" {{ $month == sprintf('%02d', $i) ? 'selected' : '' }}>
                                {{ date('M', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
                <div class="relative">
                    <select name="year"
                        class="appearance-none bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-600 text-xs font-bold text-slate-700 dark:text-white rounded-xl pl-3 pr-7 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-400 cursor-pointer"
                        onchange="document.getElementById('filterForm').submit()">
                        @for($i = date('Y') - 2; $i <= date('Y'); $i++)
                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-slate-400">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-slate-50 dark:bg-slate-900/50 text-slate-400 dark:text-slate-500 border-b border-slate-100 dark:border-slate-700">
                        <th class="px-5 py-3 font-black uppercase tracking-widest text-[9px]">Tanggal</th>
                        <th class="px-5 py-3 font-black uppercase tracking-widest text-[9px]">Status</th>
                        <th class="px-5 py-3 font-black uppercase tracking-widest text-[9px]">Masuk / Keluar</th>
                        <th class="px-5 py-3 font-black uppercase tracking-widest text-[9px] text-right">Durasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50 dark:divide-slate-700/50">
                    @forelse($attendances as $row)
                    <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-700/20 transition-colors">
                        <td class="px-5 py-3.5">
                            <p class="font-bold text-slate-800 dark:text-white text-sm">{{ \Carbon\Carbon::parse($row->date)->format('d M') }}</p>
                            <p class="text-[9px] text-slate-400 uppercase font-bold tracking-wide">{{ \Carbon\Carbon::parse($row->date)->translatedFormat('l') }}</p>
                        </td>
                        <td class="px-5 py-3.5">
                            @if($row->status == 'HADIR')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border border-green-100 dark:border-green-800 uppercase tracking-wider">Hadir</span>
                            @elseif($row->status == 'TELAT')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-800 uppercase tracking-wider">Terlambat</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[9px] font-black bg-slate-50 dark:bg-slate-900/40 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 uppercase tracking-wider">{{ $row->status }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center gap-2 text-xs font-bold">
                                <span class="text-slate-800 dark:text-white">{{ $row->checkin_time ? \Carbon\Carbon::parse($row->checkin_time)->format('H:i') : '--:--' }}</span>
                                <span class="text-slate-300 dark:text-slate-600">→</span>
                                <span class="text-slate-500 dark:text-slate-400">{{ $row->checkout_time ? \Carbon\Carbon::parse($row->checkout_time)->format('H:i') : '--:--' }}</span>
                            </div>
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            @if($row->work_duration_minutes)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-lg font-black text-[10px]">
                                    {{ intdiv($row->work_duration_minutes, 60) }}j {{ $row->work_duration_minutes % 60 }}m
                                </span>
                            @else
                                <span class="text-slate-300 dark:text-slate-600 text-xs">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-5 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-12 h-12 rounded-2xl bg-slate-100 dark:bg-slate-700 flex items-center justify-center text-slate-400">
                                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-slate-400 dark:text-slate-500">Tidak ada data bulan ini</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
@endsection
