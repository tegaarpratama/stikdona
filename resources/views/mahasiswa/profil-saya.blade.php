@extends('layouts.app')

@section('content')
<div class="space-y-6 max-w-5xl mx-auto pb-10">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-extrabold text-gray-900 dark:text-white tracking-tight leading-none">Profil Saya</h2>
    </div>

    @if (session('success'))
        <div class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-400 rounded-2xl p-4 flex items-center gap-3 animate-fade-in">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span class="text-sm font-bold">{{ session('success') }}</span>
        </div>
    @endif
    
    @if ($errors->any())
        <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-400 rounded-2xl p-4 animate-fade-in">
            <ul class="text-sm font-bold space-y-1 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Profile Card & Photo -->
            <div class="md:col-span-4 space-y-6">
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-slate-700 p-8 text-center relative overflow-hidden transition-all duration-300">
                    <div class="absolute top-0 left-0 w-full h-24 bg-gradient-to-br from-emerald-600 to-teal-500 -z-0"></div>
                    
                    <div class="relative z-10">
                        <div class="group relative w-32 h-32 mx-auto mb-4">
                            <div class="w-full h-full rounded-full bg-white dark:bg-slate-900 p-1.5 shadow-xl overflow-hidden border-2 border-white dark:border-slate-700">
                                @if($user->photo_url)
                                    <img id="preview-img" src="{{ asset('storage/' . $user->photo_url) }}" alt="Profile" class="w-full h-full object-cover rounded-full">
                                @else
                                    <div id="placeholder-avatar" class="w-full h-full bg-slate-100 dark:bg-slate-700 text-emerald-600 flex items-center justify-center text-4xl font-black rounded-full uppercase leading-none">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>
                                    <img id="preview-img" class="w-full h-full object-cover rounded-full hidden">
                                @endif
                            </div>
                            <label for="photo" class="absolute bottom-0 right-0 bg-white dark:bg-slate-900 text-slate-800 dark:text-white p-2 rounded-full shadow-lg border border-gray-100 dark:border-slate-700 cursor-pointer hover:scale-110 active:scale-95 transition-all">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </label>
                            <input type="file" name="photo" id="photo" class="hidden" accept="image/*" onchange="previewUserImage(this)">
                        </div>
                        
                        <h3 class="text-xl font-black text-gray-900 dark:text-white tracking-tight leading-tight">{{ $user->name }}</h3>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-[0.2em] mt-1">{{ $user->employee_id }}</p>
                        
                        <div class="mt-8 space-y-4 text-left">
                            <div class="p-4 rounded-2xl bg-gray-50 dark:bg-slate-900/50 border border-gray-100 dark:border-slate-700 transition-colors">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">DIVISI & JABATAN</p>
                                <p class="text-sm font-bold text-gray-900 dark:text-white leading-tight">{{ $user->department ?? '-' }} / {{ $user->position ?? '-' }}</p>
                            </div>
                            <div class="p-4 rounded-2xl bg-gray-50 dark:bg-slate-900/50 border border-gray-100 dark:border-slate-700 transition-colors">
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1">JADWAL SHIFT</p>
                                <p class="text-sm font-bold text-gray-900 dark:text-white leading-tight">{{ $user->shift ? $user->shift->name : 'Belum ditentukan' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Details & Security -->
            <div class="md:col-span-8 space-y-6">
                <!-- Profile Information -->
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-all duration-300">
                    <div class="px-8 py-6 border-b border-gray-100 dark:border-slate-700 flex items-center gap-4 bg-gray-50/30 dark:bg-slate-800/50">
                        <div class="p-2 bg-emerald-50 dark:bg-emerald-900/20 rounded-xl text-emerald-600">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-gray-900 dark:text-white uppercase tracking-tight leading-none">Detail Akun</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Kelola data profil utama Anda</p>
                        </div>
                    </div>
                    
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-widest ml-1">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold outline-none">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-widest ml-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold outline-none">
                        </div>
                    </div>
                </div>

                <!-- Password Change Section -->
                <div class="bg-white dark:bg-slate-800 rounded-[2.5rem] shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden transition-all duration-300">
                    <div class="px-8 py-6 border-b border-gray-100 dark:border-slate-700 flex items-center gap-4 bg-gray-50/30 dark:bg-slate-800/50">
                        <div class="p-2 bg-blue-50 dark:bg-blue-900/20 rounded-xl text-blue-600">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                        </div>
                        <div>
                            <h3 class="text-lg font-black text-gray-900 dark:text-white uppercase tracking-tight leading-none">Keamanan Akun</h3>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">Opsional: Ubah kata sandi Anda</p>
                        </div>
                    </div>
                    
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2 md:col-span-2">
                                <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-widest ml-1">Password Saat Ini (Untuk Keamanan)</label>
                                <input type="password" name="current_password" class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold outline-none" placeholder="Isi hanya jika ingin mengubah password">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-widest ml-1">Password Baru</label>
                                <input type="password" name="password" class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold outline-none">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-gray-400 dark:text-slate-500 uppercase tracking-widest ml-1">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="w-full h-12 px-4 rounded-2xl bg-gray-50 dark:bg-slate-900 border-gray-200 dark:border-slate-700 dark:text-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all font-semibold outline-none">
                            </div>
                        </div>
                        
                        <div class="mt-10 flex justify-end">
                            <button type="submit" class="group flex items-center gap-3 px-10 py-4 bg-slate-900 dark:bg-emerald-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] shadow-xl hover:scale-105 active:scale-95 transition-all">
                                <span>Simpan Perubahan</span>
                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.4s ease-out; }
</style>
@endpush

@push('scripts')
<script>
    function previewUserImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const previewImg = document.getElementById('preview-img');
                const placeholder = document.getElementById('placeholder-avatar');
                
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush


