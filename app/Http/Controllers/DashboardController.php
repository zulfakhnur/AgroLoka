<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        $jumlahSubbab = 5;
        $jumlahMateri = 5;
        $jumlahPercobaan = 0;
        $rataRataNilai = 0;
        $sesiTerbaik = 0;

        $subbabs = collect([
            [
                'id' => 1,
                'urutan' => 1,
                'judul' => 'Pengenalan Pengolahan Tanah',
                'nama' => 'Pengenalan Pengolahan Tanah',
                'slug' => 'pengenalan-pengolahan-tanah',
                'materis_count' => 1,
            ],
            [
                'id' => 2,
                'urutan' => 2,
                'judul' => 'Sanitasi dan Syarat Lahan',
                'nama' => 'Sanitasi dan Syarat Lahan',
                'slug' => 'sanitasi-dan-syarat-lahan',
                'materis_count' => 1,
            ],
            [
                'id' => 3,
                'urutan' => 3,
                'judul' => 'Sistem Pengolahan Lahan',
                'nama' => 'Sistem Pengolahan Lahan',
                'slug' => 'sistem-pengolahan-lahan',
                'materis_count' => 1,
            ],
            [
                'id' => 4,
                'urutan' => 4,
                'judul' => 'Syarat Lahan dan Alat Pengolahan Tanah Mekanis',
                'nama' => 'Syarat Lahan dan Alat Pengolahan Tanah Mekanis',
                'slug' => 'syarat-lahan-dan-alat-pengolahan-tanah-mekanis',
                'materis_count' => 1,
            ],
            [
                'id' => 5,
                'urutan' => 5,
                'judul' => 'Pola Pengolahan Tanah',
                'nama' => 'Pola Pengolahan Tanah',
                'slug' => 'pola-pengolahan-tanah',
                'materis_count' => 1,
            ],
        ]);

        $riwayatTerbaru = collect();

        return view('dashboard', compact(
            'user',
            'jumlahSubbab',
            'jumlahMateri',
            'jumlahPercobaan',
            'rataRataNilai',
            'sesiTerbaik',
            'subbabs',
            'riwayatTerbaru'
        ));
    }

    public function riwayat()
    {
        $riwayat = collect();
        $riwayatPermainan = collect();

        return view('riwayat.index', compact(
            'riwayat',
            'riwayatPermainan'
        ));
    }

    public function peringkat()
    {
        $peringkat = collect();
        $peringkatSaya = null;

        return view('peringkat.index', compact(
            'peringkat',
            'peringkatSaya'
        ));
    }
}
