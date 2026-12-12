@php
    $progres = $progres ?? null;

    $materiSelesai = (bool) ($progres?->materi_selesai);
    $videoSelesai = (bool) ($progres?->video_selesai);
    $simulasiSelesai = (bool) ($progres?->simulasi_selesai);
    $kuisSelesai = (bool) ($progres?->kuis_selesai);

    $routeSimulasi = [
        'pengenalan-pengolahan-tanah' => 'simulasi.bedah-tanah',
        'sanitasi-dan-syarat-lahan' => 'simulasi.bersihkan-lahan',
        'sistem-pengolahan-lahan' => 'simulasi.bentuk-lahan',
        'syarat-dan-alat-pengolahan-mekanis' => 'simulasi.cek-lahan',
        'pola-pengolahan-tanah' => 'simulasi.rencana-jalur',
    ];

    $namaRouteSimulasi = $routeSimulasi[$subbab['slug']] ?? null;

    $jumlahSelesai = count(array_filter([
        $materiSelesai,
        $videoSelesai,
        $simulasiSelesai,
        $kuisSelesai,
    ]));

    $persentase = ($jumlahSelesai / 4) * 100;
@endphp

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
            padding: 12px 5%;
            background: rgba(255, 253, 247, .96);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 3px 18px rgba(39, 75, 45, .06);
            position: sticky;
            top: 0;
            z-index: 20;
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
            width: min(1250px, 94%);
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
            box-shadow: var(--shadow);
        }

        .header-tag {
            color: #e3eedb;
            font-size: 13px;
            letter-spacing: 1.7px;
            font-weight: 900;
        }

        .lesson-header h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(30px, 4vw, 45px);
            line-height: 1.2;
            margin: 13px 0;
        }

        .lesson-header p {
            color: #e1ebdc;
            font-size: 18px;
            line-height: 1.8;
        }

        .header-icon {
            width: 105px;
            height: 105px;
            flex-shrink: 0;
            border-radius: 30px;
            background: rgba(255,255,255,.14);
            display: grid;
            place-items: center;
            font-size: 58px;
        }

        .progress-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 20px;
            padding: 22px 27px;
            margin-top: 22px;
            box-shadow: var(--shadow);
        }

        .progress-top {
            display: flex;
            justify-content: space-between;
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
            width: {{ $persentase }}%;
            background: linear-gradient(90deg, #4b8955, #a4c879);
            border-radius: 20px;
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
            color: var(--brown);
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

        .content-card,
        .stage-card,
        .summary-card,
        .video-card {
            background: var(--white);
            border: 1px solid var(--line);
            border-radius: 26px;
            box-shadow: var(--shadow);
            padding: clamp(24px, 4vw, 45px);
            margin-top: 24px;
        }

        .section-heading {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(22px, 3vw, 28px);
            margin-bottom: 24px;
        }

        .material-text {
            color: #354b39;
            font-size: clamp(18px, 1.5vw, 21px);
            line-height: 2;
            text-align: justify;
        }

        .material-text p {
            margin-bottom: 23px;
        }

        .material-text p:last-child {
            margin-bottom: 0;
        }

        .stage-card h2,
        .video-card h2,
        .summary-card h2 {
            color: var(--dark);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 24px;
            margin-bottom: 12px;
        }

        .stage-card p,
        .video-card p {
            color: var(--muted);
            font-size: 16px;
            line-height: 1.8;
        }

        .stage-status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 30px;
            background: #e8efdf;
            color: var(--green);
            font-weight: 900;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .locked {
            background: #f2eee4;
            border-color: #e5dece;
        }

        .locked .stage-status {
            background: #e8e1d3;
            color: #88765c;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 20px;
            background: #172b1c;
            margin-top: 20px;
        }

        .video-wrapper iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: 0;
        }

        .video-note {
            margin-top: 14px;
        }

        .action-button,
        .link-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 0;
            cursor: pointer;
            border-radius: 40px;
            padding: 15px 25px;
            font-size: 15px;
            font-weight: 900;
            margin-top: 20px;
            transition: .2s;
        }

        .action-button,
        .link-button {
            background: var(--green);
            color: white;
        }

        .action-button:hover,
        .link-button:hover {
            background: var(--dark);
            transform: translateY(-2px);
        }

        .completed-button {
            background: #e8efdf;
            color: var(--green);
            cursor: default;
        }

        .summary-card {
            background: #fffaf0;
            border-color: #eee2c7;
        }

        .summary-card ul {
            padding-left: 24px;
            color: #536653;
            font-size: 17px;
            line-height: 2;
        }

        .objectives-card {
            background: #e8efdf;
            border-color: #dce6d2;
        }

        .notice {
            padding: 16px 20px;
            border-radius: 16px;
            background: #f5f0df;
            color: #786344;
            line-height: 1.8;
            margin-top: 17px;
            font-size: 14px;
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
        }

        footer {
            background: var(--dark);
            color: #dce8d7;
            text-align: center;
            padding: 30px 20px;
            font-size: 15px;
            line-height: 1.9;
        }

        @media(max-width: 700px) {
            .navbar {
                padding: 12px 4%;
            }

            .brand {
                font-size: 19px;
            }

            .back-link {
                font-size: 12px;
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
            }

            .guide-card {
                padding: 15px;
                gap: 14px;
            }

            .guide-avatar {
                width: 65px;
                height: 65px;
                font-size: 43px;
            }

            .guide-copy h2 {
                font-size: 19px;
            }

            .guide-copy p {
                font-size: 14px;
            }

            .material-text {
                font-size: 17px;
                line-height: 1.9;
            }

            .chapter-navigation {
                flex-direction: column;
            }
        }

        @media(max-width: 420px) {
            .header-icon {
                display: none;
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

        <div class="header-icon">
            {{ $subbab['ikon'] }}
        </div>
    </header>

    <section class="progress-card">
        <div class="progress-top">
            <span>Progres Pembelajaran</span>
            <span>{{ number_format($persentase, 0) }}%</span>
        </div>

        <div class="progress-track">
            <div class="progress-fill"></div>
        </div>
    </section>

    <section class="guide-card">
        <div class="guide-avatar">🧑‍🌾</div>

        <div class="guide-copy">
            <small>SAHABAT BELAJAR AGROLOKA</small>
            <h2>Pak Tani</h2>
            <p>
                Halo, teman-teman! Mari kita belajar bersama.
                Bacalah seluruh penjelasan materi berikut sampai selesai
                sebelum melanjutkan ke video pembelajaran.
            </p>
        </div>
    </section>

    <article class="content-card">
        <h2 class="section-heading">📖 Materi Pembelajaran</h2>

        <div class="material-text">
            @foreach($subbab['langkah'] as $langkah)
                <p>{{ $langkah['teks'] }}</p>
            @endforeach
        </div>
    </article>

    <section class="stage-card">
        <span class="stage-status">
            {{ $materiSelesai ? '✓ Materi sudah selesai' : 'Tahap 1 · Membaca materi' }}
        </span>

        <h2>Materi Pembelajaran</h2>

        <p>
            {{ $materiSelesai
                ? 'Kamu sudah menyelesaikan bacaan materi ini.'
                : 'Jika sudah membaca seluruh materi di atas, tandai materi sebagai selesai untuk membuka video pembelajaran.' }}
        </p>

        @if(!$materiSelesai)
            <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'materi']) }}">
                @csrf
                <button type="submit" class="action-button">
                    Saya Sudah Selesai Membaca ✓
                </button>
            </form>
        @else
            <button type="button" class="action-button completed-button" disabled>
                Materi Selesai ✓
            </button>
        @endif
    </section>

    @if($materiSelesai)

        <section class="video-card">
            <span class="stage-status">
                {{ $videoSelesai ? '✓ Video sudah selesai' : 'Tahap 2 · Video pembelajaran' }}
            </span>

            <h2>▶️ Video Pembelajaran</h2>

            <p>
                {{ $subbab['video_judul'] }} · {{ $subbab['video_durasi'] }}
            </p>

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
                Simak video sampai selesai untuk memahami contoh penerapan
                materi dalam kegiatan pertanian.
            </p>

            @if(!$videoSelesai)
                <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'video']) }}">
                    @csrf
                    <button type="submit" class="action-button">
                        Saya Sudah Menonton Video ✓
                    </button>
                </form>

                <div class="notice">
                    Tombol ini merupakan konfirmasi dari siswa.
                    Sistem belum memverifikasi durasi tontonan YouTube secara otomatis.
                </div>
            @else
                <button type="button" class="action-button completed-button" disabled>
                    Video Selesai ✓
                </button>
            @endif
        </section>

    @else

        <section class="stage-card locked">
            <span class="stage-status">🔒 Belum terbuka</span>
            <h2>Video Pembelajaran</h2>
            <p>
                Selesaikan bacaan materi terlebih dahulu untuk membuka video.
            </p>
        </section>

    @endif

    @if($videoSelesai)

        <section class="stage-card">
            <span class="stage-status">
                {{ $simulasiSelesai ? '✓ Simulasi sudah selesai' : 'Tahap 3 · Simulasi interaktif' }}
            </span>

            <h2>🚜 Simulasi Interaktif</h2>

            <p>
                Terapkan pengetahuan yang telah kamu pelajari melalui
                simulasi interaktif pada materi ini.
            </p>

            @if($namaRouteSimulasi && \Illuminate\Support\Facades\Route::has($namaRouteSimulasi))
                <a href="{{ route($namaRouteSimulasi) }}" class="link-button">
                    Buka Simulasi →
                </a>
            @endif

            @if(!$simulasiSelesai)
                <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'simulasi']) }}">
                    @csrf
                    <button type="submit" class="action-button">
                        Saya Sudah Menyelesaikan Simulasi ✓
                    </button>
                </form>

                <div class="notice">
                    Selesaikan simulasi terlebih dahulu sebelum menekan tombol
                    konfirmasi penyelesaian.
                </div>
            @else
                <button type="button" class="action-button completed-button" disabled>
                    Simulasi Selesai ✓
                </button>
            @endif
        </section>

    @else

        <section class="stage-card locked">
            <span class="stage-status">🔒 Belum terbuka</span>
            <h2>Simulasi Interaktif</h2>
            <p>
                Selesaikan video pembelajaran terlebih dahulu untuk membuka simulasi.
            </p>
        </section>

    @endif

    @if($simulasiSelesai)

        <section class="stage-card">
            <span class="stage-status">
                {{ $kuisSelesai ? '✓ Kuis sudah selesai' : 'Tahap 4 · Kuis latihan' }}
            </span>

            <h2>📝 Kuis Latihan</h2>

            <p>
                Uji pemahamanmu melalui kuis latihan pilihan ganda
                berdasarkan materi yang telah dipelajari.
            </p>

            <a
                href="{{ route('agroloka.soal.mulai', str_pad($subbab['nomor'], 2, '0', STR_PAD_LEFT)) }}"
                class="link-button">
                Mulai Kuis Latihan →
            </a>

            @if(!$kuisSelesai)
                <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'kuis']) }}">
                    @csrf
                    <button type="submit" class="action-button">
                        Saya Sudah Menyelesaikan Kuis ✓
                    </button>
                </form>

                <div class="notice">
                    Selesaikan kuis terlebih dahulu sebelum menekan tombol
                    konfirmasi penyelesaian.
                </div>
            @else
                <button type="button" class="action-button completed-button" disabled>
                    Kuis Selesai ✓
                </button>
            @endif
        </section>

    @else

        <section class="stage-card locked">
            <span class="stage-status">🔒 Belum terbuka</span>
            <h2>Kuis Latihan</h2>
            <p>
                Selesaikan simulasi terlebih dahulu untuk membuka kuis latihan.
            </p>
        </section>

    @endif

    @if($kuisSelesai)

        <section class="summary-card">
            <h2>🌱 Hal yang Perlu Diingat</h2>

            <ul>
                @foreach($subbab['langkah'][count($subbab['langkah']) - 1]['poin'] as $poin)
                    <li>{{ $poin }}</li>
                @endforeach
            </ul>
        </section>

        <section class="summary-card objectives-card">
            <h2>🎯 Tujuan Pembelajaran</h2>

            <ul>
                @foreach($subbab['tujuan'] as $tujuan)
                    <li>{{ $tujuan }}</li>
                @endforeach
            </ul>
        </section>

        <section class="stage-card">
            <span class="stage-status">✓ Seluruh tahap selesai</span>
            <h2>🎉 Selamat!</h2>
            <p>
                Kamu telah menyelesaikan materi {{ $subbab['judul'] }},
                video pembelajaran, simulasi interaktif, dan kuis latihan.
                Terus semangat belajar bersama AgroLoka!
            </p>

            <a href="{{ route('materi.index') }}" class="link-button">
                Kembali ke Daftar Materi
            </a>
        </section>

    @else

        <section class="stage-card locked">
            <span class="stage-status">🔒 Belum terbuka</span>
            <h2>🌱 Hal yang Perlu Diingat dan Tujuan Pembelajaran</h2>
            <p>
                Bagian ini akan muncul setelah kamu menyelesaikan kuis latihan.
            </p>
        </section>

    @endif

    <div class="chapter-navigation">
        <a href="{{ route('materi.index') }}">
            ← Daftar Materi
        </a>
    </div>

</main>

<footer>
    <strong>AgroLoka</strong><br>
    Belajar pertanian, memahami tanah, dan menumbuhkan masa depan.
</footer>

</body>
</html>
