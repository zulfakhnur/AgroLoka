<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgresPembelajaran extends Model
{
    protected $table = 'progres_pembelajaran';

    protected $fillable = [
        'user_id',
        'materi_slug',
        'materi_selesai',
        'video_selesai',
        'simulasi_selesai',
        'kuis_selesai',
    ];

    protected $casts = [
        'materi_selesai' => 'datetime',
        'video_selesai' => 'datetime',
        'simulasi_selesai' => 'datetime',
        'kuis_selesai' => 'datetime',
    ];
}