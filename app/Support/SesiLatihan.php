<?php

namespace App\Support;

use Illuminate\Contracts\Session\Session;

/**
 * SesiLatihan
 * -----------
 * Mengatur kemajuan latihan satu siswa untuk SATU sub bab.
 * Kemajuan disimpan di session Laravel, jadi tidak hilang saat halaman dimuat ulang.
 *
 * Tahap latihan:
 *   sapaan  -> sapaan Pak Tani, belum ada soal
 *   soal    -> soal tampil, menunggu jawaban
 *   dijawab -> soal sudah dijawab, pembahasan tampil
 *   hasil   -> semua soal selesai, nilai tampil
 */
class SesiLatihan
{
    private Session $session;     // tempat menyimpan kemajuan
    private string $kunci;        // nama penyimpanan, contoh: latihan_soal_01
    private array $daftarSoal;    // semua soal sub bab ini (dari config)

    public function __construct(Session $session, string $nomor, array $daftarSoal)
    {
        $this->session    = $session;
        $this->kunci      = 'latihan_soal_' . $nomor;
        $this->daftarSoal = $daftarSoal;
    }

    /* ---------- Memulai dan membaca status ---------- */

    /** Membuat percobaan baru dari awal. */
    public function mulai(): void
    {
        $this->simpan([
            'tahap'   => 'sapaan',
            'nomor'   => 0,        // soal yang sedang tampil (mulai dari 0)
            'jawaban' => [],       // pilihan siswa per soal
        ]);
    }

    /** Apakah siswa sudah punya percobaan yang berjalan? */
    public function ada(): bool
    {
        return $this->session->has($this->kunci);
    }

    public function tahap(): string
    {
        return $this->ambil()['tahap'];
    }

    public function nomorSoal(): int
    {
        return $this->ambil()['nomor'];
    }

    public function jumlahSoal(): int
    {
        return count($this->daftarSoal);
    }

    public function soalSekarang(): array
    {
        return $this->daftarSoal[$this->nomorSoal()];
    }

    public function adalahSoalTerakhir(): bool
    {
        return $this->nomorSoal() === $this->jumlahSoal() - 1;
    }

    /** Pilihan siswa di soal sekarang (null kalau belum menjawab). */
    public function pilihanSiswa(): ?int
    {
        return $this->ambil()['jawaban'][$this->nomorSoal()] ?? null;
    }

    public function jawabanBenar(): bool
    {
        return $this->pilihanSiswa() === $this->soalSekarang()['jawaban'];
    }

    /* ---------- Aksi siswa ---------- */

    /** Mencatat jawaban. Hanya bisa sekali per soal. */
    public function catatJawaban(int $pilihan): void
    {
        $status = $this->ambil();

        if ($status['tahap'] !== 'soal') {
            return;   // sudah dijawab atau bukan saatnya menjawab
        }

        $status['jawaban'][$status['nomor']] = $pilihan;
        $status['tahap'] = 'dijawab';

        $this->simpan($status);
    }

    /** Pindah ke tahap berikutnya. */
    public function lanjut(): void
    {
        $status = $this->ambil();

        if ($status['tahap'] === 'sapaan') {
            $status['tahap'] = 'soal';                    // sapaan -> soal 1

        } elseif ($status['tahap'] === 'dijawab') {
            if ($this->adalahSoalTerakhir()) {
                $status['tahap'] = 'hasil';               // soal terakhir -> hasil
            } else {
                $status['nomor']++;                       // soal berikutnya
                $status['tahap'] = 'soal';
            }

        } else {
            return;   // 'soal' (belum dijawab) dan 'hasil' tidak bisa dilanjutkan
        }

        $this->simpan($status);
    }

    /* ---------- Nilai ---------- */

    /** Jumlah jawaban yang benar. */
    public function skor(): int
    {
        $skor = 0;

        foreach ($this->ambil()['jawaban'] as $nomor => $pilihan) {
            if ($pilihan === $this->daftarSoal[$nomor]['jawaban']) {
                $skor++;
            }
        }

        return $skor;
    }

    /** Nilai dalam persen, contoh: 4 benar dari 5 soal = 80. */
    public function persen(): int
    {
        return (int) round($this->skor() / $this->jumlahSoal() * 100);
    }

    /** Judul dan pesan di layar hasil, tergantung nilai. */
    public function predikat(): array
    {
        $persen = $this->persen();

        if ($persen === 100) {
            return [
                'judul' => 'Luar biasa, Petani Hebat!',
                'pesan' => 'Kamu menguasai materi ini dengan sempurna. Pertahankan semangat belajarmu, karena lahan yang terlindungi lahir dari orang-orang yang peduli seperti kamu.',
            ];
        }

        if ($persen >= 80) {
            return [
                'judul' => 'Luar biasa, Petani Hebat!',
                'pesan' => 'Pemahamanmu sudah sangat baik. Tinggal sedikit lagi menuju sempurna.',
            ];
        }

        if ($persen >= 60) {
            return [
                'judul' => 'Bagus, Petani Giat!',
                'pesan' => 'Kamu sudah paham sebagian besar materi. Baca lagi pembahasan soal yang salah.',
            ];
        }

        return [
            'judul' => 'Ayo semangat, Petani Muda!',
            'pesan' => 'Tidak apa-apa, belajar butuh proses. Baca lagi materinya bersama Pak Tani.',
        ];
    }

    /* ---------- Penyimpanan (internal) ---------- */

    private function ambil(): array
    {
        return $this->session->get($this->kunci);
    }

    private function simpan(array $status): void
    {
        $this->session->put($this->kunci, $status);
    }
}