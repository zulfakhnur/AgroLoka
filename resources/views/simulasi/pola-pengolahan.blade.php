<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi Pola Pengolahan Tanah | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">

    <style>
        /* ===== Kanvas ===== */
        #kanvas { display: block; width: 100%; height: auto; border-radius: 12px; }

        /* ===== Pilihan pola ===== */
        .pola-seg { grid-template-columns: repeat(4, 1fr); }
        .pola-seg button { display: flex; flex-direction: column; align-items: center; gap: 4px; padding: 8px 6px; text-align: center; }
        .pola-seg svg { width: 100%; height: auto; border-radius: 6px; background: #DCE8CF; }

        /* ===== Penjelasan (maskot) ===== */
        .bubble img { width: 64px; height: auto; flex: none; align-self: center; }

        /* ===== Progres dan info ===== */
        .bar { height: 12px; margin-top: 10px; border-radius: 99px; background: var(--hijau-muda); overflow: hidden; }
        .bar div { width: 0; height: 100%; background: var(--ok); }
        .info { display: flex; justify-content: space-between; margin-top: 8px; font-size: .88rem; color: #5d6b5f; }

        /* ===== Tombol aksi dan opsi ===== */
        .aksi { flex-wrap: wrap; }
        .aksi button:disabled, .seg button:disabled { opacity: .45; cursor: not-allowed; }
        .opsi { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; margin-top: 12px; font-size: .85rem; }
        .kec-seg { grid-template-columns: repeat(3, 1fr); flex: 1; margin-top: 0; }

        /* ===== Kesimpulan ===== */
        .kesimpulan[hidden] { display: none; }
        #ksFoto { width: 100%; border-radius: 10px; margin-top: 8px; }

        /* ===== Responsif ===== */
        @media (max-width: 560px) { .pola-seg { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>

<body>
<div class="wrap">

    <!-- ===== JUDUL ===== -->
    <header class="misi">
        <div>
            <b>🚜 Simulasi Pola Pengolahan Tanah dengan Traktor Tangan</b>
            <p>Pilih pola, jalankan traktor, lalu amati bagaimana jalur yang berbeda mengubah lahan.</p>
            <a href="{{ route('materi.show', 'pola-pengolahan-tanah') }}" style="color:#fff">← Kembali ke materi</a>
        </div>
    </header>

    <!-- ===== TUJUAN SIMULASI ===== -->
    <details class="card tujuan" open style="margin-top:14px">
        <summary>Tujuan Simulasi</summary>
        <p>Membantu kamu memahami bahwa pola pengolahan tanah mengatur arah gerak traktor agar pekerjaan lebih efisien dan lebih efektif.</p>

        <h3>Setelah simulasi ini, kamu dapat:</h3>
        <ol>
            <li>Membedakan jalur pola spiral, tepi, tengah, dan alfa.</li>
            <li>Membandingkan jumlah belokan dan pengangkatan implemen tiap pola.</li>
            <li>Menjelaskan arti pengolahan yang lebih efisien dan lebih efektif.</li>
        </ol>

        <h3>Cara menggunakan</h3>
        <p>Pilih satu pola, tekan "Mulai Simulasi", lalu amati traktor dan indikator. Setelah selesai, tekan "Ganti Pola" untuk membandingkan pola lain.</p>
    </details>

    <!-- ===== SIMULASI ===== -->
    <main class="grid grid-tanah">

        <!-- Kiri: lahan dan kontrol -->
        <section class="card">
            <h2>Pilih pola pengolahan</h2>
            <div class="seg pola-seg" id="pilihPola"></div>

            <canvas id="kanvas" width="1248" height="720" style="margin-top:12px"
                    role="img" aria-label="Tampak atas lahan dan traktor tangan"></canvas>

            <div class="bar" role="progressbar" aria-label="Progres pengolahan" aria-valuemin="0" aria-valuemax="100">
                <div id="bar"></div>
            </div>
            <div class="info">
                <span id="kegiatan"></span>
                <b id="persen">0%</b>
            </div>

            <div class="aksi">
                <button class="utama" id="btnMulai">▶ Mulai Simulasi</button>
                <button id="btnJeda">⏸ Jeda</button>
                <button id="btnLanjut">⏯ Lanjutkan</button>
                <button id="btnUlangi">↻ Ulangi Simulasi</button>
                <button id="btnGanti">⇄ Ganti Pola</button>
            </div>

            <div class="opsi">
                <span>Kecepatan:</span>
                <div class="seg kec-seg" id="pilihKec"></div>
                <label class="cek" style="margin:0">
                    <input type="checkbox" id="rencana" checked> Tampilkan jalur rencana
                </label>
            </div>
        </section>

        <!-- Kanan: penjelasan dan indikator -->
        <section class="card">
            <h2 id="judulPola"></h2>

            <div class="bubble" aria-live="polite">
                <img src="{{ asset('img/simulasi/simulasi5/maskot.webp') }}" alt="Pak Tani">
                <p id="penjelasan"></p>
            </div>

            <ul class="konsep" id="ciri"></ul>

            <h3 class="judul-konsep">Indikator hasil</h3>
            <div id="indikator"></div>
            <p class="sumber">Sumber: Materi 5, Pola Pengolahan Tanah</p>
        </section>
    </main>

    <!-- ===== DUA TUJUAN POLA ===== -->
    <section class="card kesimpulan" style="border-left-color:var(--ok)">
        <h2>Mengapa pola pengolahan dibuat?</h2>
        <div class="ringkas-3" style="grid-template-columns:1fr 1fr">
            <div class="r-kering"><b>⏱️ Lebih Efisien</b>Mengurangi waktu yang terbuang ketika traktor berbelok dan meminimalkan pengangkatan implemen.</div>
            <div class="r-ideal"><b>🎯 Lebih Efektif</b>Menghasilkan pembajakan yang lebih merata sehingga bagian lahan yang sudah diolah tidak perlu diolah berulang kali.</div>
        </div>
    </section>

    <!-- ===== KESIMPULAN (muncul setelah simulasi selesai) ===== -->
    <section class="card kesimpulan" id="kesimpulan" hidden>
        <h2>🌱 Kesimpulan</h2>
        <p class="inti">Pola yang kamu pilih: <b id="ksPola"></b>. <span id="ksHasil"></span></p>

        <div class="ringkas-3">
            <div class="r-ideal"><b>🗺️ Hasil jalur</b><img id="ksFoto" alt="Hasil jalur pembajakan"></div>
            <div class="r-kering"><b>⏱️ Efisiensi</b><span id="ksEfisien"></span></div>
            <div class="r-ideal"><b>🎯 Efektivitas</b><span id="ksEfektif"></span></div>
        </div>

        <h3>Ringkasan pembelajaran</h3>
        <ul class="konsep">
            <li>Pola pengolahan adalah urutan dan arah lintasan alat agar seluruh lahan dikerjakan teratur.</li>
            <li>Pola yang baik mengurangi waktu berbelok dan pengangkatan implemen (lebih efisien).</li>
            <li>Pola yang baik membuat pembajakan merata tanpa bagian terlewat atau berulang (lebih efektif).</li>
            <li>Tidak ada satu pola yang selalu paling tepat: pilih sesuai bentuk lahan dan ruang berbelok.</li>
        </ul>

        <h3>Pola yang sudah kamu coba: <span id="jumlahDicoba">0</span> dari 4</h3>
        <div class="chips" id="dicoba"></div>

        <a class="kembali-materi" href="{{ route('materi.show', 'pola-pengolahan-tanah') }}">Kembali ke Materi</a>
    </section>
</div>

<script>
/* =====================================================================
   1. KONFIGURASI
   ===================================================================== */
const FOLDER = "{{ asset('img/simulasi/simulasi5') }}";
const EKSTENSI = 'webp';   // ganti ke 'png' atau 'jpg' kalau format gambar berubah
const $ = s => document.querySelector(s);

const KOLOM = 16, BARIS = 10;          // lahan 16 m x 10 m. 1 sel = 1 m x 1 m = lebar kerja traktor
const SEL = 48;                        // ukuran 1 sel di kanvas (piksel)
const MARGIN_X = 5, MARGIN_Y = 2.5;    // ruang kosong di sekeliling lahan (sel), dipakai untuk berbelok
const KECEPATAN = { lambat: 3, normal: 6, cepat: 14 };   // sel per detik


/* =====================================================================
   2. DATA POLA DAN STATUS
   ===================================================================== */
const POLA = {
    spiral: {
        nama: 'Pola Spiral', ikon: '🌀', ringkas: 'Berputar dari tepi ke tengah lahan.',
        teks: 'Pola spiral banyak digunakan karena pembajakan dapat dilakukan secara terus-menerus tanpa pengangkatan alat. Traktor mengikuti tepi lahan, lalu bergeser selapis demi selapis ke tengah.',
        ciri: ['Dimulai dari tepi, berakhir di tengah lahan.', 'Implemen tidak perlu diangkat.', 'Setiap sudut lintasan menjadi satu belokan.']
    },
    tepi: {
        nama: 'Pola Tepi', ikon: '⬜', ringkas: 'Mengelilingi tepi dulu, lalu mengisi bagian dalam.',
        teks: 'Pada pola tepi, traktor mengelilingi pinggir lahan lebih dulu sehingga terbentuk ruang putar yang sudah diolah. Bagian dalam lalu dikerjakan bolak-balik.',
        ciri: ['Dimulai dari bagian pinggir lahan.', 'Tepi yang sudah diolah menjadi ruang berbelok.', 'Bagian dalam dikerjakan bolak-balik, implemen diangkat di ujung lintasan.']
    },
    tengah: {
        nama: 'Pola Tengah', ikon: '➖', ringkas: 'Dimulai dari lintasan tengah, lalu bergerak ke tepi.',
        teks: 'Pola tengah memulai pekerjaan dari lintasan di bagian tengah lahan. Traktor mengerjakan satu sisi sampai ke tepi, lalu berpindah dengan implemen terangkat untuk mengerjakan sisi lainnya.',
        ciri: ['Dimulai dari bagian tengah lahan.', 'Satu sisi dikerjakan dulu, lalu pindah ke sisi lain.', 'Berbelok di ruang kosong di luar lahan.']
    },
    alfa: {
        nama: 'Pola Alfa', ikon: '🔁', ringkas: 'Lintasan selang-seling dengan belokan berbentuk huruf α.',
        teks: 'Pada pola alfa, lintasan dikerjakan selang-seling. Untuk berpindah jalur, traktor membuat lingkaran kecil di luar lahan sehingga jejaknya membentuk huruf alfa (α).',
        ciri: ['Baris dikerjakan selang-seling, sisanya saat kembali.', 'Belokan membentuk loop di luar lahan.', 'Membutuhkan ruang berbelok yang luas.']
    }
};

const NAMA_STATUS = {
    siap: ['Belum dimulai', 'netral'], jalan: ['Sedang membajak', 'warn'],
    jeda: ['Dijeda', 'netral'], selesai: ['Selesai', 'ok']
};


/* =====================================================================
   3. JALUR TRAKTOR
   ===================================================================== */
// Satu titik sudut jalur. Satuan x, y = sel (0,0 = pojok kiri atas lahan).
// angkat = 1 : implemen diangkat saat menuju titik ini.
// belok  = 0 : sudut ini tidak dihitung sebagai belokan baru (belokan setengah lingkaran dihitung sekali).
const titik = (x, y, angkat, belok) => ({ x: x, y: y, angkat: angkat || 0, belok: belok === undefined ? 1 : belok });

// Titik sudut tiap pola. Semua garisnya lurus, mendatar atau tegak.
const SUSUN = {
    spiral() {                                           // dari tepi ke tengah
        const t = [titik(-1.8, 0.5), titik(0, 0.5, 1)];
        for (let k = 0; k < BARIS / 2; k++) {
            const kiri = k + 0.5, kanan = KOLOM - k - 0.5, atas = k + 0.5, bawah = BARIS - k - 0.5;
            t.push(titik(kanan, atas), titik(kanan, bawah), titik(kiri, bawah));
            if (atas + 1 < bawah) t.push(titik(kiri, atas + 1));
        }
        return t;
    },
    tepi() {                                             // keliling tepi dulu, lalu isi bagian dalam
        const t = [titik(-1.8, 0.5), titik(0, 0.5, 1), titik(KOLOM - 0.5, 0.5), titik(KOLOM - 0.5, BARIS - 0.5),
                   titik(0.5, BARIS - 0.5), titik(0.5, 1.5), titik(1, 1.5, 1)];
        let kePutarKanan = true;
        for (let y = 1.5; y <= BARIS - 1.5; y++) {
            const ujung = kePutarKanan ? KOLOM - 0.5 : 0.5;
            t.push(titik(ujung, y));
            if (y < BARIS - 1.5) t.push(titik(ujung, y + 1, 1, 0));
            kePutarKanan = !kePutarKanan;
        }
        const akhir = t[t.length - 1];
        akhir.x = akhir.x > KOLOM / 2 ? KOLOM - 1 : 1;   // berhenti di tepi bagian dalam
        return t;
    },
    tengah() {                                           // baris tengah, ke bawah, pindah, lalu ke atas
        const urutan = [5, 6, 7, 8, 9, 4, 3, 2, 1, 0];
        const t = [titik(-1.8, 5.5), titik(0, 5.5, 1)];
        let kekanan = true;
        urutan.forEach((baris, i) => {
            const y = baris + 0.5, ujung = kekanan ? KOLOM : 0, luar = kekanan ? KOLOM + 0.5 : -0.5;
            t.push(titik(ujung, y));
            if (i === urutan.length - 1) return;
            const yBerikut = urutan[i + 1] + 0.5;
            if (i === 4) {                                // pindah ke sisi lain lewat luar lahan
                const samping = kekanan ? KOLOM + 1.5 : -1.5;
                t.push(titik(samping, y, 1), titik(samping, yBerikut, 1), titik(ujung, yBerikut, 1));
            } else {
                t.push(titik(luar, y, 1), titik(luar, yBerikut, 1, 0));
            }
            kekanan = !kekanan;
        });
        return t;
    },
    alfa() {                                             // baris selang-seling, belok membentuk huruf α
        const urutan = [0, 2, 4, 6, 8, 9, 7, 5, 3, 1];
        const t = [titik(-1.8, 0.5), titik(0, 0.5, 1)];
        let kekanan = true;
        urutan.forEach((baris, i) => {
            const y = baris + 0.5, tepi = kekanan ? KOLOM : 0, arah = kekanan ? 1 : -1;
            t.push(titik(tepi, y));
            if (i === urutan.length - 1) return;
            const yBerikut = urutan[i + 1] + 0.5, turun = yBerikut > y ? 1 : -1;
            t.push(titik(tepi + arah * 2, y, 1));                              // keluar lahan
            t.push(titik(tepi + arah * 2, y + turun * 3.2, 1, 0));             // turun melewati jalur tujuan
            t.push(titik(tepi + arah * 3.5, y + turun * 3.2, 1, 0));           // geser ke samping
            t.push(titik(tepi + arah * 3.5, yBerikut, 1, 0));                  // naik ke jalur tujuan (menyilang)
            t.push(titik(tepi, yBerikut, 1, 0));                               // masuk lagi ke lahan
            kekanan = !kekanan;
        });
        return t;
    }
};

// Mengubah titik sudut menjadi titik-titik rapat (jarak 0,1 sel) dengan sudut dibulatkan.
function buatJalur(kunci) {
    const sudut = SUSUN[kunci]();
    const P = [{ x: sudut[0].x, y: sudut[0].y, angkat: 1, belok: 0, kurva: 0 }];
    let x = sudut[0].x, y = sudut[0].y;                  // posisi titik terakhir

    // tambah titik lurus dari posisi terakhir sampai (x2, y2)
    function lurusKe(x2, y2, angkat) {
        const n = Math.round(Math.hypot(x2 - x, y2 - y) * 10);
        for (let i = 1; i <= n; i++) {
            P.push({ x: x + (x2 - x) * i / n, y: y + (y2 - y) * i / n, angkat: angkat, belok: 0, kurva: 0 });
        }
        x = x2; y = y2;
    }

    for (let i = 1; i < sudut.length; i++) {
        const a = sudut[i - 1], b = sudut[i], c = sudut[i + 1];
        if (!c) { lurusKe(b.x, b.y, b.angkat); break; }

        // arah sebelum dan sesudah sudut b (nilainya -1, 0, atau 1)
        const ax = Math.sign(b.x - a.x), ay = Math.sign(b.y - a.y);
        const bx = Math.sign(c.x - b.x), by = Math.sign(c.y - b.y);
        if (ax === bx && ay === by) { lurusKe(b.x, b.y, b.angkat); continue; }   // lurus, bukan sudut

        // belokan = seperempat lingkaran, jari-jari 0,5 sel (lebih kecil jika garisnya pendek)
        const panjang1 = Math.abs(b.x - a.x) + Math.abs(b.y - a.y);
        const panjang2 = Math.abs(c.x - b.x) + Math.abs(c.y - b.y);
        const r = Math.min(0.5, panjang1 / 2, panjang2 / 2);
        const awalX = b.x - ax * r, awalY = b.y - ay * r;        // mulai berbelok
        const akhirX = b.x + bx * r, akhirY = b.y + by * r;      // selesai berbelok
        const pusatX = awalX + bx * r, pusatY = awalY + by * r;  // pusat lingkaran
        lurusKe(awalX, awalY, b.angkat);
        for (let k = 1; k <= 10; k++) {
            const putar = (k / 10) * (Math.PI / 2);
            P.push({
                x: pusatX + Math.cos(putar) * (awalX - pusatX) + Math.sin(putar) * (akhirX - pusatX),
                y: pusatY + Math.cos(putar) * (awalY - pusatY) + Math.sin(putar) * (akhirY - pusatY),
                angkat: b.angkat || c.angkat, belok: k === 10 ? b.belok : 0, kurva: 1
            });
        }
        x = akhirX; y = akhirY;
    }

    // Lengkapi tiap titik: arah gerak, jarak dari awal, dan penanda awal pengangkatan implemen
    let terakhirBajak = 0;                               // titik terakhir yang masih membajak
    P.forEach((p, i) => { if (!p.angkat) terakhirBajak = i; });
    let jarak = 0, jumlahBelok = 0, jumlahAngkat = 0, sudahMembajak = false;
    P.forEach((p, i) => {
        const dari = P[i + 1] ? p : P[i - 1], ke = P[i + 1] ? P[i + 1] : p;
        const sudutArah = Math.atan2(ke.y - dari.y, ke.x - dari.x);
        p.arah = sudutArah;
        p.arahX = Math.cos(sudutArah);
        p.arahY = Math.sin(sudutArah);
        if (i > 0) jarak += Math.hypot(p.x - P[i - 1].x, p.y - P[i - 1].y);
        p.jarak = jarak;
        p.mulaiAngkat = 0;
        if (!p.angkat) sudahMembajak = true;
        else if (sudahMembajak && i < terakhirBajak && !P[i - 1].angkat) { p.mulaiAngkat = 1; jumlahAngkat++; }
        jumlahBelok += p.belok;
    });
    return { P: P, belok: jumlahBelok, angkat: jumlahAngkat };
}

// Pengali kecepatan: melambat saat berbelok dan saat implemen diangkat
const faktor = p => p.kurva ? 0.5 : (p.angkat ? 0.85 : 1);


/* =====================================================================
   4. KEADAAN SIMULASI
   ===================================================================== */
const kanvas = $('#kanvas'), X = kanvas.getContext('2d');
const LEBAR = kanvas.width, TINGGI = kanvas.height;
const GAMBAR = {}, TEKSTUR = {};                 // gambar yang sudah dimuat, dan tekstur siap pakai
const jalurTersimpan = {}, hasil = {}, debu = [];

let status, kunci = 'spiral', kecepatan = 'normal';
let jalur, P, nomor, jarak, animasi, waktuAwal;
let lapisTanah, lapisJejak, lapisRencana, T, B;
let sudahDiisi, lintasan, selTerakhir, terolah, ganda, belok, angkat, waktuTotal, waktuBelok;

const px = (x, y) => [MARGIN_X * SEL + x * SEL, MARGIN_Y * SEL + y * SEL];   // sel -> piksel kanvas
const buatLapis = () => Object.assign(document.createElement('canvas'), { width: LEBAR, height: TINGGI });


/* =====================================================================
   5. GAMBAR DAN TEKSTUR
   ===================================================================== */
// Gambar tekstur dijadikan ubin (kotak kecil yang diulang). putar = true: diputar 90 derajat
function buatUbin(berkas, ukuran, putar) {
    const lapis = buatLapis(); lapis.width = ukuran; lapis.height = ukuran;
    const g = lapis.getContext('2d');
    if (putar) { g.translate(ukuran / 2, ukuran / 2); g.rotate(Math.PI / 2); g.translate(-ukuran / 2, -ukuran / 2); }
    g.drawImage(berkas, 0, 0, ukuran, ukuran);
    return X.createPattern(lapis, 'repeat');
}

// Muat gambar. Kalau gagal dimuat, simulasi tetap jalan dengan warna polos.
['traktor', 'tanah_kering', 'tanah_bajak', 'rumput'].forEach(nama => {
    const berkas = new Image();
    berkas.onload = () => {
        GAMBAR[nama] = berkas;
        if (nama === 'rumput') TEKSTUR.rumput = buatUbin(berkas, 256);
        if (nama === 'tanah_kering') TEKSTUR.kering = buatUbin(berkas, 256);
        if (nama === 'tanah_bajak') { TEKSTUR.bajakMendatar = buatUbin(berkas, 200); TEKSTUR.bajakTegak = buatUbin(berkas, 200, true); }
        if (status) lukis();
    };
    berkas.src = `${FOLDER}/${nama}.${EKSTENSI}`;
});

// Tekstur tanah bajakan: alurnya mengikuti arah gerak traktor
const teksturBajak = p => (Math.abs(p.arahX) > Math.abs(p.arahY) ? TEKSTUR.bajakMendatar : TEKSTUR.bajakTegak) || '#6B4426';


/* =====================================================================
   6. PERSIAPAN DAN PEMROSESAN JALUR
   ===================================================================== */
function siap(polaBaru) {
    cancelAnimationFrame(animasi);
    kunci = polaBaru;
    jalur = jalurTersimpan[kunci] = jalurTersimpan[kunci] || buatJalur(kunci);
    P = jalur.P;
    nomor = 0; jarak = 0; debu.length = 0;
    belok = angkat = terolah = ganda = waktuTotal = waktuBelok = 0;
    selTerakhir = -1;
    lintasan = new Array(KOLOM * BARIS).fill(0);       // berapa kali tiap sel dilewati
    sudahDiisi = new Array(KOLOM * BARIS).fill(0);

    lapisTanah = buatLapis(); B = lapisTanah.getContext('2d');      // tanah yang sudah dibajak
    B.beginPath(); B.rect(MARGIN_X * SEL, MARGIN_Y * SEL, KOLOM * SEL, BARIS * SEL); B.clip();   // hanya di dalam lahan
    lapisJejak = buatLapis(); T = lapisJejak.getContext('2d');      // garis jejak traktor
    lapisRencana = buatLapis(); gambarRencana(lapisRencana.getContext('2d'));

    $('#kesimpulan').hidden = true;
    status = 'siap';
    atur();
}

// Nomor sel (0 sampai 159) tempat titik berada. -1 kalau di luar lahan.
function nomorSel(p) {
    const kolom = Math.floor(p.x + 0.01 * p.arahX);    // digeser sedikit searah gerak agar titik di garis batas tidak ambigu
    const baris = Math.floor(p.y + 0.01 * p.arahY);
    if (kolom < 0 || baris < 0 || kolom >= KOLOM || baris >= BARIS) return -1;
    return baris * KOLOM + kolom;
}

// Dipanggil untuk setiap titik jalur yang baru dilewati traktor
function proses(i) {
    const p = P[i], sebelum = P[i - 1];
    belok += p.belok;
    angkat += p.mulaiAngkat;
    waktuTotal += (p.jarak - sebelum.jarak) / faktor(p);
    if (p.kurva) waktuBelok += (p.jarak - sebelum.jarak) / faktor(p);

    const id = (p.angkat || i === P.length - 1) ? -1 : nomorSel(p);
    if (id >= 0) {
        // kotak tanah bajakan tepat di belakang pisau
        const mendatar = Math.abs(p.arahX) > Math.abs(p.arahY);
        const lebar = (mendatar ? 0.5 : 1.04) * SEL, tinggi = (mendatar ? 1.04 : 0.5) * SEL;
        const tengah = px(p.x - p.arahX * 0.2, p.y - p.arahY * 0.2);
        B.fillStyle = teksturBajak(p);
        B.fillRect(tengah[0] - lebar / 2, tengah[1] - tinggi / 2, lebar, tinggi);

        if (i % 3 === 0 && debu.length < 70) {          // debu tanah beterbangan
            debu.push({ x: p.x - p.arahX * 0.3, y: p.y - p.arahY * 0.3, vx: -p.arahX + Math.random() - 0.5, vy: -p.arahY + Math.random() - 0.5, umur: 0 });
        }
        if (id !== selTerakhir) {                       // masuk sel baru: hitung luas dan lintasan ganda
            isiSel(selTerakhir, p);
            selTerakhir = id;
            lintasan[id]++;
            if (lintasan[id] === 1) terolah++;
            if (lintasan[id] === 2) ganda++;
        }
    } else {
        isiSel(selTerakhir, p);
        selTerakhir = -1;
    }

    // jejak: garis krem = membajak, titik oranye = implemen diangkat
    if (!p.angkat || i % 6 < 3) {
        T.strokeStyle = p.angkat ? '#F2B84B' : 'rgba(255,244,214,.75)';
        T.lineWidth = 2.5;
        T.beginPath(); T.moveTo(...px(sebelum.x, sebelum.y)); T.lineTo(...px(p.x, p.y)); T.stroke();
    }
}

// Mewarnai penuh satu sel yang sudah selesai dilewati (supaya sudut belokan tidak bolong)
function isiSel(id, p) {
    if (id < 0) return;
    B.fillStyle = teksturBajak(p);
    B.fillRect(MARGIN_X * SEL + (id % KOLOM) * SEL, MARGIN_Y * SEL + Math.floor(id / KOLOM) * SEL, SEL, SEL);
}


/* =====================================================================
   7. MENGGAMBAR KE KANVAS
   ===================================================================== */
// Jalur rencana (garis putus-putus): cokelat = membajak, oranye = implemen diangkat
function gambarRencana(g) {
    g.lineWidth = 3;
    [0, 1].forEach(diangkat => {
        g.strokeStyle = diangkat ? 'rgba(214,140,20,.95)' : 'rgba(70,40,15,.55)';
        g.setLineDash(diangkat ? [3, 9] : [10, 10]);
        g.beginPath();
        let menyambung = false;
        for (let i = 0; i < P.length; i += 2) {
            if (P[i].angkat === diangkat) {
                const [gx, gy] = px(P[i].x, P[i].y);
                if (menyambung) g.lineTo(gx, gy); else g.moveTo(gx, gy);
                menyambung = true;
            } else menyambung = false;
        }
        g.stroke();
    });
}

function gambarTraktor(x, y, arah, diangkat) {
    const g = GAMBAR.traktor, lebar = 3.9 * SEL;
    const getar = (!diangkat && status === 'jalan') ? (Math.random() - 0.5) * 1.5 : 0;   // mesin bergetar
    const [gx, gy] = px(x, y);
    X.save();
    X.translate(gx + getar, gy + getar);
    X.rotate(arah);
    if (!g) {                                          // gambar belum ada: kotak oranye
        X.fillStyle = '#D9532B'; X.fillRect(-20, -24, 76, 48); X.restore(); return;
    }
    if (diangkat) X.scale(1.05, 1.05);                 // implemen diangkat: traktor tampak sedikit lebih besar
    X.shadowColor = 'rgba(0,0,0,.35)';
    X.shadowBlur = diangkat ? 14 : 7;
    X.shadowOffsetX = diangkat ? 10 : 4;
    X.shadowOffsetY = diangkat ? 14 : 6;
    const tinggi = lebar * g.height / g.width;
    X.drawImage(g, -0.72 * lebar, -tinggi / 2, lebar, tinggi);   // pisau rotari ada di 72% lebar gambar
    X.restore();
}

function lukis(denganTraktor = true) {
    const kiri = MARGIN_X * SEL, atas = MARGIN_Y * SEL, lebarLahan = KOLOM * SEL, tinggiLahan = BARIS * SEL;

    // rumput dan tanah belum dibajak
    X.fillStyle = TEKSTUR.rumput || '#A9C58A'; X.fillRect(0, 0, LEBAR, TINGGI);
    X.fillStyle = 'rgba(0,0,0,.14)'; X.fillRect(kiri - 4, atas - 2, lebarLahan + 12, tinggiLahan + 12);   // bayangan lahan
    X.fillStyle = TEKSTUR.kering || '#CDAA7B'; X.fillRect(kiri, atas, lebarLahan, tinggiLahan);

    // garis kotak (1 kotak = 1 m²)
    X.strokeStyle = 'rgba(90,60,30,.10)'; X.lineWidth = 1;
    for (let i = 1; i < KOLOM; i++) { X.beginPath(); X.moveTo(kiri + i * SEL, atas); X.lineTo(kiri + i * SEL, atas + tinggiLahan); X.stroke(); }
    for (let j = 1; j < BARIS; j++) { X.beginPath(); X.moveTo(kiri, atas + j * SEL); X.lineTo(kiri + lebarLahan, atas + j * SEL); X.stroke(); }

    // lapisan: tanah bajakan, jalur rencana, jejak traktor
    X.drawImage(lapisTanah, 0, 0);
    if ($('#rencana').checked && status !== 'selesai') X.drawImage(lapisRencana, 0, 0);
    X.drawImage(lapisJejak, 0, 0);

    // pematang di tepi lahan
    X.strokeStyle = '#7A5A3A'; X.lineWidth = 10; X.strokeRect(kiri - 5, atas - 5, lebarLahan + 10, tinggiLahan + 10);
    X.strokeStyle = 'rgba(255,255,255,.3)'; X.lineWidth = 2; X.strokeRect(kiri - 9, atas - 9, lebarLahan + 18, tinggiLahan + 18);

    // papan MASUK dan bendera selesai
    const [masukX, masukY] = px(P[0].x, P[0].y), [akhirX, akhirY] = px(P[P.length - 1].x, P[P.length - 1].y);
    X.fillStyle = '#F6F1E7'; X.fillRect(masukX - 40, masukY - 78, 84, 26);
    X.strokeStyle = '#285C3A'; X.lineWidth = 3; X.strokeRect(masukX - 40, masukY - 78, 84, 26);
    X.fillStyle = '#285C3A'; X.font = '700 16px sans-serif'; X.fillText('MASUK ▸', masukX - 30, masukY - 59);
    X.strokeStyle = '#26392C'; X.lineWidth = 3; X.beginPath(); X.moveTo(akhirX, akhirY); X.lineTo(akhirX, akhirY - 36); X.stroke();
    X.fillStyle = status === 'selesai' ? '#4C8C4A' : '#C65A3A';
    X.beginPath(); X.moveTo(akhirX, akhirY - 36); X.lineTo(akhirX + 24, akhirY - 28); X.lineTo(akhirX, akhirY - 19); X.fill();
    X.fillStyle = '#285C3A'; X.font = '700 18px sans-serif';
    X.fillText('Lahan 16 m × 10 m (1 kotak = 1 m²)', kiri, atas - 18);

    // debu tanah
    debu.forEach(d => {
        X.fillStyle = `rgba(92,58,30,${1 - d.umur / 0.6})`;
        X.beginPath(); X.arc(...px(d.x, d.y), 3, 0, 7); X.fill();
    });

    // traktor, posisinya dihaluskan di antara dua titik jalur
    if (denganTraktor) {
        const a = P[nomor], b = P[Math.min(nomor + 1, P.length - 1)];
        const bagian = b.jarak > a.jarak ? (jarak - a.jarak) / (b.jarak - a.jarak) : 0;
        gambarTraktor(a.x + (b.x - a.x) * bagian, a.y + (b.y - a.y) * bagian, a.arah, a.angkat || status === 'siap');
    }
}


/* =====================================================================
   8. GERAKAN DAN ALUR SIMULASI
   ===================================================================== */
// Dipanggil terus oleh browser (±60 kali per detik) selama simulasi berjalan
function langkah(waktu) {
    if (status !== 'jalan') return;
    let sisa = Math.min(0.05, (waktu - waktuAwal) / 1000);   // detik sejak bingkai sebelumnya
    waktuAwal = waktu;

    for (let n = debu.length - 1; n >= 0; n--) {              // debu bergerak lalu hilang
        debu[n].umur += sisa; debu[n].x += debu[n].vx * sisa; debu[n].y += debu[n].vy * sisa;
        if (debu[n].umur > 0.6) debu.splice(n, 1);
    }

    // majukan traktor titik demi titik sesuai waktu yang tersedia
    while (sisa > 0 && nomor < P.length - 1) {
        const berikut = P[nomor + 1];
        const kecepatanSekarang = KECEPATAN[kecepatan] * faktor(berikut);
        const waktuKeTitik = (berikut.jarak - jarak) / kecepatanSekarang;
        if (waktuKeTitik <= sisa) {
            sisa -= waktuKeTitik;
            jarak = berikut.jarak;
            nomor++;
            proses(nomor);
        } else {
            jarak += kecepatanSekarang * sisa;
            sisa = 0;
        }
    }

    lukis();
    indikator();
    if (nomor >= P.length - 1) selesai(); else animasi = requestAnimationFrame(langkah);
}

function jalan() {
    status = 'jalan';
    waktuAwal = performance.now();
    atur();
    animasi = requestAnimationFrame(langkah);
}

function selesai() {
    status = 'selesai';
    hasil[kunci] = true;
    isiSel(selTerakhir, P[nomor]);
    debu.length = 0;

    lukis(false);                                             // foto hasil jalur tanpa traktor
    $('#ksFoto').src = kanvas.toDataURL('image/jpeg', 0.8);
    lukis();

    const p = POLA[kunci];
    const persenBelok = waktuTotal ? Math.round(100 * waktuBelok / waktuTotal) : 0;
    $('#ksPola').textContent = p.nama;
    $('#ksHasil').textContent = p.ringkas;
    $('#ksEfisien').textContent = ` Berbelok ${belok} kali (${persenBelok}% waktu habis saat berbelok). ` + (angkat
        ? `Implemen diangkat ${angkat} kali, jadi sebagian jarak ditempuh tanpa membajak.`
        : 'Implemen tidak pernah diangkat, jadi pembajakan berlangsung terus-menerus.');
    $('#ksEfektif').textContent = ` ${terolah} dari ${KOLOM * BARIS} m² lahan terbajak. ` + (ganda
        ? `${ganda} m² dibajak lebih dari sekali, yang membuang waktu dan bahan bakar.`
        : 'Tidak ada bagian yang terlewat atau dibajak berulang, hasilnya merata.');
    $('#dicoba').innerHTML = Object.keys(POLA).map(k =>
        `<span class="chip ${hasil[k] ? 'sudah' : ''}">${POLA[k].ikon} ${POLA[k].nama}</span>`).join('');
    $('#jumlahDicoba').textContent = Object.keys(hasil).length;
    $('#kesimpulan').hidden = false;
    atur();
    $('#kesimpulan').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}


/* =====================================================================
   9. PANEL, INDIKATOR, DAN TOMBOL
   ===================================================================== */
function indikator() {
    const p = P[nomor], persen = Math.floor(100 * terolah / (KOLOM * BARIS));
    const [teksStatus, kelasStatus] = NAMA_STATUS[status];
    const baris = [
        ['Pola yang digunakan', POLA[kunci].nama],
        ['Progres pengolahan', persen + '%'],
        ['Luas lahan terolah', `${terolah} m² dari ${KOLOM * BARIS} m²`],
        ['Jumlah belokan', `${belok} dari ${jalur.belok}`],
        ['Pengangkatan implemen', `${angkat} dari ${jalur.angkat}`],
        ['Posisi implemen', status === 'jalan' && !p.angkat ? 'Turun (membajak)' : 'Diangkat'],
        ['Status', `<span class="pill ${kelasStatus}">${teksStatus}</span>`]
    ];
    $('#indikator').innerHTML = baris.map(([nama, nilai]) => `<div class="indikator"><span>${nama}</span><b>${nilai}</b></div>`).join('');
    $('#persen').textContent = persen + '%';
    $('#bar').style.width = persen + '%';
    $('.bar').setAttribute('aria-valuenow', persen);

    let kegiatan = 'Implemen turun: tanah sedang dibajak.';
    if (p.angkat) kegiatan = p.kurva ? 'Berbelok: implemen diangkat.' : 'Berpindah jalur: implemen diangkat.';
    else if (p.kurva) kegiatan = 'Berbelok sambil membajak.';
    if (status === 'siap') kegiatan = 'Pilih pola, lalu tekan Mulai Simulasi.';
    if (status === 'selesai') kegiatan = 'Seluruh jalur sudah dilewati.';
    $('#kegiatan').textContent = kegiatan;
}

// Memperbarui teks penjelasan, tombol aktif/nonaktif, dan gambar sesuai status
function atur() {
    const p = POLA[kunci];
    $('#judulPola').textContent = p.nama;
    $('#penjelasan').textContent = p.teks;
    $('#ciri').innerHTML = p.ciri.map(c => `<li>${c}</li>`).join('');

    $('#btnMulai').disabled = status !== 'siap';
    $('#btnJeda').disabled = status !== 'jalan';
    $('#btnLanjut').disabled = status !== 'jeda';
    $('#btnUlangi').disabled = status === 'siap';
    $('#btnGanti').disabled = status === 'siap';
    document.querySelectorAll('#pilihPola button').forEach(b => {
        b.disabled = status !== 'siap';
        b.setAttribute('aria-pressed', b.dataset.pola === kunci);
    });
    document.querySelectorAll('#pilihKec button').forEach(b => b.setAttribute('aria-pressed', b.dataset.kec === kecepatan));
    indikator();
    lukis();
}

// Gambar kecil jalur pada tombol pola
function gambarMini(kunciPola) {
    const titikMini = (jalurTersimpan[kunciPola] = jalurTersimpan[kunciPola] || buatJalur(kunciPola)).P;
    let membajak = '', diangkat = '';
    titikMini.forEach((p, i) => {
        if (i % 5 !== 0) return;
        const koordinat = p.x.toFixed(1) + ' ' + p.y.toFixed(1);
        if (p.angkat) diangkat += (diangkat ? 'L' : 'M') + koordinat;
        else membajak += (membajak ? 'L' : 'M') + koordinat;
    });
    return `<svg viewBox="-4.5 -3 25 16" aria-hidden="true">
        <rect width="16" height="10" fill="#CDAA7B" stroke="#7A5A3A" stroke-width=".4"/>
        <path d="${membajak}" fill="none" stroke="#3A1F0A" stroke-width=".45"/>
        <path d="${diangkat}" fill="none" stroke="#D68C14" stroke-width=".35" stroke-dasharray=".5 .7"/></svg>`;
}


/* =====================================================================
   10. INISIALISASI
   ===================================================================== */
// Isi tombol pilihan pola dan kecepatan
$('#pilihPola').innerHTML = Object.keys(POLA).map(k =>
    `<button data-pola="${k}">${gambarMini(k)}<span>${POLA[k].ikon} ${POLA[k].nama.replace('Pola ', '')}</span></button>`).join('');
$('#pilihKec').innerHTML = Object.keys(KECEPATAN).map(k =>
    `<button data-kec="${k}">${k[0].toUpperCase() + k.slice(1)}</button>`).join('');

// Pasang aksi tombol
document.querySelectorAll('#pilihPola button').forEach(b => b.onclick = () => { if (status === 'siap') siap(b.dataset.pola); });
document.querySelectorAll('#pilihKec button').forEach(b => b.onclick = () => { kecepatan = b.dataset.kec; atur(); });
$('#btnMulai').onclick = jalan;
$('#btnJeda').onclick = () => { cancelAnimationFrame(animasi); status = 'jeda'; atur(); };
$('#btnLanjut').onclick = jalan;
$('#btnUlangi').onclick = () => { siap(kunci); jalan(); };
$('#btnGanti').onclick = () => { siap(kunci); $('#pilihPola').scrollIntoView({ behavior: 'smooth', block: 'nearest' }); };
$('#rencana').onchange = () => lukis();

// Mulai dengan pola spiral
siap('spiral');
</script>
</body>
</html>