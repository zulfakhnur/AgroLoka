<?php

namespace App\Console\Commands;

use App\Models\PercobaanEvaluasi;
use Illuminate\Console\Command;

class SelesaikanEvaluasiKedaluwarsa extends Command
{
    protected $signature = 'evaluasi:selesaikan-kedaluwarsa';

    protected $description = 'Menilai otomatis percobaan evaluasi yang waktunya habis tetapi belum dikirim siswa';

    public function handle(): int
    {
        $jumlah = 0;

        PercobaanEvaluasi::kedaluwarsa()->each(function (PercobaanEvaluasi $percobaan) use (&$jumlah) {
            $percobaan->selesaikan();
            $jumlah++;
        });

        $this->info("{$jumlah} percobaan evaluasi dinilai otomatis.");

        return self::SUCCESS;
    }
}
