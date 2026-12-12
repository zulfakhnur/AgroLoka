<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Simulasi 3: Olah dan Bentuk Lahan | AgroLoka</title>
<link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">
<style>
    .tahap[hidden] { display: none; }
    .card + .card, .tahap { margin-top: 14px; }
    .pilihan { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 10px; margin-top: 10px; }
    .opsi { padding: 10px; border: 2px solid var(--hijau-muda); border-radius: 12px; background: #fff; font: inherit; color: var(--teks); text-align: left; cursor: pointer; }
    .opsi:hover:not([disabled]) { border-color: var(--hijau); }
    .opsi.aktif { border-color: var(--hijau); background: var(--hijau-muda); }
    .opsi.salah { border-color: var(--bad); opacity: .6; }
    .opsi img { width: 100%; border-radius: 8px; display: block; margin-bottom: 6px; }
    [data-p] img { height: 170px; object-fit: contain; object-position: center bottom; }
    .opsi .cadangan { font-size: 2.6rem; display: block; text-align: center; }
    .umpan { margin-top: 10px; padding: 10px; border-radius: 10px; font-size: .9rem; }
    .umpan.ok { background: #E3F0E1; border-left: 5px solid var(--ok); }
    .umpan.warn { background: #FBEFD9; border-left: 5px solid var(--warn); }
    .umpan.salah { background: #F8E6DF; border-left: 5px solid var(--bad); }
    .umpan:empty { display: none; }
    .tombol { display: inline-block; margin-top: 12px; padding: 11px 22px; border: 0; border-radius: 10px; background: var(--hijau); color: #fff; font: inherit; font-weight: 700; text-decoration: none; cursor: pointer; }
    .tombol[hidden] { display: none; }
    .kasus-gambar { width: 100%; max-height: 320px; object-fit: cover; border-radius: 12px; }
    #kelompokBedengan { transition: transform .6s ease; }
    .papan { display: block; width: 100%; max-width: 560px; margin: 0 auto; background: #F3E7CF; border-radius: 12px; }
    .petak-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; margin-top: 10px; }
    .petak { aspect-ratio: 3 / 2; border: 0; border-radius: 8px; background: #A57A55; cursor: pointer; font-size: 1.2rem; }
    .petak.berpupuk { background: radial-gradient(#3B2A1E 18%, transparent 20%) 0 0 / 14px 14px, #A57A55; }
    .petak.tercampur { background: #5E4130; cursor: default; }
    .baris { position: relative; aspect-ratio: 100 / 28; max-width: 760px; margin: 10px auto 0; background: #8B6245; border-radius: 12px; overflow: hidden; }
    .baris img, .baris .cadangan { position: absolute; top: 50%; width: 22%; transform: translate(-50%, -50%); transition: left .3s; }
    .baris .cadangan { font-size: 3rem; text-align: center; }
    .baris.tumpuk img { filter: drop-shadow(0 0 3px #C65A3A); }
    input[type=range] { width: 100%; accent-color: var(--hijau); }
    .ringkasan { width: 100%; border-collapse: collapse; font-size: .9rem; }
    .ringkasan td { padding: 8px; border-bottom: 1px solid var(--hijau-muda); }
    .ringkasan td:first-child { font-weight: 700; width: 35%; }
</style>
</head>
<body>
<div class="wrap">
    <header class="misi"><div>
        <b>🌱 Simulasi 3: Olah dan Bentuk Lahan</b>
        <p>Baca kondisi lahan, pilih sistem pengolahan, beri pupuk kandang, dan atur jarak tanam.</p>
        <a href="{{ route('materi.show', 'sistem-pengolahan-lahan') }}" style="color:#fff">← Kembali ke materi</a>
    </div></header>

    <details class="card tujuan" open style="margin-top:14px">
        <summary>Tujuan Simulasi</summary>
        <p>Membantu kamu memahami cara memilih dan membentuk lahan tanam sebelum penanaman.</p>

        <h3>Setelah simulasi ini, kamu dapat:</h3>
        <ol>
            <li>Memilih sistem bedengan atau larikan berdasarkan kondisi lahan dan cara tanam.</li>
            <li>Mengatur tinggi bedengan atau jarak antarbaris larikan.</li>
            <li>Mengenali pupuk kandang yang matang dan mencampurkannya secara merata.</li>
            <li>Menjelaskan pengaruh jarak tanam terhadap ruang tumbuh tanaman.</li>
        </ol>
    </details>

    <!-- TAHAP 1: KASUS + SISTEM -->
    <section class="card tahap" id="t1">
        <h2>1. Pilih kasus lahan</h2>
        <div class="pilihan" id="daftarKasus"></div>
        <div id="detailKasus"></div>
    </section>

    <!-- TAHAP 2: ATUR BENTUK -->
    <section class="card tahap" id="t2" hidden>
        <h2 id="judulAtur"></h2>
        <p id="tanyaAtur" style="font-size:.9rem"></p>
        <div id="gambarAtur"></div>
        <div class="pilihan" id="opsiAtur"></div>
        <div class="umpan" id="umpanAtur"></div>
        <button class="tombol" id="keT3" hidden>Lanjut ke Pemupukan →</button>
    </section>

    <!-- TAHAP 3: PUPUK -->
    <section class="card tahap" id="t3" hidden>
        <h2>3. Pupuk kandang</h2>
        <p style="font-size:.9rem">Pupuk kandang menambah bahan organik dan memperbaiki struktur tanah. Amati ciri isi setiap karung, lalu pilih yang siap digunakan.</p>
        <div class="pilihan" id="opsiPupuk"></div>
        <div class="umpan" id="umpanPupuk"></div>
        <div id="sebar" hidden>
            <p style="font-size:.9rem;font-weight:700;margin-top:14px">Klik setiap petak untuk menyebarkan pupuk secara merata.</p>
            <div class="petak-grid" id="petak"></div>
            <button class="tombol" id="campur" hidden>🔄 Campurkan dengan Tanah</button>
            <div class="umpan" id="umpanSebar"></div>
            <button class="tombol" id="keT4" hidden>Lanjut ke Jarak Tanam →</button>
        </div>
    </section>

    <!-- TAHAP 4: JARAK TANAM -->
    <section class="card tahap" id="t4" hidden>
        <h2>4. Jarak tanam</h2>
        <p style="font-size:.9rem">Gambar menunjukkan tanaman saat sudah dewasa, dilihat dari atas. Geser slider untuk mengatur jarak antartanaman dalam satu baris. Jarak tanam sebenarnya mengikuti rekomendasi untuk setiap jenis tanaman.</p>
        <p style="font-size:.82rem;color:#5d6b5f">📏 Jarak di simulasi ini dibandingkan dengan lebar tanaman dewasa, bukan dalam sentimeter. Di lapangan, angka jarak tanam mengikuti rekomendasi untuk setiap jenis tanaman, misalnya pada kemasan benih atau panduan budidaya.</p>
        <div class="baris" id="baris"></div>
        <input type="range" id="jarak" min="0.6" max="1.8" step="0.05" value="0.7" aria-label="Jarak tanam">
        <div class="umpan" id="umpanJarak"></div>
        <button class="tombol" id="keT5">Lihat Kesimpulan →</button>
    </section>

    <!-- TAHAP 5: KESIMPULAN -->
    <section class="card tahap kesimpulan" id="t5" hidden>
        <h2>🌱 Hasil Pengolahan Lahan</h2>
        <table class="ringkasan" id="ringkasan"></table>
        <p id="teksAkhir"></p>
        <p class="sumber">Sumber: Materi 3, Sistem Pengolahan Lahan</p>
        <button class="tombol" onclick="location.reload()" style="background:var(--cokelat)">↻ Ulangi</button>
        <a class="tombol" href="{{ route('materi.show', 'sistem-pengolahan-lahan') }}">Kembali ke Materi</a>
    </section>
</div>

<script>
const FOLDER = "{{ asset('img/simulasi/simulasi3') }}";
const EKSTENSI = 'webp';
const $ = s => document.querySelector(s);
const img = (nama, ikon, alt) => `<img src="${FOLDER}/${nama}.${EKSTENSI}" alt="${alt}" data-ikon="${ikon}" onerror="this.outerHTML='<span class=cadangan>'+this.dataset.ikon+'</span>'">`;
const hasil = {};

/* ===== DATA ===== */
const KASUS = {
    tergenang: {
        nama: 'Kasus A: Lahan mudah tergenang', gambar: 'kasus-tergenang', ikon: '🌧️',
        teks: 'Setelah hujan, air menggenang di banyak bagian lahan dan lama meresap. Lahan akan ditanami sayuran daun.',
        benar: 'bedengan',
        alasan: {
            bedengan: 'Tepat. Bedengan dibuat lebih tinggi dan dipisahkan saluran, sehingga kelebihan air dapat mengalir ke saluran.',
            larikan: 'Kurang sesuai. Larikan berfokus pada jalur tanam, sedangkan lahan ini memerlukan pengaturan drainase. Bedengan memiliki saluran di antara petakan sehingga lebih sesuai.'
        }
    },
    kering: {
        nama: 'Kasus B: Drainase baik, tanam berbaris', gambar: 'kasus-kering', ikon: '☀️',
        teks: 'Tanah lembap merata dan tidak ada genangan. Sayuran akan ditanam dalam barisan dengan jarak teratur.',
        benar: 'larikan',
        alasan: {
            larikan: 'Tepat. Tanaman ditanam berbaris, sehingga larikan membantu mengatur jalur tanam, jarak antarbaris, dan perawatan.',
            bedengan: 'Kurang sesuai untuk kasus ini. Bedengan membantu mengatur area tanam dan pengelolaan air, sedangkan lahan ini tidak bermasalah dengan drainase dan tanamannya ditanam berbaris. Larikan membantu mengatur jalur tanam dan jarak antarbaris, jadi lebih sesuai.'
        }
    }
};

const ATUR = {
    bedengan: {
        judul: '2. Atur tinggi bedengan', tanya: 'Lahan ini mudah tergenang. Seberapa tinggi bedengan yang dibuat?',
        opsi: [
            ['Rendah', 150, 'salah', 'Permukaan bedengan masih terendam. Akar akan kekurangan udara.'],
            ['Sedang', 116, 'warn', 'Permukaan bedengan sudah di atas genangan, tetapi masih dekat dengan air. Untuk lahan yang mudah tergenang, bedengan dapat dibuat lebih tinggi.'],
            ['Tinggi', 88, 'ok', 'Tepat. Bedengan cukup tinggi sehingga kelebihan air mengalir ke saluran dan area tanam tidak tergenang.']
        ]
    },
    larikan: {
        judul: '2. Atur jarak antarbaris larikan', tanya: 'Berapa jarak antarbaris larikan yang dibuat? Gambar menunjukkan tanaman saat sudah dewasa. Jarak antarbaris perlu memberi ruang tumbuh dan jalur untuk perawatan.',
        opsi: [
            ['Sempit', 40, 'salah', 'Tajuk tanaman antarbaris akan bertumpuk dan tidak ada ruang untuk melakukan penyiraman, penyiangan, dan pemeliharaan.'],
            ['Sesuai', 80, 'ok', 'Tepat. Setiap baris punya ruang tumbuh dan masih ada jalur untuk perawatan tanaman.'],
            ['Lebar', 124, 'warn', 'Tanaman punya ruang, tetapi banyak lahan kosong di antara baris sehingga penggunaan lahan kurang efisien.']
        ]
    }
};

const PUPUK = [
    { id: 'pupuk-panas', ikon: '♨️', nama: 'Karung 1', ciri: 'Masih ada jerami dan terasa panas.', ok: false, alasan: 'Pupuk yang masih panas belum matang. Panas ini muncul karena proses penguraian masih berlangsung dan dapat mengganggu pertumbuhan tanaman.' },
    { id: 'pupuk-matang', ikon: '🟫', nama: 'Karung 2', ciri: 'Sudah gembur, tidak terasa panas, dan tidak berbau menyengat.', ok: true, alasan: 'Tepat. Pupuk ini sudah matang karena sudah terurai dengan baik.' },
    { id: 'pupuk-bau', ikon: '🪰', nama: 'Karung 3', ciri: 'Masih ada jerami dan berbau menyengat.', ok: false, alasan: 'Pupuk yang belum matang dapat menimbulkan bau. Pupuk ini belum siap digunakan.' }
];

/* ===== TAHAP 1 ===== */
$('#daftarKasus').innerHTML = Object.entries(KASUS).map(([id, k]) =>
    `<button class="opsi" data-kasus="${id}">${img(k.gambar, k.ikon, k.nama)}<b>${k.nama}</b></button>`).join('');

document.querySelectorAll('[data-kasus]').forEach(b => b.onclick = () => {
    const k = KASUS[b.dataset.kasus];
    hasil.kasus = k;
    document.querySelectorAll('[data-kasus]').forEach(x => x.classList.toggle('aktif', x === b));
    $('#detailKasus').innerHTML = `
        <p style="margin-top:14px">${k.teks}</p>
        <p style="font-weight:700">Sistem pengolahan apa yang paling sesuai?</p>
        <div class="pilihan">
            <button class="opsi" data-sistem="bedengan"><b>🟫 Sistem bedengan</b><br><small>Petakan lebih tinggi dengan saluran di antaranya</small></button>
            <button class="opsi" data-sistem="larikan"><b>🌱 Sistem larikan / pagar</b><br><small>Jalur atau barisan tempat penanaman</small></button>
        </div>
        <div class="umpan" id="umpanSistem"></div>
        <button class="tombol" id="keT2" hidden>Lanjut →</button>`;
    document.querySelectorAll('[data-sistem]').forEach(s => s.onclick = () => {
        const tepat = s.dataset.sistem === k.benar;
        s.classList.add(tepat ? 'aktif' : 'salah');
        $('#umpanSistem').className = 'umpan ' + (tepat ? 'ok' : 'salah');
        $('#umpanSistem').textContent = k.alasan[s.dataset.sistem];
        if (tepat) { hasil.sistem = s.dataset.sistem; $('#keT2').hidden = false; document.querySelectorAll('[data-kasus],[data-sistem]').forEach(x => x.disabled = true); }
    });
    $('#keT2').onclick = () => { bangunAtur(); tampil('t2'); };
});

function tampil(id) {
    document.querySelectorAll('.tahap').forEach(t => t.hidden = t.id !== id);
    $('#' + id).scrollIntoView({ behavior: 'smooth' });
}

/* ===== TAHAP 2 ===== */
/* Bedengan: penampang samping. Digambar sekali, lalu bedengan digeser naik-turun dengan animasi. */
const AIR = 130;   // tinggi permukaan air genangan
function bibit(x, y) {
    return `<path d="M${x} ${y} v-14" stroke="#3E7B3A" stroke-width="2.5"/>
        <path d="M${x} ${y - 10} q-10 -10 -14 -2 q8 4 14 2z M${x} ${y - 13} q9 -11 14 -3 q-7 5 -14 3z" fill="#6DAA45" stroke="#3E7B3A" stroke-width="1"/>`;
}
function gambarBedengan() {
    let bed = '';
    for (let i = 0; i < 3; i++) {
        const x = 22 + i * 128;
        let tekstur = '';
        for (let k = 0; k < 9; k++) tekstur += `<circle cx="${x + 12 + (k * 37) % 92}" cy="${104 + (k * 23) % 70}" r="${2 + k % 3}" fill="#6E4A33" opacity=".6"/>`;
        bed += `<path d="M${x} 190 L${x + 8} 88 Q${x + 54} 80 ${x + 100} 88 L${x + 108} 190 Z" fill="#8B6245" stroke="#5E4130" stroke-width="2"/>
            ${tekstur}${bibit(x + 30, 88)}${bibit(x + 54, 86)}${bibit(x + 78, 88)}`;
    }
    return `<svg class="papan" viewBox="0 0 400 200" role="img" aria-label="Penampang samping bedengan dan saluran">
        <defs><linearGradient id="langit" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#B8C4CC"/><stop offset="1" stop-color="#E6E3D8"/></linearGradient></defs>
        <rect width="400" height="200" fill="url(#langit)"/>
        <rect y="${AIR}" width="400" height="${190 - AIR}" fill="#5C9BD1"/>
        <path d="M30 ${AIR + 8} q8 -4 16 0 M140 ${AIR + 14} q8 -4 16 0 M268 ${AIR + 8} q8 -4 16 0 M360 ${AIR + 16} q8 -4 16 0" stroke="#DCEBF7" stroke-width="2" fill="none"/>
        <g id="kelompokBedengan">${bed}</g>
        <rect id="rendam" y="${AIR}" width="400" height="0" fill="#5C9BD1" opacity=".75"/>
        <rect y="188" width="400" height="12" fill="#5E4130"/>
        <text x="76" y="62" id="labelBed" font-size="12" font-weight="700" text-anchor="middle" fill="#26392C">bedengan</text>
        <text x="138" y="${AIR + 30}" font-size="11" font-weight="700" text-anchor="middle" fill="#fff">saluran</text>
        <text x="8" y="16" font-size="11" fill="#26392C">Penampang samping (dipotong melintang)</text>
    </svg>`;
}
function aturBedengan(atas) {
    const geser = atas - 88;
    $('#kelompokBedengan').style.transform = `translateY(${geser}px)`;
    $('#labelBed').setAttribute('y', 62 + geser);
    $('#rendam').setAttribute('height', Math.max(0, atas - AIR));   // air menutupi bedengan yang terlalu rendah
}

/* Larikan: dilihat dari atas, memakai gambar tanaman dewasa. Lebar tanaman = 46 satuan. */
const TAJUK = 46;
function gambarLarikan(jarak) {
    let s = '', baris = [];
    for (let y = 36; y < 214; y += jarak) baris.push(y);
    baris.forEach(y => {
        s += `<rect x="0" y="${y - 6}" width="400" height="12" fill="#6E4A33" opacity=".7"/>`;
        for (let x = 36; x < 390; x += 54) s += `<image href="${FOLDER}/tanaman-atas.${EKSTENSI}" x="${x - TAJUK / 2}" y="${y - TAJUK / 2}" width="${TAJUK}" height="${TAJUK}"/>`;
    });
    const celah = jarak - TAJUK;
    if (baris.length > 1) {
        const tengah = baris[0] + jarak / 2;
        s += celah >= 24
            ? `<text x="200" y="${tengah + 7}" font-size="20" text-anchor="middle">🧑‍🌾</text>
               <text x="232" y="${tengah + 4}" font-size="10" font-weight="700" fill="#fff">jalur perawatan</text>`
            : `<text x="200" y="${tengah + 4}" font-size="10" font-weight="700" text-anchor="middle" fill="#fff" stroke="#C65A3A" stroke-width="3" paint-order="stroke">tidak ada jalur</text>`;
    }
    return `<svg class="papan" viewBox="0 0 400 220" style="background:#A57A55" role="img" aria-label="Larikan dilihat dari atas">${s}
        <text x="6" y="14" font-size="11" fill="#fff">Dilihat dari atas</text></svg>`;
}

function bangunAtur() {
    const a = ATUR[hasil.sistem];
    $('#judulAtur').textContent = a.judul;
    $('#tanyaAtur').textContent = a.tanya;
    const bedengan = hasil.sistem === 'bedengan';
    if (bedengan) { $('#gambarAtur').innerHTML = gambarBedengan(); aturBedengan(a.opsi[0][1]); }
    else $('#gambarAtur').innerHTML = gambarLarikan(a.opsi[0][1]);
    $('#opsiAtur').innerHTML = a.opsi.map((o, i) => `<button class="opsi" data-i="${i}"><b>${o[0]}</b></button>`).join('');
    document.querySelectorAll('[data-i]').forEach(b => b.onclick = () => {
        const o = a.opsi[b.dataset.i];
        document.querySelectorAll('[data-i]').forEach(x => x.classList.toggle('aktif', x === b));
        if (bedengan) aturBedengan(o[1]); else $('#gambarAtur').innerHTML = gambarLarikan(o[1]);
        $('#umpanAtur').className = 'umpan ' + o[2];
        $('#umpanAtur').textContent = o[3];
        hasil.atur = o[0];
        hasil.aturKet = o[2];     // 'warn' = pilihan cukup baik tapi masih bisa disesuaikan
        $('#keT3').hidden = o[2] === 'salah';
    });
}
$('#keT3').onclick = () => tampil('t3');

/* ===== TAHAP 3 ===== */
$('#opsiPupuk').innerHTML = PUPUK.map((p, i) =>
    `<button class="opsi" data-p="${i}">${img(p.id, p.ikon, p.nama)}<b>${p.nama}</b><br><small>${p.ciri}</small></button>`).join('');
document.querySelectorAll('[data-p]').forEach(b => b.onclick = () => {
    const p = PUPUK[b.dataset.p];
    b.classList.add(p.ok ? 'aktif' : 'salah');
    $('#umpanPupuk').className = 'umpan ' + (p.ok ? 'ok' : 'salah');
    $('#umpanPupuk').textContent = p.alasan;
    if (p.ok) { document.querySelectorAll('[data-p]').forEach(x => x.disabled = true); $('#sebar').hidden = false; }
});

$('#petak').innerHTML = Array(12).fill('<button class="petak" aria-label="Petak lahan"></button>').join('');
document.querySelectorAll('.petak').forEach(p => p.onclick = () => {
    p.classList.add('berpupuk');
    $('#campur').hidden = document.querySelectorAll('.petak:not(.berpupuk)').length > 0;
});
$('#campur').onclick = () => {
    document.querySelectorAll('.petak').forEach(p => { p.classList.add('tercampur'); p.disabled = true; });
    $('#campur').hidden = true;
    $('#umpanSebar').className = 'umpan ok';
    $('#umpanSebar').textContent = 'Pupuk sudah tersebar merata dan tercampur dengan tanah. Bahan organik bertambah dan membantu memperbaiki struktur tanah. Jumlah pupuk di lapangan disesuaikan dengan kondisi tanah, jenis tanaman, dan petunjuk pemupukan.';
    $('#keT4').hidden = false;
};
$('#keT4').onclick = () => { tampil('t4'); aturJarak(); };

/* ===== TAHAP 4 ===== */
$('#baris').innerHTML = [0, 1, 2, 3].map(() => img('tanaman-atas', '🥬', 'Tanaman dewasa dilihat dari atas')).join('');
function aturJarak() {
    const d = Number($('#jarak').value), lebar = 22;
    const awal = 50 - 1.5 * d * lebar;
    $('#baris').querySelectorAll('img, .cadangan').forEach((el, i) => el.style.left = (awal + i * d * lebar) + '%');
    $('#baris').classList.toggle('tumpuk', d < 0.95);
    const [kelas, teks, label] = d < 0.95
        ? ['salah', 'Terlalu rapat. Daun antartanaman bertumpuk, sehingga tanaman bersaing memperoleh air, unsur hara, dan cahaya. Kelembapan di sekitar daun juga meningkat sehingga beberapa penyakit lebih mudah berkembang.', 'Terlalu rapat']
        : d <= 1.15
        ? ['ok', 'Sesuai. Setiap tanaman dewasa memiliki ruang tumbuh yang cukup tanpa banyak lahan terbuang.', 'Sesuai']
        : ['warn', 'Terlalu lebar. Tanaman memiliki ruang, tetapi banyak lahan kosong sehingga penggunaan lahan kurang efisien.', 'Terlalu lebar'];
    $('#umpanJarak').className = 'umpan ' + kelas;
    $('#umpanJarak').textContent = teks;
    hasil.jarak = label;
}
$('#jarak').oninput = aturJarak;

/* ===== TAHAP 5 ===== */
$('#keT5').onclick = () => {
    const sistem = hasil.sistem === 'bedengan' ? 'Bedengan' : 'Larikan / pagar';
    $('#ringkasan').innerHTML = [
        ['Kondisi lahan', hasil.kasus.nama], ['Sistem pengolahan', sistem],
        [hasil.sistem === 'bedengan' ? 'Tinggi bedengan' : 'Jarak antarbaris',
         hasil.atur + (hasil.aturKet === 'warn' ? ' (cukup, masih bisa disesuaikan)' : '')],
        ['Pupuk kandang', 'Matang, disebar merata, dan dicampur'], ['Jarak tanam', hasil.jarak]
    ].map(r => `<tr><td>${r[0]}</td><td>${r[1]}</td></tr>`).join('');
    $('#teksAkhir').textContent = hasil.jarak === 'Sesuai'
        ? 'Lahan diolah dengan sistem yang sesuai kondisinya, diberi pupuk kandang matang secara merata, dan jarak tanam memberi ruang tumbuh yang cukup. Lahan lebih siap untuk tahap budidaya berikutnya.'
        : 'Lahan sudah diolah dan dipupuk dengan baik, tetapi jarak tanam masih perlu disesuaikan dengan ukuran tanaman saat dewasa dan rekomendasi untuk jenis tanamannya.';
    tampil('t5');
};
</script>
</body>
</html>