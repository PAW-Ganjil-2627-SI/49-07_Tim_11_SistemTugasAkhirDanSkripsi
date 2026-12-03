<?php

use App\Http\Controllers\Api\BidangMinatController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\PengajuanPembimbingApiController;
use Illuminate\Support\Facades\Route;

// Semua API tanpa login, sesuai modul aslinya (prefix otomatis: /api)

// ----- Modul Topik & Bidang Minat (Rasya) -----
Route::get('/bidang-minat', [BidangMinatController::class, 'index']);           // GET all
Route::get('/bidang-minat/{id}', [BidangMinatController::class, 'show']);       // GET by ID
Route::post('/bidang-minat', [BidangMinatController::class, 'store']);          // POST
Route::put('/bidang-minat/{id}', [BidangMinatController::class, 'update']);     // PUT
Route::delete('/bidang-minat/{id}', [BidangMinatController::class, 'destroy']); // DELETE

// ----- Modul Pengajuan Dosen Pembimbing (Aksa) – asli: /api/pengajuan -----
Route::apiResource('pengajuan-pembimbing', PengajuanPembimbingApiController::class)
    ->parameters(['pengajuan-pembimbing' => 'id'])
    ->names('api.pengajuan-pembimbing');

// ----- Modul Data Mahasiswa (Fatih) -----
Route::apiResource('mahasiswa', MahasiswaController::class)->names('api.mahasiswa');
