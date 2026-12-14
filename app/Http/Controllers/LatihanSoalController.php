<?php

namespace App\Http\Controllers;
use App\Models\BankSoalKuis;
use App\Models\HasilKuis;
use App\Support\SesiLatihan;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class LatihanSoalController extends Controller
{
    /**
     * Tombol "Ayo Latihan" di halaman materi mengarah ke sini.
     * Membuat percobaan baru, lalu membuka halaman latihan.
     */
    public function mulai(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);

        $this->buatSesi($request, $nomor, $data)->mulai();

        return redirect()->route('agroloka.soal', $nomor);
    }

    /**
     * Halaman latihan. Tampilannya berubah sesuai tahap:
     * terkunci, sapaan, soal, dijawab, atau hasil.
     */
    public function show(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);
        $sesi = $this->buatSesi($request, $nomor, $data);

        // belum menekan "Ayo Latihan" -> latihan terkunci
        if (! $sesi->ada()) {
            return view('latihan.soal', [
                'tahap' => 'terkunci',
                'nomor' => $nomor,
                'data'  => $data,
            ]);
        }

        // soal yang waktunya habis dilewati otomatis (+ yang dilewati saat siswa mengirim jawaban)
        $dilewati = $sesi->perbaruiWaktu() + (int) $request->session()->get('dilewati', 0);

        // latihan selesai (selesai biasa atau waktu soal terakhir habis): simpan nilai sekali saja
        if ($sesi->tahap() === 'hasil' && ! $sesi->sudahTersimpan()) {
            $this->simpanHasil($request, $sesi, $nomor);
        }

        return view('latihan.soal', [
            'tahap'        => $sesi->tahap(),
            'nomor'        => $nomor,
            'data'         => $data,
            'jumlah'       => $sesi->jumlahSoal(),
            'nomorSoal'    => $sesi->nomorSoal(),
            'soal'         => $sesi->soalSekarang(),
            'jenis'        => $sesi->jenisSoal(),        // pilihan_ganda atau essay
            'jawabanSiswa' => $sesi->jawabanSiswa(),     // angka (pilihan ganda) atau teks (essay)
            'benar'        => $sesi->jawabanBenar(),
            'terakhir'     => $sesi->adalahSoalTerakhir(),
            'skor'         => $sesi->skor(),
            'persen'       => $sesi->persen(),
            'predikat'     => $sesi->predikat(),
            'sisaWaktu'    => $sesi->sisaWaktu(),        // detik
            'persenWaktu'  => $sesi->persenWaktu(),      // untuk lebar bar
            'dilewati'     => $dilewati,                 // soal yang baru saja dilewati karena waktu habis
            'tidakDijawab' => $sesi->tidakDijawab(),
        ]);
    }

    /**
     * Siswa mengirim jawaban.
     * Pilihan ganda: mengklik salah satu pilihan (field "pilihan").
     * Essay: mengetik jawaban singkat (field "jawaban_teks").
     */
    public function jawab(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);
        $sesi = $this->buatSesi($request, $nomor, $data);

        if ($sesi->ada()) {
            $dilewati = $sesi->perbaruiWaktu();

            // jawaban untuk soal yang sudah lewat (waktu habis) diabaikan
            $masihSoalIni = $sesi->tahap() === 'soal'
                && (int) $request->input('nomor_soal') === $sesi->nomorSoal();

            if ($dilewati > 0) {
                $request->session()->flash('dilewati', $dilewati);   // diberitahukan di halaman berikutnya
            }

            if (! $masihSoalIni) {
                return redirect()->route('agroloka.soal', $nomor);
            }

            if ($sesi->jenisSoal() === 'essay') {
                $request->validate(
                    ['jawaban_teks' => ['required', 'string', 'max:100']],
                    [
                        'jawaban_teks.required' => 'Ketik jawabanmu dulu ya.',
                        'jawaban_teks.max'      => 'Jawaban terlalu panjang (maksimal 100 huruf).',
                    ]
                );

                $sesi->catatJawaban($request->input('jawaban_teks'));

            } else {
                $batas = count($sesi->soalSekarang()['pilihan']) - 1;

                $request->validate([
                    'pilihan' => ['required', 'integer', 'between:0,' . $batas],
                ]);

                $sesi->catatJawaban((int) $request->input('pilihan'));
            }
        }

        return redirect()->route('agroloka.soal', $nomor);
    }

    /** Siswa menekan tombol Lanjut. */
    public function lanjut(Request $request, string $nomor)
    {
        [$nomor, $data] = $this->ambilData($nomor);
        $sesi = $this->buatSesi($request, $nomor, $data);

        if ($sesi->ada()) {
            $sesi->lanjut();
        }

        return redirect()->route('agroloka.soal', $nomor);
    }

    /* ---------- Alat bantu ---------- */

    /**
     * Menyimpan nilai ke tabel hasil_kuis. Tabel inilah yang dibaca dashboard guru
     * dan tombol "Ekspor Nilai" (CSV yang dibuka di Excel).
     * Satu percobaan = satu baris. Kode percobaan yang unik mencegah baris ganda
     * walaupun halaman hasil di-refresh.
     */
    private function simpanHasil(Request $request, SesiLatihan $sesi, string $nomor): void
    {
        $user = $request->user();

        if (! $user->isSiswa()) {
            return;   // hanya nilai siswa yang direkap
        }

        try {
            HasilKuis::firstOrCreate(
                ['kode_percobaan' => $sesi->kode()],
                [
                    'user_id'       => $user->id,
                    'bab'           => $nomor,
                    'jumlah_benar'  => $sesi->skor(),
                    'jumlah_soal'   => $sesi->jumlahSoal(),
                    'nilai'         => round($sesi->skor() / $sesi->jumlahSoal() * 100, 2),
                    'waktu_mulai'   => $sesi->waktuMulai() ? Carbon::createFromTimestamp($sesi->waktuMulai()) : null,
                    'waktu_selesai' => $sesi->waktuSelesai() ? Carbon::createFromTimestamp($sesi->waktuSelesai()) : now(),
                ]
            );

            $sesi->tandaiTersimpan();
        } catch (\Throwable $e) {
            report($e);   // gagal menyimpan (misalnya tabel belum ada) tidak boleh merusak halaman hasil
        }
    }

    /** Mengambil data sub bab dari config. Nomor di luar 01-05 menghasilkan 404. */
    /** Judul/sapaan dari config, soal dari database. Nomor di luar 01-05 menghasilkan 404. */
    private function ambilData(string $nomor): array
    {
        $nomor = str_pad($nomor, 2, '0', STR_PAD_LEFT);
        $data  = config('agroloka_soal.' . $nomor);

        abort_if(empty($data), 404);

        // soal diambil dari database (diubah guru); config hanya cadangan bila tabel kosong
        $soalDb = BankSoalKuis::where('bab', $nomor)->orderBy('nomor_soal')->get();

        if ($soalDb->isNotEmpty()) {
            $data['soal'] = $soalDb->map->keFormatLatihan()->all();
        }

        return [$nomor, $data];
    }

    private function buatSesi(Request $request, string $nomor, array $data): SesiLatihan
    {
        return new SesiLatihan($request->session(), $nomor, $data['soal']);
    }
}