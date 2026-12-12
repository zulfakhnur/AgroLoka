<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pembelajaran | AgroLoka</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #285c3a;
            --dark: #19452b;
            --light-green: #e7f0df;
            --cream: #f7f1e3;
            --white: #fffdf7;
            --brown: #8b6245;
            --text: #354438;
            --muted: #778477;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Nunito', sans-serif;
            background: var(--cream);
            color: var(--text);
            margin-left: 270px;
        }

        a { text-decoration: none; color: inherit; }

        .navbar {
            height: 76px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 7%;
            box-shadow: 0 3px 20px rgba(39, 75, 45, .06);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--green);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 900;
            font-size: 21px;
        }

        .brand-icon {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: var(--light-green);
            font-size: 23px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
            font-weight: 800;
            font-size: 14px;
        }

        .nav-links a { color: #637264; }
        .nav-links a.active, .nav-links a:hover { color: var(--green); }

        .nav-account {
            background: var(--green);
            color: white !important;
            padding: 11px 19px;
            border-radius: 30px;
        }

        .hero {
            background: linear-gradient(120deg, #19452b 0%, #2e6940 65%, #598454 100%);
            padding: 65px 7% 75px;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .hero::before, .hero::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.055);
        }

        .hero::before { width: 400px; height: 400px; right: -100px; top: -180px; }
        .hero::after { width: 250px; height: 250px; right: 25%; bottom: -180px; }

        .hero-content {
            max-width: 1200px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.35fr .65fr;
            align-items: center;
            gap: 35px;
            position: relative;
            z-index: 1;
        }

        .eyebrow {
            display: inline-block;
            padding: 8px 15px;
            border-radius: 30px;
            background: rgba(255,255,255,.14);
            color: #e6f2d9;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1.3px;
            margin-bottom: 19px;
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(32px, 4.5vw, 51px);
            line-height: 1.16;
            font-weight: 900;
            max-width: 700px;
            margin-bottom: 17px;
        }

        .hero p {
            max-width: 620px;
            line-height: 1.8;
            color: #e1ebdc;
            font-size: 16px;
        }

        .hero-character {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 210px;
        }

        .farmer {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background: #f3e8c9;
            border: 8px solid rgba(255,255,255,.25);
            display: grid;
            place-items: center;
            font-size: 100px;
            box-shadow: 0 15px 35px rgba(0,0,0,.15);
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .speech {
            max-width: 1200px;
            margin: -25px auto 0;
            position: relative;
            z-index: 2;
            padding: 0 7%;
        }

        .speech-inner {
            background: var(--white);
            border-radius: 20px;
            padding: 19px 25px;
            display: flex;
            align-items: center;
            gap: 17px;
            box-shadow: 0 12px 35px rgba(46, 73, 43, .09);
        }

        .speech-avatar {
            width: 57px;
            height: 57px;
            flex-shrink: 0;
            border-radius: 17px;
            background: #f3e8c9;
            display: grid;
            place-items: center;
            font-size: 36px;
        }

        .speech strong { color: var(--green); font-size: 14px; }
        .speech p { color: #687668; font-size: 14px; line-height: 1.6; margin-top: 3px; }

        .main {
            max-width: 1200px;
            padding: 55px 7% 80px;
            margin: auto;
        }

        .section-heading {
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 27px;
        }

        .section-heading small {
            color: var(--brown);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 11px;
            font-weight: 900;
        }

        .section-heading h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--dark);
            font-size: 28px;
            margin-top: 5px;
        }

        .section-heading p {
            color: var(--muted);
            font-size: 13px;
            margin-top: 6px;
        }

        .lesson-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .lesson-card {
            background: var(--white);
            border-radius: 21px;
            padding: 25px;
            border: 1px solid #e9e4d6;
            transition: .25s ease;
            display: flex;
            flex-direction: column;
            min-height: 255px;
        }

        .lesson-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(40, 92, 58, .10);
            border-color: #c8d9c3;
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 17px;
        }

        .lesson-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: var(--light-green);
            display: grid;
            place-items: center;
            font-size: 30px;
        }

        .lesson-number {
            font-size: 12px;
            font-weight: 900;
            color: #a3ad9e;
            letter-spacing: 1px;
        }

        .lesson-category {
            display: inline-block;
            color: var(--green);
            background: #edf4e8;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 900;
            margin-bottom: 10px;
            width: fit-content;
        }

        .lesson-card h3 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px;
            color: var(--dark);
            margin-bottom: 9px;
        }

        .lesson-card p {
            color: var(--muted);
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 17px;
        }

        .card-bottom {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #eeeade;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .duration {
            color: #879184;
            font-size: 12px;
            font-weight: 800;
        }

        .start-button {
            background: var(--green);
            color: white;
            border-radius: 30px;
            padding: 10px 17px;
            font-size: 12px;
            font-weight: 900;
            transition: .2s;
        }

        .start-button:hover { background: var(--dark); }

        .bottom-note {
            margin-top: 35px;
            background: #e9efdf;
            border: 1px solid #dce7d2;
            border-radius: 20px;
            padding: 22px 25px;
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .bottom-note span { font-size: 35px; }
        .bottom-note h3 { color: var(--dark); font-size: 15px; margin-bottom: 4px; }
        .bottom-note p { color: #6d7c6a; font-size: 13px; line-height: 1.6; }

        footer {
            background: var(--dark);
            color: #dce8d7;
            text-align: center;
            padding: 25px 7%;
            font-size: 12px;
            line-height: 1.8;
        }

        @media(max-width: 900px) {
            body { margin-left: 0; }
        }

        @media(max-width: 750px) {
            .navbar { padding: 0 5%; height: 68px; }
            .nav-links { gap: 13px; font-size: 12px; }
            .nav-account { padding: 9px 12px; }
            .brand { font-size: 17px; }
            .brand-icon { width: 36px; height: 36px; }
            .hero { padding: 48px 6% 60px; }
            .hero-content { grid-template-columns: 1fr; }
            .hero-character { display: none; }
            .hero h1 { font-size: 35px; }
            .speech { padding: 0 5%; }
            .speech-inner { padding: 15px; }
            .main { padding: 45px 5% 60px; }
            .lesson-grid { grid-template-columns: 1fr; }
            .section-heading { align-items: start; flex-direction: column; }
        }

        @media(max-width: 420px) {
            .nav-links { gap: 9px; }
            .nav-links a { font-size: 11px; }
            .brand { font-size: 15px; gap: 6px; }
        }
    </style>
</head>
<body>

@include('layouts.partials.sidebar')

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">🌿</span>
        <span>AgroLoka</span>
    </a>

    <div class="nav-links">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('materi.index') }}" class="active">Materi</a>
        <form action="{{ route('keluar') }}" method="POST" style="display:inline;">
            @csrf
            <button type="submit" class="nav-account" style="border:0;cursor:pointer;font-family:inherit;">Keluar</button>
        </form>
    </div>
</nav>

<header class="hero">
    <div class="hero-content">
        <div>
            <span class="eyebrow">RUANG BELAJAR AGROLOKA</span>
            <h1>Belajar Mengolah Tanah Bersama Pak Tani!</h1>
            <p>
                Yuk, kenali cara mempersiapkan lahan pertanian yang baik.
                Pak Tani akan menemani perjalanan belajarmu melalui cerita,
                penjelasan, dan contoh kegiatan pertanian.
            </p>
        </div>

        <div class="hero-character">
            <div class="farmer">🧑‍🌾</div>
        </div>
    </div>
</header>

<div class="speech">
    <div class="speech-inner">
        <div class="speech-avatar">🧑‍🌾</div>
        <div>
            <strong>Pak Tani berkata:</strong>
            <p>
                "Halo, teman-teman! Siapkan semangat belajarnya, ya.
                Kita akan mempelajari pengolahan tanah dari awal sampai lahan siap ditanami.
                Ayo, pilih materi yang ingin kamu pelajari!"
            </p>
        </div>
    </div>
</div>

<main class="main">
    <div class="section-heading">
        <div>
            <small>Materi Pembelajaran</small>
            <h2>Jelajahi Materi</h2>
            <p>Pilih salah satu pembelajaran untuk memulai petualanganmu.</p>
        </div>
    </div>

    <div class="lesson-grid">
        @foreach($subbabs as $subbab)
            <article class="lesson-card">
                <div class="card-top">
                    <div class="lesson-icon">{{ $subbab['ikon'] }}</div>
                    <span class="lesson-number">MATERI {{ $subbab['nomor'] }}</span>
                </div>

                <span class="lesson-category">{{ $subbab['kategori'] }}</span>
                <h3>{{ $subbab['judul'] }}</h3>
                <p>{{ $subbab['deskripsi'] }}</p>

                <div class="card-bottom">
                    <span class="duration">◷ {{ $subbab['durasi'] }}</span>
                    <a href="{{ route('materi.show', $subbab['slug']) }}" class="start-button">
                        Mulai Belajar →
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <div class="bottom-note">
        <span>🌻</span>
        <div>
            <h3>Pesan dari Pak Tani</h3>
            <p>
                "Jangan terburu-buru saat belajar. Pahami setiap materi,
                perhatikan contoh yang diberikan, dan ingat bahwa menjaga tanah
                berarti menjaga masa depan pertanian."
            </p>
        </div>
    </div>
</main>

<footer>
    <strong>AgroLoka</strong><br>
    Belajar pertanian, memahami tanah, dan menumbuhkan masa depan.
</footer>

</body>
</html>
