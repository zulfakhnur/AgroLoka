<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BankSoalKuis extends Model
{
    protected $table = 'bank_soal_kuis';

    protected $fillable = [
        'bab',
        'nomor_soal',
        'pertanyaan',
        'pilihan',
        'jawaban_benar',
        'pembahasan',
    ];

    protected $casts = [
        'pilihan' => 'array',
        'jawaban_benar' => 'integer',
    ];
}
