<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Evaluasi extends Model
{
    protected $fillable = [
        'judul', 'petunjuk', 'durasi_menit', 'batas_lulus', 'aktif'
    ];

    protected $casts = ['aktif' => 'boolean'];

    public function pertanyaans()
    {
        return $this->hasMany(Pertanyaan::class)->where('kategori', 'evaluasi');
    }
}
