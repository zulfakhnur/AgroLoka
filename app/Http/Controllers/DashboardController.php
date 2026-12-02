<?php

namespace App\Http\Controllers;

use App\Models\Subbab;
use App\Models\Percobaan;
use App\Models\SesiPermainan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        $jumlahSubbab = Subbab::where('aktif', true)->count();

        $jumlahMateri = Subbab::where('aktif', true)
            ->withCount('materis')
            ->get()
            ->sum('materis_count');

        $jumlahPercobaan = Percobaan::where('user_id', $user->id)->count();

        $rataRataNilai = Percobaan::where('user_id', $user->id)
            ->whereNotNull('nilai')
            ->avg('nilai') ?? 0;

        $sesiTerbaik = SesiPermainan::where('user_id', $user->id)
            ->max('total_poin') ?? 0;

        $subbabs = Subbab::where('aktif', true)
            ->withCount('materis')
            ->orderBy('urutan')
            ->get();

        $riwayatTerbaru = Percobaan::where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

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
        $riwayat = Percobaan::where('user_id', Auth::id())
            ->latest()
            ->paginate(15);

        $riwayatPermainan = SesiPermainan::where('user_id', Auth::id())
            ->latest()
            ->paginate(15, ['*'], 'permainan');

        return view('riwayat.index', compact(
            'riwayat',
            'riwayatPermainan'
        ));
    }

    public function peringkat()
    {
        $peringkat = SesiPermainan::select(
                'user_id',
                DB::raw('MAX(total_poin) as poin_tertinggi'),
                DB::raw('MIN(durasi_detik) as durasi_tercepat')
            )
            ->with('user')
            ->groupBy('user_id')
            ->orderByDesc('poin_tertinggi')
            ->orderBy('durasi_tercepat')
            ->take(50)
            ->get();

        $peringkatSaya = $peringkat->search(function ($item) {
            return $item->user_id === Auth::id();
        });

        return view('peringkat.index', compact(
            'peringkat',
            'peringkatSaya'
        ));
    }
}
