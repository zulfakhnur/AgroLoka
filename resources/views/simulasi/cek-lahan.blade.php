<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 4: Cek Lahan Sebelum Traktor Masuk | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">
</head>

<body>
<div class="wrap">

    <!-- ===== KARTU MISI ===== -->
    <header class="misi">
        <div>
            <b>Simulasi 4: Cek Lahan Sebelum Traktor Masuk</b>
            <p>Misi: siapkan lahan yang aman untuk traktor, lalu olah dengan alat yang tepat tanpa memadatkan tanah.</p>
            <a href="{{ route('materi.show', 'syarat-dan-alat-pengolahan-mekanis') }}" style="color:#fff">← Kembali ke materi</a>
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

            <p class="lbl" style="margin-top:0">Kadar air tanah</p>
            <div class="seg" role="group" aria-label="Kadar air tanah">
                <button data-kunci="air" data-nilai="kering">Terlalu kering</button>
                <button data-kunci="air" data-nilai="remah">Lembap dan remah</button>
                <button data-kunci="air" data-nilai="basah">Terlalu basah</button>
            </div>

            <p class="lbl">Kemiringan lahan</p>
            <div class="seg" role="group" aria-label="Kemiringan lahan">
                <button data-kunci="miring" data-nilai="landai">Landai</button>
                <button data-kunci="miring" data-nilai="miring">Terlalu miring</button>
                <button data-kunci="miring" data-nilai="terasering">Miring, dibuat terasering</button>
            </div>

            <label class="cek"><input type="checkbox" id="batu"> Singkirkan batu besar</label>
            <label class="cek"><input type="checkbox" id="vegetasi"> Bersihkan akar dan batang</label>

            <p class="lbl">Alat pengolahan pertama</p>
            <select class="pilih" id="alat1" aria-label="Alat pengolahan pertama"></select>

            <p class="lbl">Alat pengolahan kedua</p>
            <select class="pilih" id="alat2" aria-label="Alat pengolahan kedua"></select>

            <p class="lbl">Penggunaan mesin</p>
            <div class="seg" role="group" aria-label="Penggunaan mesin">
                <button data-kunci="mesin" data-nilai="cukup">Sesuai kebutuhan</button>
                <button data-kunci="mesin" data-nilai="lebih">Berlebihan (diulang-ulang)</button>
            </div>

            <label class="cek"><input type="checkbox" id="aman"> Matikan mesin sebelum membersihkan alat</label>
        </section>

        <!-- ===== TENGAH: GAMBAR LAHAN ===== -->
        <section class="card scene">
            <svg viewBox="0 0 520 380" role="img" aria-label="Lahan dan traktor">

                <!-- Langit, matahari, dan bukit -->
                <rect width="520" height="380" fill="#BFE0EE"/>
                <circle cx="450" cy="55" r="24" fill="#F2B84B"/>
                <path d="M0 150Q120 100 240 140T520 120V380H0Z" fill="#B9A9C9" opacity=".6"/>
                <path d="M0 200Q140 150 280 190T520 170V380H0Z" fill="#2F6B5E" opacity=".8"/>

                <!-- Lahan, batu, tunggul, dan traktor (digambar oleh JavaScript) -->
                <g id="lahan"></g>
            </svg>
        </section>

        <!-- ===== KANAN: HASIL ===== -->
        <section class="card">
            <h2>Hasil</h2>
            <div id="meter"></div>

            <div class="bubble" aria-live="polite">
                <span>🧑‍🌾</span>
                <p id="pesan">Halo, aku Pak Tani. Periksa dulu kondisi lahannya, pilih alat, lalu tekan Jalankan.</p>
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
    <p>Menurutmu, apakah lahan ini aman dan tepat untuk diolah dengan mesin?</p>
    <button data-tebak="aman">Aman dan siap diolah</button>
    <button data-tebak="sebagian">Ada bagian yang berisiko</button>
    <button data-tebak="belum">Belum layak dilalui mesin</button>
</dialog>

<script>
    /* ========== 1. DATA ==========
       Isi mengikuti materi 4. Angka meter hanya contoh (validasi ke guru). */
    const ALAT = {
        bajak:     'Bajak',
        garu:      'Garu',
        cangkul:   'Cangkul',
        rollmeter: 'Rollmeter'
    };

    const WARNA_TANAH = { kering: '#C9A878', remah: '#8B6245', basah: '#4A3222' };

    const METER = [
        ['traktor', 'Keamanan traktor'],
        ['alat',    'Kondisi alat'],
        ['olah',    'Kemudahan mengolah'],
        ['tanah',   'Kesehatan tanah'],
        ['urutan',  'Ketepatan alat']
    ];

    const KONDISI_AWAL = {
        air: 'kering', miring: 'miring', batu: false, vegetasi: false,
        alat1: 'garu', alat2: 'bajak', mesin: 'lebih', aman: false
    };

    const kondisi = { ...KONDISI_AWAL };
    let percobaan = 0;

    const $ = selector => document.querySelector(selector);

    // Mengubah daftar { kunci: 'teks' } menjadi tag <option>
    const opsi = daftar => Object.entries(daftar)
        .map(([kunci, teks]) => `<option value="${kunci}">${teks}</option>`)
        .join('');

    $('#alat1').innerHTML = opsi(ALAT);
    $('#alat2').innerHTML = opsi(ALAT);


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

        // a. Kemiringan -> keamanan traktor
        const traktor = { landai: 90, miring: 20, terasering: 75 }[k.miring];
        if (k.miring === 'miring') {
            catatan.push('Lahan terlalu miring berisiko membuat traktor terguling. Terasering dapat menjadi penyesuaian.');
        }

        // b. Batu dan vegetasi -> kondisi alat
        const sudahBersih = (k.batu ? 1 : 0) + (k.vegetasi ? 1 : 0);
        const alat = [20, 55, 90][sudahBersih];
        if (!k.batu)      catatan.push('Batu besar dapat merusak mata bajak atau pisau rotary.');
        if (!k.vegetasi)  catatan.push('Batang lentur dapat melilit mesin dan akar kuat menghambat pengolahan.');

        // c. Kadar air -> kemudahan mengolah
        const olah = { kering: 35, remah: 90, basah: 30 }[k.air];
        if (k.air === 'kering') catatan.push('Tanah terlalu kering menjadi keras dan butuh tenaga besar.');
        if (k.air === 'basah')  catatan.push('Tanah terlalu basah melekat pada alat dan roda.');

        // d. Penggunaan mesin dan kadar air -> kesehatan tanah
        let tanah = (k.mesin === 'cukup') ? 85 : 30;
        if (k.mesin === 'lebih') catatan.push('Penggunaan mesin berlebihan memadatkan tanah dan mengganggu organisme.');
        if (k.air === 'basah')   tanah = Math.max(5, tanah - 25);       // tanah basah mudah memadat

        // e. Urutan alat: bajak (primer) dulu, baru garu (sekunder)
        let urutan = 10;
        if (k.alat1 === 'bajak' && k.alat2 === 'garu') {
            urutan = 100;
        } else if (k.alat1 === 'garu' && k.alat2 === 'bajak') {
            urutan = 30;
            catatan.push('Urutannya terbalik: bajak (primer) dulu, baru garu (sekunder).');
        } else {
            urutan = (k.alat1 === 'bajak' || k.alat2 === 'garu') ? 55 : 10;
            catatan.push('Alat pertama sebaiknya bajak dan alat kedua garu. Cangkul dan rollmeter adalah alat pendukung.');
        }

        return { h: { traktor, alat, olah, tanah, urutan }, catatan };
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


    /* ========== 5. GAMBAR LAHAN ========== */

    // Tinggi permukaan tanah di posisi x, tergantung kemiringan
    function yTanah(x) {
        if (kondisi.miring === 'landai') return 260 - 0.05 * x;
        if (kondisi.miring === 'miring') return 320 - 0.35 * x;
        return x < 130 ? 330 : x < 260 ? 290 : x < 390 ? 250 : 210;     // terasering (bertingkat)
    }

    function gambarLahan() {
        const k = kondisi;
        const garis = (k.miring === 'terasering')
            ? 'M0 330H130V290H260V250H390V210H520'
            : `M0 ${yTanah(0)}L520 ${yTanah(520)}`;
        let svg = '';

        // Tanah dan garis rumput di permukaannya
        svg += `<path d="${garis}V380H0Z" fill="${WARNA_TANAH[k.air]}"/>`;
        svg += `<path d="${garis}" stroke="#4C8C4A" stroke-width="6" fill="none"/>`;

        // Hiasan sesuai kadar air: retakan (kering) atau genangan (basah)
        [180, 300, 430].forEach(x => {
            const y = yTanah(x);
            if (k.air === 'kering') svg += `<path d="M${x} ${y + 4}l8 12-6 10" stroke="#7A5A35" stroke-width="2" fill="none"/>`;
            if (k.air === 'basah')  svg += `<ellipse cx="${x}" cy="${y + 5}" rx="26" ry="4" fill="#5B8FB9" opacity=".8"/>`;
        });

        // Batu besar (hilang kalau sudah disingkirkan)
        if (!k.batu) {
            svg += `<circle cx="250" cy="${yTanah(250) - 12}" r="14" fill="#7D7480"/>`;
            svg += `<circle cx="272" cy="${yTanah(272) - 8}" r="9" fill="#9AA3AB"/>`;
        }

        // Tunggul dan akar (hilang kalau sudah dibersihkan)
        if (!k.vegetasi) {
            const y = yTanah(380);
            svg += `<rect x="372" y="${y - 24}" width="16" height="24" rx="3" fill="#5A3F2A"/>`;
            svg += `<path d="M372 ${y}q-14 4-22 14M388 ${y}q14 4 22 14" stroke="#5A3F2A" stroke-width="3" fill="none"/>`;
        }

        // Traktor: miring mengikuti permukaan tanah
        const sudut = { landai: -3, miring: -19, terasering: 0 }[k.miring];
        svg += `
            <g transform="translate(80 ${yTanah(80)}) rotate(${sudut})">
                <circle cx="-22" cy="-16" r="16" fill="#2B2B2B"/>
                <circle cx="26"  cy="-10" r="10" fill="#2B2B2B"/>
                <rect x="-34" y="-46" width="70" height="26" rx="5" fill="#C65A3A"/>
                <rect x="-30" y="-62" width="22" height="16" rx="3" fill="#A8532E"/>
                <rect x="28"  y="-62" width="4"  height="16" fill="#2B2B2B"/>
            </g>`;

        // Keterangan urutan alat
        svg += `<text x="260" y="368" text-anchor="middle" font-size="14" fill="#fff">Alat 1: ${ALAT[k.alat1]}  →  Alat 2: ${ALAT[k.alat2]}</text>`;

        $('#lahan').innerHTML = svg;
    }


    /* ========== 6. KONTROL DARI SISWA ========== */

    // Menyegarkan tampilan semua kontrol sesuai isi "kondisi"
    function segarkanKontrol() {
        document.querySelectorAll('[data-kunci]').forEach(tombol => {
            tombol.setAttribute('aria-pressed', kondisi[tombol.dataset.kunci] === tombol.dataset.nilai);
        });

        ['batu', 'vegetasi', 'aman'].forEach(id => { $('#' + id).checked = kondisi[id]; });
        $('#alat1').value = kondisi.alat1;
        $('#alat2').value = kondisi.alat2;

        gambarLahan();
    }

    document.querySelectorAll('[data-kunci]').forEach(tombol => {
        tombol.onclick = () => {
            kondisi[tombol.dataset.kunci] = tombol.dataset.nilai;
            segarkanKontrol();
        };
    });

    ['batu', 'vegetasi', 'aman'].forEach(id => {
        $('#' + id).onchange = e => { kondisi[id] = e.target.checked; gambarLahan(); };
    });

    ['alat1', 'alat2'].forEach(id => {
        $('#' + id).onchange = e => { kondisi[id] = e.target.value; gambarLahan(); };
    });


    /* ========== 7. ALUR: JALANKAN -> TEBAK -> HASIL -> CEK MISI ========== */
    $('#jalan').onclick = () => $('#tebak').showModal();

    document.querySelectorAll('[data-tebak]').forEach(tombol => {
        tombol.onclick = () => {
            $('#tebak').close();

            percobaan++;
            $('#percobaan').textContent = percobaan;

            const { h, catatan } = hitung(kondisi);
            tampil(h);

            // Misi selesai kalau semua meter hijau dan prosedur keselamatan dilakukan
            const semuaHijau = Object.values(h).every(nilai => nilai >= 70);
            const misiSelesai = semuaHijau && kondisi.aman;
            const jumlahHijau = Object.values(h).filter(nilai => nilai >= 70).length;

            let kunci = 'belum';
            if (semuaHijau)             kunci = 'aman';
            else if (jumlahHijau >= 3)  kunci = 'sebagian';

            const tepat = tombol.dataset.tebak === kunci;
            let pesan = (tepat ? 'Tebakanmu tepat! ' : 'Belum tepat. ') + catatan.slice(0, 3).join(' ');

            if (!kondisi.aman) {
                pesan += ' Ingat: matikan mesin sebelum memeriksa atau membersihkan bagian yang bergerak.';
            }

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