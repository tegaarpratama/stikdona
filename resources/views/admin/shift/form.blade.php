@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.shift.index') }}" class="p-2 text-gray-500 hover:text-gray-900 bg-white rounded-lg border border-gray-200 hover:bg-gray-50 transition-colors shadow-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">
            {{ isset($shift) ? 'Edit Shift' : 'Tambah Shift Baru' }}
        </h2>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ isset($shift) ? route('admin.shift.update', $shift->id) : route('admin.shift.store') }}" method="POST" class="p-6 sm:p-8">
            @csrf
            @if(isset($shift))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Shift Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Shift <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $shift->name ?? '') }}" 
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('name') border-red-500 @enderror" 
                        required placeholder="Contoh: Shift Pagi">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Range Masuk -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2 pb-2">
                        <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2">Waktu Masuk (Check-in)</h3>
                    </div>
                    <div>
                        <label for="checkin_start" class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Awal Buka Absen</label>
                        <input type="time" name="checkin_start" id="checkin_start" value="{{ old('checkin_start', isset($shift) ? date('H:i', strtotime($shift->checkin_start)) : '') }}" 
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('checkin_start') border-red-500 @enderror" required>
                        @error('checkin_start')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="checkin_end" class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Akhir Tutup Absen</label>
                        <input type="time" name="checkin_end" id="checkin_end" value="{{ old('checkin_end', isset($shift) ? date('H:i', strtotime($shift->checkin_end)) : '') }}" 
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('checkin_end') border-red-500 @enderror" required>
                        @error('checkin_end')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Range Keluar -->
                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100 md:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2 pb-2">
                        <h3 class="text-sm font-semibold text-gray-900 border-b border-gray-200 pb-2">Waktu Keluar (Check-out)</h3>
                    </div>
                    <div>
                        <label for="checkout_start" class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Awal Bisa Pulang</label>
                        <input type="time" name="checkout_start" id="checkout_start" value="{{ old('checkout_start', isset($shift) ? date('H:i', strtotime($shift->checkout_start)) : '') }}" 
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('checkout_start') border-red-500 @enderror" required>
                        @error('checkout_start')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="checkout_end" class="block text-xs font-medium text-gray-500 mb-1 uppercase tracking-wider">Akhir Batas Pulang</label>
                        <input type="time" name="checkout_end" id="checkout_end" value="{{ old('checkout_end', isset($shift) ? date('H:i', strtotime($shift->checkout_end)) : '') }}" 
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('checkout_end') border-red-500 @enderror" required>
                        @error('checkout_end')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Late After -->
                <div>
                    <label for="late_after" class="block text-sm font-medium text-gray-700 mb-1">Batas Telat Masuk <span class="text-red-500">*</span></label>
                    <input type="time" name="late_after" id="late_after" value="{{ old('late_after', isset($shift) ? date('H:i', strtotime($shift->late_after)) : '') }}" 
                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-emerald-600 focus:ring focus:ring-emerald-600/20 @error('late_after') border-red-500 @enderror" required>
                    <p class="text-xs text-gray-500 mt-1">Lewat dari jam ini, status menjadi Terlambat (TELAT).</p>
                    @error('late_after')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Is Active -->
                <div class="pt-6">
                    <label class="flex items-center cursor-pointer">
                        <div class="relative">
                            <input type="checkbox" name="is_active" value="1" class="sr-only" {{ old('is_active', $shift->is_active ?? true) ? 'checked' : '' }}>
                            <div class="block bg-gray-200 w-10 h-6 rounded-full transition-colors"></div>
                            <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform"></div>
                        </div>
                        <div class="ml-3 text-sm font-medium text-gray-700">Status Aktif</div>
                    </label>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-3 pt-6 border-t border-gray-100">
                <button type="reset" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
                    Reset Form
                </button>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 border border-transparent rounded-lg hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600 transition-colors shadow-sm">
                    Simpan Shift
                </button>
            </div>
        </form>
    </div>
</div>

<style>
/* Custom Toggle Switch Styles */
input:checked ~ .block {
    background-color: #10B981; /* Tailwind emerald-500 */
}
input:checked ~ .dot {
    transform: translateX(100%);
}
</style>
@endsection
