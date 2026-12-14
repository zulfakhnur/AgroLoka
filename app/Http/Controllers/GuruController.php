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

        return view('dashboard.guru', compact(
            'guru',
            'jumlahSiswa',
            'jumlahSoal',
            'jumlahHasilKuis',
            'rataRataNilai',
            'siswaTerbaru',
            'hasilTerbaru'
        ));
    }
}
