<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $fillable = [
        'subbab_id', 'judul', 'konten', 'gambar',
        'gif', 'youtube_url', 'urutan'
    ];

    public function subbab()
    {
        return $this->belongsTo(Subbab::class);
    }
}
