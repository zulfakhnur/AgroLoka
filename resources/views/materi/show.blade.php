<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subbab->judul }} - AgroLoka</title>
    <link rel="stylesheet" href="{{ asset('css/agroloka.css') }}">
</head>
<body>

<nav class="agro-navbar">
    <a href="{{ route('materi.index') }}" class="agro-logo">
        Agro<span>Loka.</span>
    </a>

    <div class="agro-nav-links">
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('materi.index') }}" class="active">Materi</a>
        <a href="#">Latihan</a>
        <a href="#">Permainan</a>
    </div>

    <div class="agro-user">
        {{ auth()->user()->name }}
    </div>
</nav>

<main class="materi-container">

    <section class="detail-hero">
        <a href="{{ route('materi.index') }}">← Kembali ke daftar materi</a>

        <h1>{{ $subbab->judul }}</h1>

        <p>
            {{ $subbab->ringkasan ?: 'Pelajari materi pengolahan tanah dan persiapan lahan pertanian.' }}
        </p>
    </section>

    <div class="detail-layout">

        <section class="detail-content">

            <h2>Tujuan Pembelajaran</h2>

            <p>
                {{ $subbab->tujuan ?: 'Setelah mempelajari materi ini, siswa diharapkan memahami konsep dan penerapan pengolahan tanah.' }}
            </p>

            <hr style="border:0;border-top:1px solid #EDE6D8;margin:28px 0;">

            <h2>Materi Pembelajaran</h2>

            @forelse ($subbab->materis as $index => $materi)
                <article style="margin-top:30px;">

                    <h3>
                        {{ $index + 1 }}. {{ $materi->judul }}
                    </h3>

                    @if ($materi->gambar)
                        <img
                            src="{{ asset('storage/' . $materi->gambar) }}"
                            alt="{{ $materi->judul }}"
                            style="width:100%;margin:15px 0;"
                        >
                    @endif

                    <div>
                        {!! nl2br(e($materi->konten)) !!}
                    </div>

                    @if ($materi->gif)
                        <img
                            src="{{ asset('storage/' . $materi->gif) }}"
                            alt="Ilustrasi {{ $materi->judul }}"
                            style="width:100%;margin-top:20px;"
                        >
                    @endif

                    @if ($materi->youtube_url)
                        <h3>Video Pembelajaran</h3>

                        <iframe
                            src="{{ $materi->youtube_url }}"
                            title="Video {{ $materi->judul }}"
                            allowfullscreen>
                        </iframe>
                    @endif

                </article>
            @empty
                <p>Konten materi belum ditambahkan oleh guru.</p>
            @endforelse

            <div style="margin-top:35px;">
                <a href="{{ route('materi.index') }}" class="materi-link">
                    Selesai Membaca
                </a>
            </div>

        </section>

        <aside class="detail-sidebar">
            <h3>Informasi Pembelajaran</h3>

            <div class="tujuan-box">
                <strong>Yang akan kamu pelajari:</strong>
                <p>{{ $subbab->tujuan ?: 'Memahami materi dan penerapan pengolahan tanah.' }}</p>
            </div>

            <p class="sidebar-note">
                Baca setiap bagian materi dengan teliti. Perhatikan gambar
                dan video pembelajaran untuk membantu memahami proses
                pengolahan lahan.
            </p>

            <p class="sidebar-note">
                <strong>Jumlah bagian:</strong>
                {{ $subbab->materis->count() }}
            </p>
        </aside>

    </div>

</main>

<footer class="materi-footer">
    AgroLoka — Belajar Pertanian, Membangun Masa Depan.
</footer>

</body>
</html>
