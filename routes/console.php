<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Nilai otomatis evaluasi yang waktunya habis tetapi belum dikirim siswa
Schedule::command('evaluasi:selesaikan-kedaluwarsa')->everyMinute();
