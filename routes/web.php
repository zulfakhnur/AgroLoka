<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\LatihanSoalController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\ProgresPembelajaranController;
use App\Http\Controllers\NilaiExportController;
use App\Http\Controllers\GuruSoalController;
use App\Http\Controllers\GuruSoalEvaluasiController;
use App\Http\Controllers\HasilBelajarController;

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

    // LOGIN GOOGLE
    Route::get('/auth/google', [AuthController::class, 'redirectGoogle'])
        ->name('google.redirect');

    Route::get('/auth/google/callback', [AuthController::class, 'callbackGoogle'])
        ->name('google.callback');

    // LUPA PASSWORD
    Route::get('/lupa-password', [AuthController::class, 'lupaPassword'])
        ->name('password.request');

    Route::post('/lupa-password', [AuthController::class, 'kirimLinkReset'])
        ->name('password.email');

    // RESET PASSWORD
    Route::get('/reset-password/{token}', [AuthController::class, 'formResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {

    Route::post('/keluar', [AuthController::class, 'keluar'])
        ->name('keluar');

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD GURU
    |--------------------------------------------------------------------------
    */

    Route::get('/guru', [GuruController::class, 'index'])
        ->name('guru.dashboard');

    Route::middleware('guru')->prefix('guru/soal')->name('guru.soal.')->group(function () {
        Route::get('/', [GuruSoalController::class, 'index'])->name('index');
        Route::get('/buat', [GuruSoalController::class, 'create'])->name('create');
        Route::post('/', [GuruSoalController::class, 'store'])->name('store');
        Route::get('/{soal}/ubah', [GuruSoalController::class, 'edit'])->whereNumber('soal')->name('edit');
        Route::put('/{soal}', [GuruSoalController::class, 'update'])->whereNumber('soal')->name('update');
        Route::delete('/{soal}', [GuruSoalController::class, 'destroy'])->whereNumber('soal')->name('destroy');
    });

    Route::get('/guru/siswa', function () {
        abort_unless(auth()->user()->role === 'guru', 403);

        return view('dashboard.data-siswa', [
            'guru' => auth()->user(),
        ]);
    })->name('guru.siswa');

    Route::get('/guru/hasil', [HasilBelajarController::class, 'index'])
        ->middleware('guru')
        ->name('guru.hasil');

    Route::middleware('guru')->prefix('guru/soal-evaluasi')->name('guru.soal-evaluasi.')->group(function () {
        Route::get('/', [GuruSoalEvaluasiController::class, 'index'])->name('index');
        Route::get('/{soal}/ubah', [GuruSoalEvaluasiController::class, 'edit'])->whereNumber('soal')->name('edit');
        Route::put('/{soal}', [GuruSoalEvaluasiController::class, 'update'])->whereNumber('soal')->name('update');
    });

    /*
    |--------------------------------------------------------------------------
    | EKSPOR NILAI GURU
    |--------------------------------------------------------------------------
    */

    Route::get('/guru/evaluasi/ekspor', [NilaiExportController::class, 'evaluasi'])
        ->name('guru.evaluasi.ekspor');

    Route::get('/guru/latihan/ekspor', [NilaiExportController::class, 'latihan'])
        ->name('guru.latihan.ekspor');

    Route::get('/guru/nilai/ekspor', [NilaiExportController::class, 'semua'])
        ->name('guru.nilai.ekspor');

    /*
    |--------------------------------------------------------------------------
    | PROGRES PEMBELAJARAN
    |--------------------------------------------------------------------------
    */

    Route::post('/progres/{slug}/{tahap}', [ProgresPembelajaranController::class, 'tandai'])
        ->whereIn('slug', [
            'pengenalan-pengolahan-tanah',
            'sanitasi-dan-syarat-lahan',
            'sistem-pengolahan-lahan',
            'syarat-dan-alat-pengolahan-mekanis',
            'pola-pengolahan-tanah',
        ])
        ->whereIn('tahap', ['materi', 'video', 'simulasi', 'kuis'])
        ->name('progres.tandai');

    /*
    |--------------------------------------------------------------------------
    | MATERI
    |--------------------------------------------------------------------------
    */

    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::get('/materi/{slug}', [MateriController::class, 'show'])
        ->whereIn('slug', [
            'pengenalan-pengolahan-tanah',
            'sanitasi-dan-syarat-lahan',
            'sistem-pengolahan-lahan',
            'syarat-dan-alat-pengolahan-mekanis',
            'pola-pengolahan-tanah',
        ])
        ->middleware('progres:materi')
        ->name('materi.show');

    /*
    |--------------------------------------------------------------------------
    | KUIS LATIHAN
    |--------------------------------------------------------------------------
    */

    Route::get('/soal-latihan/{nomor}/mulai', [LatihanSoalController::class, 'mulai'])
        ->where('nomor', '0?[1-5]')
        ->middleware('progres:kuis')
        ->name('agroloka.soal.mulai');

    Route::get('/soal-latihan/{nomor}', [LatihanSoalController::class, 'show'])
        ->where('nomor', '0?[1-5]')
        ->middleware('progres:kuis')
        ->name('agroloka.soal');

    Route::post('/soal-latihan/{nomor}/jawab', [LatihanSoalController::class, 'jawab'])
        ->where('nomor', '0?[1-5]')
        ->middleware('progres:kuis')
        ->name('agroloka.soal.jawab');

    Route::post('/soal-latihan/{nomor}/lanjut', [LatihanSoalController::class, 'lanjut'])
        ->where('nomor', '0?[1-5]')
        ->middleware('progres:kuis')
        ->name('agroloka.soal.lanjut');

    /*
    |--------------------------------------------------------------------------
    | SIMULASI INTERAKTIF
    |--------------------------------------------------------------------------
    */

    Route::get('/simulasi/bedah-tanah', function () {
        return view('simulasi.bedah-tanah');
    })->middleware('progres:pengenalan-pengolahan-tanah,simulasi')
        ->name('simulasi.bedah-tanah');

    Route::get('/simulasi/bersihkan-lahan', function () {
        return view('simulasi.bersihkan-lahan');
    })->middleware('progres:sanitasi-dan-syarat-lahan,simulasi')
        ->name('simulasi.bersihkan-lahan');

    Route::get('/simulasi/bentuk-lahan', function () {
        return view('simulasi.bentuk-lahan');
    })->middleware('progres:sistem-pengolahan-lahan,simulasi')
        ->name('simulasi.bentuk-lahan');

    Route::get('/simulasi/cek-lahan', function () {
        return view('simulasi.cek-lahan');
    })->middleware('progres:syarat-dan-alat-pengolahan-mekanis,simulasi')
        ->name('simulasi.cek-lahan');

    Route::get('/simulasi/pola-pengolahan', function () {
        return view('simulasi.pola-pengolahan');
    })->name('simulasi.pola-pengolahan');

    /*
    |--------------------------------------------------------------------------
    | EVALUASI
    |--------------------------------------------------------------------------
    */

    Route::get('/evaluasi', [EvaluasiController::class, 'index'])
        ->name('evaluasi.index');

    Route::post('/evaluasi/mulai', [EvaluasiController::class, 'mulai'])
        ->name('evaluasi.mulai');

    Route::get('/evaluasi/{percobaan}', [EvaluasiController::class, 'kerjakan'])
        ->name('evaluasi.kerjakan');

    Route::post('/evaluasi/{percobaan}/jawab', [EvaluasiController::class, 'simpanJawaban'])
        ->name('evaluasi.jawab');

    Route::post('/evaluasi/{percobaan}/kirim', [EvaluasiController::class, 'kirim'])
        ->name('evaluasi.kirim');

    Route::get('/evaluasi/{percobaan}/selesai', [EvaluasiController::class, 'selesai'])
        ->name('evaluasi.selesai');
});
