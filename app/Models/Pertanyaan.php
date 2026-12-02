<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pertanyaan extends Model
{
    protected $fillable = [
        'subbab_id', 'latihan_id', 'evaluasi_id', 'kategori',
        'jenis', 'pertanyaan', 'opsi', 'kunci_jawaban',
        'bobot', 'urutan'
    ];

    protected $casts = ['opsi' => 'array'];

    public function subbab()
    {
        return $this->belongsTo(Subbab::class);
    }

    public function latihan()
    {
        return $this->belongsTo(Latihan::class);
    }

    public function evaluasi()
    {
        return $this->belongsTo(Evaluasi::class);
    }
}
