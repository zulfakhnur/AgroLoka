<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subbab['judul'] }} | AgroLoka</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #285c3a;
            --dark: #19452b;
            --light: #e8f0e1;
            --cream: #f7f1e3;
            --white: #fffdf7;
            --brown: #8b6245;
            --text: #354438;
            --muted: #71806e;
            --line: #e6e2d5;
            --shadow: 0 12px 35px rgba(37, 70, 43, .08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            background:
                radial-gradient(circle at 8% 10%, rgba(201, 220, 183, .45), transparent 25%),
                linear-gradient(180deg, #f8f4e9 0%, #f3efdf 100%);
            color: var(--text);
            font-family: 'Nunito', sans-serif;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .navbar {
            min-height: 76px;
            padding: 12px max(5%, calc((100% - 1300px) / 2));
            background: rgba(255, 253, 247, .96);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 3px 18px rgba(39, 75, 45, .06);
            position: sticky;
            top: 0;
            z-index: 20;
            backdrop-filter: blur(12px);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            color: var(--green);
            font-weight: 900;
            font-size: 23px;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            display: grid;
            place-items: center;
            background: var(--light);
            border-radius: 15px;
            font-size: 25px;
        }

        .back-link {
            color: var(--green);
            font-weight: 900;
            font-size: 15px;
        }

        .page {
            width: min(1200px, 92%);
            padding: 35px 0 75px;
            margin: auto;
        }

        .breadcrumb {
            color: #879184;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 22px;
        }

        .breadcrumb a {
            color: var(--green);
        }

        .lesson-header {
            background: linear-gradient(120deg, #19452b, #397249 75%, #648b51);
            color: white;
            border-radius: 28px;
            padding: clamp(28px, 4vw, 52px);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 28px;
            overflow: hidden;
            box-shadow: var(--shadow);
            position: relative;
            margin-bottom: 30px;
        }

        .lesson-header::after {
            content: "🌿";
            position: absolute;
            right: 30px;
            bottom: -30px;
            font-size: 180px;
            opacity: .12;
            pointer-events: none;
        }

        .header-content {
            position: relative;
            z-index: 1;
            max-width: 780px;
        }

        .chapter-label {
            display: inline-block;
            background: rgba(255,255,255,.16);
            border: 1px solid rgba(255,255,255,.25);
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 900;
            margin-bottom: 17px;
        }

        .lesson-header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(27px, 4vw, 43px);
            line-height: 1.25;
            margin-bottom: 14px;
        }

        .lesson-header p {
            font-size: 16px;
            line-height: 1.8;
            color: rgba(255,255,255,.88);
            max-width: 700px;
        }

        .header-icon {
            position: relative;
            z-index: 1;
            width: 120px;
            height: 120px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 30px;
            background: rgba(255,255,255,.15);
            font-size: 65px;
        }

        .content-card {
            background: var(--white);
            border: 1px solid #eee9da;
            border-radius: 25px;
            padding: clamp(23px, 4vw, 45px);
            box-shadow: var(--shadow);
            margin-bottom: 28px;
        }

        .content-heading {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 28px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--line);
        }

        .content-heading-icon {
            width: 50px;
            height: 50px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: var(--light);
            border-radius: 16px;
            font-size: 26px;
        }

        .content-heading h2 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(21px, 3vw, 28px);
        }

        .content-heading p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 4px;
        }

        .pak-tani {
            display: flex;
            align-items: center;
            gap: 17px;
            background: #f0f5e9;
            border: 1px solid #dce8d2;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 30px;
        }

        .pak-tani-avatar {
            width: 75px;
            height: 75px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #dcebd2;
            border-radius: 50%;
            font-size: 43px;
        }

        .pak-tani h3 {
            color: var(--green);
            font-size: 17px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .pak-tani p {
            color: #536650;
            font-size: 15px;
            line-height: 1.7;
        }

        .materi-item {
            padding: 28px 0;
            border-bottom: 1px solid var(--line);
        }

        .materi-item:first-of-type {
            padding-top: 0;
        }

        .materi-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .materi-item h3 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(19px, 2.5vw, 23px);
            line-height: 1.5;
            margin-bottom: 15px;
        }

        .materi-item .materi-text {
            color: #465448;
            font-size: 17px;
            line-height: 2;
            text-align: justify;
            margin-bottom: 20px;
        }

        .visual-card {
            display: flex;
            align-items: center;
            gap: 18px;
            background: #faf6e9;
            border: 1px solid #eee5ce;
            border-radius: 18px;
            padding: 18px;
            margin: 20px 0;
        }

        .visual-icon {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #f0e6cb;
            border-radius: 17px;
            font-size: 34px;
        }

        .visual-card h4 {
            color: var(--brown);
            font-size: 16px;
            font-weight: 900;
            margin-bottom: 5px;
        }

        .visual-card p {
            color: #76634e;
            font-size: 14px;
            line-height: 1.7;
        }

        .point-list {
            list-style: none;
            display: grid;
            gap: 10px;
            margin-top: 15px;
        }

        .point-list li {
            display: flex;
            align-items: flex-start;
            gap: 11px;
            color: #536450;
            font-size: 15px;
            line-height: 1.7;
        }

        .check {
            width: 23px;
            height: 23px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            background: #e3efda;
            color: var(--green);
            border-radius: 50%;
            font-size: 12px;
            font-weight: 900;
            margin-top: 2px;
        }

        .video-card,
        .activity-card {
            background: var(--white);
            border: 1px solid #eee9da;
            border-radius: 25px;
            padding: clamp(23px, 4vw, 38px);
            box-shadow: var(--shadow);
            margin-top: 28px;
        }

        .section-title {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .section-title-icon {
            width: 52px;
            height: 52px;
            display: grid;
            place-items: center;
            background: var(--light);
            border-radius: 16px;
            font-size: 27px;
            flex-shrink: 0;
        }

        .section-title h2 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(21px, 3vw, 27px);
        }

        .section-title p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 4px;
        }

        .video-wrapper {
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 19px;
            background: #172b1d;
        }

        .video-wrapper iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .video-note {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.7;
            margin-top: 17px;
        }

        .activity-card {
            background: linear-gradient(135deg, #fffdf7, #f0f5e9);
        }

        .activity-description {
            color: #61705e;
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 22px;
        }

        .activity-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 13px;
        }

        .activity-button {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            padding: 14px 23px;
            background: var(--green);
            color: white;
            border-radius: 13px;
            font-size: 15px;
            font-weight: 900;
            transition: .2s;
        }

        .activity-button:hover {
            background: var(--dark);
            transform: translateY(-2px);
        }

        .quiz-button {
            background: #986a3e;
        }

        .quiz-button:hover {
            background: #76502f;
        }

        .chapter-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 32px;
        }

        .chapter-navigation a {
            display: inline-block;
            padding: 13px 19px;
            background: var(--white);
            color: var(--green);
            border: 1px solid #dce6d5;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 900;
            transition: .2s;
        }

        .chapter-navigation a:hover {
            background: var(--light);
        }

        footer {
            background: #19452b;
            color: rgba(255,255,255,.85);
            text-align: center;
            padding: 30px 15px;
            font-size: 14px;
            line-height: 1.8;
        }

        footer strong {
            color: white;
            font-size: 21px;
        }

        @media (max-width: 650px) {
            .navbar {
                min-height: 65px;
            }

            .brand {
                font-size: 20px;
            }

            .header-icon {
                width: 75px;
                height: 75px;
                font-size: 42px;
                border-radius: 20px;
            }

            .lesson-header {
                align-items: flex-start;
            }

            .pak-tani {
                align-items: flex-start;
            }

            .pak-tani-avatar {
                width: 55px;
                height: 55px;
                font-size: 32px;
            }

            .materi-item .materi-text {
                font-size: 15px;
                line-height: 1.9;
            }

            .visual-card {
                align-items: flex-start;
            }

            .chapter-navigation {
                flex-direction: column;
                align-items: stretch;
            }

            .chapter-navigation a {
                text-align: center;
            }

            .activity-actions {
                flex-direction: column;
            }

            .activity-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <a href="{{ route('materi.index') }}" class="brand">
            <span class="brand-icon">🌱</span>
            AgroLoka
        </a>

        <a href="{{ route('materi.index') }}" class="back-link">
            ← Daftar Materi
        </a>
    </nav>

    <main class="page">

        <div class="breadcrumb">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            &nbsp;›&nbsp;
            <a href="{{ route('materi.index') }}">Materi Pembelajaran</a>
            &nbsp;›&nbsp;
            {{ $subbab['judul'] }}
        </div>

        <header class="lesson-header">
            <div class="header-content">
                <span class="chapter-label">
                    BAB {{ $subbab['nomor'] }} · {{ $subbab['kategori'] }}
                </span>

                <h1>{{ $subbab['judul'] }}</h1>

                <p>{{ $subbab['deskripsi'] }}</p>
            </div>

            <div class="header-icon">
                {{ $subbab['ikon'] }}
            </div>
        </header>

        <section class="content-card" id="materi">

            <div class="content-heading">
                <div class="content-heading-icon">📖</div>
                <div>
                    <h2>Materi Pembelajaran</h2>
                    <p>Baca dan pahami seluruh materi berikut.</p>
                </div>
            </div>

            <div class="pak-tani">
                <div class="pak-tani-avatar">🧑‍🌾</div>
                <div>
                    <h3>Halo, teman-teman! Saya Pak Tani.</h3>
                    <p>
                        Selamat datang di pembelajaran AgroLoka.
                        Mari kita pelajari materi ini bersama-sama.
                        Bacalah setiap penjelasan dengan teliti agar
                        kalian memahami proses pengolahan lahan.
                    </p>
                </div>
            </div>

            @foreach ($subbab['langkah'] as $materi)
                <article class="materi-item">

                    <h3>{{ $materi['judul'] }}</h3>

                    <p class="materi-text">
                        {{ $materi['teks'] }}
                    </p>

                    @if (!empty($materi['visual']))
                        <div class="visual-card">
                            <div class="visual-icon">
                                {{ $materi['visual'] }}
                            </div>

                            <div>
                                <h4>{{ $materi['visual_judul'] ?? 'Informasi Materi' }}</h4>
                                <p>{{ $materi['visual_teks'] ?? '' }}</p>
                            </div>
                        </div>
                    @endif

                    @if (!empty($materi['poin']))
                        <ul class="point-list">
                            @foreach ($materi['poin'] as $poin)
                                <li>
                                    <span class="check">✓</span>
                                    <span>{{ $poin }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                </article>
            @endforeach

        </section>

        <section class="video-card" id="video">

            <div class="section-title">
                <div class="section-title-icon">🎬</div>
                <div>
                    <h2>Video Pembelajaran</h2>
                    <p>{{ $subbab['video_judul'] }}</p>
                </div>
            </div>

            <div class="video-wrapper">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/{{ $subbab['video'] }}"
                    title="{{ $subbab['video_judul'] }}"
                    loading="lazy"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen>
                </iframe>
            </div>

            <p class="video-note">
                🎬 Setelah membaca seluruh materi, simak video pembelajaran
                ini untuk memperjelas pemahaman kalian mengenai
                {{ strtolower($subbab['judul']) }}.
            </p>

        </section>

        @php
            $daftarSimulasi = [
                'pengenalan-pengolahan-tanah' => [
                    'route' => 'simulasi.bedah-tanah',
                    'judul' => 'Bedah Tanah'
                ],
                'sanitasi-dan-syarat-lahan' => [
                    'route' => 'simulasi.bersihkan-lahan',
                    'judul' => 'Bersihkan Lahan'
                ],
                'sistem-pengolahan-lahan' => [
                    'route' => 'simulasi.bentuk-lahan',
                    'judul' => 'Bentuk Lahan'
                ],
                'syarat-dan-alat-pengolahan-mekanis' => [
                    'route' => 'simulasi.cek-lahan',
                    'judul' => 'Cek Lahan'
                ],
                'pola-pengolahan-tanah' => [
                    'route' => 'simulasi.rencana-jalur',
                    'judul' => 'Rencanakan Jalur'
                ],
            ];

            $simulasi = $daftarSimulasi[$subbab['slug']] ?? null;
        @endphp

        <section class="activity-card" id="simulasi">

            <div class="section-title">
                <div class="section-title-icon">🚜</div>
                <div>
                    <h2>Simulasi Interaktif</h2>
                    <p>Praktikkan pengetahuan yang sudah dipelajari.</p>
                </div>
            </div>

            <p class="activity-description">
                Sekarang waktunya mencoba! Ikuti simulasi interaktif
                untuk memahami penerapan materi
                {{ strtolower($subbab['judul']) }}.
                Kerjakan aktivitasnya dengan teliti dan ikuti petunjuk
                yang tersedia di dalam simulasi.
            </p>

            @if ($simulasi)
                <div class="activity-actions">
                    <a href="{{ route($simulasi['route']) }}" class="activity-button">
                        Mulai Simulasi: {{ $simulasi['judul'] }} →
                    </a>
                </div>
            @endif

        </section>

        <section class="activity-card" id="kuis">

            <div class="section-title">
                <div class="section-title-icon">📝</div>
                <div>
                    <h2>Kuis Latihan</h2>
                    <p>Uji pemahaman setelah mempelajari materi.</p>
                </div>
            </div>

            <p class="activity-description">
                Hebat! Kalian sudah membaca materi, menonton video,
                dan mempelajari simulasi. Selanjutnya, kerjakan kuis
                latihan untuk mengukur pemahaman kalian mengenai
                {{ strtolower($subbab['judul']) }}.
                Pilihlah jawaban yang paling tepat pada setiap pertanyaan.
            </p>

            <div class="activity-actions">
                <a
                    href="{{ route('agroloka.soal.mulai', $subbab['nomor']) }}"
                    class="activity-button quiz-button">
                    Mulai Kuis Latihan →
                </a>
            </div>

        </section>

        <div class="chapter-navigation">

            @if ($subbabSebelumnya)
                <a href="{{ route('materi.show', $subbabSebelumnya['slug']) }}">
                    ← {{ $subbabSebelumnya['judul'] }}
                </a>
            @else
                <a href="{{ route('materi.index') }}">
                    ← Daftar Materi
                </a>
            @endif

            @if ($subbabBerikutnya)
                <a href="{{ route('materi.show', $subbabBerikutnya['slug']) }}">
                    {{ $subbabBerikutnya['judul'] }} →
                </a>
            @else
                <a href="{{ route('materi.index') }}">
                    Semua Materi Selesai ✓
                </a>
            @endif

        </div>

    </main>

    <footer>
        <strong>AgroLoka 🌱</strong>
        <br>
        Belajar pertanian, memahami tanah, dan menumbuhkan masa depan.
    </footer>

</body>
</html>
