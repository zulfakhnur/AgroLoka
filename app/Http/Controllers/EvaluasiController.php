<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\JawabanEvaluasi;
use App\Models\PercobaanEvaluasi;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;

class EvaluasiController extends Controller
{
    private function evaluasiAktif(): Evaluasi
    {
        return Evaluasi::where('aktif', true)->latest()->firstOrFail();
    }

    /** Halaman petunjuk sebelum mulai */
    public function index(Request $request)
    {
        if ($request->user()->isGuru()) {
            return redirect()->route('guru.dashboard');
        }

        $evaluasi = $this->evaluasiAktif();
        $percobaan = PercobaanEvaluasi::where('user_id', $request->user()->id)
            ->where('evaluasi_id', $evaluasi->id)->latest()->first();

        // Sudah pernah mengirim: langsung ke halaman hasil
        if ($percobaan && $percobaan->sudahSelesai()) {
            return redirect()->route('evaluasi.selesai', $percobaan);
        }

        return view('evaluasi.petunjuk', [
            'evaluasi' => $evaluasi,
            'jumlahSoal' => $evaluasi->pertanyaans()->count(),
            'sedangBerjalan' => $percobaan,
        ]);
    }

    /** Membuat percobaan baru (atau melanjutkan yang belum selesai) */
    public function mulai(Request $request)
    {
        if ($request->user()->isGuru()) {
            return redirect()->route('guru.dashboard');
        }

        $evaluasi = $this->evaluasiAktif();
        $user = $request->user();

        $idSoal = $evaluasi->pertanyaans()->pluck('id')->shuffle()->values()->all();

        // Ada unique index (user_id, evaluasi_id): klik ganda / permintaan bersamaan
        // tetap menghasilkan satu percobaan, yang kedua mengambil yang sudah ada.
        $percobaan = PercobaanEvaluasi::createOrFirst(
            ['user_id' => $user->id, 'evaluasi_id' => $evaluasi->id],
            [
                'nomor_percobaan' => 1,
                'percobaan_resmi' => true,
                'waktu_mulai' => now(),
                'batas_waktu' => now()->addMinutes($evaluasi->durasi_menit),
                'urutan_soal' => $idSoal,
                'jumlah_soal' => count($idSoal),
            ]
        );

        if ($percobaan->sudahSelesai()) {
            return redirect()->route('evaluasi.selesai', $percobaan);
        }

        return redirect()->route('evaluasi.kerjakan', $percobaan);
    }

    /** Halaman mengerjakan soal */
    public function kerjakan(Request $request, PercobaanEvaluasi $percobaan)
    {
        $this->pastikanMilik($request, $percobaan);

        if ($percobaan->sudahSelesai()) {
            return redirect()->route('evaluasi.selesai', $percobaan);
        }
        if (now()->greaterThan($percobaan->batas_waktu)) {
            $percobaan->selesaikan();
            return redirect()->route('evaluasi.selesai', $percobaan);
        }

        // Kunci jawaban TIDAK dikirim ke browser
        $soal = $percobaan->evaluasi->pertanyaans()->get(['id', 'pertanyaan', 'opsi'])->keyBy('id');
        $daftarSoal = collect($percobaan->urutan_soal)
            ->filter(fn ($id) => $soal->has($id))
            ->map(fn ($id) => ['id' => $id, 'teks' => $soal[$id]->pertanyaan, 'opsi' => $soal[$id]->opsi])
            ->values();

        $jawaban = $percobaan->jawabans()->get(['pertanyaan_id', 'jawaban', 'ragu'])->keyBy('pertanyaan_id');

        return view('evaluasi.kerjakan', [
            'percobaan' => $percobaan,
            'daftarSoal' => $daftarSoal,
            'jawaban' => $jawaban,
            'sisaDetik' => max(0, (int) now()->diffInSeconds($percobaan->batas_waktu, false)),
        ]);
    }

    /** Simpan otomatis satu jawaban (dipanggil lewat fetch setiap kali memilih) */
    public function simpanJawaban(Request $request, PercobaanEvaluasi $percobaan)
    {
        $this->pastikanMilik($request, $percobaan);

        if ($percobaan->sudahSelesai() || now()->greaterThan($percobaan->batas_waktu->copy()->addSeconds(PercobaanEvaluasi::TOLERANSI_DETIK))) {
            return response()->json(['ok' => false, 'pesan' => 'Waktu habis'], 409);
        }

        $data = $request->validate([
            'pertanyaan_id' => 'required|integer',
            'jawaban' => 'nullable|string|max:5',
            'ragu' => 'boolean',
        ]);

        abort_unless(in_array($data['pertanyaan_id'], $percobaan->urutan_soal), 422);

        // Jawaban harus salah satu huruf pilihan yang benar-benar ada pada soal itu (A sampai E)
        $jawaban = isset($data['jawaban']) ? strtoupper(trim($data['jawaban'])) : null;
        if ($jawaban !== null && $jawaban !== '') {
            $opsi = Pertanyaan::whereKey($data['pertanyaan_id'])->value('opsi') ?? [];
            abort_unless(array_key_exists($jawaban, $opsi), 422);
        } else {
            $jawaban = null;
        }

        JawabanEvaluasi::updateOrCreate(
            ['percobaan_evaluasi_id' => $percobaan->id, 'pertanyaan_id' => $data['pertanyaan_id']],
            ['jawaban' => $jawaban, 'ragu' => $data['ragu'] ?? false]
        );

        return response()->json(['ok' => true]);
    }

    /** Kirim jawaban dan hitung nilai */
    public function kirim(Request $request, PercobaanEvaluasi $percobaan)
    {
        $this->pastikanMilik($request, $percobaan);

        if (!$percobaan->sudahSelesai()) {
            $percobaan->selesaikan();
        }

        return redirect()->route('evaluasi.selesai', $percobaan);
    }

    /** Halaman konfirmasi: evaluasi berhasil dikirim */
    public function selesai(Request $request, PercobaanEvaluasi $percobaan)
    {
        $this->pastikanMilik($request, $percobaan);
        abort_unless($percobaan->sudahSelesai(), 404);

        return view('evaluasi.selesai', ['percobaan' => $percobaan->load('evaluasi')]);
    }

    /** Ekspor nilai untuk guru (CSV, bisa dibuka di Excel) */
    public function ekspor(Request $request)
    {
        abort_unless($request->user()->isGuru(), 403);

        // Pastikan percobaan yang waktunya habis (misalnya siswa menutup browser) sudah dinilai
        foreach (PercobaanEvaluasi::kedaluwarsa()->get() as $kedaluwarsa) {
            $kedaluwarsa->selesaikan();
        }

        $baris = PercobaanEvaluasi::with('user', 'evaluasi')
            ->whereNotNull('waktu_selesai')->orderBy('waktu_selesai')->get();

        return response()->streamDownload(function () use ($baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");   // agar huruf terbaca benar di Excel
            fputcsv($out, ['Nama', 'Email', 'Evaluasi', 'Nilai', 'Benar', 'Jumlah Soal', 'Status', 'Mulai', 'Selesai', 'Durasi (menit)'], ';');
            foreach ($baris as $p) {
                fputcsv($out, [
                    $p->user->name, $p->user->email, $p->evaluasi->judul,
                    number_format($p->nilai, 2, ',', ''), $p->jumlah_benar, $p->jumlah_soal,
                    $p->nilai >= $p->evaluasi->batas_lulus ? 'Lulus' : 'Belum lulus',
                    $p->waktu_mulai->format('d-m-Y H:i'), $p->waktu_selesai->format('d-m-Y H:i'),
                    round($p->durasi_detik / 60, 1),
                ], ';');
            }
            fclose($out);
        }, 'nilai-evaluasi-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /* ---------- Bantuan ---------- */

    private function pastikanMilik(Request $request, PercobaanEvaluasi $percobaan): void
    {
        abort_unless($percobaan->user_id === $request->user()->id, 403);
    }
}
