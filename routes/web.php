<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Auth
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ASN (harus login)
Route::middleware('auth')->group(function () {
    Route::get('/beranda', [AbsensiController::class, 'beranda'])->name('absensi.beranda');
    Route::post('/presensi/masuk', [AbsensiController::class, 'presensiMasuk'])->name('absensi.masuk');
    Route::post('/presensi/pulang', [AbsensiController::class, 'presensiPulang'])->name('absensi.pulang');
    Route::get('/riwayat', [AbsensiController::class, 'riwayat'])->name('absensi.riwayat');

    // Detail presensi punya sendiri (foto masuk/pulang). Sengaja diletakkan
    // di luar grup admin biar ASN biasa juga bisa buka, tapi tetep dicek
    // di controller-nya biar gak bisa lihat punya orang lain.
    Route::get('/riwayat/{absensi}', [AbsensiController::class, 'riwayatDetail'])->name('absensi.riwayat.detail');

    // Admin
    Route::middleware('admin')->group(function () {
        Route::get('/admin/dashboard', [AbsensiController::class, 'dashboard'])->name('absensi.dashboard');
        Route::get('/admin/absensi/{absensi}', [AbsensiController::class, 'detail'])->name('absensi.detail');
        Route::get('/admin/asn/{user}', [AbsensiController::class, 'asnDetail'])->name('absensi.asn');

        // Kelola ASN
        Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
        Route::get('/admin/users/create', [UserController::class, 'create'])->name('admin.users.create');
        Route::post('/admin/users', [UserController::class, 'store'])->name('admin.users.store');
        Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
        Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
    });
});
