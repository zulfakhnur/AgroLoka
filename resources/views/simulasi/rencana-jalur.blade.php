<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Simulasi 5: Rencanakan Jalur Traktor | AgroLoka</title>

    <link rel="stylesheet" href="{{ asset('css/simulasi.css') }}">
</head>

<body>
<div class="wrap">

    <!-- ===== KARTU MISI ===== -->
    <header class="misi">
        <div>
            <b>Simulasi 5: Rencanakan Jalur Traktor</b>
            <p>Misi: pilih pola pengolahan yang paling efisien untuk bentuk lahan, pintu masuk, dan ruang berbelok yang diberikan.</p>
            <a href="{{ route('materi.show', 'pola-pengolahan-tanah') }}" style="color:#fff">← Kembali ke materi</a>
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

            <p class="lbl" style="margin-top:0">Bentuk lahan</p>
            <div class="seg" role="group" aria-label="Bentuk lahan" id="segBentuk"></div>

            <p class="lbl">Pintu masuk traktor</p>
            <div class="seg" role="group" aria-label="Pintu masuk" id="segMasuk"></div>

            <p class="lbl">Ruang berbelok di luar lahan</p>
            <div class="seg" role="group" aria-label="Ruang berbelok" id="segRuang"></div>

            <p class="lbl">Pola pengolahan</p>
            <div class="seg" role="group" aria-label="Pola pengolahan" id="segPola"></div>
        </section>

        <!-- ===== TENGAH: LAHAN DILIHAT DARI ATAS ===== -->
        <section class="card scene">
            <svg viewBox="0 0 520 380" role="img" aria-label="Lahan dilihat dari atas dan jalur traktor">
                <rect width="520" height="380" fill="#E5EDDF"/>
                <g id="lahan"></g>
            </svg>
        </section>

        <!-- ===== KANAN: HASIL ===== -->
        <section class="card">
            <h2>Hasil</h2>
            <div id="meter"></div>

            <div class="bubble" aria-live="polite">
                <span>🧑‍🌾</span>
                <p id="pesan">Halo, aku Pak Tani. Atur kondisi lahannya, pilih satu pola, lalu tekan Jalankan.</p>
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
    <p>Menurutmu, seberapa efisien pola yang kamu pilih untuk kondisi ini?</p>
    <button data-tebak="terbaik">Paling efisien untuk kondisi ini</button>
    <button data-tebak="cukup">Cukup efisien</button>
    <button data-tebak="kurang">Kurang efisien</button>
</dialog>

<script>
    /* ========== 1. DATA: bentuk lahan, pintu masuk, dan pola ==========
       Lahan dibagi menjadi kotak (c = kolom, r = baris). Lebar alat = 1 kotak. */
    const BENTUK = {
        panjang: { nama: 'Memanjang (14 × 6 kotak)',     c: 14, r: 6 },
        persegi: { nama: 'Hampir persegi (9 × 9 kotak)', c: 9,  r: 9 },
        sempit:  { nama: 'Sempit panjang (16 × 4 kotak)', c: 16, r: 4 }
    };

    const MASUK = { pojok: 'Pojok lahan', tengah: 'Tengah sisi pendek' };
    const RUANG = { luas: 'Luas', sempit: 'Sempit' };   // ruang untuk berbelok di luar lahan

    // Jumlah belokan dihitung dari perubahan arah jalur
    function hitungBelok(jalur) {
        let belok = 0;
        for (let i = 2; i < jalur.length; i++) {
            const [a, b, c] = [jalur[i - 2], jalur[i - 1], jalur[i]];
            if (Math.sign(b[0] - a[0]) !== Math.sign(c[0] - b[0]) || Math.sign(b[1] - a[1]) !== Math.sign(c[1] - b[1])) belok++;
        }
        return belok;
    }

    // Spiral: berputar dari tepi ke dalam
    function polaSpiral(c, r) {
        const j = [];
        let kiri = 0, kanan = c - 1, atas = 0, bawah = r - 1;
        while (kiri <= kanan && atas <= bawah) {
            for (let x = kiri; x <= kanan; x++) j.push([x, atas]);
            for (let y = atas + 1; y <= bawah; y++) j.push([kanan, y]);
            if (atas < bawah) for (let x = kanan - 1; x >= kiri; x--) j.push([x, bawah]);
            if (kiri < kanan) for (let y = bawah - 1; y > atas; y--) j.push([kiri, y]);
            kiri++; kanan--; atas++; bawah--;
        }
        return j;
    }

    // Tepi: keliling tepi lahan dulu, lalu isi bagian dalam bolak-balik
    function polaTepi(c, r) {
        const j = [];
        for (let x = 0; x < c; x++) j.push([x, 0]);
        for (let y = 1; y < r; y++) j.push([c - 1, y]);
        for (let x = c - 2; x >= 0; x--) j.push([x, r - 1]);
        for (let y = r - 2; y >= 1; y--) j.push([0, y]);

        for (let y = 1, k = 0; y <= r - 2; y++, k++) {
            if (k % 2 === 0) for (let x = 1; x <= c - 2; x++) j.push([x, y]);
            else for (let x = c - 2; x >= 1; x--) j.push([x, y]);
        }
        return j;
    }

    // Tengah: mulai dari baris tengah, lalu bolak-balik bergantian ke atas dan ke bawah
    function polaTengah(c, r) {
        const tengah = Math.floor(r / 2);
        const urut = [tengah];
        for (let i = 1; urut.length < r; i++) {
            if (tengah + i < r)  urut.push(tengah + i);
            if (tengah - i >= 0) urut.push(tengah - i);
        }

        const j = [];
        let xs = 0;                                    // posisi di ujung kolom
        urut.forEach((y, i) => {
            if (i > 0) {                               // pindah ke baris berikutnya lewat kolom ujung
                const langkah = Math.sign(y - j[j.length - 1][1]);
                for (let yy = j[j.length - 1][1] + langkah; yy !== y; yy += langkah) j.push([xs, yy]);
            }
            const arah = (xs === 0) ? 1 : -1;
            for (let k = 0; k < c; k++) j.push([xs + arah * k, y]);
            xs += arah * (c - 1);
        });
        return j;
    }

    // Alfa: baris selang-seling (0, 2, 4 ... lalu kembali ...5, 3, 1), berbelok membentuk lingkaran lebar
    function polaAlfa(c, r) {
        const urut = [];
        for (let y = 0; y < r; y += 2) urut.push(y);
        for (let y = (r % 2 ? r - 2 : r - 1); y >= 1; y -= 2) urut.push(y);

        const j = [];
        let xs = 0;
        urut.forEach((y, i) => {
            const arah = (xs === 0) ? 1 : -1;
            for (let k = 0; k < c; k++) j.push([xs + arah * k, y]);
            xs += arah * (c - 1);
            if (i < urut.length - 1) {                 // lingkaran di luar lahan (titik di luar kolom 0..c-1)
                const luar = (xs === 0) ? -1 : c;
                j.push([luar, y], [luar, urut[i + 1]]);
            }
        });
        return j;
    }

    // lingkar = true: satu lingkaran lebar dihitung sebagai 1 kali berbelok
    const POLA = {
        spiral: { nama: 'Spiral', buat: polaSpiral,  lingkar: false },
        tepi:   { nama: 'Tepi',   buat: polaTepi,    lingkar: false },
        tengah: { nama: 'Tengah', buat: polaTengah,  lingkar: false },
        alfa:   { nama: 'Alfa',   buat: polaAlfa,    lingkar: true  }
    };


    /* ========== 2. HITUNG HASIL POLA ========== */
    function simulasi(pola, bentuk, masuk, ruang) {
        const { c, r } = BENTUK[bentuk];
        const jalur = POLA[pola].buat(c, r);
        // Lingkaran lebar butuh ruang di luar lahan. Kalau ruangnya sempit, lingkaran jadi belokan tajam (2 kali)
        let belok = hitungBelok(jalur);
        if (POLA[pola].lingkar) belok = (r - 1) * (ruang === 'luas' ? 1 : 2);

        // Jarak dari pintu masuk ke titik awal pengolahan
        const pintu = (masuk === 'pojok') ? [0, 0] : [0, Math.floor(r / 2)];
        const jarak = Math.abs(jalur[0][0] - pintu[0]) + Math.abs(jalur[0][1] - pintu[1]);

        // Berapa kali tiap kotak dilewati
        const kunjungan = {};
        jalur.forEach(([x, y]) => {
            if (x >= 0 && x < c) kunjungan[x + ',' + y] = (kunjungan[x + ',' + y] || 0) + 1;
        });
        const sekali = Object.values(kunjungan).filter(n => n === 1).length;

        return {
            jalur, kunjungan, belok, jarak,
            h: {
                belok:   Math.max(5, 100 - belok * 3),
                jarak:   Math.max(5, 100 - jarak * 5),
                seragam: Math.round(100 * sekali / (c * r))
            }
        };
    }

    // Skor total satu pola, dan pola terbaik untuk kondisi tertentu
    const total = h => h.belok + h.jarak + h.seragam;

    function polaTerbaik(bentuk, masuk, ruang) {
        const skor = Object.keys(POLA).map(p => total(simulasi(p, bentuk, masuk, ruang).h));
        return Math.max(...skor);
    }


    /* ========== 3. PANEL KIRI DAN METER ========== */
    const METER = [
        ['belok',   'Hemat waktu berbelok'],
        ['jarak',   'Hemat perjalanan ke titik awal'],
        ['seragam', 'Keseragaman pengolahan']
    ];

    const KONDISI_AWAL = { bentuk: 'panjang', masuk: 'pojok', ruang: 'luas', pola: 'spiral' };
    const NOL = { belok: 0, jarak: 0, seragam: 0 };

    const kondisi = { ...KONDISI_AWAL };
    let percobaan = 0;

    const $ = selector => document.querySelector(selector);

    // Membuat deretan tombol pilihan dari sebuah daftar { kunci: 'nama' }
    function buatTombol(wadah, kunci, daftar) {
        $(wadah).innerHTML = Object.entries(daftar)
            .map(([nilai, nama]) => `<button data-kunci="${kunci}" data-nilai="${nilai}">${nama}</button>`)
            .join('');
    }

    buatTombol('#segBentuk', 'bentuk', Object.fromEntries(Object.entries(BENTUK).map(([k, v]) => [k, v.nama])));
    buatTombol('#segMasuk',  'masuk',  MASUK);
    buatTombol('#segRuang',  'ruang',  RUANG);
    buatTombol('#segPola',   'pola',   Object.fromEntries(Object.entries(POLA).map(([k, v]) => [k, v.nama])));

    $('#meter').innerHTML = METER.map(([id, nama]) => `
        <div class="meter">
            <div class="nama"><span>${nama}</span><b id="n-${id}">0</b></div>
            <div class="batang"><div class="isi" id="m-${id}"></div></div>
        </div>
    `).join('');

    const zona = nilai => nilai >= 70 ? 'ok' : nilai >= 40 ? 'warn' : 'bad';

    function tampil(h) {
        METER.forEach(([id]) => {
            $('#m-' + id).style.width = h[id] + '%';
            $('#m-' + id).className = 'isi ' + zona(h[id]);
            $('#n-' + id).textContent = h[id];
        });
    }


    /* ========== 4. GAMBAR LAHAN DAN JALUR ==========
       hasil = null: hanya gambar lahan kosong. Kalau ada hasil: warnai kotak dan gambar jalur. */
    function gambarLahan(hasil) {
        const { c, r } = BENTUK[kondisi.bentuk];
        const ukuran = Math.min(440 / c, 290 / r);
        const ox = (520 - c * ukuran) / 2;
        const oy = (380 - r * ukuran) / 2;
        const px = x => ox + (x + 0.5) * ukuran;            // titik tengah kotak (sumbu x)
        const py = y => oy + (y + 0.5) * ukuran;            // titik tengah kotak (sumbu y)

        let svg = '';

        // Kotak-kotak lahan: abu-abu = belum diolah, hijau = sekali, oranye = lebih dari sekali
        for (let y = 0; y < r; y++) {
            for (let x = 0; x < c; x++) {
                const n = hasil ? (hasil.kunjungan[x + ',' + y] || 0) : 0;
                const warna = n === 0 ? '#D9C9A3' : n === 1 ? '#9CC58A' : '#E8A956';
                svg += `<rect x="${ox + x * ukuran + 1}" y="${oy + y * ukuran + 1}" width="${ukuran - 2}" height="${ukuran - 2}" rx="3" fill="${warna}"/>`;
            }
        }

        // Pintu masuk
        const baris = (kondisi.masuk === 'pojok') ? 0 : Math.floor(r / 2);
        svg += `<circle cx="${ox - 14}" cy="${py(baris)}" r="7" fill="#C65A3A"/>`;
        svg += `<text x="${ox - 14}" y="${py(baris) - 12}" font-size="11" text-anchor="middle" fill="#26392C">Pintu</text>`;

        // Jalur traktor (digambar bertahap lewat animasi garis)
        if (hasil) {
            const titik = hasil.jalur.map(([x, y]) => `${px(x)},${py(y)}`).join(' ');
            svg += `<polyline id="jalurGaris" points="${titik}" fill="none" stroke="#26392C" stroke-width="3"
                    stroke-linejoin="round" pathLength="1"
                    style="stroke-dasharray:1;stroke-dashoffset:1;transition:stroke-dashoffset 2.5s linear"/>`;
            svg += `<circle cx="${px(hasil.jalur[0][0])}" cy="${py(hasil.jalur[0][1])}" r="6" fill="#285C3A"/>`;
        }

        $('#lahan').innerHTML = svg;

        if (hasil) {
            const garis = $('#jalurGaris');
            garis.getBoundingClientRect();                  // memaksa browser menggambar posisi awal
            garis.style.strokeDashoffset = 0;
        }
    }


    /* ========== 5. KONTROL DARI SISWA ========== */
    function segarkanKontrol() {
        document.querySelectorAll('[data-kunci]').forEach(tombol => {
            tombol.setAttribute('aria-pressed', kondisi[tombol.dataset.kunci] === tombol.dataset.nilai);
        });
    }

    document.querySelectorAll('[data-kunci]').forEach(tombol => {
        tombol.onclick = () => {
            kondisi[tombol.dataset.kunci] = tombol.dataset.nilai;
            segarkanKontrol();
            gambarLahan(null);                              // kondisi berubah: kosongkan jalur lama
        };
    });


    /* ========== 6. ALUR: JALANKAN -> TEBAK -> HASIL -> CEK MISI ========== */
    $('#jalan').onclick = () => $('#tebak').showModal();

    document.querySelectorAll('[data-tebak]').forEach(tombol => {
        tombol.onclick = () => {
            $('#tebak').close();

            percobaan++;
            $('#percobaan').textContent = percobaan;

            const hasil = simulasi(kondisi.pola, kondisi.bentuk, kondisi.masuk, kondisi.ruang);
            tampil(hasil.h);
            gambarLahan(hasil);

            // Bandingkan dengan pola terbaik untuk kondisi ini
            const terbaik = polaTerbaik(kondisi.bentuk, kondisi.masuk, kondisi.ruang);
            const selisih = terbaik - total(hasil.h);
            const ulang = Object.values(hasil.kunjungan).filter(n => n > 1).length;

            let kunci = 'kurang';
            if (selisih === 0)       kunci = 'terbaik';
            else if (selisih <= 15)  kunci = 'cukup';

            let pesan = (tombol.dataset.tebak === kunci ? 'Tebakanmu tepat! ' : 'Belum tepat. ')
                + `Jalur ini berbelok ${hasil.belok} kali, titik awalnya ${hasil.jarak} kotak dari pintu`
                + (ulang ? `, dan ${ulang} kotak terlewati lebih dari sekali.` : '.');

            if (kondisi.pola === 'spiral') pesan += ' Pola spiral membantu mengurangi frekuensi mengangkat alat.';

            if (selisih === 0) {
                const bintang = percobaan <= 3 ? 3 : percobaan <= 5 ? 2 : 1;
                $('#bintang').textContent = '★'.repeat(bintang) + '☆'.repeat(3 - bintang);
                pesan += ' Misi selesai! Tidak ada satu pola yang selalu paling tepat, semuanya bergantung pada kondisi lahan. Skor simulasi tidak masuk nilai.';
            } else {
                pesan += ' Masih ada pola yang lebih efisien untuk kondisi ini.';
            }

            $('#pesan').textContent = pesan;
        };
    });


    /* ========== 7. ULANGI KONDISI ========== */
    $('#ulang').onclick = () => {
        Object.assign(kondisi, KONDISI_AWAL);
        segarkanKontrol();
        gambarLahan(null);
        tampil(NOL);
        $('#pesan').textContent = 'Kondisi dikembalikan. Coba kombinasi yang lain!';
    };


    /* Tampilan awal saat halaman dibuka */
    segarkanKontrol();
    gambarLahan(null);
    tampil(NOL);
</script>
</body>
</html>