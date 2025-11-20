<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\admin\DudiController;
use App\Http\Controllers\admin\KelasController;
use App\Http\Controllers\admin\PembimbingController;
use App\Http\Controllers\admin\SiswaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KegiatanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas',]);
    Route::resource('dudi', DudiController::class);
    Route::resource('pembimbing', PembimbingController::class);
    Route::resource('siswa', SiswaController::class);

    Route::get('/kegiatan', [KegiatanController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/absen', [AbsensiController::class, 'absen'])->name('absen');
});

Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kegiatan', KegiatanController::class);
    Route::resource('absensi', AbsensiController::class);
    Route::put('/absensi/pulang/{absen}', [AbsensiController::class, 'pulang'])->name('absensi.pulang');

    Route::get('profile', [SiswaController::class, 'ProfileSiswa'])->name('profile');
    Route::put('/profile/update', [SiswaController::class, 'ProfileUpdate'])->name('profile.update');
});


Route::prefix('pembimbing')->name('pembimbing.')->middleware(['auth', 'role:pembimbing'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/siswa', [SiswaController::class, 'siswa'])->name('siswa.index');

    // Kegiatan siswa
    Route::get('/siswa/{id}/kegiatan', [SiswaController::class, 'kegiatan'])->name('siswa.kegiatan');
    Route::put('/siswa/kegiatan/{id}/catatan', [SiswaController::class, 'updateCatatan'])->name('siswa.kegiatan.catatan');
    
    //absensi
    Route::get('/siswa/absensi/{id}', [SiswaController::class, 'siswaAbsensi'])->name('siswa.absensi');
    
});

