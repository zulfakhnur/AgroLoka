<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Latihan extends Model
{
    protected $fillable = [
        'subbab_id', 'judul', 'durasi_menit', 'batas_lulus', 'aktif'
    ];

    protected $casts = ['aktif' => 'boolean'];

    public function subbab()
    {
        return $this->belongsTo(Subbab::class);
    }

    public function pertanyaans()
    {
        return $this->hasMany(Pertanyaan::class)->where('kategori', 'latihan');
    }
}
