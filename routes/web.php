<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siswa\AuthController as SiswaAuth;
use App\Http\Controllers\Siswa\DashboardController;
use App\Models\StudentApplication;
use Illuminate\Support\Facades\Auth;

Route::middleware(['auth', 'role:siswa'])->get('/pengumuman', function () {
    $user = Auth ::user();
    $app = StudentApplication::where('email', $user->email)->first();
    return view('pengumuman', compact('app'));
});

Route::redirect('/', '/admin'); 

// Auth siswa
Route::get('/siswa/login', [SiswaAuth::class, 'showLogin'])->name('siswa.login');
Route::post('/siswa/login', [SiswaAuth::class, 'login']);
Route::post('/siswa/logout', [SiswaAuth::class, 'logout'])->name('siswa.logout');

// Dashboard siswa
Route::middleware('auth:siswa')->group(function () {
    Route::get('/siswa/dashboard', [DashboardController::class, 'index'])->name('siswa.dashboard');
});


