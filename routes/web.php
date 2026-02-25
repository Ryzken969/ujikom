<?php

use Illuminate\Support\Facades\Route;

// Redirect ke login siswa
Route::get('/', fn() => redirect()->route('siswa.login'));

// ===== ADMIN AUTH =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Auth\AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\AdminAuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [\App\Http\Controllers\Auth\AdminAuthController::class, 'logout'])->name('logout');

    // Protected admin routes
    Route::middleware('auth.admin')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');

        // Kelola Siswa
        Route::resource('siswa', \App\Http\Controllers\Admin\SiswaController::class)->except(['show']);

        // Pengaduan
        Route::get('/pengaduan', [\App\Http\Controllers\Admin\PengaduanController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{id}', [\App\Http\Controllers\Admin\PengaduanController::class, 'show'])->name('pengaduan.show');
        Route::post('/pengaduan/{id}/status', [\App\Http\Controllers\Admin\PengaduanController::class, 'updateStatus'])->name('pengaduan.status');
        Route::post('/pengaduan/{id}/tanggapan', [\App\Http\Controllers\Admin\PengaduanController::class, 'berikanTanggapan'])->name('pengaduan.tanggapan');
        Route::delete('/pengaduan/{id}', [\App\Http\Controllers\Admin\PengaduanController::class, 'destroy'])->name('pengaduan.destroy');

        // Kategori
        Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class)->except(['show', 'create', 'edit']);

        // Laporan
        Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [\App\Http\Controllers\Admin\LaporanController::class, 'cetak'])->name('laporan.cetak');
    });
});

// ===== SISWA AUTH =====
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/login', [\App\Http\Controllers\Auth\SiswaAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Auth\SiswaAuthController::class, 'login'])->name('login.post');
    Route::get('/register', [\App\Http\Controllers\Auth\SiswaAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Auth\SiswaAuthController::class, 'register'])->name('register.post');
    Route::post('/logout', [\App\Http\Controllers\Auth\SiswaAuthController::class, 'logout'])->name('logout');

    // Protected siswa routes
    Route::middleware('auth.siswa')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Siswa\DashboardController::class, 'index'])->name('dashboard');

        // Pengaduan
        Route::resource('pengaduan', \App\Http\Controllers\Siswa\PengaduanController::class)->except(['destroy']);

        // Notifikasi
        Route::get('/notifikasi', [\App\Http\Controllers\Siswa\NotifikasiController::class, 'index'])->name('notifikasi.index');
    });
});