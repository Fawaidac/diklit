<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MagangController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\PenelitianController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\RegistrationStatusController;
use App\Models\FormQuestion;
use Illuminate\Support\Facades\Route;

// Public Registration Forms (accessible without login)
Route::get('/pendaftaran-pelatihan', [PublicRegistrationController::class, 'show'])
    ->defaults('module', FormQuestion::MODULE_PELATIHAN)
    ->name('public.pelatihan.form');
Route::post('/pendaftaran-pelatihan', [PublicRegistrationController::class, 'store'])
    ->defaults('module', FormQuestion::MODULE_PELATIHAN)
    ->name('public.pelatihan.store');

Route::get('/pendaftaran-magang', fn () => redirect()->route('public.magang_mandiri.form'))
    ->name('public.magang.form');
Route::post('/pendaftaran-magang', [PublicRegistrationController::class, 'store'])
    ->defaults('module', FormQuestion::MODULE_MAGANG_MANDIRI)
    ->name('public.magang.store');

Route::get('/pendaftaran-magang-mandiri', [PublicRegistrationController::class, 'show'])
    ->defaults('module', FormQuestion::MODULE_MAGANG_MANDIRI)
    ->name('public.magang_mandiri.form');
Route::post('/pendaftaran-magang-mandiri', [PublicRegistrationController::class, 'store'])
    ->defaults('module', FormQuestion::MODULE_MAGANG_MANDIRI)
    ->name('public.magang_mandiri.store');

Route::get('/pendaftaran-magang-mitra', [PublicRegistrationController::class, 'show'])
    ->defaults('module', FormQuestion::MODULE_MAGANG_MITRA)
    ->name('public.magang_mitra.form');
Route::post('/pendaftaran-magang-mitra', [PublicRegistrationController::class, 'store'])
    ->defaults('module', FormQuestion::MODULE_MAGANG_MITRA)
    ->name('public.magang_mitra.store');

Route::get('/pendaftaran-penelitian', [PublicRegistrationController::class, 'show'])
    ->defaults('module', FormQuestion::MODULE_PENELITIAN)
    ->name('public.penelitian.form');
Route::post('/pendaftaran-penelitian', [PublicRegistrationController::class, 'store'])
    ->defaults('module', FormQuestion::MODULE_PENELITIAN)
    ->name('public.penelitian.store');

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware('role:admin')->group(function () {
        Route::post('/form-builder/{module}/questions', [PublicRegistrationController::class, 'syncQuestions'])
            ->name('form-builder.sync');

        Route::patch('/registrations/{module}/{id}/status', [RegistrationStatusController::class, 'update'])
            ->name('registrations.status.update');

        Route::prefix('pelatihan')->name('pelatihan.')->group(function () {
            Route::get('/pendaftaran', [PelatihanController::class, 'pendaftaran'])->name('pendaftaran');
            Route::get('/data', [PelatihanController::class, 'data'])->name('data');
            Route::post('/programs', [PelatihanController::class, 'storeProgram'])->name('programs.store');
            Route::put('/programs/{pelatihan}', [PelatihanController::class, 'updateProgram'])->name('programs.update');
            Route::delete('/programs/{pelatihan}', [PelatihanController::class, 'destroyProgram'])->name('programs.destroy');
        });

        Route::prefix('magang')->name('magang.')->group(function () {
            Route::get('/pendaftaran', [MagangController::class, 'pendaftaran'])->name('pendaftaran');
            Route::get('/data', [MagangController::class, 'data'])->name('data');
        });

        Route::prefix('penelitian')->name('penelitian.')->group(function () {
            Route::get('/pendaftaran', [PenelitianController::class, 'pendaftaran'])->name('pendaftaran');
            Route::get('/data', [PenelitianController::class, 'data'])->name('data');
        });
    });
});
