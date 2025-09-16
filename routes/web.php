<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;



Route::get('/', [LoginController::class, 'index'])->name('login');
Route::post('/login-post', [LoginController::class, 'login'])->name('login.post');

Route::middleware('auth')->group(function () {
    Route::resource('/user', UserController::class);
    Route::get('/mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
    Route::get('/mahasiswa/nama', [MahasiswaController::class, 'searchByNama']);
    Route::get('/mahasiswa/nim', [MahasiswaController::class, 'searchByNim']);
    Route::get('/mahasiswa/ymd', [MahasiswaController::class, 'searchByYmd']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
