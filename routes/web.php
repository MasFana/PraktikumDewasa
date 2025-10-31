<?php

use App\Http\Controllers\DewasaController;
use App\Http\Middleware\AgeMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('set.age');
});

// Halaman untuk set cookie usia
Route::get('/setusia', [DewasaController::class, 'setAge'])->name('set.age');

// Proses set cookie usia
Route::post('/setusia', [DewasaController::class, 'processAge'])->name('process.age');

// Halaman normal (bisa diakses semua usia)
Route::get('/normal', [DewasaController::class, 'normalPage'])->name('normal.page');

// Halaman dewasa (hanya usia 18+ dengan middleware)
Route::get('/dewasa', [DewasaController::class, 'adultPage'])
    ->middleware(AgeMiddleware::class)
    ->name('adult.page');

// Reset cookie
Route::get('/resetusia', [DewasaController::class, 'resetAge'])->name('reset.age');