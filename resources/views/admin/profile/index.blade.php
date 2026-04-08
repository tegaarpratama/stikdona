@extends('layouts.admin')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header Page -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800 dark:text-white">Pengaturan Profil</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Kelola informasi akun dan preferensi keamanan Anda.</p>
        </div>
    </div>

    @if(session('success'))
    <div class="p-4 rounded-xl bg-green-50 border border-green-100 text-green-700 dark:bg-green-900/10 dark:border-green-800 dark:text-green-400 flex items-center gap-3 animate-fade-in">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span class="text-sm font-semibold">{{ session('success') }}</span>
    </div>
    @endif

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Side: Profile Photo -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 p-8 text-center sticky top-6">
                    <div class="relative group mx-auto w-36 h-36 mb-6">
                        <div class="w-full h-full rounded-3xl bg-slate-50 dark:bg-slate-900/50 flex items-center justify-center overflow-hidden border-2 border-dashed border-slate-200 dark:border-slate-700 transition-all group-hover:border-red-500 shadow-inner">
                            @if($admin->image)
                                <img id="preview-img" src="{{ asset('storage/' . $admin->image) }}" class="w-full h-full object-cover">
                            @else
                                <div id="placeholder-icon" class="text-slate-300 dark:text-slate-600">
                                    <svg class="h-20 w-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </div>
                                <img id="preview-img" class="w-full h-full object-cover hidden">
                            @endif
                        </div>
                        <label for="image" class="absolute -bottom-2 -right-2 bg-red-600 hover:bg-red-700 text-white p-2.5 rounded-2xl shadow-xl cursor-pointer transition-all hover:scale-110 active:scale-95 border-4 border-white dark:border-slate-800">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </label>
                        <input type="file" name="image" id="image" class="hidden" accept="image/*" onchange="previewImage(this)">
                    </div>
                    <div class="space-y-1">
                        <h2 class="text-xl font-black text-slate-800 dark:text-white tracking-tight">{{ $admin->username }}</h2>
                        <p class="text-xs font-bold text-red-600 dark:text-red-500 uppercase tracking-[0.2em]">Administrator</p>
                    </div>
                    
                    <div class="mt-8 pt-6 border-t border-slate-100 dark:border-slate-700/50">
                        <p class="text-[10px] text-slate-400 dark:text-slate-500 leading-relaxed italic">Direkomendasikan foto 1:1, max 2MB (JPG, PNG).</p>
                    </div>
                </div>
            </div>

            <!-- Right Side: Account Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Personal Info -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 dark:border-slate-700/50 bg-gray-50/50 dark:bg-slate-900/50">
                        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">Informasi Dasar</span>
                    </div>
                    <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider ml-1">Username <span class="text-red-500">*</span></label>
                            <input type="text" name="username" value="{{ old('username', $admin->username) }}" class="w-full px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all outline-none text-slate-800 dark:text-white font-bold">
                            @error('username') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider ml-1">Email Utama <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $admin->email) }}" class="w-full px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all outline-none text-slate-800 dark:text-white font-bold">
                            @error('email') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider ml-1">Departemen</label>
                            <input type="text" name="department" value="{{ old('department', $admin->department) }}" class="w-full px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all outline-none text-slate-800 dark:text-white font-bold">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider ml-1">Jabatan</label>
                            <input type="text" name="position" value="{{ old('position', $admin->position) }}" class="w-full px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all outline-none text-slate-800 dark:text-white font-bold">
                        </div>
                    </div>
                </div>

                <!-- Security Section -->
                <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-sm border border-gray-100 dark:border-slate-700 overflow-hidden">
                    <div class="p-5 border-b border-gray-50 dark:border-slate-700/50 bg-gray-50/50 dark:bg-slate-900/50">
                        <span class="text-[10px] font-black text-slate-400 dark:text-slate-500 uppercase tracking-[0.2em]">Keamanan & Password</span>
                    </div>
                    <div class="p-8">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider ml-1">Password Baru</label>
                                <input type="password" name="password" class="w-full px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all outline-none text-slate-800 dark:text-white font-bold" placeholder="Tetap kosong jika tidak diubah">
                                @error('password') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="text-[11px] font-bold text-slate-400 dark:text-slate-500 uppercase tracking-wider ml-1">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="w-full px-5 py-3 rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900/50 focus:ring-4 focus:ring-red-600/5 focus:border-red-600 transition-all outline-none text-slate-800 dark:text-white font-bold" placeholder="Ulangi password baru">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex justify-end gap-3">
                    <button type="reset" class="px-6 py-2.5 rounded-xl text-sm font-bold text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                        Batalkan
                    </button>
                    <button type="submit" class="px-8 py-2.5 rounded-xl text-sm font-bold text-white bg-red-600 hover:bg-red-700 shadow-lg shadow-red-600/20 transition-all active:scale-95 flex items-center gap-2">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

@push('styles')
<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in { animation: fade-in 0.3s ease-out; }
</style>
@endpush

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const previewImg = document.getElementById('preview-img');
                const placeholder = document.getElementById('placeholder-icon');
                
                previewImg.src = e.target.result;
                previewImg.classList.remove('hidden');
                if (placeholder) placeholder.classList.add('hidden');
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
