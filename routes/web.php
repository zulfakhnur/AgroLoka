<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;

Route::get('/', function () {
    return view('welcome');
})->name('beranda');

Route::middleware('guest')->group(function () {

    Route::get('/daftar', [AuthController::class, 'daftar'])
        ->name('daftar');

    Route::post('/daftar', [AuthController::class, 'prosesDaftar'])
        ->name('daftar.proses');

    Route::get('/masuk', [AuthController::class, 'masuk'])
        ->name('masuk');

    Route::post('/masuk', [AuthController::class, 'prosesMasuk'])
        ->name('masuk.proses');

});

Route::middleware('auth')->group(function () {

    Route::post('/keluar', [AuthController::class, 'keluar'])
        ->name('keluar');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::get('/materi/{slug}', [MateriController::class, 'show'])
        ->name('materi.show');

});
