<?php

namespace App\Http\Controllers;

use App\Models\ProgresPembelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProgresPembelajaranController extends Controller
{
    private array $daftarMateri = [
        'pengenalan-pengolahan-tanah',
        'sanitasi-dan-syarat-lahan',
        'sistem-pengolahan-lahan',
        'syarat-dan-alat-pengolahan-mekanis',
        'pola-pengolahan-tanah',
    ];

    private array $tahapan = [
        'materi' => 'materi_selesai',
        'video' => 'video_selesai',
        'simulasi' => 'simulasi_selesai',
        'kuis' => 'kuis_selesai',
    ];

    public function tandai(Request $request, string $slug, string $tahap)
    {
        abort_unless(in_array($slug, $this->daftarMateri, true), 404);
        abort_unless(isset($this->tahapan[$tahap]), 404);

        $progres = ProgresPembelajaran::firstOrCreate(
            [
                'user_id' => Auth::id(),
                'materi_slug' => $slug,
            ]
        );

        $urutanTahap = [
            'materi' => null,
            'video' => 'materi_selesai',
            'simulasi' => 'video_selesai',
            'kuis' => 'simulasi_selesai',
        ];

        $syarat = $urutanTahap[$tahap];

        if ($syarat && !$progres->{$syarat}) {
            return back()->with(
                'error',
                'Selesaikan tahapan sebelumnya terlebih dahulu.'
            );
        }

        $kolom = $this->tahapan[$tahap];

        if (!$progres->{$kolom}) {
            $progres->{$kolom} = now();
            $progres->save();
        }

        return back()->with(
            'success',
            'Progres pembelajaran berhasil disimpan.'
        );
    }

    public function status(string $slug): array
    {
        $progres = ProgresPembelajaran::where('user_id', Auth::id())
            ->where('materi_slug', $slug)
            ->first();

        return [
            'materi' => (bool) ($progres?->materi_selesai),
            'video' => (bool) ($progres?->video_selesai),
            'simulasi' => (bool) ($progres?->simulasi_selesai),
            'kuis' => (bool) ($progres?->kuis_selesai),
        ];
    }

    public function semuaStatus(): array
    {
        $data = ProgresPembelajaran::where('user_id', Auth::id())
            ->get()
            ->keyBy('materi_slug');

        $hasil = [];

        foreach ($this->daftarMateri as $slug) {
            $progres = $data->get($slug);

            $hasil[$slug] = [
                'materi' => (bool) ($progres?->materi_selesai),
                'video' => (bool) ($progres?->video_selesai),
                'simulasi' => (bool) ($progres?->simulasi_selesai),
                'kuis' => (bool) ($progres?->kuis_selesai),
            ];
        }

        return $hasil;
    }
}