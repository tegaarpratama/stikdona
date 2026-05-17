@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Ringkasan Beranda</h1>
        <div class="text-sm text-gray-500 dark:text-gray-400 bg-white dark:bg-slate-800 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-slate-700">
            {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
        </div>
    </div>

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Employees -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-blue-50 dark:bg-blue-900/10 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Total Mahasiswa</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalEmployees }}</h3>
                </div>
                <div class="p-3 bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400 rounded-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-blue-600 font-medium">Aktif</span>
                <span class="text-gray-400 ml-2">dalam sistem</span>
            </div>
        </div>

        <!-- Hadir Hari Ini -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-green-50 dark:bg-green-900/10 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Hadir Hari Ini</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $presentCount }}</h3>
                </div>
                <div class="p-3 bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-400 rounded-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                @php $presentPercent = $totalEmployees > 0 ? round(($presentCount / $totalEmployees) * 100) : 0; @endphp
                <span class="text-green-600 font-medium flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    {{ $presentPercent }}%
                </span>
                <span class="text-gray-400 ml-2">dari total mahasiswa</span>
            </div>
        </div>

        <!-- Telat Hari Ini -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-yellow-50 dark:bg-yellow-900/10 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Terlambat</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $lateCount }}</h3>
                </div>
                <div class="p-3 bg-yellow-100 dark:bg-yellow-900/30 text-yellow-600 dark:text-yellow-400 rounded-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-gray-400">Butuh perhatian</span>
            </div>
        </div>

        <!-- Total Lokasi -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl p-6 border border-gray-100 dark:border-slate-700 shadow-sm relative overflow-hidden group">
            <div class="absolute right-0 top-0 w-24 h-24 bg-emerald-600 bg-opacity-5 dark:bg-emerald-900/10 rounded-bl-full -z-10 group-hover:scale-110 transition-transform"></div>
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-1">Titik Lokasi</p>
                    <h3 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $totalLocations }}</h3>
                </div>
                <div class="p-3 bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 rounded-xl shrink-0">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <a href="{{ route('admin.lokasi.index') }}" class="text-emerald-600 dark:text-emerald-400 hover:underline font-medium flex items-center gap-1">Kelola Lokasi <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg></a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart Section -->
        <div class="lg:col-span-2 bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6 transition-colors duration-300">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 dark:text-white">Statistik Kehadiran 7 Hari Terakhir</h3>
                <div class="text-sm font-medium text-gray-500 bg-gray-50 dark:bg-slate-700 dark:text-gray-300 px-3 py-1 rounded-lg">Real-time Data</div>
            </div>
            <div class="w-full h-72">
                <canvas id="attendanceChart"></canvas>
            </div>
        </div>

        <!-- Quick Actions (Aksi Cepat) -->
        <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm p-6 transition-colors duration-300 flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <h3 class="font-bold text-gray-900 dark:text-white">Aksi Cepat</h3>
            </div>
            
            <div class="space-y-3 flex-1 flex flex-col justify-center">
                <a href="{{ route('admin.mahasiswa.index') }}?add=true" class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-slate-700 hover:border-blue-200 dark:hover:border-blue-800 hover:bg-blue-50 dark:hover:bg-blue-900/10 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 dark:text-white text-sm">Tambah Mahasiswa</p>
                        <p class="text-[11px] text-gray-500">Daftarkan mahasiswa baru</p>
                    </div>
                </a>

                <a href="{{ route('admin.lokasi.create') }}" class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-slate-700 hover:border-emerald-600/30 dark:hover:border-emerald-600/30 hover:bg-emerald-50 dark:hover:bg-emerald-900/10 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 dark:text-white text-sm">Tambah Lokasi</p>
                        <p class="text-[11px] text-gray-500">Atur titik presensi baru</p>
                    </div>
                </a>

                <a href="{{ route('admin.izin-cuti.index') }}" class="flex items-center gap-4 p-4 rounded-xl border border-gray-100 dark:border-slate-700 hover:border-yellow-200 dark:hover:border-yellow-800 hover:bg-yellow-50 dark:hover:bg-yellow-900/10 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-yellow-100 text-yellow-600 flex items-center justify-center group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-gray-900 dark:text-white text-sm">Review Izin & Cuti</p>
                        <p class="text-[11px] text-gray-500">Persetujuan pengajuan absensi</p>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Daily Attendance Table -->
    <div class="bg-white dark:bg-slate-800 rounded-2xl border border-gray-100 dark:border-slate-700 shadow-sm overflow-hidden mt-6 transition-colors duration-300">
        <div class="px-6 py-5 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center bg-gray-50/50 dark:bg-slate-800/50">
            <h3 class="font-bold text-gray-900 dark:text-white">Daftar Absensi Harian ({{ \Carbon\Carbon::now()->translatedFormat('d M Y') }})</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="text-xs text-gray-500 dark:text-gray-400 uppercase bg-gray-100 dark:bg-slate-900 border-b border-gray-200 dark:border-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-bold tracking-wider">Nama Mahasiswa</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Waktu Masuk</th>
                        <th class="px-6 py-4 font-bold tracking-wider">Waktu Keluar</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-center">Status Masuk</th>
                        <th class="px-6 py-4 font-bold tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700/50">
                    @forelse($todayAttendances as $attendance)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                    {{ substr($attendance->user->name ?? 'U', 0, 1) }}
                                </div>
                                <div class="font-medium text-gray-900 dark:text-white">{{ $attendance->user->name ?? 'Unknown User' }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $attendance->checkin_time ? \Carbon\Carbon::parse($attendance->checkin_time)->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-300">
                            {{ $attendance->checkout_time ? \Carbon\Carbon::parse($attendance->checkout_time)->format('H:i') : '-' }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            @if($attendance->status == 'HADIR')
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400 border border-green-200 dark:border-green-800 uppercase tracking-tighter">TEPAT WAKTU</span>
                            @elseif($attendance->status == 'TELAT')
                                <span class="px-2.5 py-1 rounded-lg text-[10px] font-black bg-yellow-100 text-yellow-700 dark:bg-yellow-900/30 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800 uppercase tracking-tighter">TERLAMBAT</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="#" class="text-xs font-bold text-blue-600 dark:text-blue-400 hover:text-blue-800 hover:underline">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500 dark:text-gray-400">
                            <svg class="w-12 h-12 mx-auto text-gray-300 dark:text-slate-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v16m8-8H4" />
                            </svg>
                            <p class="text-sm">Belum ada data absensi hari ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('attendanceChart');
        if(ctx) {
            // Helper function to create gradients
            const getGradient = (ctx, colorStart, colorEnd) => {
                const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, colorStart);
                gradient.addColorStop(1, colorEnd);
                return gradient;
            };

            window.attendanceChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartLabels) !!},
                    datasets: [
                        {
                            label: 'Tepat Waktu',
                            data: {!! json_encode($chartHadir) !!},
                            backgroundColor: getGradient(ctx.getContext('2d'), '#10b981', '#059669'), // Emerald 500 to 600
                            borderColor: '#059669',
                            borderWidth: 1,
                            borderRadius: 2, // Minimal rounding for "Squared" look
                            barThickness: 10,
                            categoryPercentage: 0.8,
                            barPercentage: 0.9
                        },
                        {
                            label: 'Terlambat',
                            data: {!! json_encode($chartTelat) !!},
                            backgroundColor: getGradient(ctx.getContext('2d'), '#f59e0b', '#d97706'), // Amber 500 to 600
                            borderColor: '#d97706',
                            borderWidth: 1,
                            borderRadius: 2,
                            barThickness: 10,
                            categoryPercentage: 0.8,
                            barPercentage: 0.9
                        },
                        {
                            label: 'Alpha',
                            data: {!! json_encode($chartAlpha) !!},
                            backgroundColor: getGradient(ctx.getContext('2d'), '#f43f5e', '#e11d48'), // Rose 500 to 600
                            borderColor: '#e11d48',
                            borderWidth: 1,
                            borderRadius: 2,
                            barThickness: 10,
                            categoryPercentage: 0.8,
                            barPercentage: 0.9
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 30,
                                font: {
                                    family: "'Inter', sans-serif",
                                    size: 11,
                                    weight: '600'
                                },
                                color: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b'
                            }
                        },
                        tooltip: {
                            backgroundColor: document.documentElement.classList.contains('dark') ? '#1e293b' : '#ffffff',
                            titleColor: document.documentElement.classList.contains('dark') ? '#f8fafc' : '#1e293b',
                            bodyColor: document.documentElement.classList.contains('dark') ? '#94a3b8' : '#64748b',
                            borderColor: document.documentElement.classList.contains('dark') ? '#334155' : '#e2e8f0',
                            borderWidth: 1,
                            padding: 12,
                            boxPadding: 6,
                            usePointStyle: true
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: document.documentElement.classList.contains('dark') ? '#334155' : '#f1f5f9',
                                drawBorder: false
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", size: 11 },
                                precision: 0,
                                color: '#94a3b8'
                            }
                        },
                        x: {
                            grid: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                font: { family: "'Inter', sans-serif", size: 11, weight: '500' },
                                color: '#94a3b8'
                            }
                        }
                    }
                }
            });
        }

        // Listen for Global Stats Updated Event from layout.admin
        window.addEventListener('stats-updated', (event) => {
            const data = event.detail;
            
            // Update KPI cards dynamically
            document.querySelectorAll('h3').forEach(h3 => {
                const card = h3.closest('.bg-white');
                if(!card) return;
                
                const labelElement = card.querySelector('p.text-sm');
                if(!labelElement) return;
                
                const label = labelElement.innerText;
                
                if(label.includes('Total Mahasiswa')) h3.innerText = data.totalEmployees;
                if(label.includes('Hadir Hari Ini')) h3.innerText = data.presentCount;
                if(label.includes('Terlambat')) h3.innerText = data.lateCount;
                if(label.includes('Titik Lokasi')) h3.innerText = data.totalLocations;
            });
        });
    });
</script>
@endpush
