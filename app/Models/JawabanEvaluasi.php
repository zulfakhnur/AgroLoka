<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JawabanEvaluasi extends Model
{
    protected $fillable = ['percobaan_evaluasi_id', 'pertanyaan_id', 'jawaban', 'ragu', 'benar'];

    protected $casts = ['ragu' => 'boolean', 'benar' => 'boolean'];

    public function pertanyaan()
    {
        return $this->belongsTo(Pertanyaan::class);
    }
}
