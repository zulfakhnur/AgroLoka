<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Percobaan extends Model
{
    protected $fillable = [
        'user_id', 'subbab_id', 'latihan_id', 'evaluasi_id',
        'kategori', 'nomor_percobaan', 'nilai', 'durasi_detik',
        'percobaan_resmi', 'waktu_mulai', 'waktu_selesai'
    ];

    protected $casts = [
        'percobaan_resmi' => 'boolean',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jawaban()
    {
        return $this->hasMany(JawabanKuis::class);
    }
}
