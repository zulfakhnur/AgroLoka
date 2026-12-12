<?php

namespace App\Support;

use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Str;

/**
 * SesiLatihan
 * -----------
 * Mengatur kemajuan latihan satu siswa untuk SATU sub bab.
 * Kemajuan disimpan di session Laravel, jadi tidak hilang saat halaman dimuat ulang.
 *
 * Ada dua jenis soal (lihat config/agroloka_soal.php):
 *   pilihan_ganda -> siswa memilih satu dari 4 pilihan (jawaban disimpan sebagai ANGKA 0-3)
 *   essay         -> siswa mengetik jawaban singkat (jawaban disimpan sebagai TEKS)
 *
 * Waktu: tiap soal punya batas WAKTU_PER_SOAL detik. Soal yang tidak sempat dijawab
 * dilewati otomatis (dihitung salah), lalu latihan pindah ke soal berikutnya.
 * Jam dihitung di server, jadi tidak bisa diubah-ubah dari browser.
 *
 * Tahap latihan:
 *   sapaan  -> sapaan Pak Tani, belum ada soal
 *   soal    -> soal tampil, menunggu jawaban
 *   dijawab -> soal sudah dijawab, pembahasan tampil
 *   hasil   -> semua soal selesai, nilai tampil
 */
class SesiLatihan
{
    /** Waktu menjawab tiap soal, dalam detik. */
    public const WAKTU_PER_SOAL = 60;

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
            'jawaban' => [],       // jawaban siswa per soal (angka atau teks)
            'mulai'   => null,     // jam (detik) soal sekarang mulai tampil, diisi saat soal 1 muncul
            'kode'         => (string) Str::uuid(),   // kode unik percobaan ini (untuk rekap nilai guru)
            'waktu_mulai'  => null,                   // jam (detik) siswa mulai mengerjakan soal 1
            'waktu_selesai' => null,                  // jam (detik) latihan selesai
            'tersimpan'    => false,                  // sudah disimpan ke database?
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

    /** Jenis soal sekarang: 'pilihan_ganda' atau 'essay'. */
    public function jenisSoal(): string
    {
        return $this->soalSekarang()['jenis'] ?? 'pilihan_ganda';
    }

    /** Jawaban siswa di soal sekarang: angka (pilihan ganda), teks (essay), atau null. */
    public function jawabanSiswa(): int|string|null
    {
        return $this->ambil()['jawaban'][$this->nomorSoal()] ?? null;
    }

    public function jawabanBenar(): bool
    {
        return $this->periksa($this->soalSekarang(), $this->jawabanSiswa());
    }

    /* ---------- Aksi siswa ---------- */

    /** Mencatat jawaban. Hanya bisa sekali per soal. */
    public function catatJawaban(int|string $jawaban): void
    {
        $status = $this->ambil();

        if ($status['tahap'] !== 'soal') {
            return;   // sudah dijawab atau bukan saatnya menjawab
        }

        if (isset($status['mulai']) && time() >= $status['mulai'] + self::WAKTU_PER_SOAL) {
            return;   // waktu soal ini sudah habis
        }

        $status['jawaban'][$status['nomor']] = $jawaban;
        $status['tahap'] = 'dijawab';

        $this->simpan($status);
    }

    /** Pindah ke tahap berikutnya. */
    public function lanjut(): void
    {
        $status = $this->ambil();

        if ($status['tahap'] === 'sapaan') {
            $status['tahap'] = 'soal';                    // sapaan -> soal 1
            $status['mulai'] = time();                    // waktu soal 1 mulai berjalan
            $status['waktu_mulai'] = time();              // jam mulai latihan (untuk rekap nilai)

        } elseif ($status['tahap'] === 'dijawab') {
            if ($this->adalahSoalTerakhir()) {
                $status['tahap'] = 'hasil';               // soal terakhir -> hasil
                $status['waktu_selesai'] = time();        // jam selesai (untuk rekap nilai)
            } else {
                $status['nomor']++;                       // soal berikutnya
                $status['tahap'] = 'soal';
                $status['mulai'] = time();                // waktu soal berikutnya mulai berjalan
            }

        } else {
            return;   // 'soal' (belum dijawab) dan 'hasil' tidak bisa dilanjutkan
        }

        $this->simpan($status);
    }

    /* ---------- Data untuk rekap nilai (database) ---------- */

    /** Kode unik percobaan ini. Dipakai agar nilai yang sama tidak tersimpan dua kali. */
    public function kode(): string
    {
        $status = $this->ambil();

        if (empty($status['kode'])) {               // sesi lama (dibuat sebelum ada kode)
            $status['kode'] = (string) Str::uuid();
            $this->simpan($status);
        }

        return $status['kode'];
    }

    /** Jam (detik) siswa mulai mengerjakan, atau null. */
    public function waktuMulai(): ?int
    {
        return $this->ambil()['waktu_mulai'] ?? null;
    }

    /** Jam (detik) latihan selesai, atau null. */
    public function waktuSelesai(): ?int
    {
        return $this->ambil()['waktu_selesai'] ?? null;
    }

    public function sudahTersimpan(): bool
    {
        return (bool) ($this->ambil()['tersimpan'] ?? false);
    }

    /** Menandai bahwa nilai percobaan ini sudah masuk database. */
    public function tandaiTersimpan(): void
    {
        $status = $this->ambil();
        $status['tersimpan'] = true;

        $this->simpan($status);
    }

    /* ---------- Waktu menjawab ---------- */

    /** Sisa waktu soal sekarang, dalam detik (0 sampai WAKTU_PER_SOAL). */
    public function sisaWaktu(): int
    {
        $mulai = $this->ambil()['mulai'] ?? null;

        if ($mulai === null) {
            return self::WAKTU_PER_SOAL;
        }

        return max(0, min(self::WAKTU_PER_SOAL, $mulai + self::WAKTU_PER_SOAL - time()));
    }

    /** Sisa waktu dalam persen (untuk lebar bar hitung mundur). */
    public function persenWaktu(): int
    {
        return (int) round($this->sisaWaktu() / self::WAKTU_PER_SOAL * 100);
    }

    /**
     * Melewati soal yang waktunya sudah habis. Dipanggil setiap halaman dibuka.
     * Soal yang dilewati dianggap tidak dijawab. Kalau siswa pergi lama, beberapa
     * soal bisa terlewati sekaligus, karena waktu soal berikutnya terus berjalan.
     * Hasilnya: jumlah soal yang baru saja dilewati.
     */
    public function perbaruiWaktu(): int
    {
        $status = $this->ambil();

        if ($status['tahap'] !== 'soal') {
            return 0;
        }

        // sesi lama (dibuat sebelum ada timer): waktu mulai dihitung dari sekarang
        if (! isset($status['mulai'])) {
            $status['mulai'] = time();
            $this->simpan($status);

            return 0;
        }

        $dilewati = 0;

        while ($status['tahap'] === 'soal' && time() >= $status['mulai'] + self::WAKTU_PER_SOAL) {
            $dilewati++;

            if ($status['nomor'] === $this->jumlahSoal() - 1) {
                $status['tahap'] = 'hasil';                       // soal terakhir habis -> hasil
                // selesai tepat saat batas waktu soal terakhir, bukan saat halaman dibuka lagi
                $status['waktu_selesai'] = $status['mulai'] + self::WAKTU_PER_SOAL;
            } else {
                $status['nomor']++;                               // pindah ke soal berikutnya
                $status['mulai'] += self::WAKTU_PER_SOAL;         // waktunya terus berjalan
            }
        }

        if ($dilewati > 0) {
            $this->simpan($status);
        }

        return $dilewati;
    }

    /** Jumlah soal yang tidak sempat dijawab (untuk layar hasil). */
    public function tidakDijawab(): int
    {
        return $this->jumlahSoal() - count($this->ambil()['jawaban']);
    }

    /* ---------- Memeriksa jawaban ---------- */

    /** Apakah jawaban siswa benar untuk soal ini? (berlaku untuk kedua jenis soal) */
    private function periksa(array $soal, int|string|null $jawaban): bool
    {
        if ($jawaban === null) {
            return false;
        }

        if (($soal['jenis'] ?? 'pilihan_ganda') === 'essay') {
            return $this->periksaEssay($soal, (string) $jawaban);
        }

        return $jawaban === $soal['jawaban'];   // pilihan ganda: bandingkan nomor pilihan
    }

    /**
     * Essay dianggap BENAR bila jawaban memuat SALAH SATU kata di 'kata_kunci'.
     * Huruf besar/kecil dan spasi berlebih diabaikan.
     * Kata kunci berupa angka dicocokkan utuh, jadi "30" tidak cocok dengan "130".
     */
    private function periksaEssay(array $soal, string $jawaban): bool
    {
        $jawaban = $this->rapikan($jawaban);

        foreach ($soal['kata_kunci'] ?? [] as $kata) {
            $kata = $this->rapikan((string) $kata);

            if ($kata === '') {
                continue;
            }

            if (ctype_digit(str_replace('.', '', $kata))) {
                // kata kunci angka: tidak boleh menempel dengan angka lain
                $pola = '/(?<!\p{N})' . preg_quote($kata, '/') . '(?!\p{N})/u';

                if (preg_match($pola, $jawaban) === 1) {
                    return true;
                }
            } elseif (str_contains($jawaban, $kata)) {
                return true;
            }
        }

        return false;
    }

    /** Huruf kecil dan spasi ganda dirapikan, supaya "  Gulma " sama dengan "gulma". */
    private function rapikan(string $teks): string
    {
        return trim(preg_replace('/\s+/u', ' ', mb_strtolower($teks)));
    }

    /* ---------- Nilai ---------- */

    /** Jumlah jawaban yang benar. */
    public function skor(): int
    {
        $skor = 0;

        foreach ($this->ambil()['jawaban'] as $nomor => $jawaban) {
            if ($this->periksa($this->daftarSoal[$nomor], $jawaban)) {
                $skor++;
            }
        }

        return $skor;
    }

    /** Nilai dalam persen, contoh: 16 benar dari 20 soal = 80. */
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