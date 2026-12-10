<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailJawabanKuis extends Model
{
    protected $table = 'detail_jawaban_kuis';

    protected $fillable = [
        'hasil_kuis_id',
        'nomor_soal',
        'pertanyaan',
        'pilihan',
        'jawaban_siswa',
        'jawaban_benar',
        'benar',
    ];

    protected $casts = [
        'pilihan' => 'array',
        'jawaban_siswa' => 'integer',
        'jawaban_benar' => 'integer',
        'benar' => 'boolean',
    ];

    public function hasilKuis()
    {
        return $this->belongsTo(HasilKuis::class);
    }
}
