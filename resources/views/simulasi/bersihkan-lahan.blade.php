<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 2: Bersihkan dan Siapkan Lahan | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">

    <style>
        /* ========== KHUSUS SIMULASI 2 ========== */
        .grid-lahan { grid-template-columns: 1.6fr 1fr; align-items: start; }
        .tahap[hidden] { display: none; }

        /* Lahan: background + benda PNG di atasnya */
        .lahan {
            position: relative;
            aspect-ratio: 16 / 9;
            overflow: hidden;
            border-radius: 12px;
            background: #8B6245 center / cover no-repeat;
        }

        .objek-lahan {
            position: absolute;
            transform: translate(-50%, -50%);
            padding: 0;
            border: 0;
            background: none;
            cursor: pointer;
            transition: opacity .5s, transform .5s;
        }

        .objek-lahan img { display: block; width: 100%; height: auto; pointer-events: none; }
        .objek-lahan .cadangan { font-size: clamp(1.4rem, 4vw, 2.6rem); }

        .objek-lahan:hover img,
        .objek-lahan[aria-pressed="true"] img {
            filter: drop-shadow(0 0 6px #fff) drop-shadow(0 0 3px #F2B84B);
        }

        .objek-lahan[aria-pressed="true"] { transform: translate(-50%, -50%) scale(1.08); }
        .objek-lahan.selesai { opacity: 0; transform: translate(-50%, -50%) scale(.6); pointer-events: none; }

        .progres { display: flex; align-items: center; margin-top: 10px; font-size: .88rem; }
        .progres-batang { flex: 1; height: 10px; margin-left: 12px; background: var(--hijau-muda); border-radius: 8px; overflow: hidden; }
        .progres-batang div { height: 100%; width: 0; background: var(--ok); transition: width .5s; }

        /* Panel kanan */
        .kosong { color: #5d6b5f; font-size: .9rem; }
        .jenis { display: inline-block; margin: 2px 0 8px; padding: 2px 10px; border-radius: 999px; font-size: .78rem; font-weight: 700; color: #fff; }
        .jenis.gulma { background: var(--ok); }
        .jenis.organik { background: var(--cokelat); }
        .jenis.sakit { background: var(--bad); }
        .jenis.anorganik { background: #5C7A99; }
        .jenis.benda { background: #7A7A7A; }

        .daftar-alat { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; margin-top: 8px; }

        .alat {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px;
            border: 2px solid var(--hijau-muda);
            border-radius: 10px;
            background: #fff;
            font: inherit;
            font-size: .85rem;
            color: var(--teks);
            cursor: pointer;
        }

        .alat img { width: 56px; height: 56px; object-fit: contain; }
        .alat .cadangan { font-size: 2rem; line-height: 56px; }
        .alat:hover:not([disabled]) { border-color: var(--hijau); }
        .alat[disabled] { cursor: default; }
        .alat.salah { border-color: var(--bad); opacity: .55; }
        .alat.benar { border-color: var(--ok); background: var(--hijau-muda); }

        .umpan { margin-top: 10px; padding: 10px; border-radius: 10px; font-size: .88rem; }
        .umpan.ok { background: #E3F0E1; border-left: 5px solid var(--ok); }
        .umpan.salah { background: #F8E6DF; border-left: 5px solid var(--bad); }
        .umpan:empty { display: none; }

        .tombol {
            display: inline-block;
            margin-top: 12px;
            padding: 11px 22px;
            border: 0;
            border-radius: 10px;
            background: var(--hijau);
            color: #fff;
            font: inherit;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .tombol.kedua { background: var(--cokelat); font-weight: 400; }
        .tombol[hidden] { display: none; }

        /* Pemeriksaan */
        .cek-list { list-style: none; margin: 0 0 12px; padding: 0; font-size: .9rem; }
        .cek-list li { padding: 3px 0; }
        .tabel-gulir { overflow-x: auto; }
        .ringkasan { width: 100%; border-collapse: collapse; font-size: .88rem; }
        .ringkasan th, .ringkasan td { padding: 8px; text-align: left; border-bottom: 1px solid var(--hijau-muda); }

        /* pH */
        .ph-angka { font-size: 2.4rem; font-weight: 700; text-align: center; margin: 6px 0; }
        .ph-skala input[type=range] {
            width: 100%;
            height: 12px;
            border-radius: 8px;
            background: linear-gradient(90deg, #C65A3A, #E0A33A 30%, #4C8C4A 40%, #4C8C4A 60%, #5C7A99 75%, #6A4C93);
            -webkit-appearance: none;
            appearance: none;
        }
        .ph-skala input[type=range]::-webkit-slider-thumb {
            width: 28px; height: 28px; border-radius: 50%;
            background: #fff; border: 4px solid var(--hijau);
            -webkit-appearance: none; cursor: pointer;
        }
        .ph-skala input[type=range]::-moz-range-thumb {
            width: 20px; height: 20px; border-radius: 50%;
            background: #fff; border: 4px solid var(--hijau); cursor: pointer;
        }
        .ph-label { display: flex; justify-content: space-between; font-size: .78rem; color: #5d6b5f; margin-top: 4px; }
        .ph-status { margin-top: 12px; padding: 12px; border-radius: 12px; font-size: .9rem; }
        .ph-status.ok { background: #E3F0E1; border-left: 5px solid var(--ok); }
        .ph-status.warn { background: #FBEFD9; border-left: 5px solid var(--warn); }

        /* Alat ukur pH: gambar + skala dan jarum dari kode */
        .ph-grid { display: grid; grid-template-columns: 260px 1fr; gap: 20px; align-items: center; }
        .ph-meter { position: relative; width: 100%; max-width: 260px; margin: 0 auto; }
        .ph-meter img { display: block; width: 100%; height: auto; }
        .ph-dial {
            position: absolute;
            left: 49.7%;
            top: 17.2%;
            width: 34.6%;
            aspect-ratio: 1;
            transform: translate(-50%, -50%);
        }
        .ph-dial svg { width: 100%; height: 100%; border-radius: 0; overflow: visible; }
        #jarum { transition: transform .4s; transform-origin: 100px 100px; }

        .kesimpulan-ikon { font-size: 3rem; text-align: center; }

        @media (max-width: 900px) {
            .grid-lahan { grid-template-columns: 1fr; }
        }

        @media (max-width: 600px) {
            .ph-grid { grid-template-columns: 1fr; }
            .ph-meter { max-width: 170px; }
        }
    </style>
</head>

<body>
<div class="wrap">

    <!-- ===== JUDUL ===== -->
    <header class="misi">
        <div>
            <b>🧹 Simulasi 2: Bersihkan dan Siapkan Lahan</b>
            <p>Tangani setiap benda di lahan dengan alat yang tepat, lalu periksa kesiapan lahan.</p>
            <a href="{{ route('materi.show', 'sanitasi-dan-syarat-lahan') }}" style="color:#fff">← Kembali ke materi</a>
        </div>
    </header>

    <details class="card tujuan" open style="margin-top:14px">
        <summary>Tujuan Simulasi</summary>
        <p>Membantu kamu memahami langkah sanitasi lahan sebelum penanaman.</p>
        <h3>Setelah simulasi ini, kamu dapat:</h3>
        <ol>
            <li>Mengenali sumber gangguan di lahan: gulma, sisa tanaman, sampah, dan benda pengganggu.</li>
            <li>Memilih alat sanitasi yang sesuai untuk setiap benda.</li>
            <li>Menjelaskan cara menangani sampah organik, anorganik, dan sisa tanaman sakit.</li>
            <li>Menjelaskan kisaran pH tanah yang umumnya sesuai untuk sayuran daun.</li>
        </ol>
        <h3>Cara menggunakan</h3>
        <p>Klik benda di lahan, pilih alat yang paling tepat, dan baca penjelasannya. Setelah semua benda tertangani, periksa lahan dan cek pH tanah.</p>
    </details>

    <!-- ===== TAHAP 1: BERSIHKAN LAHAN ===== -->
    <main class="grid grid-lahan tahap" id="tahapBersih">
        <section class="card">
            <h2>Lahan yang akan ditanami</h2>
            <div class="lahan" id="lahan"></div>
            <div class="progres">
                <span id="teksProgres"></span>
                <div class="progres-batang"><div id="batangProgres"></div></div>
            </div>
        </section>

        <section class="card" id="panel" aria-live="polite">
            <div id="isiPanel"></div>
            <div class="umpan" id="umpan"></div>
            <button class="tombol" id="kePeriksa" hidden>🔍 Periksa Lahan</button>
        </section>
    </main>

    <!-- ===== TAHAP 2: PERIKSA LAHAN ===== -->
    <section class="card tahap" id="tahapPeriksa" hidden style="margin-top:14px">
        <h2>🔍 Pemeriksaan Lahan</h2>
        <ul class="cek-list">
            <li>✅ Gulma sudah dibersihkan</li>
            <li>✅ Sisa tanaman sudah diperiksa dan dipisahkan</li>
            <li>✅ Sampah sudah dikumpulkan</li>
            <li>✅ Benda pengganggu sudah dipindahkan</li>
        </ul>

        <h3 style="font-size:.95rem">Ringkasan penanganan</h3>
        <div class="tabel-gulir">
            <table class="ringkasan">
                <thead><tr><th>Benda</th><th>Alat</th><th>Penanganan selanjutnya</th></tr></thead>
                <tbody id="isiRingkasan"></tbody>
            </table>
        </div>

        <div class="bubble">
            <span>🧑‍🌾</span>
            <p>Lahan sudah bersih, tetapi lahan bersih belum tentu siap ditanami. Selanjutnya, periksa pH tanahnya.</p>
        </div>
        <button class="tombol" id="kePh">🧪 Cek pH Tanah</button>
    </section>

    <!-- ===== TAHAP 3: CEK pH ===== -->
    <section class="card tahap" id="tahapPh" hidden style="margin-top:14px">
        <h2>🧪 Cek pH Tanah</h2>
        <p style="font-size:.9rem">pH tanah diukur dengan alat pengukur pH (soil tester) yang ditancapkan ke tanah. Geser slider untuk mencoba berbagai hasil pengukuran.</p>

        <div class="ph-grid">
            <div class="ph-meter">
                <img id="gambarMeter" alt="Alat pengukur pH tanah yang ditancapkan ke tanah">
                <div class="ph-dial" id="dial"></div>
            </div>

            <div>
                <div class="ph-skala">
                    <div class="ph-angka">pH <span id="angkaPh"></span></div>
                    <input type="range" id="sliderPh" min="4" max="9" step="0.5" value="4.5" aria-label="Nilai pH tanah">
                    <div class="ph-label"><span>4 (asam)</span><span>7 (netral)</span><span>9 (basa)</span></div>
                </div>
                <div class="ph-status" id="statusPh"></div>
            </div>
        </div>
        <button class="tombol" id="keKesimpulan">🌱 Lihat Kesimpulan</button>
    </section>

    <!-- ===== TAHAP 4: KESIMPULAN ===== -->
    <section class="card tahap kesimpulan" id="tahapKesimpulan" hidden>
        <div class="kesimpulan-ikon" id="ikonKesimpulan"></div>
        <h2 id="judulKesimpulan" style="text-align:center;font-size:1.2rem"></h2>
        <p id="teksKesimpulan"></p>
        <p style="font-size:.9rem">Ingat, kesiapan lahan juga dipengaruhi oleh drainase, kesuburan, kelembapan, kondisi fisik tanah, cahaya matahari, dan kebutuhan jenis tanaman.</p>
        <p class="sumber">Sumber: Materi 2, Sanitasi dan Syarat Lahan</p>
        <button class="tombol kedua" id="ulangi">↻ Ulangi Simulasi</button>
        <a class="tombol" href="{{ route('materi.show', 'sanitasi-dan-syarat-lahan') }}">Kembali ke Materi</a>
    </section>
</div>

<script>
    /* ========== 1. DATA ========== */
    const FOLDER = "{{ asset('img/simulasi/simulasi2') }}";
    const EKSTENSI = 'webp';   // ganti ke 'png' atau 'jpg' kalau format gambar berubah

    // Fungsi alat, sesuai teks materi Bab 2
    const ALAT = {
        'kored':       { nama: 'Kored',       ikon: '🪓', fungsi: 'dipakai untuk membersihkan gulma' },
        'cangkul':     { nama: 'Cangkul',     ikon: '⛏️', fungsi: 'dipakai untuk membersihkan dan menggali tanah' },
        'sekop':       { nama: 'Sekop',       ikon: '🥄', fungsi: 'dipakai untuk mengumpulkan sampah dan sisa tanaman' },
        'garpu-tanah': { nama: 'Garpu tanah', ikon: '🍴', fungsi: 'dipakai untuk menarik sisa tanaman' },
        'sabit':       { nama: 'Sabit',       ikon: '🌙', fungsi: 'dipakai untuk memotong bagian tanaman' },
        'parang':      { nama: 'Parang',      ikon: '🔪', fungsi: 'dipakai untuk memotong bagian tanaman yang keras' },
        'ember':       { nama: 'Ember',       ikon: '🪣', fungsi: 'dipakai untuk menampung hasil pembersihan' },
        'karung':      { nama: 'Karung',      ikon: '🧺', fungsi: 'dipakai untuk menampung hasil pembersihan' }
    };

    // Benda di lahan. x, y = titik tengah benda; w = lebar benda (semua dalam persen dari gambar lahan).
    // Geser angka x, y, w kalau posisi benda kurang pas dengan background kalian.
    const OBJEK = [
        {
            id: 'gulma', nama: 'Gulma', ikon: '🌿', jenis: ['gulma', 'Gulma'], x: 20, y: 45, w: 9,
            temuan: 'Gulma tumbuh liar di antara bedengan. Gulma bersaing dengan tanaman dalam memperoleh air, unsur hara, cahaya, dan ruang, serta dapat menjadi tempat hidup hama.',
            tanya: 'Alat apa yang tepat untuk membersihkan gulma?',
            pilihan: ['kored', 'ember', 'cangkul', 'karung'],
            benar: ['kored', 'cangkul'],
            berhasil: 'Gulma dibersihkan sampai ke akarnya agar tidak tumbuh kembali.',
            lanjut: 'Dibersihkan sampai akar agar tidak tumbuh kembali'
        },
        {
            id: 'daun', nama: 'Tumpukan daun', ikon: '🍂', jenis: ['organik', 'Sampah organik'], x: 46, y: 40, w: 8,
            temuan: 'Daun gugur yang sehat. Daun termasuk sampah organik karena berasal dari makhluk hidup dan dapat terurai secara alami.',
            tanya: 'Alat apa yang tepat untuk mengumpulkan daun ini?',
            pilihan: ['sabit', 'garpu-tanah', 'parang', 'sekop'],
            benar: ['garpu-tanah', 'sekop'],
            berhasil: 'Daun dikumpulkan. Bahan organik yang sehat dapat diolah menjadi kompos melalui proses yang benar.',
            lanjut: 'Dapat diolah menjadi kompos'
        },
        {
            id: 'sisa-tanaman', nama: 'Sisa tanaman sehat', ikon: '🥬', jenis: ['organik', 'Sisa tanaman sehat'], x: 71, y: 47, w: 11,
            temuan: 'Sisa tanaman setelah panen yang masih sehat, tanpa bercak atau busuk. Sisa tanaman jangan dibiarkan tertinggal di lahan.',
            tanya: 'Alat apa yang tepat untuk menarik sisa tanaman ini?',
            pilihan: ['garpu-tanah', 'ember', 'kored', 'sekop'],
            benar: ['garpu-tanah', 'sekop'],
            berhasil: 'Sisa tanaman ditarik dan dikumpulkan. Karena sehat, sisa ini dapat dikelola sebagai bahan organik.',
            lanjut: 'Dikelola sebagai bahan organik'
        },
        {
            id: 'tanaman-sakit', nama: 'Sisa tanaman sakit', ikon: '🥀', jenis: ['sakit', 'Berpotensi membawa penyakit'], x: 31, y: 66, w: 12,
            temuan: 'Daunnya berbercak, menguning, dan membusuk. Sisa tanaman sakit dapat menjadi tempat bertahan hidup organisme penyebab penyakit.',
            tanya: 'Sisa tanaman ini harus dipisahkan. Alat apa yang tepat?',
            pilihan: ['garpu-tanah', 'karung', 'ember', 'kored'],
            benar: ['karung'],
            salahKhusus: {
                'garpu-tanah': 'Garpu tanah memang dipakai untuk menarik sisa tanaman, tetapi sisa tanaman sakit tidak boleh dicampur dengan sisa tanaman sehat. Pilih alat untuk menampungnya secara terpisah.',
                'ember': 'Ember memang dipakai untuk menampung hasil pembersihan, tetapi sisa tanaman sakit perlu ditampung tertutup dan terpisah agar sumber penyakit tidak menyebar. Coba alat lain.'
            },
            berhasil: 'Sisa tanaman sakit dimasukkan ke karung terpisah. Jangan dijadikan kompos dan jangan dibakar di lahan, agar sumber penyakit tidak menyebar.',
            lanjut: 'Dipisahkan, tidak dijadikan kompos'
        },
        {
            id: 'plastik', nama: 'Sampah plastik', ikon: '🧴', jenis: ['anorganik', 'Sampah anorganik'], x: 89, y: 74, w: 8,
            temuan: 'Kantong dan botol plastik tersangkut di saluran air. Plastik sangat lama terurai dan dapat menyumbat drainase.',
            tanya: 'Alat apa yang tepat untuk mengumpulkan plastik ini?',
            pilihan: ['kored', 'karung', 'sabit', 'sekop'],
            benar: ['karung', 'sekop'],
            berhasil: 'Plastik dikumpulkan. Sampah anorganik dapat digunakan kembali atau disalurkan ke tempat pengelolaan sampah.',
            lanjut: 'Digunakan kembali atau dibawa ke tempat pengelolaan sampah'
        },
        {
            id: 'kaleng', nama: 'Kaleng bekas', ikon: '🥫', jenis: ['anorganik', 'Sampah anorganik'], x: 58, y: 70, w: 6,
            temuan: 'Kaleng bekas yang tertinggal di lahan. Kaleng termasuk sampah anorganik dan dapat melukai pekerja.',
            tanya: 'Alat apa yang tepat untuk mengumpulkan kaleng ini?',
            pilihan: ['parang', 'sekop', 'kored', 'karung'],
            benar: ['sekop', 'karung'],
            berhasil: 'Kaleng dikumpulkan. Jangan dibuang atau dibakar sembarangan di lahan.',
            lanjut: 'Digunakan kembali atau dibawa ke tempat pengelolaan sampah'
        },
        {
            id: 'batu', nama: 'Batu', ikon: '🪨', jenis: ['benda', 'Benda pengganggu'], x: 13, y: 80, w: 11,
            temuan: 'Batu di permukaan lahan dapat menghambat pengolahan tanah dan pertumbuhan akar.',
            tanya: 'Alat apa yang tepat untuk memindahkan batu ini?',
            pilihan: ['sabit', 'sekop', 'kored', 'ember'],
            benar: ['sekop', 'ember'],
            berhasil: 'Batu dipindahkan dari area tanam.',
            lanjut: 'Dipindahkan ke luar area tanam'
        }
    ];

    const PANEL_AWAL = '<h2>Pilih benda di lahan</h2><p class="kosong">Klik salah satu benda di gambar lahan untuk mulai membersihkan.</p>';

    const $ = s => document.querySelector(s);

    // Gambar dengan cadangan emoji: kalau file PNG belum ada, emoji yang tampil
    function gambar(src, ikon, alt) {
        return `<img src="${src}" alt="${alt}" data-ikon="${ikon}" onerror="gantiEmoji(this)">`;
    }

    function gantiEmoji(img) {
        const span = document.createElement('span');
        span.className = 'cadangan';
        span.textContent = img.dataset.ikon;
        img.replaceWith(span);
    }

    let terpilih = null;   // benda yang sedang ditangani
    let selesai = {};      // id benda -> nama alat yang dipakai


    /* ========== 2. TAHAP 1: BERSIHKAN LAHAN ========== */
    function bangunLahan() {
        $('#lahan').style.backgroundImage = `url('${FOLDER}/lahan-kotor.${EKSTENSI}')`;
        $('#lahan').innerHTML = OBJEK.map(o => `
            <button class="objek-lahan" data-id="${o.id}" aria-pressed="false" aria-label="${o.nama}"
                    style="left:${o.x}%; top:${o.y}%; width:${o.w}%">
                ${gambar(`${FOLDER}/objek/${o.id}.${EKSTENSI}`, o.ikon, o.nama)}
            </button>`).join('');

        document.querySelectorAll('.objek-lahan').forEach(el => {
            el.onclick = () => pilihObjek(el.dataset.id);
        });

        $('#isiPanel').innerHTML = PANEL_AWAL;
        perbaruiProgres();
    }

    function pilihObjek(id) {
        terpilih = OBJEK.find(o => o.id === id);

        document.querySelectorAll('.objek-lahan').forEach(el => {
            el.setAttribute('aria-pressed', el.dataset.id === id);
        });

        $('#isiPanel').innerHTML = `
            <h2>${terpilih.ikon} ${terpilih.nama}</h2>
            <span class="jenis ${terpilih.jenis[0]}">${terpilih.jenis[1]}</span>
            <p style="font-size:.9rem;margin:0">${terpilih.temuan}</p>
            <p style="font-size:.9rem;font-weight:700;margin:12px 0 0">${terpilih.tanya}</p>
            <div class="daftar-alat">
                ${terpilih.pilihan.map(a => `
                    <button class="alat" data-alat="${a}">
                        ${gambar(`${FOLDER}/alat/${a}.${EKSTENSI}`, ALAT[a].ikon, ALAT[a].nama)}
                        ${ALAT[a].nama}
                    </button>`).join('')}
            </div>`;

        $('#umpan').className = 'umpan';
        $('#umpan').textContent = '';

        document.querySelectorAll('.alat').forEach(el => {
            el.onclick = () => pilihAlat(el);
        });

        // Di layar kecil panel ada di bawah gambar, jadi gulir ke panel
        if (window.innerWidth <= 900) $('#panel').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function pilihAlat(tombol) {
        const a = tombol.dataset.alat;

        if (terpilih.benar.includes(a)) {
            tombol.classList.add('benar');
            document.querySelectorAll('.alat').forEach(el => el.disabled = true);

            selesai[terpilih.id] = ALAT[a].nama;
            $(`.objek-lahan[data-id="${terpilih.id}"]`).classList.add('selesai');

            $('#umpan').className = 'umpan ok';
            $('#umpan').textContent = `✓ Tepat! ${terpilih.berhasil}`;
            terpilih = null;
            perbaruiProgres();
        } else {
            tombol.classList.add('salah');
            tombol.disabled = true;
            $('#umpan').className = 'umpan salah';
            $('#umpan').textContent = (terpilih.salahKhusus && terpilih.salahKhusus[a])
                || `${ALAT[a].nama} ${ALAT[a].fungsi}, jadi kurang tepat untuk ${terpilih.nama.toLowerCase()}. Coba alat lain.`;
        }
    }

    function perbaruiProgres() {
        const jumlah = Object.keys(selesai).length;
        $('#teksProgres').textContent = `${jumlah} dari ${OBJEK.length} benda tertangani`;
        $('#batangProgres').style.width = (jumlah / OBJEK.length * 100) + '%';

        if (jumlah === OBJEK.length) {
            $('#kePeriksa').hidden = false;
            $('#umpan').textContent += ' Semua benda sudah tertangani. Lanjutkan ke pemeriksaan lahan.';
        }
    }


    /* ========== 3. PERPINDAHAN TAHAP ========== */
    function tampilkan(id) {
        document.querySelectorAll('.tahap').forEach(el => el.hidden = el.id !== id);
        $('#' + id).scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    $('#kePeriksa').onclick = () => {
        $('#isiRingkasan').innerHTML = OBJEK.map(o =>
            `<tr><td>${o.ikon} ${o.nama}</td><td>${selesai[o.id]}</td><td>${o.lanjut}</td></tr>`).join('');
        tampilkan('tahapPeriksa');
    };

    $('#kePh').onclick = () => tampilkan('tahapPh');


    /* ========== 4. TAHAP 3: CEK pH ========== */
    // Aturan tanpa celah: di bawah 6 asam, 6 sampai 7 sesuai, di atas 7 basa
    function statusPh(ph) {
        if (ph < 6) return ['warn', '⚠️ Terlalu asam', 'Tanah terlalu asam untuk banyak tanaman sayuran daun. Kondisi tanah perlu diperhatikan dan dapat memerlukan pengelolaan pH.'];
        if (ph <= 7) return ['ok', '✓ Umumnya sesuai', 'Kisaran pH 6–7 umumnya sesuai untuk banyak tanaman sayuran daun.'];
        return ['warn', '⚠️ Terlalu basa', 'Tanah terlalu basa untuk banyak tanaman sayuran daun. Kondisi tanah perlu diperhatikan dan dapat memerlukan pengelolaan pH.'];
    }

    // Skala dan jarum alat ukur dibuat dengan SVG di atas gambar (pH 4 di kiri bawah, pH 9 di kanan bawah)
    const sudut = ph => -120 + (ph - 4) / 5 * 240;
    function titik(ph, r) {
        const rad = sudut(ph) * Math.PI / 180;
        return [100 + r * Math.sin(rad), 100 - r * Math.cos(rad)];
    }
    function busur(dari, ke, warna) {
        const [x1, y1] = titik(dari, 80), [x2, y2] = titik(ke, 80);
        return `<path d="M${x1} ${y1} A80 80 0 0 1 ${x2} ${y2}" stroke="${warna}" stroke-width="12" fill="none"/>`;
    }
    function bangunDial() {
        $('#gambarMeter').src = `${FOLDER}/ph-meter.${EKSTENSI}`;
        let svg = busur(4, 6, '#C65A3A') + busur(6, 7, '#4C8C4A') + busur(7, 9, '#5C7A99');
        for (let ph = 4; ph <= 9; ph++) {
            const [a, b] = titik(ph, 70), [c, d] = titik(ph, 88), [tx, ty] = titik(ph, 52);
            svg += `<line x1="${a}" y1="${b}" x2="${c}" y2="${d}" stroke="#26392C" stroke-width="3"/>
                    <text x="${tx}" y="${ty + 7}" text-anchor="middle" font-size="20" font-weight="700" fill="#26392C">${ph}</text>`;
        }
        svg += `<g id="jarum"><line x1="100" y1="100" x2="100" y2="26" stroke="#C0392B" stroke-width="5" stroke-linecap="round"/></g>
                <circle cx="100" cy="100" r="9" fill="#26392C"/>`;
        $('#dial').innerHTML = `<svg viewBox="0 0 200 200" aria-hidden="true">${svg}</svg>`;
    }

    function perbaruiPh() {
        const ph = Number($('#sliderPh').value);
        $('#jarum').style.transform = `rotate(${sudut(ph)}deg)`;
        const [kelas, judul, teks] = statusPh(ph);
        $('#angkaPh').textContent = ph.toLocaleString('id-ID');
        $('#statusPh').className = 'ph-status ' + kelas;
        $('#statusPh').innerHTML = `<b>${judul}</b><br>${teks}`;
    }

    $('#sliderPh').oninput = perbaruiPh;


    /* ========== 5. TAHAP 4: KESIMPULAN ========== */
    $('#keKesimpulan').onclick = () => {
        const ph = Number($('#sliderPh').value);
        const sesuai = ph >= 6 && ph <= 7;
        const angka = ph.toLocaleString('id-ID');

        $('#ikonKesimpulan').textContent = sesuai ? '🌱' : '⚠️';
        $('#judulKesimpulan').textContent = sesuai ? 'Lahan lebih siap untuk ditanami' : 'Kondisi pH perlu diperhatikan';
        $('#teksKesimpulan').textContent = sesuai
            ? `Lahan sudah dibersihkan dan pH ${angka} berada pada kisaran yang umumnya sesuai untuk banyak tanaman sayuran daun.`
            : `Lahan sudah dibersihkan, tetapi pH ${angka} berada di luar kisaran 6–7 yang umumnya sesuai untuk banyak tanaman sayuran daun. Dalam praktiknya, kondisi tanah perlu diperiksa dan dikelola sesuai kebutuhan tanaman.`;
        tampilkan('tahapKesimpulan');
    };

    $('#ulangi').onclick = () => {
        selesai = {};
        terpilih = null;
        $('#kePeriksa').hidden = true;
        $('#umpan').className = 'umpan';
        $('#umpan').textContent = '';
        $('#sliderPh').value = 4.5;
        perbaruiPh();
        bangunLahan();
        tampilkan('tahapBersih');
    };


    /* ========== TAMPILAN AWAL ========== */
    bangunLahan();
    bangunDial();
    perbaruiPh();
</script>
</body>
</html> 