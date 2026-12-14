<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\PercobaanEvaluasi;
use Illuminate\Http\Request;

class HasilBelajarController extends Controller
{
    public function index(Request $request)
    {
        // 1. Baca pilihan dari alamat (tab, sub bab, kata kunci pencarian)
        $tab = $request->query('tab') === 'evaluasi' ? 'evaluasi' : 'latihan';
        $q = trim((string) $request->query('q', ''));

        // Daftar sub bab dari config: ['01' => 'Pengenalan Pengolahan Tanah', ...]
        $daftarBab = collect(config('agroloka_soal'))->map(fn ($bab) => $bab['judul']);

        $bab = (string) $request->query('bab', '');
        if (! $daftarBab->has($bab)) {
            $bab = null;   // pilihan tidak dikenal: anggap "semua sub bab"
        }

        // 2. Ambil data sesuai tab
        if ($tab === 'latihan') {
            $dasar = HasilKuis::query()
                ->when($bab, fn ($s) => $s->where('bab', $bab))
                ->when($q !== '', fn ($s) => $s->whereHas('user', fn ($u) => $u->where(
                    fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
                )));

            $ringkas = [
                'percobaan' => (clone $dasar)->count(),
                'siswa'     => (clone $dasar)->distinct()->count('user_id'),
                'rata'      => (float) ((clone $dasar)->avg('nilai') ?? 0),
                'lulus'     => null,
            ];

            $data = $dasar->with('user')
                ->orderByDesc('waktu_selesai')
                ->paginate(15)
                ->withQueryString();
        } else {
            // Percobaan yang waktunya habis (browser ditutup) dinilai dulu supaya ikut tampil
            foreach (PercobaanEvaluasi::kedaluwarsa()->get() as $percobaan) {
                $percobaan->selesaikan();
            }

            $dasar = PercobaanEvaluasi::query()
                ->whereNotNull('waktu_selesai')
                ->when($q !== '', fn ($s) => $s->whereHas('user', fn ($u) => $u->where(
                    fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")
                )));

            $lulus = (clone $dasar)->with('evaluasi')->get()
                ->filter(fn ($p) => $p->nilai >= ($p->evaluasi->batas_lulus ?? 70))
                ->count();

            $ringkas = [
                'percobaan' => (clone $dasar)->count(),
                'siswa'     => (clone $dasar)->distinct()->count('user_id'),
                'rata'      => (float) ((clone $dasar)->avg('nilai') ?? 0),
                'lulus'     => $lulus,
            ];

            $data = $dasar->with('user', 'evaluasi')
                ->orderByDesc('waktu_selesai')
                ->paginate(15)
                ->withQueryString();
        }

        return view('guru.hasil', compact('tab', 'q', 'bab', 'daftarBab', 'ringkas', 'data'));
    }
}