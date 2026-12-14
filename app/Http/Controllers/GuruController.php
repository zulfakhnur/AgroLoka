<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\GuruSoalController;

class GuruController extends Controller
{
    private function pastikanGuru(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'guru') {
            throw new HttpException(403, 'Anda tidak memiliki akses sebagai guru.');
        }
    }

    public function index()
    {
        $this->pastikanGuru();

        $guru = Auth::user();

        $jumlahSiswa = User::where('role', 'siswa')->count();

        $jumlahSoal = Schema::hasTable('bank_soal_kuis')
            ? DB::table('bank_soal_kuis')->count()
            : 0;

        $jumlahHasilKuis = 0;
        $rataRataNilai = 0;
        $hasilTerbaru = collect();

        if (Schema::hasTable('hasil_kuis')) {
            $jumlahHasilKuis = DB::table('hasil_kuis')->count();

            if (Schema::hasColumn('hasil_kuis', 'nilai')) {
                $rataRataNilai = DB::table('hasil_kuis')->avg('nilai') ?? 0;
            }

            if (
                Schema::hasColumn('hasil_kuis', 'user_id') &&
                Schema::hasColumn('hasil_kuis', 'bab') &&
                Schema::hasColumn('hasil_kuis', 'nilai') &&
                Schema::hasTable('users')
            ) {
                $hasilTerbaru = DB::table('hasil_kuis')
                    ->join('users', 'hasil_kuis.user_id', '=', 'users.id')
                    ->select(
                        'hasil_kuis.bab',
                        'hasil_kuis.nilai',
                        'hasil_kuis.created_at',
                        'users.name'
                    )
                    ->latest('hasil_kuis.created_at')
                    ->take(5)
                    ->get();
            }
        }

        $siswaTerbaru = User::where('role', 'siswa')
            ->latest()
            ->take(5)
            ->get();
        
        // ===== Data grafik: rata-rata nilai latihan per bab =====
        $rataPerBab = collect();

        if (Schema::hasTable('hasil_kuis')) {
            $rataPerBab = DB::table('hasil_kuis')
                ->select('bab', DB::raw('AVG(nilai) as rata'))
                ->groupBy('bab')
                ->pluck('rata', 'bab');
        }

        $grafikLatihan = ['label' => [], 'nilai' => []];

        foreach (['01', '02', '03', '04', '05'] as $bab) {
            $grafikLatihan['label'][] = 'Bab ' . (int) $bab;
            $grafikLatihan['nilai'][] = round((float) ($rataPerBab[$bab] ?? 0), 1);
        }
         // ===== Grafik 2: kelulusan evaluasi =====
        $grafikEvaluasi = ['label' => ['Lulus', 'Belum lulus'], 'nilai' => [0, 0]];

        if (Schema::hasTable('percobaan_evaluasis') && Schema::hasTable('evaluasis')) {
            // Percobaan yang waktunya habis dinilai dulu, sama seperti di halaman Hasil Belajar
            \App\Models\PercobaanEvaluasi::kedaluwarsa()->get()->each->selesaikan();

            $eval = DB::table('percobaan_evaluasis')
                ->leftJoin('evaluasis', 'evaluasis.id', '=', 'percobaan_evaluasis.evaluasi_id')
                ->whereNotNull('percobaan_evaluasis.waktu_selesai')
                ->selectRaw('COUNT(*) as total, SUM(CASE WHEN percobaan_evaluasis.nilai >= COALESCE(evaluasis.batas_lulus, 70) THEN 1 ELSE 0 END) as lulus')
                ->first();

            $lulus = (int) ($eval->lulus ?? 0);
            $total = (int) ($eval->total ?? 0);

            $grafikEvaluasi['nilai'] = [$lulus, $total - $lulus];
        }

        return view('dashboard.guru', compact(
            'guru',
            'jumlahSiswa',
            'jumlahSoal',
            'jumlahHasilKuis',
            'rataRataNilai',
            'siswaTerbaru',
            'hasilTerbaru'
        ))->with([
            'grafikLatihan'  => $grafikLatihan,
            'grafikEvaluasi' => $grafikEvaluasi,
        ]);
    }
}