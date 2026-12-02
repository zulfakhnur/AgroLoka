<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subbab extends Model
{
    protected $fillable = [
        'judul', 'slug', 'urutan', 'tujuan', 'ringkasan', 'aktif'
    ];

    protected $casts = ['aktif' => 'boolean'];

    public function materis()
    {
        return $this->hasMany(Materi::class)->orderBy('urutan');
    }

    public function pertanyaans()
    {
        return $this->hasMany(Pertanyaan::class)->where('kategori', 'kuis');
    }

    public function latihans()
    {
        return $this->hasMany(Latihan::class);
    }
}
