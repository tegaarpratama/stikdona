@extends('layouts.guest')

@section('content')
<div class="text-center mb-8 flex flex-col items-center">
    <!-- Logo Wrapper -->
    <div class="flex flex-col items-center transition-all transform hover:scale-105 duration-300 mb-4 gap-2">
        <!-- Baris Atas: Nama Stikes -->
        <span class="text-[26px] font-black italic tracking-tighter bg-clip-text text-transparent bg-gradient-to-r from-emerald-700 to-teal-500 leading-none uppercase">
            STIKES DONA
        </span>

        <!-- Logo Image -->
        <div class="shrink-0 transition-all duration-300 relative group">
            <div class="absolute inset-0 bg-emerald-400/20 rounded-full blur-xl group-hover:bg-emerald-400/30 transition-all duration-300"></div>
            <img src="{{ asset('images/logo.png') }}" alt="STIKES Dona Logo" class="h-24 w-auto drop-shadow-lg relative z-10">
        </div>

        <!-- Baris Bawah: Tagline -->
        <div class="flex flex-col items-center uppercase mt-1">
            <span class="text-[20px] font-bold text-slate-800 leading-none tracking-tighter">PORTAL ABSENSI</span>
            <span class="text-[10px] font-semibold text-emerald-600 mt-1 uppercase tracking-[0.2em]">Mahasiswa</span>
        </div>
    </div>
    
    <div class="w-16 h-1.5 bg-gradient-to-r from-emerald-500 to-teal-400 rounded-full mt-3"></div>
</div>

<form method="POST" action="{{ route('login.post') }}" id="loginForm">
    @csrf

    <!-- NIM -->
    <div>
        <label for="employee_id" class="block font-medium text-sm text-slate-700">Nomor Induk Mahasiswa (NIM)</label>
        <input id="employee_id" class="block mt-1 w-full bg-white/50 backdrop-blur-sm border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm px-4 py-2.5 border transition-all duration-300" type="text" name="employee_id" value="{{ old('employee_id') }}" required autofocus autocomplete="username" placeholder="Masukkan NIM Anda">
        @error('employee_id')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div class="mt-5">
        <label for="password" class="block font-medium text-sm text-slate-700">Kata Sandi</label>
        <div class="relative mt-1">
            <input id="password" class="block w-full bg-white/50 backdrop-blur-sm border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm px-4 py-2.5 border transition-all duration-300" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5">
                <svg id="eyeIcon" class="h-5 w-5 text-gray-400 hover:text-emerald-600 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
            </button>
        </div>
        @error('password')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Remember Me -->
    <div class="flex items-center justify-between mt-5">
        <label for="remember_me" class="inline-flex items-center cursor-pointer">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500 cursor-pointer" name="remember">
            <span class="ml-2 text-sm text-slate-600">Ingat saya</span>
        </label>
    </div>

    <div class="mt-8">
        <button type="submit" id="submitBtn" class="w-full inline-flex justify-center items-center px-4 py-3 bg-gradient-to-r from-emerald-600 to-teal-500 border border-transparent rounded-xl font-bold text-sm text-white uppercase tracking-wider hover:from-emerald-700 hover:to-teal-600 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 shadow-lg shadow-emerald-500/30 transition-all duration-300 transform hover:-translate-y-0.5">
            Masuk
        </button>
    </div>
</form>
@endsection

@push('scripts')
    @vite(['resources/js/pages/auth/login.js'])
@endpush
