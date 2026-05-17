@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">Lokasi Kantor</h2>
        <a href="{{ route('admin.lokasi.create') }}" class="inline-flex justify-center items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors shadow-sm w-full sm:w-auto">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Tambah Lokasi
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-colors">
        <div class="overflow-x-auto min-h-[300px]">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50/80 dark:bg-slate-800/80 text-gray-900 dark:text-gray-200 border-b border-gray-100 dark:border-slate-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider">Nama Lokasi</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider">Koordinat</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider">Radius</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 font-bold uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700/50 bg-white dark:bg-slate-800">
                    @forelse($locations as $location)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap font-bold text-gray-900 dark:text-white">
                            {{ $location->name }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-xs text-gray-500 dark:text-gray-400 font-mono">
                            {{ $location->latitude }}, {{ $location->longitude }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300 font-medium">
                            {{ $location->radius_meters }} meter
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($location->is_active)
                                <span class="px-3 py-1 inline-flex text-[10px] leading-5 font-black rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 border border-green-200 dark:border-green-800 uppercase tracking-tighter shadow-sm">Aktif</span>
                            @else
                                <span class="px-3 py-1 inline-flex text-[10px] leading-5 font-black rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800 uppercase tracking-tighter shadow-sm">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <div class="flex items-center justify-end gap-2">
                                <!-- Tombol Aktifkan/Nonaktifkan -->
                                <button type="button" 
                                    @click="selectedLoc = { id: '{{ $location->id }}', name: '{{ addslashes($location->name) }}', action: '{{ $location->is_active ? 'nonaktifkan' : 'aktifkan' }}' }; modalToggle = true"
                                    class="{{ $location->is_active ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-500 hover:bg-emerald-600' }} text-white p-2 rounded-xl shadow-lg transition-all duration-200 transform hover:scale-110 active:scale-95" 
                                    title="{{ $location->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    @if($location->is_active)
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                    @else
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    @endif
                                </button>

                                <a href="{{ route('admin.lokasi.edit', $location->id) }}" class="bg-blue-600 text-white p-2 rounded-xl shadow-lg hover:bg-blue-700 transition-all duration-200 transform hover:scale-110 active:scale-95" title="Edit">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </a>

                                <button type="button" 
                                    @click="selectedLoc = { id: '{{ $location->id }}', name: '{{ addslashes($location->name) }}' }; modalDelete = true"
                                    class="bg-red-600 text-white p-2 rounded-xl shadow-lg hover:bg-red-700 transition-all duration-200 transform hover:scale-110 active:scale-95" title="Delete">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400 bg-gray-50/30 dark:bg-slate-800/30">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="h-10 w-10 text-gray-300 dark:text-slate-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /></svg>
                                <p class="text-sm font-medium">Tidak ada data lokasi ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($locations->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 dark:border-slate-700 bg-gray-50 dark:bg-slate-800/80">
            {{ $locations->links() }}
        </div>
        @endif
    </div>

    @push('modals')
    <!-- Modals Section -->
    <div x-show="modalToggle || modalDelete" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4">
        <!-- Backdrop -->
        <div x-show="modalToggle || modalDelete" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" @click="modalToggle = false; modalDelete = false"></div>

        <!-- Modal Toggle Status -->
        <div x-show="modalToggle" x-transition.scale.duration.300ms class="relative bg-white dark:bg-slate-800 rounded-2xl text-center overflow-hidden shadow-2xl w-full max-w-sm border border-gray-100 dark:border-slate-700 z-50 p-8">
            <div :class="selectedLoc.action === 'aktifkan' ? 'bg-green-100 dark:bg-green-900/30' : 'bg-amber-100 dark:bg-amber-900/30'" class="mx-auto flex h-16 w-16 items-center justify-center rounded-full mb-6">
                <svg x-show="selectedLoc.action === 'aktifkan'" class="h-10 w-10 text-green-600 dark:text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <svg x-show="selectedLoc.action === 'nonaktifkan'" class="h-10 w-10 text-amber-600 dark:text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2" x-text="selectedLoc.action === 'aktifkan' ? 'Aktifkan Lokasi?' : 'Nonaktifkan Lokasi?'"></h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-8 px-4">Apakah Anda yakin ingin <span class="font-bold text-gray-900 dark:text-white" x-text="selectedLoc.action"></span> lokasi <span class="font-bold text-gray-900 dark:text-white" x-text="selectedLoc.name"></span>?</p>
            
            <form :action="'{{ route('admin.lokasi.index') }}/' + selectedLoc.id + '/toggle-status'" method="POST" class="flex gap-3">
                @csrf
                <button type="button" @click="modalToggle = false" class="flex-1 px-5 py-3 text-sm font-bold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-slate-700 rounded-xl hover:bg-gray-200 dark:hover:bg-slate-600 transition-all">Batal</button>
                <button type="submit" :class="selectedLoc.action === 'aktifkan' ? 'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-500/20' : 'bg-amber-600 hover:bg-amber-700 shadow-amber-500/20'" class="flex-1 px-5 py-3 text-sm font-bold text-white rounded-xl shadow-lg transition-all">Ya, Lanjutkan</button>
            </form>
        </div>

        <!-- Modal Delete -->
        <div x-show="modalDelete" x-transition.scale.duration.300ms class="relative bg-white dark:bg-slate-800 rounded-2xl text-center overflow-hidden shadow-2xl w-full max-w-sm border border-gray-100 dark:border-slate-700 z-50 p-8">
            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30 mb-6">
                <svg class="h-10 w-10 text-red-600 dark:text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Hapus Lokasi?</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-8 px-4 text-center leading-relaxed">Apakah Anda yakin ingin menghapus <span class="font-bold text-gray-900 dark:text-white" x-text="selectedLoc.name"></span>? Tindakan ini tidak dapat dibatalkan.</p>
            
            <form :action="'{{ route('admin.lokasi.index') }}/' + selectedLoc.id" method="POST" class="flex gap-3">
                @csrf
                @method('DELETE')
                <button type="button" @click="modalDelete = false" class="flex-1 px-5 py-3 text-sm font-bold text-gray-700 dark:text-gray-300 bg-gray-100 dark:bg-slate-700 rounded-xl hover:bg-gray-200 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-5 py-3 text-sm font-bold text-white bg-red-600 rounded-xl hover:bg-red-700 shadow-lg shadow-red-500/20 transition-all">Ya, Hapus</button>
            </form>
        </div>
    </div>
    @endpush
</div>
@endsection
