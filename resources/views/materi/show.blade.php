<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subbab['judul'] }} | AgroLoka</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --green: #285c3a;
            --dark: #19452b;
            --light: #e8f0e1;
            --cream: #f7f1e3;
            --white: #fffdf7;
            --brown: #8b6245;
            --text: #354438;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            color: var(--text);
            font-family: 'Nunito', sans-serif;
            background:
                linear-gradient(rgba(247,241,227,.80), rgba(247,241,227,.91)),
                linear-gradient(180deg, #b9d7dc 0%, #dce8cf 43%, #b7c98e 65%, #809b5e 100%);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 72px 0 0;
            z-index: -1;
            pointer-events: none;
            background:
                linear-gradient(145deg, transparent 35%, rgba(77,119,76,.22) 35.2%, transparent 68%),
                linear-gradient(215deg, transparent 35%, rgba(54,101,63,.22) 35.2%, transparent 68%),
                linear-gradient(180deg, transparent 58%, rgba(120,151,73,.22) 58.2%, transparent 100%);
            background-size: 650px 330px, 700px 350px, 100% 100%;
            background-position: left 80px, right 20px, center;
            background-repeat: no-repeat;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            font-family: inherit;
        }

        .navbar {
            height: 72px;
            background: rgba(255,253,247,.96);
            backdrop-filter: blur(12px);
            padding: 0 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 18px rgba(39,75,45,.09);
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--green);
            font-weight: 900;
            font-size: 20px;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            background: var(--light);
            border-radius: 13px;
            font-size: 22px;
        }

        .back-link {
            color: var(--green);
            font-weight: 900;
            font-size: 13px;
        }

        .page {
            max-width: 1100px;
            padding: 35px 25px 70px;
            margin: auto;
        }

        .breadcrumb {
            color: #647660;
            font-size: 12px;
            font-weight: 800;
            margin-bottom: 22px;
            text-shadow: 0 1px 2px rgba(255,255,255,.7);
        }

        .breadcrumb a {
            color: var(--green);
        }

        .lesson-header {
            background:
                linear-gradient(110deg, rgba(25,69,43,.96), rgba(57,114,73,.82)),
                linear-gradient(180deg, #8db6a0, #285c3a);
            color: white;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 23px;
            padding: 30px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(25,69,43,.17);
            position: relative;
        }

        .lesson-header::after {
            content: "🌄";
            position: absolute;
            right: 115px;
            bottom: -18px;
            font-size: 105px;
            opacity: .15;
            pointer-events: none;
        }

        .header-tag {
            color: #e3eedb;
            font-size: 11px;
            letter-spacing: 1.5px;
            font-weight: 900;
        }

        .lesson-header h1 {
            font-size: clamp(23px, 4vw, 34px);
            margin: 9px 0;
            position: relative;
            z-index: 1;
        }

        .lesson-header p {
            color: #e1ebdc;
            font-size: 13px;
            line-height: 1.7;
            max-width: 650px;
            position: relative;
            z-index: 1;
        }

        .header-icon {
            width: 85px;
            height: 85px;
            flex-shrink: 0;
            border-radius: 24px;
            background: rgba(255,255,255,.14);
            display: grid;
            place-items: center;
            font-size: 46px;
            position: relative;
            z-index: 1;
        }

        .progress-card {
            background: rgba(255,253,247,.96);
            border: 1px solid rgba(255,255,255,.8);
            border-radius: 17px;
            padding: 17px 22px;
            margin-top: 20px;
            box-shadow: 0 7px 20px rgba(39,75,45,.07);
        }

        .progress-top {
            display: flex;
            justify-content: space-between;
            color: #6f7d6e;
            font-size: 12px;
            font-weight: 900;
            margin-bottom: 10px;
        }

        .progress-track {
            height: 9px;
            border-radius: 20px;
            background: #e9eddf;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, #4b8955, #9ab96c);
            border-radius: 20px;
            transition: width .3s;
        }

        .learning-area {
            display: grid;
            grid-template-columns: 230px 1fr;
            gap: 22px;
            margin-top: 22px;
            align-items: start;
        }

        .character-card {
            background: rgba(232,239,223,.96);
            border: 1px solid #dce6d2;
            border-radius: 22px;
            padding: 22px 15px;
            text-align: center;
            position: sticky;
            top: 92px;
            box-shadow: 0 10px 25px rgba(39,75,45,.09);
        }

        .character-scene {
            min-height: 180px;
            display: grid;
            place-items: center;
            background:
                linear-gradient(180deg, #c6e2e5 0%, #e8edce 55%, #a4bd78 56%, #6e9856 100%);
            border-radius: 18px;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .character-scene::before {
            content: "☀️";
            position: absolute;
            top: 12px;
            right: 17px;
            font-size: 30px;
        }

        .character-scene::after {
            content: "🌾  🌱  🌾";
            position: absolute;
            bottom: 8px;
            font-size: 25px;
            letter-spacing: 8px;
        }

        .character-emoji {
            font-size: 105px;
            position: relative;
            z-index: 1;
            animation: float 3s ease-in-out infinite;
            filter: drop-shadow(0 5px 3px rgba(0,0,0,.13));
        }

        @keyframes float {
            0%,100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        .character-card h3 {
            color: var(--dark);
            font-size: 17px;
        }

        .character-card p {
            color: #71806e;
            font-size: 12px;
            line-height: 1.6;
            margin-top: 5px;
        }

        .character-label {
            display: inline-block;
            margin-top: 12px;
            background: var(--green);
            color: white;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 900;
        }

        .lesson-content {
            min-width: 0;
        }

        .dialogue-card {
            background: rgba(255,253,247,.96);
            border: 1px solid rgba(255,255,255,.85);
            border-radius: 22px;
            padding: 27px;
            box-shadow: 0 10px 28px rgba(39,75,45,.09);
            position: relative;
            overflow: hidden;
        }

        .dialogue-card::before {
            content: "";
            display: block;
            height: 105px;
            margin: -27px -27px 23px;
            background:
                linear-gradient(180deg, rgba(185,215,220,.25), rgba(255,253,247,.12)),
                linear-gradient(150deg, transparent 37%, #8cae82 37.5%, #8cae82 53%, transparent 53.5%),
                linear-gradient(210deg, transparent 34%, #668c67 34.5%, #668c67 55%, transparent 55.5%),
                linear-gradient(180deg, #b9d8df 0%, #dce9ca 68%, #a6c17b 69%, #739954 100%);
            border-radius: 22px 22px 0 0;
        }

        .dialogue-heading {
            display: flex;
            align-items: center;
            gap: 11px;
            margin-bottom: 18px;
        }

        .mini-avatar {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            background: #f1e7c9;
            border-radius: 14px;
            font-size: 28px;
        }

        .dialogue-heading small {
            color: #a0805e;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1px;
        }

        .dialogue-heading h2 {
            color: var(--dark);
            font-size: 17px;
            margin-top: 2px;
        }

        .speech-bubble {
            background: #edf3e8;
            border: 1px solid #dfe9d7;
            padding: 22px 24px;
            border-radius: 5px 19px 19px 19px;
            color: #435445;
            font-size: 14px;
            line-height: 1.9;
        }

        .visual-card {
            margin-top: 19px;
            background:
                linear-gradient(100deg, rgba(247,240,223,.96), rgba(247,240,223,.82)),
                linear-gradient(180deg, #b9d7dc, #a8c17e);
            border: 1px solid #eee2c7;
            border-radius: 19px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 17px;
            position: relative;
            overflow: hidden;
        }

        .visual-card::after {
            content: "🌾  🌱  🌾";
            position: absolute;
            right: 12px;
            bottom: -5px;
            font-size: 30px;
            opacity: .22;
            pointer-events: none;
        }

        .visual-icon {
            width: 67px;
            height: 67px;
            flex-shrink: 0;
            background: #fffaf0;
            border: 1px solid rgba(139,98,69,.12);
            border-radius: 17px;
            display: grid;
            place-items: center;
            font-size: 37px;
            position: relative;
            z-index: 1;
        }

        .visual-card h3 {
            color: #76553b;
            font-size: 14px;
            margin-bottom: 5px;
            position: relative;
            z-index: 1;
        }

        .visual-card p {
            color: #88755f;
            font-size: 12px;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        .video-card {
            background: rgba(255,253,247,.97);
            border: 1px solid #ebe5d6;
            border-radius: 22px;
            padding: 22px;
            margin-top: 19px;
            box-shadow: 0 9px 25px rgba(39,75,45,.07);
        }

        .video-heading {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }

        .video-icon {
            width: 45px;
            height: 45px;
            display: grid;
            place-items: center;
            background: #e8efdf;
            border-radius: 14px;
            font-size: 23px;
            flex-shrink: 0;
        }

        .video-heading h3 {
            color: var(--dark);
            font-size: 16px;
        }

        .video-heading p {
            color: #879184;
            font-size: 12px;
            margin-top: 3px;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 16px;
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
            font-size: 12px;
            line-height: 1.7;
            margin-top: 12px;
        }

        .points-card {
            background: rgba(255,253,247,.97);
            border: 1px solid #ebe5d6;
            border-radius: 19px;
            padding: 22px;
            margin-top: 19px;
            box-shadow: 0 9px 25px rgba(39,75,45,.07);
        }

        .points-card h3 {
            color: var(--dark);
            font-size: 15px;
            margin-bottom: 14px;
        }

        .points-list {
            list-style: none;
            display: grid;
            gap: 11px;
        }

        .points-list li {
            display: flex;
            gap: 10px;
            color: #657363;
            font-size: 13px;
            line-height: 1.6;
        }

        .points-list .check {
            color: #5e915d;
            font-weight: 900;
        }

        .objectives {
            background: rgba(232,239,223,.97);
            border: 1px solid #dce6d2;
            border-radius: 19px;
            padding: 20px 22px;
            margin-top: 19px;
            box-shadow: 0 8px 22px rgba(39,75,45,.06);
        }

        .objectives h3 {
            color: var(--dark);
            font-size: 14px;
            margin-bottom: 10px;
        }

        .objectives ul {
            padding-left: 19px;
            color: #667664;
            font-size: 12px;
            line-height: 1.9;
        }

        .controls {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 20px;
        }

        .control-button {
            border: 0;
            cursor: pointer;
            border-radius: 30px;
            padding: 13px 21px;
            font-size: 12px;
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
            box-shadow: 0 5px 13px rgba(40,92,58,.18);
        }

        .control-button:disabled {
            opacity: .4;
            cursor: not-allowed;
        }

        .finish {
            display: none;
            background: rgba(232,239,223,.98);
            border: 1px solid #dce6d2;
            border-radius: 20px;
            padding: 25px;
            text-align: center;
            margin-top: 20px;
        }

        .finish-icon {
            font-size: 48px;
        }

        .finish h3 {
            color: var(--dark);
            margin: 9px 0;
        }

        .finish p {
            color: #72806f;
            font-size: 13px;
            line-height: 1.7;
            margin-bottom: 17px;
        }

        .finish a {
            display: inline-block;
            background: var(--green);
            color: white;
            border-radius: 30px;
            padding: 12px 19px;
            font-size: 12px;
            font-weight: 900;
        }

        .chapter-navigation {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-top: 23px;
        }

        .chapter-navigation a {
            color: var(--green);
            font-size: 12px;
            font-weight: 900;
            background: rgba(255,253,247,.97);
            border: 1px solid #e9e4d6;
            padding: 12px 16px;
            border-radius: 13px;
            box-shadow: 0 5px 15px rgba(39,75,45,.06);
        }

        footer {
            background: var(--dark);
            color: #dce8d7;
            text-align: center;
            padding: 23px;
            font-size: 12px;
            line-height: 1.8;
            margin-top: 15px;
        }

        @media(max-width:760px) {
            .navbar {
                padding: 0 5%;
            }

            .page {
                padding: 25px 5% 50px;
            }

            .learning-area {
                grid-template-columns: 1fr;
            }

            .character-card {
                position: static;
                display: flex;
                align-items: center;
                text-align: left;
                gap: 15px;
                padding: 13px;
            }

            .character-scene {
                width: 90px;
                min-height: 90px;
                flex-shrink: 0;
                margin: 0;
            }

            .character-emoji {
                font-size: 58px;
            }

            .character-scene::after {
                font-size: 13px;
                letter-spacing: 2px;
            }

            .lesson-header {
                padding: 24px;
            }

            .header-icon {
                width: 65px;
                height: 65px;
                font-size: 34px;
            }
        }

        @media(max-width:480px) {
            .brand {
                font-size: 17px;
            }

            .back-link {
                font-size: 11px;
            }

            .header-icon {
                display: none;
            }

            .dialogue-card {
                padding: 19px;
            }

            .dialogue-card::before {
                margin: -19px -19px 20px;
                height: 85px;
            }

            .speech-bubble {
                padding: 18px;
                font-size: 13px;
            }

            .visual-card {
                align-items: flex-start;
                padding: 15px;
            }

            .visual-icon {
                width: 55px;
                height: 55px;
                font-size: 29px;
            }

            .video-card {
                padding: 15px;
            }

            .controls {
                align-items: stretch;
            }

            .control-button {
                padding: 12px 14px;
            }

            .chapter-navigation a {
                font-size: 10px;
                padding: 10px;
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
        <div>
            <span class="header-tag">
                MATERI {{ $subbab['nomor'] }} · {{ $subbab['kategori'] }}
            </span>

            <h1>{{ $subbab['judul'] }}</h1>
            <p>{{ $subbab['deskripsi'] }}</p>
        </div>

        <div class="header-icon">{{ $subbab['ikon'] }}</div>
    </header>

    <section class="progress-card">
        <div class="progress-top">
            <span id="stepLabel">Bagian 1 dari {{ count($subbab['langkah']) }}</span>
            <span id="progressPercent">0%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </section>

    <section class="learning-area">

        <aside class="character-card">
            <div class="character-scene">
                <div class="character-emoji">🧑‍🌾</div>
            </div>

            <div>
                <h3>Pak Tani</h3>
                <p>Sahabat belajar pertanianmu. Siap menemanimu memahami setiap materi!</p>
                <span class="character-label">PEMANDU BELAJAR</span>
            </div>
        </aside>

        <div class="lesson-content">

            <article class="dialogue-card">
                <div class="dialogue-heading">
                    <div class="mini-avatar">🧑‍🌾</div>

                    <div>
                        <small>PAK TANI MENJELASKAN</small>
                        <h2 id="lessonTitle">{{ $subbab['langkah'][0]['judul'] }}</h2>
                    </div>
                </div>

                <div class="speech-bubble" id="lessonText">{{ $subbab['langkah'][0]['teks'] }}</div>

                <div class="visual-card">
                    <div class="visual-icon" id="visualIcon">{{ $subbab['langkah'][0]['visual'] }}</div>

                    <div>
                        <h3 id="visualTitle">{{ $subbab['langkah'][0]['visual_judul'] }}</h3>
                        <p id="visualText">{{ $subbab['langkah'][0]['visual_teks'] }}</p>
                    </div>
                </div>
            </article>

            <article class="video-card">
                <div class="video-heading">
                    <div class="video-icon">▶️</div>

                    <div>
                        <h3>Video Pembelajaran</h3>
                        <p>{{ $subbab['video_judul'] }} · {{ $subbab['video_durasi'] }}</p>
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
                    🎬 Simak video berikut untuk melihat contoh penerapan materi
                    yang telah dijelaskan oleh Pak Tani.
                </p>
            </article>

            <article class="points-card">
                <h3>🌿 Hal Penting yang Perlu Diingat</h3>

                <ul class="points-list" id="pointsList">
                    @foreach($subbab['langkah'][0]['poin'] as $poin)
                        <li>
                            <span class="check">✓</span>
                            <span>{{ $poin }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>

            <article class="objectives">
                <h3>🎯 Tujuan Pembelajaran</h3>

                <ul>
                    @foreach($subbab['tujuan'] as $tujuan)
                        <li>{{ $tujuan }}</li>
                    @endforeach
                </ul>
            </article>

            <div class="controls">
                <button type="button" class="control-button previous" id="previousButton" disabled>
                    ← Sebelumnya
                </button>

                <button type="button" class="control-button next" id="nextButton">
                    Selanjutnya →
                </button>
            </div>

            <div class="finish" id="finishPanel">
                <div class="finish-icon">🎉</div>
                <h3>Selamat, Materi Selesai!</h3>

                <p>
                    Kamu telah menyelesaikan pembelajaran ini bersama Pak Tani.
                    Terus semangat belajar dan terapkan pengetahuanmu
                    dalam kegiatan pertanian.
                </p>

                <a href="{{ route('materi.index') }}">Kembali ke Daftar Materi</a>
            </div>

            <div class="chapter-navigation">
                @if($subbabSebelumnya)
                    <a href="{{ route('materi.show', $subbabSebelumnya['slug']) }}">
                        ← {{ $subbabSebelumnya['judul'] }}
                    </a>
                @else
                    <a href="{{ route('materi.index') }}">← Daftar Materi</a>
                @endif

                @if($subbabBerikutnya)
                    <a href="{{ route('materi.show', $subbabBerikutnya['slug']) }}">
                        Materi Berikutnya →
                    </a>
                @else
                    <a href="{{ route('materi.index') }}">Selesai Belajar ✓</a>
                @endif
            </div>

        </div>
    </section>
</main>

<footer>
    <strong>AgroLoka</strong><br>
    Belajar pertanian, memahami tanah, dan menumbuhkan masa depan.
</footer>

<script type="application/json" id="data-langkah">{!! json_encode($subbab['langkah'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) !!}</script>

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

        const persentase = Math.round(((posisi + 1) / langkah.length) * 100);

        progressFill.style.width = persentase + '%';
        progressPercent.textContent = persentase + '%';

        stepLabel.textContent = 'Bagian ' + (posisi + 1) + ' dari ' + langkah.length;

        previousButton.disabled = posisi === 0;

        nextButton.textContent = posisi === langkah.length - 1
            ? 'Selesaikan Materi ✓'
            : 'Selanjutnya →';

        nextButton.disabled = false;
        finishPanel.style.display = 'none';
    }

    previousButton.addEventListener('click', function() {
        if (posisi > 0) {
            posisi--;
            tampilkanLangkah();
        }
    });

    nextButton.addEventListener('click', function() {
        if (posisi < langkah.length - 1) {
            posisi++;
            tampilkanLangkah();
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
