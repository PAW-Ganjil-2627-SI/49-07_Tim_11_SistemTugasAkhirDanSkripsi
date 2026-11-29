<?php

use App\Http\Controllers\Api\BidangMinatController;
use Illuminate\Support\Facades\Route;

// TAHAP 1: API tanpa login (prefix otomatis: /api)
Route::get('/bidang-minat', [BidangMinatController::class, 'index']);           // GET all
Route::get('/bidang-minat/{id}', [BidangMinatController::class, 'show']);       // GET by ID
Route::post('/bidang-minat', [BidangMinatController::class, 'store']);          // POST
Route::put('/bidang-minat/{id}', [BidangMinatController::class, 'update']);     // PUT
Route::delete('/bidang-minat/{id}', [BidangMinatController::class, 'destroy']); // DELETE