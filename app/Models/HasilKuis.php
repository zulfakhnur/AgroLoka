<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HasilKuis extends Model
{
    protected $table = 'hasil_kuis';

    protected $fillable = [
        'user_id',
        'bab',
        'kode_percobaan',
        'jumlah_benar',
        'jumlah_soal',
        'nilai',
        'waktu_mulai',
        'waktu_selesai',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function detailJawaban()
    {
        return $this->hasMany(DetailJawabanKuis::class);
    }
}
