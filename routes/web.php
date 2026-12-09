<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuruController as AdminGuruController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwalController;
use App\Http\Controllers\Admin\JurusanController as AdminJurusanController;
use App\Http\Controllers\Admin\MapelController as AdminMapelController;
use App\Http\Controllers\Admin\RayonController as AdminRayonController;
use App\Http\Controllers\Admin\SiswaController as AdminSiswaController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Guru\NilaiController as GuruNilaiController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\NilaiController as SiswaNilaiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route(Auth::user()->dashboardRoute());
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Role: Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('jurusan', AdminJurusanController::class)->except(['show']);
        Route::resource('rayon', AdminRayonController::class)->except(['show']);
        Route::resource('mapel', AdminMapelController::class)->except(['show']);
        Route::resource('guru', AdminGuruController::class)->except(['show']);
        Route::resource('siswa', AdminSiswaController::class)->except(['show']);
        Route::resource('jadwal', AdminJadwalController::class)->except(['show']);
    });

// Role: Guru
Route::middleware(['auth', 'role:guru'])
    ->prefix('guru')
    ->name('guru.')
    ->group(function () {
        Route::get('/dashboard', [GuruDashboardController::class, 'index'])->name('dashboard');
        Route::get('/nilai', [GuruNilaiController::class, 'index'])->name('nilai.index');
        Route::post('/nilai/batch', [GuruNilaiController::class, 'storeBatch'])->name('nilai.batch');
        Route::get('/nilai/{nilai}/edit', [GuruNilaiController::class, 'edit'])->name('nilai.edit');
        Route::put('/nilai/{nilai}', [GuruNilaiController::class, 'update'])->name('nilai.update');
        Route::delete('/nilai/{nilai}', [GuruNilaiController::class, 'destroy'])->name('nilai.destroy');
        Route::get('/rekap-nilai', [GuruNilaiController::class, 'rekap'])->name('nilai.rekap');
        Route::get('/jadwal', [GuruNilaiController::class, 'jadwal'])->name('jadwal.index');
    });

// Role: Siswa
Route::middleware(['auth', 'role:siswa'])
    ->prefix('siswa')
    ->name('siswa.')
    ->group(function () {
        Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/nilai', [SiswaNilaiController::class, 'index'])->name('nilai.index');
    });
