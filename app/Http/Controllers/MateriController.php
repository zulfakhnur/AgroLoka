<?php

namespace App\Http\Controllers;

class MateriController extends Controller
{
    private function daftarMateri(): array
    {
        $materi = [
            [
                'slug' => 'pengenalan-pengolahan-tanah',
                'nomor' => '01',
                'judul' => 'Pengenalan Pengolahan Tanah',
                'kategori' => 'Dasar Pembelajaran',
                'ikon' => '🌱',
                'durasi' => '10 menit',
                'deskripsi' => 'Kenali tanah, komponen penyusunnya, dan alasan tanah perlu diolah sebelum ditanami.',
                'video' => 'https://www.youtube.com/watch?v=OsY63IvgtYE',
                'video_judul' => 'Pengenalan Persiapan dan Pengolahan Lahan',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Menjelaskan pengertian pengolahan tanah.',
                    'Mengenali komponen penyusun tanah.',
                    'Memahami manfaat pengolahan tanah bagi tanaman sayuran.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Selamat datang di AgroLoka!',
                        'teks' => 'Halo, teman-teman! Selamat datang di AgroLoka. Saya Pak Tani, dan hari ini kita akan belajar tentang pengolahan tanah. Sebelum menanam sayuran, kita harus mengenal tanah terlebih dahulu. Yuk, mulai petualangan belajar kita!',
                        'visual' => '🌾',
                        'visual_judul' => 'Belajar bersama Pak Tani',
                        'visual_teks' => 'Tanah yang baik menjadi awal pertumbuhan tanaman yang sehat.',
                        'poin' => [
                            'Tanah merupakan tempat tumbuh dan berkembangnya tanaman.',
                            'Kondisi tanah memengaruhi pertumbuhan akar dan penyerapan unsur hara.',
                            'Pengolahan tanah perlu dilakukan sesuai kebutuhan tanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Apa itu tanah?',
                        'teks' => 'Tanah bukan hanya kumpulan debu atau pasir, teman-teman. Tanah merupakan bagian penting dari lingkungan yang menjadi tempat hidup berbagai organisme dan tempat tumbuh tanaman. Di dalam tanah terdapat bahan organik, mineral, air, udara, serta makhluk hidup berukuran kecil.',
                        'visual' => '🪱',
                        'visual_judul' => 'Kehidupan di dalam tanah',
                        'visual_teks' => 'Cacing tanah dan mikroorganisme membantu menjaga kehidupan tanah.',
                        'poin' => [
                            'Tanah menjadi tempat tumbuh akar tanaman.',
                            'Tanah menyimpan air dan menyediakan unsur hara.',
                            'Organisme tanah membantu proses penguraian bahan organik.'
                        ]
                    ],
                    [
                        'judul' => 'Komponen penyusun tanah',
                        'teks' => 'Secara sederhana, tanah tersusun dari bahan organik dan bahan anorganik. Bahan organik berasal dari sisa tumbuhan, hewan, dan organisme yang mengalami penguraian. Sementara itu, bahan anorganik berasal dari mineral dan batuan yang telah mengalami pelapukan.',
                        'visual' => '🪨',
                        'visual_judul' => 'Dua kelompok komponen tanah',
                        'visual_teks' => 'Bahan organik dan mineral bekerja bersama membentuk lingkungan tumbuh tanaman.',
                        'poin' => [
                            'Bahan organik: sisa daun, akar, hewan, dan organisme.',
                            'Bahan anorganik: pasir, debu, liat, dan mineral.',
                            'Air dan udara juga mengisi ruang di antara partikel tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Mengapa tanah perlu diolah?',
                        'teks' => 'Tanah yang terlalu padat dapat menghambat perkembangan akar. Dengan pengolahan yang tepat, tanah menjadi lebih gembur, sisa tanaman dapat dibersihkan, dan lahan lebih siap ditanami. Namun, pengolahan tidak boleh berlebihan karena organisme di dalam tanah juga perlu kita jaga.',
                        'visual' => '🚜',
                        'visual_judul' => 'Tanah siap ditanami',
                        'visual_teks' => 'Pengolahan membantu memperbaiki kondisi fisik tanah sesuai kebutuhan tanaman.',
                        'poin' => [
                            'Membantu menggemburkan tanah.',
                            'Memudahkan akar menembus tanah.',
                            'Membantu mencampurkan bahan organik ke dalam tanah.',
                            'Mempersiapkan lahan untuk proses penanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Rangkuman pembelajaran',
                        'teks' => 'Bagus sekali, teman-teman! Sekarang kalian sudah mengenal tanah dan pentingnya pengolahan tanah. Ingat, tanah yang sehat bukan hanya tanah yang gembur, tetapi juga tanah yang memiliki unsur hara, air, udara, dan organisme yang seimbang.',
                        'visual' => '🌿',
                        'visual_judul' => 'Ingat pesan Pak Tani',
                        'visual_teks' => 'Rawat tanah dengan baik karena tanah yang sehat mendukung tanaman yang sehat.',
                        'poin' => [
                            'Tanah merupakan tempat tumbuh tanaman.',
                            'Tanah memiliki komponen organik dan anorganik.',
                            'Pengolahan tanah bertujuan menyiapkan kondisi lahan.',
                            'Keseimbangan ekosistem tanah tetap harus dijaga.'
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
                'durasi' => '15 menit',
                'deskripsi' => 'Pelajari cara membersihkan lahan dari sumber gangguan dan mengenali kondisi lahan yang sesuai untuk sayuran.',
                'video' => 'https://www.youtube.com/watch?v=Ze0fPubP3-o',
                'video_judul' => 'Persiapan Lahan agar Tanaman Tumbuh Optimal',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Menjelaskan tujuan sanitasi lahan.',
                    'Membedakan sampah organik dan anorganik.',
                    'Menjelaskan syarat lahan untuk tanaman sayuran.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Mengapa lahan harus dibersihkan?',
                        'teks' => 'Sebelum menanam, kita perlu memastikan lahan dalam keadaan bersih dan aman. Kegiatan ini disebut sanitasi lahan. Sanitasi dilakukan untuk mengurangi sumber gangguan seperti gulma, sisa tanaman yang sakit, sampah, dan organisme penyebab penyakit.',
                        'visual' => '🧹',
                        'visual_judul' => 'Sanitasi lahan',
                        'visual_teks' => 'Lahan yang bersih membantu mengurangi sumber gangguan bagi tanaman.',
                        'poin' => [
                            'Sanitasi merupakan kegiatan membersihkan lingkungan lahan.',
                            'Sumber gangguan perlu dikenali sebelum dibersihkan.',
                            'Sanitasi membantu mengurangi risiko serangan hama dan penyakit.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenali sumber pencemar',
                        'teks' => 'Ada sumber gangguan yang berasal dari organisme dan ada yang berasal dari benda atau limbah. Organisme penyebab penyakit dapat berupa nematoda, bakteri, dan jamur. Sementara itu, sampah dapat berasal dari kegiatan rumah tangga, pertanian, perdagangan, maupun industri.',
                        'visual' => '🦠',
                        'visual_judul' => 'Sumber gangguan lahan',
                        'visual_teks' => 'Kenali sumber gangguan agar penanganannya tepat.',
                        'poin' => [
                            'Sumber biologis: nematoda, bakteri, dan jamur patogen.',
                            'Sumber nonbiologis: sampah dan benda yang tidak diperlukan.',
                            'Limbah khusus seperti baterai dan bahan kimia perlu penanganan khusus.'
                        ]
                    ],
                    [
                        'judul' => 'Sampah organik dan anorganik',
                        'teks' => 'Teman-teman, sampah organik berasal dari bahan makhluk hidup, misalnya daun, sisa sayuran, kulit buah, dan sisa tanaman. Sampah ini dapat terurai secara alami. Sampah anorganik seperti plastik, kaleng, dan botol umumnya membutuhkan waktu sangat lama untuk terurai.',
                        'visual' => '♻️',
                        'visual_judul' => 'Pisahkan jenis sampah',
                        'visual_teks' => 'Sampah organik dan anorganik membutuhkan cara pengelolaan yang berbeda.',
                        'poin' => [
                            'Organik: daun, sisa sayuran, dan kulit buah.',
                            'Anorganik: plastik, botol, kaleng, dan aluminium.',
                            'Sampah anorganik tidak boleh dibiarkan mencemari lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Alat untuk sanitasi lahan',
                        'teks' => 'Untuk membersihkan lahan, kita dapat menggunakan cangkul, kored, sekop, garpu tanah, sabit, parang, pisau, ember, dan karung. Setiap alat memiliki fungsi berbeda. Misalnya, kored untuk membersihkan gulma, sedangkan sekop membantu mengumpulkan sampah.',
                        'visual' => '🪓',
                        'visual_judul' => 'Peralatan sanitasi',
                        'visual_teks' => 'Gunakan alat sesuai jenis pekerjaan dan tetap utamakan keselamatan.',
                        'poin' => [
                            'Cangkul: membantu membersihkan dan menggali tanah.',
                            'Kored: membersihkan gulma.',
                            'Sekop: mengumpulkan sampah dan sisa tanaman.',
                            'Garpu tanah: menarik sisa tanaman.',
                            'Sabit atau parang: memotong bagian tanaman.',
                            'Ember dan karung: menampung hasil pembersihan.'
                        ]
                    ],
                    [
                        'judul' => 'Menangani sisa tanaman dan gulma',
                        'teks' => 'Setelah panen, jangan langsung meninggalkan sisa tanaman di lahan. Sisa tanaman yang terserang penyakit dapat menjadi tempat bertahan hidup organisme penyebab penyakit. Tanaman yang sakit perlu dibuang dengan tepat, sedangkan gulma dibersihkan karena dapat menjadi tempat hidup hama.',
                        'visual' => '🌱',
                        'visual_judul' => 'Lahan bebas gulma',
                        'visual_teks' => 'Bersihkan gulma dan sisa tanaman yang menjadi sumber gangguan.',
                        'poin' => [
                            'Singkirkan sisa tanaman setelah panen.',
                            'Buang bagian tanaman yang terserang penyakit.',
                            'Bersihkan gulma di sekitar bedengan.',
                            'Pangkas bagian tanaman yang tidak produktif jika diperlukan.'
                        ]
                    ],
                    [
                        'judul' => 'Syarat lahan tanaman sayuran',
                        'teks' => 'Lahan untuk sayuran daun sebaiknya memiliki tanah yang gembur, subur, kaya humus, dan memiliki drainase yang baik. Derajat keasaman atau pH tanah umumnya berada pada kisaran 6 sampai 7. Lahan juga perlu mendapatkan sinar matahari yang cukup dan bebas dari batu serta gulma.',
                        'visual' => '☀️',
                        'visual_judul' => 'Lahan yang sesuai',
                        'visual_teks' => 'Tanah gembur, subur, tidak tergenang, dan memperoleh cahaya matahari.',
                        'poin' => [
                            'Tanah gembur dan kaya bahan organik.',
                            'Drainase baik sehingga air tidak menggenang.',
                            'pH tanah sekitar 6–7 untuk banyak sayuran daun.',
                            'Kedalaman pengolahan umumnya sekitar 20–40 cm.',
                            'Lahan memperoleh sinar matahari yang cukup.'
                        ]
                    ],
                    [
                        'judul' => 'Rangkuman pembelajaran',
                        'teks' => 'Hebat! Kalian sudah belajar sanitasi dan syarat lahan. Ingat, lahan yang siap tanam harus bersih dari sumber gangguan dan memiliki kondisi tanah yang sesuai. Jangan lupa mengelola sampah dengan benar agar lingkungan pertanian tetap terjaga.',
                        'visual' => '🌻',
                        'visual_judul' => 'Lahan bersih, tanaman sehat',
                        'visual_teks' => 'Sanitasi yang baik merupakan langkah awal budidaya sayuran.',
                        'poin' => [
                            'Sanitasi mengurangi sumber gangguan pada lahan.',
                            'Sampah organik dan anorganik perlu dikelola dengan tepat.',
                            'Gulma dan sisa tanaman sakit perlu ditangani.',
                            'Tanah harus subur, gembur, dan memiliki drainase baik.'
                        ]
                    ]
                ]
            ],
            [
                'slug' => 'sistem-pengolahan-lahan',
                'nomor' => '03',
                'judul' => 'Sistem Pengolahan Lahan',
                'kategori' => 'Teknik Pengolahan',
                'ikon' => '🚜',
                'durasi' => '12 menit',
                'deskripsi' => 'Kenali sistem bedengan dan sistem larikan atau pagar dalam menyiapkan lahan budidaya.',
                'video' => 'https://www.youtube.com/watch?v=PBiD3zo1_xc',
                'video_judul' => 'Pembuatan Guludan dan Bedengan dengan Rotary',
                'video_durasi' => 'Video praktik',
                'tujuan' => [
                    'Mengenali sistem bedengan.',
                    'Menjelaskan sistem larikan atau pagar.',
                    'Memahami penggunaan pupuk kandang dalam persiapan lahan.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Memilih sistem pengolahan',
                        'teks' => 'Setelah lahan dibersihkan, kita perlu menentukan bentuk lahan yang akan digunakan. Sistem pengolahan disesuaikan dengan jenis tanaman, kondisi lahan, dan cara penanaman. Dua contoh sistem yang dapat kita pelajari adalah sistem bedengan dan sistem larikan atau pagar.',
                        'visual' => '🌱',
                        'visual_judul' => 'Dua sistem pengolahan',
                        'visual_teks' => 'Bentuk lahan disesuaikan dengan kebutuhan tanaman.',
                        'poin' => [
                            'Sistem bedengan atau petakan.',
                            'Sistem larikan atau pagar.',
                            'Pemilihan sistem mempertimbangkan jenis tanaman dan kondisi lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Sistem bedengan',
                        'teks' => 'Sistem bedengan dilakukan dengan membentuk tanah menjadi petakan atau guludan memanjang. Tanah diolah hingga gembur, kemudian dibentuk menjadi bedengan. Sistem ini membantu mengatur area tanam dan saluran pembuangan air.',
                        'visual' => '🟫',
                        'visual_judul' => 'Bentuk bedengan',
                        'visual_teks' => 'Bedengan dibuat memanjang dengan saluran di antara bedengan.',
                        'poin' => [
                            'Tanah dicangkul atau dibajak hingga gembur.',
                            'Lebar bedengan sekitar 100–120 cm.',
                            'Tinggi bedengan sekitar 30 cm.',
                            'Jarak antarbedengan sekitar 30–40 cm.',
                            'Panjang bedengan dapat disesuaikan, dengan contoh maksimal sekitar 12 m.'
                        ]
                    ],
                    [
                        'judul' => 'Pemberian pupuk kandang',
                        'teks' => 'Pupuk kandang dapat ditambahkan untuk meningkatkan kandungan bahan organik tanah. Pada contoh pengolahan lahan untuk tanaman katuk, pupuk kandang digunakan sekitar 20 ton per hektare. Pupuk kemudian dicampurkan dengan tanah dan diratakan.',
                        'visual' => '🪴',
                        'visual_judul' => 'Menambahkan bahan organik',
                        'visual_teks' => 'Pupuk kandang membantu memperbaiki kesuburan dan struktur tanah.',
                        'poin' => [
                            'Gunakan pupuk kandang yang telah matang.',
                            'Campurkan pupuk dengan tanah secara merata.',
                            'Dosis disesuaikan dengan tanaman dan kondisi tanah.',
                            'Contoh pada sistem bedengan katuk: sekitar 20 ton per hektare.'
                        ]
                    ],
                    [
                        'judul' => 'Sistem larikan atau pagar',
                        'teks' => 'Berbeda dengan sistem bedengan, pada sistem larikan pengolahan tanah dilakukan terutama pada bagian jalur yang akan ditanami. Tanah pada jalur tersebut digemburkan dan dibentuk menjadi larikan. Lebar larikan pada contoh budidaya katuk sekitar 30–40 cm dengan tinggi sekitar 30 cm.',
                        'visual' => '〰️',
                        'visual_judul' => 'Bentuk larikan',
                        'visual_teks' => 'Pengolahan difokuskan pada jalur tempat tanaman akan tumbuh.',
                        'poin' => [
                            'Tanah diolah pada jalur yang akan ditanami.',
                            'Lebar larikan sekitar 30–40 cm.',
                            'Tinggi larikan sekitar 30 cm.',
                            'Panjang larikan disesuaikan dengan ukuran lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Menyesuaikan jarak tanam',
                        'teks' => 'Jarak tanam tidak boleh ditentukan sembarangan karena setiap tanaman membutuhkan ruang tumbuh yang berbeda. Contohnya, pada budidaya katuk dapat digunakan jarak tanam sekitar 20 × 20 cm. Untuk menghitung kebutuhan ruang setiap titik tanam, ubah satuan sentimeter menjadi meter, sehingga 20 cm = 0,2 m. Luas yang dibutuhkan satu titik tanam adalah 0,2 m × 0,2 m = 0,04 m². Jika luas lahan yang tersedia 100 m² dan seluruh permukaan dapat ditanami, perkiraan jumlah titik tanam adalah 100 m² ÷ 0,04 m² = 2.500 titik tanam. Angka tersebut merupakan perhitungan teoritis; jumlah sebenarnya perlu dikurangi dengan memperhitungkan saluran air, jalan antarbedengan, batas lahan, dan ruang pemeliharaan. Jarak tanam untuk tanaman lain tetap harus disesuaikan dengan jenis tanaman, varietas, serta sistem penanamannya.',
                        'visual' => '📏',
                        'visual_judul' => 'Atur jarak tanaman',
                        'visual_teks' => 'Jarak tanam memberi ruang bagi tanaman untuk tumbuh dan berkembang.',
                        'poin' => [
                            'Jarak tanam disesuaikan dengan jenis sayuran.',
                            'Contoh jarak katuk: 20 × 20 cm atau 0,2 m × 0,2 m.',
                            'Luas untuk satu titik tanam: 0,2 m × 0,2 m = 0,04 m².',
                            'Lahan 100 m² secara teoritis menampung 100 ÷ 0,04 = 2.500 titik tanam.',
                            'Jumlah nyata dikurangi luas saluran, jalan, batas lahan, dan ruang pemeliharaan.'
                        ]
                    ],
                    [
                        'judul' => 'Rangkuman pembelajaran',
                        'teks' => 'Sekarang kalian sudah mengenal dua sistem pengolahan lahan. Sistem bedengan membentuk petakan memanjang, sedangkan sistem larikan mengolah jalur tertentu untuk tempat penanaman. Keduanya harus disesuaikan dengan kebutuhan tanaman dan kondisi lahan.',
                        'visual' => '🌿',
                        'visual_judul' => 'Pilih sistem yang sesuai',
                        'visual_teks' => 'Pengolahan lahan yang tepat membantu kegiatan budidaya berjalan lebih baik.',
                        'poin' => [
                            'Sistem bedengan membentuk petakan atau guludan.',
                            'Sistem larikan mengolah jalur tanam.',
                            'Pupuk organik dapat ditambahkan sesuai kebutuhan.',
                            'Jarak tanam perlu disesuaikan dengan jenis tanaman.'
                        ]
                    ]
                ]
            ],
            [
                'slug' => 'syarat-dan-alat-pengolahan-mekanis',
                'nomor' => '04',
                'judul' => 'Syarat Lahan dan Alat Pengolahan Mekanis',
                'kategori' => 'Alat dan Mesin Pertanian',
                'ikon' => '⚙️',
                'durasi' => '15 menit',
                'deskripsi' => 'Pelajari kondisi lahan sebelum menggunakan traktor serta alat-alat untuk mengolah tanah.',
                'video' => 'https://www.youtube.com/watch?v=YO_ASXTBsnE',
                'video_judul' => 'Praktik Pengolahan Tanah Menggunakan Mesin',
                'video_durasi' => 'Video praktik',
                'tujuan' => [
                    'Mengidentifikasi kondisi lahan untuk pengolahan mekanis.',
                    'Mengenali pengaruh topografi, vegetasi, batu, dan air tanah.',
                    'Membedakan alat pengolahan pertama dan kedua.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Apa itu pengolahan mekanis?',
                        'teks' => 'Pengolahan tanah secara mekanis menggunakan bantuan mesin atau alat bermotor, misalnya traktor. Cara ini dapat membantu pekerjaan pada lahan yang sesuai. Namun, sebelum menggunakan mesin, kita harus memeriksa kondisi lahan agar pekerjaan aman dan hasilnya baik.',
                        'visual' => '🚜',
                        'visual_judul' => 'Pengolahan dengan traktor',
                        'visual_teks' => 'Mesin pertanian membantu mengolah tanah dengan lebih efisien pada kondisi yang sesuai.',
                        'poin' => [
                            'Pengolahan mekanis menggunakan bantuan mesin.',
                            'Kondisi lahan harus diperiksa sebelum mesin digunakan.',
                            'Keselamatan operator dan kondisi tanah harus diperhatikan.'
                        ]
                    ],
                    [
                        'judul' => 'Memeriksa kemiringan lahan',
                        'teks' => 'Kondisi permukaan lahan atau topografi memengaruhi penggunaan traktor. Lahan yang terlalu miring atau bergelombang dapat meningkatkan risiko mesin terguling dan mengganggu hasil pekerjaan. Pada lahan miring, terasering dapat menjadi salah satu upaya penyesuaian lahan.',
                        'visual' => '⛰️',
                        'visual_judul' => 'Perhatikan topografi',
                        'visual_teks' => 'Kemiringan lahan perlu diperhitungkan sebelum menggunakan traktor.',
                        'poin' => [
                            'Lahan terlalu miring berisiko bagi pengoperasian traktor.',
                            'Hand tractor memiliki keterbatasan pada kemiringan lahan.',
                            'Lahan bergelombang perlu penanganan yang sesuai.',
                            'Akses jalan dan jembatan juga perlu diperhatikan.'
                        ]
                    ],
                    [
                        'judul' => 'Membersihkan vegetasi dan batu',
                        'teks' => 'Batang tanaman yang besar, akar yang kuat, dan sisa vegetasi dapat menghambat alat pengolah tanah. Batang yang lentur dapat melilit bagian mesin, sedangkan batu besar dapat merusak mata bajak atau pisau rotary. Karena itu, vegetasi pengganggu dan batu besar perlu disingkirkan.',
                        'visual' => '🪨',
                        'visual_judul' => 'Bersihkan penghalang',
                        'visual_teks' => 'Pastikan jalur kerja mesin tidak terganggu oleh batu besar dan sisa tanaman.',
                        'poin' => [
                            'Potong atau singkirkan vegetasi yang mengganggu.',
                            'Akar kuat dapat menghambat proses pengolahan.',
                            'Batu besar dapat merusak bagian alat.',
                            'Gunakan alat yang sesuai untuk mengangkat batu.'
                        ]
                    ],
                    [
                        'judul' => 'Memeriksa kadar air tanah',
                        'teks' => 'Kadar air tanah sangat memengaruhi hasil pengolahan. Tanah yang terlalu kering menjadi keras dan sulit diolah. Tanah yang cukup lembap dan remah umumnya lebih sesuai untuk pengolahan tanah kering. Sebaliknya, tanah yang terlalu basah dapat melekat pada alat dan roda mesin.',
                        'visual' => '💧',
                        'visual_judul' => 'Kondisi kelembapan tanah',
                        'visual_teks' => 'Kondisi air tanah harus sesuai dengan jenis pengolahan yang dilakukan.',
                        'poin' => [
                            'Terlalu kering: tanah keras dan membutuhkan tenaga besar.',
                            'Cukup lembap: tanah remah dan tidak terlalu melekat.',
                            'Terlalu basah: tanah melekat pada alat dan roda.',
                            'Sangat basah atau berlumpur dapat sesuai untuk pengolahan tanah basah tertentu.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenal alat pengolahan pertama',
                        'teks' => 'Alat pengolahan tanah pertama atau primer digunakan untuk memecah dan membalik tanah pada tahap awal. Contohnya adalah bajak. Bajak membantu membuka tanah yang masih padat sehingga tahap pengolahan berikutnya dapat dilakukan.',
                        'visual' => '🔧',
                        'visual_judul' => 'Bajak sebagai alat primer',
                        'visual_teks' => 'Bajak digunakan pada tahap awal untuk membuka dan membalik tanah.',
                        'poin' => [
                            'Bajak termasuk alat pengolahan tanah primer.',
                            'Digunakan untuk membuka dan membalik tanah.',
                            'Jenis bajak dipilih sesuai kondisi lahan dan kebutuhan.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenal alat pengolahan kedua',
                        'teks' => 'Setelah pengolahan pertama, tanah biasanya masih memiliki bongkahan. Alat pengolahan kedua atau sekunder digunakan untuk menghancurkan bongkahan dan meratakan tanah. Salah satu contohnya adalah garu. Alat pendukung lain seperti cangkul, kored, sabit, dan rollmeter juga berguna dalam pekerjaan di lahan.',
                        'visual' => '🛠️',
                        'visual_judul' => 'Garu sebagai alat sekunder',
                        'visual_teks' => 'Garu membantu menghaluskan dan meratakan tanah setelah pembajakan.',
                        'poin' => [
                            'Garu termasuk alat pengolahan tanah sekunder.',
                            'Digunakan untuk menghancurkan bongkahan dan meratakan tanah.',
                            'Rollmeter membantu mengukur lahan dan bedengan.',
                            'Cangkul, kored, sabit, dan garpu tanah menjadi alat pendukung.'
                        ]
                    ],
                    [
                        'judul' => 'Menjaga organisme tanah',
                        'teks' => 'Pak Tani punya pesan penting. Di dalam tanah terdapat organisme yang bermanfaat, seperti cacing dan mikroorganisme. Penggunaan mesin secara berlebihan dapat memadatkan tanah dan mengganggu kehidupan organisme tersebut. Karena itu, pengolahan tanah sebaiknya dilakukan sesuai kebutuhan dan tidak berlebihan.',
                        'visual' => '🪱',
                        'visual_judul' => 'Lindungi kehidupan tanah',
                        'visual_teks' => 'Tanah bukan benda mati. Ada kehidupan yang harus kita jaga.',
                        'poin' => [
                            'Pengolahan berlebihan dapat memadatkan tanah.',
                            'Organisme tanah membantu menjaga kesuburan.',
                            'Penggunaan mesin perlu disesuaikan dengan kebutuhan.',
                            'Pengolahan minimum dapat dipertimbangkan pada kondisi yang sesuai.'
                        ]
                    ],
                    [
                        'judul' => 'Rangkuman pembelajaran',
                        'teks' => 'Bagus! Sebelum mengolah tanah dengan mesin, periksa kemiringan lahan, vegetasi, batu, dan kadar air tanah. Kenali juga perbedaan alat primer dan sekunder. Gunakan mesin secara bijak agar pekerjaan efektif sekaligus menjaga kehidupan di dalam tanah.',
                        'visual' => '🌳',
                        'visual_judul' => 'Mesin tepat, tanah tetap sehat',
                        'visual_teks' => 'Pengolahan mekanis harus memperhatikan keselamatan dan kelestarian tanah.',
                        'poin' => [
                            'Periksa topografi, vegetasi, batu, dan kadar air tanah.',
                            'Bajak merupakan contoh alat primer.',
                            'Garu merupakan contoh alat sekunder.',
                            'Jaga organisme tanah dengan menghindari pengolahan berlebihan.'
                        ]
                    ]
                ]
            ],
            [
                'slug' => 'pola-pengolahan-tanah',
                'nomor' => '05',
                'judul' => 'Pola Pengolahan Tanah',
                'kategori' => 'Teknik dan Efisiensi',
                'ikon' => '🧭',
                'durasi' => '10 menit',
                'deskripsi' => 'Pahami pola kerja pengolahan tanah agar pekerjaan lebih teratur, efektif, dan efisien.',
                'video' => 'https://www.youtube.com/watch?v=oVhxdxctfMc',
                'video_judul' => 'Kegiatan Pengolahan Lahan',
                'video_durasi' => '2 menit 14 detik',
                'tujuan' => [
                    'Menjelaskan pengertian pola pengolahan tanah.',
                    'Mengenali beberapa pola pengolahan tanah.',
                    'Memahami pentingnya efisiensi dan keseragaman hasil.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Apa itu pola pengolahan tanah?',
                        'teks' => 'Ketika mengolah lahan menggunakan bajak atau garu, kita perlu menentukan arah dan urutan jalannya alat. Susunan arah kerja tersebut disebut pola pengolahan tanah. Pola yang tepat membantu pekerjaan menjadi teratur dan mengurangi bagian lahan yang terlewat.',
                        'visual' => '🧭',
                        'visual_judul' => 'Menentukan arah kerja',
                        'visual_teks' => 'Pola membantu mengatur perjalanan alat selama mengolah lahan.',
                        'poin' => [
                            'Pola pengolahan mengatur arah dan urutan kerja alat.',
                            'Pola harus disesuaikan dengan bentuk dan ukuran lahan.',
                            'Tujuannya menghasilkan pengolahan yang teratur.'
                        ]
                    ],
                    [
                        'judul' => 'Mengapa pola pengolahan penting?',
                        'teks' => 'Setiap kali alat harus berbelok atau diangkat, ada waktu yang digunakan tetapi alat tidak sedang mengolah tanah. Jika arah kerja tidak direncanakan, waktu dapat terbuang dan ada bagian lahan yang diolah berulang. Pola yang tepat membantu mengurangi waktu tidak produktif.',
                        'visual' => '⏱️',
                        'visual_judul' => 'Menghemat waktu kerja',
                        'visual_teks' => 'Perencanaan arah kerja membuat penggunaan alat lebih efisien.',
                        'poin' => [
                            'Mengurangi waktu untuk berbelok.',
                            'Mengurangi bagian lahan yang terlewat.',
                            'Menghindari pengolahan berulang yang tidak diperlukan.',
                            'Membantu menghasilkan permukaan tanah yang lebih seragam.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenal beberapa pola',
                        'teks' => 'Ada beberapa pola yang dapat digunakan dalam pengolahan tanah, antara lain pola spiral, pola tepi, pola tengah, dan pola alfa. Pemilihan pola bergantung pada bentuk lahan, alat yang digunakan, dan kondisi pekerjaan.',
                        'visual' => '🔄',
                        'visual_judul' => 'Jenis pola pengolahan',
                        'visual_teks' => 'Spiral, tepi, tengah, dan alfa merupakan contoh pola kerja pengolahan tanah.',
                        'poin' => [
                            'Pola spiral.',
                            'Pola tepi.',
                            'Pola tengah.',
                            'Pola alfa.'
                        ]
                    ],
                    [
                        'judul' => 'Pola spiral',
                        'teks' => 'Pola spiral merupakan salah satu pola yang sering digunakan. Pengolahan dilakukan dengan mengikuti jalur yang membentuk putaran atau spiral. Dengan perencanaan yang tepat, alat dapat terus bekerja mengikuti jalur tanpa terlalu sering diangkat.',
                        'visual' => '🌀',
                        'visual_judul' => 'Pola spiral',
                        'visual_teks' => 'Jalur pengolahan mengikuti bentuk putaran menuju bagian lahan berikutnya.',
                        'poin' => [
                            'Pekerjaan dilakukan mengikuti jalur berputar.',
                            'Dapat mengurangi frekuensi mengangkat alat.',
                            'Membantu menjaga pekerjaan tetap berlanjut.',
                            'Tetap perlu disesuaikan dengan bentuk lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Efektif dan efisien',
                        'teks' => 'Pola pengolahan yang baik harus efektif dan efisien. Efektif berarti hasil pengolahan sesuai tujuan dan merata. Efisien berarti pekerjaan menggunakan waktu, tenaga, dan sumber daya dengan baik. Tanah dari alur yang satu juga perlu diatur agar dapat mengisi alur sebelumnya sesuai arah pembajakan.',
                        'visual' => '✅',
                        'visual_judul' => 'Hasil pengolahan yang baik',
                        'visual_teks' => 'Lahan diolah secara merata dengan penggunaan waktu dan tenaga yang tepat.',
                        'poin' => [
                            'Efektif: hasil pengolahan sesuai tujuan dan merata.',
                            'Efisien: mengurangi waktu dan tenaga yang terbuang.',
                            'Arah pembajakan perlu direncanakan.',
                            'Hindari bagian lahan yang terlewat atau diolah berulang.'
                        ]
                    ],
                    [
                        'judul' => 'Rangkuman pembelajaran',
                        'teks' => 'Luar biasa! Kita sudah menyelesaikan materi pengolahan tanah. Mulai dari mengenal tanah, membersihkan lahan, memilih sistem pengolahan, mengenal alat, sampai menentukan pola kerja. Ingat, pengolahan tanah yang baik bukan hanya menghasilkan lahan siap tanam, tetapi juga menjaga kesuburan tanah untuk masa depan.',
                        'visual' => '🌻',
                        'visual_judul' => 'Petualangan belajar selesai!',
                        'visual_teks' => 'Terus belajar dan terapkan pengolahan tanah yang tepat serta bertanggung jawab.',
                        'poin' => [
                            'Pola pengolahan mengatur arah kerja alat.',
                            'Pola yang tepat menghemat waktu dan tenaga.',
                            'Hasil pengolahan harus merata.',
                            'Kesuburan dan kehidupan tanah harus tetap dijaga.'
                        ]
                    ]
                ]
            ]
        ];

        $pengayaan = [
            'pengenalan-pengolahan-tanah' => [
                'judul' => 'Memahami tanah sebagai tempat hidup',
                'paragraf' => [
                    'Tanah terbentuk melalui proses alam yang berlangsung sangat lama. Batuan mengalami pelapukan karena perubahan suhu, air, angin, dan aktivitas organisme. Dalam proses tersebut, bahan organik dari sisa makhluk hidup bercampur dengan mineral sehingga terbentuk tanah dengan karakteristik yang berbeda-beda.',
                    'Setiap jenis tanah memiliki kemampuan yang berbeda dalam menyimpan air, menyediakan udara, dan mendukung perkembangan akar. Tanah berpasir cenderung lebih cepat meloloskan air, sedangkan tanah liat dapat menahan air lebih lama. Tanah yang baik untuk budidaya umumnya memiliki keseimbangan antara fraksi pasir, debu, dan liat.',
                    'Pengolahan tanah bukan sekadar membalik atau menggemburkan tanah. Kegiatan ini perlu mempertimbangkan kondisi tanah, jenis tanaman, ketersediaan air, serta keberadaan organisme yang bermanfaat. Pengolahan yang terlalu sering atau terlalu dalam dapat merusak struktur tanah dan mempercepat kehilangan bahan organik.'
                ],
                'catatan' => 'Amati kondisi tanah sebelum mengolahnya. Remas segenggam tanah yang sedikit lembap: tanah yang membentuk gumpalan tetapi mudah diremahkan sering menunjukkan kondisi struktur yang cukup baik.'
            ],
            'sanitasi-dan-syarat-lahan' => [
                'judul' => 'Membangun kebiasaan sanitasi lahan',
                'paragraf' => [
                    'Sanitasi lahan sebaiknya dilakukan secara terencana, bukan hanya membersihkan lahan sesaat sebelum penanaman. Pemeriksaan dapat dimulai dengan mengamati gulma, sisa tanaman, sampah, genangan air, serta tanda-tanda serangan hama dan penyakit. Hasil pemeriksaan membantu menentukan bagian lahan yang perlu ditangani lebih dahulu.',
                    'Sampah organik yang sehat dapat dimanfaatkan sebagai bahan kompos setelah melalui pengelolaan yang tepat. Namun, sisa tanaman yang terserang penyakit tidak boleh langsung dicampurkan ke kompos biasa karena dapat menjadi sumber penyebaran organisme penyebab penyakit. Sampah anorganik perlu dipilah dan dibawa ke tempat pengelolaan yang sesuai.',
                    'Kesesuaian lahan juga dipengaruhi oleh sumber air, drainase, intensitas cahaya matahari, kemiringan, dan riwayat penggunaan lahan. Sebelum menanam, periksa apakah air dapat mengalir dengan baik dan apakah lokasi aman dari pencemaran. Kebutuhan setiap jenis sayuran dapat berbeda sehingga kondisi lahan perlu disesuaikan dengan tanaman yang akan dibudidayakan.'
                ],
                'catatan' => 'Biasakan melakukan pemeriksaan lahan dari satu sisi ke sisi lain secara sistematis. Catat gulma, sampah, genangan, dan tanaman sakit agar tidak ada bagian yang terlewat.'
            ],
            'sistem-pengolahan-lahan' => [
                'judul' => 'Menentukan bentuk lahan sesuai kebutuhan',
                'paragraf' => [
                    'Bedengan merupakan bagian lahan yang dibuat lebih tinggi daripada saluran di sekitarnya. Bentuk ini memudahkan pengaturan area tanam, pemeliharaan, dan aliran air. Bedengan dapat membantu mengurangi risiko genangan apabila saluran drainase dibuat dan dirawat dengan baik.',
                    'Sistem larikan memusatkan pengolahan pada jalur tertentu yang akan digunakan untuk menanam. Sistem ini dapat diterapkan ketika tanaman ditanam dalam barisan atau ketika seluruh permukaan lahan tidak perlu diolah secara intensif. Jalur tanam harus dibuat dengan ukuran dan jarak yang sesuai dengan karakter tanaman.',
                    'Penambahan pupuk kandang atau bahan organik perlu memperhatikan tingkat kematangan bahan, kebutuhan tanaman, dan kondisi tanah. Pupuk kandang yang belum matang dapat menimbulkan panas atau membawa biji gulma. Setelah diberikan, bahan organik dicampurkan secara merata sesuai kebutuhan agar tidak terkumpul pada satu titik.'
                ],
                'catatan' => 'Sebelum membentuk bedengan atau larikan, tentukan arah aliran air dan akses untuk berjalan maupun merawat tanaman. Tata letak yang baik akan mempermudah pekerjaan berikutnya.'
            ],
            'syarat-dan-alat-pengolahan-mekanis' => [
                'judul' => 'Menggunakan mesin secara aman dan tepat',
                'paragraf' => [
                    'Pengolahan mekanis dapat mempercepat pekerjaan, tetapi tidak semua lahan cocok untuk dilalui mesin. Pemeriksaan awal perlu mencakup kemiringan, lebar akses, kondisi permukaan, keberadaan batu, tunggul, akar, serta saluran air. Operator juga harus memastikan area kerja bebas dari orang atau benda yang dapat membahayakan.',
                    'Kelembapan tanah menentukan apakah tanah mudah dipotong, dibalik, atau dihancurkan oleh alat. Tanah yang terlalu kering dapat sangat keras, sedangkan tanah yang terlalu basah dapat melekat pada alat dan mengalami pemadatan. Kondisi paling sesuai bergantung pada jenis tanah, alat, dan tujuan pengolahan.',
                    'Alat primer seperti bajak digunakan untuk pekerjaan awal, misalnya memotong, membuka, dan membalik tanah. Alat sekunder seperti garu digunakan setelahnya untuk menghancurkan bongkahan dan meratakan permukaan. Pemilihan alat harus mengikuti kebutuhan pekerjaan, bukan sekadar menggunakan mesin yang tersedia.',
                    'Keselamatan kerja harus menjadi prioritas. Operator perlu memahami petunjuk penggunaan mesin, memeriksa kondisi alat sebelum bekerja, menggunakan perlengkapan keselamatan, dan mematikan mesin sebelum melakukan pemeriksaan atau pembersihan pada bagian yang bergerak.'
                ],
                'catatan' => 'Jangan mengoperasikan traktor tanpa pelatihan dan pengawasan yang memadai. Periksa area kerja, kondisi mesin, dan petunjuk keselamatan sebelum memulai.'
            ],
            'pola-pengolahan-tanah' => [
                'judul' => 'Merencanakan jalur kerja yang efisien',
                'paragraf' => [
                    'Pola pengolahan tanah merupakan rencana jalur yang diikuti alat selama bekerja. Perencanaan dilakukan dengan memperhatikan bentuk dan ukuran lahan, posisi pintu masuk, saluran, arah kemiringan, serta jenis alat yang digunakan. Rencana jalur membantu operator bekerja secara teratur dari awal hingga akhir.',
                    'Waktu berbelok, berpindah jalur, dan mengangkat alat termasuk waktu yang tidak secara langsung digunakan untuk mengolah tanah. Pola yang baik berusaha mengurangi kegiatan tersebut tanpa mengorbankan keselamatan dan kualitas hasil. Jalur juga perlu dirancang agar seluruh permukaan yang menjadi target dapat terjangkau.',
                    'Pola spiral, tepi, tengah, dan alfa merupakan beberapa contoh pola yang dapat dipelajari. Setiap pola memiliki urutan gerak yang berbeda. Pemilihannya perlu disesuaikan dengan kondisi lahan dan petunjuk penggunaan alat, karena tidak ada satu pola yang selalu paling tepat untuk semua keadaan.',
                    'Setelah pengolahan selesai, periksa hasilnya. Pastikan tidak ada bagian yang tertinggal, bongkahan besar yang mengganggu, atau bagian yang terolah berulang secara berlebihan. Evaluasi hasil dapat menjadi dasar untuk memperbaiki rencana kerja pada kegiatan berikutnya.'
                ],
                'catatan' => 'Sebelum mulai bekerja, gambarkan bentuk lahan secara sederhana lalu tentukan jalur masuk, arah lintasan, dan titik berbelok. Rencana sederhana dapat mengurangi kebingungan saat pengolahan.'
            ],
        ];

        foreach ($materi as &$bab) {
            $bab['pengayaan'] = $pengayaan[$bab['slug']] ?? [
                'judul' => 'Wawasan tambahan',
                'paragraf' => [],
                'catatan' => ''
            ];
        }
        unset($bab);

        return $materi;
    }

    public function index()
    {
        $subbabs = $this->daftarMateri();

        return view('materi.index', compact('subbabs'));
    }

    public function show($slug)
    {
        $semuaMateri = $this->daftarMateri();

        $posisi = null;

        foreach ($semuaMateri as $index => $materi) {
            if ($materi['slug'] === $slug) {
                $posisi = $index;
                break;
            }
        }

        abort_if($posisi === null, 404);

        $subbab = $semuaMateri[$posisi];
        $subbabSebelumnya = $semuaMateri[$posisi - 1] ?? null;
        $subbabBerikutnya = $semuaMateri[$posisi + 1] ?? null;

        return view('materi.show', compact(
            'subbab',
            'subbabSebelumnya',
            'subbabBerikutnya'
        ));
    }
}