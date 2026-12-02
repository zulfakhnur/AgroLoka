<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanKuis extends Model
{
    protected $table = 'jawaban_kuis';

    protected $fillable = [
        'percobaan_id', 'pertanyaan_id', 'jawaban',
        'benar', 'nilai_diperoleh'
    ];

    protected $casts = ['benar' => 'boolean'];

    public function percobaan()
    {
        return $this->belongsTo(Percobaan::class);
    }

    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class);
    }
}
