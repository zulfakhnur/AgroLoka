<?php

// Soal Latihan AgroLoka: 5 sub bab x 5 soal.
// 'jawaban' = nomor pilihan benar, mulai dari 0 (0 = A, 1 = B, 2 = C, 3 = D).

return [
    '01' => [
        'judul' => 'Pengenalan Pengolahan Tanah',
        'kategori' => 'Dasar Pembelajaran',
        'sapaan' => 'Hai, Sobat Tani! 🌾 Selamat datang di latihan soal pengenalan pengolahan tanah. Siap menguji pengetahuanmu?',
        'soal' => [
            [
                'tanya' => 'Tujuan utama pengolahan tanah sebelum menanam sayuran adalah ...',
                'pilihan' => ['Membuat tanah menjadi keras agar tanaman tidak mudah rebah', 'Menyiapkan media tumbuh yang gembur dengan aerasi dan drainase baik sehingga akar dapat berkembang', 'Mengurangi air dalam tanah sampai benar-benar kering', 'Membiarkan gulma tumbuh agar tanah selalu tertutup'],
                'jawaban' => 1,
                'pembahasan' => 'Pengolahan tanah dilakukan untuk menciptakan media tumbuh yang gembur, beraerasi dan berdrainase baik, serta memudahkan akar berkembang. Tanah yang keras, kering total, atau penuh gulma justru menghambat pertumbuhan tanaman.',
            ],
            [
                'tanya' => 'Berikut ini yang BUKAN merupakan komponen penyusun utama tanah adalah ...',
                'pilihan' => ['Bahan mineral', 'Bahan organik', 'Air dan udara', 'Pestisida kimia'],
                'jawaban' => 3,
                'pembahasan' => 'Tanah tersusun dari bahan mineral, bahan organik, air, dan udara. Pestisida kimia adalah bahan yang diberikan petani untuk mengendalikan organisme pengganggu tanaman, bukan penyusun alami tanah.',
            ],
            [
                'tanya' => 'Urutan tahap pengolahan tanah yang paling tepat adalah ...',
                'pilihan' => ['Pembersihan lahan, pembalikan/penggemburan tanah, penghancuran bongkahan, perataan', 'Perataan, pembersihan lahan, penggemburan tanah, penghancuran bongkahan', 'Penghancuran bongkahan, perataan, pembersihan lahan, penggemburan tanah', 'Penggemburan tanah, perataan, penghancuran bongkahan, pembersihan lahan'],
                'jawaban' => 0,
                'pembahasan' => 'Lahan harus dibersihkan lebih dulu agar batu, gulma, dan sisa tanaman tidak mengganggu. Setelah itu tanah dibalik atau digemburkan, bongkahannya dihancurkan, lalu permukaannya diratakan.',
            ],
            [
                'tanya' => 'Tanah yang gembur membantu pertumbuhan tanaman karena ...',
                'pilihan' => ['Akar sulit menembus tanah sehingga tanaman menjadi lebih kokoh', 'Tanah tidak dapat menyimpan air sama sekali', 'Udara dan air mudah masuk ke dalam tanah sehingga akar dapat tumbuh dan berkembang dengan baik', 'Sisa tanaman dan gulma dapat dibiarkan menumpuk di permukaan'],
                'jawaban' => 2,
                'pembahasan' => 'Tanah gembur memiliki pori-pori yang cukup sehingga aerasi dan penyerapan air lebih baik, dan akar mudah menembus tanah. Pernyataan lain bertentangan dengan tujuan pengolahan tanah.',
            ],
            [
                'tanya' => 'Pernyataan yang benar tentang intensitas pengolahan tanah adalah ...',
                'pilihan' => ['Semua jenis tanah harus diolah sama dan sedalam mungkin', 'Intensitas pengolahan disesuaikan dengan jenis tanah, tanaman, kondisi lahan, dan alat yang tersedia', 'Semakin sering tanah diolah, semakin baik tanpa batas', 'Pengolahan tanah tidak perlu mempertimbangkan jenis tanaman'],
                'jawaban' => 1,
                'pembahasan' => 'Setiap lahan dan tanaman memiliki kebutuhan berbeda. Pengolahan yang berlebihan dapat merusak struktur tanah, sehingga tanah digemburkan secukupnya sesuai kondisi.',
            ],
        ],
    ],

    '02' => [
        'judul' => 'Sanitasi dan Syarat Lahan',
        'kategori' => 'Persiapan Lahan',
        'sapaan' => 'Hai, Sobat Tani! 🌾 Selamat datang di latihan soal sanitasi dan syarat lahan. Siap menguji pengetahuanmu?',
        'soal' => [
            [
                'tanya' => 'Tujuan sanitasi lahan adalah ...',
                'pilihan' => ['Membersihkan lahan dari gulma, sisa tanaman, dan sumber gangguan lain agar tidak menjadi tempat berkembangnya OPT', 'Menambah unsur hara tanah secara langsung', 'Menentukan jarak tanam antarbibit', 'Menyimpan air untuk musim kemarau'],
                'jawaban' => 0,
                'pembahasan' => 'Sanitasi berfokus pada kebersihan lahan. Gulma dan sisa tanaman yang dibiarkan dapat menjadi tempat hidup hama dan penyakit. Menambah hara, menentukan jarak tanam, dan menyimpan air bukan tujuan sanitasi.',
            ],
            [
                'tanya' => 'Gulma merugikan tanaman sayuran karena ...',
                'pilihan' => ['Selalu menjadi sumber vitamin bagi tanaman budidaya', 'Membantu tanaman menyerap pupuk lebih banyak', 'Bersaing dengan tanaman dalam memperoleh air, cahaya, ruang, dan unsur hara', 'Menurunkan jumlah hama sehingga tanaman terlalu sehat'],
                'jawaban' => 2,
                'pembahasan' => 'Gulma tumbuh di tempat yang sama dengan tanaman budidaya dan memperebutkan sumber daya yang sama, sehingga pertumbuhan dan hasil panen tanaman dapat menurun.',
            ],
            [
                'tanya' => 'Lahan yang baik untuk budidaya sayuran memiliki ciri ...',
                'pilihan' => ['Air selalu menggenang agar tanaman tidak kekurangan air', 'Tanah sangat keras dan tidak berpori', 'Tidak terkena cahaya matahari sama sekali', 'Sumber air memadai dan drainase baik'],
                'jawaban' => 3,
                'pembahasan' => 'Tanaman membutuhkan air, tetapi kelebihan air harus dapat mengalir keluar. Genangan mengurangi oksigen di daerah akar dan memicu penyakit, sedangkan cahaya matahari tetap dibutuhkan.',
            ],
            [
                'tanya' => 'Yang dimaksud dengan pH tanah adalah ...',
                'pilihan' => ['Jumlah air yang tersimpan dalam tanah', 'Tingkat keasaman tanah', 'Ukuran butiran tanah', 'Kedalaman akar yang dapat tumbuh'],
                'jawaban' => 1,
                'pembahasan' => 'pH menunjukkan tingkat keasaman atau kebasaan tanah dan memengaruhi ketersediaan unsur hara. Setiap komoditas memiliki kisaran pH yang sesuai, sehingga pH perlu diperhatikan sebelum menanam.',
            ],
            [
                'tanya' => 'Setelah hujan deras, sebagian lahan tergenang berhari-hari. Tindakan yang paling tepat adalah ...',
                'pilihan' => ['Menambah penyiraman agar tanah semakin basah', 'Menutup semua saluran air di sekitar lahan', 'Membuat atau memperbaiki saluran drainase agar kelebihan air mengalir keluar', 'Menanam tanpa melakukan perbaikan apa pun'],
                'jawaban' => 2,
                'pembahasan' => 'Genangan menandakan drainase kurang baik. Saluran yang lancar membuang kelebihan air sehingga akar tetap mendapat oksigen. Menambah air atau menutup saluran akan memperburuk keadaan.',
            ],
        ],
    ],

    '03' => [
        'judul' => 'Sistem Pengolahan Lahan',
        'kategori' => 'Teknik Pengolahan',
        'sapaan' => 'Hai, Sobat Tani! 🌾 Selamat datang di latihan soal sistem pengolahan lahan. Siap menguji pengetahuanmu?',
        'soal' => [
            [
                'tanya' => 'Bedengan adalah ...',
                'pilihan' => ['Saluran yang digali lebih rendah untuk membuang air', 'Alat yang digunakan untuk membalik tanah', 'Bagian lahan yang dibuat lebih tinggi daripada permukaan sekitarnya sebagai tempat penanaman', 'Wadah untuk menyimpan hasil panen'],
                'jawaban' => 2,
                'pembahasan' => 'Bedengan berupa guludan atau petakan tanah yang ditinggikan sebagai tempat tanam. Bagian yang lebih rendah di antara bedengan adalah saluran drainase.',
            ],
            [
                'tanya' => 'Manfaat pembuatan bedengan adalah sebagai berikut, KECUALI ...',
                'pilihan' => ['Membantu mengatur kondisi perakaran', 'Memudahkan pemeliharaan tanaman', 'Mengurangi risiko genangan air', 'Menambah genangan air di sekitar akar'],
                'jawaban' => 3,
                'pembahasan' => 'Bedengan ditinggikan justru untuk mengurangi genangan, bukan menambahnya. Tiga pilihan lainnya adalah manfaat bedengan yang benar.',
            ],
            [
                'tanya' => 'Fungsi saluran drainase di antara bedengan adalah ...',
                'pilihan' => ['Mengalirkan kelebihan air keluar dari area tanam', 'Tempat menumpuk sisa tanaman dan gulma', 'Menahan seluruh air agar tidak pernah keluar', 'Menentukan umur panen tanaman'],
                'jawaban' => 0,
                'pembahasan' => 'Saluran drainase mencegah air menggenang di sekitar akar. Saluran harus dijaga agar tidak tersumbat, termasuk tidak digunakan sebagai tempat menumpuk sampah atau sisa tanaman.',
            ],
            [
                'tanya' => 'Ukuran dan bentuk bedengan sebaiknya disesuaikan dengan ...',
                'pilihan' => ['Warna benih yang akan ditanam saja', 'Komoditas, kondisi lahan, sistem pengairan, dan alat yang digunakan', 'Selera pembeli di luar daerah saja', 'Jumlah orang yang melewati lahan'],
                'jawaban' => 1,
                'pembahasan' => 'Bedengan harus praktis dan mendukung pertumbuhan tanaman, sehingga ukurannya mengikuti kebutuhan tanaman, kondisi lahan, cara pengairan, dan alat kerja yang dipakai.',
            ],
            [
                'tanya' => 'Pada sistem larikan, tanah diolah ...',
                'pilihan' => ['Pada jalur atau barisan tempat tanaman akan ditanam, sedangkan bagian di antara barisan tidak diolah penuh', 'Seluruh permukaan lahan dibalik sedalam mungkin tanpa sisa', 'Hanya pada bagian pinggir lahan', 'Tidak diolah sama sekali sebelum ditanami'],
                'jawaban' => 0,
                'pembahasan' => 'Sistem larikan memusatkan pengolahan pada jalur tanam. Cara ini lebih hemat tenaga dan waktu dibanding mengolah seluruh lahan, serta membantu menjaga struktur tanah di antara barisan.',
            ],
        ],
    ],

    '04' => [
        'judul' => 'Syarat Lahan dan Alat Pengolahan Mekanis',
        'kategori' => 'Alat dan Mesin Pertanian',
        'sapaan' => 'Hai, Sobat Tani! 🌾 Selamat datang di latihan soal syarat lahan dan alat pengolahan mekanis. Siap menguji pengetahuanmu?',
        'soal' => [
            [
                'tanya' => 'Sebelum lahan diolah dengan traktor, kondisi lahan yang perlu disiapkan adalah ...',
                'pilihan' => ['Dibiarkan penuh batu agar traktor lebih stabil', 'Bersih dari batu besar, tunggul, dan sisa tanaman yang dapat mengganggu atau merusak alat', 'Digenangi air setinggi mungkin', 'Ditanami lebih dahulu sebelum diolah'],
                'jawaban' => 1,
                'pembahasan' => 'Batu besar dan tunggul dapat merusak mata bajak atau membahayakan operator. Lahan yang bersih membuat pengolahan lebih lancar dan aman.',
            ],
            [
                'tanya' => 'Alat yang berfungsi memotong dan membalik tanah pada pengolahan awal adalah ...',
                'pilihan' => ['Bajak', 'Garu', 'Ajir', 'Sprinkler'],
                'jawaban' => 0,
                'pembahasan' => 'Bajak digunakan untuk pengolahan awal, yaitu memotong dan membalik lapisan tanah. Garu dipakai setelahnya, ajir untuk menopang tanaman, dan sprinkler untuk pengairan.',
            ],
            [
                'tanya' => 'Garu digunakan untuk ...',
                'pilihan' => ['Memanen sayuran umbi', 'Mengikat batang tanaman pada penopang', 'Menghancurkan bongkahan tanah dan meratakan permukaan setelah pembajakan', 'Menyemprotkan pestisida ke daun'],
                'jawaban' => 2,
                'pembahasan' => 'Setelah dibajak, tanah masih berbentuk bongkahan besar. Garu menghaluskan bongkahan dan meratakan tanah sehingga siap dibuat bedengan.',
            ],
            [
                'tanya' => 'Tanah yang terlalu basah dan becek sebaiknya tidak diolah dengan traktor karena ...',
                'pilihan' => ['Tanah menjadi terlalu gembur dan tidak dapat ditanami', 'Gulma otomatis hilang seluruhnya', 'Alat tidak memerlukan perawatan lagi', 'Dapat merusak struktur tanah dan membuat traktor sulit bergerak atau terbenam'],
                'jawaban' => 3,
                'pembahasan' => 'Mengolah tanah saat becek memadatkan dan merusak struktur tanah, serta membahayakan operasi mesin. Sebaiknya tunggu sampai tanah cukup lembap namun tidak becek.',
            ],
            [
                'tanya' => 'Tindakan keselamatan kerja yang benar saat mengoperasikan alat pengolahan tanah adalah ...',
                'pilihan' => ['Meninggalkan alat dalam keadaan menyala saat beristirahat', 'Memakai alat pelindung diri seperti sepatu dan sarung tangan serta mengikuti petunjuk penggunaan alat', 'Membuka bagian pengaman agar kerja lebih cepat', 'Mengoperasikan alat tanpa memeriksa kondisinya'],
                'jawaban' => 1,
                'pembahasan' => 'K3 bertujuan mencegah kecelakaan melalui penggunaan alat yang benar, pemakaian alat pelindung diri, dan pemeriksaan peralatan. Setelah selesai, alat juga harus dibersihkan dan disimpan dengan aman.',
            ],
        ],
    ],

    '05' => [
        'judul' => 'Pola Pengolahan Tanah',
        'kategori' => 'Teknik dan Efisiensi',
        'sapaan' => 'Hai, Sobat Tani! 🌾 Selamat datang di latihan soal pola pengolahan tanah. Siap menguji pengetahuanmu?',
        'soal' => [
            [
                'tanya' => 'Tujuan menerapkan pola pengolahan tanah yang baik adalah ...',
                'pilihan' => ['Agar pekerjaan dilakukan acak sesuai suasana hati', 'Agar alat cepat rusak sehingga sering diganti', 'Agar bagian tertentu lahan sengaja tidak diolah', 'Agar pekerjaan berjalan teratur, efektif, dan efisien'],
                'jawaban' => 3,
                'pembahasan' => 'Pola kerja yang jelas menghemat waktu, tenaga, dan biaya, serta memastikan seluruh lahan terolah dengan baik.',
            ],
            [
                'tanya' => 'Urutan kerja pengolahan tanah yang paling tepat adalah ...',
                'pilihan' => ['Pembuatan bedengan, pembajakan, pembersihan lahan, penggaruan', 'Pembersihan lahan, pembajakan, penggaruan dan perataan, pembuatan bedengan dan saluran drainase', 'Penggaruan, pembersihan lahan, pembuatan bedengan, pembajakan', 'Pembajakan, pembuatan saluran drainase, penggaruan, pembersihan lahan'],
                'jawaban' => 1,
                'pembahasan' => 'Lahan dibersihkan lebih dulu, lalu tanah dibalik (bajak), dihaluskan dan diratakan (garu), baru dibentuk menjadi bedengan lengkap dengan saluran drainase.',
            ],
            [
                'tanya' => 'Pengolahan tanah tahap awal yang memotong dan membalik tanah (pembajakan) disebut ...',
                'pilihan' => ['Pengolahan tanah primer', 'Pengolahan tanah sekunder', 'Penanganan pascapanen', 'Persemaian'],
                'jawaban' => 0,
                'pembahasan' => 'Pengolahan primer adalah pengolahan awal untuk memotong dan membalik tanah. Pengolahan sekunder menyusul untuk menghaluskan dan meratakan. Pascapanen dan persemaian bukan tahap pengolahan tanah.',
            ],
            [
                'tanya' => 'Jalur pengolahan tanah dibuat sedikit saling menumpuk agar ...',
                'pilihan' => ['Waktu kerja menjadi dua kali lebih lama', 'Tanah menjadi semakin padat', 'Seluruh bagian lahan terolah merata dan tidak ada bagian yang terlewat', 'Gulma di tepi lahan dibiarkan tumbuh'],
                'jawaban' => 2,
                'pembahasan' => 'Jika jalur kerja tidak bersambung, akan tersisa strip tanah yang belum terolah. Sedikit tumpang tindih memastikan seluruh lahan tergarap.',
            ],
            [
                'tanya' => 'Pada lahan miring, pengolahan tanah sebaiknya mengikuti garis kontur karena ...',
                'pilihan' => ['Air dan tanah menjadi lebih mudah mengalir ke bawah', 'Dapat mengurangi aliran air yang membawa tanah sehingga erosi berkurang', 'Lahan tidak perlu diolah sama sekali', 'Tanaman akan tumbuh tanpa membutuhkan air'],
                'jawaban' => 1,
                'pembahasan' => 'Alur yang memotong lereng menahan aliran air permukaan, sehingga tanah subur tidak mudah terbawa air. Pengolahan searah lereng justru mempercepat erosi.',
            ],
        ],
    ],
];