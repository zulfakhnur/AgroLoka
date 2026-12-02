<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesiPermainan extends Model
{
    protected $fillable = [
        'user_id', 'misi_1', 'misi_2', 'misi_3',
        'total_poin', 'durasi_detik'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
