<?php

namespace App\Http\Controllers;

use App\Models\Subbab;
use App\Models\Pertanyaan;
use App\Models\Percobaan;
use App\Models\JawabanKuis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class KuisController extends Controller
{
    public function index($subbab)
    {
        $subbab = Subbab::where('aktif', true)
            ->findOrFail($subbab);

        $pertanyaans = Pertanyaan::where('subbab_id', $subbab->id)
            ->where('kategori', 'kuis')
            ->orderBy('urutan')
            ->get();

        if ($pertanyaans->isEmpty()) {
            return redirect()->route('materi.show', $subbab->slug)
                ->with('error', 'Kuis untuk subbab ini belum tersedia.');
        }

        session([
            'kuis_mulai_' . $subbab->id => now()->timestamp
        ]);

        return view('kuis.index', compact(
            'subbab',
            'pertanyaans'
        ));
    }

    public function selesai(Request $request, $subbab)
    {
        $subbab = Subbab::where('aktif', true)
            ->findOrFail($subbab);

        $pertanyaans = Pertanyaan::where('subbab_id', $subbab->id)
            ->where('kategori', 'kuis')
            ->orderBy('urutan')
            ->get();

        if ($pertanyaans->isEmpty()) {
            return redirect()->route('materi.show', $subbab->slug)
                ->with('error', 'Soal kuis belum tersedia.');
        }

        $request->validate([
            'jawaban' => ['required', 'array'],
            'jawaban.*' => ['nullable', 'string', 'max:5000'],
        ], [
            'jawaban.required' => 'Silakan isi jawaban terlebih dahulu.',
        ]);

        $userId = Auth::id();
        $waktuMulai = session(
            'kuis_mulai_' . $subbab->id,
            now()->timestamp
        );

        $durasi = max(0, now()->timestamp - $waktuMulai);

        $jumlahBenar = 0;
        $totalBobot = (float) $pertanyaans->sum('bobot');
        $totalNilai = 0;

        DB::transaction(function () use (
            $request,
            $subbab,
            $pertanyaans,
            $userId,
            $durasi,
            &$jumlahBenar,
            &$totalNilai,
            $totalBobot
        ) {
            $nomorPercobaan = Percobaan::where('user_id', $userId)
                ->where('subbab_id', $subbab->id)
                ->where('kategori', 'kuis')
                ->count() + 1;

            $percobaan = Percobaan::create([
                'user_id' => $userId,
                'subbab_id' => $subbab->id,
                'latihan_id' => null,
                'evaluasi_id' => null,
                'kategori' => 'kuis',
                'nomor_percobaan' => $nomorPercobaan,
                'nilai' => 0,
                'durasi_detik' => $durasi,
                'percobaan_resmi' => $nomorPercobaan === 1,
                'waktu_mulai' => now()->subSeconds($durasi),
                'waktu_selesai' => now(),
            ]);

            foreach ($pertanyaans as $pertanyaan) {
                $jawaban = trim((string) $request->input(
                    'jawaban.' . $pertanyaan->id,
                    ''
                ));

                $kunci = trim((string) $pertanyaan->kunci_jawaban);

                $benar = $jawaban !== ''
                    && mb_strtolower($jawaban) === mb_strtolower($kunci);

                $nilaiDiperoleh = $benar
                    ? (float) $pertanyaan->bobot
                    : 0;

                if ($benar) {
                    $jumlahBenar++;
                }

                $totalNilai += $nilaiDiperoleh;

                JawabanKuis::create([
                    'percobaan_id' => $percobaan->id,
                    'pertanyaan_id' => $pertanyaan->id,
                    'jawaban' => $jawaban,
                    'benar' => $benar,
                    'nilai_diperoleh' => $nilaiDiperoleh,
                ]);
            }

            $nilaiAkhir = $totalBobot > 0
                ? round(($totalNilai / $totalBobot) * 100, 2)
                : 0;

            $percobaan->update([
                'nilai' => $nilaiAkhir,
            ]);
        });

        session()->forget('kuis_mulai_' . $subbab->id);

        $nilaiAkhir = $totalBobot > 0
            ? round(($totalNilai / $totalBobot) * 100, 2)
            : 0;

        return redirect()
            ->route('kuis.index', $subbab->id)
            ->with('hasil_kuis', [
                'nilai' => $nilaiAkhir,
                'jumlah_benar' => $jumlahBenar,
                'jumlah_soal' => $pertanyaans->count(),
                'durasi' => $durasi,
            ]);
    }
}
