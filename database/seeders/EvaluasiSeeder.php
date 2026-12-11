<?php

namespace Database\Seeders;

use App\Models\Evaluasi;
use App\Models\Pertanyaan;
use App\Models\PercobaanEvaluasi;
use Illuminate\Database\Seeder;

class EvaluasiSeeder extends Seeder
{
    public function run(): void
    {
        $evaluasi = Evaluasi::updateOrCreate(
            ['judul' => 'Evaluasi Akhir Pengolahan Tanah'],
            ['durasi_menit' => 30, 'batas_lulus' => 70, 'aktif' => true]
        );

        // Format tiap soal: [pertanyaan, [opsi...], kunci]
        // Jumlah opsi 2 sampai 5 (huruf A sampai E, sesuai urutan). Kunci berupa satu huruf, misalnya 'C'.
        $soal = [
            // Bab 1
            ['Komponen tanah yang berasal dari pelapukan batuan disebut …', ['Bahan organik', 'Mineral', 'Air tanah', 'Udara tanah'], 'B'],
            ['Bahan organik dalam tanah berasal dari …', ['Pelapukan batuan', 'Sisa tumbuhan, hewan, dan organisme yang terurai', 'Air hujan yang meresap', 'Pasir dan liat'], 'B'],
            ['Ruang di antara partikel tanah yang tidak terisi air ditempati oleh …', ['Mineral', 'Bahan organik', 'Udara', 'Akar'], 'C'],
            ['Apa yang terjadi pada akar jika tanah terlalu basah dan tergenang dalam waktu lama?', ['Akar tumbuh lebih cepat', 'Akar kekurangan udara', 'Akar mendapat lebih banyak unsur hara', 'Tidak berpengaruh'], 'B'],
            ['Tanah yang baik untuk pertumbuhan tanaman memiliki …', ['Air sebanyak-banyaknya', 'Udara sebanyak-banyaknya', 'Keseimbangan air dan udara', 'Sedikit bahan organik'], 'C'],
            // Bab 2
            ['Kegiatan membersihkan lahan dari sumber gangguan sebelum penanaman disebut …', ['Pemupukan', 'Sanitasi lahan', 'Penyiangan', 'Pengairan'], 'B'],
            ['Manakah yang termasuk sampah anorganik?', ['Daun kering', 'Kulit buah', 'Botol plastik', 'Sisa sayuran'], 'C'],
            ['Alat yang paling tepat untuk membersihkan gulma adalah …', ['Ember', 'Kored', 'Karung', 'Garpu tanah'], 'B'],
            ['Bagaimana penanganan sisa tanaman yang terserang penyakit?', ['Dijadikan kompos bersama sisa tanaman sehat', 'Dibiarkan di lahan', 'Dipisahkan agar sumber penyakit tidak menyebar', 'Dibenamkan ke bedengan'], 'C'],
            ['Kisaran pH tanah yang umumnya sesuai untuk banyak sayuran daun adalah …', ['4–5', '6–7', '8–9', '9–10'], 'B'],
            // Bab 3
            ['Sistem pengolahan yang paling sesuai untuk lahan yang mudah tergenang adalah …', ['Bedengan dengan saluran', 'Larikan tanpa saluran', 'Lahan dibiarkan datar', 'Tanah dipadatkan'], 'A'],
            ['Pada lahan yang mudah tergenang, bedengan sebaiknya dibuat …', ['Lebih rendah', 'Lebih tinggi', 'Sejajar dengan saluran', 'Tanpa saluran'], 'B'],
            ['Ciri pupuk kandang yang sudah matang adalah …', ['Panas dan berbau menyengat', 'Gembur, berwarna gelap, dan tidak berbau menyengat', 'Basah dan menggumpal', 'Masih banyak jerami utuh'], 'B'],
            ['Akibat jarak tanam yang terlalu rapat adalah …', ['Penggunaan lahan kurang efisien', 'Tanaman bersaing memperoleh air, unsur hara, dan cahaya', 'Tanaman tumbuh lebih besar', 'Gulma tidak dapat tumbuh'], 'B'],
            ['Sistem larikan atau pagar membantu petani dalam hal …', ['Membuang kelebihan air', 'Mengatur jalur tanam dan jarak antarbaris', 'Mematangkan pupuk kandang', 'Menaikkan pH tanah'], 'B'],
        ];

        foreach ($soal as $i => [$teks, $opsi, $kunci]) {
            $nomor = $i + 1;

            if (count($opsi) < 2 || count($opsi) > 5) {
                throw new \InvalidArgumentException("Soal nomor {$nomor}: jumlah opsi harus 2 sampai 5 (A sampai E).");
            }

            $huruf = array_slice(['A', 'B', 'C', 'D', 'E'], 0, count($opsi));
            $kunci = strtoupper(trim($kunci));

            if (!in_array($kunci, $huruf, true)) {
                throw new \InvalidArgumentException(
                    "Soal nomor {$nomor}: kunci '{$kunci}' tidak ada di pilihan (" . implode(', ', $huruf) . ').'
                );
            }

            Pertanyaan::updateOrCreate(
                ['evaluasi_id' => $evaluasi->id, 'urutan' => $nomor],
                [
                    'kategori' => 'evaluasi',
                    'jenis' => 'pilihan_ganda',
                    'pertanyaan' => $teks,
                    'opsi' => array_combine($huruf, $opsi),
                    'kunci_jawaban' => $kunci,
                    'bobot' => 1,
                ]
            );
        }

        // Jika jumlah soal dikurangi, buang soal lama yang berlebih.
        // Hanya dilakukan selama belum ada siswa yang mengerjakan, agar jawaban siswa tidak ikut terhapus.
        if (!PercobaanEvaluasi::where('evaluasi_id', $evaluasi->id)->exists()) {
            Pertanyaan::where('evaluasi_id', $evaluasi->id)
                ->where('kategori', 'evaluasi')
                ->where('urutan', '>', count($soal))
                ->delete();
        }
    }
}
