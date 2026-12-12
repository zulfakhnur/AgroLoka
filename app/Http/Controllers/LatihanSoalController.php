<?php

namespace App\Http\Controllers;

use App\Support\SesiLatihan;
use Illuminate\Http\Request;

class LatihanSoalController extends Controller
{
    /**
     * Tombol "Ayo Latihan" di halaman materi mengarah ke sini.
     * Membuat percobaan baru, lalu membuka halaman latihan.
     */
    public function mulai(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);

        $this->buatSesi($request, $nomor, $data)->mulai();

        return redirect()->route('agroloka.soal', $nomor);
    }

    /**
     * Halaman latihan. Tampilannya berubah sesuai tahap:
     * terkunci, sapaan, soal, dijawab, atau hasil.
     */
    public function show(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);
        $sesi = $this->buatSesi($request, $nomor, $data);

        // belum menekan "Ayo Latihan" -> latihan terkunci
        if (! $sesi->ada()) {
            return view('latihan.soal', [
                'tahap' => 'terkunci',
                'nomor' => $nomor,
                'data'  => $data,
            ]);
        }

        return view('latihan.soal', [
            'tahap'        => $sesi->tahap(),
            'nomor'        => $nomor,
            'data'         => $data,
            'jumlah'       => $sesi->jumlahSoal(),
            'nomorSoal'    => $sesi->nomorSoal(),
            'soal'         => $sesi->soalSekarang(),
            'jenis'        => $sesi->jenisSoal(),        // pilihan_ganda atau essay
            'jawabanSiswa' => $sesi->jawabanSiswa(),     // angka (pilihan ganda) atau teks (essay)
            'benar'        => $sesi->jawabanBenar(),
            'terakhir'     => $sesi->adalahSoalTerakhir(),
            'skor'         => $sesi->skor(),
            'persen'       => $sesi->persen(),
            'predikat'     => $sesi->predikat(),
        ]);
    }

    /**
     * Siswa mengirim jawaban.
     * Pilihan ganda: mengklik salah satu pilihan (field "pilihan").
     * Essay: mengetik jawaban singkat (field "jawaban_teks").
     */
    public function jawab(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);
        $sesi = $this->buatSesi($request, $nomor, $data);

        if ($sesi->ada()) {
            if ($sesi->jenisSoal() === 'essay') {
                $request->validate(
                    ['jawaban_teks' => ['required', 'string', 'max:100']],
                    [
                        'jawaban_teks.required' => 'Ketik jawabanmu dulu ya.',
                        'jawaban_teks.max'      => 'Jawaban terlalu panjang (maksimal 100 huruf).',
                    ]
                );

                $sesi->catatJawaban($request->input('jawaban_teks'));

            } else {
                $batas = count($sesi->soalSekarang()['pilihan']) - 1;

                $request->validate([
                    'pilihan' => ['required', 'integer', 'between:0,' . $batas],
                ]);

                $sesi->catatJawaban((int) $request->input('pilihan'));
            }
        }

        return redirect()->route('agroloka.soal', $nomor);
    }

    /** Siswa menekan tombol Lanjut. */
    public function lanjut(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);
        $sesi = $this->buatSesi($request, $nomor, $data);

        if ($sesi->ada()) {
            $sesi->lanjut();
        }

        return redirect()->route('agroloka.soal', $nomor);
    }

    /* ---------- Alat bantu ---------- */

    /** Mengambil data sub bab dari config. Nomor di luar 01-05 menghasilkan 404. */
    private function ambilData(string $nomor): array
    {
        $nomor = str_pad($nomor, 2, '0', STR_PAD_LEFT);
        $data  = config('agroloka_soal.' . $nomor);

        abort_if(empty($data), 404);

        return [$nomor, $data];
    }

    private function buatSesi(Request $request, string $nomor, array $data): SesiLatihan
    {
        return new SesiLatihan($request->session(), $nomor, $data['soal']);
    }
}