@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-6xl mx-auto pb-10">
    
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">Riwayat Kehadiran</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Lacak absensi dan durasi kerja Anda setiap harinya.</p>
        </div>
        
        <div class="bg-white dark:bg-slate-800 p-2 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm flex items-center gap-2">
            <form method="GET" action="{{ route('karyawan.riwayat') }}" class="flex items-center gap-2" id="filterForm">
                <div class="relative">
                    <select name="month" class="pl-3 pr-8 py-2 text-xs font-bold bg-gray-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-red-500/20 text-gray-700 dark:text-white appearance-none cursor-pointer" onchange="document.getElementById('filterForm').submit()">
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ sprintf('%02d', $i) }}" {{ $month == sprintf('%02d', $i) ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>
                <div class="relative">
                    <select name="year" class="pl-3 pr-8 py-2 text-xs font-bold bg-gray-50 dark:bg-slate-900 border-none rounded-xl focus:ring-2 focus:ring-red-500/20 text-gray-700 dark:text-white appearance-none cursor-pointer" onchange="document.getElementById('filterForm').submit()">
                        @for($i = date('Y') - 2; $i <= date('Y'); $i++)
                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-all duration-300">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-sm text-left">
                <thead>
                    <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px]">Tanggal</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px]">Status</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px]">Masuk/Keluar</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px] text-right">Durasi Kerja</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                    @forelse($attendances as $row)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex flex-col">
                                <span class="font-bold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($row->date)->translatedFormat('d M Y') }}</span>
                                <span class="text-[10px] text-gray-400 uppercase font-medium">{{ \Carbon\Carbon::parse($row->date)->translatedFormat('l') }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($row->status == 'HADIR')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border border-green-100 dark:border-green-800 uppercase tracking-wider">HADIR</span>
                            @elseif($row->status == 'TELAT')
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-800 uppercase tracking-wider">TELAT</span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-black bg-slate-50 dark:bg-slate-900/40 text-slate-500 dark:text-slate-400 border border-slate-200 dark:border-slate-700 uppercase tracking-wider">{{ $row->status }}</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2 text-xs font-bold">
                                <span class="text-gray-900 dark:text-white">{{ $row->checkin_time ? \Carbon\Carbon::parse($row->checkin_time)->format('H:i') : '--:--' }}</span>
                                <span class="text-gray-300">/</span>
                                <span class="text-gray-500 dark:text-slate-400">{{ $row->checkout_time ? \Carbon\Carbon::parse($row->checkout_time)->format('H:i') : '--:--' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if($row->work_duration_minutes)
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-600 dark:text-blue-400 rounded-lg font-bold text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    {{ intdiv($row->work_duration_minutes, 60).'j '. ($row->work_duration_minutes % 60).'m' }}
                                </div>
                            @else
                                <span class="text-gray-400 text-xs">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 italic">
                            Tidak ada data kehadiran di periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

