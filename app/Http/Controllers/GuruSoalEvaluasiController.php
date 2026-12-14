<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\PercobaanEvaluasi;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** * Halaman guru untuk MENGUBAH isi soal evaluasi (tabel pertanyaans, kategori "evaluasi"). */
class GuruSoalEvaluasiController extends Controller
{
    private const SOAL_PER_BAB = 7;   // 35 soal = 5 bab x 7 soal

    /** Daftar soal satu bab (tab bab di atas). */
    public function index(Request $request)
    {
        $evaluasi = $this->evaluasi();

        $bab = min(5, max(1, (int) $request->query('bab', 1)));
        $awal = ($bab - 1) * self::SOAL_PER_BAB + 1;
        $akhir = $bab * self::SOAL_PER_BAB;

        return view('guru.soal-evaluasi.index', [
            'bab'    => $bab,
            'babAll' => config('agroloka_soal'),
            'jumlah' => $evaluasi->pertanyaans()->count(),
            'info'   => $this->infoPengerjaan($evaluasi),
            'daftar' => $evaluasi->pertanyaans()
                ->whereBetween('urutan', [$awal, $akhir])
                ->orderBy('urutan')
                ->get(),
        ]);
    }

    public function edit(Pertanyaan $soal)
    {
        $this->pastikanSoalEvaluasi($soal);

        return view('guru.soal-evaluasi.form', [
            'soal' => $soal,
            'bab'  => $this->babDari($soal),
            'info' => $this->infoPengerjaan($soal->evaluasi),
        ]);
    }

    public function update(Request $request, Pertanyaan $soal)
    {
        $this->pastikanSoalEvaluasi($soal);

        // Huruf pilihan yang sudah ada (misalnya A sampai E). Jumlah pilihan tidak boleh berubah.
        $huruf = array_keys($soal->opsi ?? []);

        $data = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:2000'],
            'opsi'       => ['required', 'array'],
            'opsi.*'     => ['required', 'string', 'max:300'],
            'kunci'      => ['required', Rule::in($huruf)],
        ], [
            'pertanyaan.required' => 'Pertanyaan wajib diisi.',
            'opsi.required'       => 'Pilihan jawaban wajib diisi.',
            'opsi.*.required'     => 'Semua pilihan jawaban wajib diisi.',
            'kunci.required'      => 'Pilih satu kunci jawaban yang benar.',
            'kunci.in'            => 'Kunci jawaban tidak valid.',
        ]);

        // Susun ulang pilihan persis sesuai huruf yang ada (urutan dan jumlah tetap)
        $opsiBaru = [];
        foreach ($huruf as $h) {
            abort_unless(isset($data['opsi'][$h]), 422);
            $opsiBaru[$h] = $data['opsi'][$h];
        }

        $kunciBerubah = $soal->kunci_jawaban !== $data['kunci'];

        $soal->update([
            'pertanyaan'    => $data['pertanyaan'],
            'opsi'          => $opsiBaru,
            'kunci_jawaban' => $data['kunci'],
        ]);

        $kembali = redirect()
            ->route('guru.soal-evaluasi.index', ['bab' => $this->babDari($soal)])
            ->with('sukses', "Soal nomor {$soal->urutan} berhasil diperbarui.");

        if ($kunciBerubah && $this->infoPengerjaan($soal->evaluasi)['selesai'] > 0) {
            $kembali->with('catatan', 'Kunci jawaban diubah. Nilai siswa yang sudah tersimpan tidak dihitung ulang.');
        }

        return $kembali;
    }

    /* ---------- Alat bantu ---------- */

    /** Evaluasi yang dipakai (saat ini satu evaluasi akhir). */
    private function evaluasi(): Evaluasi
    {
        return Evaluasi::orderBy('id')->firstOrFail();
    }

    /** Hanya soal evaluasi yang boleh diubah lewat halaman ini, soal latihan tidak. */
    private function pastikanSoalEvaluasi(Pertanyaan $soal): void
    {
        abort_unless($soal->kategori === 'evaluasi' && $soal->evaluasi_id !== null, 404);
    }

    private function babDari(Pertanyaan $soal): int
    {
        return (int) ceil($soal->urutan / self::SOAL_PER_BAB);
    }

    /** Berapa siswa yang sudah selesai dan yang masih mengerjakan. */
    private function infoPengerjaan(Evaluasi $evaluasi): array
    {
        $dasar = PercobaanEvaluasi::where('evaluasi_id', $evaluasi->id);

        return [
            'selesai' => (clone $dasar)->whereNotNull('waktu_selesai')->count(),
            'berjalan' => (clone $dasar)->whereNull('waktu_selesai')->count(),
        ];
    }
}