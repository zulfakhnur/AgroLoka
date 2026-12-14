<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subbab['judul'] }} | AgroLoka</title>

    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Nunito', sans-serif;
            background: #f5f3e9;
            color: #354536;
            margin-left: 270px;
        }

        .page-container {
            width: 100%;
            max-width: 1250px;
            margin: auto;
            padding: 30px;
        }

        .top-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .back-link {
            color: #426b48;
            text-decoration: none;
            font-weight: 800;
        }

        .chapter-label {
            background: #e4eddf;
            color: #426b48;
            padding: 9px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 800;
        }

        .hero {
            background: linear-gradient(120deg, #244b32, #47764d);
            color: white;
            padding: 35px;
            border-radius: 22px;
            margin-bottom: 25px;
        }

        .hero small {
            display: block;
            color: #dcebd9;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .hero h1 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(25px, 4vw, 36px);
            font-weight: 800;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .hero p {
            color: #edf5e9;
            font-size: 16px;
            line-height: 1.8;
            max-width: 850px;
        }

        .content-card {
            background: #fffefa;
            border: 1px solid #e8e4d5;
            border-radius: 20px;
            padding: 32px;
            margin-bottom: 25px;
            box-shadow: 0 5px 18px rgba(48, 65, 43, .05);
        }

        .section-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 23px;
            color: #294d32;
            font-weight: 800;
            margin-bottom: 18px;
        }

        .instruction-card {
            background: #f0f5e9;
            border-left: 5px solid #628c51;
        }

        .instruction-card p {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 12px;
        }

        .instruction-list {
            padding-left: 24px;
            margin-top: 12px;
        }

        .instruction-list li {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 8px;
            padding-left: 5px;
        }

        .pak-tani {
            display: flex;
            align-items: flex-start;
            gap: 18px;
            background: #f8f1df;
            border: 1px solid #eadbb8;
            border-radius: 18px;
            padding: 20px;
            margin-bottom: 25px;
        }

        .pak-tani-avatar {
            width: 65px;
            height: 65px;
            min-width: 65px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8dfc7;
            border-radius: 50%;
            font-size: 38px;
        }

        .pak-tani h3 {
            color: #76572d;
            font-size: 17px;
            font-weight: 900;
            margin-bottom: 6px;
        }

        .pak-tani p {
            color: #65583f;
            font-size: 15px;
            line-height: 1.8;
        }

        .materi-pembahasan {
            padding: 22px 0;
            border-bottom: 1px solid #e9e5d9;
        }

        .materi-pembahasan:first-child {
            padding-top: 5px;
        }

        .materi-pembahasan:last-child {
            border-bottom: none;
            padding-bottom: 5px;
        }

        .materi-pembahasan h2 {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 21px;
            font-weight: 800;
            color: #294d32;
            line-height: 1.5;
            margin-bottom: 10px;
        }

        .materi-pembahasan p {
            color: #454d43;
            font-size: 17px;
            line-height: 1.95;
            text-align: justify;
            margin: 0;
        }

        .materi-visual {
            margin-top: 14px;
            background: #f4f5eb;
            padding: 15px 18px;
            border-radius: 12px;
        }

        .materi-visual strong {
            display: block;
            color: #426b48;
            margin-bottom: 5px;
        }

        .materi-visual p {
            font-size: 15px;
            line-height: 1.8;
        }

        .poin-list {
            padding-left: 22px;
            margin-top: 10px;
        }

        .poin-list li {
            margin-bottom: 7px;
            line-height: 1.7;
        }

        .action-area {
            background: #edf3e8;
            border-radius: 16px;
            padding: 22px;
            margin-top: 25px;
            text-align: center;
        }

        .action-area h3 {
            color: #294d32;
            font-size: 19px;
            font-weight: 900;
            margin-bottom: 8px;
        }

        .action-area p {
            color: #5d695a;
            line-height: 1.7;
            margin-bottom: 15px;
        }

        .main-button {
            display: inline-block;
            border: none;
            border-radius: 12px;
            padding: 13px 23px;
            background: #386b43;
            color: white;
            font-family: inherit;
            font-size: 15px;
            font-weight: 900;
            text-decoration: none;
            cursor: pointer;
            transition: .2s;
        }

        .main-button:hover {
            background: #254d30;
            transform: translateY(-2px);
        }

        .secondary-button {
            background: #8a7044;
        }

        .secondary-button:hover {
            background: #705832;
        }

        .completed-label {
            display: inline-block;
            color: #28623b;
            background: #dceedd;
            padding: 9px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 900;
        }

        .video-frame {
            width: 100%;
            aspect-ratio: 16 / 9;
            border: none;
            border-radius: 15px;
            background: #17251a;
        }

        .video-title {
            color: #294d32;
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 15px;
        }

        .locked-card {
            text-align: center;
            padding: 35px 20px;
            background: #f2f0e8;
            border: 1px dashed #c9c4b4;
            border-radius: 15px;
            color: #777566;
        }

        .lock-icon {
            font-size: 35px;
            margin-bottom: 10px;
        }

        .locked-card h3 {
            color: #555849;
            margin-bottom: 7px;
        }

        .locked-card p {
            line-height: 1.7;
        }

        .success-message {
            background: #e2f1df;
            color: #28623b;
            padding: 13px 17px;
            border-radius: 12px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .error-message {
            background: #f8e5df;
            color: #a13c2d;
            padding: 13px 17px;
            border-radius: 12px;
            font-weight: 800;
            margin-bottom: 20px;
        }

        .objectives-list {
            padding-left: 23px;
        }

        .objectives-list li {
            font-size: 16px;
            line-height: 1.8;
            margin-bottom: 9px;
        }

        .bottom-navigation {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            flex-wrap: wrap;
            margin-top: 30px;
        }

        .bottom-navigation a {
            color: #426b48;
            text-decoration: none;
            font-weight: 900;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 900px) {
            body {
                margin-left: 0;
            }

            .page-container {
                padding: 20px 15px;
            }

            .content-card {
                padding: 23px 18px;
            }

            .hero {
                padding: 27px 22px;
            }

            .materi-pembahasan h2 {
                font-size: 19px;
            }

            .materi-pembahasan p {
                font-size: 16px;
            }

            .pak-tani {
                gap: 12px;
                padding: 15px;
            }

            .pak-tani-avatar {
                width: 52px;
                height: 52px;
                min-width: 52px;
                font-size: 30px;
            }
        }
    </style>
</head>

<body>

    @include('layouts.partials.sidebar')

    @php
        $progres = \App\Models\ProgresPembelajaran::where('user_id', auth()->id())
            ->where('materi_slug', $subbab['slug'])
            ->first();

        $materiSudahSelesai = $progres && $progres->materi_selesai;
        $videoSudahSelesai = $progres && $progres->video_selesai;
        $simulasiSudahSelesai = $progres && $progres->simulasi_selesai;
        $kuisSudahSelesai = $progres && $progres->kuis_selesai;

        $videoId = $subbab['video'] ?? '';

        if (preg_match('~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:watch\?v=|embed/|shorts/))([A-Za-z0-9_-]{11})~', $videoId, $hasilVideo)) {
            $videoId = $hasilVideo[1];
        }

        $videoEmbedUrl = $videoId
            ? 'https://www.youtube-nocookie.com/embed/' . $videoId
            : null;

        $simulasiRoutes = [
            'pengenalan-pengolahan-tanah' => 'simulasi.bedah-tanah',
            'sanitasi-dan-syarat-lahan' => 'simulasi.bersihkan-lahan',
            'sistem-pengolahan-lahan' => 'simulasi.bentuk-lahan',
            'syarat-dan-alat-pengolahan-mekanis' => 'simulasi.cek-lahan',
            'pola-pengolahan-tanah' => 'simulasi.pola-pengolahan',
        ];

        $simulasiRoute = $simulasiRoutes[$subbab['slug']] ?? null;
        $nomorKuis = str_pad($subbab['nomor'], 2, '0', STR_PAD_LEFT);
    @endphp


    <main class="page-container">

        <div class="top-navigation">
            <a href="{{ route('materi.index') }}" class="back-link">
                ← Kembali ke Daftar Materi
            </a>

            <span class="chapter-label">
                MATERI {{ $subbab['nomor'] }}
            </span>
        </div>

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        <section class="hero">
            <small>AGROLOKA • PEMBELAJARAN PERTANIAN</small>
            <h1>{{ $subbab['judul'] }}</h1>
            <p>{{ $subbab['deskripsi'] }}</p>
        </section>

        <section class="content-card instruction-card">
            <h2 class="section-heading">📖 Petunjuk Belajar</h2>

            <p>
                Sebelum mempelajari materi, bacalah petunjuk berikut agar
                kegiatan belajar dapat dilakukan dengan baik dan terarah.
            </p>

            <ol class="instruction-list">
                <li>Bacalah seluruh materi dari awal hingga akhir secara berurutan.</li>
                <li>Perhatikan setiap judul pembahasan dan pahami penjelasan yang disampaikan.</li>
                <li>Pahami istilah, tahapan, tujuan, serta hal-hal penting yang berkaitan dengan pengolahan tanah.</li>
                <li>Amati ilustrasi atau contoh yang disediakan untuk membantu memahami materi.</li>
                <li>Catat informasi penting yang belum dipahami agar dapat dipelajari kembali.</li>
                <li>Setelah selesai membaca seluruh materi, tekan tombol penyelesaian untuk membuka video pembelajaran.</li>
            </ol>
        </section>

        <section class="pak-tani">
            <div class="pak-tani-avatar">🧑‍🌾</div>

            <div>
                <h3>Halo, Sobat AgroLoka!</h3>
                <p>
                    Selamat datang di pembelajaran kali ini. Yuk, pelajari materi
                    berikut dengan teliti. Pahami setiap pembahasan agar kamu
                    mengetahui bagaimana pengolahan tanah dilakukan dengan tepat
                    sebelum kegiatan penanaman.
                </p>
            </div>
        </section>

        <section class="content-card" id="materi">
            <h2 class="section-heading">📚 Materi Pembelajaran</h2>

            @forelse($subbab['langkah'] as $langkah)
                <article class="materi-pembahasan">

                    <h2>{{ $langkah['judul'] }}</h2>

                    <p>{{ $langkah['teks'] }}</p>

                    @if(!empty($langkah['visual_judul']) || !empty($langkah['visual_teks']))
                        <div class="materi-visual">

                            @if(!empty($langkah['visual_judul']))
                                <strong>{{ $langkah['visual_judul'] }}</strong>
                            @endif

                            @if(!empty($langkah['visual_teks']))
                                <p>{{ $langkah['visual_teks'] }}</p>
                            @endif

                        </div>
                    @endif

                </article>
            @empty
                <p>Materi pembelajaran belum tersedia.</p>
            @endforelse

            <div class="action-area">

                @if($materiSudahSelesai)
                    <span class="completed-label">
                        ✓ Materi Telah Diselesaikan
                    </span>

                    <p style="margin-top: 12px;">
                        Kamu sudah menyelesaikan pembacaan materi ini.
                    </p>
                @else
                    <h3>Sudah Selesai Membaca?</h3>

                    <p>
                        Pastikan kamu telah membaca seluruh pembahasan sebelum
                        melanjutkan ke video pembelajaran.
                    </p>

                    <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'materi']) }}">
                        @csrf

                        <button type="submit" class="main-button">
                            ✓ Tandai Materi Selesai
                        </button>
                    </form>
                @endif

            </div>
        </section>

        <section class="content-card" id="video">
            <h2 class="section-heading">🎬 Video Pembelajaran</h2>

            @if($materiSudahSelesai)

                @if(!empty($subbab['video']))
                    <h3 class="video-title">
                        {{ $subbab['video_judul'] ?? 'Video Pembelajaran' }}
                    </h3>

                    <iframe
                        class="video-frame"
                        src="{{ $videoEmbedUrl }}"
                        title="{{ $subbab['video_judul'] ?? 'Video Pembelajaran AgroLoka' }}"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        allowfullscreen>
                    </iframe>

                    <div class="action-area">

                        @if($videoSudahSelesai)
                            <span class="completed-label">
                                ✓ Video Telah Diselesaikan
                            </span>

                            <p style="margin-top: 12px;">
                                Video pembelajaran sudah ditandai selesai.
                            </p>
                        @else
                            <h3>Sudah Menonton Video?</h3>

                            <p>
                                Setelah selesai menonton video sampai akhir,
                                tandai video sebagai selesai untuk membuka simulasi.
                            </p>

                            <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'video']) }}">
                                @csrf

                                <button type="submit" class="main-button">
                                    ✓ Tandai Video Selesai
                                </button>
                            </form>
                        @endif

                    </div>
                @else
                    <div class="locked-card">
                        <div class="lock-icon">🎬</div>
                        <h3>Video Belum Tersedia</h3>
                        <p>Video untuk materi ini belum ditambahkan.</p>
                    </div>
                @endif

            @else
                <div class="locked-card">
                    <div class="lock-icon">🔒</div>
                    <h3>Video Masih Terkunci</h3>
                    <p>
                        Selesaikan pembacaan materi terlebih dahulu untuk
                        membuka video pembelajaran.
                    </p>
                </div>
            @endif
        </section>

        <section class="content-card" id="simulasi">
            <h2 class="section-heading">🚜 Simulasi Praktik</h2>

            @if($videoSudahSelesai)

                @if($simulasiRoute && \Illuminate\Support\Facades\Route::has($simulasiRoute))
                    <div class="action-area">
                        <h3>Waktunya Mencoba!</h3>

                        <p>
                            Terapkan pengetahuan yang telah kamu pelajari melalui
                            simulasi interaktif. Ikuti instruksi di dalam simulasi
                            hingga kegiatan selesai.
                        </p>

                        <a href="{{ route($simulasiRoute) }}" class="main-button">
                            Mulai Simulasi →
                        </a>

                        @if($simulasiSudahSelesai)
                            <p style="margin-top: 15px;">
                                <span class="completed-label">
                                    ✓ Simulasi Telah Diselesaikan
                                </span>
                            </p>
                        @else
                            <p style="margin-top: 15px;">
                                Setelah menyelesaikan simulasi, kembali ke halaman
                                ini untuk menandai simulasi selesai.
                            </p>

                            <form method="POST" action="{{ route('progres.tandai', [$subbab['slug'], 'simulasi']) }}">
                                @csrf

                                <button type="submit" class="main-button secondary-button">
                                    ✓ Tandai Simulasi Selesai
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <div class="locked-card">
                        <div class="lock-icon">⚠️</div>
                        <h3>Simulasi Belum Tersedia</h3>
                        <p>Rute simulasi untuk materi ini belum tersedia.</p>
                    </div>
                @endif

            @else
                <div class="locked-card">
                    <div class="lock-icon">🔒</div>
                    <h3>Simulasi Masih Terkunci</h3>
                    <p>
                        Selesaikan materi dan video pembelajaran terlebih dahulu
                        untuk membuka simulasi.
                    </p>
                </div>
            @endif
        </section>

        <section class="content-card" id="kuis">
            <h2 class="section-heading">✏️ Kuis dan Latihan</h2>

            @if($simulasiSudahSelesai)
                <div class="action-area">
                    <h3>Uji Pemahamanmu!</h3>

                    <p>
                        Kerjakan kuis latihan untuk mengukur pemahamanmu terhadap
                        materi yang telah dipelajari. Bacalah setiap pertanyaan
                        dengan teliti sebelum memilih jawaban.
                    </p>

                    <a href="{{ route('agroloka.soal.mulai', $nomorKuis) }}" class="main-button">
                        Mulai Kuis →
                    </a>

                    @if($kuisSudahSelesai)
                        <p style="margin-top: 15px;">
                            <span class="completed-label">
                                ✓ Kuis Telah Diselesaikan
                            </span>
                        </p>
                    @endif
                </div>
            @else
                <div class="locked-card">
                    <div class="lock-icon">🔒</div>
                    <h3>Kuis Masih Terkunci</h3>
                    <p>
                        Selesaikan simulasi praktik terlebih dahulu untuk
                        membuka kuis dan latihan.
                    </p>
                </div>
            @endif
        </section>

        @if($kuisSudahSelesai)

            <section class="content-card">
                <h2 class="section-heading">💡 Hal yang Perlu Diingat</h2>

                @php
                    $langkahTerakhir = collect($subbab['langkah'])->last();
                    $poinPenting = $langkahTerakhir['poin'] ?? [];
                @endphp

                @if(is_array($poinPenting) && count($poinPenting))
                    <ul class="poin-list">
                        @foreach($poinPenting as $poin)
                            <li>{{ $poin }}</li>
                        @endforeach
                    </ul>
                @else
                    <p style="line-height: 1.8; text-align: justify;">
                        Pahami kembali setiap pembahasan dalam materi ini dan
                        ingat informasi penting yang berkaitan dengan pengolahan tanah.
                    </p>
                @endif
            </section>

            <section class="content-card">
                <h2 class="section-heading">🎯 Tujuan Pembelajaran</h2>

                @if(is_array($subbab['tujuan'] ?? null))
                    <ul class="objectives-list">
                        @foreach($subbab['tujuan'] as $tujuan)
                            <li>{{ $tujuan }}</li>
                        @endforeach
                    </ul>
                @elseif(!empty($subbab['tujuan']))
                    <p style="font-size: 16px; line-height: 1.8; text-align: justify;">
                        {{ $subbab['tujuan'] }}
                    </p>
                @else
                    <p>Tujuan pembelajaran belum tersedia.</p>
                @endif
            </section>

        @endif

        <div class="bottom-navigation">
            <a href="{{ route('materi.index') }}">
                ← Daftar Materi
            </a>

            <a href="{{ route('dashboard') }}">
                Kembali ke Dashboard →
            </a>
        </div>

    </main>

</body>
</html>