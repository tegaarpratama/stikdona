@extends('layouts.admin')

@section('content')
<div x-data="{ 
        showModal: false, 
        currentPermission: {},
        
        openModal(permission) {
            this.currentPermission = permission;
            this.showModal = true;
        }
    }" 
    class="space-y-6 transition-colors duration-300">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Persetujuan Izin & Cuti</h2>
        
        <div class="flex items-center gap-3 w-full sm:w-auto">
            <a href="#" class="inline-flex justify-center items-center px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white rounded-lg text-sm font-medium transition-all duration-200 shadow-sm w-full sm:w-auto transform hover:scale-[1.02] active:scale-[0.98]">
                <svg class="h-5 w-5 mr-2 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export Laporan
            </a>
            <div class="flex rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 bg-white dark:bg-slate-800 p-1">
                <a href="{{ route('admin.izin-cuti.index') }}" class="px-4 py-2 text-sm font-medium rounded-md {{ !$status ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">Semua</a>
                <a href="{{ route('admin.izin-cuti.index', ['status' => 'PENDING']) }}" class="px-4 py-2 text-sm font-medium rounded-md {{ $status == 'PENDING' ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">Menunggu</a>
            </div>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors duration-300">
        <div class="overflow-x-auto min-h-[300px]">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 dark:bg-slate-900/80 text-gray-900 dark:text-gray-200 border-b border-gray-100 dark:border-slate-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-semibold uppercase tracking-wider">Tanggal Pengajuan</th>
                        <th class="px-6 py-4 font-semibold uppercase tracking-wider">Mahasiswa</th>
                        <th class="px-6 py-4 font-semibold uppercase tracking-wider">Tipe</th>
                        <th class="px-6 py-4 font-semibold uppercase tracking-wider">Tanggal Izin</th>
                        <th class="px-6 py-4 font-semibold uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 font-semibold uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
                    @forelse($permissions as $permission)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            {{ $permission->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-white">
                            {{ $permission->user->name ?? 'Unknown' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs">
                            <span class="px-2 py-1 font-semibold rounded 
                                @if($permission->leave_type == 'SAKIT') bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300
                                @elseif($permission->leave_type == 'CUTI') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300
                                @else bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-300 @endif">
                                {{ $permission->leave_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                            {{ $permission->leave_date->format('d M') }} 
                            @if($permission->end_date) - {{ $permission->end_date->format('d M Y') }} @else {{ $permission->leave_date->format('Y') }} @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                @if($permission->status == 'PENDING') bg-yellow-100 text-yellow-800 border border-yellow-200 dark:bg-yellow-900/30 dark:border-yellow-700 dark:text-yellow-300
                                @elseif($permission->status == 'APPROVED') bg-green-100 text-green-800 border border-green-200 dark:bg-green-900/30 dark:border-green-700 dark:text-green-300
                                @else bg-red-100 text-red-800 border border-red-200 dark:bg-red-900/30 dark:border-red-700 dark:text-red-300 @endif">
                                {{ ucfirst(strtolower($permission->status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            @if($permission->status == 'PENDING')
                            <button @click="openModal({{ json_encode($permission->load('user')) }})" class="inline-flex items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-xs font-bold hover:bg-emerald-700 transition-all shadow-sm transform hover:scale-105 active:scale-95">
                                PROSES
                            </button>
                            @else
                            <span class="text-xs text-gray-400 dark:text-slate-500 font-medium">Sudah Diproses</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 bg-gray-50/30 dark:bg-slate-900/30">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="h-12 w-12 text-gray-300 dark:text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm font-bold tracking-tight">Tidak ada data ditemukan.</p>
                                <p class="text-xs mt-1 opacity-60">Semua pengajuan dari mahasiswa akan muncul di sini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Backdrop -->
    <div x-show="showModal" x-transition.opacity 
         class="fixed inset-0 z-[60] bg-gray-900/60 dark:bg-slate-950/80 backdrop-blur-md" 
         @click="showModal = false" x-cloak></div>

    <!-- Modal Dialog -->
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-8 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-8 scale-95"
         class="fixed inset-0 z-[70] overflow-y-auto" x-cloak>
         
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-lg rounded-2xl bg-white dark:bg-slate-800 shadow-2xl p-6 md:p-8 text-left transition-all duration-300">
                
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-6 border-b border-gray-100 dark:border-slate-700 pb-3">Proses Pengajuan Izin/Cuti</h3>
                
                <div class="space-y-4 text-sm text-gray-600 dark:text-gray-300">
                    <div class="grid grid-cols-3 gap-2 border-b border-gray-50 dark:border-slate-700 pb-2">
                        <div class="text-gray-500">Mahasiswa</div>
                        <div class="col-span-2 font-medium text-gray-900 dark:text-white" x-text="currentPermission.user?.name || 'Unknown'"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 border-b border-gray-50 dark:border-slate-700 pb-2">
                        <div class="text-gray-500">Tipe</div>
                        <div class="col-span-2 font-medium text-gray-900 dark:text-white" x-text="currentPermission.leave_type"></div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 border-b border-gray-50 dark:border-slate-700 pb-2">
                        <div class="text-gray-500">Tanggal</div>
                        <div class="col-span-2 font-medium text-gray-900 dark:text-white">
                            <span x-text="new Date(currentPermission.leave_date).toLocaleDateString('id-ID', {day: '2-digit', month: 'short', year: 'numeric'})"></span>
                            <template x-if="currentPermission.end_date">
                                <span> - <span x-text="new Date(currentPermission.end_date).toLocaleDateString('id-ID', {day: '2-digit', month: 'short', year: 'numeric'})"></span></span>
                            </template>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-2 border-b border-gray-50 dark:border-slate-700 pb-2">
                        <div class="text-gray-500">Alasan</div>
                        <div class="col-span-2" x-text="currentPermission.reason"></div>
                    </div>
                </div>

                <form :action="`/admin/izin-cuti/${currentPermission.id}`" method="POST" class="mt-6 space-y-4" x-data="{ status: 'APPROVED' }">
                    @csrf
                    @method('PUT')
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tindakan</label>
                        <select name="status" x-model="status" class="w-full rounded-lg border-gray-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20">
                            <option value="APPROVED">Setujui Pengajuan</option>
                            <option value="REJECTED">Tolak Pengajuan</option>
                        </select>
                    </div>

                    <div x-show="status === 'REJECTED'">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Alasan Penolakan</label>
                        <textarea name="rejection_reason" class="w-full rounded-lg border-gray-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20" rows="3" placeholder="Berikan alasan penolakan..."></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100 dark:border-slate-700 mt-6">
                        <button type="button" @click="showModal = false" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-700 rounded-lg hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-6 py-2 text-sm font-bold text-white bg-emerald-600 border border-transparent rounded-lg hover:bg-emerald-700 transition-all shadow-md transform hover:scale-105 active:scale-95">
                            Simpan Keputusan
                        </button>
                    </div>
                </form>

                <!-- Tombol Close (X) Sudut Kanan Atas -->
                <button @click="showModal = false" class="absolute top-4 right-4 text-gray-400 hover:text-gray-900 dark:hover:text-white transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
