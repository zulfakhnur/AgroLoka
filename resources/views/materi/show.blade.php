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

        button {
            font-family: inherit;
        }

        .navbar {
            min-height: 76px;
            padding: 12px max(5%, calc((100% - 1440px) / 2));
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
            width: min(1440px, 94%);
            padding: 34px 0 76px;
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
        }

        .lesson-header::after {
            content: "🌿";
            position: absolute;
            right: 16%;
            bottom: -52px;
            font-size: 190px;
            opacity: .10;
            transform: rotate(-20deg);
            pointer-events: none;
        }

        .header-copy {
            position: relative;
            z-index: 1;
        }

        .header-tag {
            color: #e3eedb;
            font-size: 13px;
            letter-spacing: 1.7px;
            font-weight: 900;
        }

        .lesson-header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(30px, 4vw, 48px);
            line-height: 1.2;
            margin: 13px 0;
            max-width: 950px;
        }

        .lesson-header p {
            color: #e1ebdc;
            font-size: 18px;
            line-height: 1.8;
            max-width: 900px;
        }

        .header-icon {
            width: 112px;
            height: 112px;
            flex-shrink: 0;
            border-radius: 30px;
            background: rgba(255,255,255,.14);
            display: grid;
            place-items: center;
            font-size: 62px;
            position: relative;
            z-index: 1;
        }

        .progress-card {
            background: var(--white);
            border: 1px solid rgba(230,226,213,.8);
            border-radius: 20px;
            padding: 22px 27px;
            margin-top: 22px;
            box-shadow: var(--shadow);
        }

        .progress-top {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            color: #6f7d6e;
            font-size: 15px;
            font-weight: 900;
            margin-bottom: 12px;
        }

        .progress-track {
            height: 12px;
            border-radius: 20px;
            background: #e9eddf;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #4b8955, #a4c879);
            border-radius: 20px;
            transition: width .3s;
        }

        .guide-card {
            margin-top: 24px;
            background: #e8efdf;
            border: 1px solid #dce6d2;
            border-radius: 24px;
            padding: 19px 25px;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .guide-avatar {
            width: 88px;
            height: 88px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 22px;
            background: #f5edda;
            font-size: 58px;
        }

        .guide-copy small {
            color: #8b6245;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1.2px;
        }

        .guide-copy h2 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            margin: 3px 0 5px;
        }

        .guide-copy p {
            color: #596b58;
            font-size: 16px;
            line-height: 1.7;
        }

        .learning-area {
            margin-top: 22px;
        }

        .lesson-content {
            min-width: 0;
        }

        .dialogue-card,
        .video-card,
        .points-card,
        .enrichment-card,
        .objectives {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 26px;
            box-shadow: var(--shadow);
        }

        .dialogue-card {
            padding: clamp(25px, 4vw, 55px);
        }

        .dialogue-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 27px;
        }

        .mini-avatar {
            width: 58px;
            height: 58px;
            display: grid;
            place-items: center;
            background: #f1e7c9;
            border-radius: 18px;
            font-size: 35px;
            flex-shrink: 0;
        }

        .dialogue-heading small {
            color: #a0805e;
            font-size: 12px;
            font-weight: 900;
            letter-spacing: 1.3px;
        }

        .dialogue-heading h2 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(25px, 3vw, 36px);
            line-height: 1.3;
            margin-top: 4px;
        }

        .speech-bubble {
            text-align: justify;
            text-justify: inter-word;
            background: #edf3e8;
            border: 1px solid #dfe9d7;
            padding: clamp(25px, 4vw, 48px);
            border-radius: 7px 25px 25px 25px;
            color: #354b39;
            font-size: clamp(19px, 1.55vw, 23px);
            line-height: 2;
            font-weight: 600;
            white-space: pre-line;
        }

        .visual-card {
            margin-top: 24px;
            background: #f7f0df;
            border: 1px solid #eee2c7;
            border-radius: 22px;
            padding: 25px 28px;
            display: flex;
            align-items: center;
            gap: 22px;
        }

        .visual-icon {
            width: 82px;
            height: 82px;
            flex-shrink: 0;
            background: #fffaf0;
            border-radius: 22px;
            display: grid;
            place-items: center;
            font-size: 48px;
        }

        .visual-card h3 {
            color: #76553b;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
            margin-bottom: 7px;
        }

        .visual-card p {
            color: #88755f;
            font-size: 17px;
            line-height: 1.8;
        }

        .points-card,
        .objectives,
        .enrichment-card {
            margin-top: 22px;
            padding: clamp(24px, 3vw, 36px);
        }

        .section-heading {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            margin-bottom: 18px;
        }

        .points-list {
            list-style: none;
            display: grid;
            gap: 15px;
        }

        .points-list li {
            display: flex;
            gap: 13px;
            color: #536653;
            font-size: 18px;
            line-height: 1.8;
        }

        .points-list .check {
            color: #5e915d;
            font-weight: 900;
            font-size: 21px;
            flex-shrink: 0;
        }

        .enrichment-card {
            background: #fffaf0;
            border-color: #eee2c7;
        }

        .enrichment-card .section-heading {
            color: #76553b;
        }

        .enrichment-text {
            display: grid;
            gap: 17px;
        }

        .enrichment-text p {
            color: #5d594c;
            font-size: 18px;
            line-height: 1.9;
            text-align: justify;
            text-justify: inter-word;
        }

        .farmer-note {
            margin-top: 22px;
            padding: 20px 23px;
            border-left: 5px solid #8b6245;
            background: #f2e8d3;
            border-radius: 5px 16px 16px 5px;
            color: #6f5139;
            font-size: 17px;
            line-height: 1.8;
            text-align: justify;
        }

        .objectives {
            background: #e8efdf;
            border-color: #dce6d2;
        }

        .objectives ul {
            padding-left: 24px;
            color: #536653;
            font-size: 17px;
            line-height: 2;
        }

        .video-card {
            padding: clamp(23px, 3vw, 36px);
            margin-top: 22px;
        }

        .video-heading {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .video-icon {
            width: 56px;
            height: 56px;
            display: grid;
            place-items: center;
            background: #e8efdf;
            border-radius: 17px;
            font-size: 28px;
            flex-shrink: 0;
        }

        .video-heading h3 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
        }

        .video-heading p {
            color: #879184;
            font-size: 15px;
            margin-top: 4px;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 20px;
            background: #172b1c;
        }

        .video-wrapper iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .video-note {
            color: #788474;
            font-size: 15px;
            line-height: 1.8;
            margin-top: 15px;
        }

        .controls {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 24px;
        }

        .control-button {
            border: 0;
            cursor: pointer;
            border-radius: 40px;
            padding: 17px 27px;
            font-size: 16px;
            font-weight: 900;
            transition: .2s;
        }

        .control-button:hover:not(:disabled) {
            transform: translateY(-2px);
        }

        .previous {
            background: #e8e9dc;
            color: #61705e;
        }

        .next {
            background: var(--green);
            color: white;
            box-shadow: 0 8px 18px rgba(40,92,58,.18);
        }

        .control-button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .finish {
            display: none;
            background: #e8efdf;
            border: 1px solid #dce6d2;
            border-radius: 24px;
            padding: 34px;
            text-align: center;
            margin-top: 24px;
        }

        .finish-icon {
            font-size: 60px;
        }

        .finish h3 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 27px;
            margin: 12px 0;
        }

        .finish p {
            color: #72806f;
            font-size: 17px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .finish a {
            display: inline-block;
            background: var(--green);
            color: white;
            border-radius: 40px;
            padding: 15px 24px;
            font-size: 15px;
            font-weight: 900;
        }

        .chapter-navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            margin-top: 25px;
        }

        .chapter-navigation a {
            color: var(--green);
            font-size: 15px;
            font-weight: 900;
            background: var(--white);
            border: 1px solid var(--line);
            padding: 15px 20px;
            border-radius: 16px;
            max-width: 48%;
        }

        footer {
            background: var(--dark);
            color: #dce8d7;
            text-align: center;
            padding: 30px 20px;
            font-size: 15px;
            line-height: 1.9;
        }

        @media (min-width: 1500px) {
            .page {
                width: min(1500px, 92%);
            }
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 12px 4%;
                min-height: 68px;
            }

            .brand {
                font-size: 19px;
            }

            .brand-icon {
                width: 39px;
                height: 39px;
            }

            .back-link {
                font-size: 12px;
                text-align: right;
            }

            .page {
                width: 92%;
                padding: 24px 0 50px;
            }

            .lesson-header {
                padding: 26px 23px;
                border-radius: 22px;
            }

            .lesson-header p {
                font-size: 16px;
            }

            .header-icon {
                width: 70px;
                height: 70px;
                font-size: 39px;
                border-radius: 20px;
            }

            .guide-card {
                padding: 15px;
                gap: 14px;
            }

            .guide-avatar {
                width: 65px;
                height: 65px;
                font-size: 43px;
                border-radius: 17px;
            }

            .guide-copy h2 {
                font-size: 19px;
            }

            .guide-copy p {
                font-size: 14px;
            }

            .dialogue-card {
                padding: 22px 17px;
            }

            .speech-bubble {
                padding: 22px 19px;
                font-size: 18px;
                line-height: 1.85;
                text-align: justify;
            }

            .visual-card {
                padding: 18px;
                gap: 14px;
            }

            .visual-icon {
                width: 60px;
                height: 60px;
                font-size: 34px;
                border-radius: 16px;
            }

            .visual-card h3 {
                font-size: 17px;
            }

            .visual-card p {
                font-size: 15px;
            }

            .points-list li,
            .enrichment-text p {
                font-size: 16px;
            }

            .objectives ul {
                font-size: 15px;
            }

            .chapter-navigation a {
                font-size: 12px;
                padding: 12px;
            }
        }

        @media(max-width: 420px) {
            .header-icon {
                display: none;
            }

            .progress-card {
                padding: 17px;
            }

            .progress-top {
                font-size: 13px;
            }

            .guide-card {
                align-items: flex-start;
            }

            .controls {
                flex-direction: column;
            }

            .control-button {
                width: 100%;
            }

            .chapter-navigation {
                flex-direction: column;
            }

            .chapter-navigation a {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="brand">
        <span class="brand-icon">🌿</span>
        <span>AgroLoka</span>
    </a>

    <a href="{{ route('materi.index') }}" class="back-link">
        ← Kembali ke Materi
    </a>
</nav>

<main class="page">

    <div class="breadcrumb">
        <a href="{{ route('materi.index') }}">Materi Pembelajaran</a>
        / {{ $subbab['judul'] }}
    </div>

    <header class="lesson-header">
        <div class="header-copy">
            <span class="header-tag">
                MATERI {{ $subbab['nomor'] }} · {{ $subbab['kategori'] }}
            </span>

            <h1>{{ $subbab['judul'] }}</h1>

            <p>{{ $subbab['deskripsi'] }}</p>
        </div>

        <div class="header-icon">
            {{ $subbab['ikon'] }}
        </div>
    </header>

    <section class="progress-card">
        <div class="progress-top">
            <span id="stepLabel">
                Bagian 1 dari {{ count($subbab['langkah']) }}
            </span>

            <span id="progressPercent">0%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </section>

    <section class="guide-card">
        <div class="guide-avatar">🧑‍🌾</div>

        <div class="guide-copy">
            <small>SAHABAT BELAJAR AGROLOKA</small>

            <h2>Pak Tani</h2>

            <p>
                Halo, teman-teman! Mari kita pelajari materi ini bersama.
                Bacalah penjelasan dengan santai dan pahami setiap poin pentingnya, ya.
            </p>
        </div>
    </section>

    <section class="learning-area">

        <div class="lesson-content">

            <article class="dialogue-card">

                <div class="dialogue-heading">
                    <div class="mini-avatar">🧑‍🌾</div>

                    <div>
                        <small>PAK TANI MENJELASKAN</small>

                        <h2 id="lessonTitle">
                            {{ $subbab['langkah'][0]['judul'] }}
                        </h2>
                    </div>
                </div>

                <div class="speech-bubble" id="lessonText">{{ $subbab['langkah'][0]['teks'] }}</div>

                <div class="visual-card">
                    <div class="visual-icon" id="visualIcon">
                        {{ $subbab['langkah'][0]['visual'] }}
                    </div>

                    <div>
                        <h3 id="visualTitle">
                            {{ $subbab['langkah'][0]['visual_judul'] }}
                        </h3>

                        <p id="visualText">
                            {{ $subbab['langkah'][0]['visual_teks'] }}
                        </p>
                    </div>
                </div>

            </article>

            <article class="points-card" id="rememberCard" style="display:none">

                <h3 class="section-heading">
                    🌿 Hal yang Perlu Diingat
                </h3>

                <ul class="points-list" id="pointsList">
                    @foreach($subbab['langkah'][0]['poin'] as $poin)
                        <li>
                            <span class="check">✓</span>
                            <span>{{ $poin }}</span>
                        </li>
                    @endforeach
                </ul>

            </article>

            @if(!empty($subbab['pengayaan']['paragraf']))

                <article class="enrichment-card" id="enrichmentCard" style="display:none">

                    <h3 class="section-heading">
                        📖 {{ $subbab['pengayaan']['judul'] }}
                    </h3>

                    <div class="enrichment-text">
                        @foreach($subbab['pengayaan']['paragraf'] as $paragraf)
                            <p>{{ $paragraf }}</p>
                        @endforeach
                    </div>

                    @if(!empty($subbab['pengayaan']['catatan']))
                        <div class="farmer-note">
                            <strong>💡 Catatan Pak Tani:</strong>
                            {{ $subbab['pengayaan']['catatan'] }}
                        </div>
                    @endif

                </article>

            @endif

            <article class="objectives" id="objectivesCard" style="display:none">

                <h3 class="section-heading">
                    🎯 Tujuan Pembelajaran
                </h3>

                <ul>
                    @foreach($subbab['tujuan'] as $tujuan)
                        <li>{{ $tujuan }}</li>
                    @endforeach
                </ul>

            </article>

            <article class="video-card">

                <div class="video-heading">
                    <div class="video-icon">▶️</div>

                    <div>
                        <h3>Video Pembelajaran</h3>

                        <p>
                            {{ $subbab['video_judul'] }}
                            ·
                            {{ $subbab['video_durasi'] }}
                        </p>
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
                    🎬 Setelah memahami materi, simak video ini untuk melihat
                    contoh penerapannya dalam kegiatan pertanian.
                </p>

            </article>

            <div class="controls">

                <button
                    type="button"
                    class="control-button previous"
                    id="previousButton"
                    disabled>
                    ← Sebelumnya
                </button>

                <button
                    type="button"
                    class="control-button next"
                    id="nextButton">
                    Selanjutnya →
                </button>

            </div>

            <div class="finish" id="finishPanel">

                <div class="finish-icon">🎉</div>

                <h3>Selamat, Materi Selesai!</h3>

                <p>
                    Kamu telah membaca seluruh bagian materi
                    {{ $subbab['judul'] }} bersama Pak Tani.
                    Selanjutnya, simak video pembelajaran dan bersiaplah
                    mengikuti tahap belajar berikutnya.
                </p>

                <a href="{{ route('materi.index') }}">
                    Kembali ke Daftar Materi
                </a>

                @if($subbab['slug'] === 'pengenalan-pengolahan-tanah')
                    <a href="{{ route('simulasi.bedah-tanah') }}">
                        Coba Simulasi: Bedah Tanah
                    </a>
                @endif

                @if($subbab['slug'] === 'sanitasi-dan-syarat-lahan')
                    <a href="{{ route('simulasi.bersihkan-lahan') }}">
                        Coba Simulasi: Bersihkan Lahan
                    </a>
                @endif

                @if($subbab['slug'] === 'sistem-pengolahan-lahan')
                    <a href="{{ route('simulasi.bentuk-lahan') }}">
                        Coba Simulasi: Bentuk Lahanmu
                    </a>
                @endif

                @if($subbab['slug'] === 'pola-pengolahan-tanah')
                    <a href="{{ route('simulasi.rencana-jalur') }}">
                        Coba Simulasi: Rencanakan Jalur
                    </a>
                @endif

                <a href="{{ route('agroloka.soal.mulai', str_pad($subbab['nomor'], 2, '0', STR_PAD_LEFT)) }}"
                    class="btn-latihan">
                    Ayo Latihan
                </a>
                @if($subbab['slug'] === 'syarat-dan-alat-pengolahan-mekanis')
                    <a href="{{ route('simulasi.cek-lahan') }}">
                        Coba Simulasi: Cek Lahan
                    </a>
                @endif
            </div>

            <div class="chapter-navigation">

                @if($subbabSebelumnya)
                    <a href="{{ route('materi.show', $subbabSebelumnya['slug']) }}">
                        ← {{ $subbabSebelumnya['judul'] }}
                    </a>
                @else
                    <a href="{{ route('materi.index') }}">
                        ← Daftar Materi
                    </a>
                @endif

                @if($subbabBerikutnya)
                    <a href="{{ route('materi.show', $subbabBerikutnya['slug']) }}">
                        Materi Berikutnya →
                    </a>
                @else
                    <a href="{{ route('materi.index') }}">
                        Semua Materi Selesai ✓
                    </a>
                @endif

            </div>

        </div>

    </section>

</main>

<footer>
    <strong>AgroLoka</strong>
    <br>
    Belajar pertanian, memahami tanah, dan menumbuhkan masa depan.
</footer>

<script
    type="application/json"
    id="data-langkah">{!! json_encode($subbab['langkah'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

<script>
    const elemenData = document.getElementById('data-langkah');
    const langkah = JSON.parse(elemenData.textContent);

    let posisi = 0;

    const lessonTitle = document.getElementById('lessonTitle');
    const lessonText = document.getElementById('lessonText');

    const visualIcon = document.getElementById('visualIcon');
    const visualTitle = document.getElementById('visualTitle');
    const visualText = document.getElementById('visualText');

    const pointsList = document.getElementById('pointsList');

    const previousButton = document.getElementById('previousButton');
    const nextButton = document.getElementById('nextButton');

    const progressFill = document.getElementById('progressFill');
    const progressPercent = document.getElementById('progressPercent');
    const stepLabel = document.getElementById('stepLabel');

    const finishPanel = document.getElementById('finishPanel');
    const rememberCard = document.getElementById('rememberCard');
    const enrichmentCard = document.getElementById('enrichmentCard');
    const objectivesCard = document.getElementById('objectivesCard');

    function tampilkanLangkah() {
        const data = langkah[posisi];

        lessonTitle.textContent = data.judul;
        lessonText.textContent = data.teks;

        visualIcon.textContent = data.visual;
        visualTitle.textContent = data.visual_judul;
        visualText.textContent = data.visual_teks;

        pointsList.innerHTML = '';

        data.poin.forEach(function(poin) {
            const item = document.createElement('li');

            const tanda = document.createElement('span');
            tanda.className = 'check';
            tanda.textContent = '✓';

            const isi = document.createElement('span');
            isi.textContent = poin;

            item.appendChild(tanda);
            item.appendChild(isi);

            pointsList.appendChild(item);
        });

        const persentase = Math.round(
            ((posisi + 1) / langkah.length) * 100
        );

        progressFill.style.width = persentase + '%';
        progressPercent.textContent = persentase + '%';

        stepLabel.textContent =
            'Bagian ' + (posisi + 1) + ' dari ' + langkah.length;

        previousButton.disabled = posisi === 0;

        nextButton.disabled = false;

        nextButton.textContent =
            posisi === langkah.length - 1
                ? 'Selesaikan Materi ✓'
                : 'Selanjutnya →';

        finishPanel.style.display = 'none';

        const bagianTerakhir = posisi === langkah.length - 1;

        rememberCard.style.display = bagianTerakhir ? 'block' : 'none';

        if (enrichmentCard) {
            enrichmentCard.style.display = bagianTerakhir ? 'block' : 'none';
        }

        objectivesCard.style.display = bagianTerakhir ? 'block' : 'none';
    }

    previousButton.addEventListener('click', function() {
        if (posisi > 0) {
            posisi--;

            tampilkanLangkah();

            document.querySelector('.dialogue-card').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    });

    nextButton.addEventListener('click', function() {
        if (posisi < langkah.length - 1) {
            posisi++;

            tampilkanLangkah();

            document.querySelector('.dialogue-card').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        } else {
            finishPanel.style.display = 'block';

            nextButton.disabled = true;
            nextButton.textContent = 'Materi Selesai ✓';

            finishPanel.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    tampilkanLangkah();
</script>

</body>
</html>