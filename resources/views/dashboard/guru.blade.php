<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru - AgroLoka</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f7f5eb;
            color: #354b32;
            margin-left: 270px;
            width: calc(100% - 270px);
        }

        .container {
            max-width: 1250px;
            margin: 35px auto;
            padding: 0 25px;
        }

        .welcome {
            background: linear-gradient(120deg, #244b32, #527b4b);
            color: white;
            border-radius: 22px;
            padding: 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            overflow: hidden;
        }

        .welcome h1 {
            font-size: 30px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #e5eee2;
            line-height: 1.7;
            max-width: 650px;
        }

        .welcome .teacher-icon {
            font-size: 85px;
        }

        .section-title {
            margin: 32px 0 17px;
            font-size: 21px;
            font-weight: 900;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 17px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 17px;
            border: 1px solid #e9e4d4;
            box-shadow: 0 5px 18px rgba(50, 70, 40, .04);
        }

        .stat-icon {
            font-size: 28px;
            margin-bottom: 12px;
        }

        .stat-card h2 {
            color: #315b37;
            font-size: 29px;
            font-weight: 900;
        }

        .stat-card p {
            color: #858b79;
            font-size: 13px;
            font-weight: 800;
            margin-top: 4px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .panel {
            background: white;
            border: 1px solid #e9e4d4;
            border-radius: 17px;
            padding: 23px;
            min-width: 0;
        }

        .panel h3 {
            font-size: 17px;
            margin-bottom: 18px;
            font-weight: 900;
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 13px 0;
            border-bottom: 1px solid #eeeadd;
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .data-name {
            font-size: 14px;
            font-weight: 800;
        }

        .data-email {
            font-size: 12px;
            color: #858b79;
            margin-top: 3px;
            word-break: break-word;
        }

        .data-value {
            font-size: 14px;
            font-weight: 900;
            color: #315b37;
            white-space: nowrap;
        }

        .empty {
            color: #858b79;
            font-size: 13px;
            padding: 15px 0;
        }

        .quick-menu {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .quick-card {
            display: block;
            background: white;
            border: 1px solid #e9e4d4;
            border-radius: 16px;
            padding: 22px;
            text-decoration: none;
            color: #354b32;
            transition: .2s;
        }

        .quick-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(50, 70, 40, .08);
        }

        .quick-icon {
            font-size: 30px;
            margin-bottom: 12px;
        }

        .quick-card h3 {
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 6px;
        }

        .quick-card p {
            font-size: 12px;
            color: #858b79;
            line-height: 1.5;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #858b79;
            font-size: 12px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-menu {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 900px) {
            body {
                margin-left: 0;
                width: 100%;
            }

            .container {
                padding-top: 55px;
            }
        }

        @media(max-width: 650px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .quick-menu {
                grid-template-columns: 1fr;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 23px;
            }

            .welcome .teacher-icon {
                font-size: 55px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-card h2 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.partials.sidebar')

    <main class="container">

        <section class="welcome">
            <div>
                <h1>Selamat Datang, {{ $guru->name }}! 👨‍🏫</h1>
                <p>
                    Selamat datang di Dashboard Guru AgroLoka.
                    Pantau aktivitas belajar siswa, kelola soal kuis,
                    dan lihat perkembangan hasil pembelajaran.
                </p>
            </div>

            <div class="teacher-icon">🌾</div>
        </section>

        <h2 class="section-title">Ringkasan Dashboard</h2>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">👨‍🎓</div>
                <h2>{{ $jumlahSiswa }}</h2>
                <p>Siswa Terdaftar</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📝</div>
                <h2>{{ $jumlahSoal }}</h2>
                <p>Jumlah Soal Kuis</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <h2>{{ $jumlahHasilKuis }}</h2>
                <p>Hasil Kuis Tersimpan</p>
            </div>

            <div class="stat-card">
                <div class="stat-icon">⭐</div>
                <h2>{{ number_format((float) $rataRataNilai, 1) }}</h2>
                <p>Rata-rata Nilai Kuis</p>
            </div>

        </section>

        <h2 class="section-title">Menu Pengelolaan</h2>

        <section class="quick-menu">

            <a href="#data-siswa" class="quick-card">
                <div class="quick-icon">👨‍🎓</div>
                <h3>Data Siswa</h3>
                <p>Lihat daftar siswa yang telah terdaftar di AgroLoka.</p>
            </a>

            <a href="#hasil-kuis" class="quick-card">
                <div class="quick-icon">📈</div>
                <h3>Hasil Belajar</h3>
                <p>Pantau hasil dan nilai kuis latihan siswa.</p>
            </a>

            <a href="#pengelolaan-kuis" class="quick-card">
                <div class="quick-icon">📋</div>
                <h3>Pengelolaan Kuis</h3>
                <p>Kelola pertanyaan dan pilihan jawaban kuis latihan.</p>
            </a>

        </section>

        <h2 class="section-title" id="data-siswa">Siswa Terbaru</h2>

        <section class="panel">
            <h3>Daftar Siswa Terdaftar</h3>

            @forelse($siswaTerbaru as $siswa)
                <div class="data-row">
                    <div>
                        <div class="data-name">{{ $siswa->name }}</div>
                        <div class="data-email">{{ $siswa->email }}</div>
                    </div>

                    <span class="data-value">Siswa</span>
                </div>
            @empty
                <p class="empty">Belum ada siswa yang terdaftar.</p>
            @endforelse
        </section>

        <h2 class="section-title" id="hasil-kuis">Hasil Kuis Terbaru</h2>

        <section class="panel">
            <h3>Riwayat Nilai Siswa</h3>

            @forelse($hasilTerbaru as $hasil)
                <div class="data-row">
                    <div>
                        <div class="data-name">{{ $hasil->name }}</div>
                        <div class="data-email">
                            Bab {{ $hasil->bab }}
                            ·
                            {{ \Illuminate\Support\Carbon::parse($hasil->created_at)->format('d-m-Y') }}
                        </div>
                    </div>

                    <span class="data-value">
                        {{ number_format((float) $hasil->nilai, 1) }}
                    </span>
                </div>
            @empty
                <p class="empty">
                    Belum ada hasil kuis yang tersimpan.
                </p>
            @endforelse
        </section>

        <h2 class="section-title" id="pengelolaan-kuis">Pengelolaan Kuis</h2>

        <section class="panel">
            <h3>Kelola Soal Latihan</h3>
            <p class="empty">
                Bagian pengelolaan soal akan kita sambungkan pada tahap berikutnya.
                Untuk sementara, dashboard ini menampilkan ringkasan data yang tersedia.
            </p>
        </section>

        <footer>
            © {{ date('Y') }} AgroLoka - Dashboard Guru
        </footer>

    </main>

</body>
</html>
