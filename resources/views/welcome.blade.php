<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgroLoka - Belajar Pengolahan Tanah</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #FFFCF4;
            color: #263D2D;
        }

        .navbar {
            width: 100%;
            padding: 18px 8%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #FFFCF4;
            border-bottom: 1px solid #E9E3D5;
            position: relative;
            z-index: 10;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #285C3A;
            font-size: 25px;
            font-weight: 800;
            text-decoration: none;
        }

        .brand-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #285C3A;
            color: white;
            border-radius: 13px;
            font-size: 24px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
        }

        .nav-links a {
            color: #526354;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: .2s;
        }

        .nav-links a:hover {
            color: #285C3A;
        }

        .nav-links .nav-button {
            background: #285C3A;
            color: white;
            padding: 12px 23px;
            border-radius: 9px;
        }

        .nav-links .nav-button:hover {
            background: #19452B;
            color: white;
        }

        .hero {
            min-height: 650px;
            padding: 90px 8%;
            display: grid;
            grid-template-columns: 1.15fr .85fr;
            align-items: center;
            gap: 55px;
            position: relative;
            overflow: hidden;

            background:
                linear-gradient(
                    90deg,
                    rgba(15, 48, 31, .88),
                    rgba(15, 48, 31, .68),
                    rgba(15, 48, 31, .30)
                ),
                url('https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=2000&q=90');

            background-size: cover;
            background-position: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-block;
            background: rgba(245, 238, 220, .18);
            color: #F5EEDC;
            padding: 10px 17px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,.3);
        }

        .hero h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(40px, 5vw, 65px);
            line-height: 1.15;
            color: #FFFCF4;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: #E7C99B;
        }

        .hero p {
            font-size: 16px;
            line-height: 1.9;
            color: #F0F1E9;
            max-width: 550px;
            margin-bottom: 32px;
        }

        .hero-buttons {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-primary {
            display: inline-block;
            background: #D7A66E;
            color: #263D2D;
            padding: 15px 25px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 800;
            transition: .2s;
        }

        .btn-primary:hover {
            background: #E7C99B;
            transform: translateY(-2px);
        }

        .btn-secondary {
            display: inline-block;
            border: 1px solid rgba(255,255,255,.65);
            color: white;
            padding: 14px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: .2s;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,.15);
        }

        .hero-image {
            min-height: 390px;
            border-radius: 25px;
            background:
                linear-gradient(180deg, transparent, rgba(15,48,31,.15)),
                url('https://images.unsplash.com/photo-1448375240586-882707db888b?auto=format&fit=crop&w=1000&q=85');
            background-size: cover;
            background-position: center;
            box-shadow: 0 20px 45px rgba(0,0,0,.3);
            position: relative;
            border: 4px solid rgba(255,255,255,.2);
        }

        .image-card {
            position: absolute;
            left: -25px;
            bottom: 25px;
            background: #FFFCF4;
            padding: 19px 22px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,.18);
        }

        .image-card strong {
            display: block;
            color: #285C3A;
            font-size: 15px;
            margin-bottom: 5px;
        }

        .image-card small {
            color: #7D8275;
        }

        .section {
            padding: 85px 8%;
        }

        .section-heading {
            text-align: center;
            max-width: 680px;
            margin: 0 auto 48px;
        }

        .section-heading span {
            color: #A16D42;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
        }

        .section-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 37px;
            color: #19452B;
            margin: 13px 0;
        }

        .section-heading p {
            color: #788073;
            line-height: 1.8;
            font-size: 14px;
        }

        .features {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 23px;
        }

        .feature-card {
            padding: 32px;
            background: white;
            border: 1px solid #EEE9DC;
            border-radius: 17px;
            transition: .25s;
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 15px 35px rgba(40,92,58,.10);
        }

        .feature-icon {
            width: 58px;
            height: 58px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            background: #E8EFE3;
            font-size: 28px;
            margin-bottom: 22px;
        }

        .feature-card h3 {
            color: #285C3A;
            font-size: 18px;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #7A8175;
            font-size: 14px;
            line-height: 1.8;
        }

        .chapters {
            background: #F5EEDC;
            position: relative;
            overflow: hidden;
        }

        .chapters::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(40,92,58,.05);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .chapter-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            position: relative;
        }

        .chapter-card {
            background: #FFFCF4;
            padding: 25px 19px;
            border-radius: 15px;
            border: 1px solid #E9E1D1;
            transition: .2s;
        }

        .chapter-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(40,92,58,.08);
        }

        .chapter-number {
            font-family: 'Playfair Display', serif;
            color: #A16D42;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 15px;
        }

        .chapter-card h3 {
            color: #285C3A;
            font-size: 15px;
            line-height: 1.6;
        }

        .cta {
            margin: 80px 8%;
            padding: 65px 30px;
            background:
                linear-gradient(rgba(25,69,43,.91), rgba(25,69,43,.93)),
                url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1500&q=85');
            background-size: cover;
            background-position: center;
            border-radius: 22px;
            text-align: center;
            color: white;
        }

        .cta h2 {
            font-family: 'Playfair Display', serif;
            font-size: 36px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #E0E9DC;
            margin: 0 auto 27px;
            line-height: 1.8;
            max-width: 650px;
        }

        .cta .btn-secondary {
            background: #F5EEDC;
            border: none;
            color: #285C3A;
        }

        .cta .btn-secondary:hover {
            background: #E7C99B;
        }

        footer {
            padding: 30px 8%;
            background: #19452B;
            color: #E2EBDD;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
            font-size: 13px;
        }

        footer strong {
            font-size: 19px;
        }

        @media(max-width: 1000px) {
            .hero {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .hero-image {
                min-height: 320px;
            }

            .chapter-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 16px 5%;
            }

            .nav-links {
                gap: 13px;
            }

            .nav-links a:not(.nav-button) {
                display: none;
            }

            .hero {
                padding: 65px 6%;
                min-height: auto;
            }

            .hero-image {
                min-height: 270px;
            }

            .image-card {
                left: 12px;
            }

            .section {
                padding: 65px 6%;
            }

            .section-heading h2 {
                font-size: 29px;
            }

            .features {
                grid-template-columns: 1fr;
            }

            .chapter-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .cta {
                margin: 55px 5%;
                padding: 45px 22px;
            }

            .cta h2 {
                font-size: 28px;
            }

            footer {
                text-align: center;
                justify-content: center;
            }
        }

        @media(max-width: 400px) {
            .chapter-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="/" class="brand">
            <span class="brand-icon">🌱</span>
            AgroLoka
        </a>

        <div class="nav-links">
            <a href="#beranda">Beranda</a>
            <a href="#fitur">Keunggulan</a>
            <a href="#materi">Materi</a>
            <a href="{{ route('masuk') }}" class="nav-button">Masuk</a>
        </div>
    </nav>

    <section class="hero" id="beranda">
        <div class="hero-content">
            <span class="hero-label">PLATFORM EDUKASI PERTANIAN</span>

            <h1>
                Kenali Tanah,<br>
                Siapkan Lahan,<br>
                <span>Bangun Pertanian.</span>
            </h1>

            <p>
                Selamat datang di AgroLoka, media pembelajaran digital
                yang membantu kamu memahami pengolahan tanah dan
                persiapan lahan pertanian melalui materi yang menarik,
                interaktif, dan mudah dipahami.
            </p>

            <div class="hero-buttons">
                <a href="{{ route('masuk') }}" class="btn-primary">
                    Mulai Belajar →
                </a>

                <a href="#materi" class="btn-secondary">
                    Jelajahi Materi
                </a>
            </div>
        </div>

        <div class="hero-image">
            <div class="image-card">
                <strong>🌾 Belajar Pertanian Lebih Mudah</strong>
                <small>Kenali proses pengolahan lahan pertanian</small>
            </div>
        </div>
    </section>

    <section class="section" id="fitur">
        <div class="section-heading">
            <span>MENGAPA AGROLOKA?</span>
            <h2>Belajar Pertanian dengan Cara Berbeda</h2>
            <p>
                Materi pembelajaran disusun untuk membantu peserta didik
                memahami dasar-dasar persiapan lahan pertanian.
            </p>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">📚</div>
                <h3>Materi Terstruktur</h3>
                <p>
                    Pelajari materi pengolahan tanah secara bertahap
                    mulai dari konsep dasar hingga pola pengolahan.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🌿</div>
                <h3>Visual Menarik</h3>
                <p>
                    Dilengkapi ilustrasi dan media pendukung untuk
                    membantu memahami materi pembelajaran.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🎯</div>
                <h3>Pembelajaran Terarah</h3>
                <p>
                    Setiap materi memiliki tujuan pembelajaran dan
                    rangkuman agar proses belajar lebih terarah.
                </p>
            </div>
        </div>
    </section>

    <section class="section chapters" id="materi">
        <div class="section-heading">
            <span>JELAJAHI PEMBELAJARAN</span>
            <h2>Materi Pengolahan Tanah</h2>
            <p>
                Kenali lima pokok pembahasan penting dalam persiapan
                lahan pertanian.
            </p>
        </div>

        <div class="chapter-grid">
            <div class="chapter-card">
                <div class="chapter-number">01</div>
                <h3>Pengenalan Pengolahan Tanah</h3>
            </div>

            <div class="chapter-card">
                <div class="chapter-number">02</div>
                <h3>Sanitasi dan Syarat Lahan</h3>
            </div>

            <div class="chapter-card">
                <div class="chapter-number">03</div>
                <h3>Sistem Pengolahan Lahan</h3>
            </div>

            <div class="chapter-card">
                <div class="chapter-number">04</div>
                <h3>Alat Pengolahan Lahan</h3>
            </div>

            <div class="chapter-card">
                <div class="chapter-number">05</div>
                <h3>Pola Pengolahan Tanah</h3>
            </div>
        </div>
    </section>

    <section class="cta">
        <h2>Siap Memulai Perjalanan Belajarmu?</h2>
        <p>
            Bergabunglah dengan AgroLoka dan tingkatkan pemahamanmu
            tentang pengolahan tanah dan persiapan lahan pertanian.
        </p>

        <a href="{{ route('daftar') }}" class="btn-secondary">
            Daftar Sekarang →
        </a>
    </section>

    <footer>
        <strong>🌱 AgroLoka</strong>
        <span>Media Edukasi Pengolahan Tanah dan Persiapan Lahan</span>
        <span>© {{ date('Y') }} AgroLoka</span>
    </footer>

</body>
</html>
