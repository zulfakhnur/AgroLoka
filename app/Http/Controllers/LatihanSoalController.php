<?php

namespace App\Http\Controllers;

class LatihanSoalController extends Controller
{
    /**
     * Tampilkan latihan soal untuk satu sub bab (nomor materi 01 sampai 05).
     * Soal dibaca dari config/agroloka_soal.php.
     */
    public function show(string $nomor)
    {
        $nomor = str_pad($nomor, 2, '0', STR_PAD_LEFT);
        $data = config('agroloka_soal.' . $nomor);

        abort_if(empty($data), 404);

        $payload = [
            'materi'   => $nomor,
            'judul'    => $data['judul'],
            'kategori' => $data['kategori'],
            'sapaan'   => $data['sapaan'],
            'soal'     => $data['soal'],
        ];

        return view('latihan.soal', [
            'judul'   => $data['judul'],
            'payload' => $payload,
        ]);
    }
}