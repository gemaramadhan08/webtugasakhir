<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\KaryawanController as AdminKaryawanController;
use App\Http\Controllers\Admin\ShiftController as AdminShiftController;
use App\Http\Controllers\Admin\PresensiController as AdminPresensiController;
use App\Http\Controllers\Manajer\DashboardController as ManajerDashboardController;
use App\Http\Controllers\Manajer\PersetujuanIzinController as ManajerPersetujuanIzinController;
use App\Http\Controllers\Manajer\PresensiController as ManajerPresensiController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\Karyawan\PengajuanIzinController as KaryawanPengajuanIzinController;
use App\Http\Controllers\Karyawan\PresensiController as KaryawanPresensiController;

/*
|--------------------------------------------------------------------------
| Halaman Utama - Redirect Sesuai Sesi & Role
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'manajer' => redirect()->route('manajer.dashboard'),
            'karyawan' => redirect()->route('karyawan.dashboard'),
            default => redirect()->route('login'),
        };
    }
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Guest Only)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Profil & Kata Sandi Mandiri (Semua Role Terautentikasi)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::put('/', [ProfileController::class, 'update'])->name('update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
});

/*
|--------------------------------------------------------------------------
| Role: Administrator (CRUD Shift, Karyawan, Kiosk QR & Monitoring Presensi)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('shifts', AdminShiftController::class);
    Route::resource('karyawan', AdminKaryawanController::class);

    Route::get('/presensi', [AdminPresensiController::class, 'index'])->name('presensi.index');
    Route::get('/presensi/create', [AdminPresensiController::class, 'create'])->name('presensi.create');
    Route::post('/presensi', [AdminPresensiController::class, 'store'])->name('presensi.store');
    Route::get('/presensi/kiosk', [AdminPresensiController::class, 'kiosk'])->name('presensi.kiosk');
    Route::post('/presensi/kiosk/refresh', [AdminPresensiController::class, 'refreshQr'])->name('presensi.kiosk.refresh');
    Route::get('/presensi/export', [AdminPresensiController::class, 'export'])->name('presensi.export');
    Route::get('/presensi/print', [AdminPresensiController::class, 'print'])->name('presensi.print');
    Route::get('/presensi/{presensi}/edit', [AdminPresensiController::class, 'edit'])->name('presensi.edit');
    Route::put('/presensi/{presensi}', [AdminPresensiController::class, 'update'])->name('presensi.update');
    Route::delete('/presensi/{presensi}', [AdminPresensiController::class, 'destroy'])->name('presensi.destroy');
});

/*
|--------------------------------------------------------------------------
| Role: Manajer (Persetujuan Izin & Monitoring Presensi Tim)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:manajer'])->prefix('manajer')->name('manajer.')->group(function () {
    Route::get('/dashboard', [ManajerDashboardController::class, 'index'])->name('dashboard');
    Route::get('/izin', [ManajerPersetujuanIzinController::class, 'index'])->name('izin.index');
    Route::get('/izin/{izin}', [ManajerPersetujuanIzinController::class, 'show'])->name('izin.show');
    Route::patch('/izin/{izin}/status', [ManajerPersetujuanIzinController::class, 'updateStatus'])->name('izin.status');

    Route::get('/presensi', [ManajerPresensiController::class, 'index'])->name('presensi.index');
    Route::get('/presensi/export', [ManajerPresensiController::class, 'export'])->name('presensi.export');
    Route::get('/presensi/print', [ManajerPresensiController::class, 'print'])->name('presensi.print');
});

/*
|--------------------------------------------------------------------------
| Role: Karyawan (Presensi QR / Manual & CRUD Pengajuan Izin / Cuti)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanDashboardController::class, 'index'])->name('dashboard');

    Route::get('/presensi', [KaryawanPresensiController::class, 'index'])->name('presensi.index');
    Route::post('/presensi/scan', [KaryawanPresensiController::class, 'scan'])->name('presensi.scan');
    Route::post('/presensi/manual', [KaryawanPresensiController::class, 'manual'])->name('presensi.manual');

    Route::resource('izin', KaryawanPengajuanIzinController::class);
});
