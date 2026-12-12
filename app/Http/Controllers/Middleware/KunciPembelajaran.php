<?php

namespace App\Http\Middleware;

use App\Models\ProgresPembelajaran;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class KunciPembelajaran
{
    private array $daftarMateri = [
        'pengenalan-pengolahan-tanah',
        'sanitasi-dan-syarat-lahan',
        'sistem-pengolahan-lahan',
        'syarat-dan-alat-pengolahan-mekanis',
        'pola-pengolahan-tanah',
    ];

    public function handle(
        Request $request,
        Closure $next,
        string $slug,
        string $tahap
    ): Response {
        if (Auth::user()?->role === 'guru') {
            return $next($request);
        }

        $posisi = array_search($slug, $this->daftarMateri, true);

        abort_if($posisi === false, 404);

        $progres = ProgresPembelajaran::where('user_id', Auth::id())
            ->where('materi_slug', $slug)
            ->first();

        if ($posisi > 0) {
            $slugSebelumnya = $this->daftarMateri[$posisi - 1];

            $progresSebelumnya = ProgresPembelajaran::where('user_id', Auth::id())
                ->where('materi_slug', $slugSebelumnya)
                ->first();

            if (!$progresSebelumnya?->kuis_selesai) {
                return redirect()
                    ->route('materi.show', $this->daftarMateri[$posisi - 1])
                    ->with('error', 'Selesaikan seluruh tahapan materi sebelumnya terlebih dahulu.');
            }
        }

        $syarat = [
            'materi' => null,
            'video' => 'materi_selesai',
            'simulasi' => 'video_selesai',
            'kuis' => 'simulasi_selesai',
        ];

        abort_unless(array_key_exists($tahap, $syarat), 404);

        $kolomSyarat = $syarat[$tahap];

        if ($kolomSyarat && !$progres?->{$kolomSyarat}) {
            return redirect()
                ->route('materi.show', $slug)
                ->with('error', 'Tahapan ini masih terkunci. Selesaikan tahapan sebelumnya terlebih dahulu.');
        }

        return $next($request);
    }
}