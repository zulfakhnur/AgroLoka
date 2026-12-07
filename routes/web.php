<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\LatihanSoalController;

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

Route::get('/soal-latihan/{nomor}', [LatihanSoalController::class, 'show'])
    ->where('nomor', '0?[1-5]')
    ->name('agroloka.soal');
    
Route::middleware('auth')->group(function () {

    Route::post('/keluar', [AuthController::class, 'keluar'])
        ->name('keluar');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::get('/materi/{slug}', [MateriController::class, 'show'])
        ->name('materi.show');

    Route::get('/simulasi/bedah-tanah', function () {
        return view('simulasi.bedah-tanah');
    })->name('simulasi.bedah-tanah');

    Route::get('/simulasi/bersihkan-lahan', function () {
        return view('simulasi.bersihkan-lahan');
    })->name('simulasi.bersihkan-lahan');

    Route::get('/simulasi/bentuk-lahan', function () {
        return view('simulasi.bentuk-lahan');
    })->name('simulasi.bentuk-lahan');

    Route::get('/simulasi/cek-lahan', function () {
        return view('simulasi.cek-lahan');
    })->name('simulasi.cek-lahan');
});
