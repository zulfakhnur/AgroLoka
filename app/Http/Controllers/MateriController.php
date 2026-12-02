<?php

namespace App\Http\Controllers;

class MateriController extends Controller
{
    private function daftarMateri(): array
    {
        return [
            [
                'slug' => 'pengenalan-pengolahan-tanah',
                'nomor' => '01',
                'judul' => 'Pengenalan Pengolahan Tanah',
                'kategori' => 'Dasar Pertanian',
                'ikon' => '🌱',
                'durasi' => '10 menit',
                'deskripsi' => 'Mengenal pengertian, tujuan, dan pentingnya pengolahan tanah sebelum kegiatan penanaman.',
                'background' => 'pegunungan-sawah',
                'background_judul' => 'Pegunungan dan Persawahan',
                'video' => 'OsY63IvgtYE',
                'video_judul' => 'Pengenalan Pengolahan Tanah',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Memahami pengertian pengolahan tanah.',
                    'Mengetahui tujuan pengolahan tanah.',
                    'Memahami manfaat pengolahan tanah bagi pertumbuhan tanaman.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Selamat Datang di AgroLoka!',
                        'teks' => 'Halo, teman-teman! Selamat datang di AgroLoka. Saya Pak Tani. Hari ini kita akan belajar mengenal pengolahan tanah. Sebelum menanam, kita harus memastikan tanah dalam kondisi yang baik.',
                        'visual' => '🌄',
                        'visual_judul' => 'Mengenal Lingkungan Pertanian',
                        'visual_teks' => 'Lingkungan pertanian yang baik dimulai dari tanah yang sehat dan terawat.',
                        'background' => 'pegunungan-sawah',
                        'poin' => [
                            'Pertanian membutuhkan lahan yang sesuai.',
                            'Tanah menjadi tempat tumbuh dan berkembangnya akar.',
                            'Pengolahan tanah merupakan salah satu tahap persiapan lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Apa Itu Pengolahan Tanah?',
                        'teks' => 'Pengolahan tanah adalah kegiatan mempersiapkan tanah sebelum ditanami. Kegiatan ini dilakukan dengan cara mengolah, menggemburkan, membalik, atau meratakan tanah sesuai kebutuhan tanaman.',
                        'visual' => '🚜',
                        'visual_judul' => 'Proses Pengolahan Tanah',
                        'visual_teks' => 'Petani mengolah tanah menggunakan alat sederhana maupun mesin pertanian.',
                        'background' => 'sawah-hijau',
                        'poin' => [
                            'Menggemburkan tanah.',
                            'Memperbaiki kondisi tanah.',
                            'Mempersiapkan lahan untuk penanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Tujuan Pengolahan Tanah',
                        'teks' => 'Pengolahan tanah bertujuan menciptakan kondisi tanah yang sesuai untuk pertumbuhan tanaman. Tanah yang diolah dengan baik dapat membantu perkembangan akar dan mempermudah kegiatan penanaman.',
                        'visual' => '🌱',
                        'visual_judul' => 'Tanah Siap Ditanami',
                        'visual_teks' => 'Tanah yang sesuai membantu tanaman tumbuh dengan lebih baik.',
                        'background' => 'lahan-tanam',
                        'poin' => [
                            'Memperbaiki struktur tanah.',
                            'Membantu sirkulasi udara di dalam tanah.',
                            'Memudahkan akar berkembang.',
                            'Membantu persiapan penanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Manfaat Pengolahan Tanah',
                        'teks' => 'Selain mempersiapkan lahan, pengolahan tanah juga dapat membantu mengendalikan gulma, mencampurkan sisa tanaman ke dalam tanah, dan memperbaiki kondisi permukaan lahan.',
                        'visual' => '🌾',
                        'visual_judul' => 'Lahan Pertanian Terawat',
                        'visual_teks' => 'Lahan yang dikelola dengan tepat akan lebih siap untuk kegiatan budidaya.',
                        'background' => 'persawahan-hijau',
                        'poin' => [
                            'Mengurangi pertumbuhan gulma tertentu.',
                            'Membantu pencampuran bahan organik.',
                            'Mempermudah pembuatan bedengan atau alur tanam.'
                        ]
                    ]
                ]
            ],

            [
                'slug' => 'sanitasi-dan-syarat-lahan',
                'nomor' => '02',
                'judul' => 'Sanitasi dan Syarat Lahan',
                'kategori' => 'Persiapan Lahan',
                'ikon' => '🧹',
                'durasi' => '10 menit',
                'deskripsi' => 'Mempelajari cara membersihkan lahan dan mengenali kondisi lahan yang sesuai untuk pertanian.',
                'background' => 'lahan-bersih',
                'background_judul' => 'Lahan Pertanian Bersih',
                'video' => 'Ze0fPubP3-o',
                'video_judul' => 'Persiapan dan Pengolahan Lahan',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Memahami pengertian sanitasi lahan.',
                    'Mengetahui kegiatan pembersihan lahan.',
                    'Memahami syarat lahan untuk kegiatan pertanian.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Mengapa Lahan Harus Dibersihkan?',
                        'teks' => 'Sebelum mulai menanam, lahan harus dibersihkan terlebih dahulu. Sampah, batu, ranting, dan gulma yang mengganggu perlu ditangani agar kegiatan pengolahan tanah dapat berjalan dengan baik.',
                        'visual' => '🧹',
                        'visual_judul' => 'Membersihkan Lahan',
                        'visual_teks' => 'Petani membersihkan area tanam dari benda-benda yang mengganggu.',
                        'background' => 'lahan-bersih',
                        'poin' => [
                            'Membersihkan sampah dan benda pengganggu.',
                            'Mengendalikan gulma yang tumbuh.',
                            'Mempersiapkan area untuk pengolahan tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Pengertian Sanitasi Lahan',
                        'teks' => 'Sanitasi lahan merupakan kegiatan menjaga kebersihan lahan dari gulma, sisa tanaman yang sakit, sampah, dan bahan lain yang dapat mengganggu kegiatan budidaya tanaman.',
                        'visual' => '🌿',
                        'visual_judul' => 'Lahan yang Sehat',
                        'visual_teks' => 'Kebersihan lahan membantu mengurangi sumber gangguan bagi tanaman.',
                        'background' => 'kebun-hijau',
                        'poin' => [
                            'Menghilangkan sumber gangguan tanaman.',
                            'Mengurangi tempat berkembangnya organisme pengganggu.',
                            'Menjaga kebersihan lingkungan pertanian.'
                        ]
                    ],
                    [
                        'judul' => 'Syarat Lahan yang Baik',
                        'teks' => 'Lahan pertanian harus disesuaikan dengan jenis tanaman yang akan dibudidayakan. Beberapa hal yang perlu diperhatikan adalah kondisi tanah, ketersediaan air, kemiringan lahan, dan akses menuju lokasi.',
                        'visual' => '🏞️',
                        'visual_judul' => 'Memilih Lahan Pertanian',
                        'visual_teks' => 'Lahan yang baik perlu memiliki kondisi lingkungan yang mendukung tanaman.',
                        'background' => 'pegunungan-sawah',
                        'poin' => [
                            'Memiliki kondisi tanah yang sesuai.',
                            'Memiliki sumber air yang cukup.',
                            'Memperhatikan kondisi drainase.',
                            'Mempertimbangkan kemiringan lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Pentingnya Saluran Drainase',
                        'teks' => 'Drainase merupakan sistem pembuangan atau pengaturan kelebihan air dari lahan. Drainase yang baik membantu mencegah genangan berlebihan yang dapat mengganggu pertumbuhan tanaman.',
                        'visual' => '💧',
                        'visual_judul' => 'Saluran Air Pertanian',
                        'visual_teks' => 'Saluran air membantu mengatur kondisi kelembapan lahan.',
                        'background' => 'saluran-sawah',
                        'poin' => [
                            'Membantu mengatur kelebihan air.',
                            'Mengurangi risiko genangan.',
                            'Menyesuaikan kondisi air dengan kebutuhan tanaman.'
                        ]
                    ]
                ]
            ],

            [
                'slug' => 'sistem-pengolahan-lahan',
                'nomor' => '03',
                'judul' => 'Sistem Pengolahan Lahan',
                'kategori' => 'Teknik Pertanian',
                'ikon' => '🌾',
                'durasi' => '12 menit',
                'deskripsi' => 'Mengenal berbagai sistem pengolahan lahan dan penerapannya dalam kegiatan pertanian.',
                'background' => 'hamparan-persawahan',
                'background_judul' => 'Hamparan Persawahan',
                'video' => 'PBiD3zo1_xc',
                'video_judul' => 'Teknik Pengolahan Lahan',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Mengetahui sistem pengolahan lahan.',
                    'Memahami pengolahan tanah secara konvensional.',
                    'Mengenal sistem pengolahan tanah minimum dan tanpa olah tanah.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Mengenal Sistem Pengolahan Lahan',
                        'teks' => 'Teman-teman, pengolahan lahan dapat dilakukan dengan beberapa sistem. Pemilihan sistem bergantung pada kondisi tanah, jenis tanaman, ketersediaan alat, dan tujuan budidaya.',
                        'visual' => '🌱',
                        'visual_judul' => 'Berbagai Sistem Pertanian',
                        'visual_teks' => 'Setiap lahan dapat membutuhkan metode pengolahan yang berbeda.',
                        'background' => 'hamparan-persawahan',
                        'poin' => [
                            'Sistem pengolahan tanah konvensional.',
                            'Sistem pengolahan tanah minimum.',
                            'Sistem tanpa olah tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Pengolahan Tanah Konvensional',
                        'teks' => 'Pengolahan tanah konvensional dilakukan dengan mengolah tanah secara menyeluruh. Kegiatan ini biasanya meliputi pembajakan dan penggaruan untuk membalik serta menghancurkan bongkahan tanah.',
                        'visual' => '🚜',
                        'visual_judul' => 'Pengolahan Konvensional',
                        'visual_teks' => 'Pembajakan dan penggaruan merupakan contoh kegiatan pengolahan tanah konvensional.',
                        'background' => 'traktor-sawah',
                        'poin' => [
                            'Tanah diolah pada sebagian besar permukaan lahan.',
                            'Dapat menggunakan bajak dan garu.',
                            'Kondisi tanah disiapkan untuk penanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Pengolahan Tanah Minimum',
                        'teks' => 'Pengolahan tanah minimum merupakan sistem yang mengurangi intensitas pengolahan tanah. Tanah hanya diolah pada bagian tertentu yang diperlukan untuk penanaman.',
                        'visual' => '🌿',
                        'visual_judul' => 'Pengolahan Secara Minimum',
                        'visual_teks' => 'Pengolahan dilakukan seperlunya untuk mengurangi gangguan terhadap tanah.',
                        'background' => 'lahan-minimum',
                        'poin' => [
                            'Mengurangi intensitas pengolahan.',
                            'Mengolah bagian lahan yang diperlukan.',
                            'Mempertahankan sebagian kondisi alami tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Sistem Tanpa Olah Tanah',
                        'teks' => 'Sistem tanpa olah tanah atau zero tillage merupakan metode penanaman tanpa melakukan pengolahan tanah secara konvensional. Penanaman dilakukan dengan gangguan tanah seminimal mungkin.',
                        'visual' => '🌱',
                        'visual_judul' => 'Tanpa Olah Tanah',
                        'visual_teks' => 'Sisa tanaman dapat dimanfaatkan sebagai penutup permukaan tanah.',
                        'background' => 'tanpa-olah-tanah',
                        'poin' => [
                            'Tidak melakukan pembajakan menyeluruh.',
                            'Mengurangi gangguan terhadap struktur tanah.',
                            'Dapat memanfaatkan sisa tanaman sebagai mulsa.'
                        ]
                    ]
                ]
            ],

            [
                'slug' => 'syarat-dan-alat-pengolahan-mekanis',
                'nomor' => '04',
                'judul' => 'Syarat Lahan dan Alat Pengolahan Mekanis',
                'kategori' => 'Alat dan Mesin Pertanian',
                'ikon' => '🚜',
                'durasi' => '12 menit',
                'deskripsi' => 'Mengenal persyaratan penggunaan alat mekanis dan berbagai alat pengolahan tanah.',
                'background' => 'traktor-sawah',
                'background_judul' => 'Aktivitas Mesin Pertanian',
                'video' => 'YO_ASXTBsnE',
                'video_judul' => 'Pengenalan Alat Pengolahan Mekanis',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Mengetahui persyaratan lahan untuk alat mekanis.',
                    'Mengenal jenis alat pengolahan tanah.',
                    'Memahami fungsi alat pertanian mekanis.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Mengenal Pengolahan Mekanis',
                        'teks' => 'Pengolahan mekanis adalah kegiatan mengolah tanah dengan bantuan alat atau mesin pertanian. Penggunaan mesin dapat membantu pekerjaan petani menjadi lebih cepat dan efisien.',
                        'visual' => '🚜',
                        'visual_judul' => 'Mesin Pertanian',
                        'visual_teks' => 'Traktor merupakan salah satu mesin yang banyak digunakan dalam pengolahan lahan.',
                        'background' => 'traktor-sawah',
                        'poin' => [
                            'Menggunakan tenaga mesin.',
                            'Membantu mempercepat pekerjaan.',
                            'Memerlukan pengoperasian yang tepat.'
                        ]
                    ],
                    [
                        'judul' => 'Syarat Lahan untuk Alat Mekanis',
                        'teks' => 'Tidak semua lahan dapat langsung menggunakan alat mekanis. Kondisi lahan harus diperhatikan, seperti luas area, kemiringan, kondisi permukaan, daya dukung tanah, serta akses untuk keluar masuk mesin.',
                        'visual' => '🏞️',
                        'visual_judul' => 'Kondisi Lahan',
                        'visual_teks' => 'Lahan perlu diperiksa sebelum mesin pertanian digunakan.',
                        'background' => 'lahan-luas',
                        'poin' => [
                            'Permukaan lahan cukup aman untuk mesin.',
                            'Kemiringan lahan sesuai kemampuan alat.',
                            'Tersedia akses untuk kendaraan pertanian.',
                            'Kondisi tanah mendukung penggunaan mesin.'
                        ]
                    ],
                    [
                        'judul' => 'Traktor sebagai Alat Pengolah Tanah',
                        'teks' => 'Traktor merupakan mesin pertanian yang digunakan untuk menarik atau menggerakkan berbagai alat pengolah tanah. Traktor dapat membantu proses pembajakan dan pekerjaan pertanian lainnya.',
                        'visual' => '🚜',
                        'visual_judul' => 'Traktor Pertanian',
                        'visual_teks' => 'Traktor dapat dipasangkan dengan berbagai implement sesuai kebutuhan pekerjaan.',
                        'background' => 'traktor-persawahan',
                        'poin' => [
                            'Membantu menarik bajak.',
                            'Dapat digunakan bersama alat pertanian lain.',
                            'Tersedia dalam berbagai ukuran dan tenaga.'
                        ]
                    ],
                    [
                        'judul' => 'Jenis Alat Pengolahan Tanah',
                        'teks' => 'Beberapa alat yang digunakan dalam pengolahan tanah adalah bajak singkal, bajak piringan, garu, dan rotary tiller. Setiap alat mempunyai bentuk dan fungsi yang berbeda.',
                        'visual' => '⚙️',
                        'visual_judul' => 'Peralatan Pertanian',
                        'visual_teks' => 'Pemilihan alat harus disesuaikan dengan kondisi tanah dan kebutuhan pengolahan.',
                        'background' => 'alat-pertanian',
                        'poin' => [
                            'Bajak singkal untuk membalik tanah.',
                            'Bajak piringan untuk mengolah tanah dengan piringan.',
                            'Garu untuk menghancurkan dan meratakan bongkahan tanah.',
                            'Rotary tiller untuk mencacah dan menggemburkan tanah.'
                        ]
                    ]
                ]
            ],

            [
                'slug' => 'pola-pengolahan-tanah',
                'nomor' => '05',
                'judul' => 'Pola Pengolahan Tanah',
                'kategori' => 'Teknik Pengolahan',
                'ikon' => '🌾',
                'durasi' => '10 menit',
                'deskripsi' => 'Mempelajari pola pergerakan alat dalam mengolah lahan agar pekerjaan lebih teratur dan efisien.',
                'background' => 'pola-persawahan',
                'background_judul' => 'Pola Hamparan Persawahan',
                'video' => 'oVhxdxctfMc',
                'video_judul' => 'Kegiatan Pengolahan Lahan',
                'video_durasi' => '2 menit 14 detik',
                'tujuan' => [
                    'Memahami pengertian pola pengolahan tanah.',
                    'Mengenal berbagai pola pengolahan tanah.',
                    'Mengetahui manfaat pemilihan pola yang tepat.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Apa Itu Pola Pengolahan Tanah?',
                        'teks' => 'Pola pengolahan tanah merupakan cara atau arah pergerakan alat ketika mengolah suatu lahan. Pola yang tepat membantu pekerjaan menjadi lebih teratur dan mengurangi bagian lahan yang terlewat.',
                        'visual' => '🌾',
                        'visual_judul' => 'Pola Pengolahan Lahan',
                        'visual_teks' => 'Arah pergerakan alat perlu direncanakan sebelum pengolahan dimulai.',
                        'background' => 'pola-persawahan',
                        'poin' => [
                            'Menentukan arah pergerakan alat.',
                            'Mengatur jalur kerja mesin.',
                            'Mengurangi bagian lahan yang tidak terolah.'
                        ]
                    ],
                    [
                        'judul' => 'Pola Bolak-Balik',
                        'teks' => 'Pola bolak-balik dilakukan dengan menggerakkan alat secara bergantian pada jalur yang berdekatan. Alat bergerak menuju satu arah, kemudian kembali melalui jalur berikutnya.',
                        'visual' => '↔️',
                        'visual_judul' => 'Pola Bolak-Balik',
                        'visual_teks' => 'Pergerakan dilakukan secara bergantian untuk mengolah jalur lahan.',
                        'background' => 'pola-bolak-balik',
                        'poin' => [
                            'Pergerakan alat dilakukan secara berurutan.',
                            'Jalur kerja dibuat sejajar.',
                            'Cocok untuk lahan dengan bentuk yang mendukung.'
                        ]
                    ],
                    [
                        'judul' => 'Pola Keliling',
                        'teks' => 'Pola keliling dilakukan dengan mengolah lahan mengikuti bagian tepi atau batas lahan secara bertahap menuju bagian tengah. Pola ini dapat diterapkan sesuai bentuk dan kondisi lahan.',
                        'visual' => '🔄',
                        'visual_judul' => 'Pola Keliling',
                        'visual_teks' => 'Pengolahan dilakukan mengikuti jalur yang mengitari lahan.',
                        'background' => 'pola-keliling',
                        'poin' => [
                            'Dimulai dari bagian tepi lahan.',
                            'Mengikuti jalur mengelilingi lahan.',
                            'Bergerak secara bertahap menuju bagian berikutnya.'
                        ]
                    ],
                    [
                        'judul' => 'Memilih Pola yang Tepat',
                        'teks' => 'Pemilihan pola pengolahan tanah harus mempertimbangkan bentuk lahan, luas lahan, kondisi permukaan, jenis alat, dan arah kemiringan. Perencanaan yang tepat dapat membantu menghemat waktu dan tenaga.',
                        'visual' => '🌄',
                        'visual_judul' => 'Pertanian yang Terencana',
                        'visual_teks' => 'Perencanaan pola kerja membantu petani mengolah lahan secara lebih teratur.',
                        'background' => 'sawah-terencana',
                        'poin' => [
                            'Memperhatikan bentuk dan luas lahan.',
                            'Menyesuaikan pola dengan alat yang digunakan.',
                            'Mempertimbangkan kemiringan lahan.',
                            'Menghindari lintasan yang tidak diperlukan.'
                        ]
                    ],
                    [
                        'judul' => 'Selamat! Kamu Telah Menyelesaikan Materi',
                        'teks' => 'Hebat sekali! Kita sudah mempelajari pengenalan pengolahan tanah, sanitasi lahan, sistem pengolahan, alat mekanis, hingga pola pengolahan tanah. Ingat, pengolahan lahan harus disesuaikan dengan kondisi lingkungan dan kebutuhan tanaman.',
                        'visual' => '🏆',
                        'visual_judul' => 'Petualangan Belajar Selesai',
                        'visual_teks' => 'Terus belajar menjadi petani yang cerdas dan peduli terhadap lingkungan!',
                        'background' => 'panorama-pertanian',
                        'poin' => [
                            'Kenali kondisi lahan sebelum mengolahnya.',
                            'Pilih sistem pengolahan yang sesuai.',
                            'Gunakan alat pertanian dengan tepat.',
                            'Jaga kesuburan dan kelestarian tanah.'
                        ]
                    ]
                ]
            ]
        ];
    }

    public function index()
    {
        $subbabs = $this->daftarMateri();

        return view('materi.index', compact('subbabs'));
    }

    public function show($slug)
    {
        $daftarMateri = $this->daftarMateri();

        $index = collect($daftarMateri)->search(function ($materi) use ($slug) {
            return $materi['slug'] === $slug;
        });

        if ($index === false) {
            abort(404);
        }

        $subbab = $daftarMateri[$index];

        $subbabSebelumnya = $index > 0
            ? $daftarMateri[$index - 1]
            : null;

        $subbabBerikutnya = $index < count($daftarMateri) - 1
            ? $daftarMateri[$index + 1]
            : null;

        return view('materi.show', compact(
            'subbab',
            'subbabSebelumnya',
            'subbabBerikutnya'
        ));
    }
}
