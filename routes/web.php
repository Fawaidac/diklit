<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PenelitianController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::prefix('pelatihan')->name('pelatihan.')->group(function () {
    Route::get('/pendaftaran', [PelatihanController::class, 'pendaftaran'])->name('pendaftaran');
    Route::get('/data', [PelatihanController::class, 'data'])->name('data');
});

Route::prefix('magang')->name('magang.')->group(function () {
    Route::get('/pendaftaran', [MagangController::class, 'pendaftaran'])->name('pendaftaran');
    Route::get('/data', [MagangController::class, 'data'])->name('data');
});

Route::prefix('penelitian')->name('penelitian.')->group(function () {
    Route::get('/pendaftaran', [PenelitianController::class, 'pendaftaran'])->name('pendaftaran');
    Route::get('/data', [PenelitianController::class, 'data'])->name('data');
});
