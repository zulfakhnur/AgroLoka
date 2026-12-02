<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard AgroLoka</title>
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
        }

        .navbar {
            background: #315b37;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .brand span {
            color: #e8c88c;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-right a {
            color: white;
            text-decoration: none;
            font-weight: 700;
        }

        .logout {
            background: #e9c58b;
            color: #354b32 !important;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 800;
        }

        .container {
            max-width: 1200px;
            margin: 35px auto;
            padding: 0 22px;
        }

        .welcome {
            background: linear-gradient(120deg, #315b37, #527b4b);
            color: white;
            border-radius: 22px;
            padding: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            overflow: hidden;
        }

        .welcome h1 {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #e8efdf;
            line-height: 1.7;
        }

        .welcome .farmer {
            font-size: 90px;
        }

        .section-title {
            margin: 35px 0 18px;
            font-size: 23px;
            font-weight: 900;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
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
            font-size: 28px;
            color: #315b37;
        }

        .stat-card p {
            color: #858b79;
            font-size: 14px;
            font-weight: 700;
        }

        .material-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 18px;
        }

        .material-header a {
            background: #315b37;
            color: white;
            padding: 11px 19px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 800;
        }

        .materials {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .material-card {
            background: white;
            padding: 24px;
            border-radius: 17px;
            border: 1px solid #e9e4d4;
            display: flex;
            gap: 18px;
            align-items: center;
            transition: .2s;
        }

        .material-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(50, 70, 40, .08);
        }

        .material-number {
            width: 52px;
            height: 52px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #eaf0df;
            color: #315b37;
            border-radius: 15px;
            font-size: 21px;
            font-weight: 900;
        }

        .material-info {
            flex: 1;
        }

        .material-info h3 {
            font-size: 16px;
            margin-bottom: 6px;
        }

        .material-info p {
            color: #858b79;
            font-size: 13px;
        }

        .material-link {
            color: #527b4b;
            text-decoration: none;
            font-weight: 900;
            white-space: nowrap;
        }

        .empty {
            background: white;
            border-radius: 15px;
            padding: 25px;
            color: #777;
        }

        footer {
            text-align: center;
            padding: 30px 15px;
            color: #858b79;
            font-size: 13px;
        }

        @media(max-width: 800px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .materials {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 550px) {
            .navbar {
                padding: 15px 5%;
            }

            .brand {
                font-size: 20px;
            }

            .nav-right {
                gap: 10px;
            }

            .nav-right span {
                display: none;
            }

            .welcome {
                padding: 25px;
            }

            .welcome h1 {
                font-size: 24px;
            }

            .welcome .farmer {
                font-size: 55px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 17px;
            }

            .material-card {
                padding: 17px;
            }

            .material-header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <div class="brand">AGRO<span>LOKA</span></div>

    <div class="nav-right">
        <span>{{ $user->name }}</span>

        <form action="{{ route('keluar') }}" method="POST">
            @csrf
            <button type="submit" class="logout">Keluar</button>
        </form>
    </div>
</nav>

<main class="container">

    <section class="welcome">
        <div>
            <h1>Selamat Datang, {{ $user->name }}! 🌱</h1>
            <p>
                Selamat belajar di AgroLoka. Mari kenali teknik pengolahan
                tanah yang baik bersama Pak Tani dan tingkatkan pengetahuan
                pertanianmu!
            </p>
        </div>

        <div class="farmer">🧑‍🌾</div>
    </section>

    <h2 class="section-title">Ringkasan Pembelajaran</h2>

    <section class="stats">
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <h2>{{ $jumlahSubbab }}</h2>
            <p>Materi Pembelajaran</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">📖</div>
            <h2>{{ $jumlahMateri }}</h2>
            <p>Jumlah Pembahasan</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">✏️</div>
            <h2>{{ $jumlahPercobaan }}</h2>
            <p>Jumlah Percobaan</p>
        </div>

        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <h2>{{ number_format((float) $rataRataNilai, 1) }}</h2>
            <p>Rata-rata Nilai</p>
        </div>
    </section>

    <div class="material-header">
        <h2 class="section-title">Materi Pembelajaran</h2>
        <a href="{{ route('materi.index') }}">Lihat Semua Materi →</a>
    </div>

    <section class="materials">
        @forelse($subbabs as $subbab)
            <article class="material-card">
                <div class="material-number">
                    {{ $subbab['urutan'] }}
                </div>

                <div class="material-info">
                    <h3>{{ $subbab['judul'] }}</h3>
                    <p>Materi Pengolahan Tanah</p>
                </div>

                <a
                    class="material-link"
                    href="{{ route('materi.show', $subbab['slug']) }}"
                >
                    Pelajari →
                </a>
            </article>
        @empty
            <div class="empty">
                Belum ada materi pembelajaran.
            </div>
        @endforelse
    </section>

</main>

<footer>
    © {{ date('Y') }} AgroLoka — Belajar Pertanian, Membangun Masa Depan.
</footer>

</body>
</html>
