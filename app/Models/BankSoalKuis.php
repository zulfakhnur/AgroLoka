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
        'jawaban_essay',
        'kata_kunci',
        'pembahasan',
    ];

    protected $casts = [
        'pilihan'       => 'array',
        'kata_kunci'    => 'array',
        'jawaban_benar' => 'integer',
    ];

    /** Jenis soal ditentukan dari ada/tidaknya pilihan: pilihan_ganda atau essay. */
    public function getJenisAttribute(): string
    {
        return empty($this->pilihan) ? 'essay' : 'pilihan_ganda';
    }

    /**
     * Mengubah satu baris database menjadi array dengan format yang sama persis
     * dengan config/agroloka_soal.php, supaya SesiLatihan tidak perlu diubah.
     */
    public function keFormatLatihan(): array
    {
        if ($this->jenis === 'essay') {
            return [
                'jenis'      => 'essay',
                'tanya'      => $this->pertanyaan,
                'kunci'      => $this->jawaban_essay,
                'kata_kunci' => $this->kata_kunci ?? [],
                'pembahasan' => $this->pembahasan,
            ];
        }

        return [
            'jenis'      => 'pilihan_ganda',
            'tanya'      => $this->pertanyaan,
            'pilihan'    => $this->pilihan,
            'jawaban'    => $this->jawaban_benar,
            'pembahasan' => $this->pembahasan,
        ];
    }
}