<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataMahasiswa\MahasiswaController as DataMahasiswaController;
use App\Http\Controllers\Dosen;
use App\Http\Controllers\Mahasiswa;
use App\Http\Controllers\Pembimbing;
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

    // =====================================================================
    // MODUL TOPIK & BIDANG MINAT – Mohamad Rasya Dharmawan (Individu A)
    // =====================================================================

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

    // =====================================================================
    // MODUL PENGAJUAN DOSEN PEMBIMBING – Muhammad Laksmana Kartanegara (Individu B)
    // Admin & staff: lihat, tambah, ubah. Hapus: admin saja.
    // (URL asli /pengajuan/... dipindah ke /pembimbing/... agar tidak bentrok dengan modul Topik)
    // =====================================================================
    Route::prefix('pembimbing')->name('pembimbing.')->group(function () {
        Route::middleware('role:admin,staff')->group(function () {
            Route::get('pengajuan', [Pembimbing\PengajuanController::class, 'index'])->name('pengajuan.index');
            Route::get('pengajuan/create', [Pembimbing\PengajuanController::class, 'create'])->name('pengajuan.create');
            Route::post('pengajuan', [Pembimbing\PengajuanController::class, 'store'])->name('pengajuan.store');
            Route::get('pengajuan/{id}/edit', [Pembimbing\PengajuanController::class, 'edit'])->name('pengajuan.edit');
            Route::put('pengajuan/{id}', [Pembimbing\PengajuanController::class, 'update'])->name('pengajuan.update');

            Route::get('dosen', [Pembimbing\DosenController::class, 'index'])->name('dosen.index');
            Route::get('dosen/create', [Pembimbing\DosenController::class, 'create'])->name('dosen.create');
            Route::post('dosen', [Pembimbing\DosenController::class, 'store'])->name('dosen.store');
            Route::get('dosen/{id}/edit', [Pembimbing\DosenController::class, 'edit'])->name('dosen.edit');
            Route::put('dosen/{id}', [Pembimbing\DosenController::class, 'update'])->name('dosen.update');
        });

        Route::middleware('role:admin')->group(function () {
            Route::delete('pengajuan/{id}', [Pembimbing\PengajuanController::class, 'destroy'])->name('pengajuan.destroy');
            Route::delete('dosen/{id}', [Pembimbing\DosenController::class, 'destroy'])->name('dosen.destroy');
        });
    });

    // =====================================================================
    // MODUL DATA MAHASISWA – Muhammad Fatih Wicaksono (Individu C)
    // Admin & staff: lihat, tambah, ubah, detail. Hapus: admin saja.
    // (URL asli /mahasiswa/... dipindah ke /data-mahasiswa/... karena /mahasiswa/... dipakai modul Topik)
    // =====================================================================
    Route::prefix('data-mahasiswa')->name('data-mahasiswa.')->group(function () {
        Route::middleware('role:admin,staff')->group(function () {
            Route::get('/', [DataMahasiswaController::class, 'index'])->name('index');
            Route::get('create', [DataMahasiswaController::class, 'create'])->name('create');
            Route::post('/', [DataMahasiswaController::class, 'store'])->name('store');
            Route::get('{nim}/edit', [DataMahasiswaController::class, 'edit'])->name('edit');
            Route::put('{nim}', [DataMahasiswaController::class, 'update'])->name('update');
            Route::get('{nim}', [DataMahasiswaController::class, 'show'])->name('show');
        });

        Route::delete('{nim}', [DataMahasiswaController::class, 'destroy'])
            ->middleware('role:admin')->name('destroy');
    });
});
