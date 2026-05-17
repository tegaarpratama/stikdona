@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight leading-none">Data Mahasiswa</h2>
        <div class="flex flex-col sm:flex-row w-full sm:w-auto gap-3">
            <a href="#" class="inline-flex justify-center items-center px-4 py-2 bg-[#10B981] hover:bg-[#059669] text-white rounded-lg text-sm font-medium transition-all duration-200 shadow-sm w-full sm:w-auto transform hover:scale-[1.02] active:scale-[0.98]">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Export
            </a>
            <button @click="modalAdd = true" class="inline-flex justify-center items-center px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm font-medium hover:bg-emerald-700 transition-colors shadow-sm w-full sm:w-auto active:scale-95 transition-all">
                <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                </svg>
                Tambah
            </button>
        </div>
    </div>

    @if (session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 animate-fade-in text-sm font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-all duration-300">
        <div class="p-4 border-b border-gray-100 dark:border-slate-700 flex justify-between items-center bg-gray-50/50 dark:bg-slate-900/50">
            <form action="{{ route('admin.mahasiswa.index') }}" method="GET" class="w-full max-w-md">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                    </div>
                    <input type="text" name="search" value="{{ $search }}" class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-slate-700 rounded-lg leading-5 bg-white dark:bg-slate-900 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-red-600 focus:border-red-600 sm:text-sm transition duration-150 ease-in-out dark:text-gray-200" placeholder="Cari ID atau Nama...">
                </div>
            </form>
        </div>
        
        <div class="overflow-x-auto min-h-[300px]">
            <table class="w-full text-left text-sm text-gray-600 dark:text-gray-300">
                <thead class="bg-gray-50 dark:bg-slate-900/80 text-gray-900 dark:text-gray-200 border-b border-gray-100 dark:border-slate-700 uppercase text-xs font-bold">
                    <tr>
                        <th class="px-6 py-4 tracking-wider">NIM & Nama</th>
                        <th class="px-6 py-4 tracking-wider">Email</th>
                        <th class="px-6 py-4 tracking-wider">Program Studi / Semester</th>
                        <th class="px-6 py-4 tracking-wider">Sesi Kelas</th>
                        <th class="px-6 py-4 tracking-wider text-center">Status</th>
                        <th class="px-6 py-4 tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-slate-700 bg-white dark:bg-slate-800">
                    @forelse($mahasiswa as $mahasiswa)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @if($mahasiswa->photo_url)
                                    <img src="{{ asset('storage/' . $mahasiswa->photo_url) }}" class="h-10 w-10 rounded-xl object-cover ring-2 ring-gray-100 dark:ring-slate-700 shadow-sm">
                                @else
                                    <div class="h-10 w-10 rounded-xl bg-red-600 flex items-center justify-center text-sm font-black text-white uppercase shrink-0 shadow-sm">
                                        {{ substr($mahasiswa->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="flex flex-col">
                                    <span class="font-black text-gray-900 dark:text-white leading-none">{{ $mahasiswa->name }}</span>
                                    <span class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">{{ $mahasiswa->employee_id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-600 dark:text-gray-400 font-medium">
                            {{ $mahasiswa->email ?? '-' }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-col">
                                <span class="text-xs font-bold text-gray-900 dark:text-white leading-none">{{ $mahasiswa->department ?? '-' }}</span>
                                <span class="text-[10px] text-gray-400 font-bold uppercase mt-1">{{ $mahasiswa->position ?? '-' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($mahasiswa->shift)
                                <span class="px-3 py-1 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 rounded-lg text-[11px] font-black uppercase tracking-wider border border-blue-100 dark:border-blue-800">
                                    {{ $mahasiswa->shift->name }}
                                </span>
                            @else
                                <span class="text-[11px] font-bold text-gray-400 italic">Belum Set</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center text-[10px]">
                            @if($mahasiswa->is_active)
                                <span class="px-3 py-1 font-black rounded-lg bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 border border-green-200 dark:border-green-800 uppercase tracking-tighter">Aktif</span>
                            @else
                                <span class="px-3 py-1 font-black rounded-lg bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800 uppercase tracking-tighter">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" 
                                    @click="selectedMhs = { 
                                        id: '{{ $mahasiswa->id }}', 
                                        name: '{{ addslashes($mahasiswa->name) }}',
                                        is_active: '{{ $mahasiswa->is_active }}'
                                    }; modalToggle = true"
                                    class="{{ $mahasiswa->is_active ? 'bg-amber-500 hover:bg-amber-600' : 'bg-emerald-500 hover:bg-emerald-600' }} text-white p-2 rounded-xl shadow-lg transition-all transform hover:scale-110 active:scale-95">
                                    @if($mahasiswa->is_active)
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" /></svg>
                                    @else
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    @endif
                                </button>
                                <button @click="selectedMhs = {
                                    id: '{{ $mahasiswa->id }}',
                                    name: '{{ addslashes($mahasiswa->name) }}',
                                    email: '{{ $mahasiswa->email }}',
                                    department: '{{ addslashes($mahasiswa->department) }}',
                                    position: '{{ addslashes($mahasiswa->position) }}',
                                    shift_id: '{{ $mahasiswa->shift_id }}',
                                    is_active: '{{ $mahasiswa->is_active }}'
                                }; modalEdit = true" class="bg-blue-600 text-white p-2 rounded-xl shadow-lg hover:bg-blue-700 transition-all transform hover:scale-110 active:scale-95">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" /></svg>
                                </button>
                                <button @click="selectedMhs = {
                                    id: '{{ $mahasiswa->id }}',
                                    name: '{{ addslashes($mahasiswa->name) }}'
                                }; modalDelete = true" class="bg-red-600 text-white p-2 rounded-xl shadow-lg hover:bg-red-700 transition-all transform hover:scale-110 active:scale-95">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 bg-gray-50/30 dark:bg-slate-900/30">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="h-10 w-10 text-gray-300 dark:text-gray-600 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                <p class="text-sm font-medium">Data Mahasiswa tidak ditemukan.</p>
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

@push('modals')
    <div x-show="modalAdd || modalEdit || modalDelete || modalToggle" x-cloak class="fixed inset-0 z-[999] flex items-center justify-center p-4 sm:p-0">
        <!-- Backdrop -->
        <div x-show="modalAdd || modalEdit || modalDelete || modalToggle" x-transition.opacity class="fixed inset-0 bg-slate-900/60 backdrop-blur-md transition-opacity" @click="modalAdd = false; modalEdit = false; modalDelete = false; modalToggle = false"></div>

        <!-- Modal Toggle Status -->
        <div x-show="modalToggle" x-transition.scale.duration.300ms class="relative bg-white dark:bg-slate-800 rounded-3xl text-center overflow-hidden shadow-2xl w-full max-w-sm border border-gray-100 dark:border-slate-700 z-50 p-8">
            <div :class="selectedMhs.is_active == 1 ? 'bg-amber-100 dark:bg-amber-900/30' : 'bg-green-100 dark:bg-green-900/30'" class="mx-auto flex h-20 w-20 items-center justify-center rounded-full mb-6 transition-colors duration-300">
                <svg x-show="selectedMhs.is_active == 0" class="h-10 w-10 text-green-600 dark:text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                <svg x-show="selectedMhs.is_active == 1" class="h-10 w-10 text-amber-600 dark:text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <h3 class="text-xl font-black text-gray-900 dark:text-white mb-2 leading-tight" x-text="selectedMhs.is_active == 1 ? 'Nonaktifkan Akun?' : 'Aktifkan Akun?'"></h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-8 px-4 leading-relaxed">Ubah status akses untuk <span class="font-bold text-gray-900 dark:text-white" x-text="selectedMhs.name"></span>?</p>
            
            <form :action="'{{ route('admin.mahasiswa.index') }}/' + selectedMhs.id + '/toggle-status'" method="POST" class="flex gap-4">
                @csrf
                <button type="button" @click="modalToggle = false" class="flex-1 px-5 py-3 text-sm font-bold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-slate-700 rounded-2xl hover:bg-gray-200 dark:hover:bg-slate-600 transition-all">Batal</button>
                <button type="submit" :class="selectedMhs.is_active == 0 ? 'bg-emerald-600' : 'bg-amber-600'" class="flex-1 px-5 py-3 text-sm font-bold text-white rounded-2xl shadow-xl transition-all active:scale-95">Ya, Proses</button>
            </form>
        </div>

        <!-- Modal Tambah / Edit (Merged Style) -->
        <template x-if="modalAdd || modalEdit">
            <div x-show="modalAdd || modalEdit" x-transition.scale.duration.300ms 
                 class="relative bg-white dark:bg-slate-800 rounded-3xl text-left overflow-hidden shadow-2xl w-full border border-gray-100 dark:border-slate-700 z-50 flex flex-col max-h-[95vh] sm:max-w-xl">
                
                <div class="flex items-center justify-between px-8 py-6 border-b border-gray-100 dark:border-slate-700/50 bg-gray-50/50 dark:bg-slate-900/50">
                    <div>
                        <h3 class="text-xl font-black text-gray-900 dark:text-white leading-none" x-text="modalAdd ? 'Tambah Mahasiswa' : 'Edit Mahasiswa'"></h3>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1.5" x-text="modalAdd ? 'Buat identitas akun baru' : 'Sesuaikan data personil'"></p>
                    </div>
                    <button @click="modalAdd = false; modalEdit = false" type="button" class="text-gray-400 hover:text-red-500 transition-colors">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                
                <form :action="modalAdd ? '{{ route('admin.mahasiswa.store') }}' : '{{ route('admin.mahasiswa.index') }}/' + selectedMhs.id" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      class="overflow-y-auto p-8 custom-scrollbar">
                    @csrf
                    <template x-if="modalEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <div class="space-y-6">
                        <!-- Input Nama & Email -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider ml-1">Nama Lengkap <span class="text-red-500">*</span></label>
                                <input type="text" name="name" :value="modalEdit ? selectedMhs.name : ''" required class="w-full px-5 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-gray-900 dark:text-white focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all font-bold md:text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider ml-1">Email</label>
                                <input type="email" name="email" :value="modalEdit ? selectedMhs.email : ''" class="w-full px-5 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-gray-900 dark:text-white focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all font-bold md:text-sm">
                            </div>
                        </div>

                        <!-- Departemen & Jabatan -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider ml-1">Program Studi</label>
                                <input type="text" name="department" :value="modalEdit ? selectedMhs.department : ''" class="w-full px-5 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-gray-900 dark:text-white focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all font-bold md:text-sm">
                            </div>
                            <div class="space-y-1.5">
                                <label class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider ml-1">Semester / Tingkat</label>
                                <input type="text" name="position" :value="modalEdit ? selectedMhs.position : ''" class="w-full px-5 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-gray-900 dark:text-white focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all font-bold md:text-sm">
                            </div>
                        </div>

                        <!-- Shift Selection -->
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider ml-1">Jadwal Sesi / Shift Kelas</label>
                            <select name="shift_id" class="w-full px-5 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-gray-900 dark:text-white focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all font-bold md:text-sm appearance-none cursor-pointer">
                                <option value="">-- Pilih Shift (Opsional) --</option>
                                @foreach($shifts as $shift)
                                    <option value="{{ $shift->id }}" :selected="modalEdit && selectedMhs.shift_id == '{{ $shift->id }}'">{{ $shift->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Password (Default for New, Change for Edit) -->
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-bold text-gray-400 dark:text-slate-500 uppercase tracking-wider ml-1" x-text="modalAdd ? 'Password Default' : 'Ganti Password (Opsional)'"></label>
                            <input type="text" name="password" :value="modalAdd ? '{{ Str::random(8) }}' : ''" :required="modalAdd" class="w-full px-5 py-3 rounded-2xl border border-gray-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 text-gray-900 dark:text-white focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all font-bold font-mono md:text-sm" :placeholder="modalEdit ? 'Isi hanya jika ingin ganti password' : ''">
                        </div>

                        <div class="flex flex-col sm:flex-row gap-6 p-4 bg-gray-50/50 dark:bg-slate-900/30 rounded-2xl border border-gray-100 dark:border-slate-700/50">
                            <div class="flex items-center gap-3">
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" :checked="modalAdd || selectedMhs.is_active == 1" class="sr-only peer">
                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none dark:bg-slate-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500"></div>
                                    <span class="ml-3 text-[11px] font-bold text-gray-500 dark:text-gray-400 uppercase">Akun Aktif</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-3 justify-end pt-6 border-t border-gray-100 dark:border-slate-700/50">
                        <button type="button" @click="modalAdd = false; modalEdit = false" class="px-6 py-3 text-sm font-bold text-gray-500 dark:text-gray-400">Batal</button>
                        <button type="submit" class="px-10 py-3 text-sm font-bold text-white bg-red-600 rounded-[1.25rem] shadow-xl shadow-red-600/20 hover:scale-105 active:scale-95 transition-all" x-text="modalAdd ? 'Simpan Mahasiswa' : 'Update Data'"></button>
                    </div>
                </form>
            </div>
        </template>

        <!-- Modal Delete -->
        <div x-show="modalDelete" x-transition.scale.duration.300ms 
             class="relative bg-white dark:bg-slate-800 rounded-3xl text-center overflow-hidden shadow-2xl w-full max-w-sm border border-gray-100 dark:border-slate-700 z-50 p-10"
             style="max-width: 400px;">
            <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-red-50 dark:bg-red-900/20 mb-6">
                <svg class="h-10 w-10 text-red-600 dark:text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>
            <h3 class="text-xl font-black text-gray-900 dark:text-white mb-2 leading-tight">Hapus Mahasiswa?</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-8 px-4 leading-relaxed">Personil <span class="font-bold text-gray-900 dark:text-white" x-text="selectedMhs.name"></span> akan dihapus permanen. Lanjutkan?</p>
            
            <form :action="'{{ route('admin.mahasiswa.index') }}/' + selectedMhs.id" method="POST" class="flex gap-4">
                @csrf
                @method('DELETE')
                <button type="button" @click="modalDelete = false" class="flex-1 px-5 py-3 text-sm font-bold text-gray-500 dark:text-gray-400 bg-gray-100 dark:bg-slate-700 rounded-2xl hover:bg-gray-200 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-5 py-3 text-sm font-bold text-white bg-red-600 rounded-2xl shadow-xl shadow-red-600/20 transition-all active:scale-95">Ya, Hapus</button>
            </form>
        </div>
    </div>
@endpush

@push('scripts')
<style>
    .animate-fade-in { animation: fadeIn 0.4s ease-out; }
    @keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 10px; }
</style>
@endpush

@endsection
