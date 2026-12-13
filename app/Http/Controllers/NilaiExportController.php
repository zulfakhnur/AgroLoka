<?php

namespace App\Http\Controllers;

use App\Models\HasilKuis;
use App\Models\PercobaanEvaluasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use Spatie\SimpleExcel\SimpleExcelWriter;

class NilaiExportController extends Controller
{
    public function evaluasi(Request $request)
    {
        $this->pastikanGuru($request);
        $this->nilaiYangKedaluwarsa();

        $penulis = $this->buatPenulis('nilai-evaluasi');
        $this->isiSheet($penulis, 'Evaluasi', $this->barisEvaluasi());

        return $penulis->toBrowser();
    }

    public function latihan(Request $request)
    {
        $this->pastikanGuru($request);

        $penulis = $this->buatPenulis('nilai-latihan');
        $this->isiSheet($penulis, 'Latihan', $this->barisLatihan());

        return $penulis->toBrowser();
    }

    public function semua(Request $request)
    {
        $this->pastikanGuru($request);
        $this->nilaiYangKedaluwarsa();

        $penulis = $this->buatPenulis('rekap-nilai-agroloka');
        $this->isiSheet($penulis, 'Rekap per Siswa', $this->barisRekap());

        $penulis->addNewSheetAndMakeItCurrent();
        $this->isiSheet($penulis, 'Evaluasi', $this->barisEvaluasi());

        $penulis->addNewSheetAndMakeItCurrent();
        $this->isiSheet($penulis, 'Latihan', $this->barisLatihan());

        return $penulis->toBrowser();
    }

    private function barisEvaluasi(): array
    {
        $baris = [];

        $data = PercobaanEvaluasi::with('user', 'evaluasi')
            ->whereNotNull('waktu_selesai')
            ->orderBy('waktu_selesai')
            ->get();

        foreach ($data as $i => $p) {
            $baris[] = [
                'No' => $i + 1,
                'Nama' => $p->user->name,
                'Email' => $p->user->email,
                'Evaluasi' => $p->evaluasi->judul ?? '-',
                'Nilai' => (float) $p->nilai,
                'Benar' => $p->jumlah_benar,
                'Jumlah Soal' => $p->jumlah_soal,
                'Status' => $p->nilai >= ($p->evaluasi->batas_lulus ?? 70)
                    ? 'Lulus'
                    : 'Belum lulus',
                'Mulai' => $p->waktu_mulai?->format('d-m-Y H:i'),
                'Selesai' => $p->waktu_selesai?->format('d-m-Y H:i'),
                'Durasi (menit)' => round($p->durasi_detik / 60, 1),
            ];
        }

        return $baris;
    }

    private function barisLatihan(): array
    {
        $baris = [];

        $data = HasilKuis::with('user')
            ->orderBy('bab')
            ->orderBy('waktu_selesai')
            ->get();

        foreach ($data as $i => $h) {
            $durasi = ($h->waktu_mulai && $h->waktu_selesai)
                ? round($h->waktu_mulai->diffInSeconds($h->waktu_selesai, true) / 60, 1)
                : null;

            $baris[] = [
                'No' => $i + 1,
                'Nama' => $h->user->name ?? '-',
                'Email' => $h->user->email ?? '-',
                'Sub Bab' => (int) $h->bab,
                'Judul Latihan' => config("agroloka_soal.{$h->bab}.judul", '-'),
                'Nilai' => (float) $h->nilai,
                'Benar' => $h->jumlah_benar,
                'Jumlah Soal' => $h->jumlah_soal,
                'Mulai' => $h->waktu_mulai?->format('d-m-Y H:i'),
                'Selesai' => $h->waktu_selesai?->format('d-m-Y H:i'),
                'Durasi (menit)' => $durasi,
            ];
        }

        return $baris;
    }

    private function barisRekap(): array
    {
        $latihan = HasilKuis::select(
            'user_id',
            'bab',
            DB::raw('MAX(nilai) as terbaik')
        )
            ->groupBy('user_id', 'bab')
            ->get()
            ->groupBy('user_id');

        $evaluasi = PercobaanEvaluasi::whereNotNull('waktu_selesai')
            ->get()
            ->groupBy('user_id');

        $baris = [];

        foreach (User::where('role', 'siswa')->orderBy('name')->get() as $i => $siswa) {
            $nilai = ($latihan[$siswa->id] ?? collect())
                ->pluck('terbaik', 'bab');

            $barisSiswa = [
                'No' => $i + 1,
                'Nama' => $siswa->name,
                'Email' => $siswa->email,
            ];

            $terisi = [];

            foreach (['01', '02', '03', '04', '05'] as $bab) {
                $n = isset($nilai[$bab])
                    ? (float) $nilai[$bab]
                    : null;

                $barisSiswa['Latihan ' . (int) $bab] = $n;

                if ($n !== null) {
                    $terisi[] = $n;
                }
            }

            $barisSiswa['Rata-rata Latihan'] = $terisi
                ? round(array_sum($terisi) / count($terisi), 2)
                : null;

            $barisSiswa['Nilai Evaluasi'] = isset($evaluasi[$siswa->id])
                ? (float) $evaluasi[$siswa->id]->max('nilai')
                : null;

            $baris[] = $barisSiswa;
        }

        return $baris;
    }

    private function buatPenulis(string $dasarNama): SimpleExcelWriter
    {
        $gayaJudul = (new Style())
            ->withFontBold(true)
            ->withFontColor(Color::WHITE)
            ->withBackgroundColor('285C3A');

        return SimpleExcelWriter::streamDownload(
            $dasarNama . '-' . now()->format('Y-m-d') . '.xlsx'
        )->setHeaderStyle($gayaJudul);
    }

    private function isiSheet(
        SimpleExcelWriter $penulis,
        string $namaSheet,
        array $baris
    ): void {
        $penulis->nameCurrentSheet($namaSheet);

        if ($baris === []) {
            $penulis->addRow(['Belum ada data' => '']);
            return;
        }

        $penulis->addRows($baris);
    }

    private function pastikanGuru(Request $request): void
    {
        abort_unless(
            $request->user()->isGuru(),
            403,
            'Anda tidak memiliki akses sebagai guru.'
        );
    }

    private function nilaiYangKedaluwarsa(): void
    {
        foreach (PercobaanEvaluasi::kedaluwarsa()->get() as $p) {
            $p->selesaikan();
        }
    }
}
