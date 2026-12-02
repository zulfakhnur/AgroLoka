<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\LatihanController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\PermainanController;
use App\Http\Controllers\GuruController;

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

    Route::get('/kuis/{subbab}', [KuisController::class, 'index'])
        ->name('kuis.index');

    Route::post('/kuis/{subbab}/selesai', [KuisController::class, 'selesai'])
        ->name('kuis.selesai');

    Route::get('/latihan', [LatihanController::class, 'index'])
        ->name('latihan.index');

    Route::get('/latihan/{latihan}', [LatihanController::class, 'mulai'])
        ->name('latihan.mulai');

    Route::post('/latihan/{latihan}/selesai', [LatihanController::class, 'selesai'])
        ->name('latihan.selesai');

    Route::get('/permainan', [PermainanController::class, 'index'])
        ->name('permainan.index');

    Route::post('/permainan/selesai', [PermainanController::class, 'selesai'])
        ->name('permainan.selesai');

    Route::get('/evaluasi', [EvaluasiController::class, 'index'])
        ->name('evaluasi.index');

    Route::get('/evaluasi/{evaluasi}', [EvaluasiController::class, 'mulai'])
        ->name('evaluasi.mulai');

    Route::post('/evaluasi/{evaluasi}/selesai', [EvaluasiController::class, 'selesai'])
        ->name('evaluasi.selesai');

    Route::get('/riwayat', [DashboardController::class, 'riwayat'])
        ->name('riwayat');

    Route::get('/peringkat', [DashboardController::class, 'peringkat'])
        ->name('peringkat');

    Route::prefix('guru')
        ->name('guru.')
        ->middleware('can:akses-guru')
        ->group(function () {

            Route::get('/dashboard', [GuruController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/siswa', [GuruController::class, 'siswa'])
                ->name('siswa');

            Route::get('/materi', [GuruController::class, 'materi'])
                ->name('materi');

            Route::get('/materi/tambah', [GuruController::class, 'tambahMateri'])
                ->name('materi.tambah');

            Route::post('/materi', [GuruController::class, 'simpanMateri'])
                ->name('materi.simpan');

            Route::get('/materi/{materi}/edit', [GuruController::class, 'editMateri'])
                ->name('materi.edit');

            Route::put('/materi/{materi}', [GuruController::class, 'updateMateri'])
                ->name('materi.update');

            Route::delete('/materi/{materi}', [GuruController::class, 'hapusMateri'])
                ->name('materi.hapus');

            Route::get('/pertanyaan', [GuruController::class, 'pertanyaan'])
                ->name('pertanyaan');

            Route::post('/pertanyaan', [GuruController::class, 'simpanPertanyaan'])
                ->name('pertanyaan.simpan');

            Route::get('/hasil', [GuruController::class, 'hasil'])
                ->name('hasil');

            Route::get('/peringkat', [GuruController::class, 'peringkat'])
                ->name('peringkat');
        });
});
