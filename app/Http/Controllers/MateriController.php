<?php

namespace App\Http\Controllers;

use App\Models\ProgresPembelajaran;
use Illuminate\Http\Request;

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
                'video' => 'OsY63IvgtYE',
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
                        'teks' => 'Halo, teman-teman! Selamat datang di AgroLoka. Saya Pak Tani, dan hari ini kita akan belajar tentang pengolahan tanah. Sebelum menanam sayuran, kita harus mengenal tanah terlebih dahulu. Yuk, mulai petualangan belajar kita! Pengolahan tanah merupakan salah satu tahap awal dalam kegiatan budidaya karena kondisi tanah akan memengaruhi keberhasilan tanaman sejak awal pertumbuhan. Melalui materi ini, kita akan memahami bagaimana tanah menyediakan tempat bagi akar, air, udara, dan unsur hara, serta bagaimana menyiapkannya dengan cara yang tepat.',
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
                        'teks' => 'Tanah bukan hanya kumpulan debu atau pasir, teman-teman. Tanah merupakan bagian penting dari lingkungan yang menjadi tempat hidup berbagai organisme dan tempat tumbuh tanaman. Di dalam tanah terdapat bahan organik, mineral, air, udara, serta makhluk hidup berukuran kecil. Akar tanaman tumbuh dan menyebar di dalam tanah untuk menopang tanaman serta menyerap air dan unsur hara. Selain itu, tanah menjadi habitat organisme seperti cacing dan mikroorganisme yang berperan dalam penguraian sisa makhluk hidup. Karena itu, keadaan tanah perlu dijaga agar fungsi-fungsi tersebut tetap berjalan dengan baik.',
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
                        'teks' => 'Secara sederhana, tanah tersusun dari bahan organik dan bahan anorganik. Bahan organik berasal dari sisa tumbuhan, hewan, dan organisme yang mengalami penguraian. Sementara itu, bahan anorganik berasal dari mineral dan batuan yang telah mengalami pelapukan. Bahan organik membantu memperbaiki struktur dan kesuburan tanah, sedangkan bahan anorganik menjadi bagian mineral yang membentuk tekstur tanah. Ruang di antara partikel tanah dapat berisi air dan udara yang dibutuhkan akar serta organisme tanah. Perbandingan komponen tersebut memengaruhi kemampuan tanah menyimpan air, meloloskan air, dan menyediakan ruang bagi akar.',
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
                        'teks' => 'Tanah yang terlalu padat dapat menghambat perkembangan akar. Dengan pengolahan yang tepat, tanah menjadi lebih gembur, sisa tanaman dapat dibersihkan, dan lahan lebih siap ditanami. Namun, pengolahan tidak boleh berlebihan karena organisme di dalam tanah juga perlu kita jaga. Pengolahan tanah juga dapat membantu memperbaiki sirkulasi udara dan memudahkan pencampuran pupuk atau bahan organik ke dalam lapisan tanah. Tingkat dan cara pengolahan perlu disesuaikan dengan jenis tanah serta tanaman yang akan dibudidayakan, sebab tanah yang sudah memiliki struktur baik tidak selalu membutuhkan pengolahan intensif.',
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
                        'judul' => 'Menjaga keseimbangan tanah setelah pengolahan',
                        'teks' => 'Setelah tanah diolah, kondisi tanah tetap perlu dijaga agar dapat mendukung pertumbuhan tanaman dalam jangka panjang. Tanah yang telah digemburkan sebaiknya tidak dibiarkan terbuka terlalu lama karena hujan deras dapat mengikis permukaannya dan membawa lapisan tanah yang subur. Petani dapat menjaga permukaan tanah dengan menambahkan bahan organik matang, mempertahankan sisa tanaman sehat sebagai mulsa, serta mengatur aliran air agar tidak menimbulkan genangan maupun erosi. Pengolahan juga perlu dilakukan sesuai kebutuhan, bukan berulang-ulang tanpa alasan. Jika struktur tanah sudah cukup baik, pekerjaan dapat dilanjutkan ke tahap penanaman tanpa mengganggu lapisan tanah secara berlebihan. Dengan demikian, pengolahan tanah tidak hanya menyiapkan tempat tumbuh, tetapi juga harus mempertahankan kesuburan, kelembapan, dan kehidupan organisme yang membantu proses alami di dalam tanah.',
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
                'video' => 'Ze0fPubP3-o',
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
                        'teks' => 'Sebelum menanam, kita perlu memastikan lahan dalam keadaan bersih dan aman. Kegiatan ini disebut sanitasi lahan. Sanitasi dilakukan untuk mengurangi sumber gangguan seperti gulma, sisa tanaman yang sakit, sampah, dan organisme penyebab penyakit. Pembersihan dilakukan sebelum kegiatan pengolahan dan penanaman agar gulma maupun bahan yang berpotensi menjadi sumber penyakit tidak ikut terbawa ke tahap budidaya berikutnya. Sanitasi juga membantu menciptakan area kerja yang rapi sehingga kegiatan pengolahan, penanaman, dan pemeliharaan dapat dilakukan dengan lebih mudah.',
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
                        'teks' => 'Ada sumber gangguan yang berasal dari organisme dan ada yang berasal dari benda atau limbah. Organisme penyebab penyakit dapat berupa nematoda, bakteri, dan jamur. Sementara itu, sampah dapat berasal dari kegiatan rumah tangga, pertanian, perdagangan, maupun industri. Gangguan biologis perlu diperhatikan karena sebagian organisme dapat menyerang tanaman atau bertahan pada sisa tanaman di lahan. Gangguan nonbiologis seperti sampah dapat menghambat pekerjaan, mengganggu pertumbuhan, dan mencemari lingkungan. Oleh sebab itu, sumber gangguan perlu dikenali terlebih dahulu agar cara penanganannya sesuai dengan jenisnya.',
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
                        'teks' => 'Teman-teman, sampah organik berasal dari bahan makhluk hidup, misalnya daun, sisa sayuran, kulit buah, dan sisa tanaman. Sampah ini dapat terurai secara alami. Sampah anorganik seperti plastik, kaleng, dan botol umumnya membutuhkan waktu sangat lama untuk terurai. Pemilahan sampah memudahkan pengelolaan setelah kegiatan pembersihan. Bahan organik yang tidak terserang penyakit dapat diolah lebih lanjut, misalnya menjadi kompos melalui proses yang benar, sedangkan bahan anorganik sebaiknya dikumpulkan untuk digunakan kembali atau disalurkan ke tempat pengelolaan sampah. Jangan membakar atau membuang sampah sembarangan di lahan.',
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
                        'teks' => 'Untuk membersihkan lahan, kita dapat menggunakan cangkul, kored, sekop, garpu tanah, sabit, parang, pisau, ember, dan karung. Setiap alat memiliki fungsi berbeda. Misalnya, kored untuk membersihkan gulma, sedangkan sekop membantu mengumpulkan sampah. Sebelum digunakan, pastikan alat dalam kondisi baik, bersih, dan sesuai dengan pekerjaan yang akan dilakukan. Pegang serta gunakan alat dengan hati-hati, terutama alat tajam seperti sabit dan parang. Setelah selesai, kumpulkan alat di tempat aman agar tidak membahayakan pekerja maupun merusak tanaman.',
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
                        'teks' => 'Setelah panen, jangan langsung meninggalkan sisa tanaman di lahan. Sisa tanaman yang terserang penyakit dapat menjadi tempat bertahan hidup organisme penyebab penyakit. Tanaman yang sakit perlu dibuang dengan tepat, sedangkan gulma dibersihkan karena dapat menjadi tempat hidup hama. Sisa tanaman yang sehat dapat dimanfaatkan sesuai cara pengelolaan bahan organik, tetapi bagian yang menunjukkan gejala penyakit perlu dipisahkan agar sumber penyakit tidak menyebar. Gulma juga harus dibersihkan sampai bagian yang dapat tumbuh kembali tertangani. Pekerjaan sanitasi sebaiknya dilakukan secara menyeluruh, termasuk pada tepi lahan dan saluran.',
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
                        'teks' => 'Lahan untuk sayuran daun sebaiknya memiliki tanah yang gembur, subur, kaya humus, dan memiliki drainase yang baik. Derajat keasaman atau pH tanah umumnya berada pada kisaran 6 sampai 7. Lahan juga perlu mendapatkan sinar matahari yang cukup dan bebas dari batu serta gulma. Drainase yang baik membantu membuang kelebihan air sehingga akar tidak terus-menerus berada dalam kondisi tergenang. Kesuburan tanah, kandungan bahan organik, kedalaman tanah, dan ketersediaan cahaya juga perlu dipertimbangkan. Persyaratan tersebut dapat berbeda menurut jenis sayuran, sehingga petani perlu menyesuaikannya dengan tanaman yang akan ditanam.',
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
                        'judul' => 'Memastikan lahan siap sebelum penanaman',
                        'teks' => 'Sebelum penanaman dilakukan, seluruh bagian lahan perlu diperiksa kembali. Pemeriksaan dapat dimulai dari kebersihan permukaan tanah, keberadaan gulma, sisa tanaman, sampah, kondisi saluran air, dan tingkat kerataan lahan. Pastikan tidak terdapat genangan yang dapat menghambat pertumbuhan akar serta tidak ada benda berbahaya yang tertinggal di area tanam. Kondisi tanah juga perlu diperhatikan, apakah terlalu keras, terlalu basah, atau cukup gembur untuk ditanami. Jika masih ditemukan masalah, lakukan perbaikan sesuai kebutuhan, misalnya membersihkan sisa gulma, memperbaiki saluran drainase, atau menambahkan bahan organik yang telah matang. Pemeriksaan akhir membantu memastikan bahwa kegiatan penanaman dapat dilakukan pada lahan yang bersih, aman, dan sesuai dengan kebutuhan tanaman.',
                        'visual' => '🌻',
                        'visual_judul' => 'Pemeriksaan akhir lahan',
                        'visual_teks' => 'Pastikan lahan bersih, aman, dan siap digunakan sebelum menanam.',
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
                'video' => 'PBiD3zo1_xc',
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
                        'teks' => 'Setelah lahan dibersihkan, kita perlu menentukan bentuk lahan yang akan digunakan. Sistem pengolahan disesuaikan dengan jenis tanaman, kondisi lahan, dan cara penanaman. Dua contoh sistem yang dapat kita pelajari adalah sistem bedengan dan sistem larikan atau pagar. Sistem bedengan dan larikan memiliki bentuk serta cara pengolahan yang berbeda, sehingga pemilihannya perlu direncanakan sebelum tanah dibentuk. Pertimbangkan kemudahan penyiraman, pembuangan air, jarak antarbaris, akses untuk perawatan, dan luas lahan agar sistem yang dipilih mendukung pertumbuhan tanaman.',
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
                        'teks' => 'Bedengan merupakan bagian lahan yang dibuat lebih tinggi daripada permukaan tanah di sekitarnya dan biasanya dipisahkan oleh saluran atau parit kecil. Bentuk ini digunakan untuk mengatur area penanaman agar lebih teratur serta membantu pengelolaan air. Tinggi dan lebar bedengan disesuaikan dengan jenis tanaman, kondisi tanah, dan ketersediaan air. Pada lahan yang mudah tergenang, bedengan dapat dibuat lebih tinggi agar kelebihan air mengalir ke saluran. Sementara itu, pada lahan yang memiliki drainase baik, ukuran bedengan dapat disesuaikan dengan kebutuhan jarak tanam dan kemudahan pemeliharaan. Permukaan bedengan sebaiknya diratakan agar air dan pupuk dapat diberikan secara lebih merata.',
                        'visual' => '🟫',
                        'visual_judul' => 'Bentuk bedengan',
                        'visual_teks' => 'Bedengan membantu mengatur area tanam dan aliran air.',
                        'poin' => [
                            'Bedengan dibuat lebih tinggi dari saluran di sekitarnya.',
                            'Ukuran disesuaikan dengan jenis tanaman dan kondisi lahan.',
                            'Saluran membantu mengalirkan kelebihan air.'
                        ]
                    ],
                    [
                        'judul' => 'Pemberian pupuk kandang',
                        'teks' => 'Pupuk kandang merupakan bahan organik yang berasal dari kotoran hewan dan dapat dimanfaatkan untuk memperbaiki kondisi tanah. Pemberian pupuk kandang membantu menambah bahan organik, memperbaiki struktur tanah, dan mendukung aktivitas organisme tanah. Namun, pupuk kandang yang digunakan sebaiknya sudah matang atau mengalami proses penguraian dengan baik. Pupuk yang belum matang dapat menghasilkan panas, menimbulkan bau, dan berpotensi mengganggu pertumbuhan tanaman. Pupuk kandang dapat disebarkan pada lahan lalu dicampurkan dengan tanah sesuai kebutuhan. Jumlah pemberian perlu mempertimbangkan kondisi tanah, jenis tanaman, dan petunjuk pemupukan agar penggunaan bahan organik tidak berlebihan.',
                        'visual' => '🌿',
                        'visual_judul' => 'Bahan organik untuk tanah',
                        'visual_teks' => 'Pupuk kandang matang membantu memperbaiki struktur dan kesuburan tanah.',
                        'poin' => [
                            'Gunakan pupuk kandang yang telah matang.',
                            'Campurkan bahan organik secara merata.',
                            'Sesuaikan jumlah pupuk dengan kebutuhan tanaman dan kondisi tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Sistem larikan atau pagar',
                        'teks' => 'Sistem larikan atau pagar merupakan cara pengolahan lahan dengan membuat jalur atau barisan tertentu sebagai tempat penanaman. Berbeda dengan sistem bedengan yang membentuk petakan lebih luas, sistem larikan berfokus pada jalur tanam sesuai barisan tanaman. Sistem ini dapat digunakan pada tanaman yang ditanam dengan jarak teratur sehingga kegiatan penanaman dan pemeliharaan lebih mudah dilakukan. Jalur tanam dibuat dengan memperhatikan jarak antarbaris, kedalaman tanam, dan kebutuhan ruang tumbuh tanaman. Pengaturan larikan yang tepat juga membantu petani melakukan penyiraman, pemupukan, penyiangan, serta pengamatan pertumbuhan tanaman.',
                        'visual' => '🌱',
                        'visual_judul' => 'Penanaman dalam larikan',
                        'visual_teks' => 'Jalur tanam membantu mengatur posisi dan jarak antar tanaman.',
                        'poin' => [
                            'Larikan dibuat dalam bentuk jalur atau barisan.',
                            'Jarak antarlarikan disesuaikan dengan jenis tanaman.',
                            'Jalur yang teratur memudahkan perawatan tanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Menyesuaikan jarak tanam',
                        'teks' => 'Jarak tanam merupakan ruang yang diberikan antara satu tanaman dengan tanaman lainnya. Pengaturan jarak tanam perlu disesuaikan dengan ukuran tanaman saat dewasa, bentuk tajuk, perkembangan akar, dan kebutuhan cahaya. Jarak yang terlalu rapat dapat menyebabkan persaingan dalam memperoleh air, unsur hara, dan sinar matahari. Selain itu, kondisi tanaman yang terlalu rapat dapat meningkatkan kelembapan di sekitar daun sehingga beberapa penyakit lebih mudah berkembang. Sebaliknya, jarak yang terlalu lebar dapat membuat penggunaan lahan menjadi kurang efisien. Oleh karena itu, petani perlu mengikuti rekomendasi jarak tanam untuk setiap jenis tanaman dan menyesuaikannya dengan kondisi lahan.',
                        'visual' => '📏',
                        'visual_judul' => 'Mengatur jarak tanaman',
                        'visual_teks' => 'Jarak tanam yang tepat memberi ruang bagi tanaman untuk tumbuh.',
                        'poin' => [
                            'Jarak tanam memengaruhi ruang tumbuh tanaman.',
                            'Jarak terlalu rapat meningkatkan persaingan.',
                            'Jarak terlalu lebar dapat mengurangi efisiensi penggunaan lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Menerapkan sistem pengolahan sesuai kondisi lahan',
                        'teks' => 'Sebelum menentukan sistem pengolahan, petani perlu mengamati bentuk lahan, tekstur tanah, kemiringan, sumber air, dan jenis tanaman yang akan dibudidayakan. Pada lahan yang memerlukan pengaturan drainase, bedengan dapat menjadi pilihan karena memiliki saluran di antara petakan. Pada tanaman yang ditanam dalam barisan, sistem larikan dapat membantu mengatur jalur tanam dan jarak antarbaris. Setelah sistem dipilih, buat ukuran dan arah jalur secara terencana agar kegiatan penanaman, penyiraman, pemupukan, dan pemeliharaan dapat dilakukan dengan mudah. Perhatikan pula kondisi pupuk kandang atau bahan organik yang akan digunakan. Bahan tersebut harus matang dan disebarkan secara merata agar manfaatnya dapat dirasakan oleh tanah. Pemilihan sistem yang tepat akan membantu penggunaan lahan menjadi lebih teratur sekaligus mendukung pertumbuhan tanaman.',
                        'visual' => '🌾',
                        'visual_judul' => 'Menentukan sistem yang sesuai',
                        'visual_teks' => 'Sistem pengolahan perlu disesuaikan dengan kondisi lahan dan tanaman.',
                        'poin' => [
                            'Bedengan membantu mengatur area tanam dan drainase.',
                            'Larikan digunakan untuk mengatur barisan tanaman.',
                            'Pupuk kandang matang dapat membantu memperbaiki tanah.',
                            'Jarak tanam perlu disesuaikan dengan kebutuhan tanaman.'
                        ]
                    ]
                ]
            ],
            [
                'slug' => 'syarat-dan-alat-pengolahan-mekanis',
                'nomor' => '04',
                'judul' => 'Syarat Lahan dan Alat Pengolahan Mekanis',
                'kategori' => 'Pengolahan Mekanis',
                'ikon' => '⚙️',
                'durasi' => '15 menit',
                'deskripsi' => 'Pelajari kondisi lahan dan alat yang diperlukan sebelum melakukan pengolahan tanah secara mekanis.',
                'video' => 'PBiD3zo1_xc',
                'video_judul' => 'Pengenalan Alat Pengolahan Tanah Mekanis',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Menjelaskan pengertian pengolahan tanah mekanis.',
                    'Mengenali syarat lahan untuk penggunaan alat mekanis.',
                    'Membedakan alat pengolahan tanah primer dan sekunder.',
                    'Memahami pentingnya keselamatan kerja.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Apa itu pengolahan mekanis?',
                        'teks' => 'Pengolahan tanah secara mekanis merupakan kegiatan menyiapkan tanah dengan bantuan alat atau mesin pertanian. Penggunaan alat mekanis dapat membantu mempercepat pekerjaan, terutama pada lahan yang cukup luas. Mesin dapat digunakan untuk membuka tanah, membalik lapisan tanah, menghancurkan bongkahan, dan meratakan permukaan lahan. Meskipun demikian, penggunaan mesin harus disesuaikan dengan kondisi tanah dan kemampuan operator. Tidak semua lahan dapat langsung diolah menggunakan mesin karena terdapat faktor seperti kemiringan, kelembapan, ukuran lahan, serta keberadaan batu atau benda lain yang dapat mengganggu pekerjaan.',
                        'visual' => '🚜',
                        'visual_judul' => 'Pengolahan tanah mekanis',
                        'visual_teks' => 'Mesin pertanian membantu menyiapkan tanah dengan lebih cepat.',
                        'poin' => [
                            'Pengolahan mekanis menggunakan bantuan alat atau mesin.',
                            'Mesin dapat mempercepat pekerjaan pada lahan yang luas.',
                            'Penggunaan alat perlu disesuaikan dengan kondisi lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Memeriksa kemiringan lahan',
                        'teks' => 'Kemiringan lahan perlu diperhatikan sebelum mesin pertanian digunakan. Lahan yang terlalu miring dapat meningkatkan risiko alat tergelincir, kehilangan keseimbangan, atau sulit dikendalikan. Selain itu, pengolahan pada lahan miring dapat memperbesar risiko erosi apabila arah lintasan dan pengelolaan air tidak direncanakan dengan benar. Pemeriksaan kemiringan dilakukan dengan mengamati bentuk permukaan lahan dan menentukan jalur kerja yang aman. Jika kondisi lahan tidak sesuai untuk mesin tertentu, petani perlu memilih alat yang lebih tepat atau melakukan pengolahan dengan cara lain. Keselamatan operator dan kondisi tanah harus menjadi pertimbangan utama.',
                        'visual' => '⛰️',
                        'visual_judul' => 'Kondisi kemiringan lahan',
                        'visual_teks' => 'Kemiringan lahan memengaruhi keamanan dan arah pengolahan.',
                        'poin' => [
                            'Lahan miring memerlukan perencanaan jalur kerja.',
                            'Kemiringan berlebihan dapat meningkatkan risiko kecelakaan.',
                            'Arah pengolahan perlu mempertimbangkan risiko erosi.'
                        ]
                    ],
                    [
                        'judul' => 'Membersihkan vegetasi dan batu',
                        'teks' => 'Sebelum alat mekanis dijalankan, permukaan lahan harus diperiksa dari vegetasi liar, tunggul, batu, sampah, dan benda keras lainnya. Benda-benda tersebut dapat menghambat gerakan alat, merusak bagian mesin, atau membahayakan operator. Vegetasi yang menghalangi jalur kerja perlu dibersihkan terlebih dahulu dengan cara yang sesuai. Batu berukuran besar dan tunggul sebaiknya disingkirkan apabila berada pada area yang akan dilalui alat. Pemeriksaan juga dilakukan pada bagian tepi lahan dan jalur masuk agar mesin dapat bergerak dengan aman. Dengan membersihkan lahan sebelum pengolahan, pekerjaan menjadi lebih lancar dan risiko kerusakan alat dapat dikurangi.',
                        'visual' => '🪨',
                        'visual_judul' => 'Membersihkan area kerja',
                        'visual_teks' => 'Singkirkan benda yang dapat menghambat atau merusak alat.',
                        'poin' => [
                            'Bersihkan vegetasi yang menghalangi jalur kerja.',
                            'Singkirkan batu dan tunggul pada area pengolahan.',
                            'Periksa jalur masuk dan bagian tepi lahan.'
                        ]
                    ],
                    [
                        'judul' => 'Memeriksa kadar air tanah',
                        'teks' => 'Kadar air tanah memengaruhi kemudahan tanah untuk dipotong, dibalik, dan dihancurkan oleh alat. Tanah yang terlalu kering biasanya menjadi keras sehingga membutuhkan tenaga lebih besar. Sebaliknya, tanah yang terlalu basah dapat melekat pada alat dan mudah mengalami pemadatan ketika dilalui mesin berat. Kondisi tersebut dapat merusak struktur tanah serta mengurangi ruang udara yang dibutuhkan akar. Oleh karena itu, pengolahan sebaiknya dilakukan ketika kelembapan tanah berada pada kondisi yang sesuai. Petani dapat mengamati kondisi tanah secara langsung sebelum menentukan waktu penggunaan alat.',
                        'visual' => '💧',
                        'visual_judul' => 'Kelembapan tanah',
                        'visual_teks' => 'Kondisi air di dalam tanah memengaruhi hasil pengolahan.',
                        'poin' => [
                            'Tanah terlalu kering dapat menjadi keras.',
                            'Tanah terlalu basah berisiko mengalami pemadatan.',
                            'Waktu pengolahan perlu disesuaikan dengan kelembapan tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenal alat pengolahan pertama',
                        'teks' => 'Alat pengolahan tanah pertama atau primer digunakan untuk pekerjaan awal dalam membuka dan membalik tanah. Salah satu contohnya adalah bajak. Bajak dapat memotong dan membalik lapisan tanah sehingga permukaan yang sebelumnya padat menjadi terbuka. Jenis bajak yang digunakan dapat berbeda sesuai dengan kondisi lahan dan tenaga penggerak. Pada pengolahan mekanis, bajak dapat dipasangkan pada traktor untuk membantu pekerjaan pada lahan yang luas. Penggunaan bajak perlu memperhatikan kedalaman kerja, kecepatan, serta kondisi tanah agar hasil pengolahan sesuai dengan kebutuhan tanaman.',
                        'visual' => '🚜',
                        'visual_judul' => 'Alat pengolahan primer',
                        'visual_teks' => 'Bajak digunakan untuk membuka dan membalik lapisan tanah.',
                        'poin' => [
                            'Alat primer digunakan pada tahap pengolahan awal.',
                            'Bajak membantu memotong dan membalik tanah.',
                            'Kedalaman pengolahan disesuaikan dengan kebutuhan.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenal alat pengolahan kedua',
                        'teks' => 'Setelah tanah dibuka atau dibalik menggunakan alat primer, pengolahan dapat dilanjutkan dengan alat sekunder. Salah satu alat yang digunakan adalah garu. Garu berfungsi menghancurkan bongkahan tanah, meratakan permukaan, dan menyiapkan lahan agar lebih sesuai untuk penanaman. Penggunaan alat sekunder membantu menghasilkan permukaan tanah yang lebih halus dan teratur. Namun, pengolahan lanjutan tidak perlu dilakukan secara berlebihan karena tanah yang terlalu halus dapat mudah memadat atau mengalami erosi ketika terkena hujan. Pemilihan alat sekunder perlu mempertimbangkan kondisi tanah dan kebutuhan tanaman.',
                        'visual' => '⚙️',
                        'visual_judul' => 'Alat pengolahan sekunder',
                        'visual_teks' => 'Garu membantu menghancurkan bongkahan dan meratakan tanah.',
                        'poin' => [
                            'Alat sekunder digunakan setelah pengolahan primer.',
                            'Garu membantu menghancurkan bongkahan tanah.',
                            'Permukaan tanah diratakan sesuai kebutuhan penanaman.'
                        ]
                    ],
                    [
                        'judul' => 'Menjaga organisme tanah',
                        'teks' => 'Di dalam tanah terdapat berbagai organisme yang memiliki peran penting bagi kesuburan dan keseimbangan lingkungan. Cacing tanah membantu membuat pori-pori tanah melalui aktivitasnya, sedangkan mikroorganisme berperan dalam menguraikan bahan organik dan mendukung ketersediaan unsur hara. Pengolahan mekanis yang terlalu dalam atau terlalu sering dapat mengganggu habitat organisme tersebut. Karena itu, penggunaan mesin perlu direncanakan agar pekerjaan dilakukan secukupnya. Petani dapat mempertahankan bahan organik, menghindari pengolahan saat tanah terlalu basah, dan mengurangi lintasan alat yang tidak diperlukan. Upaya tersebut membantu menjaga struktur tanah sekaligus mendukung kehidupan organisme yang bermanfaat.',
                        'visual' => '🪱',
                        'visual_judul' => 'Organisme yang bermanfaat',
                        'visual_teks' => 'Kehidupan organisme tanah ikut menjaga kesuburan lahan.',
                        'poin' => [
                            'Cacing tanah membantu membentuk pori-pori tanah.',
                            'Mikroorganisme membantu menguraikan bahan organik.',
                            'Pengolahan berlebihan dapat mengganggu kehidupan tanah.'
                        ]
                    ],
                    [
                        'judul' => 'Memeriksa kesiapan alat dan kondisi lahan',
                        'teks' => 'Sebelum memulai pengolahan mekanis, operator perlu memastikan alat dan lahan berada dalam kondisi siap. Pemeriksaan alat meliputi bahan bakar, oli, tekanan ban, sambungan, bagian penggerak, serta kondisi komponen kerja. Pemeriksaan lahan dilakukan dengan memastikan jalur kerja bebas dari batu besar, tunggul, sampah, dan orang yang tidak berkepentingan. Operator juga harus memahami cara menghidupkan, mengendalikan, dan menghentikan mesin sesuai petunjuk penggunaan. Perlengkapan keselamatan perlu digunakan selama kegiatan berlangsung. Setelah semua pemeriksaan selesai, tentukan kedalaman dan arah kerja sesuai kondisi tanah. Persiapan yang teliti membantu mengurangi risiko kecelakaan, kerusakan alat, dan hasil pengolahan yang tidak merata.',
                        'visual' => '🦺',
                        'visual_judul' => 'Keselamatan sebelum bekerja',
                        'visual_teks' => 'Periksa alat, lahan, dan perlengkapan keselamatan sebelum mengoperasikan mesin.',
                        'poin' => [
                            'Periksa kondisi mesin sebelum digunakan.',
                            'Pastikan jalur kerja aman dan bebas hambatan.',
                            'Gunakan perlengkapan keselamatan.',
                            'Ikuti petunjuk penggunaan alat.'
                        ]
                    ]
                ]
            ],
            [
                'slug' => 'pola-pengolahan-tanah',
                'nomor' => '05',
                'judul' => 'Pola Pengolahan Tanah',
                'kategori' => 'Perencanaan Pengolahan',
                'ikon' => '🧭',
                'durasi' => '12 menit',
                'deskripsi' => 'Pelajari cara menentukan pola lintasan alat agar pengolahan tanah berjalan teratur dan efisien.',
                'video' => 'PBiD3zo1_xc',
                'video_judul' => 'Pola dan Teknik Pengolahan Tanah',
                'video_durasi' => 'Video pembelajaran',
                'tujuan' => [
                    'Menjelaskan pengertian pola pengolahan tanah.',
                    'Mengenali beberapa pola lintasan pengolahan.',
                    'Menentukan pola kerja berdasarkan kondisi lahan.',
                    'Memahami pentingnya efisiensi dan pemeriksaan hasil pengolahan.'
                ],
                'langkah' => [
                    [
                        'judul' => 'Apa itu pola pengolahan tanah?',
                        'teks' => 'Pola pengolahan tanah merupakan susunan atau arah lintasan yang digunakan ketika alat pertanian bekerja di lahan. Pola ini menjadi pedoman bagi operator agar proses pengolahan berlangsung teratur dan seluruh bagian lahan yang diperlukan dapat dikerjakan. Penentuan pola tidak boleh dilakukan secara sembarangan karena bentuk lahan, ukuran petakan, posisi jalan masuk, saluran air, dan jenis alat dapat memengaruhi arah gerak. Dengan pola yang direncanakan, operator dapat mengurangi bagian yang terlewat serta menghindari pengolahan berulang pada area yang sama. Perencanaan lintasan juga membantu memperkirakan waktu, kebutuhan bahan bakar, dan tenaga yang diperlukan selama kegiatan.',
                        'visual' => '🧭',
                        'visual_judul' => 'Arah lintasan pengolahan',
                        'visual_teks' => 'Pola lintasan menjadi pedoman agar pekerjaan lebih teratur.',
                        'poin' => [
                            'Pola pengolahan mengatur arah gerak alat.',
                            'Pola membantu mengurangi bagian lahan yang terlewat.',
                            'Perencanaan disesuaikan dengan bentuk lahan dan alat.'
                        ]
                    ],
                    [
                        'judul' => 'Mengapa pola pengolahan penting?',
                        'teks' => 'Pola pengolahan yang tepat dapat membantu meningkatkan efisiensi penggunaan waktu, tenaga, dan bahan bakar. Ketika jalur kerja telah direncanakan, operator tidak perlu terlalu sering berhenti atau berbelok tanpa tujuan. Lintasan yang teratur juga membantu menghasilkan pengolahan yang lebih merata karena setiap bagian lahan dapat diperiksa dan dikerjakan sesuai urutan. Selain itu, pola yang baik dapat mengurangi risiko alat melewati area yang sama secara berlebihan. Pengolahan berulang pada satu bagian dapat menyebabkan pemadatan dan membuang sumber daya. Oleh karena itu, pola kerja perlu dirancang dengan memperhatikan keselamatan, kualitas hasil, serta kondisi permukaan lahan.',
                        'visual' => '⏱️',
                        'visual_judul' => 'Kerja lebih efisien',
                        'visual_teks' => 'Perencanaan jalur membantu menghemat waktu dan tenaga.',
                        'poin' => [
                            'Mengurangi waktu berbelok dan berpindah jalur.',
                            'Membantu pemerataan hasil pengolahan.',
                            'Mengurangi lintasan yang berulang dan tidak diperlukan.'
                        ]
                    ],
                    [
                        'judul' => 'Mengenal beberapa pola',
                        'teks' => 'Terdapat beberapa pola lintasan yang dapat digunakan dalam kegiatan pengolahan tanah, misalnya pola tepi, pola tengah, pola spiral, dan pola alfa. Setiap pola memiliki urutan gerak yang berbeda. Pola tepi biasanya dimulai dari bagian pinggir lahan, sedangkan pola tengah memulai pekerjaan dari bagian tengah kemudian bergerak ke bagian lain. Pola spiral dilakukan dengan lintasan yang membentuk arah melingkar menuju bagian tertentu atau menjauhi bagian tersebut. Sementara itu, pola alfa menggunakan susunan lintasan tertentu sesuai rancangan kerja. Pemilihan pola perlu disesuaikan dengan bentuk lahan, ukuran petakan, jenis alat, dan kondisi tempat berbelok.',
                        'visual' => '🗺️',
                        'visual_judul' => 'Pilihan pola lintasan',
                        'visual_teks' => 'Setiap pola memiliki urutan dan arah kerja yang berbeda.',
                        'poin' => [
                            'Pola tepi dimulai dari bagian pinggir lahan.',
                            'Pola tengah memulai lintasan dari bagian tengah.',
                            'Pola spiral membentuk lintasan melingkar.',
                            'Pola alfa mengikuti susunan jalur yang direncanakan.'
                        ]
                    ],
                    [
                        'judul' => 'Pola spiral',
                        'teks' => 'Pola spiral merupakan pola pengolahan dengan lintasan yang disusun menyerupai bentuk spiral. Jalur kerja dapat dimulai dari bagian luar menuju ke bagian dalam atau sebaliknya, sesuai rancangan dan kondisi lahan. Pola ini dapat membantu operator mengatur lintasan secara berurutan sehingga area kerja dapat dicakup secara bertahap. Ketika menerapkan pola spiral, operator perlu memperhatikan ruang untuk berbelok, ukuran alat, dan batas lahan. Jalur yang terlalu sempit dapat menyulitkan pergerakan mesin, sedangkan jalur yang tidak teratur dapat menyebabkan sebagian area terlewat. Oleh sebab itu, pola spiral perlu direncanakan sebelum alat dijalankan dan disesuaikan dengan bentuk petakan.',
                        'visual' => '🌀',
                        'visual_judul' => 'Lintasan berbentuk spiral',
                        'visual_teks' => 'Lintasan spiral disusun secara bertahap mengikuti bentuk lahan.',
                        'poin' => [
                            'Lintasan berbentuk melingkar atau spiral.',
                            'Arah kerja ditentukan berdasarkan kondisi petakan.',
                            'Ruang berbelok perlu diperhitungkan.'
                        ]
                    ],
                    [
                        'judul' => 'Efektif dan efisien',
                        'teks' => 'Pengolahan yang efektif berarti pekerjaan mampu mencapai tujuan yang telah ditetapkan, sedangkan efisien berarti pekerjaan dilakukan dengan penggunaan waktu, tenaga, dan biaya yang sesuai. Pola lintasan yang baik perlu memperhatikan kedua hal tersebut. Operator harus memastikan seluruh bagian lahan yang menjadi target telah diolah, tetapi tidak mengulang pekerjaan pada bagian yang sudah cukup baik tanpa alasan. Efisiensi juga dapat ditingkatkan dengan menyiapkan alat sebelum bekerja, menentukan jalur masuk dan keluar, serta memperhitungkan waktu untuk berbelok. Meskipun demikian, penghematan waktu tidak boleh mengabaikan keselamatan operator maupun kualitas tanah. Hasil yang baik adalah lahan yang siap digunakan dengan sumber daya yang digunakan secara wajar.',
                        'visual' => '⚖️',
                        'visual_judul' => 'Efektif dan efisien',
                        'visual_teks' => 'Pekerjaan yang baik mencapai tujuan tanpa pemborosan sumber daya.',
                        'poin' => [
                            'Efektif berarti tujuan pengolahan tercapai.',
                            'Efisien berarti sumber daya digunakan secara tepat.',
                            'Keselamatan dan kualitas hasil tetap menjadi prioritas.'
                        ]
                    ],
                    [
                        'judul' => 'Mengevaluasi hasil pola pengolahan tanah',
                        'teks' => 'Setelah pengolahan selesai, hasil pekerjaan perlu diperiksa untuk mengetahui apakah pola lintasan yang digunakan sudah sesuai. Perhatikan apakah jalur kerja sudah mencakup bagian yang perlu diolah, apakah masih terdapat bagian yang terlewat, dan apakah ada area yang dilalui alat terlalu sering. Hasil pengolahan yang baik terlihat dari kondisi tanah yang sesuai dengan kebutuhan penanaman, bukan semata-mata dari banyaknya lintasan mesin. Jika ditemukan bagian yang belum terolah, lakukan perbaikan secara terarah. Hindari mengulang lintasan pada bagian yang sudah cukup baik karena dapat membuang bahan bakar, waktu, dan tenaga serta berisiko menyebabkan pemadatan. Evaluasi hasil menjadi dasar untuk memperbaiki perencanaan pola kerja pada kegiatan berikutnya.',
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

        $progres = ProgresPembelajaran::where('user_id', request()->user()->id)
        ->where('materi_slug', $slug)
        ->first();

        return view('materi.show', compact(
            'subbab',
            'subbabSebelumnya',
            'subbabBerikutnya',
            'progres'
        ));
    }
}