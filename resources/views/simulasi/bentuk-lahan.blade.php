<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 3: Bentuk Lahanmu | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">
</head>

<body>
<div class="wrap">

    <!-- ===== KARTU MISI ===== -->
    <header class="misi">
        <div>
            <b>Simulasi 3: Bentuk Lahanmu</b>
            <p>Misi: siapkan lahan tanam katuk yang tidak tergenang, pupuknya tepat, dan tanamannya punya ruang.</p>
            <a href="{{ route('materi.show', 'sistem-pengolahan-lahan') }}" style="color:#fff">← Kembali ke materi</a>
        </div>

        <div class="status">
            Percobaan: <b id="percobaan">0</b>
            <span class="bintang" id="bintang">☆☆☆</span>
        </div>
    </header>

    <main class="grid">

        <!-- ===== KIRI: ATUR KONDISI ===== -->
        <section class="card">
            <h2>Atur kondisi</h2>

            <p class="lbl" style="margin-top:0">Sistem pengolahan</p>
            <div class="seg" role="group" aria-label="Sistem pengolahan">
                <button data-kunci="sistem" data-nilai="bedengan">Sistem bedengan</button>
                <button data-kunci="sistem" data-nilai="larikan">Sistem larikan</button>
            </div>

            <div class="slider">
                <label>Lebar <b><span id="v-lebar"></span> cm</b></label>
                <input type="range" data-slider="lebar" min="20" max="140" step="5">
            </div>

            <div class="slider">
                <label>Tinggi <b><span id="v-tinggi"></span> cm</b></label>
                <input type="range" data-slider="tinggi" min="10" max="50" step="5">
            </div>

            <div class="slider" id="barisJarak">
                <label>Jarak antarbedengan <b><span id="v-jarak"></span> cm</b></label>
                <input type="range" data-slider="jarak" min="10" max="60" step="5">
            </div>

            <label class="cek"><input type="checkbox" id="saluran"> Buat saluran drainase</label>

            <p class="lbl">Pupuk kandang</p>
            <select class="pilih" id="pupuk" aria-label="Pupuk kandang">
                <option value="tidak">Tidak diberi</option>
                <option value="belum">Belum matang</option>
                <option value="matang">Sudah matang</option>
            </select>
            <label class="cek"><input type="checkbox" id="merata"> Dicampur merata dengan tanah</label>

            <p class="lbl">Jarak tanam</p>
            <div class="seg" role="group" aria-label="Jarak tanam">
                <button data-kunci="tanam" data-nilai="rapat">Rapat (10 × 10 cm)</button>
                <button data-kunci="tanam" data-nilai="sesuai">Sesuai (20 × 20 cm)</button>
                <button data-kunci="tanam" data-nilai="lebar">Terlalu lebar (40 × 40 cm)</button>
            </div>
        </section>

        <!-- ===== TENGAH: POTONGAN MELINTANG LAHAN ===== -->
        <section class="card scene">
            <svg viewBox="0 0 520 380" role="img" aria-label="Potongan melintang bedengan atau larikan">

                <!-- Langit dan matahari -->
                <rect width="520" height="250" fill="#BFE0EE"/>
                <circle cx="450" cy="55" r="24" fill="#F2B84B"/>
                <path d="M0 200Q120 160 240 195T520 190V250H0Z" fill="#B9A9C9" opacity=".6"/>

                <!-- Tanah dasar -->
                <rect y="250" width="520" height="130" fill="#8B6245"/>

                <!-- Bedengan/larikan, saluran, dan tanaman (digambar oleh JavaScript) -->
                <g id="lahan"></g>
            </svg>
        </section>

        <!-- ===== KANAN: HASIL ===== -->
        <section class="card">
            <h2>Hasil</h2>
            <div id="meter"></div>

            <div class="bubble" aria-live="polite">
                <span>🧑‍🌾</span>
                <p id="pesan">Halo, aku Pak Tani. Atur bentuk lahannya, lalu tekan Jalankan. Ukuran di materi memakai contoh budidaya katuk.</p>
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
    <p>Menurutmu, bagaimana hasil lahan yang kamu bentuk?</p>
    <button data-tebak="siap">Lahan siap tanam dan sesuai</button>
    <button data-tebak="sebagian">Ada beberapa bagian yang belum sesuai</button>
    <button data-tebak="banyak">Masih banyak yang perlu diperbaiki</button>
</dialog>

<script>
    /* ========== 1. DATA ==========
       Ukuran mengikuti contoh materi 3 (budidaya katuk). Angka meter hanya contoh (validasi ke guru). */
    const RENTANG = {
        bedengan: { lebar: [100, 120], tinggi: [25, 35], jarak: [30, 40] },
        larikan:  { lebar: [30, 40],   tinggi: [25, 35] }
    };

    const JARAK_TANAM = {
        rapat:  { cm: 10, nilai: 35 },
        sesuai: { cm: 20, nilai: 90 },
        lebar:  { cm: 40, nilai: 60 }
    };

    const METER = [
        ['genangan', 'Terhindar dari genangan'],
        ['pupuk',    'Kondisi pupuk'],
        ['ruang',    'Ruang tumbuh'],
        ['ukuran',   'Kesesuaian ukuran']
    ];

    const KONDISI_AWAL = {
        sistem: 'bedengan', lebar: 60, tinggi: 15, jarak: 20,
        saluran: false, pupuk: 'tidak', merata: false, tanam: 'rapat'
    };

    const kondisi = { ...KONDISI_AWAL };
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
        const catatan = [];

        // a. Ukuran: berapa persen ukuran yang masuk rentang contoh materi
        const rentang = RENTANG[k.sistem];
        const daftarUkuran = [['lebar', 'Lebar'], ['tinggi', 'Tinggi']];
        if (k.sistem === 'bedengan') daftarUkuran.push(['jarak', 'Jarak antarbedengan']);

        let sesuai = 0;
        daftarUkuran.forEach(([kunci, nama]) => {
            const [min, max] = rentang[kunci];
            if (k[kunci] >= min && k[kunci] <= max) {
                sesuai++;
            } else {
                catatan.push(`${nama} di luar contoh materi (sekitar ${min}–${max} cm).`);
            }
        });
        const ukuran = Math.round(sesuai / daftarUkuran.length * 100);

        // b. Genangan: ada saluran drainase atau tidak
        let genangan = 35;
        if (k.saluran) {
            genangan = 85;
        } else {
            catatan.push('Tanpa saluran drainase, risiko genangan belum berkurang.');
        }

        // c. Pupuk kandang
        let pupuk = 30;
        if (k.pupuk === 'tidak') {
            catatan.push('Pupuk kandang menambah bahan organik tanah.');
        } else if (k.pupuk === 'belum') {
            pupuk = 25;
            catatan.push('Pupuk kandang yang belum matang dapat menimbulkan panas atau membawa biji gulma.');
        } else if (k.merata) {
            pupuk = 90;
        } else {
            pupuk = 55;
            catatan.push('Pupuk perlu dicampur merata agar tidak terkumpul pada satu titik.');
        }

        // d. Jarak tanam
        const ruang = JARAK_TANAM[k.tanam].nilai;
        if (k.tanam === 'rapat')  catatan.push('Tanaman membutuhkan ruang untuk akar dan tajuk.');
        if (k.tanam === 'lebar')  catatan.push('Jarak tanam perlu disesuaikan dengan jenis tanaman (contoh katuk sekitar 20 × 20 cm).');

        return { h: { genangan, pupuk, ruang, ukuran }, catatan };
    }

    const AWAL = hitung(KONDISI_AWAL).h;


    /* ========== 4. TAMPILKAN HASIL DI METER ========== */
    const zona = nilai => nilai >= 70 ? 'ok' : nilai >= 40 ? 'warn' : 'bad';

    function tampil(h) {
        METER.forEach(([id]) => {
            $('#m-' + id).style.width = h[id] + '%';
            $('#m-' + id).className = 'isi ' + zona(h[id]);
            $('#n-' + id).textContent = h[id];
        });
    }


    /* ========== 5. GAMBAR POTONGAN MELINTANG LAHAN ==========
       Gambar berubah langsung saat slider digeser (skala tinggi dibesarkan supaya terlihat). */
    function gambarLahan() {
        const k = kondisi;
        const dasar = 250;                                   // garis permukaan tanah
        const jarak = (k.sistem === 'bedengan') ? k.jarak : 40;  // larikan: jarak tetap
        const tinggi = k.tinggi * 2.2;

        const total = 2 * k.lebar + 3 * jarak;
        const x0 = (520 - total) / 2;
        const posisiBedeng = [x0 + jarak, x0 + 2 * jarak + k.lebar];
        const posisiSaluran = [x0, x0 + jarak + k.lebar, x0 + 2 * jarak + 2 * k.lebar];

        let svg = '';

        // Saluran: biru kalau ada saluran drainase, gelap kalau tidak
        posisiSaluran.forEach(x => {
            svg += `<rect x="${x}" y="${dasar}" width="${jarak}" height="18" fill="${k.saluran ? '#5B8FB9' : '#4A3222'}"/>`;
        });

        posisiBedeng.forEach(x => {
            const atas = dasar - tinggi;

            // Bedengan atau larikan
            svg += `<rect x="${x}" y="${atas}" width="${k.lebar}" height="${tinggi}" rx="6" fill="#6B4A2F"/>`;

            // Pupuk kandang: titik-titik di dalam bedengan
            if (k.pupuk !== 'tidak') {
                const warna = (k.pupuk === 'belum') ? '#E0A33A' : '#2E1D12';
                for (let i = 0; i < 6; i++) {
                    const cx = k.merata ? x + (i + 0.5) * k.lebar / 6 : x + 6 + i * k.lebar / 18;
                    const cy = atas + tinggi / 2 + (i % 2 ? 5 : -5);
                    svg += `<circle cx="${cx}" cy="${cy}" r="3.5" fill="${warna}"/>`;
                }
            }

            // Tanaman: jumlahnya mengikuti jarak tanam
            const jumlah = Math.max(1, Math.floor(k.lebar / JARAK_TANAM[k.tanam].cm));
            for (let j = 0; j < jumlah; j++) {
                const cx = x + (j + 0.5) * k.lebar / jumlah;
                svg += `<line x1="${cx}" y1="${atas}" x2="${cx}" y2="${atas - 16}" stroke="#2F6B5E" stroke-width="2"/>`;
                svg += `<circle cx="${cx}" cy="${atas - 19}" r="5" fill="#4C8C4A"/>`;
            }
        });

        // Keterangan ukuran
        const ket = `Lebar ${k.lebar} cm   Tinggi ${k.tinggi} cm` + (k.sistem === 'bedengan' ? `   Jarak ${k.jarak} cm` : '');
        svg += `<text x="260" y="320" text-anchor="middle" font-size="14" fill="#fff">${ket}</text>`;

        $('#lahan').innerHTML = svg;
    }


    /* ========== 6. KONTROL DARI SISWA ========== */

    // Menyegarkan tampilan semua kontrol sesuai isi "kondisi"
    function segarkanKontrol() {
        document.querySelectorAll('[data-kunci]').forEach(tombol => {
            tombol.setAttribute('aria-pressed', kondisi[tombol.dataset.kunci] === tombol.dataset.nilai);
        });

        document.querySelectorAll('[data-slider]').forEach(slider => {
            slider.value = kondisi[slider.dataset.slider];
            $('#v-' + slider.dataset.slider).textContent = slider.value;
        });

        $('#saluran').checked = kondisi.saluran;
        $('#merata').checked = kondisi.merata;
        $('#pupuk').value = kondisi.pupuk;

        // Jarak antarbedengan hanya untuk sistem bedengan
        $('#barisJarak').style.display = (kondisi.sistem === 'bedengan') ? '' : 'none';

        gambarLahan();
    }

    document.querySelectorAll('[data-kunci]').forEach(tombol => {
        tombol.onclick = () => {
            kondisi[tombol.dataset.kunci] = tombol.dataset.nilai;
            segarkanKontrol();
        };
    });

    document.querySelectorAll('[data-slider]').forEach(slider => {
        slider.oninput = () => {
            kondisi[slider.dataset.slider] = Number(slider.value);
            $('#v-' + slider.dataset.slider).textContent = slider.value;
            gambarLahan();
        };
    });

    $('#saluran').onchange = e => { kondisi.saluran = e.target.checked; gambarLahan(); };
    $('#merata').onchange  = e => { kondisi.merata = e.target.checked;  gambarLahan(); };
    $('#pupuk').onchange   = e => { kondisi.pupuk = e.target.value;     gambarLahan(); };


    /* ========== 7. ALUR: JALANKAN -> TEBAK -> HASIL -> CEK MISI ========== */
    $('#jalan').onclick = () => $('#tebak').showModal();

    document.querySelectorAll('[data-tebak]').forEach(tombol => {
        tombol.onclick = () => {
            $('#tebak').close();

            percobaan++;
            $('#percobaan').textContent = percobaan;

            const { h, catatan } = hitung(kondisi);
            tampil(h);

            // Kondisi lahan yang sebenarnya, untuk dicocokkan dengan tebakan siswa
            const misiSelesai = h.genangan >= 70 && h.pupuk >= 70 && h.ruang >= 70 && h.ukuran >= 80;
            const jumlahHijau = Object.values(h).filter(nilai => nilai >= 70).length;

            let kunci = 'banyak';
            if (misiSelesai)            kunci = 'siap';
            else if (jumlahHijau >= 2)  kunci = 'sebagian';

            const tepat = tombol.dataset.tebak === kunci;
            let pesan = (tepat ? 'Tebakanmu tepat! ' : 'Belum tepat. ') + catatan.slice(0, 3).join(' ');

            // Misi selesai: hitung bintang dari jumlah percobaan
            if (misiSelesai) {
                const bintang = percobaan <= 2 ? 3 : percobaan <= 4 ? 2 : 1;
                $('#bintang').textContent = '★'.repeat(bintang) + '☆'.repeat(3 - bintang);
                pesan += ' Misi selesai! Skor simulasi tidak masuk nilai.';
            }

            $('#pesan').textContent = pesan.trim();
        };
    });


    /* ========== 8. ULANGI KONDISI ========== */
    $('#ulang').onclick = () => {
        Object.assign(kondisi, KONDISI_AWAL);
        segarkanKontrol();
        tampil(AWAL);
        $('#pesan').textContent = 'Kondisi dikembalikan. Coba kombinasi yang lain!';
    };


    /* Tampilan awal saat halaman dibuka */
    segarkanKontrol();
    tampil(AWAL);
</script>
</body>
</html>