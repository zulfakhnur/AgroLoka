<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PercobaanEvaluasi extends Model
{
    // Toleransi keterlambatan kirim (detik), untuk jaringan yang lambat
    public const TOLERANSI_DETIK = 30;

    protected $fillable = [
        'user_id', 'evaluasi_id', 'nomor_percobaan', 'nilai', 'durasi_detik',
        'percobaan_resmi', 'waktu_mulai', 'waktu_selesai', 'batas_waktu',
        'urutan_soal', 'jumlah_benar', 'jumlah_soal',
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
        'batas_waktu' => 'datetime',
        'urutan_soal' => 'array',
        'percobaan_resmi' => 'boolean',
        'nilai' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function evaluasi()
    {
        return $this->belongsTo(Evaluasi::class);
    }

    public function jawabans()
    {
        return $this->hasMany(JawabanEvaluasi::class);
    }

    public function sudahSelesai(): bool
    {
        return $this->waktu_selesai !== null;
    }

    /**
     * Percobaan yang belum dikirim dan waktunya sudah lewat (termasuk toleransi).
     * Inilah yang harus dinilai otomatis, misalnya karena siswa menutup browser.
     */
    public function scopeKedaluwarsa($query)
    {
        return $query->whereNull('waktu_selesai')
            ->whereNotNull('batas_waktu')
            ->where('batas_waktu', '<', now()->subSeconds(self::TOLERANSI_DETIK));
    }

    /**
     * Menilai dari jawaban yang tersimpan di database (bukan dari browser) lalu menutup percobaan.
     * Aman dipanggil berulang atau bersamaan: percobaan yang sudah selesai tidak dinilai lagi.
     */
    public function selesaikan(): void
    {
        DB::transaction(function () {
            $p = static::whereKey($this->getKey())->lockForUpdate()->first();

            if (!$p || $p->waktu_selesai !== null) {
                return;
            }

            $kunci = $p->evaluasi->pertanyaans()->pluck('kunci_jawaban', 'id');
            $benar = 0;

            foreach ($p->jawabans as $j) {
                $kunciSoal = strtoupper(trim((string) ($kunci[$j->pertanyaan_id] ?? '')));
                $tepat = $j->jawaban !== null && strtoupper(trim($j->jawaban)) === $kunciSoal;
                $j->update(['benar' => $tepat]);
                $benar += $tepat ? 1 : 0;
            }

            $jumlah = max(1, $p->jumlah_soal);
            $selesai = now()->greaterThan($p->batas_waktu) ? $p->batas_waktu->copy() : now();

            $p->update([
                'jumlah_benar' => $benar,
                'nilai' => round($benar / $jumlah * 100, 2),
                'waktu_selesai' => $selesai,
                'durasi_detik' => (int) abs($p->waktu_mulai->diffInSeconds($selesai)),
            ]);
        });

        $this->refresh();
    }
}
