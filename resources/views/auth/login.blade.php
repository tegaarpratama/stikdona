@extends('layouts.guest')

@section('content')
<div class="text-center mb-8 flex flex-col items-center">
    <!-- Logo Wrapper (High Fidelity Brand Lockup) -->
    <div class="flex flex-col text-left transition-all -space-y-5 transform scale-110 mb-4">
        <!-- Baris Atas: Telkom + Ikon -->
        <div class="flex items-start gap-1.5 relative uppercase">
            <span class="text-[26px] font-black italic tracking-tighter text-slate-900 leading-none"
                style="position: relative !important; top: 18px !important;">Telkom</span>

            <!-- Logo Hand Icon -->
            <div class="shrink-0 -mt-0.5 -ml-1 transition-all duration-300">
                <img src="{{ asset('images/te4992t407-telkom-indonesia-logo-telkom-indonesia-tlk-market-capitalization.png') }}"
                    alt="Logo Icon" class="h-11 w-auto object-contain">
            </div>
        </div>

        <!-- Baris Bawah: Indonesia -->
        <div class="flex flex-col -space-y-1.5 uppercase">
            <span class="text-[20px] font-bold text-slate-900 leading-none tracking-tighter">Indonesia</span>
            <span class="text-[8px] font-bold text-slate-500 mt-2.5 lowercase whitespace-nowrap tracking-wide">the world in your hand</span>
        </div>
    </div>
    
    <div class="w-16 h-1 bg-[#CC0000] rounded-full mt-2"></div>
</div>

<form method="POST" action="{{ route('login.post') }}" id="loginForm">
    @csrf

    <!-- Employee ID -->
    <div>
        <label for="employee_id" class="block font-medium text-sm text-gray-700">Kode Pegawai</label>
        <input id="employee_id" class="block mt-1 w-full border-gray-300 focus:border-[#CC0000] focus:ring-[#CC0000] rounded-md shadow-sm px-4 py-2 border" type="text" name="employee_id" value="{{ old('employee_id') }}" required autofocus autocomplete="username" placeholder="">
        @error('employee_id')
            <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
        @enderror
    </div>

    <!-- Password -->
    <div class="mt-4">
        <label for="password" class="block font-medium text-sm text-gray-700">Password</label>
        <div class="relative">
            <input id="password" class="block mt-1 w-full border-gray-300 focus:border-[#CC0000] focus:ring-[#CC0000] rounded-md shadow-sm px-4 py-2 border" type="password" name="password" required autocomplete="current-password">
            <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 pr-3 flex items-center text-sm leading-5">
                <svg id="eyeIcon" class="h-5 w-5 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
    <div class="flex items-center justify-between mt-4">
        <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-[#CC0000] shadow-sm focus:ring-[#CC0000]" name="remember">
            <span class="ml-2 text-sm text-gray-600">Ingat saya</span>
        </label>
    </div>

    <div class="flex items-center justify-end mt-6">
        <button type="submit" id="submitBtn" class="w-full inline-flex justify-center items-center px-4 py-2 bg-[#CC0000] border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-800 focus:bg-red-800 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-[#CC0000] focus:ring-offset-2 transition ease-in-out duration-150">
            Masuk
        </button>
    </div>
</form>
@endsection

@push('scripts')
    @vite(['resources/js/pages/auth/login.js'])
@endpush
