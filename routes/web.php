<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Mahasiswa\BerandaController as MahasiswaBerandaController;
use App\Http\Controllers\Mahasiswa\RiwayatAbsenController as MahasiswaRiwayatAbsenController;
use App\Http\Controllers\Mahasiswa\ProfilSayaController as MahasiswaProfilSayaController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::guard('admin')->check()) {
        return redirect()->route('admin.beranda');
    }
    if (Auth::guard('web')->check()) {
        return redirect()->route('mahasiswa.beranda');
    }
    return redirect()->route('login');
});

// ========== AUTH: MAHASISWA ==========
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
use App\Http\Controllers\Admin\MahasiswaController as AdminMahasiswaController;
use App\Http\Controllers\Admin\LokasiController as AdminLokasiController;
use App\Http\Controllers\Admin\ShiftController as AdminShiftController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\IzinCutiController as AdminIzinCutiController;

// ========== ADMIN ROUTES ==========
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('beranda', [AdminBerandaController::class, 'index'])->name('beranda');
    Route::get('api/stats', [AdminBerandaController::class, 'getStats'])->name('get-stats');
    Route::resource('mahasiswa', AdminMahasiswaController::class);
    Route::post('mahasiswa/{mahasiswa}/toggle-status', [AdminMahasiswaController::class, 'toggleStatus'])->name('mahasiswa.toggle-status');
    Route::resource('lokasi', AdminLokasiController::class);
    Route::post('lokasi/{lokasi}/toggle-status', [AdminLokasiController::class, 'toggleStatus'])->name('lokasi.toggle-status');
    Route::resource('shift', AdminShiftController::class);
    
    // Profile Management
    Route::get('profile', [App\Http\Controllers\Admin\ProfileController::class, 'index'])->name('profile');
    Route::post('profile', [App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    
    Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
    Route::resource('izin-cuti', AdminIzinCutiController::class);

});

use App\Http\Controllers\Mahasiswa\IzinCutiController as MahasiswaIzinCutiController;

// ========== MAHASISWA ROUTES ==========
Route::middleware(['auth:web'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/beranda', [MahasiswaBerandaController::class, 'index'])->name('beranda');
    Route::get('/absen', [MahasiswaBerandaController::class, 'absenPage'])->name('absen');
    
    // Profile Management
    Route::get('profile', [MahasiswaProfilSayaController::class, 'show'])->name('profile');
    Route::post('profile', [MahasiswaProfilSayaController::class, 'update'])->name('profile.update');

    Route::post('/absen-masuk', [MahasiswaBerandaController::class, 'checkin'])->name('absen-masuk');
    Route::post('/absen-pulang', [MahasiswaBerandaController::class, 'checkout'])->name('absen-pulang');

    Route::get('/riwayat', [MahasiswaRiwayatAbsenController::class, 'index'])->name('riwayat');
    Route::get('/profil', [MahasiswaProfilSayaController::class, 'show'])->name('profil');
    Route::post('/profil', [MahasiswaProfilSayaController::class, 'update'])->name('profil.update');

    Route::resource('izin-cuti', MahasiswaIzinCutiController::class)->names([
        'index' => 'izin.index',
        'create' => 'izin.create',
        'store' => 'izin.store',
        'show' => 'izin.show',
    ])->except(['edit', 'update', 'destroy']);
});
