@extends('layouts.admin')

@section('content')
<div class="space-y-6 max-w-4xl">
    <div class="flex items-center gap-4">
        <a href="{{ route('admin.mahasiswa.index') }}" class="text-gray-400 hover:text-gray-900 transition-colors">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
        </a>
        <h2 class="text-2xl font-bold text-gray-900 tracking-tight">{{ isset($mahasiswa) ? 'Edit Mahasiswa' : 'Tambah Mahasiswa Baru' }}</h2>
    </div>

    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-emerald-700 rounded-lg p-4 mb-4">
            <ul class="list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="{{ isset($mahasiswa) ? route('admin.mahasiswa.update', $mahasiswa->id) : route('admin.mahasiswa.store') }}" method="POST" class="p-6 md:p-8">
            @csrf
            @if(isset($mahasiswa))
                @method('PUT')
            @endif

            <h3 class="text-lg font-semibold text-gray-900 mb-6 pb-2 border-b border-gray-100">Informasi Pribadi</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                @if(isset($mahasiswa))
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">ID Mahasiswa</label>
                    <input type="text" value="{{ $mahasiswa->employee_id }}" disabled class="w-full border-gray-200 bg-gray-50 rounded-lg px-4 py-2.5 text-gray-500 cursor-not-allowed">
                    <p class="text-xs text-gray-400 mt-1">ID Mahasiswa digenerate otomatis dan tidak bisa diubah.</p>
                </div>
                @endif
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $mahasiswa->name ?? '') }}" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-600 focus:ring-emerald-600 px-4 py-2.5 border">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $mahasiswa->email ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-600 focus:ring-emerald-600 px-4 py-2.5 border">
                </div>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 mb-6 pb-2 border-b border-gray-100">Informasi Akademik</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Program Studi</label>
                    <input type="text" name="department" value="{{ old('department', $mahasiswa->department ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-600 focus:ring-emerald-600 px-4 py-2.5 border" placeholder="Cth: S1 Keperawatan, D3 Kebidanan">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Semester / Tingkat</label>
                    <input type="text" name="position" value="{{ old('position', $mahasiswa->position ?? '') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-600 focus:ring-emerald-600 px-4 py-2.5 border" placeholder="Cth: Semester 1, Tingkat 2">
                </div>
            </div>



            <h3 class="text-lg font-semibold text-gray-900 mb-6 pb-2 border-b border-gray-100">Keamanan Akses</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        {{ isset($mahasiswa) ? 'Password Baru (Opsional)' : 'Password Awal' }} <span class="text-red-500">{{ isset($mahasiswa) ? '' : '*' }}</span>
                    </label>
                    <input type="password" name="password" {{ isset($mahasiswa) ? '' : 'required' }} class="w-full border-gray-300 rounded-lg shadow-sm focus:border-emerald-600 focus:ring-emerald-600 px-4 py-2.5 border">
                    <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter dengan angka dan huruf.</p>
                </div>
                
                <div class="flex items-center mt-6">
                    <label class="inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-600 shadow-sm w-5 h-5" {{ old('is_active', isset($mahasiswa) ? $mahasiswa->is_active : true) ? 'checked' : '' }}>
                        <span class="ml-3 text-sm font-medium text-gray-700">Akun Aktif</span>
                    </label>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-6 border-t border-gray-100">
                <a href="{{ route('admin.mahasiswa.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm focus:ring-2 focus:ring-offset-2 focus:ring-emerald-600">
                    {{ isset($mahasiswa) ? 'Simpan Perubahan' : 'Tambah Mahasiswa' }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
