<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ApplicationController;

// Auth
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // siswa submit pendaftaran (harus login)
    Route::post('/applications', [ApplicationController::class, 'store']);

    // leaderboard
    Route::get('/leaderboard', [ApplicationController::class, 'leaderboard']);

    // siswa cek pengumuman
    Route::get('/my-pengumuman', [ApplicationController::class, 'myPengumuman']);

    // admin-only (atau kasih policy kalau mau lebih rapi)
    Route::get('/applications', [ApplicationController::class, 'index']);
    Route::get('/applications/{application}', [ApplicationController::class, 'show']);

    Route::post('/logout', [AuthController::class, 'logout']);
});
