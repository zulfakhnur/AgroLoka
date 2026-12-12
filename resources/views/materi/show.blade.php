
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
            margin-left: 270px;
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
            body {
                margin-left: 0;
            }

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
                padding-top: 24px;
            }

            .lesson-header {
                border-radius: 22px;
                padding: 27px 23px;
            }

            .lesson-header h1 {
                font-size: 29px;
            }

            .lesson-header p {
                font-size: 15px;
            }

            .header-icon {
                width: 65px;
                height: 65px;
                border-radius: 20px;
                font-size: 37px;
            }

            .guide-card {
                padding: 17px;
                gap: 13px;
            }

            .guide-avatar {
                width: 65px;
                height: 65px;
                font-size: 42px;
            }

            .guide-copy h2 {
                font-size: 19px;
            }

            .guide-copy p {
                font-size: 14px;
            }

            .speech-bubble {
                font-size: 17px;
                line-height: 1.9;
            }

            .visual-card {
                padding: 18px;
                gap: 13px;
            }

            .visual-icon {
                width: 62px;
                height: 62px;
                font-size: 36px;
            }

            .visual-card h3 {
                font-size: 18px;
            }

            .visual-card p {
                font-size: 14px;
            }

            .points-list li {
                font-size: 15px;
            }

            .enrichment-text p {
                font-size: 15px;
            }

            .farmer-note {
                font-size: 15px;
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

        @media(max-width: 420px) {
            .lesson-header {
                display: block;
            }

            .header-icon {
                display: none;
            }

            .guide-card {
                align-items: flex-start;
            }

            .guide-avatar {
                width: 54px;
                height: 54px;
                font-size: 34px;
            }

            .progress-card {
                padding: 18px;
            }

            .progress-top {
                font-size: 13px;
            }
        }
    </style>
</head>


<body>

@include('layouts.partials.sidebar')

<nav class="navbar">
    <a href="{{ route('materi.index') }}" class="brand">
        <span class="brand-icon">🌾</span>
        <span>AgroLoka</span>
    </a>

    <a href="{{ route('materi.index') }}" class="back-link">
        ← Kembali ke Daftar Materi
    </a>
</nav>

<main class="page">
    <div class="breadcrumb">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        /
        <a href="{{ route('materi.index') }}">Materi</a>
        /
        {{ $subbab['judul'] }}
    </div>

    <section class="lesson-header">
        <div class="header-copy">
            <div class="header-tag">
                MATERI PEMBELAJARAN AGROLOKA
            </div>

            <h1>{{ $subbab['judul'] }}</h1>

            <p>
                {{ $subbab['deskripsi'] ?? 'Pelajari materi pengelolaan lahan pertanian melalui pembelajaran interaktif AgroLoka.' }}
            </p>
        </div>

        <div class="header-icon">🌱</div>
    </section>

    <section class="progress-card">
        <div class="progress-top">
            <span>Progres Membaca Materi</span>
            <span id="progressText">0%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill" id="progressFill"></div>
        </div>
    </section>

    <section class="guide-card">
        <div class="guide-avatar">🧑‍🌾</div>

        <div class="guide-copy">
            <small>PENDAMPING BELAJAR</small>
            <h2>Pak Tani</h2>
            <p>
                Halo, teman-teman! Mari belajar bersama tentang
                pengelolaan lahan pertanian. Baca setiap bagian
                dengan teliti dan pahami penjelasannya, ya!
            </p>
        </div>
    </section>

    <div class="learning-area">
        <div class="lesson-content">

            <section class="dialogue-card">
                <div class="dialogue-heading">
                    <div class="mini-avatar">🧑‍🌾</div>

                    <div>
                        <small>MARI BELAJAR BERSAMA PAK TANI</small>
                        <h2 id="judulBagian"></h2>
                    </div>
                </div>

                <div class="speech-bubble" id="isiMateri"></div>

                <div class="visual-card" id="visualCard">
                    <div class="visual-icon" id="visualIcon">🌱</div>

                    <div>
                        <h3 id="visualJudul"></h3>
                        <p id="visualDeskripsi"></p>
                    </div>
                </div>
            </section>

            <section class="points-card">
                <h2 class="section-heading">Hal Penting yang Perlu Dipahami</h2>
                <ul class="points-list" id="poinMateri"></ul>
            </section>

            <section class="enrichment-card">
                <h2 class="section-heading">Contoh dalam Kegiatan Pertanian</h2>
                <div class="enrichment-text" id="contohMateri"></div>

                <div class="farmer-note" id="catatanPakTani"></div>
            </section>

            <section class="objectives">
                <h2 class="section-heading">Tujuan Pembelajaran</h2>
                <ul id="tujuanMateri"></ul>
            </section>

            <div class="controls">
                <button class="control-button previous" id="btnSebelumnya">
                    ← Bagian Sebelumnya
                </button>

                <button class="control-button next" id="btnSelanjutnya">
                    Bagian Selanjutnya →
                </button>
            </div>

            <section class="finish" id="materiSelesai">
                <div class="finish-icon">🎉</div>

                <h3>Materi Berhasil Dipelajari!</h3>

                <p>
                    Hebat! Kamu sudah menyelesaikan seluruh bagian materi.
                    Selanjutnya, tonton video pembelajaran sebelum
                    melanjutkan ke simulasi interaktif.
                </p>

                <a href="#video">Lanjut ke Video Pembelajaran</a>
            </section>

            <article class="video-card" id="video">
                <div class="video-heading">
                    <div class="video-icon">🎬</div>

                    <div>
                        <h3>Video Pembelajaran</h3>
                        <p>Tonton video berikut untuk memperdalam pemahamanmu.</p>
                    </div>
                </div>

                <div class="video-wrapper">
                    <iframe
                        src="https://www.youtube-nocookie.com/embed/{{ $subbab['video'] }}"
                        title="Video Pembelajaran AgroLoka"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>
                </div>

                <p class="video-note">
                    Perhatikan penjelasan dalam video dan hubungkan
                    dengan materi yang sudah kamu pelajari.
                </p>
            </article>

            <section class="chapter-navigation">
                <a href="{{ route('materi.index') }}">
                    ← Daftar Materi
                </a>

                <a href="#video">
                    Tonton Video Pembelajaran →
                </a>
            </section>

        </div>
    </div>
</main>

<footer>
    <p>AgroLoka - Media Pembelajaran Pengelolaan Lahan Pertanian</p>
    <p>Belajar pertanian dengan cara yang menarik dan interaktif.</p>
</footer>

<script>
    const langkah = @json($subbab['langkah'] ?? []);
    const tujuan = @json($subbab['tujuan'] ?? []);

    let posisi = 0;

    const judulBagian = document.getElementById('judulBagian');
    const isiMateri = document.getElementById('isiMateri');
    const visualIcon = document.getElementById('visualIcon');
    const visualJudul = document.getElementById('visualJudul');
    const visualDeskripsi = document.getElementById('visualDeskripsi');
    const poinMateri = document.getElementById('poinMateri');
    const contohMateri = document.getElementById('contohMateri');
    const catatanPakTani = document.getElementById('catatanPakTani');
    const tujuanMateri = document.getElementById('tujuanMateri');

    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');

    const btnSebelumnya = document.getElementById('btnSebelumnya');
    const btnSelanjutnya = document.getElementById('btnSelanjutnya');

    const materiSelesai = document.getElementById('materiSelesai');

    function tampilkanLangkah() {
        if (langkah.length === 0) {
            judulBagian.textContent = 'Materi belum tersedia';
            isiMateri.textContent = 'Belum ada isi materi yang dapat ditampilkan.';
            btnSelanjutnya.disabled = true;
            return;
        }

        const data = langkah[posisi];
        const terakhir = posisi === langkah.length - 1;

        judulBagian.textContent = data.judul ?? '';
        isiMateri.textContent = data.teks ?? '';

        visualIcon.textContent = data.visual ?? '🌱';
        visualJudul.textContent = data.visual_judul ?? '';
        visualDeskripsi.textContent = data.visual_teks ?? '';

        poinMateri.innerHTML = '';

        (data.poin ?? []).forEach(poin => {
            const li = document.createElement('li');
            li.innerHTML = '<span class="check">✓</span>';

            const teks = document.createElement('span');
            teks.textContent = poin;

            li.appendChild(teks);
            poinMateri.appendChild(li);
        });

        contohMateri.innerHTML = '';

        const paragraf = document.createElement('p');
        paragraf.textContent = data.contoh ?? '';
        contohMateri.appendChild(paragraf);

        catatanPakTani.textContent = data.catatan ?? '';

        tujuanMateri.innerHTML = '';

        tujuan.forEach(item => {
            const li = document.createElement('li');
            li.textContent = item;
            tujuanMateri.appendChild(li);
        });

        const progres = Math.round(((posisi + 1) / langkah.length) * 100);

        progressFill.style.width = progres + '%';
        progressText.textContent = progres + '%';

        btnSebelumnya.disabled = posisi === 0;

        btnSelanjutnya.textContent = terakhir
            ? 'Selesaikan Materi ✓'
            : 'Bagian Selanjutnya →';

        materiSelesai.style.display = 'none';

        document.querySelector('.enrichment-card').style.display =
            terakhir ? 'block' : 'none';

        document.querySelector('.objectives').style.display =
            terakhir ? 'block' : 'none';
    }

    btnSebelumnya.addEventListener('click', function () {
        if (posisi > 0) {
            posisi--;
            tampilkanLangkah();
        }
    });

    btnSelanjutnya.addEventListener('click', function () {
        if (posisi < langkah.length - 1) {
            posisi++;
            tampilkanLangkah();
        } else {
            materiSelesai.style.display = 'block';
            btnSelanjutnya.disabled = true;

            materiSelesai.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
        }
    });

    tampilkanLangkah();
</script>

</body>
</html>

