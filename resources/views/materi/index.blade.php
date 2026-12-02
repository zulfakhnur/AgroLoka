<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materi Pembelajaran | AgroLoka</title>
    <link rel="stylesheet" href="{{ asset('css/agroloka.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar">
        <a href="{{ route('dashboard') }}" class="brand">
            <span class="brand-icon">🌱</span>
            <span>Agro<span class="brand-highlight">Loka</span></span>
        </a>

        <nav class="nav-links">
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('materi.index') }}" class="active">Materi</a>
            <form action="{{ route('keluar') }}" method="POST">
                @csrf
                <button type="submit" class="nav-logout">Keluar</button>
            </form>
        </nav>
    </header>

    <main>
        <section class="materi-hero">
            <div class="hero-content">
                <span class="eyebrow">RUANG BELAJAR AGROLOKA</span>
                <h1>Mengenal Pengolahan<br><span>Tanah Pertanian</span></h1>
                <p>
                    Pelajari teknik pengolahan tanah, sanitasi lahan,
                    sistem pengolahan, hingga penggunaan alat pertanian
                    melalui materi yang terstruktur dan mudah dipahami.
                </p>
                <a href="#daftar-materi" class="btn-primary">
                    Mulai Belajar <span>→</span>
                </a>
            </div>

            <div class="hero-decoration">
                <div class="hero-circle">🌿</div>
                <span class="floating-leaf leaf-one">🍃</span>
                <span class="floating-leaf leaf-two">🌱</span>
                <div class="hero-note">
                    <strong>5 Subbab</strong>
                    <span>Materi pembelajaran</span>
                </div>
            </div>
        </section>

        <section class="learning-intro" id="daftar-materi">
            <div>
                <span class="eyebrow">JALUR PEMBELAJARAN</span>
                <h2>Jelajahi Materi</h2>
                <p>Pilih subbab dan pelajari setiap tahapan pengolahan tanah.</p>
            </div>
            <div class="material-count">
                <strong>{{ $subbabs->count() }}</strong>
                <span>Subbab tersedia</span>
            </div>
        </section>

        @php
            $deskripsi = [
                1 => 'Kenali dasar pengolahan tanah dan perannya dalam mendukung pertumbuhan tanaman.',
                2 => 'Pelajari cara membersihkan lahan dan memenuhi syarat lahan pertanian yang baik.',
                3 => 'Pahami berbagai sistem pengolahan lahan untuk tanaman sayuran.',
                4 => 'Kenali alat-alat pertanian dan fungsinya dalam proses pengolahan tanah.',
                5 => 'Pelajari pola pengolahan tanah agar pekerjaan lebih efektif dan terarah.'
            ];

            $ikon = [
                1 => '🌱',
                2 => '🧹',
                3 => '🌾',
                4 => '🚜',
                5 => '🪴'
            ];
        @endphp

        <section class="material-grid">
            @forelse ($subbabs as $subbab)
                <article class="material-card">
                    <div class="material-card-top">
                        <span class="material-number">
                            SUBBAB {{ str_pad($subbab->urutan, 2, '0', STR_PAD_LEFT) }}
                        </span>
                        <span class="material-icon">
                            {{ $ikon[$subbab->urutan] ?? '🌿' }}
                        </span>
                    </div>

                    <h3>{{ $subbab->judul }}</h3>

                    <p>
                        {{ $subbab->ringkasan ?: ($deskripsi[$subbab->urutan] ?? 'Pelajari materi pengolahan tanah pertanian.') }}
                    </p>

                    <div class="material-card-footer">
                        <span>📖 {{ $subbab->materis_count }} materi</span>
                        <a href="{{ route('materi.show', $subbab->slug) }}">
                            Pelajari <span>→</span>
                        </a>
                    </div>
                </article>
            @empty
                <div class="empty-state">
                    <span>📚</span>
                    <h3>Materi sedang disiapkan</h3>
                    <p>Belum ada subbab pembelajaran yang tersedia.</p>
                </div>
            @endforelse
        </section>
    </main>

    <footer class="site-footer">
        <a href="{{ route('dashboard') }}" class="brand">
            🌱 AgroLoka
        </a>
        <p>Belajar mengolah tanah, menumbuhkan masa depan.</p>
        <span>© {{ date('Y') }} AgroLoka</span>
    </footer>
</body>
</html>
