<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 1: Bedah Tanah | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">

    <style>
        /* Kolom kiri simulasi 1 lebih sempit dari CSS bersama */
        .grid { grid-template-columns: 230px 1fr 270px; }

        /* Tombol pilihan tingkat pengolahan */
        .lbl { margin: 0 0 6px; font-size: .85rem; color: #5d6b5f; }
        .seg { display: grid; gap: 8px; }

        .seg button {
            padding: 10px;
            border: 2px solid var(--hijau-muda);
            background: #fff;
            border-radius: 10px;
            font: inherit;
            text-align: left;
            cursor: pointer;
        }

        .seg button[aria-pressed="true"] {
            border-color: var(--hijau);
            background: var(--hijau-muda);
            font-weight: 700;
        }

        .cek { display: flex; gap: 8px; margin-top: 14px; cursor: pointer; }

        /* Gambar penampang tanah */
        .tag  { fill: #fff; opacity: .85; }
        .tagt { font-size: 11px; fill: var(--teks); }
        #akar { transform-origin: 260px 150px; }

        #akar, #retak, #pori, #organikSvg, #cacing g {
            transition: all .6s;
        }
    </style>
</head>

<body>
<div class="wrap">

    <!-- ===== KARTU MISI ===== -->
    <header class="misi">
        <div>
            <b>Simulasi 1: Bedah Tanah</b>
            <p>Misi: siapkan tanah agar akar tumbuh baik, cacing tetap hidup, dan bahan organik tercampur.</p>
            <a href="{{ route('materi.show', 'pengenalan-pengolahan-tanah') }}" style="color:#fff">← Kembali ke materi</a>
        </div>

        <div class="status">
            Percobaan: <b id="percobaan">0</b>
            <span class="bintang" id="bintang" aria-label="Bintang">☆☆☆</span>
        </div>
    </header>

    <main class="grid">

        <!-- ===== KIRI: ATUR KONDISI ===== -->
        <section class="card">
            <h2>Atur kondisi</h2>
            <p class="lbl">Tingkat pengolahan</p>

            <div class="seg" role="group" aria-label="Tingkat pengolahan">
                <button data-olah="tidak" aria-pressed="true">Tidak diolah</button>
                <button data-olah="cukup" aria-pressed="false">Diolah secukupnya</button>
                <button data-olah="lebih" aria-pressed="false">Diolah berlebihan</button>
            </div>

            <label class="cek">
                <input type="checkbox" id="organik"> Tambah bahan organik
            </label>
        </section>

        <!-- ===== TENGAH: GAMBAR PENAMPANG TANAH ===== -->
        <section class="card scene">
            <svg viewBox="0 0 520 380" role="img" aria-label="Penampang tanah dan permukaan lahan">

                <defs>
                    <linearGradient id="langit" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0"  stop-color="#8CC5E3"/>
                        <stop offset=".6" stop-color="#F9E6B8"/>
                        <stop offset="1"  stop-color="#F4C9A0"/>
                    </linearGradient>
                </defs>

                <!-- Langit, matahari, dan bukit -->
                <rect width="520" height="150" fill="url(#langit)"/>
                <circle cx="440" cy="50" r="22" fill="#F2B84B"/>
                <path d="M0 130Q80 80 170 120T340 110T520 120V160H0Z" fill="#B9A9C9" opacity=".6"/>
                <path d="M0 145Q120 100 230 140T520 135V165H0Z" fill="#2F6B5E"/>

                <!-- Permukaan lahan -->
                <path d="M0 150Q130 138 260 150T520 148V172H0Z" fill="#4C8C4A"/>

                <!-- Empat lapisan tanah: humus, tanah bawah, liat, kerikil -->
                <path d="M0 165Q130 160 260 168T520 164V228H0Z" fill="#4A3222"/>
                <path d="M0 226Q130 218 260 228T520 224V282H0Z" fill="#A8532E"/>
                <path d="M0 280Q130 272 260 282T520 278V328H0Z" fill="#D9A441"/>
                <path d="M0 326Q130 320 260 328T520 324V380H0Z" fill="#7D7480"/>

                <!-- Batu di lapisan kerikil -->
                <g fill="#5d5666">
                    <circle cx="90"  cy="350" r="9"/>
                    <circle cx="300" cy="355" r="12"/>
                    <circle cx="450" cy="345" r="8"/>
                </g>

                <!-- Retakan (terlihat jelas saat tanah padat) -->
                <g id="retak" stroke="#2b1a10" stroke-width="2" fill="none">
                    <path d="M60 170l14 18-10 16"/>
                    <path d="M200 172l-12 20 14 14"/>
                    <path d="M380 170l12 22-8 14"/>
                </g>

                <!-- Pori-pori (terlihat jelas saat tanah gembur) -->
                <g id="pori" fill="#6b4a33">
                    <circle cx="110" cy="190" r="6"/>
                    <circle cx="170" cy="205" r="5"/>
                    <circle cx="320" cy="195" r="6"/>
                    <circle cx="420" cy="208" r="5"/>
                    <circle cx="250" cy="185" r="4"/>
                </g>

                <!-- Bahan organik (daun dan sisa tanaman) -->
                <g id="organikSvg" fill="#A8C94B">
                    <ellipse cx="130" cy="180" rx="9" ry="4"/>
                    <ellipse cx="230" cy="200" rx="9" ry="4"/>
                    <ellipse cx="350" cy="185" rx="9" ry="4"/>
                    <ellipse cx="470" cy="200" rx="9" ry="4"/>
                    <ellipse cx="60"  cy="205" rx="9" ry="4"/>
                </g>

                <!-- Akar tanaman (memanjang sesuai nilai akar) -->
                <g id="akar" stroke="#E8D9B0" stroke-width="3" fill="none" stroke-linecap="round">
                    <path d="M260 150Q250 200 240 290"/>
                    <path d="M262 150Q285 210 300 280"/>
                    <path d="M258 150Q220 190 190 250"/>
                    <path d="M264 150Q310 190 340 245"/>
                    <path d="M260 170Q240 230 250 300"/>
                </g>

                <!-- Tiga cacing (muncul sesuai nilai cacing) -->
                <g id="cacing" stroke="#F4A9A0" stroke-width="5" fill="none" stroke-linecap="round">
                    <g id="c0"><path d="M90 245q10-12 20 0t20 0"/></g>
                    <g id="c1"><path d="M380 250q10-12 20 0t20 0"/></g>
                    <g id="c2"><path d="M180 205q10-12 20 0t20 0"/></g>
                </g>

                <!-- Label nama lapisan tanah -->
                <rect class="tag" x="8" y="172" width="104" height="18" rx="9"/>
                <text class="tagt" x="16" y="185">Lapisan humus</text>

                <rect class="tag" x="8" y="232" width="104" height="18" rx="9"/>
                <text class="tagt" x="16" y="245">Tanah bawah</text>

                <rect class="tag" x="8" y="286" width="104" height="18" rx="9"/>
                <text class="tagt" x="16" y="299">Lapisan liat</text>

                <rect class="tag" x="8" y="334" width="120" height="18" rx="9"/>
                <text class="tagt" x="16" y="347">Lapisan kerikil</text>
            </svg>
        </section>

        <!-- ===== KANAN: HASIL ===== -->
        <section class="card">
            <h2>Hasil</h2>
            <div id="meter"></div>

            <div class="bubble" aria-live="polite">
                <span>🧑‍🌾</span>
                <p id="pesan">Halo, aku Pak Tani. Atur kondisi tanahnya, lalu tekan Jalankan.</p>
            </div>
        </section>
    </main>

    <!-- ===== TOMBOL AKSI ===== -->
    <div class="aksi">
        <button class="utama" id="jalan">Jalankan</button>
        <button id="ulang">Ulangi kondisi</button>
    </div>
</div>

<!-- ===== DIALOG "TEBAK DULU" ===== -->
<dialog id="tebak">
    <h2>Tebak dulu</h2>
    <p>Menurutmu, apa akibat dari kondisi yang kamu pilih?</p>
    <button data-tebak="baik">Akar tumbuh dengan baik</button>
    <button data-tebak="sulit">Akar sulit menembus tanah</button>
    <button data-tebak="cacing">Cacing tanah terganggu</button>
</dialog>

<script>
    /* ========== 1. TABEL ATURAN: kondisi -> hasil ==========
       Pesan mengikuti materi. Angka meter hanya contoh (validasi ke guru). */
    const ATURAN = {
        tidak: { gembur: 15, akar: 20, cacing: 70, kunci: 'sulit',
                 pesan: 'Tanah yang padat menghambat perkembangan akar.' },
        cukup: { gembur: 85, akar: 85, cacing: 80, kunci: 'baik',
                 pesan: 'Diolah secukupnya, tanah jadi gembur dan akar mudah menembus.' },
        lebih: { gembur: 40, akar: 45, cacing: 20, kunci: 'cacing',
                 pesan: 'Pengolahan berlebihan memadatkan tanah dan mengganggu organisme di dalamnya.' }
    };

    const METER = [
        ['gembur',  'Kegemburan tanah'],
        ['akar',    'Pertumbuhan akar'],
        ['cacing',  'Aktivitas cacing'],
        ['organik', 'Bahan organik']
    ];

    const AWAL = { gembur: 15, akar: 20, cacing: 70, organik: 30 };
    const kondisi = { olah: 'tidak', organik: false };
    let percobaan = 0;

    const $ = selector => document.querySelector(selector);


    /* ========== 2. BANGUN PANEL METER ========== */
    $('#meter').innerHTML = METER.map(([id, nama]) => `
        <div class="meter">
            <div class="nama"><span>${nama}</span><b id="n-${id}">0</b></div>
            <div class="batang"><div class="isi" id="m-${id}"></div></div>
        </div>
    `).join('');


    /* ========== 3. HITUNG HASIL DARI KONDISI ========== */
    function hitung(k) {
        const aturan = ATURAN[k.olah];
        let organik = 30;

        if (k.organik) {
            // Kalau tanah tidak diolah, bahan organik tidak tercampur
            organik += (k.olah === 'tidak') ? 10 : 40;
        }

        return { gembur: aturan.gembur, akar: aturan.akar, cacing: aturan.cacing, organik };
    }


    /* ========== 4. TAMPILKAN HASIL (METER DAN GAMBAR) ========== */
    const zona = nilai => nilai >= 70 ? 'ok' : nilai >= 40 ? 'warn' : 'bad';

    function tampil(h) {
        // Meter
        METER.forEach(([id]) => {
            $('#m-' + id).style.width = h[id] + '%';
            $('#m-' + id).className = 'isi ' + zona(h[id]);
            $('#n-' + id).textContent = h[id];
        });

        // Gambar
        $('#akar').style.transform = `scaleY(${0.25 + h.akar / 133})`;
        $('#retak').style.opacity = (100 - h.gembur) / 100;
        $('#pori').style.opacity = h.gembur / 100;
        $('#organikSvg').style.opacity = h.organik / 100;

        // Cacing: muncul satu per satu sesuai nilai
        [25, 50, 75].forEach((batas, i) => {
            $('#c' + i).style.opacity = h.cacing >= batas ? 1 : 0.08;
        });
    }


    /* ========== 5. PILIHAN KONDISI DARI SISWA ========== */
    function tandaiTombol() {
        document.querySelectorAll('[data-olah]').forEach(tombol => {
            tombol.setAttribute('aria-pressed', tombol.dataset.olah === kondisi.olah);
        });
    }

    document.querySelectorAll('[data-olah]').forEach(tombol => {
        tombol.onclick = () => {
            kondisi.olah = tombol.dataset.olah;
            tandaiTombol();
        };
    });

    $('#organik').onchange = e => { kondisi.organik = e.target.checked; };


    /* ========== 6. ALUR: JALANKAN -> TEBAK -> HASIL -> CEK MISI ========== */
    $('#jalan').onclick = () => $('#tebak').showModal();

    document.querySelectorAll('[data-tebak]').forEach(tombol => {
        tombol.onclick = () => {
            $('#tebak').close();

            percobaan++;
            $('#percobaan').textContent = percobaan;

            const aturan = ATURAN[kondisi.olah];
            const hasil = hitung(kondisi);
            tampil(hasil);

            const benar = tombol.dataset.tebak === aturan.kunci;
            let pesan = (benar ? 'Tebakanmu tepat! ' : 'Belum tepat, ini pelajarannya: ') + aturan.pesan;

            const misiSelesai = hasil.akar >= 70 && hasil.cacing >= 60 && hasil.organik >= 60;

            if (misiSelesai) {
                const bintang = percobaan <= 2 ? 3 : percobaan <= 4 ? 2 : 1;
                $('#bintang').textContent = '★'.repeat(bintang) + '☆'.repeat(3 - bintang);
                pesan += ' Misi selesai! Skor simulasi tidak masuk nilai.';
            } else if (hasil.organik < 60) {
                pesan += ' Bahan organik belum tercampur dengan baik.';
            }

            $('#pesan').textContent = pesan;
        };
    });


    /* ========== 7. ULANGI KONDISI ========== */
    $('#ulang').onclick = () => {
        kondisi.olah = 'tidak';
        kondisi.organik = false;
        $('#organik').checked = false;

        tandaiTombol();
        tampil(AWAL);
        $('#pesan').textContent = 'Kondisi dikembalikan. Coba kombinasi yang lain!';
    };


    /* Tampilan awal saat halaman dibuka */
    tampil(AWAL);
</script>
</body>
</html>