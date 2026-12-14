<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru | AgroLoka</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    @vite('resources/js/app.js')

    <style>
        :root {
            --green: #244b32;
            --green-dark: #183a25;
            --green-light: #eaf2e9;
            --cream: #f8f5ec;
            --gold: #e8c88c;
            --brown: #806342;
            --text: #26372b;
            --muted: #849087;
            --white: #fff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f5f7f3;
            color: var(--text);
        }

        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--green);
            color: white;
            padding: 27px 19px;
            display: flex;
            flex-direction: column;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 8px 28px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            background: var(--gold);
            color: var(--green);
            border-radius: 14px;
            font-size: 25px;
        }

        .brand h2 {
            font-size: 21px;
            font-weight: 900;
        }

        .brand small {
            color: #d5e3d6;
            font-size: 11px;
        }

        .profile {
            margin: 25px 0;
            padding: 15px;
            background: rgba(255,255,255,.09);
            border-radius: 15px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 43px;
            height: 43px;
            border-radius: 50%;
            background: var(--gold);
            color: var(--green);
            display: grid;
            place-items: center;
            font-weight: 900;
            font-size: 19px;
        }

        .profile strong {
            display: block;
            font-size: 13px;
        }

        .profile small {
            color: #d5e3d6;
            font-size: 11px;
        }

        .menu-label {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #b9cdbd;
            font-weight: 900;
            margin: 13px 10px;
        }

        .menu a {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 13px 14px;
            margin-bottom: 7px;
            color: #e7eee8;
            text-decoration: none;
            border-radius: 11px;
            font-size: 13px;
            font-weight: 800;
            transition: .2s;
        }

        .menu a:hover,
        .menu a.active {
            background: var(--gold);
            color: var(--green-dark);
        }

        .menu-icon {
            font-size: 19px;
            width: 23px;
            text-align: center;
        }

        .logout {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid rgba(255,255,255,.15);
        }

        .logout button {
            width: 100%;
            border: 0;
            padding: 13px;
            background: rgba(255,255,255,.1);
            color: white;
            border-radius: 11px;
            font-family: inherit;
            font-weight: 800;
            cursor: pointer;
        }

        .logout button:hover {
            background: #a64d40;
        }

        .main {
            margin-left: 260px;
            padding: 30px 36px;
            min-height: 100vh;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 27px;
            gap: 15px;
        }

        .topbar h1 {
            font-size: 25px;
            font-weight: 900;
        }

        .topbar p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 3px;
        }

        .role-badge {
            background: var(--green-light);
            color: var(--green);
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 900;
        }

        .welcome {
            background: linear-gradient(115deg, #244b32, #3c7048);
            border-radius: 20px;
            padding: 30px;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            overflow: hidden;
            margin-bottom: 27px;
            min-height: 175px;
        }

        .welcome h2 {
            font-size: 25px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #e2ede2;
            font-size: 13px;
            max-width: 500px;
            line-height: 1.7;
        }

        .welcome-icon {
            font-size: 75px;
            opacity: .9;
            padding: 0 25px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 900;
            margin: 26px 0 15px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            border: 1px solid #edf0eb;
            box-shadow: 0 5px 18px rgba(28,55,34,.035);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-icon {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            background: var(--green-light);
            font-size: 20px;
        }

        .stat-card small {
            color: var(--muted);
            font-size: 12px;
            font-weight: 700;
        }

        .stat-card h3 {
            font-size: 27px;
            font-weight: 900;
            margin-top: 5px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.2fr .8fr;
            gap: 18px;
            margin-top: 18px;
        }

        .panel {
            background: white;
            border: 1px solid #edf0eb;
            border-radius: 17px;
            padding: 22px;
            min-width: 0;
        }

        .panel h3 {
            font-size: 16px;
            font-weight: 900;
            margin-bottom: 17px;
        }

        .student {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding: 12px 0;
            border-bottom: 1px solid #f0f2ee;
        }

        .student:last-child {
            border-bottom: 0;
        }

        .student-info {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .student-avatar {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #edf3e9;
            display: grid;
            place-items: center;
            color: var(--green);
            font-weight: 900;
        }

        .student strong {
            display: block;
            font-size: 12px;
        }

        .student small {
            color: var(--muted);
            font-size: 11px;
            overflow-wrap: anywhere;
        }

        .score {
            background: #edf5e9;
            color: var(--green);
            padding: 6px 10px;
            border-radius: 20px;
            font-weight: 900;
            font-size: 11px;
            white-space: nowrap;
        }

        .empty {
            color: var(--muted);
            font-size: 13px;
            padding: 15px 0;
        }

        .quick-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .quick-card {
            display: block;
            text-decoration: none;
            background: white;
            border: 1px solid #edf0eb;
            padding: 20px;
            border-radius: 15px;
            color: var(--text);
            transition: .2s;
        }

        .quick-card:hover {
            border-color: #8da88f;
            transform: translateY(-3px);
            box-shadow: 0 7px 18px rgba(28,55,34,.07);
        }

        .quick-card span {
            font-size: 25px;
        }

        .quick-card h4 {
            font-size: 13px;
            margin-top: 12px;
            font-weight: 900;
        }

        .quick-card p {
            font-size: 11px;
            color: var(--muted);
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            color: var(--muted);
            font-size: 11px;
            padding: 30px 0 10px;
        }

        @media(max-width: 1100px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 220px;
            }

            .main {
                margin-left: 220px;
                padding: 25px 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 650px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                min-height: auto;
            }

            .profile {
                margin: 15px 0;
            }

            .logout {
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 20px 15px;
            }

            .welcome {
                padding: 23px;
            }

            .welcome h2 {
                font-size: 20px;
            }

            .welcome-icon {
                font-size: 48px;
                padding: 0;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 14px;
            }

            .stat-card h3 {
                font-size: 23px;
            }

            .quick-grid {
                grid-template-columns: 1fr;
            }

            .topbar h1 {
                font-size: 21px;
            }
        }

        .chart-box {
            position: relative;
            height: 320px;
        }
        .chart-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-top: 18px;
        }

        .chart-grid .chart-box {
            height: 260px;
        }

        @media(max-width: 850px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

@include('dashboard.partials.sidebar')

<main class="main" id="dashboard">

    <header class="topbar">
        <div>
            <h1>Dashboard Guru</h1>
            <p>Panel pemantauan dan pengelolaan pembelajaran AgroLoka.</p>
        </div>

        <div class="role-badge">● AKUN GURU</div>
    </header>

    <section class="welcome">
        <div>
            <h2>Selamat Datang, {{ $guru->name }}! 👋</h2>
            <p>
                Selamat datang di panel guru AgroLoka. Pantau perkembangan
                siswa, kelola soal kuis, dan lihat hasil pembelajaran
                melalui halaman ini.
            </p>
        </div>
        <div class="welcome-icon">👩‍🌾</div>
    </section>

    <h3 class="section-title">Ringkasan Pembelajaran</h3>

    <section class="stats">

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">👥</div>
                <small>DATA SISWA</small>
            </div>
            <h3>{{ number_format($jumlahSiswa) }}</h3>
            <small>Total siswa terdaftar</small>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">📝</div>
                <small>BANK SOAL</small>
            </div>
            <h3>{{ number_format($jumlahSoal) }}</h3>
            <small>Total soal tersimpan</small>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">📊</div>
                <small>HASIL KUIS</small>
            </div>
            <h3>{{ number_format($jumlahHasilKuis) }}</h3>
            <small>Hasil kuis tersimpan</small>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <div class="stat-icon">⭐</div>
                <small>RATA-RATA NILAI</small>
            </div>
            <h3>{{ number_format((float) $rataRataNilai, 1) }}</h3>
            <small>Nilai keseluruhan siswa</small>
        </div>

    </section>

    <h3 class="section-title" id="pengelolaan">Menu Pengelolaan</h3>

    <section class="quick-grid">

        <a href="{{ route('guru.siswa') }}" class="quick-card">
            <span>👥</span>
            <h4>Data Siswa</h4>
            <p>Lihat daftar akun siswa terdaftar.</p>
        </a>

        <a href="{{ route('guru.soal.index') }}" class="quick-card">
            <span>📝</span>
            <h4>Kelola Soal Kuis</h4>
            <p>Bagian pengelolaan soal kuis.</p>
        </a>

        <a href="#hasil" class="quick-card">
            <span>📈</span>
            <h4>Hasil Belajar</h4>
            <p>Pantau nilai dan hasil kuis siswa.</p>
        </a>

        <a href="{{ route('guru.nilai.ekspor') }}" class="quick-card">
            <span>📊</span>
            <h4>Rekap Semua Nilai</h4>
            <p>Unduh Excel: rekap per siswa, evaluasi, dan latihan.</p>
        </a>

        <a href="{{ route('guru.evaluasi.ekspor') }}" class="quick-card">
            <span>🎯</span>
            <h4>Nilai Evaluasi</h4>
            <p>Unduh nilai evaluasi siswa (Excel).</p>
        </a>

        <a href="{{ route('guru.latihan.ekspor') }}" class="quick-card">
            <span>📝</span>
            <h4>Nilai Latihan</h4>
            <p>Unduh nilai latihan semua sub bab (Excel).</p>
        </a>

    </section>

    <section class="chart-grid">

        <div class="panel">
            <h3>📈 Rata-rata Nilai Latihan per Bab</h3>
            <div class="chart-box">
                <canvas id="grafikLatihan"></canvas>
            </div>
        </div>

        <div class="panel">
            <h3>🎯 Kelulusan Evaluasi</h3>
            <div class="chart-box">
                <canvas id="grafikEvaluasi"></canvas>
            </div>
        </div>

    </section>

    <section class="content-grid">
    
        <div class="panel" id="data-siswa-lama">
            <h3>👥 Siswa Terbaru</h3>

            @forelse ($siswaTerbaru as $siswa)
                <div class="student">
                    <div class="student-info">
                        <div class="student-avatar">
                            {{ strtoupper(substr($siswa->name, 0, 1)) }}
                        </div>
                        <div>
                            <strong>{{ $siswa->name }}</strong>
                            <small>{{ $siswa->email }}</small>
                        </div>
                    </div>
                    <span class="score">Siswa</span>
                </div>
            @empty
                <p class="empty">Belum ada siswa yang terdaftar.</p>
            @endforelse
        </div>

        <div class="panel" id="hasil">
            <h3>📊 Hasil Kuis Terbaru</h3>

            @forelse ($hasilTerbaru as $hasil)
                <div class="student">
                    <div class="student-info">
                        <div class="student-avatar">📚</div>
                        <div>
                            <strong>{{ $hasil->name }}</strong>
                            <small>Bab {{ $hasil->bab }}</small>
                        </div>
                    </div>
                    <span class="score">
                        {{ number_format((float) $hasil->nilai, 1) }}
                    </span>
                </div>
            @empty
                <p class="empty">
                    Belum ada data hasil kuis yang tersimpan.
                </p>
            @endforelse
        </div>

    </section>

    <div class="footer">
        © {{ date('Y') }} AgroLoka — Panel Pengelolaan Guru
    </div>

</main>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        Chart.defaults.font.family = "'Nunito', sans-serif";

        const hijau = '#3c7048';
        const biru = '#257de0';
        const oranye = '#f47230';

        // 1. Rata-rata nilai latihan per bab
        const latihan = @json($grafikLatihan);

        new Chart(document.getElementById('grafikLatihan'), {
            type: 'bar',
            data: {
                labels: latihan.label,
                datasets: [{
                    label: 'Rata-rata nilai',
                    data: latihan.nilai,
                    backgroundColor: hijau,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, max: 100 } }
            }
        });

        // 2. Kelulusan evaluasi
        const evaluasi = @json($grafikEvaluasi);

        new Chart(document.getElementById('grafikEvaluasi'), {
            type: 'doughnut',
            data: {
                labels: evaluasi.label,
                datasets: [{
                    data: evaluasi.nilai,
                    backgroundColor: [biru, oranye],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 10, boxHeight: 10 }
                    }
                }
            }
        });
    });
</script>

</body>
</html>
