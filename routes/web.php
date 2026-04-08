<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Karyawan\BerandaController as KaryawanBerandaController;
use App\Http\Controllers\Karyawan\RiwayatAbsenController as KaryawanRiwayatAbsenController;
use App\Http\Controllers\Karyawan\ProfilSayaController as KaryawanProfilSayaController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.beranda');
    }
    if (Auth::guard('web')->check()) {
        return redirect()->route('karyawan.beranda');
    }
    return redirect()->route('login');
});

// ========== AUTH: EMPLOYEE ==========
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->name('login.post');
});

// ========== AUTH: ADMIN ==========
Route::middleware('guest')->prefix('admin')->group(function () {
    Route::get('login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('login', [LoginController::class, 'adminLogin'])->name('admin.login.post');
});

// ========== LOGOUT ==========
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\Admin\BerandaController as AdminBerandaController;
use App\Http\Controllers\Admin\KaryawanController as AdminKaryawanController;
use App\Http\Controllers\Admin\LokasiController as AdminLokasiController;
use App\Http\Controllers\Admin\ShiftController as AdminShiftController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\IzinCutiController as AdminIzinCutiController;

// ========== ADMIN ROUTES ==========
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('beranda', [AdminBerandaController::class, 'index'])->name('beranda');
    Route::get('api/stats', [AdminBerandaController::class, 'getStats'])->name('get-stats');
    Route::resource('karyawan', AdminKaryawanController::class);
    Route::post('karyawan/{karyawan}/toggle-status', [AdminKaryawanController::class, 'toggleStatus'])->name('karyawan.toggle-status');
    Route::resource('lokasi', AdminLokasiController::class);
    Route::post('lokasi/{lokasi}/toggle-status', [AdminLokasiController::class, 'toggleStatus'])->name('lokasi.toggle-status');
    Route::resource('shift', AdminShiftController::class);
    
    // Profile Management
    Route::get('profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::post('profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::resource('izin-cuti', AdminIzinCutiController::class);
});

use App\Http\Controllers\Karyawan\IzinCutiController as KaryawanIzinCutiController;

// ========== KARYAWAN ROUTES ==========
Route::middleware(['auth:web'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/beranda', [KaryawanBerandaController::class, 'index'])->name('beranda');
    
    // Profile Management
    Route::get('profile', [KaryawanProfilSayaController::class, 'show'])->name('profile');
    Route::post('profile', [KaryawanProfilSayaController::class, 'update'])->name('profile.update');

    Route::post('/absen-masuk', [KaryawanBerandaController::class, 'checkin'])->name('absen-masuk');
    Route::post('/absen-pulang', [KaryawanBerandaController::class, 'checkout'])->name('absen-pulang');

    Route::get('/riwayat', [KaryawanRiwayatAbsenController::class, 'index'])->name('riwayat');
    Route::get('/profil', [KaryawanProfilSayaController::class, 'show'])->name('profil');
    Route::post('/profil', [KaryawanProfilSayaController::class, 'update'])->name('profil.update');

    Route::resource('izin-cuti', KaryawanIzinCutiController::class)->names([
        'index' => 'izin.index',
        'create' => 'izin.create',
        'store' => 'izin.store',
        'show' => 'izin.show',
    ])->except(['edit', 'update', 'destroy']);
});
