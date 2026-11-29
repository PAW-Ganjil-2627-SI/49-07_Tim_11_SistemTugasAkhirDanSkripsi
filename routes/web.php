<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Dosen;
use App\Http\Controllers\Mahasiswa;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('/dashboard'));

// ===== Guest (belum login): hanya login & register =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// ===== Semua halaman modul wajib login (guest dialihkan ke /login) =====
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ----- ADMIN: CRUD Bidang Minat, Kuota & Periode, Monitoring & Moderasi Topik -----
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('bidang-minat', Admin\BidangMinatController::class)->except('show')->parameters(['bidang-minat' => 'bidangMinat']);
        Route::resource('periode', Admin\PeriodeController::class)->except('show');
        Route::patch('periode/{periode}/aktifkan', [Admin\PeriodeController::class, 'aktifkan'])->name('periode.aktifkan');

        Route::get('topik', [Admin\TopikModerasiController::class, 'index'])->name('topik.index');
        Route::get('topik/{topik}', [Admin\TopikModerasiController::class, 'show'])->name('topik.show');
        Route::patch('topik/{topik}/status', [Admin\TopikModerasiController::class, 'updateStatus'])->name('topik.status');
        Route::delete('topik/{topik}', [Admin\TopikModerasiController::class, 'destroy'])->name('topik.destroy');
    });

    // ----- DOSEN: CRUD Topik, Kuota, Review Pengajuan & Topik Mandiri, Profil Bidang Minat -----
    Route::middleware('role:dosen')->prefix('dosen')->name('dosen.')->group(function () {
        Route::resource('topik', Dosen\TopikController::class)->except('show');
        Route::patch('topik/{topik}/kuota', [Dosen\TopikController::class, 'updateKuota'])->name('topik.kuota');

        Route::get('pengajuan', [Dosen\PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::patch('pengajuan/{pengajuan}/approve', [Dosen\PengajuanController::class, 'approve'])->name('pengajuan.approve');
        Route::patch('pengajuan/{pengajuan}/reject', [Dosen\PengajuanController::class, 'reject'])->name('pengajuan.reject');

        Route::get('mandiri', [Dosen\MandiriController::class, 'index'])->name('mandiri.index');
        Route::patch('mandiri/{mandiri}/review', [Dosen\MandiriController::class, 'review'])->name('mandiri.review');

        Route::get('profil', [Dosen\ProfilController::class, 'edit'])->name('profil.edit');
        Route::put('profil', [Dosen\ProfilController::class, 'update'])->name('profil.update');
    });

    // ----- MAHASISWA: Katalog & filter, Apply, Topik Mandiri, Pantau status -----
    Route::middleware('role:mahasiswa')->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('katalog', [Mahasiswa\KatalogController::class, 'index'])->name('katalog.index');
        Route::post('katalog/{topik}/apply', [Mahasiswa\KatalogController::class, 'apply'])->name('katalog.apply');

        Route::get('pengajuan', [Mahasiswa\PengajuanController::class, 'index'])->name('pengajuan.index');
        Route::patch('pengajuan/{pengajuan}/cancel', [Mahasiswa\PengajuanController::class, 'cancel'])->name('pengajuan.cancel');

        Route::resource('mandiri', Mahasiswa\MandiriController::class)->except(['show', 'destroy']);
    });
});
