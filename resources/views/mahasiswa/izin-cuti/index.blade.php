@extends('layouts.app')

@section('content')
<div x-data="{ 
        showModal: false, 
        
        openModal() {
            this.showModal = true;
        }
    }" 
    class="max-w-6xl mx-auto space-y-6">

    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight">Ajukan Izin / Cuti</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Riwayat dan pengajuan permohonan ketidakhadiran Anda.</p>
        </div>
        
        <button @click="openModal()" class="inline-flex justify-center items-center px-6 py-3 bg-gradient-to-r from-emerald-600 to-teal-500 text-white rounded-2xl text-sm font-bold hover:from-emerald-700 hover:to-teal-600 transition-all shadow-lg shadow-emerald-500/20 w-full sm:w-auto active:scale-95 group">
            <svg class="h-5 w-5 mr-2 group-hover:rotate-90 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Buat Pengajuan Baru
        </button>
    </div>

    @if (session('success'))
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-400 rounded-2xl p-4 flex items-center gap-3 animate-fade-in-down">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-all duration-300">
        <div class="overflow-x-auto min-h-[400px] custom-scrollbar">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-gray-50 dark:bg-slate-900/50 text-gray-500 dark:text-slate-400 border-b border-gray-100 dark:border-slate-700">
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px]">Tipe Pengajuan</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px]">Tanggal</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px]">Alasan</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-widest text-[10px] text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 dark:divide-slate-700/50">
                    @forelse($permissions ?? [] as $permission)
                        @php /** @var \App\Models\Permission $permission */ @endphp
                        <tr class="hover:bg-gray-50/50 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center gap-2 font-bold text-gray-900 dark:text-white">
                                    <div class="w-2 h-2 rounded-full {{ $permission->leave_type == 'SAKIT' ? 'bg-amber-500' : ($permission->leave_type == 'CUTI' ? 'bg-blue-500' : 'bg-red-500') }}"></div>
                                    {{ $permission->leave_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-600 dark:text-slate-400 font-medium">
                                {{ \Carbon\Carbon::parse($permission->leave_date)->format('d M Y') }}
                                @if($permission->end_date)
                                    <span class="mx-1 text-gray-300">→</span> {{ \Carbon\Carbon::parse($permission->end_date)->format('d M Y') }}
                                @endif
                            </td>
                            <td class="px-6 py-4 max-w-xs">
                                <p class="text-gray-600 dark:text-slate-400 truncate text-xs">{{ $permission->reason }}</p>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($permission->status == 'PENDING')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-amber-50 dark:bg-amber-900/20 text-amber-600 dark:text-amber-400 border border-amber-100 dark:border-amber-800 italic uppercase tracking-wider">Menunggu</span>
                                @elseif($permission->status == 'APPROVED')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-green-50 dark:bg-green-900/20 text-green-600 dark:text-green-400 border border-green-100 dark:border-green-800 uppercase tracking-wider">Disetujui</span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[10px] font-black bg-red-50 dark:bg-red-900/20 text-red-600 dark:text-red-400 border border-red-100 dark:border-red-800 uppercase tracking-wider">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-24 text-center">
                            <div class="flex flex-col items-center justify-center opacity-40">
                                <div class="p-6 bg-slate-100 dark:bg-slate-900 rounded-full mb-4">
                                    <svg class="h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                </div>
                                <p class="text-sm font-bold text-slate-500 uppercase tracking-widest">Belum Ada Riwayat Pengajuan</p>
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
         class="fixed inset-0 z-[60] bg-slate-900/60 backdrop-blur-md" 
         @click="showModal = false" x-cloak></div>

    <!-- Modal Dialog -->
    <div x-show="showModal" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 translate-y-24"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 translate-y-24"
         class="fixed inset-0 z-[70] overflow-y-auto" x-cloak>
         
        <div class="flex min-h-full items-center justify-center p-4">
            <div class="relative w-full max-w-xl rounded-[2.5rem] bg-white dark:bg-slate-800 shadow-2xl p-8 md:p-10 text-left border border-white/20">
                
                <div class="flex items-center gap-4 mb-8">
                    <div class="p-3 bg-emerald-100 dark:bg-emerald-900/30 rounded-2xl text-emerald-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-2xl font-black text-gray-900 dark:text-white tracking-tight">Formulir Pengajuan</h3>
                        <p class="text-xs text-gray-400 font-bold uppercase tracking-widest mt-1">Lengkapi data di bawah ini</p>
                    </div>
                </div>

                <form action="{{ route('mahasiswa.izin.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-1">Tipe Pengajuan</label>
                        <select name="leave_type" required class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold appearance-none">
                            <option value="">-- Pilih Tipe --</option>
                            <option value="IZIN">Izin (Kepentingan/Urusan)</option>
                            <option value="SAKIT">Sakit (Butuh Istirahat)</option>
                            <option value="CUTI">Cuti (Libur/Lainnya)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-5">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-1">Mulai Tanggal</label>
                            <input type="date" name="leave_date" required class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-1">Sampai (Opsional)</label>
                            <input type="date" name="end_date" class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-1">Alasan Penjelasan</label>
                        <textarea name="reason" required class="w-full p-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold" rows="3" placeholder="Sertakan detail alasan Anda..."></textarea>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-[0.2em] ml-1">Lampiran (Opsional)</label>
                        <div class="relative">
                            <input type="file" name="attachment" class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-4 file:py-2.5 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:uppercase file:tracking-widest file:bg-slate-100 dark:file:bg-slate-700 file:text-slate-600 dark:file:text-white hover:file:bg-slate-200 transition-all border border-dashed border-slate-300 dark:border-slate-600 p-2 rounded-2xl">
                        </div>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter mt-1 italic">Maksimal 2MB (PDF/JPG/PNG)</p>
                    </div>

                    <div class="flex items-center justify-end gap-6 pt-8 mt-6">
                        <button type="button" @click="showModal = false" class="text-xs font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em] hover:text-slate-600 dark:hover:text-slate-300 transition-colors">
                            Batal
                        </button>
                        <button type="submit" class="px-10 py-4 text-xs font-black text-white bg-gradient-to-r from-emerald-600 to-teal-500 rounded-full hover:from-emerald-700 hover:to-teal-600 shadow-[0_15px_30px_rgba(16,185,129,0.3)] transition-all active:scale-95 uppercase tracking-widest">
                            Kirim Sekarang
                        </button>
                    </div>
                </form>

                <!-- Close Button -->
                <button @click="showModal = false" class="absolute top-8 right-8 text-slate-400 hover:text-slate-900 dark:hover:text-white transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
