<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpKernel\Exception\HttpException;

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
        dd([
            'sudah_login' => Auth::check(),
            'nama' => Auth::user()?->name,
            'email' => Auth::user()?->email,
            'role' => Auth::user()?->role,
        ]);

        $this->pastikanGuru();

        $guru = Auth::user();

        $jumlahSiswa = User::where('role', 'siswa')->count();

        $jumlahSoal = Schema::hasTable('bank_soal_kuis')
            ? DB::table('bank_soal_kuis')->count()
            : 0;

        $jumlahHasilKuis = Schema::hasTable('hasil_kuis')
            ? DB::table('hasil_kuis')->count()
            : 0;

        $rataRataNilai = Schema::hasTable('hasil_kuis')
            ? (DB::table('hasil_kuis')->avg('nilai') ?? 0)
            : 0;

        $siswaTerbaru = User::where('role', 'siswa')
            ->latest()
            ->take(5)
            ->get();

        $hasilTerbaru = collect();

        if (
            Schema::hasTable('hasil_kuis') &&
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
