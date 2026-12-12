<?php

namespace App\Http\Controllers;

use App\Models\ProgresPembelajaran;
use Illuminate\Http\Request;

class ProgresPembelajaranController extends Controller
{
    private array $materiValid = [
        'pengenalan-pengolahan-tanah',
        'sanitasi-dan-syarat-lahan',
        'sistem-pengolahan-lahan',
        'syarat-dan-alat-pengolahan-mekanis',
        'pola-pengolahan-tanah',
    ];

    public function tandai(Request $request, string $slug, string $tahap)
    {
        abort_unless(in_array($slug, $this->materiValid, true), 404);
        abort_unless(in_array($tahap, ['materi', 'video', 'simulasi', 'kuis'], true), 404);

        $progres = ProgresPembelajaran::firstOrCreate([
            'user_id' => $request->user()->id,
            'materi_slug' => $slug,
        ]);

        if ($tahap === 'materi') {
            $progres->materi_selesai ??= now();
        }

        if ($tahap === 'video') {
            abort_unless($progres->materi_selesai, 403, 'Selesaikan materi terlebih dahulu.');
            $progres->video_selesai ??= now();
        }

        if ($tahap === 'simulasi') {
            abort_unless(
                $progres->materi_selesai && $progres->video_selesai,
                403,
                'Selesaikan materi dan video terlebih dahulu.'
            );

            $progres->simulasi_selesai ??= now();
        }

        if ($tahap === 'kuis') {
            abort_unless(
                $progres->materi_selesai &&
                $progres->video_selesai &&
                $progres->simulasi_selesai,
                403,
                'Selesaikan materi, video, dan simulasi terlebih dahulu.'
            );

            $progres->kuis_selesai ??= now();
        }

        $progres->save();

        return back()->with('success', 'Progres pembelajaran berhasil diperbarui.');
    }
}
